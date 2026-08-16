<?php

require_once "auth_check.php";
require_once "../config/database.php";
require_once "includes/language.php";

$pageTitle = t("dashboard");
$currentPage = "dashboard";

/*
|--------------------------------------------------------------------------
| Total requests
|--------------------------------------------------------------------------
*/

$totalStmt = $pdo->query(
    "SELECT COUNT(*) FROM quote_requests"
);

$totalRequests = (int) $totalStmt->fetchColumn();

/*
|--------------------------------------------------------------------------
| Today's requests
|--------------------------------------------------------------------------
*/

$todayStmt = $pdo->query(
    "SELECT COUNT(*)
    FROM quote_requests
    WHERE DATE(created_at) = CURDATE()"
);

$todayRequests = (int) $todayStmt->fetchColumn();

/*
|--------------------------------------------------------------------------
| This month's requests
|--------------------------------------------------------------------------
*/

$monthlyStmt = $pdo->query(
    "SELECT COUNT(*)
    FROM quote_requests
    WHERE YEAR(created_at) = YEAR(CURDATE())
    AND MONTH(created_at) = MONTH(CURDATE())"
);

$monthlyRequests = (int) $monthlyStmt->fetchColumn();

/*
|--------------------------------------------------------------------------
| Most requested service
|--------------------------------------------------------------------------
*/

$topServiceStmt = $pdo->query(
    "SELECT
        service,
        COUNT(*) AS request_count
    FROM quote_requests
    WHERE service IS NOT NULL
    AND service != ''
    GROUP BY service
    ORDER BY request_count DESC, service ASC
    LIMIT 1"
);

$topService = $topServiceStmt->fetch(PDO::FETCH_ASSOC);

$topServiceName = $topService["service"] ?? "";
$topServiceCount = isset($topService["request_count"])
    ? (int) $topService["request_count"]
    : 0;

/*
|--------------------------------------------------------------------------
| Recent five requests
|--------------------------------------------------------------------------
*/

$recentRequestsStmt = $pdo->query(
    "SELECT
        id,
        full_name,
        email,
        service,
        created_at
    FROM quote_requests
    ORDER BY created_at DESC, id DESC
    LIMIT 5"
);

$recentRequests = $recentRequestsStmt->fetchAll(
    PDO::FETCH_ASSOC
);

?>

<!DOCTYPE html>

<html
    lang="<?php echo escape($currentLanguage); ?>"
    dir="<?php echo escape($pageDirection); ?>"
>

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?php echo escape($pageTitle); ?>
        | Cyprus Digital Studio
    </title>

   
    <link
    rel="stylesheet"
    href="css/admin.css"
>

<link
    rel="icon"
    type="image/png"
    href="../images/favicon.png"
>
</head>

<body>

    <div class="admin-layout">

        <?php require "includes/sidebar.php"; ?>

        <main class="main-content">

            <?php require "includes/header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">

                    <p>
                        <?php echo escape(t("overview")); ?>
                    </p>

                    <h2>
                        <?php echo escape(t("welcome_back")); ?>
                    </h2>

                    <span>
                        <?php echo escape(
                            t("activity_summary")
                        ); ?>
                    </span>

                </div>

                <div class="stats-grid dashboard-stats-grid">

                    <a
                        href="requests.php"
                        class="stat-card-link"
                    >

                        <article class="stat-card">

                            <div class="stat-card-header">

                                <span>
                                    <?php echo escape(
                                        t("total_requests")
                                    ); ?>
                                </span>

                                <span class="stat-icon">
                                    ↗
                                </span>

                            </div>

                            <strong>
                                <?php echo $totalRequests; ?>
                            </strong>

                            <p>
                                <?php echo escape(
                                    t(
                                        "total_requests_description"
                                    )
                                ); ?>
                            </p>

                        </article>

                    </a>

                    <a
                        href="requests.php?period=today"
                        class="stat-card-link"
                    >

                        <article class="stat-card">

                            <div class="stat-card-header">

                                <span>
                                    <?php echo escape(
                                        t("today_requests")
                                    ); ?>
                                </span>

                                <span class="stat-icon">
                                    24h
                                </span>

                            </div>

                            <strong>
                                <?php echo $todayRequests; ?>
                            </strong>

                            <p>
                                <?php echo escape(
                                    t(
                                        "today_requests_description"
                                    )
                                ); ?>
                            </p>

                        </article>

                    </a>

                    <a
                        href="requests.php?period=month"
                        class="stat-card-link"
                    >

                        <article class="stat-card">

                            <div class="stat-card-header">

                                <span>
                                    <?php echo escape(
                                        t("monthly_requests")
                                    ); ?>
                                </span>

                                <span class="stat-icon">
                                    30d
                                </span>

                            </div>

                            <strong>
                                <?php echo $monthlyRequests; ?>
                            </strong>

                            <p>
                                <?php echo escape(
                                    t(
                                        "monthly_requests_description"
                                    )
                                ); ?>
                            </p>

                        </article>

                    </a>

                    <a
                        href="<?php
                        echo $topServiceName !== ""
                            ? "requests.php?service=" .
                                urlencode($topServiceName)
                            : "requests.php";
                        ?>"
                        class="stat-card-link"
                    >

                        <article class="stat-card service-stat-card">

                            <div class="stat-card-header">

                                <span>
                                    <?php echo escape(
                                        t("most_requested_service")
                                    ); ?>
                                </span>

                                <span class="stat-icon">
                                    ★
                                </span>

                            </div>

                            <?php if ($topServiceName !== ""): ?>

                                <strong class="service-stat-value">
                                    <?php echo escape(
                                        translateService(
                                            $topServiceName
                                        )
                                    ); ?>
                                </strong>

                                <p>
                                    <?php
                                    echo $topServiceCount;
                                    ?>

                                    <?php echo escape(
                                        t("requests_label")
                                    ); ?>
                                </p>

                            <?php else: ?>

                                <strong class="service-stat-value">
                                    —
                                </strong>

                                <p>
                                    <?php echo escape(
                                        t("no_service_data")
                                    ); ?>
                                </p>

                            <?php endif; ?>

                        </article>

                    </a>

                </div>

                <section class="recent-requests-section">

                    <div class="recent-requests-heading">

                        <div>

                            <p class="section-label">
                                <?php echo escape(
                                    t("recent_activity")
                                ); ?>
                            </p>

                            <h3>
                                <?php echo escape(
                                    t("recent_requests")
                                ); ?>
                            </h3>

                            <span>
                                <?php echo escape(
                                    t("recent_requests_intro")
                                ); ?>
                            </span>

                        </div>

                        <a
                            href="requests.php"
                            class="view-all-requests-link"
                        >
                            <?php echo escape(
                                t("view_all_requests")
                            ); ?>

                            <span aria-hidden="true">
                                →
                            </span>
                        </a>

                    </div>

                    <?php if (empty($recentRequests)): ?>

                        <div class="dashboard-empty-state">

                            <p>
                                <?php echo escape(
                                    t("no_recent_requests")
                                ); ?>
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="recent-requests-list">

                            <?php foreach (
                                $recentRequests as $request
                            ): ?>

                                <a
                                    href="request_details.php?id=<?php
                                    echo (int) $request["id"];
                                    ?>"
                                    class="recent-request-item"
                                >

                                    <div class="recent-request-avatar">

                                        <?php
                                        $initial = mb_substr(
                                            $request["full_name"],
                                            0,
                                            1,
                                            "UTF-8"
                                        );

                                        echo escape(
                                            mb_strtoupper(
                                                $initial,
                                                "UTF-8"
                                            )
                                        );
                                        ?>

                                    </div>

                                    <div class="recent-request-identity">

                                        <strong>
                                            <?php echo escape(
                                                $request["full_name"]
                                            ); ?>
                                        </strong>

                                        <span>
                                            <?php echo escape(
                                                $request["email"]
                                            ); ?>
                                        </span>

                                    </div>

                                    <div class="recent-request-service">

                                        <?php echo escape(
                                            translateService(
                                                $request["service"]
                                            )
                                        ); ?>

                                    </div>

                                    <time
                                        datetime="<?php echo escape(
                                            $request["created_at"]
                                        ); ?>"
                                    >
                                        <?php echo escape(
                                            formatAdminDate(
                                                $request["created_at"],
                                                $currentLanguage,
                                                false
                                            )
                                        ); ?>
                                    </time>

                                    <span
                                        class="recent-request-arrow"
                                        aria-hidden="true"
                                    >
                                        →
                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </section>

            </section>

        </main>

    </div>

</body>

</html>