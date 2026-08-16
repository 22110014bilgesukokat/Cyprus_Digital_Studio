<?php

session_start();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    header("Location: login.php?error=empty");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT id, email, password
     FROM admins
     WHERE email = ?
     LIMIT 1"
);

$stmt->execute([$email]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    $admin &&
    password_verify($password, $admin["password"])
) {
    session_regenerate_id(true);

    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["admin_email"] = $admin["email"];

    header("Location: index.php");
    exit;
}

header("Location: login.php?error=invalid");
exit;