<?php
// MySQL connection (these are the XAMPP defaults)
const DB_HOST = '127.0.0.1';
const DB_NAME = 'supper_club';
const DB_USER = 'root';
const DB_PASS = '';

// Admin login. The default password is "supperclub". To change it, run:
//   php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
// and paste the result below.
const ADMIN_USER = 'admin';
const ADMIN_PASSWORD_HASH = '$2y$10$fk0xpqrqR6ySUtCR1ZPQMedxDApr4XusOYO0/llPXC8VPsGZBqxjO';

const MAX_SEATS_PER_BOOKING = 8;
