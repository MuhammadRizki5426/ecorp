<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: /ecorp/dashboard");
    exit;
}

$empCountResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM employees");
$empCount = mysqli_fetch_assoc($empCountResult)['total'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

$employees = mysqli_query($conn, "
    SELECT e.id, e.nik, e.fullname, e.position, e.salary, e.address, e.phone, u.username, u.email, u.role
    FROM employees e
    LEFT JOIN users u ON e.user_id = u.id
");
$requests = mysqli_query($conn, "
    SELECT r.field_name, r.requested_value, r.reason, r.status, r.created_at, u.username
    FROM change_requests r
    INNER JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3>Admin Dashboard</h3>
    <p class="mb-1">Selamat datang, <strong><?php echo htmlspecialchars($username); ?></strong></p>
    <p class="mb-1">Role: <strong><?php echo htmlspecialchars($role); ?></strong></p>
    <p class="mb-0">Jumlah Employees: <strong><?php echo (int)$empCount; ?></strong></p>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Daftar Employee</h5>
    <div class="table-responsive">
    <table class="table table-ecorp table-bordered mb-0">
        <thead>
        <tr>
            <th>NIK</th>
            <th>Fullname</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Address</th>
            <th>No. HP</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($employees && mysqli_num_rows($employees) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($employees)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nik']); ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['position']); ?></td>
                <td><?php echo htmlspecialchars($row['salary']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($row['username'] ?? 'Belum terhubung'); ?></td>
                <td><?php echo htmlspecialchars($row['email'] ?? 'Belum terhubung'); ?></td>
                <td><?php echo htmlspecialchars($row['role'] ?? 'Belum terhubung'); ?></td>
            </tr>
        <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center">Belum ada data employee.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<div class="card card-ecorp p-4 mt-4">
    <h5 class="mb-3">Pengajuan Perubahan Data</h5>
    <div class="table-responsive">
    <table class="table table-ecorp table-bordered mb-0">
        <thead>
        <tr>
            <th>Username</th>
            <th>Field</th>
            <th>Nilai Baru</th>
            <th>Alasan</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($requests && mysqli_num_rows($requests) > 0): ?>
        <?php while ($request = mysqli_fetch_assoc($requests)): ?>
            <tr>
                <td><?php echo htmlspecialchars($request['username']); ?></td>
                <td><?php echo htmlspecialchars($request['field_name']); ?></td>
                <td><?php echo htmlspecialchars($request['requested_value']); ?></td>
                <td><?php echo htmlspecialchars($request['reason']); ?></td>
                <td><?php echo htmlspecialchars($request['status']); ?></td>
                <td><?php echo htmlspecialchars($request['created_at']); ?></td>
            </tr>
        <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada pengajuan perubahan.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
