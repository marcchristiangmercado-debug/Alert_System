<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DUMMY ADMIN INFORMATION
|--------------------------------------------------------------------------
| Temporary data for UI development.
| Authentication will be connected later.
*/

$adminName = 'MDRRMO Administrator';


/*
|--------------------------------------------------------------------------
| CURRENT PAGE
|--------------------------------------------------------------------------
*/

$currentPage = basename($_SERVER['SCRIPT_NAME']);


/*
|--------------------------------------------------------------------------
| DUMMY RESPONDER DATA
|--------------------------------------------------------------------------
*/

$responders = [
    [
        'id' => 'RSP-001',
        'name' => 'Juan Dela Cruz',
        'role' => 'Emergency Responder',
        'contact' => '0917 123 4567',
        'location' => 'Brgy. Centro',
        'status' => 'Available',
        'statusClass' => 'available',
        'assignment' => 'Station'
    ],

    [
        'id' => 'RSP-002',
        'name' => 'Mark Santos',
        'role' => 'Emergency Responder',
        'contact' => '0918 234 5678',
        'location' => 'Brgy. San Felipe',
        'status' => 'On Scene',
        'statusClass' => 'on-scene',
        'assignment' => 'Vehicular Accident'
    ],

    [
        'id' => 'RSP-003',
        'name' => 'Maria Reyes',
        'role' => 'Medical Responder',
        'contact' => '0919 345 6789',
        'location' => 'Brgy. Rizal',
        'status' => 'Available',
        'statusClass' => 'available',
        'assignment' => 'Station'
    ],

    [
        'id' => 'RSP-004',
        'name' => 'Carlo Mendoza',
        'role' => 'Emergency Responder',
        'contact' => '0920 456 7890',
        'location' => 'Brgy. San Pablo',
        'status' => 'Dispatched',
        'statusClass' => 'dispatched',
        'assignment' => 'Fire Incident'
    ],

    [
        'id' => 'RSP-005',
        'name' => 'Anna Garcia',
        'role' => 'Medical Responder',
        'contact' => '0921 567 8901',
        'location' => 'MDRRMO Station',
        'status' => 'Available',
        'statusClass' => 'available',
        'assignment' => 'Station'
    ],

    [
        'id' => 'RSP-006',
        'name' => 'Pedro Ramos',
        'role' => 'Emergency Responder',
        'contact' => '0922 678 9012',
        'location' => 'Brgy. Centro',
        'status' => 'Off Duty',
        'statusClass' => 'off-duty',
        'assignment' => 'None'
    ],
];


/*
|--------------------------------------------------------------------------
| RESPONDER STATISTICS
|--------------------------------------------------------------------------
*/

$totalResponders = count($responders);

$availableResponders = count(array_filter(
    $responders,
    static fn(array $responder): bool =>
        $responder['statusClass'] === 'available'
));

$activeResponders = count(array_filter(
    $responders,
    static fn(array $responder): bool =>
        in_array(
            $responder['statusClass'],
            ['on-scene', 'dispatched'],
            true
        )
));

$offDutyResponders = count(array_filter(
    $responders,
    static fn(array $responder): bool =>
        $responder['statusClass'] === 'off-duty'
));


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

    <title>Responders | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/responders.css"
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


        <!-- Temporary logout link -->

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
         TOP BAR
    ====================================================== -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                COMMAND CENTER
            </span>

            <h2>
                Responders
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
                    <?= e(
                        mb_strtoupper(
                            mb_substr(
                                $adminName,
                                0,
                                1
                            )
                        )
                    ) ?>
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

    <section class="page-header">

        <div>

            <span class="eyebrow">
                FIELD OPERATIONS
            </span>

            <h3>
                Responder Management
            </h3>

            <p>
                Monitor responder availability, assignments,
                and current operational status.
            </p>

        </div>


        <button
            type="button"
            class="primary-button"
        >
            + Add Responder
        </button>

    </section>


    <!-- =====================================================
         RESPONDER STATISTICS
    ====================================================== -->

    <section class="dashboard-grid stats-grid">


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    TOTAL RESPONDERS
                </span>

                <span
                    class="stat-icon navy"
                    aria-hidden="true"
                >
                    ●
                </span>

            </div>

            <strong class="stat-number">
                <?= e($totalResponders) ?>
            </strong>

            <span class="stat-description">
                Registered field personnel
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    AVAILABLE
                </span>

                <span
                    class="stat-icon teal"
                    aria-hidden="true"
                >
                    ✓
                </span>

            </div>

            <strong class="stat-number">
                <?= e($availableResponders) ?>
            </strong>

            <span class="stat-description">
                Ready for deployment
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    ACTIVE RESPONSE
                </span>

                <span
                    class="stat-icon orange"
                    aria-hidden="true"
                >
                    ↗
                </span>

            </div>

            <strong class="stat-number">
                <?= e($activeResponders) ?>
            </strong>

            <span class="stat-description">
                Currently assigned
            </span>

        </article>


        <article class="stat-card">

            <div class="stat-header">

                <span class="stat-label">
                    OFF DUTY
                </span>

                <span
                    class="stat-icon warning"
                    aria-hidden="true"
                >
                    −
                </span>

            </div>

            <strong class="stat-number">
                <?= e($offDutyResponders) ?>
            </strong>

            <span class="stat-description">
                Currently unavailable
            </span>

        </article>


    </section>


    <!-- =====================================================
         RESPONDER TABLE
    ====================================================== -->

    <section class="dashboard-card responder-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    FIELD PERSONNEL
                </span>

                <h3>
                    Responder Directory
                </h3>

            </div>


            <div class="table-actions">

                <label
                    class="search-box"
                    for="responder-search"
                >

                    <span aria-hidden="true">
                        🔍
                    </span>

                    <input
                        type="search"
                        id="responder-search"
                        placeholder="Search responders..."
                    >

                </label>


                <select
                    id="status-filter"
                    aria-label="Filter by status"
                >

                    <option>
                        All Status
                    </option>

                    <option>
                        Available
                    </option>

                    <option>
                        On Scene
                    </option>

                    <option>
                        Dispatched
                    </option>

                    <option>
                        Off Duty
                    </option>

                </select>

            </div>

        </div>


        <div class="table-wrapper">

            <table class="responder-table">

                <thead>

                    <tr>

                        <th>
                            RESPONDER
                        </th>

                        <th>
                            ROLE
                        </th>

                        <th>
                            CONTACT
                        </th>

                        <th>
                            LOCATION
                        </th>

                        <th>
                            CURRENT ASSIGNMENT
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTION
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php foreach ($responders as $responder): ?>

                    <tr>

                        <td>

                            <div class="responder-info">

                                <div class="responder-avatar">

                                    <?= e(
                                        mb_strtoupper(
                                            mb_substr(
                                                $responder['name'],
                                                0,
                                                1
                                            )
                                        )
                                    ) ?>

                                </div>


                                <div>

                                    <strong>
                                        <?= e($responder['name']) ?>
                                    </strong>

                                    <span>
                                        <?= e($responder['id']) ?>
                                    </span>

                                </div>

                            </div>

                        </td>


                        <td>
                            <?= e($responder['role']) ?>
                        </td>


                        <td>
                            <?= e($responder['contact']) ?>
                        </td>


                        <td>
                            <?= e($responder['location']) ?>
                        </td>


                        <td>

                            <span class="assignment-text">
                                <?= e($responder['assignment']) ?>
                            </span>

                        </td>


                        <td>

                            <span
                                class="responder-status <?= e($responder['statusClass']) ?>"
                            >

                                <span
                                    class="status-dot-small"
                                    aria-hidden="true"
                                ></span>

                                <?= e($responder['status']) ?>

                            </span>

                        </td>


                        <td>

                            <a
                                href="#"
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


        <div class="table-footer">

            <span>
                Showing <?= e($totalResponders) ?> responders
            </span>

            <a href="#">
                View Full Directory →
            </a>

        </div>

    </section>


    <!-- =====================================================
         OPERATIONAL SUMMARY
    ====================================================== -->

    <section class="dashboard-grid responder-bottom-grid">


        <article class="dashboard-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        OPERATIONS
                    </span>

                    <h3>
                        Current Deployment
                    </h3>

                </div>

            </div>


            <div class="deployment-list">

                <div class="deployment-row">

                    <div class="deployment-icon">
                        ACC
                    </div>

                    <div>

                        <strong>
                            Vehicular Accident
                        </strong>

                        <span>
                            Brgy. San Felipe
                        </span>

                    </div>

                    <span class="deployment-count">
                        1 responder
                    </span>

                </div>


                <div class="deployment-row">

                    <div class="deployment-icon">
                        FIR
                    </div>

                    <div>

                        <strong>
                            Fire Incident
                        </strong>

                        <span>
                            Brgy. San Pablo
                        </span>

                    </div>

                    <span class="deployment-count">
                        1 responder
                    </span>

                </div>


                <div class="deployment-row">

                    <div class="deployment-icon">
                        MED
                    </div>

                    <div>

                        <strong>
                            Medical Response
                        </strong>

                        <span>
                            Brgy. Rizal
                        </span>

                    </div>

                    <span class="deployment-count">
                        1 responder
                    </span>

                </div>

            </div>

        </article>


        <article class="dashboard-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        COORDINATION
                    </span>

                    <h3>
                        Responder Availability
                    </h3>

                </div>

            </div>


            <div class="availability-summary">

                <div class="availability-bar">

                    <span
                        style="--availability-width: 50%;"
                    ></span>

                </div>


                <div class="availability-label">

                    <strong>
                        <?= e($availableResponders) ?>
                        of
                        <?= e($totalResponders) ?>
                    </strong>

                    <span>
                        Responders available
                    </span>

                </div>


                <p>
                    Available responders can be assigned
                    to active incidents through the Dispatch
                    & Coordination module.
                </p>


                <a
                    href="dispatch.php"
                    class="secondary-button"
                >
                    Open Dispatch Center
                </a>

            </div>

        </article>


    </section>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Command & Coordination Dashboard
        </span>

    </footer>


</main>

</body>
</html>