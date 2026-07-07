<?php
require_once __DIR__ . '/bootstrap.php';

use App\Config\Database;
use App\Repositories\UserRepository;

$pdo = Database::getInstance();
$repository = new UserRepository($pdo);

$users = $repository->findAll();

?><!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>Gebruikers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #222;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 600px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>
<h1>Alle gebruikers</h1>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Username</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars((string) $user->id); ?></td>
            <td><?php echo htmlspecialchars($user->username); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
