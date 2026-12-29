<?php
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../data/content.php';
$ajax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function fail(string $msg, array $errors = [], int $code = 422): never {
    global $ajax;
    if ($ajax) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'message' => $msg, 'errors' => $errors]);
    } else {
        $_SESSION['notice'] = $msg;
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = array_filter($_POST, 'is_string');
        header('Location: ../index.php#enquiry', true, 303);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../index.php'); exit; }
if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf_token(), $_POST['csrf'])) fail('Your session expired. Reload the page and try again.', [], 403);
// Spam: honeypot, too-fast submit, one per minute
if (!empty($_POST['website']) || time() - ($_SESSION['shown'] ?? time()) < 3) fail('Please wait a few seconds and try again.', [], 429);
if (time() - ($_SESSION['sent'] ?? 0) < 60) fail('Please wait a minute before sending again.', [], 429);

[$d, $errors] = validate($_POST, $programs);
if ($errors) fail('Please fix the highlighted fields.', $errors);

try {
    db()->prepare('INSERT INTO leads (name,email,company,phone,team_size,interest,message) VALUES (:name,:email,:company,:phone,:team_size,:interest,:message)')->execute($d);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    fail('We could not save your enquiry. Please try again later.', [], 500);
}

$mailed = function_exists('mail') && @mail(MAIL_TO, 'New training enquiry', implode("\n", $d));
$_SESSION['sent'] = time();
$_SESSION['thanks'] = $mailed ? 'Your enquiry has been received.' : 'Your enquiry is saved. Our email notice could not be sent, but you do not need to resend it.';
if ($ajax) {
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'message' => $_SESSION['thanks'], 'redirect' => 'thank-you.php']);
} else {
    header('Location: ../thank-you.php', true, 303);
}
