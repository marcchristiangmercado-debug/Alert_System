<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| PAGE INFORMATION
|--------------------------------------------------------------------------
*/

$currentPage = basename($_SERVER['SCRIPT_NAME']);

$adminName = 'MDRRMO Administrator';

$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saved = true;
}

/*
|--------------------------------------------------------------------------
| DUMMY SETTINGS
|--------------------------------------------------------------------------
*/

$settings = [
    'system_name' => 'MDRRMO Emergency Management System',
    'office_name' => 'Municipal Disaster Risk Reduction and Management Office',
    'municipality' => 'Alicia, Isabela',
    'timezone' => 'Asia/Manila',

    'email_notifications' => true,
    'sms_notifications' => true,
    'dispatch_alerts' => true,
    'incident_alerts' => true,

    'maintenance_mode' => false,
    'auto_refresh' => true,
    'refresh_interval' => '30',

    'two_factor' => false,
];

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function e(string|int|float|bool $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="robots"
        content="noindex, nofollow"
    >

    <title>Settings | MDRRMO</title>

    <!-- Main dashboard CSS -->
    <link
        rel="stylesheet"
        href="assets/css/dashboard.css"
    >

    <!-- Settings-specific CSS -->
    <link
        rel="stylesheet"
        href="assets/css/settings.css"
    >

</head>

<body>

<a href="#main-content" class="skip-link">
    Skip to main content
</a>


<!-- =========================================================
     SIDEBAR
========================================================== -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <img
            src="../assets/images/mdrrmologo.png"
            alt="MDRRMO Logo"
            class="sidebar-logo"
        >

        <div>

            <h1>MDRRMO</h1>

            <span>
                Emergency Management
            </span>

        </div>

    </div>


    <nav
        class="sidebar-nav"
        aria-label="Main navigation"
    >

        <!-- COMMAND CENTER -->

        <p class="nav-section-title">
            COMMAND CENTER
        </p>

        <?php

        $commandLinks = [

            [
                'href' => 'dashboard.php',
                'icon' => '⌂',
                'label' => 'Dashboard'
            ],

            [
                'href' => 'incidents.php',
                'icon' => '!',
                'label' => 'Incident Reports'
            ],

            [
                'href' => 'dispatch.php',
                'icon' => '↗',
                'label' => 'Dispatch & Coordination'
            ],

            [
                'href' => 'responders.php',
                'icon' => '●',
                'label' => 'Responders'
            ],

        ];

        foreach ($commandLinks as $link):

            $isActive = $currentPage === $link['href'];

        ?>

            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <?= e($link['icon']) ?>
                </span>

                <?= e($link['label']) ?>

            </a>

        <?php endforeach; ?>


        <!-- DATA & ANALYTICS -->

        <p class="nav-section-title">
            DATA & ANALYTICS
        </p>

        <?php

        $dataLinks = [

            [
                'href' => 'incident-database.php',
                'icon' => '▤',
                'label' => 'Incident Database'
            ],

            [
                'href' => 'risk-map.php',
                'icon' => '⌖',
                'label' => 'Risk Map'
            ],

            [
                'href' => 'analytics.php',
                'icon' => '▥',
                'label' => 'Spatial Analytics'
            ],

            [
                'href' => 'reports.php',
                'icon' => '▦',
                'label' => 'Preparedness Reports'
            ],

        ];

        foreach ($dataLinks as $link):

            $isActive = $currentPage === $link['href'];

        ?>

            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <?= e($link['icon']) ?>
                </span>

                <?= e($link['label']) ?>

            </a>

        <?php endforeach; ?>


        <!-- SYSTEM -->

        <p class="nav-section-title">
            SYSTEM
        </p>

        <?php

        $systemLinks = [

            [
                'href' => 'users.php',
                'icon' => '◉',
                'label' => 'User Management'
            ],

            [
                'href' => 'settings.php',
                'icon' => '⚙',
                'label' => 'Settings'
            ],

        ];

        foreach ($systemLinks as $link):

            $isActive = $currentPage === $link['href'];

        ?>

            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <?= e($link['icon']) ?>
                </span>

                <?= e($link['label']) ?>

            </a>

        <?php endforeach; ?>


        <!-- LOGOUT -->

        <a
            href="../logout.php"
            class="nav-link nav-link-logout"
        >

            <span
                class="nav-icon"
                aria-hidden="true"
            >
                ⎋
            </span>

            Log Out

        </a>

    </nav>


    <!-- SIDEBAR FOOTER -->

    <div class="sidebar-footer">

        <div class="system-status">

            <span
                class="status-dot"
                aria-hidden="true"
            ></span>

            <div>

                <strong>
                    System Operational
                </strong>

                <small>
                    All services available
                </small>

            </div>

        </div>

    </div>

</aside>


<!-- =========================================================
     MAIN CONTENT
========================================================== -->

<main
    class="main-content"
    id="main-content"
>


    <!-- TOPBAR -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                SYSTEM
            </span>

            <h2>
                Settings
            </h2>

        </div>


        <div class="topbar-actions">

            <button
                type="button"
                class="notification-button"
                aria-label="View notifications"
                title="Notifications"
            >

                🔔

                <span class="notification-count">
                    3
                </span>

            </button>


            <div class="admin-profile">

                <div
                    class="admin-avatar"
                    aria-hidden="true"
                >
                    M
                </div>

                <div class="admin-details">

                    <strong>
                        <?= e($adminName) ?>
                    </strong>

                    <span>
                        MDRRMO Administrator
                    </span>

                </div>

            </div>

        </div>

    </header>


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="settings-page-header">

        <span class="eyebrow">
            SYSTEM CONFIGURATION
        </span>

        <h1>
            System Settings
        </h1>

        <p>
            Configure system preferences, notifications,
            administrator information, and security options.
        </p>

    </section>


    <?php if ($saved): ?>

        <div
            class="settings-success"
            role="status"
        >

            <span class="success-icon">
                ✓
            </span>

            <div>

                <strong>
                    Settings saved successfully.
                </strong>

                <span>
                    Your system configuration has been updated.
                </span>

            </div>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         SETTINGS FORM
    ====================================================== -->

    <form
        method="POST"
        action="settings.php"
        class="settings-form"
    >


        <!-- =================================================
             ADMINISTRATOR PROFILE
        ================================================== -->

        <section class="settings-card">

            <div class="settings-card-header">

                <div class="settings-card-icon">
                    ◉
                </div>

                <div>

                    <span class="eyebrow">
                        ADMINISTRATION
                    </span>

                    <h2>
                        Administrator Profile
                    </h2>

                    <p>
                        Information about the current system administrator.
                    </p>

                </div>

            </div>


            <div class="settings-grid">

                <div class="form-group">

                    <label for="admin-name">
                        Administrator Name
                    </label>

                    <input
                        type="text"
                        id="admin-name"
                        name="admin_name"
                        value="<?= e($adminName) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="admin-role">
                        Role
                    </label>

                    <input
                        type="text"
                        id="admin-role"
                        name="admin_role"
                        value="MDRRMO Administrator"
                        readonly
                    >

                </div>

            </div>

        </section>


        <!-- =================================================
             SYSTEM INFORMATION
        ================================================== -->

        <section class="settings-card">

            <div class="settings-card-header">

                <div class="settings-card-icon">
                    ⚙
                </div>

                <div>

                    <span class="eyebrow">
                        SYSTEM
                    </span>

                    <h2>
                        System Information
                    </h2>

                    <p>
                        Basic configuration of the MDRRMO system.
                    </p>

                </div>

            </div>


            <div class="settings-grid">

                <div class="form-group">

                    <label for="system-name">
                        System Name
                    </label>

                    <input
                        type="text"
                        id="system-name"
                        name="system_name"
                        value="<?= e($settings['system_name']) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="office-name">
                        Office Name
                    </label>

                    <input
                        type="text"
                        id="office-name"
                        name="office_name"
                        value="<?= e($settings['office_name']) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="municipality">
                        Municipality
                    </label>

                    <input
                        type="text"
                        id="municipality"
                        name="municipality"
                        value="<?= e($settings['municipality']) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="timezone">
                        Time Zone
                    </label>

                    <select
                        id="timezone"
                        name="timezone"
                    >

                        <option
                            value="Asia/Manila"
                            selected
                        >
                            Asia/Manila (Philippine Time)
                        </option>

                        <option value="UTC">
                            UTC
                        </option>

                    </select>

                </div>

            </div>

        </section>


        <!-- =================================================
             NOTIFICATIONS
        ================================================== -->

        <section class="settings-card">

            <div class="settings-card-header">

                <div class="settings-card-icon">
                    🔔
                </div>

                <div>

                    <span class="eyebrow">
                        ALERT MANAGEMENT
                    </span>

                    <h2>
                        Notification Settings
                    </h2>

                    <p>
                        Control which system notifications are enabled.
                    </p>

                </div>

            </div>


            <div class="settings-options">

                <label class="toggle-option">

                    <div>

                        <strong>
                            Incident Notifications
                        </strong>

                        <span>
                            Receive alerts when new incidents are reported.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="incident_alerts"
                        checked
                    >

                    <span class="toggle-switch"></span>

                </label>


                <label class="toggle-option">

                    <div>

                        <strong>
                            Dispatch Alerts
                        </strong>

                        <span>
                            Receive notifications for pending dispatch coordination.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="dispatch_alerts"
                        checked
                    >

                    <span class="toggle-switch"></span>

                </label>


                <label class="toggle-option">

                    <div>

                        <strong>
                            SMS Notifications
                        </strong>

                        <span>
                            Enable SMS-based emergency notifications.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="sms_notifications"
                        checked
                    >

                    <span class="toggle-switch"></span>

                </label>


                <label class="toggle-option">

                    <div>

                        <strong>
                            Email Notifications
                        </strong>

                        <span>
                            Receive system alerts through email.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="email_notifications"
                        checked
                    >

                    <span class="toggle-switch"></span>

                </label>

            </div>

        </section>


        <!-- =================================================
             DASHBOARD PREFERENCES
        ================================================== -->

        <section class="settings-card">

            <div class="settings-card-header">

                <div class="settings-card-icon">
                    ▥
                </div>

                <div>

                    <span class="eyebrow">
                        USER EXPERIENCE
                    </span>

                    <h2>
                        Dashboard Preferences
                    </h2>

                    <p>
                        Configure how dashboard information is displayed.
                    </p>

                </div>

            </div>


            <div class="settings-options">

                <label class="toggle-option">

                    <div>

                        <strong>
                            Automatic Dashboard Refresh
                        </strong>

                        <span>
                            Automatically refresh dashboard information.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="auto_refresh"
                        checked
                    >

                    <span class="toggle-switch"></span>

                </label>


                <div class="form-group refresh-select">

                    <label for="refresh-interval">
                        Refresh Interval
                    </label>

                    <select
                        id="refresh-interval"
                        name="refresh_interval"
                    >

                        <option value="15">
                            Every 15 seconds
                        </option>

                        <option
                            value="30"
                            selected
                        >
                            Every 30 seconds
                        </option>

                        <option value="60">
                            Every 1 minute
                        </option>

                        <option value="300">
                            Every 5 minutes
                        </option>

                    </select>

                </div>

            </div>

        </section>


        <!-- =================================================
             SECURITY
        ================================================== -->

        <section class="settings-card">

            <div class="settings-card-header">

                <div class="settings-card-icon">
                    🔐
                </div>

                <div>

                    <span class="eyebrow">
                        ACCESS CONTROL
                    </span>

                    <h2>
                        Security Settings
                    </h2>

                    <p>
                        Configure additional protection for administrator accounts.
                    </p>

                </div>

            </div>


            <div class="settings-options">

                <label class="toggle-option">

                    <div>

                        <strong>
                            Two-Factor Authentication
                        </strong>

                        <span>
                            Require an additional verification step when signing in.
                        </span>

                    </div>

                    <input
                        type="checkbox"
                        name="two_factor"
                    >

                    <span class="toggle-switch"></span>

                </label>


                <div class="security-status">

                    <span class="security-status-icon">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Current Security Status
                        </strong>

                        <span>
                            Basic administrator authentication is enabled.
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- =================================================
             SYSTEM MAINTENANCE
        ================================================== -->

        <section class="settings-card warning-card">

            <div class="settings-card-header">

                <div class="settings-card-icon warning">
                    !
                </div>

                <div>

                    <span class="eyebrow">
                        SYSTEM CONTROL
                    </span>

                    <h2>
                        Maintenance Mode
                    </h2>

                    <p>
                        Temporarily restrict access while system maintenance is being performed.
                    </p>

                </div>

            </div>


            <label class="toggle-option">

                <div>

                    <strong>
                        Enable Maintenance Mode
                    </strong>

                    <span>
                        This option should only be enabled during scheduled system maintenance.
                    </span>

                </div>

                <input
                    type="checkbox"
                    name="maintenance_mode"
                >

                <span class="toggle-switch"></span>

            </label>

        </section>


        <!-- =================================================
             SAVE ACTIONS
        ================================================== -->

        <div class="settings-actions">

            <a
                href="dashboard.php"
                class="secondary-button"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="primary-button"
            >
                Save Settings
            </button>

        </div>


    </form>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            System Configuration
        </span>

    </footer>

</main>

</body>
</html>