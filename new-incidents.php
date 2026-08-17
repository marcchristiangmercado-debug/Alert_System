<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| DUMMY INCIDENT FORM
|--------------------------------------------------------------------------
| This page is currently for UI development only.
| Database insertion and validation will be added later.
|--------------------------------------------------------------------------
*/

$adminName = 'MDRRMO Administrator';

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

    <title>New Incident Report | MDRRMO</title>

    <link
        rel="stylesheet"
        href="assets/css/new-incidents.css"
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
                INCIDENT REPORTS
            </span>

            <h2>
                New Incident Report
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
         PAGE HEADER
    ====================================================== -->

    <section class="page-header">

        <div>

            <span class="eyebrow">
                INCIDENT MANAGEMENT
            </span>

            <h1>
                Create New Incident Report
            </h1>

            <p>
                Record incident information received by the
                MDRRMO for monitoring, response coordination,
                and future risk analysis.
            </p>

        </div>


        <a
            href="incidents.php"
            class="secondary-button"
        >
            ← Back to Incident Reports
        </a>

    </section>



    <!-- =====================================================
         INCIDENT FORM
    ====================================================== -->

    <form
        action=""
        method="POST"
        class="incident-form"
    >


        <!-- =================================================
             SECTION 1 — BASIC INFORMATION
        ================================================== -->

        <section class="form-card">

            <div class="form-card-header">

                <div>

                    <span class="eyebrow">
                        SECTION 01
                    </span>

                    <h3>
                        Incident Information
                    </h3>

                    <p>
                        Provide the basic details of the reported
                        incident.
                    </p>

                </div>

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="incident_type">
                        Incident Type
                        <span>*</span>
                    </label>

                    <select
                        id="incident_type"
                        name="incident_type"
                        required
                    >

                        <option value="">
                            Select incident type
                        </option>

                        <option value="vehicular_accident">
                            Vehicular Accident
                        </option>

                        <option value="medical_emergency">
                            Medical Emergency
                        </option>

                        <option value="patient_transfer">
                            Patient Transfer
                        </option>

                        <option value="fire_incident">
                            Fire Incident
                        </option>

                        <option value="natural_disaster">
                            Natural Disaster
                        </option>

                        <option value="drowning">
                            Drowning
                        </option>

                        <option value="other">
                            Other
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="incident_date">
                        Date of Incident
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="incident_date"
                        name="incident_date"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="incident_time">
                        Time of Incident
                        <span>*</span>
                    </label>

                    <input
                        type="time"
                        id="incident_time"
                        name="incident_time"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="reported_time">
                        Time Reported
                        <span>*</span>
                    </label>

                    <input
                        type="time"
                        id="reported_time"
                        name="reported_time"
                        required
                    >

                </div>


            </div>

        </section>



        <!-- =================================================
             SECTION 2 — LOCATION
        ================================================== -->

        <section class="form-card">

            <div class="form-card-header">

                <div>

                    <span class="eyebrow">
                        SECTION 02
                    </span>

                    <h3>
                        Incident Location
                    </h3>

                    <p>
                        Identify where the incident occurred.
                    </p>

                </div>

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="barangay">
                        Barangay
                        <span>*</span>
                    </label>

                    <select
                        id="barangay"
                        name="barangay"
                        required
                    >

                        <option value="">
                            Select barangay
                        </option>

                        <option value="Centro">
                            Brgy. Centro
                        </option>

                        <option value="San Felipe">
                            Brgy. San Felipe
                        </option>

                        <option value="Rizal">
                            Brgy. Rizal
                        </option>

                        <option value="San Pablo">
                            Brgy. San Pablo
                        </option>

                        <option value="Sta. Cruz">
                            Brgy. Sta. Cruz
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="landmark">
                        Landmark / Specific Location
                    </label>

                    <input
                        type="text"
                        id="landmark"
                        name="landmark"
                        placeholder="e.g. Near public market"
                    >

                </div>


                <div class="form-group full-width">

                    <label for="address">
                        Complete Location / Address
                        <span>*</span>
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Enter the complete location of the incident..."
                        required
                    ></textarea>

                </div>


                <div class="form-group">

                    <label for="latitude">
                        Latitude
                    </label>

                    <input
                        type="text"
                        id="latitude"
                        name="latitude"
                        placeholder="e.g. 16.7500"
                    >

                </div>


                <div class="form-group">

                    <label for="longitude">
                        Longitude
                    </label>

                    <input
                        type="text"
                        id="longitude"
                        name="longitude"
                        placeholder="e.g. 121.8000"
                    >

                </div>


            </div>

        </section>



        <!-- =================================================
             SECTION 3 — INCIDENT DETAILS
        ================================================== -->

        <section class="form-card">

            <div class="form-card-header">

                <div>

                    <span class="eyebrow">
                        SECTION 03
                    </span>

                    <h3>
                        Incident Details
                    </h3>

                    <p>
                        Record information about what happened.
                    </p>

                </div>

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="severity">
                        Severity Level
                        <span>*</span>
                    </label>

                    <select
                        id="severity"
                        name="severity"
                        required
                    >

                        <option value="">
                            Select severity
                        </option>

                        <option value="low">
                            Low
                        </option>

                        <option value="moderate">
                            Moderate
                        </option>

                        <option value="high">
                            High
                        </option>

                        <option value="critical">
                            Critical
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="victims">
                        Number of Affected Persons
                    </label>

                    <input
                        type="number"
                        id="victims"
                        name="victims"
                        min="0"
                        placeholder="0"
                    >

                </div>


                <div class="form-group full-width">

                    <label for="description">
                        Incident Description
                        <span>*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe the incident, circumstances, and current situation..."
                        required
                    ></textarea>

                </div>


                <div class="form-group full-width">

                    <label for="initial_action">
                        Initial Action Taken
                    </label>

                    <textarea
                        id="initial_action"
                        name="initial_action"
                        rows="4"
                        placeholder="Describe the initial response or action taken..."
                    ></textarea>

                </div>

            </div>

        </section>



        <!-- =================================================
             SECTION 4 — RESPONDER INFORMATION
        ================================================== -->

        <section class="form-card">

            <div class="form-card-header">

                <div>

                    <span class="eyebrow">
                        SECTION 04
                    </span>

                    <h3>
                        Response Information
                    </h3>

                    <p>
                        Identify the responder or personnel who
                        reported the incident.
                    </p>

                </div>

            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label for="reported_by">
                        Reported By
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="reported_by"
                        name="reported_by"
                        placeholder="Responder name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="responder_unit">
                        Responder / Unit
                    </label>

                    <input
                        type="text"
                        id="responder_unit"
                        name="responder_unit"
                        placeholder="e.g. Rescue Team 01"
                    >

                </div>


                <div class="form-group">

                    <label for="contact_number">
                        Contact Number
                    </label>

                    <input
                        type="tel"
                        id="contact_number"
                        name="contact_number"
                        placeholder="09XXXXXXXXX"
                    >

                </div>


                <div class="form-group">

                    <label for="response_status">
                        Response Status
                    </label>

                    <select
                        id="response_status"
                        name="response_status"
                    >

                        <option value="reported">
                            Reported
                        </option>

                        <option value="responding">
                            Responding
                        </option>

                        <option value="dispatched">
                            Dispatched
                        </option>

                        <option value="completed">
                            Completed
                        </option>

                    </select>

                </div>

            </div>

        </section>



        <!-- =================================================
             FORM ACTIONS
        ================================================== -->

        <div class="form-actions">

            <a
                href="incidents.php"
                class="cancel-button"
            >
                Cancel
            </a>


            <button
                type="reset"
                class="secondary-button"
            >
                Clear Form
            </button>


            <button
                type="submit"
                class="primary-button"
            >
                Save Incident Report
            </button>

        </div>


    </form>



    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="dashboard-footer">

        <span>
            MDRRMO Emergency Management System
        </span>

        <span>
            Incident Management
        </span>

    </footer>


</main>

</body>

</html>