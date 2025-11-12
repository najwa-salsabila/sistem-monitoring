<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
:root{--bg:#FFFDF6;--card:#FFE9A8;--muted:#F2E9C9;--accent:#D9B85A}
body{margin:0;font-family:Poppins,Arial;background:var(--bg);color:#1f2937}
.header{padding:18px 28px;display:flex;align-items:center;justify-content:space-between}
h1{margin:0;font-size:20px}
.container{padding:20px;display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px}
.card{background:var(--card);border-radius:12px;padding:16px;box-shadow:0 6px 18px rgba(0,0,0,0.05)}
.card h3{margin:0 0 8px 0;font-size:16px}
.card p{margin:0;color:#475569}
.topbar{display:flex;gap:12px;align-items:center}
.logout{background:transparent;border:1px solid #e2e8f0;padding:8px 10px;border-radius:10px;text-decoration:none;color:#111}
.small{font-size:13px;color:#6b7280}
</style>
</head>
<body>
<div class="header">
    <div>
        <h1>Dashboard Admin</h1>
        <div class="small">Selamat datang, <?= htmlspecialchars($nama) ?> — Role: <?= htmlspecialchars($role) ?></div>
    </div>
    <div class="topbar">
        <a class="logout" href="<?= site_url('login/logout') ?>">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3>Absensi Hari Ini</h3>
        <p>Ringkasan cepat kehadiran santri hari ini.</p>
    </div>

    <div class="card">
        <h3>Jumlah Santri</h3>
        <p>Data total santri terdaftar.</p>
    </div>

    <div class="card">
        <h3>Mapel & Jadwal</h3>
        <p>Informasi mapel dan pengajar.</p>
    </div>

    <div class="card">
        <h3>Laporan Bulanan</h3>
        <p>Rekap kehadiran per bulan.</p>
    </div>

    <div class="card">
        <h3>Pengaturan User</h3>
        <p>Tambah / edit akun pengurus.</p>
    </div>

    <div class="card">
        <h3>Export Data</h3>
        <p>Ekspor CSV / Excel.</p>
    </div>
</div>
</body>
</html>
