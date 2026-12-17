<?php
// Copy this file to config.local.php in the same folder and fill in the real values.
// Git ignores config.local.php. Never commit it.
return [
    'CR8_DB_HOST' => 'localhost',
    'CR8_DB_USER' => 'your_database_user',
    'CR8_DB_PASSWORD' => 'your_database_password',
    'CR8_DB_NAME' => 'your_database_name',

    // Needed only for password-reset emails.
    'CR8_APP_URL' => 'https://cr8.dcism.org',
    'CR8_SMTP_USERNAME' => '',
    'CR8_SMTP_PASSWORD' => '',
    'CR8_SMTP_FROM' => '',
];
