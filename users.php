<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| PAGE SETTINGS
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
| DUMMY USER DATA
|--------------------------------------------------------------------------
|
| Temporary data for UI development.
| This will later be replaced with database queries.
|
*/

function get_system_users(): array
{
    return [
        [
            'id' => 'USR-001',
            'name' => 'MDRRMO Administrator',
            'username' => 'admin',
            'role' => 'Administrator',
            'agency' => 'MDRRMO Alicia',
            'email' => 'admin@mdrrmo-alicia.gov.ph',
            'status' => 'Active',
            'statusClass' => 'active',
            'lastLogin' => 'Today, 10:35 AM',
            'initials' => 'MA'
        ],

        [
            'id' => 'USR-002',
            'name' => 'Juan Dela Cruz',
            'username' => 'jdelacruz',
            'role' => 'Responder',
            'agency' => 'MDRRMO Alicia',
            'email' => 'jdelacruz@mdrrmo-alicia.gov.ph',
            'status' => 'Active',
            'statusClass' => 'active',
            'lastLogin' => 'Today, 09:48 AM',
            'initials' => 'JD'
        ],

        [
            'id' => 'USR-003',
            'name' => 'Maria Santos',
            'username' => 'msantos',
            'role' => 'Dispatcher',
            'agency' => 'MDRRMO Alicia',
            'email' => 'msantos@mdrrmo-alicia.gov.ph',
            'status' => 'Active',
            'statusClass' => 'active',
            'lastLogin' => 'Today, 08:21 AM',
            'initials' => 'MS'
        ],

        [
            'id' => 'USR-004',
            'name' => 'Pedro Garcia',
            'username' => 'pgarcia',
            'role' => 'Responder',
            'agency' => 'MDRRMO Alicia',
            'email' => 'pgarcia@mdrrmo-alicia.gov.ph',
            'status' => 'Active',
            'statusClass' => 'active',
            'lastLogin' => 'Yesterday, 04:15 PM',
            'initials' => 'PG'
        ],

        [
            'id' => 'USR-005',
            'name' => 'Ana Reyes',
            'username' => 'areyes',
            'role' => 'Dispatcher',
            'agency' => 'MDRRMO Alicia',
            'email' => 'areyes@mdrrmo-alicia.gov.ph',
            'status' => 'Inactive',
            'statusClass' => 'inactive',
            'lastLogin' => 'Aug 10, 2026, 02:31 PM',
            'initials' => 'AR'
        ],

        [
            'id' => 'USR-006',
            'name' => 'Ramon Cruz',
            'username' => 'rcruz',
            'role' => 'Responder',
            'agency' => 'MDRRMO Alicia',
            'email' => 'rcruz@mdrrmo-alicia.gov.ph',
            'status' => 'Active',
            'statusClass' => 'active',
            'lastLogin' => 'Aug 12, 2026, 06:42 PM',
            'initials' => 'RC'
        ],
    ];
}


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
| LOAD DATA
|--------------------------------------------------------------------------
*/

$users = get_system_users();

$totalUsers = count($users);

$activeUsers = count(
    array_filter(
        $users,
        static fn(array $user): bool =>
            $user['statusClass'] === 'active'
    )
);

$inactiveUsers = count(
    array_filter(
        $users,
        static fn(array $user): bool =>
            $user['statusClass'] === 'inactive'
    )
);

$adminUsers = count(
    array_filter(
        $users,
        static fn(array $user): bool =>
            $user['role'] === 'Administrator'
    )
);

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

    <title>User Management | MDRRMO</title>

    <!-- Main dashboard CSS -->
    <link
        rel="stylesheet"
        href="assets/css/dashboard.css"
    >

    <!-- User management CSS -->
    <link
        rel="stylesheet"
        href="assets/css/users.css"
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
                SYSTEM
            </span>

            <h2>
                User Management
            </h2>

        </div>


        <div class="topbar-actions">

            <button
                type="button"
                class="notification-button"
                aria-label="View notifications (3 unread)"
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
         PAGE CONTENT
    ====================================================== -->

    <div class="users-page">


        <!-- PAGE INTRO -->

        <section class="users-intro">

            <div>

                <span class="eyebrow">
                    SYSTEM ADMINISTRATION
                </span>

                <h3>
                    User Management
                </h3>

                <p>
                    Manage system accounts, roles, access permissions,
                    and account status for MDRRMO personnel.
                </p>

            </div>


            <button
                type="button"
                class="add-user-button"
            >

                <span aria-hidden="true">
                    +
                </span>

                Add New User

            </button>

        </section>


        <!-- =================================================
             USER SUMMARY
        ================================================== -->

        <section class="user-summary-grid">


            <article class="user-summary-card">

                <div class="summary-icon navy">
                    ◉
                </div>

                <div>

                    <span>
                        TOTAL USERS
                    </span>

                    <strong>
                        <?= e($totalUsers) ?>
                    </strong>

                    <small>
                        Registered system accounts
                    </small>

                </div>

            </article>


            <article class="user-summary-card">

                <div class="summary-icon green">
                    ✓
                </div>

                <div>

                    <span>
                        ACTIVE USERS
                    </span>

                    <strong>
                        <?= e($activeUsers) ?>
                    </strong>

                    <small>
                        Currently enabled accounts
                    </small>

                </div>

            </article>


            <article class="user-summary-card">

                <div class="summary-icon orange">
                    !
                </div>

                <div>

                    <span>
                        INACTIVE USERS
                    </span>

                    <strong>
                        <?= e($inactiveUsers) ?>
                    </strong>

                    <small>
                        Disabled accounts
                    </small>

                </div>

            </article>


            <article class="user-summary-card">

                <div class="summary-icon teal">
                    ★
                </div>

                <div>

                    <span>
                        ADMINISTRATORS
                    </span>

                    <strong>
                        <?= e($adminUsers) ?>
                    </strong>

                    <small>
                        Users with admin privileges
                    </small>

                </div>

            </article>


        </section>


        <!-- =================================================
             USER TABLE
        ================================================== -->

        <section class="dashboard-card users-table-card">


            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        ACCOUNT DIRECTORY
                    </span>

                    <h3>
                        System Users
                    </h3>

                </div>


                <div class="user-tools">

                    <label
                        class="search-box"
                        for="user-search"
                    >

                        <span aria-hidden="true">
                            ⌕
                        </span>

                        <input
                            type="search"
                            id="user-search"
                            placeholder="Search users..."
                        >

                    </label>


                    <select
                        class="filter-select"
                        id="role-filter"
                        name="role-filter"
                    >

                        <option>
                            All Roles
                        </option>

                        <option>
                            Administrator
                        </option>

                        <option>
                            Dispatcher
                        </option>

                        <option>
                            Responder
                        </option>

                    </select>


                    <select
                        class="filter-select"
                        id="status-filter"
                        name="status-filter"
                    >

                        <option>
                            All Status
                        </option>

                        <option>
                            Active
                        </option>

                        <option>
                            Inactive
                        </option>

                    </select>

                </div>

            </div>


            <!-- TABLE -->

            <div class="users-table-wrapper">

                <table class="users-table">

                    <thead>

                        <tr>

                            <th>
                                USER
                            </th>

                            <th>
                                ROLE
                            </th>

                            <th>
                                AGENCY / OFFICE
                            </th>

                            <th>
                                EMAIL
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                LAST LOGIN
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <!-- USER -->

                            <td>

                                <div class="user-info">

                                    <div class="user-avatar">
                                        <?= e($user['initials']) ?>
                                    </div>

                                    <div>

                                        <strong>
                                            <?= e($user['name']) ?>
                                        </strong>

                                        <span>
                                            @<?= e($user['username']) ?>
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <!-- ROLE -->

                            <td>

                                <span
                                    class="role-badge <?= strtolower(
                                        e($user['role'])
                                    ) ?>"
                                >
                                    <?= e($user['role']) ?>
                                </span>

                            </td>


                            <!-- AGENCY -->

                            <td>

                                <span class="agency-name">
                                    <?= e($user['agency']) ?>
                                </span>

                            </td>


                            <!-- EMAIL -->

                            <td>

                                <span class="user-email">
                                    <?= e($user['email']) ?>
                                </span>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span
                                    class="user-status <?= e(
                                        $user['statusClass']
                                    ) ?>"
                                >

                                    <span
                                        class="status-indicator"
                                        aria-hidden="true"
                                    ></span>

                                    <?= e($user['status']) ?>

                                </span>

                            </td>


                            <!-- LAST LOGIN -->

                            <td>

                                <span class="last-login">
                                    <?= e($user['lastLogin']) ?>
                                </span>

                            </td>


                            <!-- ACTIONS -->

                            <td>

                                <div class="user-actions">

                                    <button
                                        type="button"
                                        class="action-button edit"
                                        title="Edit user"
                                        aria-label="Edit <?= e($user['name']) ?>"
                                    >
                                        ✎
                                    </button>

                                    <button
                                        type="button"
                                        class="action-button view"
                                        title="View user"
                                        aria-label="View <?= e($user['name']) ?>"
                                    >
                                        ◉
                                    </button>

                                    <button
                                        type="button"
                                        class="action-button more"
                                        title="More options"
                                        aria-label="More options for <?= e($user['name']) ?>"
                                    >
                                        ⋮
                                    </button>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- TABLE FOOTER -->

            <div class="users-table-footer">

                <span>
                    Showing
                    <strong><?= e($totalUsers) ?></strong>
                    of
                    <strong><?= e($totalUsers) ?></strong>
                    users
                </span>


                <div class="pagination">

                    <button
                        type="button"
                        disabled
                        aria-label="Previous page"
                    >
                        ‹
                    </button>

                    <button
                        type="button"
                        class="current-page"
                    >
                        1
                    </button>

                    <button
                        type="button"
                        disabled
                        aria-label="Next page"
                    >
                        ›
                    </button>

                </div>

            </div>

        </section>


        <!-- =================================================
             ACCESS INFORMATION
        ================================================== -->

        <section class="dashboard-card access-card">

            <div class="card-header">

                <div>

                    <span class="eyebrow">
                        ACCESS CONTROL
                    </span>

                    <h3>
                        System Roles & Permissions
                    </h3>

                </div>

            </div>


            <div class="roles-grid">


                <div class="role-information">

                    <div class="role-icon administrator">
                        A
                    </div>

                    <div>

                        <strong>
                            Administrator
                        </strong>

                        <p>
                            Full system access including user management,
                            incident records, dispatch coordination,
                            analytics, and reports.
                        </p>

                    </div>

                </div>


                <div class="role-information">

                    <div class="role-icon dispatcher">
                        D
                    </div>

                    <div>

                        <strong>
                            Dispatcher
                        </strong>

                        <p>
                            Manages incident dispatch, agency coordination,
                            notifications, and response assignments.
                        </p>

                    </div>

                </div>


                <div class="role-information">

                    <div class="role-icon responder">
                        R
                    </div>

                    <div>

                        <strong>
                            Responder
                        </strong>

                        <p>
                            Receives assigned incidents and updates
                            response status and field information.
                        </p>

                    </div>

                </div>


            </div>

        </section>


    </div>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            User Management
        </span>

    </footer>


</main>

</body>

</html>