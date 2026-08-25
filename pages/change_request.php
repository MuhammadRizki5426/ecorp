<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$message = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = $_POST['field'];
    $requested_value = $_POST['requested_value'];
    $reason = $_POST['reason'];
    $sql = "INSERT INTO change_requests (user_id, field_name, requested_value, reason, status) VALUES ('$user_id', '$field', '$requested_value', '$reason', 'pending')";

    if (mysqli_query($conn, $sql)) {
        $message = 'Pengajuan perubahan berhasil dikirim.';
    } else {
        $message = 'Pengajuan gagal: ' . mysqli_error($conn);
    }
}

$requests = mysqli_query($conn, "SELECT field_name, requested_value, reason, status, created_at FROM change_requests WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3>Pengajuan Perubahan Data</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="/ecorp/change-request">
        <div class="mb-3">
            <label class="form-label">Data yang Ingin Diubah</label>
            <select name="field" class="form-select" required>
                <option value="fullname">Fullname</option>
                <option value="position">Position</option>
                <option value="address">Address</option>
                <option value="phone">No. HP</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nilai Baru</label>
            <input type="text" name="requested_value" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alasan</label>
            <textarea name="reason" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-ecorp">Kirim Pengajuan</button>
    </form>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Riwayat Pengajuan</h5>
    <?php if ($requests && mysqli_num_rows($requests) > 0): ?>
        <div class="table-responsive">
            <table class="table table-ecorp table-bordered mb-0">
                <thead><tr><th>Field</th><th>Nilai Baru</th><th>Alasan</th><th>Status</th><th>Tanggal</th></tr></thead>
                <tbody>
                <?php while ($request = mysqli_fetch_assoc($requests)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['field_name']); ?></td>
                        <td><?php echo htmlspecialchars($request['requested_value']); ?></td>
                        <td><?php echo htmlspecialchars($request['reason']); ?></td>
                        <td><?php echo htmlspecialchars($request['status']); ?></td>
                        <td><?php echo htmlspecialchars($request['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="mb-0">Belum ada pengajuan.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
