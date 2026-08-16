<?php

require_once "auth_check.php";
require_once "../config/database.php";
require_once "includes/language.php";

$search = trim($_GET["search"] ?? "");
$serviceFilter = trim($_GET["service"] ?? "");
$period = trim($_GET["period"] ?? "");

$startDate = trim($_GET["start_date"] ?? "");
$endDate = trim($_GET["end_date"] ?? "");

$isValidDate = static function (string $date): bool {
    if ($date === "") {
        return true;
    }

    $dateObject = DateTime::createFromFormat(
        "!Y-m-d",
        $date
    );

    return (
        $dateObject !== false &&
        $dateObject->format("Y-m-d") === $date
    );
};

if (!$isValidDate($startDate)) {
    $startDate = "";
}

if (!$isValidDate($endDate)) {
    $endDate = "";
}

$hasValidDateRange = (
    (
        $startDate !== "" ||
        $endDate !== ""
    ) &&
    !(
        $startDate !== "" &&
        $endDate !== "" &&
        $startDate > $endDate
    )
);

$allowedPeriods = [
    "today",
    "month"
];

if (!in_array($period, $allowedPeriods, true)) {
    $period = "";
}

$conditions = [];
$params = [];

if ($search !== "") {
    $conditions[] = "(
        full_name LIKE :search_name
        OR email LIKE :search_email
        OR phone LIKE :search_phone
        OR message LIKE :search_message
    )";

    $searchValue = "%" . $search . "%";

    $params["search_name"] = $searchValue;
    $params["search_email"] = $searchValue;
    $params["search_phone"] = $searchValue;
    $params["search_message"] = $searchValue;
}

if ($serviceFilter !== "") {
    $conditions[] = "service = :service";
    $params["service"] = $serviceFilter;
}

if ($hasValidDateRange) {
    if ($startDate !== "") {
        $conditions[] = "created_at >= :start_date";

        $params["start_date"] =
            $startDate . " 00:00:00";
    }

    if ($endDate !== "") {
        $conditions[] = "created_at < :end_date";

        $endDateExclusive = (
            new DateTimeImmutable($endDate)
        )
            ->modify("+1 day")
            ->format("Y-m-d 00:00:00");

        $params["end_date"] = $endDateExclusive;
    }
} elseif ($period === "today") {
    $conditions[] = "
        created_at >= CURDATE()
        AND created_at < CURDATE() + INTERVAL 1 DAY
    ";
} elseif ($period === "month") {
    $conditions[] = "
        created_at >= DATE_FORMAT(
            CURDATE(),
            '%Y-%m-01'
        )
        AND created_at < DATE_FORMAT(
            CURDATE() + INTERVAL 1 MONTH,
            '%Y-%m-01'
        )
    ";
}

$whereSql = "";

if (!empty($conditions)) {
    $whereSql = " WHERE " . implode(
        " AND ",
        $conditions
    );
}

$sql = "
    SELECT
        id,
        full_name,
        email,
        phone,
        service,
        message,
        created_at
    FROM quote_requests
" . $whereSql . "
    ORDER BY created_at DESC, id DESC
";

$stmt = $pdo->prepare($sql);

foreach ($params as $parameterName => $parameterValue) {
    $stmt->bindValue(
        ":" . $parameterName,
        $parameterValue,
        PDO::PARAM_STR
    );
}

$stmt->execute();

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$fileName = "quote_requests_"
    . date("Y-m-d_H-i")
    . ".csv";

header("Content-Type: text/csv; charset=UTF-8");
header(
    'Content-Disposition: attachment; filename="'
    . $fileName
    . '"'
);
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

if ($output === false) {
    exit;
}

/*
 * UTF-8 BOM:
 * Türkçe, Rusça ve Arapça karakterlerin
 * Excel'de doğru görünmesini sağlar.
 */
fwrite($output, "\xEF\xBB\xBF");

/*
 * Excel'de formül çalıştırılmasını önlemek için
 * kullanıcıdan gelen tehlikeli başlangıç
 * karakterlerini güvenli hâle getirir.
 */
$sanitizeCsvValue = static function ($value): string {
    $value = (string) ($value ?? "");

    if (
        $value !== "" &&
        in_array(
            mb_substr($value, 0, 1, "UTF-8"),
            ["=", "+", "-", "@"],
            true
        )
    ) {
        return "'" . $value;
    }

    return $value;
};

$delimiter = ";";

fputcsv(
    $output,
    [
        "ID",
        "Full Name",
        "Email",
        "Phone",
        "Service",
        "Message",
        "Created At"
    ],
    $delimiter
);

foreach ($requests as $request) {
    fputcsv(
        $output,
        [
            (int) $request["id"],

            $sanitizeCsvValue(
                $request["full_name"]
            ),

            $sanitizeCsvValue(
                $request["email"]
            ),

            $sanitizeCsvValue(
                $request["phone"]
            ),

            $sanitizeCsvValue(
                translateService(
                    $request["service"]
                )
            ),

            $sanitizeCsvValue(
                $request["message"]
            ),

            $request["created_at"]
        ],
        $delimiter
    );
}

fclose($output);
exit;