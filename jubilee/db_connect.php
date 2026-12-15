<?php
/**
 * Backwards-compatible shim for jubilee/*.php, which include "db_connect.php"
 * by name. The old PortalUser account no longer exists; all connection details
 * now come from the single shared ds/db_connect.php.
 */
require_once __DIR__ . '/../ds/db_connect.php';