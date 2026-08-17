<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| PAGE CONFIGURATION
|--------------------------------------------------------------------------
*/

$currentPage = basename($_SERVER['SCRIPT_NAME']);

$adminName = 'MDRRMO Administrator';


/*
|--------------------------------------------------------------------------
| DUMMY PREPAREDNESS DATA
|--------------------------------------------------------------------------
| Temporary data for UI development.
| These will later be replaced with database queries.
|--------------------------------------------------------------------------
*/

function get_preparedness_summary(): array
{
    return [
        [
            'label' => 'Preparedness Score',
            'value' => '82%',
            'note' => 'Overall data readiness',
            'tone' => 'orange'
        ],
        [
            'label' => 'Incident Records',
            'value' => 1248,
            'note' => 'Total historical records',
            'tone' => 'navy'
        ],
        [
            'label' => 'Geolocated Records',
            'value' => 1109,
            'note' => '88.9% location coverage',
            'tone' => 'teal'
        ],
        [
            'label' => 'High Risk Areas',
            'value' => 3,
            'note' => 'Require priority attention',
            'tone' => 'warning'
        ],
    ];
}


function get_risk_summary(): array
{
    return [
        [
            'rank' => 1,
            'barangay' => 'Brgy. Centro',
            'incidents' => 38,
            'commonIncident' => 'Vehicular Accident',
            'riskLevel' => 'HIGH',
            'riskClass' => 'high'
        ],
        [
            'rank' => 2,
            'barangay' => 'Brgy. San Felipe',
            'incidents' => 29,
            'commonIncident' => 'Medical Emergency',
            'riskLevel' => 'MODERATE',
            'riskClass' => 'medium'
        ],
        [
            'rank' => 3,
            'barangay' => 'Brgy. Rizal',
            'incidents' => 24,
            'commonIncident' => 'Patient Transfer',
            'riskLevel' => 'MODERATE',
            'riskClass' => 'medium'
        ],
        [
            'rank' => 4,
            'barangay' => 'Brgy. San Pablo',
            'incidents' => 18,
            'commonIncident' => 'Fire Incident',
            'riskLevel' => 'LOW',
            'riskClass' => 'low'
        ],
        [
            'rank' => 5,
            'barangay' => 'Brgy. Victoria',
            'incidents' => 14,
            'commonIncident' => 'Medical Emergency',
            'riskLevel' => 'LOW',
            'riskClass' => 'low'
        ],
    ];
}


function get_incident_classification(): array
{
    return [
        [
            'type' => 'Vehicular Accident',
            'count' => 475,
            'percentage' => 38
        ],
        [
            'type' => 'Medical Emergency',
            'count' => 337,
            'percentage' => 27
        ],
        [
            'type' => 'Patient Transfer',
            'count' => 237,
            'percentage' => 19
        ],
        [
            'type' => 'Fire Incident',
            'count' => 112,
            'percentage' => 9
        ],
        [
            'type' => 'Other',
            'count' => 87,
            'percentage' => 7
        ],
    ];
}


function get_preparedness_recommendations(): array
{
    return [
        [
            'priority' => 'HIGH',
            'class' => 'high',
            'title' => 'Road Safety Intervention',
            'location' => 'Brgy. Centro',
            'reason' => 'High concentration of vehicular accident records.',
            'action' => 'Consider road safety awareness activities and strategic responder positioning.'
        ],
        [
            'priority' => 'MODERATE',
            'class' => 'medium',
            'title' => 'Medical Emergency Preparedness',
            'location' => 'Brgy. San Felipe',
            'reason' => 'Increasing frequency of medical emergency incidents.',
            'action' => 'Consider first-aid training, emergency preparedness seminars, and resource assessment.'
        ],
        [
            'priority' => 'MODERATE',
            'class' => 'medium',
            'title' => 'Patient Transfer Planning',
            'location' => 'Brgy. Rizal',
            'reason' => 'Recurring patient transfer incidents were recorded.',
            'action' => 'Review ambulance availability and patient transfer coordination procedures.'
        ],
    ];
}


function get_report_periods(): array
{
    return [
        [
            'period' => 'Last 30 Days',
            'incidents' => 126,
            'trend' => '+12%',
            'status' => 'Increasing'
        ],
        [
            'period' => 'Last 90 Days',
            'incidents' => 348,
            'trend' => '+8%',
            'status' => 'Increasing'
        ],
        [
            'period' => 'Year to Date',
            'incidents' => 1248,
            'trend' => '+15%',
            'status' => 'Increasing'
        ],
    ];
}


/*
|--------------------------------------------------------------------------
| LOAD DATA
|--------------------------------------------------------------------------
*/

$summary = get_preparedness_summary();
$riskSummary = get_risk_summary();
$classification = get_incident_classification();
$recommendations = get_preparedness_recommendations();
$reportPeriods = get_report_periods();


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

    <title>Preparedness Reports | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/reports.css"
    >

</head>


<body>

<a href="#main-content" class="skip-link">
    Skip to main content
</a>


<!-- =========================================================
     SIDEBAR
========================================================= -->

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
         TOP BAR
    ====================================================== -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                DATA & ANALYTICS
            </span>

            <h2>
                Preparedness Reports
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
                    <?= e(
                        mb_strtoupper(
                            mb_substr($adminName, 0, 1)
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

    <section class="page-intro">

        <span class="eyebrow">
            DECISION SUPPORT
        </span>

        <h1>
            Preparedness & Risk Assessment Reports
        </h1>

        <p>
            Review historical incident patterns, preparedness
            indicators, geographic risk areas, and recommended
            actions to support MDRRMO planning and decision-making.
        </p>


        <div class="report-controls">

            <div>

                <label for="report-period">
                    Report Period
                </label>

                <select id="report-period">

                    <option>
                        Last 30 Days
                    </option>

                    <option>
                        Last 90 Days
                    </option>

                    <option>
                        Year to Date
                    </option>

                    <option>
                        All Records
                    </option>

                </select>

            </div>


            <button
                type="button"
                class="primary-button"
                onclick="window.print()"
            >
                Print Report
            </button>

        </div>

    </section>


    <!-- =====================================================
         PREPAREDNESS SUMMARY
    ====================================================== -->

    <section class="summary-grid">

        <?php foreach ($summary as $item): ?>

            <article class="summary-card">

                <div class="summary-header">

                    <span class="summary-label">
                        <?= e(
                            mb_strtoupper(
                                $item['label']
                            )
                        ) ?>
                    </span>

                    <span
                        class="summary-icon <?= e($item['tone']) ?>"
                        aria-hidden="true"
                    >
                        !
                    </span>

                </div>


                <strong class="summary-value">
                    <?= e(
                        is_numeric($item['value'])
                            ? number_format((int)$item['value'])
                            : $item['value']
                    ) ?>
                </strong>


                <span class="summary-note">
                    <?= e($item['note']) ?>
                </span>

            </article>

        <?php endforeach; ?>

    </section>


    <!-- =====================================================
         REPORT PERIOD OVERVIEW
    ====================================================== -->

    <section class="dashboard-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    INCIDENT TRENDS
                </span>

                <h3>
                    Reporting Period Overview
                </h3>

            </div>

        </div>


        <div class="period-grid">

            <?php foreach ($reportPeriods as $period): ?>

                <div class="period-item">

                    <span>
                        <?= e($period['period']) ?>
                    </span>

                    <strong>
                        <?= e(
                            number_format(
                                $period['incidents']
                            )
                        ) ?>
                    </strong>

                    <small>
                        incidents recorded
                    </small>

                    <div class="period-trend">

                        <span>
                            <?= e($period['trend']) ?>
                        </span>

                        <?= e($period['status']) ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- =====================================================
         RISK ASSESSMENT
    ====================================================== -->

    <section class="dashboard-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    SPATIAL RISK ASSESSMENT
                </span>

                <h3>
                    Barangay Risk Summary
                </h3>

            </div>


            <a href="risk-map.php">
                View Risk Map
            </a>

        </div>


        <div class="table-wrapper">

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

                    <?php foreach ($riskSummary as $area): ?>

                        <tr>

                            <td>
                                <?= e(
                                    sprintf(
                                        '%02d',
                                        $area['rank']
                                    )
                                ) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= e($area['barangay']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= e(
                                    number_format(
                                        $area['incidents']
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= e(
                                    $area['commonIncident']
                                ) ?>
                            </td>

                            <td>

                                <span
                                    class="risk-badge <?= e($area['riskClass']) ?>"
                                >
                                    <?= e($area['riskLevel']) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- =====================================================
         INCIDENT CLASSIFICATION
    ====================================================== -->

    <section class="report-grid">


        <article class="dashboard-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        INCIDENT DATA
                    </span>

                    <h3>
                        Incident Classification
                    </h3>

                </div>

            </div>


            <div class="classification-list">

                <?php foreach ($classification as $item): ?>

                    <div class="classification-item">

                        <div class="classification-label">

                            <span>
                                <?= e($item['type']) ?>
                            </span>

                            <strong>
                                <?= e($item['percentage']) ?>%
                            </strong>

                        </div>


                        <div class="progress">

                            <span
                                style="--progress-width:
                                <?= e($item['percentage']) ?>%;"
                            ></span>

                        </div>


                        <small>
                            <?= e(
                                number_format(
                                    $item['count']
                                )
                            ) ?>
                            recorded incidents
                        </small>

                    </div>

                <?php endforeach; ?>

            </div>

        </article>


        <!-- =================================================
             DATA READINESS
        ================================================== -->

        <article class="dashboard-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        DATA QUALITY
                    </span>

                    <h3>
                        Data Readiness
                    </h3>

                </div>

            </div>


            <div class="readiness">

                <div class="readiness-score">

                    <strong>
                        82%
                    </strong>

                    <span>
                        Overall Readiness
                    </span>

                </div>


                <div class="readiness-bars">

                    <div>

                        <div>

                            <span>
                                Complete Records
                            </span>

                            <strong>
                                94%
                            </strong>

                        </div>

                        <div class="progress">

                            <span
                                style="--progress-width: 94%;"
                            ></span>

                        </div>

                    </div>


                    <div>

                        <div>

                            <span>
                                Geolocation Coverage
                            </span>

                            <strong>
                                89%
                            </strong>

                        </div>

                        <div class="progress">

                            <span
                                style="--progress-width: 89%;"
                            ></span>

                        </div>

                    </div>


                    <div>

                        <div>

                            <span>
                                Classification Accuracy
                            </span>

                            <strong>
                                91%
                            </strong>

                        </div>

                        <div class="progress">

                            <span
                                style="--progress-width: 91%;"
                            ></span>

                        </div>

                    </div>

                </div>

            </div>

        </article>

    </section>


    <!-- =====================================================
         DECISION SUPPORT RECOMMENDATIONS
    ====================================================== -->

    <section class="dashboard-card recommendations-card">

        <div class="card-header">

            <div>

                <span class="eyebrow">
                    DECISION SUPPORT
                </span>

                <h3>
                    Recommended Preparedness Actions
                </h3>

            </div>

            <a href="analytics.php">
                View Spatial Analytics
            </a>

        </div>


        <p class="section-description">
            These recommendations are generated from the
            current dummy incident patterns and are intended
            to demonstrate how historical data can support
            MDRRMO planning.
        </p>


        <div class="recommendation-list">

            <?php foreach ($recommendations as $recommendation): ?>

                <div class="recommendation-item">

                    <div
                        class="recommendation-priority
                        <?= e($recommendation['class']) ?>"
                    >
                        <?= e($recommendation['priority']) ?>
                    </div>


                    <div class="recommendation-content">

                        <strong>
                            <?= e(
                                $recommendation['title']
                            ) ?>
                        </strong>

                        <span>
                            <?= e(
                                $recommendation['location']
                            ) ?>
                        </span>

                        <p>
                            <?= e(
                                $recommendation['reason']
                            ) ?>
                        </p>

                        <small>
                            <strong>
                                Suggested Action:
                            </strong>

                            <?= e(
                                $recommendation['action']
                            ) ?>
                        </small>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- =====================================================
         REPORT FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Preparedness & Decision Support Report
        </span>

    </footer>


</main>

</body>

</html>