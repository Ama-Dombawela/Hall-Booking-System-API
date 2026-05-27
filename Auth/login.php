<?php
session_start();

// if (!empty($_SESSION['jwt'])) {
//     header('Location: ../index.php');
//     exit;
// }

require_once __DIR__ . '/../config/Api.php';

$errorMessage    = '';
$usernameValue   = '';
$usernameIsInvalid = false;
$passwordIsInvalid = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $usernameValue     = $username;
    $usernameIsInvalid = $username === '';
    $passwordIsInvalid = $password === '';

    if ($usernameIsInvalid || $passwordIsInvalid) {
        $errorMessage = 'Please enter both username and password.';
    } else {
        $response = Api::post('/auth/signin', [
            'username' => $username,
            'password' => $password,
        ], false);

        $responseData = is_array($response['data']) ? $response['data'] : [];

        // Try all common token field names
        $token = trim((string) (
            $responseData['token']        ??
            $responseData['jwt']          ??
            $responseData['accessToken']  ??
            $responseData['access_token'] ??
            ''
        ));

        if ($response['success'] && $token !== '') {
            $_SESSION['jwt']      = $token;
            $_SESSION['userId']   = $responseData['userId']   ?? $responseData['user_id'] ?? '';
            $_SESSION['username'] = $responseData['username'] ?? $username;

            header('Location: ../index.php');
            exit;
        }

        // Show exact API error message
        $errorMessage = $responseData['message']
            ?? $responseData['error']
            ?? 'Login failed. Please check your credentials.';
    }
}

$usernameValueEscaped = htmlspecialchars($usernameValue, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hall Booking System | Login</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="d-flex vh-100 align-items-center justify-content-center p-3">
        <div class="card shadow" style="max-width: 400px; width: 100%;">
            <div class="card-body p-4 p-md-5">
                <h1 class="h4 text-center mb-4">Hall Booking System</h1>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php" id="loginForm" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text"
                               class="form-control<?php echo $usernameIsInvalid ? ' is-invalid' : ''; ?>"
                               id="username" name="username"
                               value="<?php echo $usernameValueEscaped; ?>" required>
                        <div class="invalid-feedback">Username is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               class="form-control<?php echo $passwordIsInvalid ? ' is-invalid' : ''; ?>"
                               id="password" name="password" required>
                        <div class="invalid-feedback">Password is required.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        const form     = document.getElementById('loginForm');
        const username = document.getElementById('username');
        const password = document.getElementById('password');

        function toggleFieldState(input) {
            const isEmpty = input.value.trim() === '';
            input.classList.toggle('is-invalid', isEmpty);
            return !isEmpty;
        }

        username.addEventListener('input', () => toggleFieldState(username));
        password.addEventListener('input', () => toggleFieldState(password));

        form.addEventListener('submit', function (event) {
            const valid = toggleFieldState(username) & toggleFieldState(password);
            if (!valid) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    })();
    </script>
</body>
</html>