<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = $_POST['nik'];
    $fullname = $_POST['fullname'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO employees (nik, fullname, position, salary, address, phone, user_id)
            VALUES ('$nik', '$fullname', '$position', '$salary', '$address', '$phone', NULL)";

    if (mysqli_query($conn, $sql)) {
        $message = "Employee berhasil ditambahkan.";
    } else {
        $message = "Gagal menambahkan employee: " . mysqli_error($conn);
    }
}

$employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY id ASC");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3>Tambah Employee</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="create.php">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fullname</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Salary</label>
                <input type="text" name="salary" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-ecorp mt-3">Tambah Employee</button>
    </form>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Daftar Employee</h5>
    <table class="table table-ecorp table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>NIK</th>
            <th>Fullname</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Address</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php $displayId = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($employees)): ?>
            <tr>
                <td><?php echo $displayId++; ?></td>
                <td><?php echo htmlspecialchars($row['nik']); ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['position']); ?></td>
                <td><?php echo htmlspecialchars($row['salary']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-ecorp-outline">Edit</a>
                    <a href="delete.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-ecorp-outline" onclick="return confirm('Hapus employee ini?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
