<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| MDRRMO INCIDENT DATABASE
|--------------------------------------------------------------------------
| Temporary UI version using dummy data.
| Database/MySQL integration will be added later.
|--------------------------------------------------------------------------
*/

$currentPage = basename($_SERVER['SCRIPT_NAME']);

/*
|--------------------------------------------------------------------------
| DUMMY ADMIN INFORMATION
|--------------------------------------------------------------------------
*/

$adminName = 'MDRRMO Administrator';


/*
|--------------------------------------------------------------------------
| DUMMY INCIDENT DATABASE
|--------------------------------------------------------------------------
*/

function get_incident_database(): array
{
    return [
        [
            'id' => 'INC-2026-001248',
            'date' => 'August 17, 2026',
            'time' => '10:42 AM',
            'type' => 'Vehicular Accident',
            'typeClass' => 'accident',
            'barangay' => 'Brgy. Centro',
            'location' => 'National Highway',
            'reportedBy' => 'Responder 01',
            'responders' => 'Team Alpha',
            'status' => 'Active',
            'statusClass' => 'active'
        ],

        [
            'id' => 'INC-2026-001247',
            'date' => 'August 17, 2026',
            'time' => '10:18 AM',
            'type' => 'Medical Emergency',
            'typeClass' => 'medical',
            'barangay' => 'Brgy. San Felipe',
            'location' => 'Purok 3',
            'reportedBy' => 'Responder 02',
            'responders' => 'Team Bravo',
            'status' => 'Responding',
            'statusClass' => 'responding'
        ],

        [
            'id' => 'INC-2026-001246',
            'date' => 'August 17, 2026',
            'time' => '09:55 AM',
            'type' => 'Patient Transfer',
            'typeClass' => 'transfer',
            'barangay' => 'Brgy. Rizal',
            'location' => 'Barangay Health Center',
            'reportedBy' => 'Responder 03',
            'responders' => 'Team Alpha',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001245',
            'date' => 'August 17, 2026',
            'time' => '09:31 AM',
            'type' => 'Fire Incident',
            'typeClass' => 'fire',
            'barangay' => 'Brgy. San Pablo',
            'location' => 'Purok 2',
            'reportedBy' => 'Responder 04',
            'responders' => 'Team Bravo',
            'status' => 'Dispatched',
            'statusClass' => 'dispatched'
        ],

        [
            'id' => 'INC-2026-001244',
            'date' => 'August 16, 2026',
            'time' => '08:42 PM',
            'type' => 'Vehicular Accident',
            'typeClass' => 'accident',
            'barangay' => 'Brgy. Centro',
            'location' => 'Municipal Road',
            'reportedBy' => 'Responder 01',
            'responders' => 'Team Alpha',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001243',
            'date' => 'August 16, 2026',
            'time' => '05:20 PM',
            'type' => 'Medical Emergency',
            'typeClass' => 'medical',
            'barangay' => 'Brgy. San Felipe',
            'location' => 'Purok 5',
            'reportedBy' => 'Responder 02',
            'responders' => 'Team Bravo',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001242',
            'date' => 'August 16, 2026',
            'time' => '02:15 PM',
            'type' => 'Patient Transfer',
            'typeClass' => 'transfer',
            'barangay' => 'Brgy. Rizal',
            'location' => 'Rural Health Unit',
            'reportedBy' => 'Responder 03',
            'responders' => 'Team Alpha',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001241',
            'date' => 'August 16, 2026',
            'time' => '11:05 AM',
            'type' => 'Vehicular Accident',
            'typeClass' => 'accident',
            'barangay' => 'Brgy. Centro',
            'location' => 'National Highway',
            'reportedBy' => 'Responder 05',
            'responders' => 'Team Charlie',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001240',
            'date' => 'August 15, 2026',
            'time' => '07:45 PM',
            'type' => 'Fire Incident',
            'typeClass' => 'fire',
            'barangay' => 'Brgy. San Pablo',
            'location' => 'Purok 4',
            'reportedBy' => 'Responder 04',
            'responders' => 'Team Bravo',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],

        [
            'id' => 'INC-2026-001239',
            'date' => 'August 15, 2026',
            'time' => '03:12 PM',
            'type' => 'Medical Emergency',
            'typeClass' => 'medical',
            'barangay' => 'Brgy. Centro',
            'location' => 'Public Market',
            'reportedBy' => 'Responder 01',
            'responders' => 'Team Alpha',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ]
    ];
}


/*
|--------------------------------------------------------------------------
| LOAD DATA
|--------------------------------------------------------------------------
*/

$incidents = get_incident_database();


/*
|--------------------------------------------------------------------------
| SUMMARY COUNTS
|--------------------------------------------------------------------------
*/

$totalRecords = count($incidents);

$accidentCount = count(array_filter(
    $incidents,
    static fn(array $incident): bool =>
        $incident['type'] === 'Vehicular Accident'
));

$medicalCount = count(array_filter(
    $incidents,
    static fn(array $incident): bool =>
        $incident['type'] === 'Medical Emergency'
));

$transferCount = count(array_filter(
    $incidents,
    static fn(array $incident): bool =>
        $incident['type'] === 'Patient Transfer'
));

$otherCount = $totalRecords
    - $accidentCount
    - $medicalCount
    - $transferCount;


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

    <title>Incident Database | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/incident-database.css"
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
                'href' => 'incident.php',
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
            href="#"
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


    <!-- =====================================================
         TOPBAR
    ====================================================== -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                DATA & ANALYTICS
            </span>

            <h2>
                Incident Database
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
         PAGE INTRO
    ====================================================== -->

    <section class="page-intro">

        <div>

            <span class="eyebrow">
                CENTRALIZED INCIDENT RECORDS
            </span>

            <h3>
                Incident Database
            </h3>

            <p>
                Centralized historical records of reported
                incidents used for monitoring, analysis,
                risk mapping, and preparedness planning.
            </p>

        </div>


        <div class="page-actions">

            <button
                type="button"
                class="secondary-button"
            >
                Export Records
            </button>

            <a
                href="incident.php"
                class="primary-button"
            >
                + New Incident
            </a>

        </div>

    </section>



    <!-- =====================================================
         SUMMARY CARDS
    ====================================================== -->

    <section class="database-summary">


        <article class="database-stat">

            <span class="database-stat-label">
                TOTAL RECORDS
            </span>

            <strong>
                <?= e(number_format($totalRecords)) ?>
            </strong>

            <small>
                All incident records
            </small>

        </article>


        <article class="database-stat accident-stat">

            <span class="database-stat-label">
                VEHICULAR ACCIDENTS
            </span>

            <strong>
                <?= e(number_format($accidentCount)) ?>
            </strong>

            <small>
                Recorded accidents
            </small>

        </article>


        <article class="database-stat medical-stat">

            <span class="database-stat-label">
                MEDICAL EMERGENCIES
            </span>

            <strong>
                <?= e(number_format($medicalCount)) ?>
            </strong>

            <small>
                Medical-related incidents
            </small>

        </article>


        <article class="database-stat transfer-stat">

            <span class="database-stat-label">
                PATIENT TRANSFERS
            </span>

            <strong>
                <?= e(number_format($transferCount)) ?>
            </strong>

            <small>
                Transfer records
            </small>

        </article>


        <article class="database-stat other-stat">

            <span class="database-stat-label">
                OTHER INCIDENTS
            </span>

            <strong>
                <?= e(number_format($otherCount)) ?>
            </strong>

            <small>
                Other classifications
            </small>

        </article>


    </section>



    <!-- =====================================================
         FILTERS
    ====================================================== -->

    <section class="database-card filter-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    SEARCH & FILTER
                </span>

                <h3>
                    Find Incident Records
                </h3>

            </div>

        </div>


        <form
            class="database-filters"
            method="get"
        >


            <div class="filter-group search-group">

                <label for="search">
                    Search
                </label>

                <input
                    type="search"
                    id="search"
                    name="search"
                    placeholder="Incident ID, location..."
                >

            </div>


            <div class="filter-group">

                <label for="incident-type">
                    Incident Type
                </label>

                <select
                    id="incident-type"
                    name="incident_type"
                >

                    <option value="">
                        All Types
                    </option>

                    <option value="accident">
                        Vehicular Accident
                    </option>

                    <option value="medical">
                        Medical Emergency
                    </option>

                    <option value="transfer">
                        Patient Transfer
                    </option>

                    <option value="fire">
                        Fire Incident
                    </option>

                    <option value="other">
                        Other
                    </option>

                </select>

            </div>


            <div class="filter-group">

                <label for="barangay">
                    Barangay
                </label>

                <select
                    id="barangay"
                    name="barangay"
                >

                    <option value="">
                        All Barangays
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


            <div class="filter-group">

                <label for="status">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                >

                    <option value="">
                        All Statuses
                    </option>

                    <option>
                        Active
                    </option>

                    <option>
                        Responding
                    </option>

                    <option>
                        Dispatched
                    </option>

                    <option>
                        Completed
                    </option>

                </select>

            </div>


            <div class="filter-group">

                <label for="date-from">
                    From
                </label>

                <input
                    type="date"
                    id="date-from"
                    name="date_from"
                >

            </div>


            <div class="filter-group">

                <label for="date-to">
                    To
                </label>

                <input
                    type="date"
                    id="date-to"
                    name="date_to"
                >

            </div>


            <div class="filter-actions">

                <button
                    type="submit"
                    class="primary-button"
                >
                    Apply Filters
                </button>

                <a
                    href="incident-database.php"
                    class="secondary-button"
                >
                    Clear
                </a>

            </div>


        </form>

    </section>



    <!-- =====================================================
         DATABASE TABLE
    ====================================================== -->

    <section class="database-card records-card">


        <div class="card-header">

            <div>

                <span class="eyebrow">
                    INCIDENT RECORDS
                </span>

                <h3>
                    Historical Incident Database
                </h3>

            </div>


            <span class="record-count">

                <?= e(number_format($totalRecords)) ?>
                records

            </span>

        </div>


        <div class="table-wrapper">

            <table class="incident-table">

                <thead>

                    <tr>

                        <th>
                            Incident ID
                        </th>

                        <th>
                            Date & Time
                        </th>

                        <th>
                            Incident Type
                        </th>

                        <th>
                            Barangay
                        </th>

                        <th>
                            Location
                        </th>

                        <th>
                            Reported By
                        </th>

                        <th>
                            Responders
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php foreach ($incidents as $incident): ?>

                    <tr>


                        <td>

                            <strong class="incident-id">

                                <?= e($incident['id']) ?>

                            </strong>

                        </td>


                        <td>

                            <div class="date-time">

                                <strong>
                                    <?= e($incident['date']) ?>
                                </strong>

                                <span>
                                    <?= e($incident['time']) ?>
                                </span>

                            </div>

                        </td>


                        <td>

                            <span
                                class="incident-type <?= e($incident['typeClass']) ?>"
                            >

                                <?= e($incident['type']) ?>

                            </span>

                        </td>


                        <td>

                            <?= e($incident['barangay']) ?>

                        </td>


                        <td>

                            <?= e($incident['location']) ?>

                        </td>


                        <td>

                            <?= e($incident['reportedBy']) ?>

                        </td>


                        <td>

                            <?= e($incident['responders']) ?>

                        </td>


                        <td>

                            <span
                                class="table-status <?= e($incident['statusClass']) ?>"
                            >

                                <?= e($incident['status']) ?>

                            </span>

                        </td>


                        <td>

                            <a
                                href="incident-view.php?id=<?= e($incident['id']) ?>"
                                class="table-action"
                            >
                                View
                            </a>

                        </td>


                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>



        <!-- =================================================
             PAGINATION
        ================================================== -->

        <div class="pagination">

            <span class="pagination-info">
                Showing 1–<?= e($totalRecords) ?>
                of <?= e($totalRecords) ?> records
            </span>


            <div class="pagination-buttons">

                <button
                    type="button"
                    disabled
                >
                    Previous
                </button>

                <button
                    type="button"
                    class="active"
                >
                    1
                </button>

                <button type="button">
                    2
                </button>

                <button type="button">
                    3
                </button>

                <button type="button">
                    Next
                </button>

            </div>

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
            Centralized Incident Database
        </span>

    </footer>


</main>

</body>

</html>