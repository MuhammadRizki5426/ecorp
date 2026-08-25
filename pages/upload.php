<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$message = '';
$uploadDir = __DIR__ . '/../uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $filename = basename($_FILES['file']['name']);
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
        $message = "File berhasil diupload: " . $filename;
    } else {
        $message = "Upload gagal.";
    }
}

$files = array_diff(scandir($uploadDir), ['.', '..', '.gitkeep', 'avatars']);
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3>Upload File</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="/ecorp/upload" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Pilih File</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-ecorp">Upload</button>
    </form>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Daftar File</h5>
    <table class="table table-ecorp table-bordered">
        <thead>
        <tr>
            <th>Nama File</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($files as $file): ?>
            <tr>
                <td><?php echo htmlspecialchars($file); ?></td>
                <td><a href="/ecorp/file-viewer?file=<?php echo urlencode($file); ?>" class="btn btn-sm btn-ecorp-outline">Lihat</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
