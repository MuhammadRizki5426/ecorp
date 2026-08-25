<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if ($check && mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan.";
    } else {
        $sql = "INSERT INTO users (username, password, email, role, avatar) VALUES ('$username', '$password', '$email', 'user', '/ecorp/assets/ecorp.jpeg')";
        if (mysqli_query($conn, $sql)) {
            $success = "Registrasi berhasil. Silakan login.";
        } else {
            $error = "Registrasi gagal: " . mysqli_error($conn);
        }
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-ecorp p-4">
            <h3 class="mb-3">Register</h3>
            <?php if ($error): ?>
                <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert" style="background-color:#ffffff;border:1px solid #333333;color:#111111;">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="/ecorp/register">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-ecorp w-100">Register</button>
            </form>
            <a href="/ecorp/" class="btn btn-ecorp-outline w-100 mt-2">Back</a>
            <p class="mt-3 mb-0">Sudah punya akun? <a href="/ecorp/login">Login</a></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
