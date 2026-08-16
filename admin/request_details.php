<?php

require_once "auth_check.php";
require_once "../config/database.php";
require_once "includes/language.php";

$pageTitle = t("request_details");
$currentPage = "requests";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$requestId = filter_input(
    INPUT_GET,
    "id",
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
    "SELECT
        id,
        full_name,
        email,
        phone,
        service,
        message,
        created_at
    FROM quote_requests
    WHERE id = ?
    LIMIT 1"
);

$stmt->execute([$requestId]);

$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    header("Location: requests.php?error=request_not_found");
    exit;
}

$initial = mb_strtoupper(
    mb_substr(
        $request["full_name"],
        0,
        1,
        "UTF-8"
    ),
    "UTF-8"
);

$formattedDate = formatAdminDate(
    $request["created_at"],
    $currentLanguage,
    true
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

    <link rel="stylesheet" href="css/admin.css">
    <link rel="icon" type="image/png" href="../images/favicon.png">
</head>

<body>

    <div class="admin-layout">

        <?php require "includes/sidebar.php"; ?>

        <main class="main-content">

            <?php require "includes/header.php"; ?>

            <section class="request-details-content">

                <a
                    href="requests.php"
                    class="back-link"
                >
                    <?php echo $pageDirection === "rtl"
                        ? "→"
                        : "←";
                    ?>

                    <?php echo escape(
                        t("back_to_requests")
                    ); ?>
                </a>

                <article class="request-details-card">

                    <header class="request-details-header">

                        <div class="details-avatar">
                            <?php echo escape($initial); ?>
                        </div>

                        <div class="details-heading">

                            <p class="section-label">
                                <?php echo escape(
                                    t("quote_request")
                                ); ?>
                            </p>

                            <h2>
                                <?php echo escape(
                                    $request["full_name"]
                                ); ?>
                            </h2>

                            <div class="details-meta">

                                <span>
                                    <?php echo escape(
                                        translateService(
                                            $request["service"]
                                        )
                                    ); ?>
                                </span>

                                <span aria-hidden="true">
                                    •
                                </span>

                                <time
                                    datetime="<?php echo escape(
                                        $request["created_at"]
                                    ); ?>"
                                >
                                    <?php echo escape(
                                        $formattedDate
                                    ); ?>
                                </time>

                            </div>

                        </div>

                        <span class="request-id-badge">
                            <?php echo escape(
                                t("request_number")
                            ); ?>

                            #<?php echo (int) $request["id"]; ?>
                        </span>

                    </header>

                    <div class="details-grid">

                        <section class="detail-item">

                            <p class="detail-label">
                                <?php echo escape(t("email")); ?>
                            </p>

                            <a
                                href="mailto:<?php echo escape(
                                    $request["email"]
                                ); ?>"
                                class="detail-value detail-link"
                            >
                                <?php echo escape(
                                    $request["email"]
                                ); ?>
                            </a>

                        </section>

                        <section class="detail-item">

                            <p class="detail-label">
                                <?php echo escape(t("phone")); ?>
                            </p>

                            <?php if (!empty($request["phone"])): ?>

                                <a
                                    href="tel:<?php echo escape(
                                        $request["phone"]
                                    ); ?>"
                                    class="detail-value detail-link"
                                >
                                    <?php echo escape(
                                        $request["phone"]
                                    ); ?>
                                </a>

                            <?php else: ?>

                                <p class="detail-value detail-muted">
                                    <?php echo escape(
                                        t("not_provided")
                                    ); ?>
                                </p>

                            <?php endif; ?>

                        </section>

                        <section class="detail-item">

                            <p class="detail-label">
                                <?php echo escape(t("service")); ?>
                            </p>

                            <p class="detail-value">
                                <?php echo escape(
                                    translateService(
                                        $request["service"]
                                    )
                                ); ?>
                            </p>

                        </section>

                        <section class="detail-item">

                            <p class="detail-label">
                                <?php echo escape(t("submitted")); ?>
                            </p>

                            <p class="detail-value">
                                <?php echo escape(
                                    $formattedDate
                                ); ?>
                            </p>

                        </section>

                    </div>

                    <section class="message-section">

                        <p class="detail-label">
                            <?php echo escape(t("message")); ?>
                        </p>

                        <div class="message-box">
                            <?php echo nl2br(
                                escape($request["message"])
                            ); ?>
                        </div>

                    </section>

                    <footer class="request-details-footer">

                        <a
                            href="requests.php"
                            class="secondary-button"
                        >
                            <?php echo escape(
                                t("back_to_requests")
                            ); ?>
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                            id="openDeleteModal"
                        >
                            <?php echo escape(
                                t("delete_request")
                            ); ?>
                        </button>

                    </footer>

                </article>

                <div
                    class="modal-overlay"
                    id="deleteModal"
                    aria-hidden="true"
                >

                    <div
                        class="confirmation-modal"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="deleteModalTitle"
                    >

                        <div class="modal-icon">
                            !
                        </div>

                        <h3 id="deleteModalTitle">
                            <?php echo escape(
                                t("delete_request_question")
                            ); ?>
                        </h3>

                        <p>
                            <?php echo escape(
                                t("delete_warning")
                            ); ?>
                        </p>

                        <div class="modal-actions">

                            <button
                                type="button"
                                class="modal-cancel-button"
                                id="closeDeleteModal"
                            >
                                <?php echo escape(
                                    t("cancel")
                                ); ?>
                            </button>

                            <form
                                action="delete_request.php"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?php echo escape(
                                        $_SESSION["csrf_token"]
                                    ); ?>"
                                >

                                <input
                                    type="hidden"
                                    name="request_id"
                                    value="<?php echo (int) $request["id"]; ?>"
                                >

                                <button
                                    type="submit"
                                    class="modal-delete-button"
                                >
                                    <?php echo escape(
                                        t("delete_permanently")
                                    ); ?>
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>

    <script>
        const deleteModal =
            document.getElementById("deleteModal");

        const openDeleteModal =
            document.getElementById("openDeleteModal");

        const closeDeleteModal =
            document.getElementById("closeDeleteModal");

        function showDeleteModal() {
            deleteModal.classList.add("visible");
            deleteModal.setAttribute("aria-hidden", "false");
            document.body.classList.add("modal-open");
            closeDeleteModal.focus();
        }

        function hideDeleteModal() {
            deleteModal.classList.remove("visible");
            deleteModal.setAttribute("aria-hidden", "true");
            document.body.classList.remove("modal-open");
            openDeleteModal.focus();
        }

        openDeleteModal.addEventListener(
            "click",
            showDeleteModal
        );

        closeDeleteModal.addEventListener(
            "click",
            hideDeleteModal
        );

        deleteModal.addEventListener("click", (event) => {
            if (event.target === deleteModal) {
                hideDeleteModal();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (
                event.key === "Escape" &&
                deleteModal.classList.contains("visible")
            ) {
                hideDeleteModal();
            }
        });
    </script>

</body>

</html>