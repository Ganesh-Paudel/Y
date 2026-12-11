<?php
function connectDatabase(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // Defaults for a local XAMPP installation only.
    $db = new mysqli(
        getenv('DB_HOST') ?: '127.0.0.1',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') === false ? '' : getenv('DB_PASSWORD'),
        'user_auth',
        (int)(getenv('DB_PORT') ?: 3306)
    );
    $db->set_charset('utf8mb4');
    return $db;
}
