<?php

declare(strict_types=1);

// Read database settings from the process environment. Do not store real
// credentials in this file or commit them to the project repository.
return [
    'host' => getenv('NOTESPACE_DB_HOST') ?: 'localhost',
    'database' => getenv('NOTESPACE_DB_NAME') ?: 'notespace',
    'username' => getenv('NOTESPACE_DB_USER') ?: '',
    'password' => getenv('NOTESPACE_DB_PASSWORD') ?: '',
];
