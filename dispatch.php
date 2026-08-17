<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DISPATCH & COORDINATION PAGE
|--------------------------------------------------------------------------
| Dummy data only.
| SMS/database integration will be added later.
|--------------------------------------------------------------------------
*/

$adminName = 'MDRRMO Administrator';


/*
|--------------------------------------------------------------------------
| DUMMY INCIDENTS
|--------------------------------------------------------------------------
*/

$incidents = [
    [
        'id' => 'INC-001',
        'type' => 'Vehicular Accident',
        'barangay' => 'Brgy. Centro',
        'time' => '10:42 AM',
        'status' => 'Active'
    ],
    [
        'id' => 'INC-002',
        'type' => 'Medical Emergency',
        'barangay' => 'Brgy. San Felipe',
        'time' => '10:18 AM',
        'status' => 'Responding'
    ],
    [
        'id' => 'INC-003',
        'type' => 'Patient Transfer',
        'barangay' => 'Brgy. Rizal',
        'time' => '09:55 AM',
        'status' => 'Completed'
    ],
    [
        'id' => 'INC-004',
        'type' => 'Fire Incident',
        'barangay' => 'Brgy. San Pablo',
        'time' => '09:31 AM',
        'status' => 'Dispatched'
    ],
];


/*
|--------------------------------------------------------------------------
| DUMMY SMS HISTORY
|--------------------------------------------------------------------------
*/

$smsHistory = [
    [
        'incident' => 'INC-001',
        'type' => 'Vehicular Accident',
        'barangay' => 'Brgy. Centro',
        'recipient' => 'PNP',
        'time' => '10:45 AM',
        'status' => 'Delivered',
        'statusClass' => 'delivered'
    ],
    [
        'incident' => 'INC-001',
        'type' => 'Vehicular Accident',
        'barangay' => 'Brgy. Centro',
        'recipient' => 'BFP',
        'time' => '10:45 AM',
        'status' => 'Delivered',
        'statusClass' => 'delivered'
    ],
    [
        'incident' => 'INC-001',
        'type' => 'Vehicular Accident',
        'barangay' => 'Brgy. Centro',
        'recipient' => 'Barangay Officials',
        'time' => '10:45 AM',
        'status' => 'Delivered',
        'statusClass' => 'delivered'
    ],
    [
        'incident' => 'INC-002',
        'type' => 'Medical Emergency',
        'barangay' => 'Brgy. San Felipe',
        'recipient' => 'Barangay Officials',
        'time' => '10:20 AM',
        'status' => 'Pending',
        'statusClass' => 'pending'
    ],
    [
        'incident' => 'INC-004',
        'type' => 'Fire Incident',
        'barangay' => 'Brgy. San Pablo',
        'recipient' => 'BFP',
        'time' => '09:35 AM',
        'status' => 'Failed',
        'statusClass' => 'failed'
    ],
];




$pendingCount = 1;
$sentToday = 5;
$deliveredCount = 4;
$failedCount = 1;



function e(string|int|float $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}




$currentPage = basename($_SERVER['SCRIPT_NAME']);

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

    <title>Dispatch & Coordination | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/dispatch.css"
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
            src="assets/images/mdrrmologo.png"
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


    <nav class="sidebar-nav">

        <p class="nav-section-title">
            COMMAND CENTER
        </p>


        <a
            href="dashboard.php"
            class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>


        <a
            href="incidents.php"
            class="nav-link <?= $currentPage === 'incidents.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">!</span>
            Incident Reports
        </a>


        <a
            href="dispatch.php"
            class="nav-link <?= $currentPage === 'dispatch.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">↗</span>
            Dispatch & Coordination
        </a>


        <a
            href="responders.php"
            class="nav-link <?= $currentPage === 'responders.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">●</span>
            Responders
        </a>


        <p class="nav-section-title">
            DATA & ANALYTICS
        </p>


        <a
            href="incident-database.php"
            class="nav-link"
        >
            <span class="nav-icon">▤</span>
            Incident Database
        </a>


        <a
            href="risk-map.php"
            class="nav-link"
        >
            <span class="nav-icon">⌖</span>
            Risk Map
        </a>


        <a
            href="analytics.php"
            class="nav-link"
        >
            <span class="nav-icon">▥</span>
            Spatial Analytics
        </a>


        <a
            href="reports.php"
            class="nav-link"
        >
            <span class="nav-icon">▦</span>
            Preparedness Reports
        </a>


        <p class="nav-section-title">
            SYSTEM
        </p>


        <a
            href="users.php"
            class="nav-link"
        >
            <span class="nav-icon">◉</span>
            User Management
        </a>


        <a
            href="settings.php"
            class="nav-link"
        >
            <span class="nav-icon">⚙</span>
            Settings
        </a>


        <a
            href="#"
            class="nav-link nav-link-logout"
        >
            <span class="nav-icon">⎋</span>
            Log Out
        </a>

    </nav>


    <div class="sidebar-footer">

        <div class="system-status">

            <span class="status-dot"></span>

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


    <!-- =====================================================
         TOPBAR
    ====================================================== -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                COMMAND CENTER
            </span>

            <h2>
                Dispatch & Coordination
            </h2>

        </div>


        <div class="topbar-actions">

            <button
                type="button"
                class="notification-button"
            >
                🔔

                <span class="notification-count">
                    1
                </span>

            </button>


            <div class="admin-profile">

                <div class="admin-avatar">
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
         PAGE INTRODUCTION
    ====================================================== -->

    <section class="page-intro">

        <div>

            <span class="eyebrow">
                EMERGENCY COMMUNICATION
            </span>

            <h3>
                Dispatch & Coordination
            </h3>

            <p>
                Coordinate emergency response and send SMS
                notifications to PNP, BFP, and Barangay Officials
                based on reported incidents.
            </p>

        </div>

        <div class="operational-badge">

            <span class="status-dot"></span>

            SMS SERVICE READY

        </div>

    </section>


    <!-- =====================================================
         DISPATCH STATISTICS
    ====================================================== -->

    <section class="stats-grid">


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    PENDING
                </span>

                <span class="stat-icon warning">
                    !
                </span>

            </div>

            <strong class="stat-number">
                <?= e($pendingCount) ?>
            </strong>

            <span class="stat-description">
                Notifications awaiting dispatch
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    SENT TODAY
                </span>

                <span class="stat-icon navy">
                    ↗
                </span>

            </div>

            <strong class="stat-number">
                <?= e($sentToday) ?>
            </strong>

            <span class="stat-description">
                SMS notifications sent
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    DELIVERED
                </span>

                <span class="stat-icon teal">
                    ✓
                </span>

            </div>

            <strong class="stat-number">
                <?= e($deliveredCount) ?>
            </strong>

            <span class="stat-description">
                Successfully delivered
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    FAILED
                </span>

                <span class="stat-icon orange">
                    !
                </span>

            </div>

            <strong class="stat-number">
                <?= e($failedCount) ?>
            </strong>

            <span class="stat-description">
                Require attention
            </span>

        </article>

    </section>


    <!-- =====================================================
         SMS DISPATCH CENTER
    ====================================================== -->

    <section class="dashboard-card sms-dispatch-card">


        <div class="card-header">

            <div>

                <span class="eyebrow">
                    SMS NOTIFICATION
                </span>

                <h3>
                    Send Emergency Notification
                </h3>

            </div>

            <span class="sms-status-badge">
                SMS READY
            </span>

        </div>


        <div class="sms-form">


            <!-- INCIDENT -->

            <div class="form-group">

                <label for="incident">
                    Select Incident
                </label>

                <select
                    id="incident"
                    name="incident"
                >

                    <option value="">
                        Select an incident
                    </option>

                    <?php foreach ($incidents as $incident): ?>

                        <option value="<?= e($incident['id']) ?>">

                            <?= e($incident['id']) ?>
                            —
                            <?= e($incident['type']) ?>
                            —
                            <?= e($incident['barangay']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- BARANGAY -->

            <div class="form-group">

                <label for="barangay">
                    Incident Barangay
                </label>

                <select
                    id="barangay"
                    name="barangay"
                >

                    <option value="">
                        Select barangay
                    </option>

                    <option>
                        Brgy. Centro
                    </option>

                    <option>
                        Brgy. San Felipe
                    </option>

                    <option>
                        Brgy. Rizal
                    </option>

                    <option>
                        Brgy. San Pablo
                    </option>

                </select>

            </div>


            <!-- RECIPIENTS -->

            <div class="recipient-section">

                <div class="recipient-header">

                    <span class="form-label">
                        NOTIFICATION RECIPIENTS
                    </span>

                    <p>
                        Select the agencies that should receive
                        the emergency notification.
                    </p>

                </div>


                <div class="recipient-grid">


                    <!-- PNP -->

                    <label class="recipient-card">

                        <input
                            type="checkbox"
                            name="recipients[]"
                            value="PNP"
                            checked
                        >

                        <span class="recipient-icon pnp">
                            PNP
                        </span>

                        <span class="recipient-information">

                            <strong>
                                Philippine National Police
                            </strong>

                            <small>
                                Police and traffic assistance
                            </small>

                        </span>

                    </label>


                    <!-- BFP -->

                    <label class="recipient-card">

                        <input
                            type="checkbox"
                            name="recipients[]"
                            value="BFP"
                            checked
                        >

                        <span class="recipient-icon bfp">
                            BFP
                        </span>

                        <span class="recipient-information">

                            <strong>
                                Bureau of Fire Protection
                            </strong>

                            <small>
                                Fire and rescue assistance
                            </small>

                        </span>

                    </label>


                    <!-- BARANGAY -->

                    <label class="recipient-card">

                        <input
                            type="checkbox"
                            name="recipients[]"
                            value="BRGY"
                            checked
                        >

                        <span class="recipient-icon brgy">
                            BRGY
                        </span>

                        <span class="recipient-information">

                            <strong>
                                Barangay Officials
                            </strong>

                            <small>
                                Local coordination and assistance
                            </small>

                        </span>

                    </label>


                </div>

            </div>


            <!-- MESSAGE -->

            <div class="form-group">

                <label for="sms-message">
                    Emergency Message
                </label>

                <textarea
                    id="sms-message"
                    name="sms_message"
                    rows="6"
                    maxlength="320"
                >MDRRMO ALERT: An emergency incident has been reported in Brgy. Centro. Please coordinate with MDRRMO responders and provide necessary assistance. — MDRRMO Alicia</textarea>

                <div class="message-footer">

                    <span>
                        Emergency SMS notification
                    </span>

                    <span>
                        Maximum 320 characters
                    </span>

                </div>

            </div>


            <!-- PREVIEW -->

            <div class="sms-preview">

                <div class="preview-header">

                    <span class="eyebrow">
                        MESSAGE PREVIEW
                    </span>

                    <span class="preview-label">
                        SMS
                    </span>

                </div>


                <div class="preview-message">

                    <strong>
                        MDRRMO ALERT
                    </strong>

                    <p>
                        An emergency incident has been reported
                        in Brgy. Centro. Please coordinate with
                        MDRRMO responders and provide necessary
                        assistance.
                    </p>

                    <span>
                        — MDRRMO Alicia
                    </span>

                </div>

            </div>


            <!-- ACTION -->

            <div class="sms-actions">

                <button
                    type="button"
                    class="secondary-button"
                >
                    Save as Draft
                </button>


                <button
                    type="button"
                    class="primary-button sms-send-button"
                >
                    Send SMS Notification
                </button>

            </div>


        </div>

    </section>


    <!-- =====================================================
         SMS HISTORY
    ====================================================== -->

    <section class="dashboard-card sms-history-card">


        <div class="card-header">

            <div>

                <span class="eyebrow">
                    COMMUNICATION LOG
                </span>

                <h3>
                    SMS Dispatch History
                </h3>

            </div>

        </div>


        <div class="sms-table-wrapper">

            <table class="sms-table">

                <thead>

                    <tr>

                        <th>
                            Incident
                        </th>

                        <th>
                            Barangay
                        </th>

                        <th>
                            Recipient
                        </th>

                        <th>
                            Time
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($smsHistory as $sms): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= e($sms['incident']) ?>
                                </strong>

                                <span>
                                    <?= e($sms['type']) ?>
                                </span>

                            </td>


                            <td>
                                <?= e($sms['barangay']) ?>
                            </td>


                            <td>
                                <?= e($sms['recipient']) ?>
                            </td>


                            <td>
                                <?= e($sms['time']) ?>
                            </td>


                            <td>

                                <span
                                    class="sms-delivery-status <?= e($sms['statusClass']) ?>"
                                >
                                    <?= e($sms['status']) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Dispatch & Coordination
        </span>

    </footer>


</main>

</body>

</html>