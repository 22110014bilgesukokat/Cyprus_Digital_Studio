<aside class="sidebar">

    <div class="sidebar-brand">

        <span class="brand-mark">
            <img
                src="../images/brand-logo.webp"
                alt="Cyprus Digital Studio"
                class="brand-logo">
        </span>

        <div>
            <h2>Cyprus Digital Studio</h2>

            <p>
                <?php echo escape(t("admin_panel")); ?>
            </p>
        </div>

    </div>

    <nav class="sidebar-nav">

        <a
            href="index.php"
            class="nav-link <?php
                            echo ($currentPage ?? "") === "dashboard"
                                ? "active"
                                : "";
                            ?>">
            <?php echo escape(t("dashboard")); ?>
        </a>

        <a
            href="requests.php"
            class="nav-link <?php
                            echo ($currentPage ?? "") === "requests"
                                ? "active"
                                : "";
                            ?>">
            <?php echo escape(t("quote_requests")); ?>
        </a>

    </nav>

    <div class="sidebar-footer">

        <p class="admin-email">
            <?php echo escape(
                $_SESSION["admin_email"]
            ); ?>
        </p>

        <a
            href="logout.php"
            class="logout-link">
            <?php echo escape(t("logout")); ?>
        </a>

    </div>

</aside>