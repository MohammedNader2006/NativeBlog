<?php
// Copy this file to config/mail.php and fill in your own SMTP credentials.
// config/mail.php is listed in .gitignore and must NEVER be committed.

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);

define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-16-char-app-password'); // Google "App password", not your real password

define('MAIL_FROM_ADDRESS', 'your-email@gmail.com');
define('MAIL_FROM_NAME', 'Native Blog');
