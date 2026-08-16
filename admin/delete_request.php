<?php

require_once "auth_check.php";
require_once "../config/database.php";
require_once "includes/csrf.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: requests.php");
    exit;
}

$csrfToken = $_POST["csrf_token"] ?? "";

if (!verifyCsrfToken($csrfToken)) {
    header("Location: requests.php?error=invalid_csrf");
    exit;
}

$requestId = filter_input(
    INPUT_POST,
    "request_id",
    FILTER_VALIDATE_INT,
    [
        "options" => [
            "min_range" => 1
        ]
    ]
);

if (!$requestId) {
    header("Location: requests.php?error=invalid_request");
    exit;
}

$stmt = $pdo->prepare(
    "DELETE FROM quote_requests
    WHERE id = ?
    LIMIT 1"
);

$stmt->execute([$requestId]);

if ($stmt->rowCount() === 1) {
    unset($_SESSION["csrf_token"]);

    header("Location: requests.php?status=deleted");
    exit;
}

header("Location: requests.php?error=request_not_found");
exit;