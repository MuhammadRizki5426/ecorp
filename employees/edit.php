<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}

$id = $_GET['id'] ?? ($_POST['id'] ?? null);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nik = $_POST['nik'];
    $fullname = $_POST['fullname'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $user_id = $_POST['user_id'] !== '' ? $_POST['user_id'] : 'NULL';

    $sql = "UPDATE employees SET
                nik = '$nik',
                fullname = '$fullname',
                position = '$position',
                salary = '$salary',
                address = '$address',
                phone = '$phone',
                user_id = $user_id
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: create.php");
        exit;
    } else {
        $message = "Gagal memperbarui employee: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM employees WHERE id = '$id'");
$employee = mysqli_fetch_assoc($result);

if (!$employee) {
    header("Location: create.php");
    exit;
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4">
    <h3>Edit Employee</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($employee['id']); ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control" value="<?php echo htmlspecialchars($employee['nik']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fullname</label>
                <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($employee['fullname']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($employee['position']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Salary</label>
                <input type="text" name="salary" class="form-control" value="<?php echo htmlspecialchars($employee['salary']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($employee['address']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($employee['phone'] ?? ''); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">User ID (opsional)</label>
                <input type="number" name="user_id" class="form-control" value="<?php echo htmlspecialchars($employee['user_id'] ?? ''); ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-ecorp mt-3">Simpan Perubahan</button>
        <a href="create.php" class="btn btn-ecorp-outline mt-3">Batal</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
