<?php

$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => $cookieParams['lifetime'],
    'path'     => '/',
    'domain'   => $cookieParams['domain'],
    'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();


if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: same-origin");
header("Robots-Tag: noindex, nofollow");


$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta name="robots" content="noindex, nofollow">

    <title>
        Admin Login | MDRRMO Emergency Management System
    </title>

    <link
        rel="stylesheet"
        href="assets/css/login.css"
    >
</head>

<body>

    <main class="login-page">

        <div class="login-card">


            <div class="logo-container">

                <img
                    src="assets/images/mdrrmologo.png"
                    alt="MDRRMO Logo"
                    class="logo"
                    width="100"
                    height="100"
                >

            </div>


            <div class="system-info">

                <h1>
                    MDRRMO Emergency
                    Management System
                </h1>

                <p>
                    Municipal Disaster Risk Reduction
                    and Management Office
                </p>

            </div>



            <div class="login-heading">

                <h2>Admin Login</h2>

                <p>
                    Sign in to access the
                    management dashboard.
                </p>

            </div>


            <?php if ($error): ?>

                <div class="alert alert-error" role="alert" aria-live="assertive">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            <?php endif; ?>



            <form
                action="authenticate.php"
                method="POST"
                novalidate
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <div class="form-group">

                    <label for="username">
                        Username or Email
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username or email"
                        autocomplete="username"
                        autocapitalize="off"
                        spellcheck="false"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- Password -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="password-field">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            maxlength="255"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-controls="password"
                            aria-pressed="false"
                        >
                            Show
                        </button>

                    </div>

                </div>


                <!-- Remember Me -->

                <div class="login-options">

                    <label class="remember-me">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>
                            Remember me
                        </span>

                    </label>


                    <a
                        href="forgot-password.php"
                        class="forgot-password"
                    >
                        Forgot Password?
                    </a>

                </div>


                <!-- Login Button -->

                <button
                    type="submit"
                    class="login-button"
                    id="loginButton"
                >
                    Sign In
                </button>

            </form>


    

            <div class="login-footer">

                <p>
                    <span class="status-dot" aria-hidden="true"></span>
                    Authorized MDRRMO Personnel Only
                </p>

            </div>

        </div>

    </main>

    <script>
        // Show/hide password, and a small guard against double-submits.
        (function () {
            var toggle = document.getElementById('togglePassword');
            var passwordInput = document.getElementById('password');
            var form = document.querySelector('form[action="authenticate.php"]');
            var loginButton = document.getElementById('loginButton');

            toggle.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggle.textContent = isHidden ? 'Hide' : 'Show';
                toggle.setAttribute('aria-pressed', String(isHidden));
            });

            form.addEventListener('submit', function () {
                loginButton.disabled = true;
                loginButton.textContent = 'Signing in…';
            });
        })();
    </script>

</body>

</html>