<?php
require __DIR__ . '/profiles.php';
$id = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$profile = $profiles[$id] ?? null;
if ($profile === null) {
    http_response_code(404);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#000">
<title><?= $profile ? htmlspecialchars($profile['name'], ENT_QUOTES, 'UTF-8') . ' | Elite Encounters' : 'Profile Not Found | Elite Encounters' ?></title>
<style><?php include __DIR__ . '/site.css'; ?></style>
</head>
<body>
<main class="shell">
<header class="top">
<a href="booking-form.php" class="brand"><img src="images/logo.png" alt="Elite Encounters"><span>Elite Encounters</span></a>
<nav><a href="members.php">Members</a><a href="booking-form.php">Private Booking</a></nav>
</header>
<?php if ($profile === null): ?>
<section class="not-found">
<p class="eyebrow">Elite Encounters</p>
<h1>Profile Not Found</h1>
<p class="muted">That member profile is unavailable or may have been removed.</p>
<a class="button" href="members.php">Back to Members</a>
</section>
<?php else: ?>
<a class="back" href="members.php">← Back to Members</a>
<section class="detail">
<div class="detail-image"><img src="<?= htmlspecialchars($profile['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($profile['name'], ENT_QUOTES, 'UTF-8') ?>"></div>
<div class="detail-copy">
<p class="eyebrow"><?= htmlspecialchars($profile['role'], ENT_QUOTES, 'UTF-8') ?></p>
<div class="name-row"><h1><?= htmlspecialchars($profile['name'], ENT_QUOTES, 'UTF-8') ?>, <?= (int) $profile['age'] ?></h1><span class="verified">Verified</span></div>
<p class="muted"><?= htmlspecialchars($profile['city'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($profile['status'], ENT_QUOTES, 'UTF-8') ?></p>
<p class="bio"><?= htmlspecialchars($profile['bio'], ENT_QUOTES, 'UTF-8') ?></p>
<h2>Interests</h2>
<div class="tags"><?php foreach ($profile['interests'] as $interest): ?><span><?= htmlspecialchars($interest, ENT_QUOTES, 'UTF-8') ?></span><?php endforeach; ?></div>
<div class="actions"><a class="button" data-concierge href="#">Connect with <?= htmlspecialchars($profile['name'], ENT_QUOTES, 'UTF-8') ?></a><a class="button secondary" href="booking-form.php">Request privately</a></div>
</div>
</section>
<footer><span>All members shown are 18+.</span><a href="members.php">Browse the directory</a></footer>
<?php endif; ?>
</main>
<?php include __DIR__ . '/concierge.php'; ?>
</body>
</html>
