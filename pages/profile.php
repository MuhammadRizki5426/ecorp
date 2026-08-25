<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$accountResult = mysqli_query($conn, "SELECT password FROM users WHERE id = '$user_id'");
$account = $accountResult ? mysqli_fetch_assoc($accountResult) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'email') {
        $email = $_POST['email'];
        $sql = "UPDATE users SET email = '$email' WHERE id = '$user_id'";
        $successMessage = "Email berhasil diperbarui.";
    } elseif ($action === 'avatar') {
        $avatar = $_POST['avatar'];
        $sql = "UPDATE users SET avatar = '$avatar' WHERE id = '$user_id'";
        $successMessage = "Avatar berhasil diperbarui.";
    } elseif ($action === 'password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($current_password !== ($account['password'] ?? '')) {
            $message = "Password saat ini salah.";
        } elseif ($new_password === '' || $new_password !== $confirm_password) {
            $message = "Konfirmasi password baru tidak cocok.";
        } else {
            $sql = "UPDATE users SET password = '$new_password' WHERE id = '$user_id'";
            $successMessage = "Password berhasil diperbarui.";
        }
    }

    if (isset($sql)) {
        if (mysqli_query($conn, $sql)) {
            $message = $successMessage;
        } else {
            $message = "Gagal memperbarui profile: " . mysqli_error($conn);
        }
    }
}

$result = mysqli_query($conn, "SELECT username, email, password, role, avatar FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($result);
$avatar = trim($user['avatar'] ?? '');
$avatarUrl = '';

if ($avatar === '' || $avatar === 'default.png') {
    $avatarUrl = '/ecorp/assets/ecorp.jpeg';
} elseif ($avatar !== '') {
    $avatarUrl = filter_var($avatar, FILTER_VALIDATE_URL)
        ? $avatar
        : '/ecorp/uploads/' . rawurlencode(basename($avatar));
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4">
    <h3>Profile</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <?php if ($avatarUrl): ?>
        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar <?php echo htmlspecialchars($user['username']); ?>" class="profile-avatar mb-3">
    <?php endif; ?>
    <p class="mb-1">Username: <strong><?php echo htmlspecialchars($user['username']); ?></strong></p>
    <p class="mb-1">Email: <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
    <p class="mb-1">Role: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>
    <p class="mb-3">Avatar saat ini: <strong><?php echo htmlspecialchars($user['avatar'] ?? '-'); ?></strong></p>

    <form method="POST" action="/ecorp/profile" class="mb-3">
        <input type="hidden" name="action" value="email">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
        </div>
        <button type="submit" class="btn btn-ecorp">Simpan Email</button>
    </form>

    <form method="POST" action="/ecorp/profile" class="mb-3">
        <input type="hidden" name="action" value="avatar">
        <div class="mb-3">
            <label class="form-label">Avatar URL</label>
            <input type="text" name="avatar" class="form-control" value="<?php echo htmlspecialchars($user['avatar'] ?? ''); ?>">
        </div>
        <button type="submit" class="btn btn-ecorp">Simpan Avatar</button>
    </form>

    <form method="POST" action="/ecorp/profile">
        <input type="hidden" name="action" value="password">
        <hr>
        <h5 class="mb-3">Ubah Password</h5>
        <div class="mb-3">
            <label class="form-label">Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="new_password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control">
        </div>
        <button type="submit" class="btn btn-ecorp">Ubah Password</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
