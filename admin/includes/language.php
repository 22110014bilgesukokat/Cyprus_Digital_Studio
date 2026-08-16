<?php

$allowedLanguages = [
    "tr",
    "en",
    "ru",
    "ar"
];

if (
    isset($_GET["lang"]) &&
    in_array($_GET["lang"], $allowedLanguages, true)
) {
    $_SESSION["admin_language"] = $_GET["lang"];
}

$currentLanguage = $_SESSION["admin_language"] ?? "tr";

if (!in_array($currentLanguage, $allowedLanguages, true)) {
    $currentLanguage = "tr";
    $_SESSION["admin_language"] = "tr";
}

$languageFile = __DIR__
    . "/../lang/"
    . $currentLanguage
    . ".php";

if (!file_exists($languageFile)) {
    $currentLanguage = "tr";
    $_SESSION["admin_language"] = "tr";

    $languageFile = __DIR__ . "/../lang/tr.php";
}

$translations = require $languageFile;

$pageDirection = $currentLanguage === "ar"
    ? "rtl"
    : "ltr";

function t(string $key): string
{
    global $translations;

    return $translations[$key] ?? $key;
}

function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function languageUrl(string $language): string
{
    $queryParameters = $_GET;

    $queryParameters["lang"] = $language;

    $currentPage = basename($_SERVER["PHP_SELF"]);

    return $currentPage
        . "?"
        . http_build_query($queryParameters);
}

function formatAdminDate(
    string $dateTime,
    string $language,
    bool $includeTime = true
): string {
    $timestamp = strtotime($dateTime);

    if ($timestamp === false) {
        return $dateTime;
    }

    $months = [
        "tr" => [
            1 => "Ocak",
            2 => "Şubat",
            3 => "Mart",
            4 => "Nisan",
            5 => "Mayıs",
            6 => "Haziran",
            7 => "Temmuz",
            8 => "Ağustos",
            9 => "Eylül",
            10 => "Ekim",
            11 => "Kasım",
            12 => "Aralık"
        ],

        "en" => [
            1 => "January",
            2 => "February",
            3 => "March",
            4 => "April",
            5 => "May",
            6 => "June",
            7 => "July",
            8 => "August",
            9 => "September",
            10 => "October",
            11 => "November",
            12 => "December"
        ],

        "ru" => [
            1 => "января",
            2 => "февраля",
            3 => "марта",
            4 => "апреля",
            5 => "мая",
            6 => "июня",
            7 => "июля",
            8 => "августа",
            9 => "сентября",
            10 => "октября",
            11 => "ноября",
            12 => "декабря"
        ],

        "ar" => [
            1 => "يناير",
            2 => "فبراير",
            3 => "مارس",
            4 => "أبريل",
            5 => "مايو",
            6 => "يونيو",
            7 => "يوليو",
            8 => "أغسطس",
            9 => "سبتمبر",
            10 => "أكتوبر",
            11 => "نوفمبر",
            12 => "ديسمبر"
        ]
    ];

    $selectedLanguage = array_key_exists($language, $months)
        ? $language
        : "en";

    $day = date("j", $timestamp);
    $monthNumber = (int) date("n", $timestamp);
    $month = $months[$selectedLanguage][$monthNumber];
    $year = date("Y", $timestamp);
    $time = date("H:i", $timestamp);

    $formattedDate = "{$day} {$month} {$year}";

    if ($includeTime) {
        $formattedDate .= ", {$time}";
    }

    return $formattedDate;
}

function translateService(string $service): string
{
    $serviceKeys = [
        "Social Media Management" => "service_social_media_management",
        "Digital Marketing" => "service_digital_marketing",
        "Web Design" => "service_web_design",
        "SEO" => "service_seo"
    ];

    $translationKey = $serviceKeys[$service] ?? null;

    if ($translationKey === null) {
        return $service;
    }

    return t($translationKey);
}