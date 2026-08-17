<?php
declare(strict_types=1);



$adminName = 'MDRRMO Administrator';




$incidents = [
    [
        'id' => 'INC-2026-00124',
        'date' => 'August 12, 2026',
        'time' => '10:42 AM',
        'type' => 'Vehicular Accident',
        'typeClass' => 'accident',
        'location' => 'Brgy. Centro',
        'reporter' => 'Juan Dela Cruz',
        'responder' => 'Team Alpha',
        'status' => 'Active',
        'statusClass' => 'active',
        'priority' => 'High',
        'priorityClass' => 'high'
    ],
    [
        'id' => 'INC-2026-00123',
        'date' => 'August 12, 2026',
        'time' => '10:18 AM',
        'type' => 'Medical Emergency',
        'typeClass' => 'medical',
        'location' => 'Brgy. San Felipe',
        'reporter' => 'Maria Santos',
        'responder' => 'Team Bravo',
        'status' => 'Responding',
        'statusClass' => 'responding',
        'priority' => 'High',
        'priorityClass' => 'high'
    ],
    [
        'id' => 'INC-2026-00122',
        'date' => 'August 12, 2026',
        'time' => '09:55 AM',
        'type' => 'Patient Transfer',
        'typeClass' => 'transfer',
        'location' => 'Brgy. Rizal',
        'reporter' => 'Pedro Garcia',
        'responder' => 'Ambulance 01',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'Medium',
        'priorityClass' => 'medium'
    ],
    [
        'id' => 'INC-2026-00121',
        'date' => 'August 12, 2026',
        'time' => '09:31 AM',
        'type' => 'Fire Incident',
        'typeClass' => 'fire',
        'location' => 'Brgy. San Pablo',
        'reporter' => 'Ana Reyes',
        'responder' => 'Team Charlie',
        'status' => 'Dispatched',
        'statusClass' => 'dispatched',
        'priority' => 'Critical',
        'priorityClass' => 'critical'
    ],
    [
        'id' => 'INC-2026-00120',
        'date' => 'August 12, 2026',
        'time' => '08:47 AM',
        'type' => 'Medical Emergency',
        'typeClass' => 'medical',
        'location' => 'Brgy. Victoria',
        'reporter' => 'Rosa Mendoza',
        'responder' => 'Team Alpha',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'Medium',
        'priorityClass' => 'medium'
    ],
    [
        'id' => 'INC-2026-00119',
        'date' => 'August 12, 2026',
        'time' => '08:22 AM',
        'type' => 'Vehicular Accident',
        'typeClass' => 'accident',
        'location' => 'Brgy. Aurora',
        'reporter' => 'Carlos Bautista',
        'responder' => 'Team Bravo',
        'status' => 'Responding',
        'statusClass' => 'responding',
        'priority' => 'High',
        'priorityClass' => 'high'
    ],
    [
        'id' => 'INC-2026-00118',
        'date' => 'August 12, 2026',
        'time' => '07:56 AM',
        'type' => 'Patient Transfer',
        'typeClass' => 'transfer',
        'location' => 'Brgy. Rizal',
        'reporter' => 'Elena Cruz',
        'responder' => 'Ambulance 02',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'Low',
        'priorityClass' => 'low'
    ],
    [
        'id' => 'INC-2026-00117',
        'date' => 'August 11, 2026',
        'time' => '11:42 PM',
        'type' => 'Fire Incident',
        'typeClass' => 'fire',
        'location' => 'Brgy. San Felipe',
        'reporter' => 'Mark Villanueva',
        'responder' => 'Team Charlie',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'Critical',
        'priorityClass' => 'critical'
    ],
    [
        'id' => 'INC-2026-00116',
        'date' => 'August 11, 2026',
        'time' => '09:18 PM',
        'type' => 'Medical Emergency',
        'typeClass' => 'medical',
        'location' => 'Brgy. Centro',
        'reporter' => 'Liza Ramos',
        'responder' => 'Team Alpha',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'Medium',
        'priorityClass' => 'medium'
    ],
    [
        'id' => 'INC-2026-00115',
        'date' => 'August 11, 2026',
        'time' => '07:35 PM',
        'type' => 'Vehicular Accident',
        'typeClass' => 'accident',
        'location' => 'Brgy. Mabini',
        'reporter' => 'Robert Flores',
        'responder' => 'Team Bravo',
        'status' => 'Completed',
        'statusClass' => 'completed',
        'priority' => 'High',
        'priorityClass' => 'high'
    ]
];


/*
|--------------------------------------------------------------------------
| FILTERING
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');
$typeFilter = trim($_GET['type'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$filteredIncidents = array_filter(
    $incidents,
    static function (array $incident) use ($search, $typeFilter, $statusFilter): bool {

        // Search filter
        if ($search !== '') {
            $searchLower = strtolower($search);

            $searchable = strtolower(
                $incident['id'] . ' ' .
                $incident['location'] . ' ' .
                $incident['reporter'] . ' ' .
                $incident['responder'] . ' ' .
                $incident['type']
            );

            if (strpos($searchable, $searchLower) === false) {
                return false;
            }
        }

        // Incident type filter
        if ($typeFilter !== '' && $incident['typeClass'] !== $typeFilter) {
            return false;
        }

        // Status filter
        if ($statusFilter !== '' && $incident['statusClass'] !== $statusFilter) {
            return false;
        }

        return true;
    }
);

$filteredIncidents = array_values($filteredIncidents);


/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

$perPage = 5;

$totalFiltered = count($filteredIncidents);

$totalPages = max(
    1,
    (int) ceil($totalFiltered / $perPage)
);

$currentPageNumber = max(
    1,
    (int) ($_GET['page'] ?? 1)
);

$currentPageNumber = min(
    $currentPageNumber,
    $totalPages
);

$offset = ($currentPageNumber - 1) * $perPage;

$paginatedIncidents = array_slice(
    $filteredIncidents,
    $offset,
    $perPage
);


/*
|--------------------------------------------------------------------------
| SUMMARY STATISTICS
|--------------------------------------------------------------------------
*/

$totalIncidents = count($filteredIncidents);

$activeIncidents = count(
    array_filter(
        $filteredIncidents,
        static fn(array $incident): bool =>
            in_array(
                $incident['status'],
                ['Active', 'Responding'],
                true
            )
    )
);

$pendingIncidents = count(
    array_filter(
        $filteredIncidents,
        static fn(array $incident): bool =>
            $incident['status'] === 'Dispatched'
    )
);

$completedIncidents = count(
    array_filter(
        $filteredIncidents,
        static fn(array $incident): bool =>
            $incident['status'] === 'Completed'
    )
);


/*
|--------------------------------------------------------------------------
| CURRENT PAGE
|--------------------------------------------------------------------------
*/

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

    <title>Incident Reports | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/dashboard.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/incidents.css"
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
         TOP BAR
    ====================================================== -->

    <header class="topbar">

        <div>

            <span class="breadcrumb">
                COMMAND CENTER
            </span>

            <h2>
                Incident Reports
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
         PAGE HEADER
    ====================================================== -->

    <section class="incident-page-header">

        <div>

            <span class="eyebrow">
                OPERATIONS
            </span>

            <h1>
                Incident Reports
            </h1>

            <p>
                Monitor, review, and manage reported emergency incidents.
            </p>

        </div>


        <a
    href="new-incident.php"
    class="incident-create-button"
>
    + New Incident Report
</a>

    </section>


    <!-- =====================================================
         SUMMARY CARDS
    ====================================================== -->

    <section class="incident-summary-grid">

        <article class="incident-summary-card">

            <div class="summary-icon total">
                ▤
            </div>

            <div>

                <span>
                    TOTAL INCIDENTS
                </span>

                <strong>
                    <?= e($totalIncidents) ?>
                </strong>

                <small>
                    Current displayed records
                </small>

            </div>

        </article>


        <article class="incident-summary-card">

            <div class="summary-icon active">
                ↗
            </div>

            <div>

                <span>
                    ACTIVE / RESPONDING
                </span>

                <strong>
                    <?= e($activeIncidents) ?>
                </strong>

                <small>
                    Currently being handled
                </small>

            </div>

        </article>


        <article class="incident-summary-card">

            <div class="summary-icon pending">
                !
            </div>

            <div>

                <span>
                    DISPATCHED
                </span>

                <strong>
                    <?= e($pendingIncidents) ?>
                </strong>

                <small>
                    Awaiting field completion
                </small>

            </div>

        </article>


        <article class="incident-summary-card">

            <div class="summary-icon completed">
                ✓
            </div>

            <div>

                <span>
                    COMPLETED
                </span>

                <strong>
                    <?= e($completedIncidents) ?>
                </strong>

                <small>
                    Successfully resolved
                </small>

            </div>

        </article>

    </section>


    <!-- =====================================================
         INCIDENT TABLE CARD
    ====================================================== -->

    <section class="incident-table-card">


        <!-- TABLE HEADER -->

        <div class="incident-table-header">

            <div>

                <span class="eyebrow">
                    INCIDENT DATABASE
                </span>

                <h3>
                    Reported Incidents
                </h3>

            </div>

            <span class="record-count">
                <?= e($totalIncidents) ?> records
            </span>

        </div>



                <form
    method="GET"
    action="incidents.php"
    class="incident-filters"
>

    <div class="search-wrapper">

        <label
            for="incident-search"
            class="visually-hidden"
        >
            Search incidents
        </label>

        <span
            class="search-icon"
            aria-hidden="true"
        >
            ⌕
        </span>

        <input
            type="search"
            id="incident-search"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Search incident ID, location, or reporter..."
        >

    </div>
            </div>


            <div class="filter-group">

    <label
        for="incident-type"
        class="visually-hidden"
    >
        Filter by incident type
    </label>

    <select
        id="incident-type"
        name="type"
    >

        <option value="">
            All Incident Types
        </option>

        <option
            value="accident"
            <?= $typeFilter === 'accident' ? 'selected' : '' ?>
        >
            Vehicular Accident
        </option>

        <option
            value="medical"
            <?= $typeFilter === 'medical' ? 'selected' : '' ?>
        >
            Medical Emergency
        </option>

        <option
            value="transfer"
            <?= $typeFilter === 'transfer' ? 'selected' : '' ?>
        >
            Patient Transfer
        </option>

        <option
            value="fire"
            <?= $typeFilter === 'fire' ? 'selected' : '' ?>
        >
            Fire Incident
        </option>

    </select>

</div>


            <div class="filter-group">

    <label
        for="incident-status"
        class="visually-hidden"
    >
        Filter by status
    </label>

    <select
        id="incident-status"
        name="status"
    >

        <option value="">
            All Statuses
        </option>

        <option
            value="active"
            <?= $statusFilter === 'active' ? 'selected' : '' ?>
        >
            Active
        </option>

        <option
            value="responding"
            <?= $statusFilter === 'responding' ? 'selected' : '' ?>
        >
            Responding
        </option>

        <option
            value="dispatched"
            <?= $statusFilter === 'dispatched' ? 'selected' : '' ?>
        >
            Dispatched
        </option>

        <option
            value="completed"
            <?= $statusFilter === 'completed' ? 'selected' : '' ?>
        >
            Completed
        </option>

    </select>

</div>


            <button
                type="submit"
                class="filter-button"
            >
                Filter
            </button>

        </div>
        </form>


        <!-- TABLE -->

        <div class="incident-table-wrapper">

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
                            Location
                        </th>

                        <th>
                            Reporter
                        </th>

                        <th>
                            Responder
                        </th>

                        <th>
                            Priority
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

                <?php if (empty($paginatedIncidents)): ?>

<tr>
    <td colspan="9" class="empty-table-state">
        No incident records found.
    </td>
</tr>

<?php else: ?>

    <?php foreach ($paginatedIncidents as $incident): ?>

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

                            <div class="incident-type-cell">

                                <span
                                    class="incident-type-icon <?= e($incident['typeClass']) ?>"
                                >
                                    <?php
                                    echo match ($incident['typeClass']) {
                                        'accident' => 'ACC',
                                        'medical' => 'MED',
                                        'transfer' => 'TRF',
                                        'fire' => 'FIR',
                                        default => 'INC'
                                    };
                                    ?>
                                </span>

                                <span>
                                    <?= e($incident['type']) ?>
                                </span>

                            </div>

                        </td>


                        <td>

                            <span class="location-cell">
                                <?= e($incident['location']) ?>
                            </span>

                        </td>


                        <td>

                            <?= e($incident['reporter']) ?>

                        </td>


                        <td>

                            <?= e($incident['responder']) ?>

                        </td>


                        <td>

                            <span
                                class="priority-badge <?= e($incident['priorityClass']) ?>"
                            >
                                <?= e($incident['priority']) ?>
                            </span>

                        </td>


                        <td>

                            <span
                                class="incident-status-badge <?= e($incident['statusClass']) ?>"
                            >
                                <span class="status-dot-small"></span>

                                <?= e($incident['status']) ?>

                            </span>

                        </td>


                        <td>
<a
    href="incident-view.php?id=<?= urlencode($incident['id']) ?>"
    class="view-button"
>
    View
</a>

                        </td>

                    </tr>

                   <?php endforeach; ?>

<?php endif; ?>
                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="incident-pagination">

    <span>

        <?php if ($totalFiltered > 0): ?>

            Showing
            <?= e($offset + 1) ?>–
            <?= e(min($offset + $perPage, $totalFiltered)) ?>
            of
            <?= e($totalFiltered) ?>
            incidents

        <?php else: ?>

            Showing 0 of 0 incidents

        <?php endif; ?>

    </span>


    <div class="pagination-buttons">

        <?php

        $queryParams = [
            'search' => $search,
            'type' => $typeFilter,
            'status' => $statusFilter
        ];

        ?>


        <!-- PREVIOUS -->

        <?php if ($currentPageNumber > 1): ?>

            <a
                href="?<?= http_build_query(
                    array_merge(
                        $queryParams,
                        ['page' => $currentPageNumber - 1]
                    )
                ) ?>"
                class="pagination-link"
            >
                ‹
            </a>

        <?php else: ?>

            <button
                type="button"
                disabled
            >
                ‹
            </button>

        <?php endif; ?>


        <!-- PAGE NUMBERS -->

        <?php for ($page = 1; $page <= $totalPages; $page++): ?>

            <?php if ($page === $currentPageNumber): ?>

                <span class="pagination-active">
                    <?= e($page) ?>
                </span>

            <?php else: ?>

                <a
                    href="?<?= http_build_query(
                        array_merge(
                            $queryParams,
                            ['page' => $page]
                        )
                    ) ?>"
                    class="pagination-link"
                >
                    <?= e($page) ?>
                </a>

            <?php endif; ?>

        <?php endfor; ?>


        <!-- NEXT -->

        <?php if ($currentPageNumber < $totalPages): ?>

            <a
                href="?<?= http_build_query(
                    array_merge(
                        $queryParams,
                        ['page' => $currentPageNumber + 1]
                    )
                ) ?>"
                class="pagination-link"
            >
                ›
            </a>

        <?php else: ?>

            <button
                type="button"
                disabled
            >
                ›
            </button>

        <?php endif; ?>

    </div>

</div>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Incident Reporting & Monitoring
        </span>

    </footer>


</main>

</body>
</html>