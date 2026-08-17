<?php
declare(strict_types=1);



$adminName = 'MDRRMO Administrator';



function get_incident_stats(): array
{
    return [
        [
            'label' => 'Incidents Today',
            'value' => 12,
            'note' => '+3 compared with yesterday',
            'icon' => '!',
            'tone' => 'orange'
        ],
        [
            'label' => 'Active Responses',
            'value' => 4,
            'note' => 'Currently being coordinated',
            'icon' => '↗',
            'tone' => 'navy'
        ],
        [
            'label' => 'Pending Dispatch',
            'value' => 2,
            'note' => 'Awaiting coordination',
            'icon' => '!',
            'tone' => 'warning'
        ],
        [
            'label' => 'Total Incident Records',
            'value' => 1248,
            'note' => 'Cumulative database records',
            'icon' => '▤',
            'tone' => 'teal'
        ],
    ];
}


function get_recent_incidents(): array
{
    return [
        [
            'type' => 'ACC',
            'class' => 'accident',
            'title' => 'Vehicular Accident',
            'location' => 'Brgy. Centro',
            'time' => '10:42 AM',
            'status' => 'Active',
            'statusClass' => 'active'
        ],
        [
            'type' => 'MED',
            'class' => 'medical',
            'title' => 'Medical Emergency',
            'location' => 'Brgy. San Felipe',
            'time' => '10:18 AM',
            'status' => 'Responding',
            'statusClass' => 'active'
        ],
        [
            'type' => 'TRF',
            'class' => 'transfer',
            'title' => 'Patient Transfer',
            'location' => 'Brgy. Rizal',
            'time' => '09:55 AM',
            'status' => 'Completed',
            'statusClass' => 'completed'
        ],
        [
            'type' => 'FIR',
            'class' => 'fire',
            'title' => 'Fire Incident',
            'location' => 'Brgy. San Pablo',
            'time' => '09:31 AM',
            'status' => 'Dispatched',
            'statusClass' => 'dispatched'
        ],
    ];
}


function get_agency_notifications(): array
{
    return [
        [
            'code' => 'PNP',
            'name' => 'Philippine National Police',
            'detail' => '1 pending notification',
            'status' => 'Pending',
            'statusClass' => 'pending'
        ],
        [
            'code' => 'BFP',
            'name' => 'Bureau of Fire Protection',
            'detail' => '1 notification sent',
            'status' => 'Sent',
            'statusClass' => 'sent'
        ],
        [
            'code' => 'BRGY',
            'name' => 'Barangay Officials',
            'detail' => '2 notifications sent',
            'status' => 'Sent',
            'statusClass' => 'sent'
        ],
    ];
}


function get_incident_trend(string $range = '7days'): array
{
    $data = [

        '7days' => [
            ['label' => 'Mon', 'value' => 42],
            ['label' => 'Tue', 'value' => 65],
            ['label' => 'Wed', 'value' => 48],
            ['label' => 'Thu', 'value' => 78],
            ['label' => 'Fri', 'value' => 55],
            ['label' => 'Sat', 'value' => 90],
            ['label' => 'Sun', 'value' => 70],
        ],

        '30days' => [
            ['label' => 'Week 1', 'value' => 145],
            ['label' => 'Week 2', 'value' => 182],
            ['label' => 'Week 3', 'value' => 157],
            ['label' => 'Week 4', 'value' => 214],
        ],

        '12months' => [
            ['label' => 'Jan', 'value' => 156],
            ['label' => 'Feb', 'value' => 142],
            ['label' => 'Mar', 'value' => 178],
            ['label' => 'Apr', 'value' => 165],
            ['label' => 'May', 'value' => 193],
            ['label' => 'Jun', 'value' => 204],
            ['label' => 'Jul', 'value' => 221],
            ['label' => 'Aug', 'value' => 187],
            ['label' => 'Sep', 'value' => 176],
            ['label' => 'Oct', 'value' => 198],
            ['label' => 'Nov', 'value' => 210],
            ['label' => 'Dec', 'value' => 225],
        ],
    ];

    return $data[$range] ?? $data['7days'];
}


function get_incident_distribution(): array
{
    return [
        ['label' => 'Vehicular Accident', 'percent' => 38],
        ['label' => 'Medical Emergency', 'percent' => 27],
        ['label' => 'Patient Transfer', 'percent' => 19],
        ['label' => 'Fire Incident', 'percent' => 9],
        ['label' => 'Other', 'percent' => 7],
    ];
}


function get_priority_risk_areas(): array
{
    return [
        [
            'rank' => 1,
            'tone' => 'high',
            'name' => 'Brgy. Centro',
            'note' => 'High incident concentration',
            'level' => 'HIGH',
            'levelClass' => 'high'
        ],
        [
            'rank' => 2,
            'tone' => 'medium',
            'name' => 'Brgy. San Felipe',
            'note' => 'Increasing incident frequency',
            'level' => 'MODERATE',
            'levelClass' => 'medium'
        ],
        [
            'rank' => 3,
            'tone' => 'medium',
            'name' => 'Brgy. Rizal',
            'note' => 'Recurring patient transfers',
            'level' => 'MODERATE',
            'levelClass' => 'medium'
        ],
    ];
}


function get_preparedness_overview(): array
{
    $totalRecords = 1248;
    $geolocatedRecords = 1109;
    $readinessScore = 82;

    $coverage = $totalRecords > 0
        ? round(($geolocatedRecords / $totalRecords) * 100)
        : 0;

    return [
        'readinessScore' => $readinessScore,
        'totalRecords' => $totalRecords,
        'geolocatedRecords' => $geolocatedRecords,
        'coverage' => $coverage,
    ];
}


/*
|--------------------------------------------------------------------------
| LOAD DASHBOARD DATA
|--------------------------------------------------------------------------
*/

$stats = get_incident_stats();
$incidents = get_recent_incidents();
$agencies = get_agency_notifications();

/*
|--------------------------------------------------------------------------
| INCIDENT TREND FILTER
|--------------------------------------------------------------------------
*/

$allowedRanges = [
    '7days',
    '30days',
    '12months'
];

$trendRange = $_GET['trend'] ?? '7days';

if (!in_array($trendRange, $allowedRanges, true)) {
    $trendRange = '7days';
}

$trend = get_incident_trend($trendRange);

$trendMax = max(array_column($trend, 'value')) ?: 1;

$distribution = get_incident_distribution();
$riskAreas = get_priority_risk_areas();
$preparedness = get_preparedness_overview();

$currentPage = basename($_SERVER['SCRIPT_NAME']);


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

    <title>MDRRMO Command Dashboard</title>

    <link
        rel="stylesheet"
        href="assets/css/dashboard.css"
    >
</head>

<body>

    <a href="#main-content" class="skip-link">Skip to main content</a>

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
                <span>Emergency Management</span>
            </div>

        </div>


        <nav class="sidebar-nav" aria-label="Main navigation">

            <p class="nav-section-title">
                COMMAND CENTER
            </p>

            <?php
            $commandLinks = [
                ['href' => 'dashboard.php', 'icon' => '⌂', 'label' => 'Dashboard'],
                ['href' => 'incidents.php', 'icon' => '!', 'label' => 'Incident Reports'],
                ['href' => 'dispatch.php',  'icon' => '↗', 'label' => 'Dispatch & Coordination'],
                ['href' => 'responders.php','icon' => '●', 'label' => 'Responders'],
            ];
            foreach ($commandLinks as $link):
                $isActive = $currentPage === $link['href'];
            ?>
            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >
                <span class="nav-icon" aria-hidden="true"><?= e($link['icon']) ?></span>
                <?= e($link['label']) ?>
            </a>
            <?php endforeach; ?>


            <p class="nav-section-title">
                DATA & ANALYTICS
            </p>

            <?php
            $dataLinks = [
                ['href' => 'incident-database.php', 'icon' => '▤', 'label' => 'Incident Database'],
                ['href' => 'risk-map.php',           'icon' => '⌖', 'label' => 'Risk Map'],
                ['href' => 'analytics.php',          'icon' => '▥', 'label' => 'Spatial Analytics'],
                ['href' => 'reports.php',            'icon' => '▦', 'label' => 'Preparedness Reports'],
            ];
            foreach ($dataLinks as $link):
                $isActive = $currentPage === $link['href'];
            ?>
            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >
                <span class="nav-icon" aria-hidden="true"><?= e($link['icon']) ?></span>
                <?= e($link['label']) ?>
            </a>
            <?php endforeach; ?>


            <p class="nav-section-title">
                SYSTEM
            </p>

            <?php
            $systemLinks = [
                ['href' => 'users.php',    'icon' => '◉', 'label' => 'User Management'],
                ['href' => 'settings.php', 'icon' => '⚙', 'label' => 'Settings'],
            ];
            foreach ($systemLinks as $link):
                $isActive = $currentPage === $link['href'];
            ?>
            <a
                href="<?= e($link['href']) ?>"
                class="nav-link<?= $isActive ? ' active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >
                <span class="nav-icon" aria-hidden="true"><?= e($link['icon']) ?></span>
                <?= e($link['label']) ?>
            </a>
            <?php endforeach; ?>

            <a href="../logout.php" class="nav-link nav-link-logout">
                <span class="nav-icon" aria-hidden="true">⎋</span>
                Log Out
            </a>

        </nav>


        <div class="sidebar-footer">

            <div class="system-status">
                <span class="status-dot" aria-hidden="true"></span>

                <div>
                    <strong>System Operational</strong>
                    <small>All services available</small>
                </div>
            </div>

        </div>

    </aside>


    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->

    <main class="main-content" id="main-content">


        <!-- =====================================================
             TOP BAR
        ====================================================== -->

        <header class="topbar">

            <div>

                <span class="breadcrumb">
                    COMMAND CENTER
                </span>

                <h2>
                    MDRRMO Dashboard
                </h2>

            </div>


            <div class="topbar-actions">

               <a
    href="dispatch.php"
    class="notification-button"
    aria-label="View notifications (3 unread)"
    title="View Dispatch Notifications"
>
    🔔

    <span class="notification-count">
        3
    </span>
</a>


                <div class="admin-profile">

                    <div class="admin-avatar" aria-hidden="true">
                        <?= e(mb_strtoupper(mb_substr($adminName, 0, 1))) ?>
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
             COMMAND STATUS
        ====================================================== -->

        <section class="command-banner">

            <div class="command-banner-content">

                <div class="command-icon" aria-hidden="true">
                    !
                </div>

                <div>

                    <span class="eyebrow">
                        INCIDENT COMMAND SYSTEM
                    </span>

                    <h3>
                        Coordinating Authority Status
                    </h3>

                    <p>
                        MDRRMO command and coordination services
                        are currently operational.
                    </p>

                </div>

            </div>


            <div class="command-time">

                <span>
                    CURRENT OPERATIONAL STATUS
                </span>

                <strong>
                    ACTIVE
                </strong>

            </div>

        </section>


        <!-- =====================================================
             KEY OPERATIONAL METRICS
        ====================================================== -->

        <section class="dashboard-grid stats-grid">

           <?php foreach ($stats as $stat): ?>

    <?php
    $statLinks = [
        'Incidents Today' => 'incidents.php',
        'Active Responses' => 'responders.php',
        'Pending Dispatch' => 'dispatch.php',
        'Total Incident Records' => 'incident-database.php',
    ];

    $statLink = $statLinks[$stat['label']] ?? '#';
    ?>

    <a
        href="<?= e($statLink) ?>"
        class="stat-card stat-card-link"
    >

        <div class="stat-header">

            <span class="stat-label">
                <?= e(mb_strtoupper($stat['label'])) ?>
            </span>

            <span
                class="stat-icon <?= e($stat['tone']) ?>"
                aria-hidden="true"
            >
                <?= e($stat['icon']) ?>
            </span>

        </div>

        <strong class="stat-number">
            <?= e(number_format((int) $stat['value'])) ?>
        </strong>

        <span class="stat-description">
            <?= e($stat['note']) ?>
        </span>

    </a>

<?php endforeach; ?>

        </section>


        <!-- =====================================================
             ACTIVE INCIDENTS + DISPATCH
        ====================================================== -->

        <section class="dashboard-grid main-grid">


            <!-- ACTIVE INCIDENTS -->

            <article class="dashboard-card incidents-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            OPERATIONS
                        </span>

                        <h3>
                            Recent Incident Reports
                        </h3>

                    </div>

                    <a href="incidents.php">
                        View All
                    </a>

                </div>


                <div class="incident-list">

                    <?php if (empty($incidents)): ?>
                    <p class="empty-state">No incidents reported yet.</p>
                    <?php else: ?>
                        <?php foreach ($incidents as $incident): ?>
                        <div class="incident-row">

                            <div class="incident-type <?= e($incident['class']) ?>" aria-hidden="true">
                                <?= e($incident['type']) ?>
                            </div>

                            <div class="incident-information">

                                <strong>
                                    <?= e($incident['title']) ?>
                                </strong>

                                <span>
                                    <?= e($incident['location']) ?> · <?= e($incident['time']) ?>
                                </span>

                            </div>

                            <span class="incident-status <?= e($incident['statusClass']) ?>">
                                <?= e($incident['status']) ?>
                            </span>

                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>

            </article>


            <!-- DISPATCH -->

            <article class="dashboard-card dispatch-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            COORDINATION
                        </span>

                        <h3>
                            Dispatch Notifications
                        </h3>

                    </div>

                    <a href="dispatch.php">
                        Manage
                    </a>

                </div>

                <?php
                $pendingCount = count(array_filter(
                    $agencies,
                    static fn(array $a): bool => $a['statusClass'] === 'pending'
                ));
                ?>

                <div class="dispatch-summary">

                    <div class="dispatch-number">
                        <?= e($pendingCount) ?>
                    </div>

                    <div>

                        <strong>
                            Pending Notifications
                        </strong>

                        <span>
                            Require immediate coordination
                        </span>

                    </div>

                </div>


                <div class="agency-list">

                    <?php foreach ($agencies as $agency): ?>
                    <div class="agency-row">

                        <div class="agency-icon" aria-hidden="true">
                            <?= e($agency['code']) ?>
                        </div>

                        <div>

                            <strong>
                                <?= e($agency['name']) ?>
                            </strong>

                            <span>
                                <?= e($agency['detail']) ?>
                            </span>

                        </div>

                        <span class="agency-status <?= e($agency['statusClass']) ?>">
                            <?= e($agency['status']) ?>
                        </span>

                    </div>
                    <?php endforeach; ?>

                </div>


                <a
                    href="dispatch.php"
                    class="primary-button"
                >
                    Open Dispatch Center
                </a>

            </article>


        </section>


        <!-- =====================================================
             ANALYTICS
        ====================================================== -->

        <section class="dashboard-grid analytics-grid">


            <!-- INCIDENT TREND -->

            <article class="dashboard-card chart-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            INCIDENT DATA
                        </span>

                        <h3>
                            Incident Trend
                        </h3>

                    </div>
                    <form method="GET" action="dashboard.php" class="trend-filter">

    <label
        class="visually-hidden"
        for="trend-range"
    >
        Select trend range
    </label>

    <select
        id="trend-range"
        name="trend"
        onchange="this.form.submit()"
    >
        <option
            value="7days"
            <?= $trendRange === '7days' ? 'selected' : '' ?>
        >
            Last 7 Days
        </option>

        <option
            value="30days"
            <?= $trendRange === '30days' ? 'selected' : '' ?>
        >
            Last 30 Days
        </option>

        <option
            value="12months"
            <?= $trendRange === '12months' ? 'selected' : '' ?>
        >
            Last 12 Months
        </option>
    </select>

</form>


                </div>


                <div
                    class="chart-placeholder"
                    role="img"
                    aria-label="Bar chart of incident counts for <?= e(
    $trendRange === '7days'
        ? 'the last 7 days'
        : ($trendRange === '30days'
            ? 'the last 30 days'
            : 'the last 12 months')
) ?>"
                >

                    <div class="chart-bars">

                        <?php
                        $lastIndex = count($trend) - 1;
                        foreach ($trend as $index => $day):
                            $heightPercent = (int) round(($day['value'] / $trendMax) * 100);
                        ?>
                        <div
                            class="bar<?= $index === $lastIndex ? ' today' : '' ?>"
                            style="--bar-height: <?= e($heightPercent) ?>%;"
                        >
                            <span><?= e($day['label']) ?></span>
                        </div>
                        <?php endforeach; ?>

                    </div>

                </div>

            </article>


            <!-- INCIDENT TYPES -->

            <article class="dashboard-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            CLASSIFICATION
                        </span>

                        <h3>
                            Incident Distribution
                        </h3>

                    </div>

                </div>


                <div class="distribution-list">

                    <?php foreach ($distribution as $item): ?>
                    <div class="distribution-item">

                        <div class="distribution-label">
                            <span><?= e($item['label']) ?></span>
                            <strong><?= e($item['percent']) ?>%</strong>
                        </div>

                        <div
                            class="progress"
                            role="progressbar"
                            aria-valuenow="<?= e($item['percent']) ?>"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-label="<?= e($item['label']) ?> share of incidents"
                        >
                            <span style="--progress-width: <?= e($item['percent']) ?>%;"></span>
                        </div>

                    </div>
                    <?php endforeach; ?>

                </div>

            </article>


        </section>


        <!-- =====================================================
             RISK & PREPAREDNESS
        ====================================================== -->

        <section class="dashboard-grid bottom-grid">


            <article class="dashboard-card risk-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            SPATIAL ANALYTICS
                        </span>

                        <h3>
                            Priority Risk Areas
                        </h3>

                    </div>

                    <a href="risk-map.php">
                        Open Risk Map
                    </a>

                </div>

                <?php foreach ($riskAreas as $area): ?>
                <div class="risk-area">

                    <div class="risk-rank <?= e($area['tone']) ?>">
                        <?= e(sprintf('%02d', $area['rank'])) ?>
                    </div>

                    <div>

                        <strong>
                            <?= e($area['name']) ?>
                        </strong>

                        <span>
                            <?= e($area['note']) ?>
                        </span>

                    </div>

                    <span class="risk-level <?= e($area['levelClass']) ?>">
                        <?= e($area['level']) ?>
                    </span>

                </div>
                <?php endforeach; ?>

            </article>


            <article class="dashboard-card preparedness-card">

                <div class="card-header">

                    <div>

                        <span class="eyebrow">
                            DECISION SUPPORT
                        </span>

                        <h3>
                            Preparedness Overview
                        </h3>

                    </div>

                    <a href="reports.php">
                        Reports
                    </a>

                </div>


                <div class="preparedness-content">

                    <div class="preparedness-score">

                        <strong>
                            <?= e($preparedness['readinessScore']) ?>%
                        </strong>

                        <span>
                            Data Readiness
                        </span>

                    </div>


                    <div class="preparedness-details">

                        <div>
                            <span>
                                Incident records
                            </span>

                            <strong>
                                <?= e(number_format($preparedness['totalRecords'])) ?>
                            </strong>
                        </div>

                        <div>
                            <span>
                                Geolocated records
                            </span>

                            <strong>
                                <?= e(number_format($preparedness['geolocatedRecords'])) ?>
                            </strong>
                        </div>

                        <div>
                            <span>
                                Reporting coverage
                            </span>

                            <strong>
                                <?= e($preparedness['coverage']) ?>%
                            </strong>
                        </div>

                    </div>

                </div>


                <a
                    href="analytics.php"
                    class="secondary-button"
                >
                    View Decision Support Analytics
                </a>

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