<?php
// =====================================================================
// ADMIN BOOTSTRAP
// Required at the very top of EVERY admin page. It:
//   1) connects to the database (re-uses the site's config/dbcon.php)
//   2) starts the session (re-uses the site's includes/auth.php)
//   3) blocks anyone who is not logged in as an admin
//   4) defines small helper functions shared by all admin pages
// =====================================================================

require_once __DIR__ . '/../../config/dbcon.php';
require_once __DIR__ . '/../../includes/auth.php';

// config/db.example.php calls the connection $pdo, the rest of the site uses $dbh
if (!isset($dbh) && isset($pdo)) {
    $dbh = $pdo;
}

// ---------- paths for uploaded images ----------
define('SITE_ROOT', dirname(__DIR__, 2));

define('UNI_LOGO_DIR', SITE_ROOT . '/assests/images/uni_logos');   // where files are saved on disk
define('UNI_LOGO_URL', '../assests/images/uni_logos/');            // how admin pages link to them

define('NEWS_IMG_DIR', SITE_ROOT . '/assests/images/news');
define('NEWS_IMG_URL', '../assests/images/news/');

define('MAX_IMAGE_BYTES', 5 * 1024 * 1024);   // 5 MB

// ---------- security headers for every admin page ----------
header('X-Frame-Options: DENY');              // can't be embedded in another site (clickjacking)
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');            // browser won't cache admin pages

// ---------- access control ----------
if (!isLoggedIn()) {
    header('Location: ../signin.php');
    exit;
}

// Re-check the role in the DATABASE on every request (not only the session),
// so taking away someone's admin role works immediately.
$adminCheck = $dbh->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
$adminCheck->execute([currentUserId()]);
$adminUser = $adminCheck->fetch();

if (!$adminUser) {
    // the account was deleted while logged in
    logoutUser();
    header('Location: ../signin.php');
    exit;
}

if ($adminUser['role'] !== 'admin') {
    http_response_code(403);
    exit('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>403</title></head>'
       . '<body style="font-family:sans-serif;text-align:center;padding:80px">'
       . '<h1>403 &ndash; Access denied</h1>'
       . '<p>You need an admin account to open the admin panel.</p>'
       . '<p><a href="../index.php">Back to the website</a></p></body></html>');
}

// =====================================================================
// HELPER FUNCTIONS
// =====================================================================

// Escape any value before printing it into HTML (prevents XSS)
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// One-time messages ("University saved.") shown on the next page load
function flash($type, $message) {
    $_SESSION['admin_flash'][] = ['type' => $type, 'message' => $message];
}

function takeFlashes() {
    $messages = $_SESSION['admin_flash'] ?? [];
    unset($_SESSION['admin_flash']);
    return $messages;
}

// Safe readers for GET / POST values
function getInt($key) {
    return (isset($_GET[$key]) && is_string($_GET[$key]) && ctype_digit($_GET[$key]))
        ? (int)$_GET[$key] : 0;
}

function getString($key) {
    return (isset($_GET[$key]) && is_string($_GET[$key])) ? trim($_GET[$key]) : '';
}

function postInt($key) {
    $value = trim(postValue($key));          // postValue() comes from includes/auth.php
    return ctype_digit($value) ? (int)$value : 0;
}

// Every POST form carries a CSRF token; stop here if it's missing or wrong
function requireCsrf($backUrl) {
    if (!verifyCsrf(postValue('csrf_token'))) {
        flash('error', 'Your session expired or the form was invalid. Please try again.');
        redirect($backUrl);
    }
}

// Mark an <option> as selected
function selected($a, $b) {
    return (string)$a === (string)$b ? ' selected' : '';
}

// Print a list of validation errors
function renderErrors(array $errors) {
    if (!$errors) {
        return;
    }
    echo '<div class="admin-alert admin-alert-error" role="alert"><i data-lucide="alert-circle"></i><ul>';
    foreach ($errors as $error) {
        echo '<li>' . e($error) . '</li>';
    }
    echo '</ul></div>';
}

// Was this PDOException caused by a UNIQUE key (duplicate value)?
function isDuplicateError(PDOException $e) {
    return isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062;
}

// Shorten long text for tables
function shorten($text, $length = 80) {
    $text = trim(preg_replace('/\s+/', ' ', (string)$text));
    if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $length) {
        return mb_substr($text, 0, $length, 'UTF-8') . '…';
    }
    return $text;
}

// ---------- image uploads ----------

/**
 * Saves an uploaded image from <input type="file" name="$field">.
 * Returns the new file name, or null when no file was chosen / on error.
 * On error, $error is filled with a message.
 */
function handleImageUpload($field, $targetDir, $prefix, &$error) {
    $error = null;

    if (empty($_FILES[$field]) || !is_array($_FILES[$field])
        || !is_int($_FILES[$field]['error'] ?? null)
        || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;   // nothing uploaded, that's fine
    }

    $file = $_FILES[$field];

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        $error = 'The image is too large.';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'The image could not be uploaded (error code ' . $file['error'] . ').';
        return null;
    }
    if ($file['size'] > MAX_IMAGE_BYTES) {
        $error = 'The image must be smaller than 5 MB.';
        return null;
    }

    // check the real file content, not just the extension
    $info    = @getimagesize($file['tmp_name']);
    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    if ($info === false || !isset($allowed[$info[2]])) {
        $error = 'Only JPG, PNG, GIF or WEBP images are allowed.';
        return null;
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        $error = 'The upload folder does not exist and could not be created.';
        return null;
    }

    // random file name: users can't overwrite existing files or guess names
    $fileName = $prefix . date('Ymd') . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$info[2]];

    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $fileName)) {
        $error = 'The image could not be saved on the server.';
        return null;
    }

    return $fileName;
}

// Delete an old image file (basename() stops "../../" tricks)
function deleteImage($dir, $fileName) {
    $fileName = basename((string)$fileName);
    if ($fileName === '' || $fileName === '.' || $fileName === '..') {
        return;
    }
    $path = $dir . '/' . $fileName;
    if (is_file($path)) {
        @unlink($path);
    }
}

// ---------- dropdown data used by several pages ----------

function fetchUniversityOptions($dbh) {
    return $dbh->query('SELECT id, name FROM universities ORDER BY name')->fetchAll();
}

function fetchCollegeOptions($dbh) {
    return $dbh->query(
        'SELECT c.id, c.name, c.university_id, u.name AS university_name
         FROM colleges c
         JOIN universities u ON u.id = c.university_id
         ORDER BY u.name, c.name'
    )->fetchAll();
}

function fetchCategoryOptions($dbh) {
    return $dbh->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
}
