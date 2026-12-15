<?php
/**
 * Legacy include contract: sets $data to a Mavuno API token.
 *
 * Historically this file hard-coded the *staging* login URL while the workflow
 * callback pointed at production, so the dispatcher authenticated against the
 * wrong host. The URL, credentials and timeouts now come from the single
 * integration config (HWC_MAVUNO_API_BASE). Set HWC_MAVUNO_USERNAME /
 * HWC_MAVUNO_PASSWORD in the environment and rotate the legacy password.
 */

require_once __DIR__ . '/hwc_mavuno_auth.php';

$data = hwc_mavuno_login();
