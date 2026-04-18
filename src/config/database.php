<?php

function getDatabaseConnection(): mysqli
{
    $host = getenv('DB_HOST') ?: 'db';
    $database = getenv('DB_NAME') ?: 'devops_shop';
    $username = getenv('DB_USER') ?: 'devops_user';
    $password = getenv('DB_PASSWORD') ?: 'devops_pass';
    $port = (int) (getenv('DB_PORT') ?: 3306);

    $attempts = 10;
    $delaySeconds = 2;
    $connection = null;

    for ($attempt = 1; $attempt <= $attempts; $attempt++) {
        $connection = @new mysqli($host, $username, $password, $database, $port);

        if (!$connection->connect_errno) {
            $connection->set_charset('utf8mb4');
            return $connection;
        }

        if ($attempt < $attempts) {
            sleep($delaySeconds);
        }
    }

    http_response_code(500);
    die('Database connection failed: ' . $connection->connect_error);
}
