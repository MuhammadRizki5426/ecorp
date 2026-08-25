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
$username = $_SESSION['username'];
$filePrefix = $username . '_';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $filename = basename($_FILES['document']['name']);
    $storedFilename = $filePrefix . $filename;
    $targetPath = $uploadDir . $storedFilename;

    if (move_uploaded_file($_FILES['document']['tmp_name'], $targetPath)) {
        $message = "Dokumen berhasil diupload: " . $filename;
    } else {
        $message = "Upload dokumen gagal.";
    }
}

$files = [];
if (is_dir($uploadDir)) {
    foreach (array_diff(scandir($uploadDir), ['.', '..', '.gitkeep', 'avatars']) as $file) {
        if (strpos($file, $filePrefix) === 0) {
            $files[] = $file;
        }
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3>Dokumen Saya</h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="/ecorp/documents" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Upload Dokumen</label>
            <input type="file" name="document" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-ecorp">Upload Dokumen</button>
    </form>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Dokumen Terupload</h5>
    <?php if ($files): ?>
        <ul class="mb-0">
            <?php foreach ($files as $file): ?>
                <li><a href="/ecorp/uploads/<?php echo urlencode($file); ?>" target="_blank"><?php echo htmlspecialchars(substr($file, strlen($filePrefix))); ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="mb-0">Belum ada dokumen.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
