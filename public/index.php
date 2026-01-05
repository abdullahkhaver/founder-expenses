<?php
session_start();

// Load core config
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../app/Middleware/auth.php';
// Load router
require_once __DIR__ . '/../app/Helpers/router.php';

// Dispatch request
route();
