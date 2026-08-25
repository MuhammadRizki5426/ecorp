<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

if ($_SESSION['role'] === 'admin') {
    header("Location: /ecorp/admin-dashboard");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

$countResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM employees");
$countRow = mysqli_fetch_assoc($countResult);
$employeeCount = $countRow['total'];

$employeeResult = mysqli_query($conn, "
    SELECT e.nik, e.fullname, e.position, e.salary, e.address, e.phone, u.username, u.role
    FROM employees e
    INNER JOIN users u ON e.user_id = u.id
    WHERE u.id = '" . (int)$user_id . "'
    LIMIT 1
");
$employee = $employeeResult ? mysqli_fetch_assoc($employeeResult) : null;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp dashboard-summary p-4 mb-4">
    <h3>Dashboard</h3>
    <p class="mb-1">Selamat datang, <strong><?php echo htmlspecialchars($username); ?></strong></p>
    <p class="mb-1">Role: <strong><?php echo htmlspecialchars($role); ?></strong></p>
    <p class="mb-0">Jumlah Employee: <strong><?php echo (int)$employeeCount; ?></strong></p>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Data Employee Saya</h5>
    <?php if ($employee): ?>
        <div class="table-responsive">
            <table class="table table-ecorp table-bordered mb-0">
                <thead>
                <tr>
                    <th>NIK</th>
                    <th>Fullname</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Address</th>
                    <th>No. HP</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($employee['nik']); ?></td>
                    <td><?php echo htmlspecialchars($employee['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($employee['username']); ?></td>
                    <td><?php echo htmlspecialchars($employee['role']); ?></td>
                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                    <td><?php echo htmlspecialchars($employee['salary']); ?></td>
                    <td><?php echo htmlspecialchars($employee['address']); ?></td>
                    <td><?php echo htmlspecialchars($employee['phone'] ?? '-'); ?></td>
                </tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="mb-0">Data employee untuk akun ini belum tersedia.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
