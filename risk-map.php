<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DUMMY RISK MAP DATA
|--------------------------------------------------------------------------
| Temporary data for UI development.
| This will later be replaced with database/GIS-generated data.
|--------------------------------------------------------------------------
*/

$municipality = 'Alicia, Isabela';

$riskAreas = [
    [
        'name' => 'Brgy. Centro',
        'risk' => 'HIGH',
        'riskClass' => 'high',
        'incidents' => 42,
        'accidents' => 21,
        'medical' => 12,
        'fire' => 5,
        'other' => 4,
        'trend' => '+18%',
        'description' => 'High concentration of reported incidents.'
    ],
    [
        'name' => 'Brgy. San Felipe',
        'risk' => 'MODERATE',
        'riskClass' => 'moderate',
        'incidents' => 29,
        'accidents' => 12,
        'medical' => 9,
        'fire' => 3,
        'other' => 5,
        'trend' => '+11%',
        'description' => 'Increasing incident frequency.'
    ],
    [
        'name' => 'Brgy. Rizal',
        'risk' => 'MODERATE',
        'riskClass' => 'moderate',
        'incidents' => 24,
        'accidents' => 7,
        'medical' => 10,
        'fire' => 2,
        'other' => 5,
        'trend' => '+7%',
        'description' => 'Recurring patient transfer activity.'
    ],
    [
        'name' => 'Brgy. San Pablo',
        'risk' => 'LOW',
        'riskClass' => 'low',
        'incidents' => 13,
        'accidents' => 4,
        'medical' => 5,
        'fire' => 2,
        'other' => 2,
        'trend' => '-3%',
        'description' => 'Low incident concentration.'
    ],
    [
        'name' => 'Brgy. Villa Gracia',
        'risk' => 'LOW',
        'riskClass' => 'low',
        'incidents' => 9,
        'accidents' => 3,
        'medical' => 3,
        'fire' => 1,
        'other' => 2,
        'trend' => '-5%',
        'description' => 'Limited number of reported incidents.'
    ],
];


/*
|--------------------------------------------------------------------------
| SUMMARY DATA
|--------------------------------------------------------------------------
*/

$totalIncidents = array_sum(
    array_column($riskAreas, 'incidents')
);

$highRiskAreas = count(
    array_filter(
        $riskAreas,
        fn(array $area): bool => $area['risk'] === 'HIGH'
    )
);

$moderateRiskAreas = count(
    array_filter(
        $riskAreas,
        fn(array $area): bool => $area['risk'] === 'MODERATE'
    )
);

$lowRiskAreas = count(
    array_filter(
        $riskAreas,
        fn(array $area): bool => $area['risk'] === 'LOW'
    )
);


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

    <title>Risk Map | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/dashboard.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/risk-map.css"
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
                Risk Map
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
         PAGE HEADER
    ====================================================== -->

    <section class="page-header">

        <div>

            <span class="eyebrow">
                SPATIAL INCIDENT ANALYSIS
            </span>

            <h1>
                Incident Risk Map
            </h1>

            <p>
                Visualize incident concentration and identify
                priority areas for preparedness and response planning.
            </p>

        </div>


        <div class="map-location">

            <span>
                LOCATION
            </span>

            <strong>
                <?= e($municipality) ?>
            </strong>

        </div>

    </section>


    <!-- =====================================================
         SUMMARY CARDS
    ====================================================== -->

    <section class="risk-summary-grid">


        <article class="risk-summary-card">

            <span>
                TOTAL INCIDENTS
            </span>

            <strong>
                <?= e(number_format($totalIncidents)) ?>
            </strong>

            <small>
                Recorded incidents in mapped areas
            </small>

        </article>


        <article class="risk-summary-card high-summary">

            <span>
                HIGH RISK AREAS
            </span>

            <strong>
                <?= e($highRiskAreas) ?>
            </strong>

            <small>
                Require priority attention
            </small>

        </article>


        <article class="risk-summary-card moderate-summary">

            <span>
                MODERATE RISK
            </span>

            <strong>
                <?= e($moderateRiskAreas) ?>
            </strong>

            <small>
                Areas showing notable activity
            </small>

        </article>


        <article class="risk-summary-card low-summary">

            <span>
                LOW RISK AREAS
            </span>

            <strong>
                <?= e($lowRiskAreas) ?>
            </strong>

            <small>
                Lower incident concentration
            </small>

        </article>

    </section>


    <!-- =====================================================
         MAP + LEGEND
    ====================================================== -->

    <section class="risk-map-layout">


        <!-- MAP -->

        <article class="dashboard-card map-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        SPATIAL VIEW
                    </span>

                    <h3>
                        Incident Concentration
                    </h3>

                </div>


                <select
                    class="map-filter"
                    aria-label="Map data period"
                >

                    <option>
                        Last 30 Days
                    </option>

                    <option>
                        Last 90 Days
                    </option>

                    <option>
                        This Year
                    </option>

                </select>

            </div>


            <!--
                Temporary map representation.

                Later this area can be replaced with:
                - Leaflet
                - Google Maps
                - OpenStreetMap
                - GIS-generated risk layers
            -->

            <div class="risk-map-container">

                <div class="map-grid"></div>


                <!-- Roads -->

                <div class="road road-one"></div>

                <div class="road road-two"></div>

                <div class="road road-three"></div>


                <!-- Risk Zones -->

                <div class="risk-zone zone-high">

                    <span>
                        HIGH
                    </span>

                </div>


                <div class="risk-zone zone-moderate">

                    <span>
                        MODERATE
                    </span>

                </div>


                <div class="risk-zone zone-low">

                    <span>
                        LOW
                    </span>

                </div>


                <!-- Incident Markers -->

                <button
                    class="map-marker marker-one"
                    title="Brgy. Centro - 42 incidents"
                >
                    42
                </button>


                <button
                    class="map-marker marker-two"
                    title="Brgy. San Felipe - 29 incidents"
                >
                    29
                </button>


                <button
                    class="map-marker marker-three"
                    title="Brgy. Rizal - 24 incidents"
                >
                    24
                </button>


                <button
                    class="map-marker marker-four"
                    title="Brgy. San Pablo - 13 incidents"
                >
                    13
                </button>


                <button
                    class="map-marker marker-five"
                    title="Brgy. Villa Gracia - 9 incidents"
                >
                    9
                </button>


                <!-- Barangay Labels -->

                <span class="map-label label-centro">
                    Brgy. Centro
                </span>

                <span class="map-label label-san-felipe">
                    Brgy. San Felipe
                </span>

                <span class="map-label label-rizal">
                    Brgy. Rizal
                </span>

                <span class="map-label label-san-pablo">
                    Brgy. San Pablo
                </span>

                <span class="map-label label-villa">
                    Brgy. Villa Gracia
                </span>


                <!-- Map Center -->

                <div class="map-center-label">
                    ALICIA
                </div>

            </div>


            <!-- MAP LEGEND -->

            <div class="map-legend">

                <strong>
                    Risk Level
                </strong>

                <span>
                    <i class="legend-dot high"></i>
                    High
                </span>

                <span>
                    <i class="legend-dot moderate"></i>
                    Moderate
                </span>

                <span>
                    <i class="legend-dot low"></i>
                    Low
                </span>

            </div>

        </article>


        <!-- RISK AREA LIST -->

        <article class="dashboard-card risk-area-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        PRIORITY AREAS
                    </span>

                    <h3>
                        Risk Assessment
                    </h3>

                </div>

            </div>


            <div class="risk-area-list">

                <?php foreach ($riskAreas as $area): ?>

                    <div class="risk-area-item">

                        <div class="risk-area-rank <?= e($area['riskClass']) ?>">

                            <?= e($area['rank'] ?? '') ?>

                        </div>


                        <div class="risk-area-info">

                            <strong>
                                <?= e($area['name']) ?>
                            </strong>

                            <span>
                                <?= e($area['description']) ?>
                            </span>


                            <div class="risk-area-meta">

                                <span>
                                    <?= e($area['incidents']) ?> incidents
                                </span>

                                <span>
                                    <?= e($area['trend']) ?>
                                </span>

                            </div>

                        </div>


                        <span
                            class="risk-badge <?= e($area['riskClass']) ?>"
                        >
                            <?= e($area['risk']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </article>

    </section>


    <!-- =====================================================
         INCIDENT BREAKDOWN
    ====================================================== -->

    <section class="dashboard-card risk-breakdown-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    INCIDENT BREAKDOWN
                </span>

                <h3>
                    Incidents by Priority Area
                </h3>

            </div>


            <a href="analytics.php">
                View Analytics
            </a>

        </div>


        <div class="risk-table-wrapper">

            <table class="risk-table">

                <thead>

                    <tr>

                        <th>
                            Priority Area
                        </th>

                        <th>
                            Risk Level
                        </th>

                        <th>
                            Total
                        </th>

                        <th>
                            Accidents
                        </th>

                        <th>
                            Medical
                        </th>

                        <th>
                            Fire
                        </th>

                        <th>
                            Other
                        </th>

                        <th>
                            Trend
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($riskAreas as $area): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= e($area['name']) ?>
                                </strong>
                            </td>


                            <td>

                                <span
                                    class="table-risk <?= e($area['riskClass']) ?>"
                                >
                                    <?= e($area['risk']) ?>
                                </span>

                            </td>


                            <td>
                                <strong>
                                    <?= e($area['incidents']) ?>
                                </strong>
                            </td>


                            <td>
                                <?= e($area['accidents']) ?>
                            </td>


                            <td>
                                <?= e($area['medical']) ?>
                            </td>


                            <td>
                                <?= e($area['fire']) ?>
                            </td>


                            <td>
                                <?= e($area['other']) ?>
                            </td>


                            <td>

                                <span
                                    class="<?= str_starts_with($area['trend'], '+')
                                        ? 'trend-up'
                                        : 'trend-down' ?>"
                                >
                                    <?= e($area['trend']) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- =====================================================
         DECISION SUPPORT
    ====================================================== -->

    <section class="risk-decision-banner">

        <div>

            <span class="eyebrow">
                DECISION SUPPORT
            </span>

            <h3>
                Priority Planning Recommendation
            </h3>

            <p>
                High incident concentration in
                <strong>Brgy. Centro</strong>
                indicates that the area may require
                increased preparedness activities,
                community awareness programs,
                and response resource planning.
            </p>

        </div>


        <a
            href="analytics.php"
            class="primary-button"
        >
            Open Spatial Analytics
        </a>

    </section>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Risk Mapping & Decision Support
        </span>

    </footer>

</main>

</body>

</html>