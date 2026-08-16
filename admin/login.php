<?php

session_start();

require_once __DIR__ . "/includes/language.php";

$error = $_GET["error"] ?? "";

?>

<!DOCTYPE html>
<html
    lang="<?= escape($currentLanguage) ?>"
    dir="<?= escape($pageDirection) ?>">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?= escape(t("admin_login")) ?>
    </title>

    <link
        rel="stylesheet"
        href="css/admin.css">

    <link rel="icon" type="image/png" href="../images/favicon.png">

</head>

<body class="login-page">

    <main class="login-wrapper">

        <section class="login-card">

            <div class="login-card-header">

                <div class="login-brand-mark">
                    CDS
                </div>

                <p class="login-eyebrow">
                    <?= escape(t("admin_panel")) ?>
                </p>

                <h1>
                    <?= escape(t("admin_login")) ?>
                </h1>

                <p class="login-description">
                    <?= escape(t("login_description")) ?>
                </p>

            </div>

            <?php if ($error === "empty"): ?>

                <div
                    class="login-alert"
                    role="alert">
                    <?= escape(t("login_error")) ?>
                </div>

            <?php elseif ($error === "invalid"): ?>

                <div
                    class="login-alert"
                    role="alert">
                    <?= escape(t("invalid_credentials")) ?>
                </div>

            <?php endif; ?>

            <form
                id="loginForm"
                class="login-form"
                action="login_process.php"
                method="POST"
                novalidate>

                <div
                    id="clientLoginAlert"
                    class="login-alert"
                    role="alert"
                    hidden></div>

                <div class="login-field">

                    <label for="email">
                        <?= escape(t("email_address")) ?>
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="<?= escape(t("email_address")) ?>"
                        autocomplete="email"
                        required>

                </div>

                <div class="login-field">

                    <label for="password">
                        <?= escape(t("password")) ?>
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="<?= escape(t("password")) ?>"
                        autocomplete="current-password"
                        required>

                </div>

                <button
                    class="login-submit-button"
                    type="submit">
                    <?= escape(t("login")) ?>
                </button>

            </form>

            <div class="login-language-switcher">

                <span>
                    <?= escape(t("language")) ?>
                </span>

                <div class="login-language-links">

                    <a
                        href="<?= escape(languageUrl("tr")) ?>"
                        class="<?= $currentLanguage === "tr" ? "active" : "" ?>">
                        TR
                    </a>

                    <a
                        href="<?= escape(languageUrl("en")) ?>"
                        class="<?= $currentLanguage === "en" ? "active" : "" ?>">
                        EN
                    </a>

                    <a
                        href="<?= escape(languageUrl("ru")) ?>"
                        class="<?= $currentLanguage === "ru" ? "active" : "" ?>">
                        RU
                    </a>

                    <a
                        href="<?= escape(languageUrl("ar")) ?>"
                        class="<?= $currentLanguage === "ar" ? "active" : "" ?>">
                        AR
                    </a>

                </div>

            </div>

        </section>

    </main>

    <script>
        const loginForm = document.getElementById("loginForm");
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const clientLoginAlert = document.getElementById("clientLoginAlert");

        const validationMessages = {
            emailRequired: <?= json_encode(
                                t("email_required"),
                                JSON_UNESCAPED_UNICODE |
                                    JSON_UNESCAPED_SLASHES
                            ) ?>,

            invalidEmail: <?= json_encode(
                                t("invalid_email_format"),
                                JSON_UNESCAPED_UNICODE |
                                    JSON_UNESCAPED_SLASHES
                            ) ?>,

            passwordRequired: <?= json_encode(
                                    t("password_required"),
                                    JSON_UNESCAPED_UNICODE |
                                        JSON_UNESCAPED_SLASHES
                                ) ?>
        };

        function showLoginError(message, input) {

            document.querySelectorAll(".login-alert").forEach(alert => {
                if (alert !== clientLoginAlert) {
                    alert.style.display = "none";
                }
            });
            clientLoginAlert.textContent = message;
            clientLoginAlert.hidden = false;

            input.focus();
            input.setAttribute("aria-invalid", "true");
        }

        function clearLoginErrors() {
            clientLoginAlert.textContent = "";
            clientLoginAlert.hidden = true;

            emailInput.removeAttribute("aria-invalid");
            passwordInput.removeAttribute("aria-invalid");
        }

        loginForm.addEventListener("submit", function(event) {
            clearLoginErrors();

            const email = emailInput.value.trim();
            const password = passwordInput.value;

            if (email === "") {
                event.preventDefault();

                showLoginError(
                    validationMessages.emailRequired,
                    emailInput
                );

                return;
            }

            if (emailInput.validity.typeMismatch) {
                event.preventDefault();

                showLoginError(
                    validationMessages.invalidEmail,
                    emailInput
                );

                return;
            }

            if (password.trim() === "") {
                event.preventDefault();

                showLoginError(
                    validationMessages.passwordRequired,
                    passwordInput
                );
            }
        });

        emailInput.addEventListener("input", clearLoginErrors);
        passwordInput.addEventListener("input", clearLoginErrors);
    </script>

</body>

</html>