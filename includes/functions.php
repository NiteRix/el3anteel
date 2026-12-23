<?php
require __DIR__ . '/config.php';
require __DIR__ . '/data.php';

session_start();

// If something unexpected fails (usually the database), log it and show a short message.
set_exception_handler(function (Throwable $ex) {
    error_log($ex);
    http_response_code(500);
    echo 'Something went wrong. If you run this site, check that MySQL is on, database.sql is imported and includes/config.php is right.';
});

const STATUSES = ['pending', 'confirmed', 'cancelled'];

/** Escape text before printing it in HTML. */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** One shared MySQL connection. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Dinners that have not happened yet, soonest first. */
function upcoming_dinners(array $dinners): array
{
    $upcoming = array_filter($dinners, fn($d) => $d['date'] >= date('Y-m-d'));
    uasort($upcoming, fn($a, $b) => strcmp($a['date'], $b['date']));
    return $upcoming;
}

function nice_date(string $date): string
{
    return date('l j F Y', strtotime($date));
}

/* ---------- Form security (CSRF token) ---------- */

function csrf_field(): string
{
    $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', post('csrf')) || post('csrf') === '') {
        http_response_code(400);
        exit('This form has expired. Go back, refresh the page and try again.');
    }
}

/* ---------- Admin login ---------- */

function require_admin(): void
{
    if (empty($_SESSION['is_admin'])) {
        redirect('admin_login.php');
    }
}

/* ---------- Reservations ---------- */

/** A text value from the submitted form. */
function post(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Read the reservation fields from the submitted form. */
function reservation_from_post(): array
{
    return [
        'dinner' => post('dinner'),
        'name'   => post('name'),
        'email'  => post('email'),
        'phone'  => post('phone'),
        'seats'  => post('seats'),
        'notes'  => post('notes'),
    ];
}

/** Returns an array of field => error message. An empty array means everything is valid. */
function validate_reservation(array $r, array $allowed_dinners): array
{
    $errors = [];
    if (!isset($allowed_dinners[$r['dinner']])) {
        $errors['dinner'] = 'Choose a dinner from the list.';
    }
    if ($r['name'] === '' || mb_strlen($r['name']) > 100) {
        $errors['name'] = 'Enter your name, up to 100 characters.';
    }
    if (!filter_var($r['email'], FILTER_VALIDATE_EMAIL) || strlen($r['email']) > 150) {
        $errors['email'] = 'Enter an email address like name@example.com.';
    }
    if (!preg_match('/^[0-9+() -]{7,30}$/', $r['phone'])) {
        $errors['phone'] = 'Enter a phone number with at least 7 digits.';
    }
    if (!ctype_digit($r['seats']) || $r['seats'] < 1 || $r['seats'] > MAX_SEATS_PER_BOOKING) {
        $errors['seats'] = 'Choose between 1 and ' . MAX_SEATS_PER_BOOKING . ' seats.';
    }
    if (mb_strlen($r['notes']) > 500) {
        $errors['notes'] = 'Keep notes under 500 characters.';
    }
    return $errors;
}

/** Seats still free at a dinner. Pass a reservation id to leave that booking out of the count. */
function seats_left(string $dinner, int $ignore_id = 0): int
{
    global $dinners;
    $stmt = db()->prepare(
        "SELECT COALESCE(SUM(seats), 0) FROM reservations
         WHERE dinner = ? AND status <> 'cancelled' AND id <> ?"
    );
    $stmt->execute([$dinner, $ignore_id]);
    return max(0, ($dinners[$dinner]['seats'] ?? 0) - (int) $stmt->fetchColumn());
}

/**
 * Add a reservation (id 0) or update an existing one.
 * Returns false if the dinner does not have enough seats left.
 */
function save_reservation(array $r, string $status, int $id = 0): bool
{
    // The lock stops two people taking the last seats at the same moment.
    if (!db()->query("SELECT GET_LOCK('supper_club_seats', 10)")->fetchColumn()) {
        throw new PDOException('Could not get the seat lock.');
    }
    try {
        if ($status !== 'cancelled' && $r['seats'] > seats_left($r['dinner'], $id)) {
            return false;
        }
        $values = [$r['dinner'], $r['name'], $r['email'], $r['phone'], $r['seats'], $r['notes'], $status];
        if ($id === 0) {
            $sql = 'INSERT INTO reservations (dinner, name, email, phone, seats, notes, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)';
        } else {
            $sql = 'UPDATE reservations
                    SET dinner = ?, name = ?, email = ?, phone = ?, seats = ?, notes = ?, status = ?
                    WHERE id = ?';
            $values[] = $id;
        }
        db()->prepare($sql)->execute($values);
        return true;
    } finally {
        db()->query("SELECT RELEASE_LOCK('supper_club_seats')")->fetchColumn();
    }
}

function find_reservation(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM reservations WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
