<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];
$result = mysqli_query($conn, "
    SELECT e.nik, e.fullname, e.position, e.salary, e.address, e.phone, u.username, u.email
    FROM employees e
    INNER JOIN users u ON e.user_id = u.id
    WHERE u.id = '$user_id'
    LIMIT 1
");
$employee = $result ? mysqli_fetch_assoc($result) : null;

if (isset($_GET['download']) && $_GET['download'] === '1' && $employee) {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="slip-gaji-' . $employee['username'] . '.txt"');
    echo "E-Corp Employee Management System\n\n";
    echo "Username: " . $employee['username'] . "\n";
    echo "Email: " . $employee['email'] . "\n";
    echo "NIK: " . $employee['nik'] . "\n";
    echo "Nama: " . $employee['fullname'] . "\n";
    echo "Jabatan: " . $employee['position'] . "\n";
    echo "Gaji: " . $employee['salary'] . "\n";
    exit;
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4">
    <h3>Slip Gaji</h3>
    <?php if ($employee): ?>
        <p><strong>Nama:</strong> <?php echo htmlspecialchars($employee['fullname']); ?></p>
        <p><strong>NIK:</strong> <?php echo htmlspecialchars($employee['nik']); ?></p>
        <p><strong>Position:</strong> <?php echo htmlspecialchars($employee['position']); ?></p>
        <p><strong>Salary:</strong> <?php echo htmlspecialchars($employee['salary']); ?></p>
        <a href="/ecorp/payslip?user_id=<?php echo urlencode($user_id); ?>&download=1" class="btn btn-ecorp">Download Slip Gaji</a>
    <?php else: ?>
        <p class="mb-0">Data employee belum tersedia.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
