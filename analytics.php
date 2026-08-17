<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DUMMY DATA
|--------------------------------------------------------------------------
| Temporary data for UI development.
| Database and spatial analysis processing will be connected later.
|--------------------------------------------------------------------------
*/

$adminName = 'MDRRMO Administrator';


/*
|--------------------------------------------------------------------------
| ANALYSIS SUMMARY
|--------------------------------------------------------------------------
*/

$analysisSummary = [
    [
        'label' => 'Highest Risk Barangay',
        'value' => 'Brgy. Centro',
        'description' => '38 recorded incidents',
        'class' => 'danger',
        'icon' => '!'
    ],
    [
        'label' => 'Most Common Incident',
        'value' => 'Vehicular Accident',
        'description' => '38% of total incidents',
        'class' => 'warning',
        'icon' => 'ACC'
    ],
    [
        'label' => 'Peak Incident Area',
        'value' => 'National Road',
        'description' => 'High incident concentration',
        'class' => 'info',
        'icon' => '⌖'
    ],
    [
        'label' => 'Trend Status',
        'value' => 'Increasing',
        'description' => '+12% compared with previous period',
        'class' => 'success',
        'icon' => '↗'
    ],
];


/*
|--------------------------------------------------------------------------
| BARANGAY RISK ANALYSIS
|--------------------------------------------------------------------------
*/

$barangayAnalysis = [
    [
        'rank' => 1,
        'barangay' => 'Brgy. Centro',
        'incidents' => 38,
        'percentage' => 31,
        'commonIncident' => 'Vehicular Accident',
        'risk' => 'HIGH',
        'riskClass' => 'high'
    ],
    [
        'rank' => 2,
        'barangay' => 'Brgy. San Felipe',
        'incidents' => 29,
        'percentage' => 24,
        'commonIncident' => 'Medical Emergency',
        'risk' => 'MODERATE',
        'riskClass' => 'medium'
    ],
    [
        'rank' => 3,
        'barangay' => 'Brgy. Rizal',
        'incidents' => 24,
        'percentage' => 20,
        'commonIncident' => 'Patient Transfer',
        'risk' => 'MODERATE',
        'riskClass' => 'medium'
    ],
    [
        'rank' => 4,
        'barangay' => 'Brgy. San Pablo',
        'incidents' => 18,
        'percentage' => 15,
        'commonIncident' => 'Fire Incident',
        'risk' => 'LOW',
        'riskClass' => 'low'
    ],
    [
        'rank' => 5,
        'barangay' => 'Brgy. Victoria',
        'incidents' => 14,
        'percentage' => 10,
        'commonIncident' => 'Medical Emergency',
        'risk' => 'LOW',
        'riskClass' => 'low'
    ],
];


/*
|--------------------------------------------------------------------------
| INCIDENT TYPE ANALYSIS
|--------------------------------------------------------------------------
*/

$incidentTypes = [
    [
        'type' => 'Vehicular Accident',
        'count' => 48,
        'percentage' => 38,
        'trend' => '+14%',
        'trendClass' => 'up'
    ],
    [
        'type' => 'Medical Emergency',
        'count' => 34,
        'percentage' => 27,
        'trend' => '+8%',
        'trendClass' => 'up'
    ],
    [
        'type' => 'Patient Transfer',
        'count' => 24,
        'percentage' => 19,
        'trend' => '-3%',
        'trendClass' => 'down'
    ],
    [
        'type' => 'Fire Incident',
        'count' => 11,
        'percentage' => 9,
        'trend' => '+5%',
        'trendClass' => 'up'
    ],
    [
        'type' => 'Other',
        'count' => 9,
        'percentage' => 7,
        'trend' => '0%',
        'trendClass' => 'neutral'
    ],
];


/*
|--------------------------------------------------------------------------
| HOTSPOT ANALYSIS
|--------------------------------------------------------------------------
*/

$hotspots = [
    [
        'location' => 'National Road',
        'barangay' => 'Brgy. Centro',
        'incidents' => 22,
        'type' => 'Vehicular Accidents',
        'risk' => 'HIGH',
        'class' => 'high'
    ],
    [
        'location' => 'Public Market Area',
        'barangay' => 'Brgy. Centro',
        'incidents' => 16,
        'type' => 'Medical Emergencies',
        'risk' => 'HIGH',
        'class' => 'high'
    ],
    [
        'location' => 'Barangay Road',
        'barangay' => 'Brgy. San Felipe',
        'incidents' => 13,
        'type' => 'Medical Emergencies',
        'risk' => 'MODERATE',
        'class' => 'medium'
    ],
];


/*
|--------------------------------------------------------------------------
| DECISION SUPPORT RECOMMENDATIONS
|--------------------------------------------------------------------------
*/

$recommendations = [
    [
        'priority' => 'HIGH PRIORITY',
        'title' => 'Road Safety Intervention',
        'description' =>
            'Vehicular accidents show high concentration around the National Road in Brgy. Centro. Consider targeted road-safety activities, coordination, or public awareness programs.',
        'class' => 'high'
    ],
    [
        'priority' => 'MODERATE PRIORITY',
        'title' => 'Community Medical Preparedness',
        'description' =>
            'Medical emergencies are increasing in Brgy. San Felipe. Consider preparedness seminars and coordination with barangay health and emergency personnel.',
        'class' => 'medium'
    ],
    [
        'priority' => 'MODERATE PRIORITY',
        'title' => 'Patient Transfer Monitoring',
        'description' =>
            'Recurring patient transfers were observed in Brgy. Rizal. Review transfer patterns and resource requirements for future preparedness planning.',
        'class' => 'medium'
    ],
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

   <title>Spatial Analysis | MDRRMO</title>

    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/analytics.css">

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
========================================================= -->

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
                'href' => 'spatial-analysis.php',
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
========================================================= -->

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
                Spatial Analysis
            </h2>

        </div>


        <div class="topbar-actions">

            <button
                type="button"
                class="notification-button"
                title="Notifications"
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
         PAGE INTRODUCTION
    ====================================================== -->

    <section class="page-introduction">

        <div>

            <span class="eyebrow">
                DECISION SUPPORT
            </span>

            <h1>
                Spatial Incident Analysis
            </h1>

            <p>
                Analyze incident patterns, geographic concentrations,
                barangay risk levels, and emerging trends to support
                MDRRMO preparedness and strategic planning.
            </p>

        </div>


        <div class="analysis-controls">

            <label for="analysis-period">
                Analysis Period
            </label>

            <select id="analysis-period">

                <option>
                    Last 30 Days
                </option>

                <option>
                    Last 90 Days
                </option>

                <option>
                    Last 6 Months
                </option>

                <option>
                    Last 12 Months
                </option>

            </select>

        </div>

    </section>


    <!-- =====================================================
         SUMMARY CARDS
    ====================================================== -->

    <section class="summary-grid">

        <?php foreach ($analysisSummary as $item): ?>

            <article class="summary-card">

                <div class="summary-top">

                    <span class="summary-label">
                        <?= e($item['label']) ?>
                    </span>

                    <span
                        class="summary-icon <?= e($item['class']) ?>"
                        aria-hidden="true"
                    >
                        <?= e($item['icon']) ?>
                    </span>

                </div>


                <strong class="summary-value">
                    <?= e($item['value']) ?>
                </strong>


                <span class="summary-description">
                    <?= e($item['description']) ?>
                </span>

            </article>

        <?php endforeach; ?>

    </section>


    <!-- =====================================================
         BARANGAY ANALYSIS
    ====================================================== -->

    <section class="content-grid">


        <article class="analysis-card barangay-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        GEOGRAPHIC DISTRIBUTION
                    </span>

                    <h3>
                        Barangay Incident Analysis
                    </h3>

                </div>

                <a href="risk-map.php">
                    View Risk Map
                </a>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Rank
                            </th>

                            <th>
                                Barangay
                            </th>

                            <th>
                                Incidents
                            </th>

                            <th>
                                Common Incident
                            </th>

                            <th>
                                Risk Level
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach ($barangayAnalysis as $area): ?>

                        <tr>

                            <td>

                                <span class="rank">
                                    <?= e($area['rank']) ?>
                                </span>

                            </td>


                            <td>

                                <strong>
                                    <?= e($area['barangay']) ?>
                                </strong>

                            </td>


                            <td>

                                <div class="incident-count">

                                    <strong>
                                        <?= e($area['incidents']) ?>
                                    </strong>

                                    <div class="mini-progress">

                                        <span
                                            style="width: <?= e($area['percentage']) ?>%;"
                                        ></span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <?= e($area['commonIncident']) ?>

                            </td>


                            <td>

                                <span
                                    class="risk-badge <?= e($area['riskClass']) ?>"
                                >
                                    <?= e($area['risk']) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </article>


        <!-- =================================================
             INCIDENT TYPE ANALYSIS
        ================================================== -->

        <article class="analysis-card incident-type-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        INCIDENT CLASSIFICATION
                    </span>

                    <h3>
                        Incident Type Trends
                    </h3>

                </div>

            </div>


            <div class="type-list">

                <?php foreach ($incidentTypes as $type): ?>

                    <div class="type-item">

                        <div class="type-header">

                            <strong>
                                <?= e($type['type']) ?>
                            </strong>

                            <span>
                                <?= e($type['percentage']) ?>%
                            </span>

                        </div>


                        <div class="type-progress">

                            <span
                                style="width: <?= e($type['percentage']) ?>%;"
                            ></span>

                        </div>


                        <div class="type-footer">

                            <span>
                                <?= e($type['count']) ?> incidents
                            </span>

                            <span
                                class="trend <?= e($type['trendClass']) ?>"
                            >
                                <?= e($type['trend']) ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </article>

    </section>


    <!-- =====================================================
         HOTSPOT ANALYSIS
    ====================================================== -->

    <section class="analysis-card hotspot-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    SPATIAL CLUSTERING
                </span>

                <h3>
                    Incident Hotspots
                </h3>

                <p>
                    Locations showing concentrated incident activity
                    within the selected analysis period.
                </p>

            </div>


            <a href="risk-map.php">
                Open Map
            </a>

        </div>


        <div class="hotspot-grid">

            <?php foreach ($hotspots as $hotspot): ?>

                <article class="hotspot-item">

                    <div class="hotspot-header">

                        <span
                            class="hotspot-marker <?= e($hotspot['class']) ?>"
                        >
                            ⌖
                        </span>

                        <span
                            class="risk-badge <?= e($hotspot['class']) ?>"
                        >
                            <?= e($hotspot['risk']) ?>
                        </span>

                    </div>


                    <h4>
                        <?= e($hotspot['location']) ?>
                    </h4>


                    <span class="hotspot-location">
                        <?= e($hotspot['barangay']) ?>
                    </span>


                    <div class="hotspot-details">

                        <div>

                            <span>
                                Incidents
                            </span>

                            <strong>
                                <?= e($hotspot['incidents']) ?>
                            </strong>

                        </div>


                        <div>

                            <span>
                                Primary Type
                            </span>

                            <strong>
                                <?= e($hotspot['type']) ?>
                            </strong>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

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
            Spatial Analytics & Decision Support
        </span>

    </footer>


</main>

</body>

</html>