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

$message = '';
$editId = $_GET['edit'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $title = $_POST['title'];
    $content = $_POST['content'];

    if ($action === 'create') {
        $sql = "INSERT INTO announcements (title, content) VALUES ('$title', '$content')";
        $successMessage = 'Pengumuman berhasil ditambahkan.';
    } elseif ($action === 'update') {
        $id = $_POST['id'];
        $sql = "UPDATE announcements SET title = '$title', content = '$content' WHERE id = '$id'";
        $successMessage = 'Pengumuman berhasil diperbarui.';
    }

    if (isset($sql)) {
        if (mysqli_query($conn, $sql)) {
            $message = $successMessage;
            $editId = null;
        } else {
            $message = 'Gagal menyimpan pengumuman: ' . mysqli_error($conn);
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM announcements WHERE id = '$id'")) {
        $message = 'Pengumuman berhasil dihapus.';
    } else {
        $message = 'Gagal menghapus pengumuman: ' . mysqli_error($conn);
    }
}

$editAnnouncement = null;
if ($editId !== null) {
    $editResult = mysqli_query($conn, "SELECT id, title, content FROM announcements WHERE id = '$editId'");
    $editAnnouncement = $editResult ? mysqli_fetch_assoc($editResult) : null;
}

$announcements = mysqli_query($conn, "SELECT id, title, content, created_at FROM announcements ORDER BY created_at DESC");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4 mb-4">
    <h3><?php echo $editAnnouncement ? 'Edit Pengumuman' : 'Tambah Pengumuman'; ?></h3>
    <?php if ($message): ?>
        <div class="alert" style="background-color:#eeeeee;border:1px solid #999999;color:#111111;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="/ecorp/admin-announcements">
        <input type="hidden" name="action" value="<?php echo $editAnnouncement ? 'update' : 'create'; ?>">
        <?php if ($editAnnouncement): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editAnnouncement['id']; ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($editAnnouncement['title'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Isi Pengumuman</label>
            <textarea name="content" class="form-control" rows="4" required><?php echo htmlspecialchars($editAnnouncement['content'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-ecorp"><?php echo $editAnnouncement ? 'Simpan Perubahan' : 'Tambah Pengumuman'; ?></button>
        <?php if ($editAnnouncement): ?>
            <a href="/ecorp/admin-announcements" class="btn btn-ecorp-outline">Batal</a>
        <?php endif; ?>
    </form>
</div>

<div class="card card-ecorp p-4">
    <h5 class="mb-3">Daftar Pengumuman</h5>
    <div class="table-responsive">
        <table class="table table-ecorp table-bordered mb-0">
            <thead><tr><th>Judul</th><th>Isi</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($announcements && mysqli_num_rows($announcements) > 0): ?>
                <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($announcement['title']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></td>
                        <td><?php echo htmlspecialchars($announcement['created_at']); ?></td>
                        <td>
                            <a href="/ecorp/admin-announcements?edit=<?php echo (int)$announcement['id']; ?>" class="btn btn-sm btn-ecorp-outline">Edit</a>
                            <a href="/ecorp/admin-announcements?delete=<?php echo (int)$announcement['id']; ?>" class="btn btn-sm btn-ecorp-outline" onclick="return confirm('Hapus pengumuman ini?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center">Belum ada pengumuman.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
