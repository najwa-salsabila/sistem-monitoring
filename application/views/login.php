<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Monitoring Santri</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:Poppins,system-ui,Arial;background:#FFFDF6;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
        .card{background:#FFECA8;border-radius:18px;padding:36px;box-shadow:0 6px 18px rgba(0,0,0,0.06);width:360px;text-align:center}
        input{width:100%;padding:12px;border:none;border-radius:12px;margin:10px 0;font-size:15px}
        button{background:#F5D565;border:none;padding:12px;border-radius:12px;width:100%;font-weight:700;cursor:pointer}
        .error{color:#c0392b;margin-bottom:10px}
    </style>
</head>
<body>
    <div class="card">
        <h2>LOGIN</h2>
        <?php if($this->session->flashdata('error')): ?>
            <div class="error"><?= $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('index.php/login/auth') ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>
</html>
