<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /ecorp/login");
    exit;
}

$announcements = mysqli_query($conn, "SELECT title, content, created_at FROM announcements ORDER BY created_at DESC");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="card card-ecorp p-4">
    <h3 class="mb-4">Pengumuman Perusahaan</h3>
    <?php if ($announcements && mysqli_num_rows($announcements) > 0): ?>
        <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
            <article class="border-bottom mb-3 pb-3">
                <h5><?php echo htmlspecialchars($announcement['title']); ?></h5>
                <small><?php echo htmlspecialchars($announcement['created_at']); ?></small>
                <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="mb-0">Belum ada pengumuman.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
