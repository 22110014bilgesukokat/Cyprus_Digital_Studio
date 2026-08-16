<header class="topbar">

    <div>
        <p class="page-label">
            <?php echo escape(t("administration")); ?>
        </p>

        <h1>
            <?php echo escape($pageTitle ?? t("dashboard")); ?>
        </h1>
    </div>

    <div class="topbar-actions">

        <div class="language-selector">

            <button
                type="button"
                class="language-button"
                id="languageButton"
                aria-expanded="false"
                aria-controls="languageMenu"
            >
                <span>
                    <?php echo strtoupper(
                        escape($currentLanguage)
                    ); ?>
                </span>

                <span class="language-arrow">
                    ▾
                </span>
            </button>

            <div
                class="language-menu"
                id="languageMenu"
                aria-hidden="true"
            >

                <a
                    href="<?php echo escape(languageUrl("tr")); ?>"
                    class="<?php echo $currentLanguage === "tr"
                        ? "active"
                        : ""; ?>"
                >
                    Türkçe
                </a>

                <a
                    href="<?php echo escape(languageUrl("en")); ?>"
                    class="<?php echo $currentLanguage === "en"
                        ? "active"
                        : ""; ?>"
                >
                    English
                </a>

                <a
                    href="<?php echo escape(languageUrl("ru")); ?>"
                    class="<?php echo $currentLanguage === "ru"
                        ? "active"
                        : ""; ?>"
                >
                    Русский
                </a>

                <a
                    href="<?php echo escape(languageUrl("ar")); ?>"
                    class="<?php echo $currentLanguage === "ar"
                        ? "active"
                        : ""; ?>"
                >
                    العربية
                </a>

            </div>

        </div>

        <div class="topbar-profile">

            <div class="profile-avatar">
                A
            </div>

            <div>
                <strong>
                    <?php echo escape(t("administrator")); ?>
                </strong>

                <span>
                    <?php echo escape(
                        $_SESSION["admin_email"]
                    ); ?>
                </span>
            </div>

        </div>

    </div>

</header>

<script>
    const languageButton =
        document.getElementById("languageButton");

    const languageMenu =
        document.getElementById("languageMenu");

    function closeLanguageMenu() {
        languageMenu.classList.remove("visible");
        languageMenu.setAttribute("aria-hidden", "true");
        languageButton.setAttribute("aria-expanded", "false");
    }

    languageButton.addEventListener("click", function (event) {
        event.stopPropagation();

        const isVisible =
            languageMenu.classList.toggle("visible");

        languageMenu.setAttribute(
            "aria-hidden",
            isVisible ? "false" : "true"
        );

        languageButton.setAttribute(
            "aria-expanded",
            isVisible ? "true" : "false"
        );
    });

    document.addEventListener("click", function (event) {
        if (
            !languageMenu.contains(event.target) &&
            !languageButton.contains(event.target)
        ) {
            closeLanguageMenu();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeLanguageMenu();
        }
    });
</script>