<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
</head>
<body>
<h2>Selamat Datang, <?= $nama; ?>!</h2>
<p>Role kamu: <?= $role; ?></p>
<a href="<?= site_url('login/logout') ?>">Logout</a>
</body>
</html>
