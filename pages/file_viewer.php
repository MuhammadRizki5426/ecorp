<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$uploadDir = __DIR__ . '/../uploads/';
$file = $_GET['file'] ?? '';
$filePath = $uploadDir . $file;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4">
    <h3>File Viewer</h3>
    <?php if ($file === ''): ?>
        <p>Tidak ada file yang dipilih.</p>
    <?php elseif (!file_exists($filePath)) : ?>
        <p>File tidak ditemukan.</p>
    <?php else: ?>
        <p class="mb-2">Nama File: <strong><?php echo htmlspecialchars($file); ?></strong></p>
        <a href="/ecorp/uploads/<?php echo urlencode($file); ?>" class="btn btn-ecorp" target="_blank">Buka File</a>
    <?php endif; ?>
    <a href="/ecorp/upload" class="btn btn-ecorp-outline mt-3">Kembali</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
