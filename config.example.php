<?php
// Copy this file to config.local.php (ignored by Git) and put the real values there, never in a committed file.
// Without config.local.php, db_connect.php reads the environment variables of the same names.
return [
    'DB_HOST' => 'localhost',
    'DB_USER' => 'atlas_app',
    'DB_PASSWORD' => 'change-me',
    'DB_NAME' => 'atlasmoney',
];
