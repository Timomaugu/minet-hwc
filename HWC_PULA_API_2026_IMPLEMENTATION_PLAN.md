# HWC PULA 2026 — Claims Hub API implementation plan

Source document: `New HWC PULA - Claims Hub API Proposal.docx.pdf` (15 Oct 2026).
Companion migration: `hwc_pula_api_2026_migration.sql` (run once by hand).

---

## 1. Scope and ownership

| # | Endpoint | Direction | Change | Code that must change |
|---|----------|-----------|--------|-----------------------|
| 1 | `POST https://collaborationkenya.minet.com/hwc/claims_status` | Mavuno → Claims Hub | Updated: add incident status, three Mavuno reviews + timestamps | Existing `claims_status.php` (legacy GET-era listener) replaced with the 2026 receiver |
| 2 | `POST https://collaborationkenya.minet.com/hwc/POST_Field_data.php` | Mavuno → Claims Hub | Updated: add optional `claim_reference_number` | `POST_Field_data.php` (exists, 1,665 lines) |
| 3 | `GET https://mavuno-api-staging.pula.cloud/api/hwc-claim-details/` | Claims Hub → Mavuno | Updated response (new status/review/payment fields) | Pula repo owns the response. This repo only has **consumers** that must read the new fields |
| 4 | `POST https://mavuno-api-staging.pula.cloud/api/hwc-workflow-status/` | Claims Hub → Mavuno | New callback | Pula repo owns the receiver. This repo must build the **sender** (payload builder, event hooks, outbox, retry worker) |
| 5 | `POST https://mavuno-api-staging.pula.cloud/api/hwc-kws-report/` | Claims Hub → Mavuno | Retired | Six callers in this repo must stop sending |

This repository is the Minet Claims Hub PHP application (`hwc` database, `ds/db_connect.php`,
mysqli). It is **not** the Mavuno/Django codebase that hosts `mavuno-api.pula.cloud`; that code
is not in this workspace. Items 1, 2, 4-sender, 5-sender and 3-consumers are implementable here.

Cutover rule: the HTTP contract on both sides must be agreed before item 4 is enabled, because a
Hub callback that Mavuno does not yet accept cannot be replayed into a live workflow without
conflicts.

---

## 2. What the codebase does today (verified)

### 2.1 Existing receiver for field data
`POST_Field_data.php`

- Reads `php://input`, decodes JSON, logs the raw body to `logs/Claim_files.log`.
- Authenticates by comparing `$_SERVER['HTTP_AUTHORIZATION']` (line 373) with `inter_tokens.tokens`
  (line 420) and applies a 7-day expiry using `date_tok_created`.
- Validates `source_of_data` (`pula`/`ab`), claimant name/ID/location/phone, incident date; returns
  `422` for missing fields and `400`/`401` for method/source/token problems.
- Looks up the claim with `WHERE idclaims = '$claim_id' OR task_id = '$claim_identity'`
  (`claim_identity` is `TAS<idclaims>`, line 440).
- Copies the old row into `claims_history`, updates `claims`, inserts into `claims_amount`,
  `audit`, uploads evidence files and sends the claim e-mail.
- Its "already submitted" guard is indirect: when the identity/ID lookup misses, it returns
  `400 "Claim Already updated"` if another claim with the same phone, category and `cvo` set exists
  (line 1652), otherwise `400 "Claim Does not exist in Claims Hub"`.
- There is **no** `claim_reference_number` handling and no ISO-8601 parsing anywhere.

### 2.2 Status receiver exists but predates this contract
`claims_status.php` exists, but it only accepted a legacy payload (`unique_identifier`,
`claim_status`, `claim_comments`, `estimated_amount`, CVO fields), wrote `claims.status`
verbatim and had no review, screening or idempotency handling. It is replaced by the 2026
receiver; the extension-less `/hwc/claims_status` path is mapped with `.htaccess`.
`minet_claim_status_updates.php` is an unrelated one-off data fix, not an endpoint.

### 2.3 Consumers of the Mavuno claim-details API
All use `Authorization: Token <token>` obtained from `pula_token_gen.php` (a login call with
credentials hard-coded in that file — see §8):

- `amount_download_pula.php:76` — reads `results[0].amount`, writes `claims.paid`.
- `animal_download_pula.php:8277` — same pattern for animal claims.
- `file_download_pula.php:43`, `faile_post_pula.php:4` — file/GPS retrieval.
- `pula_updates.php:52` — reads the legacy envelope and `progress_status`.
- `pula_check_status_existing.php:125` (`progress_status`), `:140` (insert into the legacy
  `claim_status` mirror table), `:167` (updates `claims.status`).
- `pula_check_status_existing_manual.php:99`, `pula_updates_phone_numbers.php:111` — same reads.

These read `progress_status` / `progress_comment`, which the proposal replaces with
`claim_status` / `claim_comments`. They must tolerate both during the transition.

### 2.4 Callers of the retired KWS endpoint
- `kws_send_data.php:363`
- `kws_send_data_manual_send.php:361`
- `kws_send_data_not_sent.php:358`
- `kws_send_data_test.php:360`
- `manual_kws_data_forms.php:363`
- `manual_kws_send_data.php:358`

### 2.5 Where Hub decisions are recorded today
Legacy free-text values in `claims.status` (no dedicated review columns exist):

| Desk | File | Statement update |
|------|------|------------------|
| AIE | `change_c_status.php:157`, `change_flt_status.php:157` | `UPDATE claims SET status='$status'` (options `Approved/Declined/Deferred By AIE`, `change_flt_status.php:249-251`) |
| PS | `change_ps_status.php:157` | same pattern |
| CFO / Finance (HOA) / CWCC | `cfo_t_a.php:234`, `change_bul_status.php:145-182`, `:212` | statuses `Approved/Declined/Deferred By CFO`, `... By Finance`, `... By CWCC` |
| Payment + closure | `payment_file_upload.php:148` | sets `claims.status='Closed'` and `invoices` paid |
| AIE fast-path | `updates_status_aie.php:23`, `update_status.php:15` | set `Approved By CFO` from audit |

Legacy statuses already used by lists/filters: `Approved By AIE`, `Deferred By AIE`,
`Declined By AIE`, `Approved By PS`, `Deferred By PS`, `Declined By PS`, `Approved By CFO`,
`Approved By Finance`, `Deferred By Finance`, `Declined By Finance`, `Closed`, plus payment-stage
labels (`Funds Release ...`, `In Queue for Funds Disbursement`, `Payment is Approved`).

### 2.6 Relevant schema today
- `claims`: `idclaims` (PK), `claim_identity` (Hub task id, no index), `task_id` (indexed),
  `unique_identifier` (Mavuno UUID, varchar 145), `status` (legacy free text), `paid`,
  `date_paid`, `Approved_payment_Amount`, `Preliminary_Reserve_Amount`, `estimated_amount`.
- `inter_tokens`: inbound bearer tokens + `date_tok_created`.
- `audit`: `action`, `date_time`, `user`, `msg`, `claim_id` — used for the audit trail.
- `claims_history`: full-row snapshot before field-data updates.
- `claim_status`: legacy mirror of Pula's internal statuses (not the new vocabulary).
- No table stores incident/review/payment status timestamps, delivery state or idempotency keys.

---

## 3. Design decisions

1. **One integration module.** Add `hwc_api.php` (procedural, mysqli, same style as the repo) that
   owns constants, bearer auth, UTC parsing/formatting, state load/apply, legacy status sync,
   outbox enqueue, payload building, dispatch and vocabulary helpers. Endpoint files stay thin.
2. **Canonical state lives in a new `hwc_claim_state` table**, one row per `claims.idclaims`,
   instead of widening the heavily used `claims` table. `claims.status` is still written with a
   legacy label so every existing screen/filter keeps working.
3. **All integration timestamps are stored in UTC** as `DATETIME(3)` and formatted as
   `Y-m-d\TH:i:s\Z` at the API boundary. The rest of the app keeps using `Africa/Nairobi`; only
   this module converts. Never store "time we received it" in a decision/status column.
4. **Outbound is a stored outbox.** A Hub decision writes its full payload snapshot into
   `hwc_delivery` inside the same transaction as the status update. A worker sends it, so a failed
   callback never blocks the user action and retries keep the original timestamps.
5. **Inbound is idempotent by payload hash.** `hwc_inbound_log` stores `sha256(raw body)` per
   endpoint; an identical retry returns success without re-applying anything.
6. **Hub-owned vs Mavuno-owned fields.** Mavuno may set `incident_status`, `regional_review`,
   `kws_warden_review`, `claim_analyst_review` and the collection statuses up to
   `PENDING_AIE_REVIEW` (plus internal `DEFERRED`). It may only *echo* the Hub values
   (`aie/ps/cfo/hoa_review`, `payment_status`, `APPROVED`/`CLOSED`); any attempt to change them is
   a `409`.
7. **No FK constraints and no charset churn** — matches the existing schema. New tables are
   `utf8mb4` so free-text comments and mixed identifiers are safe.
8. **Backward-compatible readers.** New response fields are read with a fallback to
   `progress_status` / `progress_comment` until Pula's release is confirmed live.

---

## 4. Endpoint implementation

### 4.1 `POST /hwc/claims_status` (new receiver)

**Files**

- `claims_status.php` (new, at document root, same folder served as `/hwc/`)
- `.htaccess` rewrite so `/hwc/claims_status` maps to `claims_status.php` (or ship the route as
  `/hwc/claims_status.php` and update the contract; confirm with Minet infra which is used for
  other extension-less routes).
- Logic in `hwc_api.php`.

**Request handling order**

1. Reject non-POST (`405`), missing/invalid JSON (`400`).
2. Authenticate: accept `Authorization: Bearer <token>` (strip prefix, trim) and match
   `inter_tokens.tokens`, honouring `date_tok_created` + 7 days. Missing token → `401`; expired or
   not found → `403`. Use `hash_equals` for comparison.
3. Validate the envelope (table below).
4. Resolve `unique_identifier` (Hub task identity, e.g. `TAS-EXAMPLE-001`) through
   `claims.task_id` then `claims.claim_identity`. If the value is `TAS<digits>`
   (e.g. `TAS21926`) and neither identity column matches, also resolve the numeric
   suffix against `claims.idclaims`; many claims have only a `task_id`. Unknown
   claim → `400` (the proposal lists only 400/409 for this endpoint).
5. `SELECT ... FOR UPDATE` the `hwc_claim_state` row, creating it from the claim on first use.
6. Insert into `hwc_inbound_log`; a duplicate `(endpoint, payload_hash)` short-circuits to
   `200 {"status":1,"duplicate":true}` without writing anything.
7. Apply the payload, sync the legacy status, append to `audit`, commit, respond `200`.

**Validation matrix** (all failures → `400` with a machine-readable `errors[]`, except conflicts
→ `409`):

| Rule | Result |
|------|--------|
| `source_of_data` must be `PULA` | reject |
| `incident_status` ∈ `Valid, Invalid, Test` | reject otherwise |
| Each review ∈ `null, Approved, Returned, Deferred` | reject otherwise |
| `claim_status` in the shared 12-value vocabulary | reject otherwise |
| `PENDING_KWS_WARDEN_REVIEW` requires `regional_review = Approved` | reject |
| `PENDING_CLAIM_ANALYST_REVIEW` requires `kws_warden_review = Approved` | reject |
| `PENDING_AIE_REVIEW` requires `incident_status = Valid` and all three Mavuno reviews `Approved` | reject |
| `Returned` or `Deferred` in any review requires non-empty `claim_comments` | reject |
| `Invalid` screening requires `claim_comments` | reject |
| A new non-null decision/status requires its timestamp | reject |
| A null decision requires a null timestamp | reject |
| Timestamps must be valid RFC3339 (`...Z` or with offset, normalised to UTC) | reject |
| `Test` updates require an existing Hub claim | reject |
| Mavuno changes a Hub-owned review/status/payment | `409` |
| Incoming timestamp is older than the stored timestamp for the same field | `409` (do not overwrite) |
| Stored `claim_status = CLOSED` and the request is not a pure echo/no-op | `409` |
| Stored `DEFERRED` and the request advances approval without reopen/close | `409` |

**Partial payloads are the normal case — validate only the fields that go together.**
`claims_status` is an event feed, not a full-snapshot PUT: Mavuno calls it immediately
after *each* change ("Send each change immediately; it should not wait for the next
reviewer", proposal p.3) and "Test updates are status-only" (p.6). A request therefore
carries one or more coherent groups — `incident_status` + its timestamp, one review +
its timestamp, `claim_status` + its timestamp — plus the always-required
`unique_identifier` / `source_of_data`. `claim_comments` is optional except where a
rule above requires it. **The fields are not all required at the same time.** Reject
only: a payload with no status/review group at all, a `*_timestamp` sent without its
value, a null decision paired with a non-null timestamp, and a *new/changed* decision
sent without its timestamp. Omitted groups fall back to the stored `hwc_claim_state`
values for prerequisites, so a status-only `PENDING_KWS_WARDEN_REVIEW` is valid when
`regional_review = Approved` is already recorded. An unchanged echo keeps its original
timestamp even when the timestamp key is omitted. `HWC_REQUIRE_FULL_STATUS_ENVELOPE`
remains available as an opt-in strict mode but defaults to `false`.

**Apply semantics**

- Write each provided review value **and** its timestamp together; leave omitted/unchanged
  decisions and their original timestamps untouched.
- `incident_status = Invalid` or `Test` freezes live processing: store the new incident value but
  keep the last `claim_status` and `claim_status_timestamp`.
- Do not create new `claim_status` values for screening outcomes (no `INVALID` status).
- Write `claim_comments` to the state row and to `audit.msg`.
- Legacy sync: map the canonical `claim_status` to an existing `claims.status` label so current
  screens/filters continue to work (§5). Skip the sync for pre-Hub collection statuses so the
  legacy CVO/Analyst screens are not disturbed.
- Commit before responding. `200` on acceptance (a `201` is allowed by the proposal but adds no
  value here); `202` is not used because acceptance is already durable.

**Responses**

`200 {"status":1,"message":"Record Received","claim_identity":"...","claim_status":"...","duplicate":false}`,
`400`, `401`, `403`, `409 {"status":0,"conflict":"...","reconciliation_required":true}`, `500`.

### 4.2 `POST /hwc/POST_Field_data.php` (update)

- Add optional `claim_reference_number`: trim, strip tags, max 64 chars; accept only when the token
  is authorised and the claim resolves. Add `$claim_reference_number` next to `$unique_identifier`
  (line 43) and `$claim_identity` (line 87).
- Persist to `claims.claim_reference_number` and `hwc_claim_state.claim_reference_number` in the
  same update that writes `unique_identifier`. Empty value must not erase an existing stored
  reference.
- Treat a repeated identical payload (same `sha256(body)`) as success: `200
  {"status":1,"message":"Record already received","duplicate":true}` — do not re-run file uploads,
  e-mails or history inserts.
- Corrected data after `Returned` is a legitimate re-submission: allow it, snapshot the previous
  row into `claims_history`, and set `hwc_claim_state.field_data_accepted_at` to the new receipt
  time (the new payload hash is recorded in `hwc_inbound_log`).
- Reject with `409` when `claim_identity` resolves to a claim whose stored `unique_identifier` or
  `claim_reference_number` belongs to a different claim, or when `hwc_claim_state.claim_status`
  is `CLOSED`.
- Replace the current indirect "already updated" `400` (the `cvo IS NOT NULL` branch at the tail)
  with the rules above; keep the phone/category sanity checks.
- Return `400` instead of `422` for missing payload fields, per the proposal's status table (flag
  in the cutover notes so Pula's retry logic treats it as a permanent failure).
- Make the claims update + history insert + audit insert a single transaction.
- Receiving data must not change approvals. Only set `field_data_accepted_at`; AIE readiness is
  decided in the status endpoint (data accepted **and** all three reviews `Approved`).

### 4.3 `GET /hwc-claim-details/` consumers (Pula-owned response)

Change only the consumers; the response shape is owned by the Pula repository.

- Add a small parser in `hwc_api.php`:
  `hwc_details_status($row)` returns `claim_status` if present else `progress_status`;
  `hwc_details_comment($row)` returns `claim_comments` if present else `progress_comment`.
- Update the reads in `pula_updates.php`, `pula_check_status_existing.php`,
  `pula_check_status_existing_manual.php`, `pula_updates_phone_numbers.php`.
- `pula_check_status_existing.php:140` currently copies Pula text into the legacy `claim_status`
  table; keep the mirror but add a dedicated `claim_status`/`claim_status_timestamp`/
  `payment_status` read into `hwc_claim_state` for the new vocabulary instead of overwriting
  legacy columns.
- Do not derive decision timestamps from the lookup time. Persist the source timestamps exactly as
  returned (`*_timestamp`), or leave them null.
- `amount_download_pula.php` / `animal_download_pula.php` read `amount`; no change needed, but they
  should tolerate `count: 0` / `results: []` (already assumed) and not write `paid` on empty.
- If the response includes `results` with Hub review fields, never echo them back to Mavuno through
  the workflow sender (the sender builds its payload from `hwc_claim_state`, not from this API).

### 4.4 `POST /hwc-workflow-status/` (new sender)

**Trigger points** — call `hwc_workflow_apply(...)` **after** the user action is committed, from:

| Event | Where | Review field | Resulting status |
|-------|-------|--------------|------------------|
| AIE approves | `change_c_status.php:157`, `change_flt_status.php:157`, `change_bul_status.php` | `aie_review` | `PENDING_PS_REVIEW` |
| AIE returns | same pages, once a `Returned` action is added (legacy pages only have Approved/Declined/Deferred) | `aie_review` | `PENDING_CLAIM_ANALYST_REVIEW` |
| AIE defers/declines | same pages | `aie_review` | `DEFERRED` |
| PS approves | `change_ps_status.php:157` | `ps_review` | `PENDING_CFO_REVIEW` |
| PS returns | same page, once a `Returned` action is added | `ps_review` | `PENDING_CLAIM_ANALYST_REVIEW` |
| PS defers/declines | same page | `ps_review` | `DEFERRED` |
| CFO approves | `cfo_t_a.php:234`, `change_bul_status.php:212` | `cfo_review` | `PENDING_HOA_REVIEW` |
| CFO defers/declines | same pages | `cfo_review` | `DEFERRED` |
| HOA/Finance approves | `change_bul_status.php` (`Approved By Finance`) | `hoa_review` | `APPROVED` |
| HOA/Finance defers/declines | same page | `hoa_review` | `DEFERRED` |
| Payment recorded / claim closed | `payment_file_upload.php:148` | none | `CLOSED` + payment status |
| Payment partially recorded | same page when `amount_paid < approved payable` | none | keep `APPROVED` |
| Explicit closure without full payment | payment/closure page | none | `CLOSED` + reason required |

`hwc_workflow_apply($dbc, $claimId, $reviewField, $decision, $comment, $decidedAtUtc)`:

1. Load/create and lock `hwc_claim_state`.
2. Validate the transition (prerequisites, no reversal of a newer decision, no edit after `CLOSED`
   except closing/reopening rules).
3. Set the review + timestamp and derive `claim_status` / `claim_status_timestamp` (§5).
4. Update `claims.status` to the legacy label.
5. Update `payment_status` / `payment_status_timestamp` when the event is a payment event
   (`claim_comments` mandatory when closing with `NOT_PAID` or `PARTIALLY_PAID`).
6. Build the full snapshot payload and insert into `hwc_delivery` in the same transaction.
7. Insert `audit` row and set `hwc_claim_state.last_callback_at`.

**Payload rules**

- Always include all four Hub reviews and their timestamps (null/null when not decided).
- Echo `incident_status` and its original timestamp exactly; never change screening.
- Never include `regional_review`, `kws_warden_review`, `claim_analyst_review`.
- `claim_status_timestamp` = when the status actually changed, not the send time.
- Preserve `payment_status` and its timestamp when only a review/status changes.
- `claim_comments` required for Returned/Deferred and for unpaid/partly paid closure.
- Timestamps in ISO-8601 UTC with a `Z` suffix.

**Response handling** (worker):

| Result | Action |
|--------|--------|
| `200`/`201` | mark `Sent` |
| `202` | mark `Sent` only if the body confirms durable acceptance; otherwise keep `Pending` |
| `400`, `401`, `403` | mark `Failed`, do **not** retry unchanged; raise for correction |
| `404`, `409` | mark `Failed`, flag reconciliation; do not retry unchanged |
| timeout, connection failure, `429`, `5xx` | retry per §7; honour `Retry-After` |
| identical accepted request | no duplicate action on the Mavuno side; stay `Sent` |

### 4.5 KWS report retirement

- Add `HWC_KWS_REPORT_ENABLED = false` to the integration config and wrap every
  `hwc-kws-report` call (six files listed in §2.4) so the request is never issued after cutover.
- Remove the scheduling/cron entries for those scripts; leave the historical `kws_form_report`
  data read-only.
- Warden decisions now arrive through `claims_status`; do not map them back onto the retired report
  flow.
- After cutover, delete the six callers in a follow-up change; Pula returns `410 Gone` if a stray
  call arrives.

---

## 5. Status vocabulary mapping

Canonical `claim_status` is authoritative in `hwc_claim_state`; the legacy label keeps the current
UI working.

| Canonical | Legacy `claims.status` written |
|-----------|-------------------------------|
| `PENDING_VO_ASSIGNMENT` | no write (Mavuno-owned stage) |
| `PENDING_DATA_COLLECTION` | no write |
| `PENDING_REGIONAL_REVIEW` | no write |
| `PENDING_KWS_WARDEN_REVIEW` | no write |
| `PENDING_CLAIM_ANALYST_REVIEW` | `Returned` |
| `PENDING_AIE_REVIEW` | no write |
| `PENDING_PS_REVIEW` (after AIE Approved) | `Approved By AIE` |
| `PENDING_CFO_REVIEW` (after PS Approved) | `Approved By PS` |
| `PENDING_HOA_REVIEW` (after CFO Approved) | `Approved By CFO` |
| `APPROVED` (after HOA/Finance Approved) | `Approved By Finance` |
| `DEFERRED` | `Deferred By AIE` / `Deferred By PS` / `Deferred By Finance` according to the deciding field |
| `CLOSED` | `Closed` |

Downstream decisions clear the later reviews: e.g. when AIE returns the claim, `ps_review`,
`cfo_review` and `hoa_review` go back to null/null; when PS returns, `cfo_review` and `hoa_review`
reset. `Approved` on `hoa_review` requires `aie`, `ps` and `cfo` all approved.

Compatibility: any label introduced here (`Returned`) must be added to the places that enumerate
`claims.status` (queue filters such as `ab_check_existing_statuses.php`, `bc_claims.php`,
`Downloads*.php`, `completed_cases.php`), otherwise returned claims silently drop out of the
worklists.

Payment status derivation in `payment_file_upload.php`:
- `0 paid` → `NOT_PAID`, timestamp null.
- `0 < sum(invoices.amount_paid) < approved payable` → `PARTIALLY_PAID`, timestamp = payment date.
- `sum(amount_paid) >= approved payable` → `FULLY_PAID`, timestamp = payment date.
- Approved payable = `claims.Approved_payment_Amount` when set, else `invoices.amount`, else
  `claims.estimated_amount`. Confirm the fallback order during implementation.
- `FULLY_PAID` never implies `CLOSED`; closure is a separate explicit update.

---

## 6. Database changes

One file: **`hwc_pula_api_2026_migration.sql`**. It adds:

1. `claims.claim_reference_number` (varchar 64, nullable) + index, and an index on
   `claims.claim_identity` (today lookups on this column are unindexed).
2. `hwc_claim_state` — canonical workflow snapshot per claim:
   identity/UUID/reference, incident status + timestamp, the three Mavuno reviews + timestamps, the
   four Hub reviews + timestamps, claim status + timestamp, payment status + timestamp, comments,
   field-data acceptance time, last inbound/callback times. Unique on `claim_identity`.
3. `hwc_delivery` — outbox: one row per status change, full JSON payload, hash, attempt count,
   next retry time, HTTP code/message, `Pending|Sent|Failed`. Unique on
   `(claim_identity, endpoint, payload_hash)` so a retry cannot duplicate a change, while a later
   change gets its own row and never erases an earlier failure.
4. `hwc_inbound_log` — inbound audit/idempotency: endpoint, claim identity, raw payload, hash,
   result, HTTP code, message, duplicate counter. Unique on `(endpoint, payload_hash)`.

The script is guarded with `information_schema` checks for the `ALTER TABLE` steps and
`CREATE TABLE IF NOT EXISTS` for the new objects, so it can be re-run safely. No data backfill:
`hwc_claim_state` rows are created on the first inbound or outbound event; screens continue to use
the legacy columns until then. If a manual backfill is wanted later, generate it from `claims` for
rows with a non-null `claim_identity`.

Rollback statements are at the bottom of the script, commented out.

---

## 7. Delivery, retries and observability

- **States**: `Pending` (queued/retrying), `Sent` (accepted), `Failed` (exhausted or permanent
  error). These live only in `hwc_delivery`, never in an API payload.
- **Dispatcher**: `hwc_workflow_dispatch.php`, CLI-runnable, scheduled every 5 minutes
  (cron on the Linux host, Task Scheduler on the dev host).
  Picks `Pending` rows where `next_retry_at IS NULL OR next_retry_at <= UTC_TIMESTAMP(3)`,
  max 50 per run, oldest first.
- **Ordering**: only the oldest unsent row per `claim_identity` is dispatched. A later change waits
  until the earlier one is `Sent` or `Failed`, so the receiver never sees a newer snapshot before
  an older one.
- **Retry budget**: initial attempt + 3 retries (`max_attempts = 4`). Default delay 60 minutes;
  honour `Retry-After`; increase to 1h → 2h → 4h if the team prefers the "increasing delay" clause
  over the explicit "interval of an hour". Configurable via constants.
- **Timeouts**: connect 10s, total 30s. `CURLOPT_FOLLOWLOCATION` off; verify TLS.
- **Auth**: log in once per dispatcher run with `pula_token_gen.php` logic, reuse for the batch;
  refresh on `401` once and retry the request (do not count the auth failure as an attempt).
- **Logging**: append to `logs/HWC_Workflow.log` (same `error_log(..., 3, LOG_FILE)` pattern as the
  repo) with claim identity, delivery id, attempt, HTTP code and response message. Never log full
  claimant PII; payloads stay in the DB, not in the log.
- **Ops queries**:
  - pending/failed counts grouped by claim and endpoint;
  - oldest pending row age (alert above 2 hours);
  - failed rows requiring reconciliation.
- **Durability**: the outbox row is committed with the status update. If the outbox insert fails,
  roll back the whole action so a decision can never exist without its callback record.

---

## 8. Security notes

- `pula_token_gen.php` contains production credentials in source control. Move them to a
  non-committed config (or environment variables) and rotate them as part of this work; the same
  applies to the hard-coded token in `api/Claims.php`.
- Validate the bearer token with `hash_equals`, reject missing/expired tokens, and keep the
  existing 7-day expiry policy (or shorten it for the new endpoint).
- Reject requests whose `source_of_data` is not `PULA` on the status endpoint.
- Put the public endpoints behind HTTPS only; do not expose `hwc_delivery` or `hwc_inbound_log`
  through the web root.
- Do not add secrets to `hwc_delivery.payload`.

---

## 9. Test plan (staging token, fixtures from the proposal)

**Inbound status**
1. Happy path: all three Mavuno approvals, `PENDING_AIE_REVIEW`, `Valid` → `200`, state/legacy/audit
   rows written, timestamps preserved.
2. Identical retry (same body) → `200 duplicate`, no second audit row, no file/email actions.
3. `PENDING_AIE_REVIEW` with a missing approval → `400`.
4. `Returned` without comments → `400`; with comments → `200` and the later reviews reset.
5. `PENDING_KWS_WARDEN_REVIEW` without `regional_review=Approved` → `400`.
6. `Deferred` → `DEFERRED`; a subsequent approval attempt → `409`.
7. Mavuno tries to set `aie_review`/`payment_status`/`CLOSED` → `409`.
8. Older timestamp than stored → `409`, stored values unchanged.
9. `incident_status=Invalid` → status frozen, comments required.
10. `Test` on a claim that does not exist in the Hub → `400`.
11. Bad/expired token → `401`/`403`; malformed JSON → `400`.

Group-scoped payload cases (the point above):

- Screening-only (`incident_status` + timestamp) → `200`; review-only
  (`regional_review` + timestamp) → `200`; status-only (`claim_status` + timestamp)
  → `200`; `Test` status-only with a reason → `200`. Other groups stay untouched.
- Identity + comments only → `400`; orphan `*_timestamp` without its value → `400`.
- Unchanged review echoed without its timestamp → `200`, stored timestamp preserved.
- Full 13-field snapshot → `200` (backwards compatible, not mandatory).

**Field data**
12. Existing payload + `claim_reference_number` → stored on `claims` and state.
13. Same payload twice → `200 duplicate`, no duplicate history/email.
14. Corrected payload after `Returned` → accepted, history snapshot written.
15. Identity/reference mismatch or `CLOSED` claim → `409`.
16. Missing required fields → `400`.

**Outbound workflow**
17. AIE Approved → one outbox row, payload contains all four Hub keys with nulls, `incident_status`
    echoed, `claim_status=PENDING_PS_REVIEW`.
18. Worker success → `Sent`, attempts 1.
19. Mavuno `500` → stays `Pending`, `next_retry_at` ~+60m; after 4 attempts → `Failed`.
20. Mavuno `400`/`404`/`409` → `Failed` immediately, no repeated sends.
21. `429` with `Retry-After` → next attempt honours the header.
22. Duplicate identical callback after `Sent` → no state change, no duplicate audit.
23. Partial payment → `PARTIALLY_PAID` with payment timestamp; closure → `CLOSED` with reason.
24. `FULLY_PAID` without `CLOSED` → claim stays `APPROVED`.

**Regression**
25. Legacy screens still show the expected statuses after sync.
26. `hwc-claim-details` consumers work against a mocked old and new response.
27. `amount_download_pula.php` does not overwrite `paid` on `count: 0`.

---

## 10. Rollout sequence

1. **Phase 0 (DB)**: run the migration on staging, then production. No code depends on it yet.
2. **Phase 1 (module)**: add `hwc_api.php` helpers, tests for UTC conversion, hashing, vocabulary
   validation; no routes enabled.
3. **Phase 2 (status receiver)**: deploy `claims_status.php` + rewrite; keep Mavuno's caller
   disabled. Exercise with a staging token and the proposal fixtures.
4. **Phase 3 (field data)**: update `POST_Field_data.php` for `claim_reference_number`,
   idempotency and status codes; verify against Pula's current payload before enabling.
5. **Phase 4 (outbound)**: deploy `hwc_workflow_apply` + dispatcher, but with
   `HWC_WORKFLOW_CALLBACK_ENABLED=false` (rows accumulate as `Pending`). Enable once Mavuno's
   receiver is live; drain the queue.
6. **Phase 5 (consumers)**: ship the tolerant readers for the updated claim-details response; switch
   Pula's response on when both sides are ready.
7. **Phase 6 (KWS)**: set `HWC_KWS_REPORT_ENABLED=false`, remove the jobs, confirm no calls for one
   week, then delete the six call sites.
8. **Phase 7 (monitor)**: dashboard for pending/failed deliveries and inbound rejects; reconcile
   conflicts weekly until clean.

---

## 11. Assumptions and open questions

1. **Routing**: is `/hwc/claims_status` (no extension) served by an existing Apache rewrite, or
   should it ship as `claims_status.php`? Confirm with infra before implementing the `.htaccess`.
2. **Unknown claim on the status endpoint**: the proposal lists no `404`. Plan uses `400` with a
   clear message; confirm `404` is acceptable instead.
3. **Field-data missing fields**: proposal says `400`, current code returns `422`. Plan switches to
   `400`; confirm Pula treats it as a permanent failure.
4. **CWCC**: the legacy Hub has `Approved/Declined/Deferred By CWCC`. The proposal has no Hub-side
   CWCC review and forbids Hub callbacks from carrying Mavuno review fields. If CWCC still
   operates, its decision must be represented as the Mavuno `regional_review` — needs a decision
   from Kimutai/Evan.
5. **HOA vs Finance**: assumed the Hub's "Finance" approval is the HOA decision. Confirm.
6. **Reopening**: the proposal allows reopening a `DEFERRED` or `CLOSED` claim, but no endpoint or
   payload field defines who can reopen and how. Plan blocks progress until a Hub decision flips the
   status; confirm the exact allowed transitions.
7. **Retry cadence**: "3 retries at an interval of an hour" vs "increasing delays". Plan defaults to
   hourly and makes backoff configurable.
8. **Payment amount basis**: which figure is the "approved payable amount" for partial/full
   determination (`Approved_payment_Amount`, invoice amount, or estimate)? Plan falls back in that
   order; confirm with finance.
9. **`claim_identity` uniqueness**: `claims` has no unique constraint on it. The new state table
   enforces uniqueness; duplicate identities in existing data must be reconciled before the first
   state row is created for an affected claim.
10. **Human Death/Injury payload**: the proposal explicitly leaves this alignment open (Kimutai and
    Evan). Do not enable the status/field-data contract for those categories until agreed.
11. **`claim_reference_number` format**: treated as an opaque string up to 64 chars. If USSD
    references are numeric-only or have a checksum, add a validation rule.
12. **`hwc-kws-report` cutover date**: the retirement must be coordinated with Pula so no in-flight
    report is lost; the document does not give a date.
