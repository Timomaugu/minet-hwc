-- ============================================================================
-- HWC PULA 2026 - Claims Hub API migration
-- ----------------------------------------------------------------------------
-- Target DB  : `hwc` (MySQL 8 / MariaDB 10.4+)
-- Companion  : HWC_PULA_API_2026_IMPLEMENTATION_PLAN.md
--
-- What this file does
--   1. claims: add claim_reference_number + supporting indexes
--   2. hwc_claim_state   - canonical workflow/review/payment snapshot per claim
--   3. hwc_delivery      - outbox for Claims Hub -> Mavuno workflow callbacks
--   4. hwc_inbound_log   - inbound idempotency / request audit
--
-- Notes
--   * All *_timestamp columns store UTC. The application converts to/from
--     ISO-8601 (`2026-10-15T06:00:00Z`) at the API boundary.
--   * The ALTER steps are guarded through information_schema so this file can
--     be re-run without "duplicate column/index" errors.
--   * No FOREIGN KEY constraints, matching the existing schema style.
--   * No data backfill: hwc_claim_state rows are created on the first API
--     event for a claim. Existing screens keep using claims.status.
--   * Run as a user with ALTER, CREATE, INDEX privileges.
-- ============================================================================

-- If your client does not connect to the right database, uncomment:
-- USE `hwc`;

-- ----------------------------------------------------------------------------
-- 0. Preflight: confirm the expected base tables exist
-- ----------------------------------------------------------------------------
SELECT
    SUM(TABLE_NAME = 'claims')       AS has_claims,
    SUM(TABLE_NAME = 'audit')        AS has_audit,
    SUM(TABLE_NAME = 'inter_tokens') AS has_inter_tokens
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('claims', 'audit', 'inter_tokens');


-- ============================================================================
-- 1. claims: USSD reference number and lookup indexes
-- ============================================================================

-- 1.1 claim_reference_number (optional field from VO Collected Data Submission)
SET @col_exists := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'claims'
      AND COLUMN_NAME = 'claim_reference_number'
);
SET @ddl := IF(@col_exists = 0,
    'ALTER TABLE `claims`
       ADD COLUMN `claim_reference_number` VARCHAR(64) NULL DEFAULT NULL
       AFTER `claim_identity`',
    'SELECT ''skipped: claims.claim_reference_number already exists'' AS note');
PREPARE stmt_hwc_1 FROM @ddl;
EXECUTE stmt_hwc_1;
DEALLOCATE PREPARE stmt_hwc_1;

-- 1.2 index for reference-number lookups
SET @idx_exists := (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'claims'
      AND INDEX_NAME = 'idx_claim_reference_number'
);
SET @ddl := IF(@idx_exists = 0,
    'ALTER TABLE `claims`
       ADD KEY `idx_claim_reference_number` (`claim_reference_number`)',
    'SELECT ''skipped: idx_claim_reference_number already exists'' AS note');
PREPARE stmt_hwc_2 FROM @ddl;
EXECUTE stmt_hwc_2;
DEALLOCATE PREPARE stmt_hwc_2;

-- 1.3 claims.claim_identity is used by both inbound endpoints but is unindexed
SET @idx_exists := (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'claims'
      AND INDEX_NAME = 'idx_claim_identity'
);
SET @ddl := IF(@idx_exists = 0,
    'ALTER TABLE `claims`
       ADD KEY `idx_claim_identity` (`claim_identity`)',
    'SELECT ''skipped: idx_claim_identity already exists'' AS note');
PREPARE stmt_hwc_3 FROM @ddl;
EXECUTE stmt_hwc_3;
DEALLOCATE PREPARE stmt_hwc_3;


-- ============================================================================
-- 2. hwc_claim_state
--    One row per claims.idclaims. Canonical copy of the HWC 2026 vocabulary:
--    incident screening, the three Mavuno reviews, the four Claims Hub reviews,
--    claim status, payment status and their source timestamps.
-- ============================================================================
CREATE TABLE IF NOT EXISTS `hwc_claim_state` (
    `claim_id`                      INT(11)      NOT NULL,
    `claim_identity`                VARCHAR(45)  NOT NULL COMMENT 'Hub task identity, e.g. TAS-EXAMPLE-001',
    `unique_identifier`             VARCHAR(145) DEFAULT NULL COMMENT 'Mavuno claim UUID (VO payload)',
    `claim_reference_number`        VARCHAR(64)  DEFAULT NULL COMMENT 'USSD-generated reference',

    -- Screening (Mavuno-owned)
    `incident_status`               VARCHAR(16)  DEFAULT NULL COMMENT 'Valid | Invalid | Test',
    `incident_status_timestamp`     DATETIME(3)  DEFAULT NULL,

    -- Mavuno reviews (Mavuno-owned)
    `regional_review`               VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `regional_review_timestamp`     DATETIME(3)  DEFAULT NULL,
    `kws_warden_review`             VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `kws_warden_review_timestamp`   DATETIME(3)  DEFAULT NULL,
    `claim_analyst_review`          VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `claim_analyst_review_timestamp` DATETIME(3) DEFAULT NULL,

    -- Claims Hub reviews (Hub-owned)
    `aie_review`                    VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `aie_review_timestamp`          DATETIME(3)  DEFAULT NULL,
    `ps_review`                     VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `ps_review_timestamp`           DATETIME(3)  DEFAULT NULL,
    `cfo_review`                    VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `cfo_review_timestamp`          DATETIME(3)  DEFAULT NULL,
    `hoa_review`                    VARCHAR(16)  DEFAULT NULL COMMENT 'NULL | Approved | Returned | Deferred',
    `hoa_review_timestamp`          DATETIME(3)  DEFAULT NULL,

    -- Overall workflow status
    `claim_status`                  VARCHAR(32)  DEFAULT NULL COMMENT 'PENDING_* | DEFERRED | APPROVED | CLOSED',
    `claim_status_timestamp`        DATETIME(3)  DEFAULT NULL,

    -- Payment (Hub-owned, independent of approval/closure)
    `payment_status`                VARCHAR(16)  NOT NULL DEFAULT 'NOT_PAID' COMMENT 'NOT_PAID | PARTIALLY_PAID | FULLY_PAID',
    `payment_status_timestamp`      DATETIME(3)  DEFAULT NULL,

    `claim_comments`                TEXT         DEFAULT NULL,

    -- Integration bookkeeping
    `field_data_accepted_at`        DATETIME(3)  DEFAULT NULL COMMENT 'Last accepted VO collected-data receipt (UTC)',
    `last_inbound_at`               DATETIME(3)  DEFAULT NULL,
    `last_callback_at`              DATETIME(3)  DEFAULT NULL,
    `created_at`                    DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    `updated_at`                    DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),

    PRIMARY KEY (`claim_id`),
    UNIQUE KEY `uniq_hwc_claim_identity` (`claim_identity`),
    KEY `idx_hwc_state_claim_status` (`claim_status`),
    KEY `idx_hwc_state_payment_status` (`payment_status`),
    KEY `idx_hwc_state_claim_status_ts` (`claim_status_timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='HWC 2026 canonical workflow snapshot (UTC timestamps)';


-- ============================================================================
-- 3. hwc_delivery
--    Outbox for Claims Hub -> Mavuno `/api/hwc-workflow-status/`.
--    One row per status change. The payload snapshot and its timestamps are
--    frozen at enqueue time so retries resend the original change time.
--    status: Pending | Sent | Failed
-- ============================================================================
CREATE TABLE IF NOT EXISTS `hwc_delivery` (
    `id`                BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `claim_id`          INT(11)      NOT NULL,
    `claim_identity`    VARCHAR(45)  NOT NULL,
    `endpoint`          VARCHAR(64)  NOT NULL DEFAULT 'hwc-workflow-status',
    `method`            VARCHAR(6)   NOT NULL DEFAULT 'POST',
    `payload`           LONGTEXT     NOT NULL COMMENT 'Exact JSON body sent on every attempt',
    `payload_hash`      CHAR(64)     NOT NULL COMMENT 'sha256(payload)',
    `payload_version`   SMALLINT(5)  UNSIGNED NOT NULL DEFAULT 1,
    `status`            VARCHAR(10)  NOT NULL DEFAULT 'Pending' COMMENT 'Pending | Sent | Failed',
    `attempts`          TINYINT(3)   UNSIGNED NOT NULL DEFAULT 0,
    `max_attempts`      TINYINT(3)   UNSIGNED NOT NULL DEFAULT 4 COMMENT 'initial + 3 retries',
    `last_attempt_at`   DATETIME(3)  DEFAULT NULL,
    `next_retry_at`     DATETIME(3)  DEFAULT NULL COMMENT 'NULL = eligible now',
    `http_code`         SMALLINT(5)  DEFAULT NULL,
    `response_message`  TEXT         DEFAULT NULL,
    `created_at`        DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    `updated_at`        DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),

    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_hwc_delivery_change` (`claim_identity`, `endpoint`, `payload_hash`),
    KEY `idx_hwc_delivery_dispatch` (`status`, `next_retry_at`),
    KEY `idx_hwc_delivery_claim` (`claim_id`, `created_at`),
    KEY `idx_hwc_delivery_identity_order` (`claim_identity`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='Outbound HWC workflow callback outbox';


-- ============================================================================
-- 4. hwc_inbound_log
--    Idempotency and audit for inbound Mavuno requests
--    (/hwc/claims_status and /hwc/POST_Field_data.php).
--    The unique key makes an identical retry a no-op: duplicate_count is
--    incremented and the caller gets a success response.
-- ============================================================================
CREATE TABLE IF NOT EXISTS `hwc_inbound_log` (
    `id`                 BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `endpoint`           VARCHAR(64)  NOT NULL COMMENT 'claims_status | POST_Field_data',
    `claim_identity`     VARCHAR(45)  DEFAULT NULL,
    `unique_identifier`  VARCHAR(145) DEFAULT NULL COMMENT 'Raw identifier received in the payload',
    `payload`            LONGTEXT     NOT NULL,
    `payload_hash`       CHAR(64)     NOT NULL COMMENT 'sha256(raw request body)',
    `result`             VARCHAR(16)  NOT NULL DEFAULT 'accepted' COMMENT 'accepted | duplicate | conflict | rejected',
    `http_code`          SMALLINT(5)  NOT NULL DEFAULT 200,
    `response_message`   VARCHAR(255) DEFAULT NULL,
    `duplicate_count`    INT(10) UNSIGNED NOT NULL DEFAULT 0,
    `received_at`        DATETIME(3)  NOT NULL DEFAULT CURRENT_TIMESTAMP(3),

    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_hwc_inbound_request` (`endpoint`, `payload_hash`),
    KEY `idx_hwc_inbound_claim` (`claim_identity`, `received_at`),
    KEY `idx_hwc_inbound_result` (`result`, `received_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='Inbound HWC request log / idempotency keys';


-- ============================================================================
-- 5. Verification
-- ============================================================================
SELECT
    TABLE_NAME,
    ENGINE,
    TABLE_COLLATION
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('hwc_claim_state', 'hwc_delivery', 'hwc_inbound_log');

SELECT
    TABLE_NAME,
    COLUMN_NAME,
    COLUMN_TYPE,
    IS_NULLABLE,
    COLUMN_DEFAULT
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'claims'
  AND COLUMN_NAME = 'claim_reference_number';

-- Latest delivery state per claim + endpoint (useful for operations):
-- SELECT d.*
-- FROM hwc_delivery d
-- JOIN (
--     SELECT claim_identity, endpoint, MAX(id) AS max_id
--     FROM hwc_delivery
--     GROUP BY claim_identity, endpoint
-- ) latest
--   ON latest.max_id = d.id
-- ORDER BY d.id DESC;


-- ============================================================================
-- 6. Rollback (only if this migration must be undone)
--    WARNING: drops the new integration data. Run deliberately, as a unit.
-- ============================================================================
-- DROP TABLE IF EXISTS `hwc_inbound_log`;
-- DROP TABLE IF EXISTS `hwc_delivery`;
-- DROP TABLE IF EXISTS `hwc_claim_state`;
--
-- ALTER TABLE `claims` DROP INDEX `idx_claim_identity`;
-- ALTER TABLE `claims` DROP INDEX `idx_claim_reference_number`;
-- ALTER TABLE `claims` DROP COLUMN `claim_reference_number`;
