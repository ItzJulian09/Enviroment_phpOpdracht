<?php
require_once __DIR__ . '/bootstrap.php';

use App\Config\Database;
use App\Repositories\UserRepository;

$pdo = Database::getInstance();
$repository = new UserRepository($pdo);
$user = $repository->findByUsername('peter');

?><!doctype html>
<html lang="nl">
<head>
	<meta charset="utf-8">
	<title>User lookup</title>
	
</head>
<body>
<div class="card">
	<h1>Gebruiker</h1>
	<?php if ($user === null): ?>
		<p>Geen gebruiker gevonden.</p>
	<?php else: ?>
		<p><span class="label">ID:</span> <?php echo htmlspecialchars((string) $user->id); ?></p>
		<p><span class="label">Naam:</span> <?php echo htmlspecialchars($user->username); ?></p>
		<p><span class="label">E-mail:</span> <?php echo htmlspecialchars($user->email); ?></p>
	<?php endif; ?>
</div>
</body>
</html>
