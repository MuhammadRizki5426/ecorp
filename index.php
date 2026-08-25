<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

if (isset($_SESSION['user_id'])) {
	header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin-dashboard' : 'dashboard'));
	exit;
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<style>
	.landing-page {
		display: flex;
		align-items: center;
		justify-content: center;
		min-height: 58vh;
		text-align: center;
	}
	.landing-content {
		max-width: 620px;
		padding: 2.5rem 1.5rem;
	}
	.landing-logo {
		width: min(180px, 45vw);
		height: auto;
		margin-bottom: 1.5rem;
		border: 1px solid #999999;
	}
	.landing-title {
		margin-bottom: 0.75rem;
		font-size: clamp(2rem, 5vw, 3.5rem);
		font-weight: 700;
	}
	.landing-tagline {
		margin-bottom: 1.75rem;
		color: #555555;
		font-size: 1.15rem;
		letter-spacing: 0.08em;
		text-transform: uppercase;
	}
	.landing-actions {
		display: flex;
		justify-content: center;
		gap: 0.75rem;
		flex-wrap: wrap;
	}
</style>

<main class="landing-page">
	<div class="landing-content">
		<img src="/ecorp/assets/ecorp.jpeg" alt="E-Corp" class="landing-logo">
		<h1 class="landing-title">Welcome to E-Corp</h1>
		<p class="landing-tagline">Ready to Hack The World with mindset out of the box?</p>
		<div class="landing-actions">
			<a href="/ecorp/login" class="btn btn-ecorp px-4">Login</a>
			<a href="/ecorp/register" class="btn btn-ecorp-outline px-4">Register</a>
		</div>
	</div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
