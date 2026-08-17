<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DUMMY INCIDENT DATA
|--------------------------------------------------------------------------
| Temporary data for UI development.
| Database integration will be added later.
|--------------------------------------------------------------------------
*/

$incident = [
    'id' => 'INC-2026-001',
    'reference' => 'IR-2026-001248',

    'type' => 'Vehicular Accident',
    'category' => 'Accident',
    'severity' => 'High',
    'status' => 'Active',

    'date' => 'August 17, 2026',
    'time' => '10:42 AM',

    'location' => 'Brgy. Centro',
    'address' => 'National Highway, Brgy. Centro, Alicia, Isabela',

    'latitude' => '16.7798',
    'longitude' => '121.6976',

    'description' =>
        'A vehicular accident involving two motorcycles was reported along the National Highway. MDRRMO responders were dispatched to the location to assess the situation and provide immediate assistance.',

    'reportedBy' => 'MDRRMO Responder',
    'responder' => 'Team Alpha',
    'contact' => '0912 345 6789',

    'personsInvolved' => 2,
    'injured' => 2,
    'deceased' => 0,

    'dispatchStatus' => 'Dispatched',

    'pnpStatus' => 'Sent',
    'bfpStatus' => 'Sent',
    'barangayStatus' => 'Sent',

    'createdAt' => 'August 17, 2026 • 10:42 AM',
    'updatedAt' => 'August 17, 2026 • 10:51 AM'
];


/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function e(string|int|float $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/*
|--------------------------------------------------------------------------
| STATUS HELPERS
|--------------------------------------------------------------------------
*/

$statusClass = match ($incident['status']) {
    'Active' => 'status-active',
    'Responding' => 'status-responding',
    'Completed' => 'status-completed',
    'Dispatched' => 'status-dispatched',
    default => 'status-default'
};

$severityClass = match ($incident['severity']) {
    'High' => 'severity-high',
    'Moderate' => 'severity-moderate',
    'Low' => 'severity-low',
    default => 'severity-default'
};


/*
|--------------------------------------------------------------------------
| CURRENT PAGE
|--------------------------------------------------------------------------
*/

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

    <title>
        Incident Details | MDRRMO
    </title>

    <link
        rel="stylesheet"
        href="assets/css/incident-view.css"
    >

</head>


<body>

<a
    href="#main-content"
    class="skip-link"
>
    Skip to main content
</a>


<!-- =========================================================
     SIDEBAR
========================================================== -->

<aside class="sidebar">

    <!-- BRAND -->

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


    <!-- NAVIGATION -->

    <nav
        class="sidebar-nav"
        aria-label="Main navigation"
    >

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

            $isActive =
                $currentPage === $link['href'];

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

            $isActive =
                $currentPage === $link['href'];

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

            $isActive =
                $currentPage === $link['href'];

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


        <a
            href="logout.php"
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


    <!-- SYSTEM STATUS -->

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
                INCIDENT REPORTS
            </span>

            <h2>
                Incident Details
            </h2>

        </div>


        <div class="topbar-actions">

            <button
                type="button"
                class="notification-button"
                aria-label="View notifications"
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
                        MDRRMO Administrator
                    </strong>

                    <span>
                        MDRRMO Administrator
                    </span>

                </div>

            </div>

        </div>

    </header>



    <!-- =====================================================
         PAGE CONTENT
    ====================================================== -->

    <div class="page-content">


        <!-- BACK BUTTON -->

        <div class="page-navigation">

            <a
                href="incidents.php"
                class="back-link"
            >
                ← Back to Incident Reports
            </a>

        </div>



        <!-- =================================================
             INCIDENT HEADER
        ================================================== -->

        <section class="incident-header-card">

            <div class="incident-header-left">

                <div class="incident-code">
                    <?= e($incident['id']) ?>
                </div>

                <div>

                    <span class="eyebrow">
                        INCIDENT REPORT
                    </span>

                    <h1>
                        <?= e($incident['type']) ?>
                    </h1>

                    <p>
                        <?= e($incident['reference']) ?>
                    </p>

                </div>

            </div>


            <div class="incident-header-status">

                <span
                    class="severity-badge <?= e($severityClass) ?>"
                >
                    <?= e($incident['severity']) ?> Priority
                </span>

                <span
                    class="status-badge <?= e($statusClass) ?>"
                >
                    <?= e($incident['status']) ?>
                </span>

            </div>

        </section>



        <!-- =================================================
             MAIN INCIDENT GRID
        ================================================== -->

        <section class="incident-details-grid">


            <!-- =============================================
                 INCIDENT INFORMATION
            ============================================== -->

            <article class="details-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            INCIDENT INFORMATION
                        </span>

                        <h2>
                            Incident Overview
                        </h2>

                    </div>

                </div>


                <div class="information-grid">


                    <div class="information-item">

                        <span>
                            Incident Type
                        </span>

                        <strong>
                            <?= e($incident['type']) ?>
                        </strong>

                    </div>


                    <div class="information-item">

                        <span>
                            Category
                        </span>

                        <strong>
                            <?= e($incident['category']) ?>
                        </strong>

                    </div>


                    <div class="information-item">

                        <span>
                            Date
                        </span>

                        <strong>
                            <?= e($incident['date']) ?>
                        </strong>

                    </div>


                    <div class="information-item">

                        <span>
                            Time Reported
                        </span>

                        <strong>
                            <?= e($incident['time']) ?>
                        </strong>

                    </div>


                    <div class="information-item full-width">

                        <span>
                            Location
                        </span>

                        <strong>
                            <?= e($incident['location']) ?>
                        </strong>

                        <small>
                            <?= e($incident['address']) ?>
                        </small>

                    </div>


                </div>

            </article>



            <!-- =============================================
                 PEOPLE INVOLVED
            ============================================== -->

            <article class="details-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            CASUALTY INFORMATION
                        </span>

                        <h2>
                            Persons Involved
                        </h2>

                    </div>

                </div>


                <div class="casualty-grid">


                    <div class="casualty-item">

                        <strong>
                            <?= e($incident['personsInvolved']) ?>
                        </strong>

                        <span>
                            Persons Involved
                        </span>

                    </div>


                    <div class="casualty-item injured">

                        <strong>
                            <?= e($incident['injured']) ?>
                        </strong>

                        <span>
                            Injured
                        </span>

                    </div>


                    <div class="casualty-item deceased">

                        <strong>
                            <?= e($incident['deceased']) ?>
                        </strong>

                        <span>
                            Deceased
                        </span>

                    </div>


                </div>

            </article>



            <!-- =============================================
                 DESCRIPTION
            ============================================== -->

            <article class="details-card full-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            INCIDENT DETAILS
                        </span>

                        <h2>
                            Description
                        </h2>

                    </div>

                </div>


                <div class="description-box">

                    <p>
                        <?= e($incident['description']) ?>
                    </p>

                </div>

            </article>



            <!-- =============================================
                 LOCATION
            ============================================== -->

            <article class="details-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            LOCATION DATA
                        </span>

                        <h2>
                            Incident Location
                        </h2>

                    </div>

                    <a
                        href="risk-map.php"
                        class="card-action"
                    >
                        View Risk Map
                    </a>

                </div>


                <div class="location-details">

                    <div class="location-row">

                        <span>
                            Barangay
                        </span>

                        <strong>
                            <?= e($incident['location']) ?>
                        </strong>

                    </div>


                    <div class="location-row">

                        <span>
                            Latitude
                        </span>

                        <strong>
                            <?= e($incident['latitude']) ?>
                        </strong>

                    </div>


                    <div class="location-row">

                        <span>
                            Longitude
                        </span>

                        <strong>
                            <?= e($incident['longitude']) ?>
                        </strong>

                    </div>


                    <div class="coordinates-box">

                        📍

                        <?= e($incident['latitude']) ?>,
                        <?= e($incident['longitude']) ?>

                    </div>

                </div>

            </article>



            <!-- =============================================
                 RESPONSE INFORMATION
            ============================================== -->

            <article class="details-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            RESPONSE
                        </span>

                        <h2>
                            Response Information
                        </h2>

                    </div>

                </div>


                <div class="response-details">


                    <div class="response-row">

                        <span>
                            Assigned Responder
                        </span>

                        <strong>
                            <?= e($incident['responder']) ?>
                        </strong>

                    </div>


                    <div class="response-row">

                        <span>
                            Dispatch Status
                        </span>

                        <strong class="response-status">
                            <?= e($incident['dispatchStatus']) ?>
                        </strong>

                    </div>


                    <div class="response-row">

                        <span>
                            Contact Number
                        </span>

                        <strong>
                            <?= e($incident['contact']) ?>
                        </strong>

                    </div>


                </div>

            </article>



            <!-- =============================================
                 AGENCY NOTIFICATIONS
            ============================================== -->

            <article class="details-card full-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            COORDINATION
                        </span>

                        <h2>
                            Agency Notifications
                        </h2>

                    </div>

                    <a
                        href="dispatch.php"
                        class="card-action"
                    >
                        Open Dispatch
                    </a>

                </div>


                <div class="notification-grid">


                    <div class="agency-notification">

                        <div class="agency-code">
                            PNP
                        </div>

                        <div>

                            <strong>
                                Philippine National Police
                            </strong>

                            <span>
                                Notification sent
                            </span>

                        </div>

                        <span class="sent-status">
                            <?= e($incident['pnpStatus']) ?>
                        </span>

                    </div>


                    <div class="agency-notification">

                        <div class="agency-code">
                            BFP
                        </div>

                        <div>

                            <strong>
                                Bureau of Fire Protection
                            </strong>

                            <span>
                                Notification sent
                            </span>

                        </div>

                        <span class="sent-status">
                            <?= e($incident['bfpStatus']) ?>
                        </span>

                    </div>


                    <div class="agency-notification">

                        <div class="agency-code">
                            BRGY
                        </div>

                        <div>

                            <strong>
                                Barangay Officials
                            </strong>

                            <span>
                                Notification sent
                            </span>

                        </div>

                        <span class="sent-status">
                            <?= e($incident['barangayStatus']) ?>
                        </span>

                    </div>


                </div>

            </article>



            <!-- =============================================
                 INCIDENT TIMELINE
            ============================================== -->

            <article class="details-card full-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            RECORD HISTORY
                        </span>

                        <h2>
                            Incident Timeline
                        </h2>

                    </div>

                </div>


                <div class="timeline">


                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div>

                            <strong>
                                Incident Reported
                            </strong>

                            <span>
                                <?= e($incident['createdAt']) ?>
                            </span>

                        </div>

                    </div>


                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div>

                            <strong>
                                Response Team Dispatched
                            </strong>

                            <span>
                                Team Alpha was assigned to the incident.
                            </span>

                        </div>

                    </div>


                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div>

                            <strong>
                                Agency Notifications Sent
                            </strong>

                            <span>
                                PNP, BFP, and Barangay Officials were notified.
                            </span>

                        </div>

                    </div>


                    <div class="timeline-item">

                        <div class="timeline-dot current"></div>

                        <div>

                            <strong>
                                Incident Currently Active
                            </strong>

                            <span>
                                Last updated <?= e($incident['updatedAt']) ?>
                            </span>

                        </div>

                    </div>


                </div>

            </article>


        </section>



        <!-- =================================================
             ACTIONS
        ================================================== -->

        <section class="incident-actions">

            <a
                href="incidents.php"
                class="secondary-button"
            >
                ← Back to Incidents
            </a>

            <a
                href="dispatch.php"
                class="primary-button"
            >
                Open Dispatch Coordination
            </a>

        </section>



        <!-- FOOTER -->

        <footer class="dashboard-footer">

            <span>
                MDRRMO Emergency Management System
            </span>

            <span>
                Incident Management Module
            </span>

        </footer>


    </div>

</main>

</body>

</html>