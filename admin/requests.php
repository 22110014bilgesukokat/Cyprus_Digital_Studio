<?php

require_once "auth_check.php";
require_once "../config/database.php";
require_once "includes/language.php";
require_once "includes/csrf.php";

$csrfToken = generateCsrfToken();

$pageTitle = t("quote_requests");
$currentPage = "requests";

$search = trim($_GET["search"] ?? "");
$serviceFilter = trim($_GET["service"] ?? "");
$period = trim($_GET["period"] ?? "");

$startDate = trim($_GET["start_date"] ?? "");
$endDate = trim($_GET["end_date"] ?? "");

$dateRangeError = false;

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
    $dateRangeError = true;
}

if (!$isValidDate($endDate)) {
    $endDate = "";
    $dateRangeError = true;
}

if (
    $startDate !== "" &&
    $endDate !== "" &&
    $startDate > $endDate
) {
    $dateRangeError = true;
}

$hasValidDateRange = (
    !$dateRangeError &&
    (
        $startDate !== "" ||
        $endDate !== ""
    )
);

$requestedPage = filter_input(
    INPUT_GET,
    "page",
    FILTER_VALIDATE_INT
);

$currentPaginationPage = (
    $requestedPage !== false &&
    $requestedPage !== null &&
    $requestedPage > 0
)
    ? $requestedPage
    : 1;

$requestsPerPage = 6;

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
    $whereSql = " WHERE " . implode(" AND ", $conditions);
}

$countSql = "
    SELECT COUNT(*)
    FROM quote_requests
" . $whereSql;

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalRequests = (int) $countStmt->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalRequests / $requestsPerPage)
);

if ($currentPaginationPage > $totalPages) {
    $currentPaginationPage = $totalPages;
}

$offset = (
    $currentPaginationPage - 1
) * $requestsPerPage;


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
" . $whereSql;

$sql .= "
    ORDER BY created_at DESC, id DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $parameterName => $parameterValue) {
    $stmt->bindValue(
        ":" . $parameterName,
        $parameterValue,
        PDO::PARAM_STR
    );
}

$stmt->bindValue(
    ":limit",
    $requestsPerPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ":offset",
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$showingFrom = $totalRequests > 0
    ? $offset + 1
    : 0;

$showingTo = min(
    $offset + count($requests),
    $totalRequests
);


$paginationQuery = [];

if ($search !== "") {
    $paginationQuery["search"] = $search;
}

if ($serviceFilter !== "") {
    $paginationQuery["service"] = $serviceFilter;
}

if ($period === "today" || $period === "month") {
    $paginationQuery["period"] = $period;
}

if ($startDate !== "") {
    $paginationQuery["start_date"] = $startDate;
}

if ($endDate !== "") {
    $paginationQuery["end_date"] = $endDate;
}

function buildPaginationUrl(
    int $page,
    array $queryParameters
): string {
    $queryParameters["page"] = $page;

    return "requests.php?" . http_build_query(
        $queryParameters
    );
}

$serviceStmt = $pdo->query(
    "SELECT DISTINCT service
    FROM quote_requests
    WHERE service IS NOT NULL
    AND service != ''
    ORDER BY service ASC"
);

$services = $serviceStmt->fetchAll(PDO::FETCH_COLUMN);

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

    <link rel="stylesheet" href="css/admin.css">
    <link rel="icon" type="image/png" href="../images/favicon.png">
</head>

<body>

    <div class="admin-layout">

        <?php require "includes/sidebar.php"; ?>

        <main class="main-content">

            <?php require "includes/header.php"; ?>

            <section class="requests-content">

                <?php if (($_GET["status"] ?? "") === "deleted"): ?>

                    <div class="alert alert-success">

                        <div>
                            <strong>
                                <?php echo escape(
                                    t("request_deleted")
                                ); ?>
                            </strong>

                            <span>
                                <?php echo escape(
                                    t("request_deleted_description")
                                ); ?>
                            </span>
                        </div>

                        <a
                            href="requests.php"
                            aria-label="<?php echo escape(
                                t("close_notification")
                            ); ?>"
                        >
                            ×
                        </a>

                    </div>

                <?php endif; ?>

                <?php
$requestError = $_GET["error"] ?? "";
?>

<?php if (
    in_array(
        $requestError,
        [
            "invalid_csrf",
            "invalid_request",
            "request_not_found"
        ],
        true
    )
): ?>

    <div class="alert alert-error">

        <div>
            <strong>
                <?php echo escape(
                    t("request_error")
                ); ?>
            </strong>

            <span>
                <?php echo escape(
                    t($requestError)
                ); ?>
            </span>
        </div>

        <a
            href="requests.php"
            aria-label="<?php echo escape(
                t("close_notification")
            ); ?>"
        >
            ×
        </a>

    </div>

<?php endif; ?>

                <div class="section-heading">

                    <div>
                        <p class="section-label">
                            <?php echo escape(
                                t("customer_enquiries")
                            ); ?>
                        </p>

                        <h2>
                            <?php echo escape(
                                t("all_quote_requests")
                            ); ?>
                        </h2>

                        <span>
                            <?php echo escape(
                                t("requests_intro")
                            ); ?>
                        </span>
                    </div>

                    <div class="request-count">
                        <?php echo $totalRequests; ?>

                        <?php echo escape(
                            t("requests_label")
                        ); ?>
                    </div>

                </div>

                <form
                    action="requests.php"
                    method="GET"
                    class="request-tools"
                >

                <?php if (
    $period === "today" ||
    $period === "month"
): ?>

    <input
        type="hidden"
        name="period"
        value="<?php echo escape($period); ?>"
    >

<?php endif; ?>

                    <div class="search-field">

                       <label for="search">
    <?php echo escape(
        t("search_requests")
    ); ?>
</label>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            placeholder="<?php echo escape(
                                t("search_placeholder")
                            ); ?>"
                            value="<?php echo escape($search); ?>"
                        >

                    </div>

                    <div class="filter-field">

                      <label for="service">
    <?php echo escape(
        t("filter_by_service")
    ); ?>
</label>  

                        <select
                            id="service"
                            name="service"
                        >

                            <option value="">
                                <?php echo escape(
                                    t("all_services")
                                ); ?>
                            </option>

                            <?php foreach ($services as $service): ?>

                                <option
                                    value="<?php echo escape($service); ?>"
                                    <?php
                                    echo $serviceFilter === $service
                                        ? "selected"
                                        : "";
                                    ?>
                                >
                                    <?php echo escape(
                                        translateService(
                                            $service
                                        )
                                    ); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="date-filter-field">

    <label for="start_date">
        <?php echo escape(
            t("start_date")
        ); ?>
    </label>

    <input
        type="date"
        id="start_date"
        name="start_date"
        value="<?php echo escape($startDate); ?>"
    >

</div>

<div class="date-filter-field">

    <label for="end_date">
        <?php echo escape(
            t("end_date")
        ); ?>
    </label>

    <input
        type="date"
        id="end_date"
        name="end_date"
        value="<?php echo escape($endDate); ?>"
    >

</div>

                  <button
    type="submit"
    class="filter-button"
>
    <?php echo escape(t("apply")); ?>
</button>

<button
    type="submit"
    formaction="export_csv.php"
    formmethod="GET"
    class="filter-button export-csv-button"
>
    <?php echo escape(
        t("export_csv")
    ); ?>
</button>

<?php if (
    $search !== "" ||
    $serviceFilter !== "" ||
    $period !== "" ||
    $startDate !== "" ||
    $endDate !== ""
): ?>

                        <a
                            href="requests.php"
                            class="clear-filter-link"
                        >
                            <?php echo escape(t("clear")); ?>
                        </a>

                    <?php endif; ?>

                </form>

                <?php if ($dateRangeError): ?>

                    <div class="alert alert-error date-range-error">

                        <div>
                            <strong>
                                <?php echo escape(
                                    t("date_range")
                                ); ?>
                            </strong>

                            <span>
                                <?php echo escape(
                                    t("invalid_date_range")
                                ); ?>
                            </span>
                        </div>

                    </div>

                <?php endif; ?>

                <?php if (empty($requests)): ?>

                    <div class="empty-state">

                        <div class="empty-state-icon">
                            0
                        </div>

                        <h3>
                            <?php if (
    $search !== "" ||
    $serviceFilter !== "" ||
    $period !== "" ||
    $startDate !== "" ||
    $endDate !== ""
): ?>

                                <?php echo escape(
                                    t("no_matching_requests")
                                ); ?>

                            <?php else: ?>

                                <?php echo escape(
                                    t("no_requests_yet")
                                ); ?>

                            <?php endif; ?>
                        </h3>

                        <p>
                            <?php if (
    $search !== "" ||
    $serviceFilter !== "" ||
    $period !== "" ||
    $startDate !== "" ||
    $endDate !== ""
): ?>

                                <?php echo escape(
                                    t("change_search_or_service")
                                ); ?>

                            <?php else: ?>

                                <?php echo escape(
                                    t("new_requests_will_appear")
                                ); ?>

                            <?php endif; ?>
                        </p>

                    </div>

                <?php else: ?>

                    <div class="results-summary">

    <strong>
        <?php echo $showingFrom; ?>
        –
        <?php echo $showingTo; ?>
    </strong>

    /

    <strong>
        <?php echo $totalRequests; ?>
    </strong>

    <?php echo escape(
        t("showing_requests")
    ); ?>

</div>

                    <div class="requests-grid">

                        <?php foreach ($requests as $request): ?>

                            <article class="request-card">

                                <div class="request-card-top">

                                    <div class="request-avatar">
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

                                    <div class="request-identity">

                                        <h3>
                                            <?php echo escape(
                                                $request["full_name"]
                                            ); ?>
                                        </h3>

                                        <p>
                                            <?php echo escape(
                                                translateService(
                                                    $request["service"]
                                                )
                                            ); ?>
                                        </p>

                                    </div>

                                    <time
                                        datetime="<?php echo escape(
                                            $request["created_at"]
                                        ); ?>"
                                    >
                                        <?php
                                        echo escape(
                                            formatAdminDate(
                                                $request["created_at"],
                                                $currentLanguage,
                                                false
                                            )
                                        );
                                        ?>
                                    </time>

                                </div>

                                <div class="request-contact">

                                    <a
                                        href="mailto:<?php echo escape(
                                            $request["email"]
                                        ); ?>"
                                    >
                                        <?php echo escape(
                                            $request["email"]
                                        ); ?>
                                    </a>

                                    <?php if (
                                        !empty($request["phone"])
                                    ): ?>

                                        <a
                                            href="tel:<?php echo escape(
                                                $request["phone"]
                                            ); ?>"
                                        >
                                            <?php echo escape(
                                                $request["phone"]
                                            ); ?>
                                        </a>

                                    <?php endif; ?>

                                </div>

                                <p class="request-preview">
                                    <?php
                                    $messagePreview = mb_strimwidth(
                                        $request["message"],
                                        0,
                                        145,
                                        "...",
                                        "UTF-8"
                                    );

                                    echo escape($messagePreview);
                                    ?>
                                </p>

                               <div class="request-card-footer">

    <div class="request-card-actions">

        <a
            href="request_details.php?id=<?php
            echo (int) $request["id"];
            ?>"
            class="details-link"
        >
            <?php echo escape(
                t("view_details")
            ); ?>
        </a>

       <form
    action="delete_request.php"
    method="POST"
    class="delete-request-form"
    >
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo escape($csrfToken); ?>"
            >

            <input
                type="hidden"
                name="request_id"
                value="<?php echo (int) $request["id"]; ?>"
            >

         <button
    type="button"
    class="delete-request-button open-delete-modal"
    data-request-id="<?php echo (int) $request["id"]; ?>"
    data-request-name="<?php echo escape(
        $request["full_name"]
    ); ?>"
>
    <?php echo escape(
        t("delete_request")
    ); ?>
</button>   
        </form>

    </div>

    <span>
        <?php echo escape(
            t("request_number")
        ); ?>

        #<?php echo (int) $request["id"]; ?>
    </span>

</div> 

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <?php if ($totalPages > 1): ?>

                        <nav
                            class="pagination"
                            aria-label="Pagination"
                        >

                            <?php if (
                                $currentPaginationPage > 1
                            ): ?>

                                <a
                                    href="<?php echo escape(
                                        buildPaginationUrl(
                                            $currentPaginationPage - 1,
                                            $paginationQuery
                                        )
                                    ); ?>"
                                    class="pagination-link pagination-arrow"
                                    aria-label="Previous page"
                                >
                                    ‹
                                </a>

                            <?php else: ?>

                                <span
                                    class="pagination-link pagination-arrow is-disabled"
                                    aria-hidden="true"
                                >
                                    ‹
                                </span>

                            <?php endif; ?>

                            <?php
                            $startPage = max(
                                1,
                                $currentPaginationPage - 2
                            );

                            $endPage = min(
                                $totalPages,
                                $currentPaginationPage + 2
                            );

                            if ($startPage > 1):
                            ?>

                                <a
                                    href="<?php echo escape(
                                        buildPaginationUrl(
                                            1,
                                            $paginationQuery
                                        )
                                    ); ?>"
                                    class="pagination-link"
                                >
                                    1
                                </a>

                                <?php if ($startPage > 2): ?>

                                    <span
                                        class="pagination-ellipsis"
                                        aria-hidden="true"
                                    >
                                        …
                                    </span>

                                <?php endif; ?>

                            <?php endif; ?>

                            <?php for (
                                $pageNumber = $startPage;
                                $pageNumber <= $endPage;
                                $pageNumber++
                            ): ?>

                                <?php if (
                                    $pageNumber ===
                                    $currentPaginationPage
                                ): ?>

                                    <span
                                        class="pagination-link is-active"
                                        aria-current="page"
                                    >
                                        <?php echo $pageNumber; ?>
                                    </span>

                                <?php else: ?>

                                    <a
                                        href="<?php echo escape(
                                            buildPaginationUrl(
                                                $pageNumber,
                                                $paginationQuery
                                            )
                                        ); ?>"
                                        class="pagination-link"
                                    >
                                        <?php echo $pageNumber; ?>
                                    </a>

                                <?php endif; ?>

                            <?php endfor; ?>

                            <?php if ($endPage < $totalPages): ?>

                                <?php if (
                                    $endPage < $totalPages - 1
                                ): ?>

                                    <span
                                        class="pagination-ellipsis"
                                        aria-hidden="true"
                                    >
                                        …
                                    </span>

                                <?php endif; ?>

                                <a
                                    href="<?php echo escape(
                                        buildPaginationUrl(
                                            $totalPages,
                                            $paginationQuery
                                        )
                                    ); ?>"
                                    class="pagination-link"
                                >
                                    <?php echo $totalPages; ?>
                                </a>

                            <?php endif; ?>

                            <?php if (
                                $currentPaginationPage < $totalPages
                            ): ?>

                                <a
                                    href="<?php echo escape(
                                        buildPaginationUrl(
                                            $currentPaginationPage + 1,
                                            $paginationQuery
                                        )
                                    ); ?>"
                                    class="pagination-link pagination-arrow"
                                    aria-label="Next page"
                                >
                                    ›
                                </a>

                            <?php else: ?>

                                <span
                                    class="pagination-link pagination-arrow is-disabled"
                                    aria-hidden="true"
                                >
                                    ›
                                </span>

                            <?php endif; ?>

                        </nav>

                    <?php endif; ?>

                <?php endif; ?>

            </section>

        </main>

    </div>

    <div
    class="delete-modal"
    id="deleteModal"
    aria-hidden="true"
>
    <div
        class="delete-modal-overlay"
        data-close-delete-modal
    ></div>

    <div
        class="delete-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteModalTitle"
        aria-describedby="deleteModalDescription"
    >
        <button
            type="button"
            class="delete-modal-close"
            data-close-delete-modal
            aria-label="<?php echo escape(
                t("close_notification")
            ); ?>"
        >
            ×
        </button>

    <div class="delete-modal-icon">
    <span aria-hidden="true">🗑️</span>
</div>

        <div class="delete-modal-content">

            <p class="delete-modal-label">
                <?php echo escape(
                    t("delete_request")
                ); ?>
            </p>

            <h2 id="deleteModalTitle">
                <?php echo escape(
                    t("delete_request_question")
                ); ?>
            </h2>

            <p id="deleteModalDescription">
                <?php echo escape(
                    t("delete_warning")
                ); ?>
            </p>

            <div class="delete-modal-request-box">

    <span class="delete-modal-request-label">
    <?php echo escape(t("customer")); ?>
</span>

    <p
        class="delete-modal-request-name"
        id="deleteModalRequestName"
    ></p>

</div>

        </div>

        <div class="delete-modal-actions">

            <button
                type="button"
                class="delete-modal-cancel"
                data-close-delete-modal
            >
                <?php echo escape(
                    t("cancel")
                ); ?>
            </button>

            <button
                type="button"
                class="delete-modal-confirm"
                id="confirmDeleteButton"
            >
                <?php echo escape(
    t("delete_request")
); ?>
            </button>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const deleteModal = document.getElementById("deleteModal");
    const confirmDeleteButton = document.getElementById(
        "confirmDeleteButton"
    );
    const requestNameElement = document.getElementById(
        "deleteModalRequestName"
    );

    const openModalButtons = document.querySelectorAll(
        ".open-delete-modal"
    );

    const closeModalButtons = document.querySelectorAll(
        "[data-close-delete-modal]"
    );

    let activeDeleteForm = null;

    function openDeleteModal(button) {
        activeDeleteForm = button.closest(
            ".delete-request-form"
        );

        const requestName =
            button.dataset.requestName || "";

        requestNameElement.textContent = requestName;

        deleteModal.classList.add("is-open");
        deleteModal.setAttribute("aria-hidden", "false");
        document.body.classList.add("delete-modal-open");

        confirmDeleteButton.focus();
    }

    function closeDeleteModal() {
        deleteModal.classList.remove("is-open");
        deleteModal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("delete-modal-open");

        activeDeleteForm = null;
        requestNameElement.textContent = "";
    }

    openModalButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            openDeleteModal(button);
        });
    });

    closeModalButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            closeDeleteModal();
        });
    });

    confirmDeleteButton.addEventListener(
        "click",
        function () {
            if (!activeDeleteForm) {
                return;
            }

            confirmDeleteButton.disabled = true;

            activeDeleteForm.submit();
        }
    );

    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            deleteModal.classList.contains("is-open")
        ) {
            closeDeleteModal();
        }
    });
});
</script>

</body>

</html>