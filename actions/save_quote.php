<?php

require "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Geçersiz istek.");
}

$fullName = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$service = trim($_POST["service"] ?? "");
$message = trim($_POST["message"] ?? "");

if (
    $fullName === "" ||
    $email === "" ||
    $phone === "" ||
    $service === "" ||
    $message === ""
) {
    die("Lütfen tüm alanları doldurun.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Lütfen geçerli bir e-posta adresi girin.");
}

$stmt = $pdo->prepare("
    INSERT INTO quote_requests
    (full_name, email, phone, service, message)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([
    $fullName,
    $email,
    $phone,
    $service,
    $message
]);

$language = $_POST['language'] ?? 'tr';

$redirectPages = [
    'tr' => '../index.html',
    'en' => '../en/index.html',
    'ru' => '../ru/index.html',
    'ar' => '../ar/index.html'
];

$redirectPage = $redirectPages[$language] ?? '../index.html';

header("Location: " . $redirectPage . "?status=success#contact");
exit;