<?php
require_once __DIR__ . '/../../models/Kapal.php';
require_once __DIR__ . '/../../models/Tangkapan.php';

$kapalModel = new Kapal();
$tangkapanModel = new Tangkapan();
$totalKapal = (int) $kapalModel->countKapal();
$kapalBerlayar = (int) $kapalModel->countAktif();
$totalTangkapan = (float) ($tangkapanModel->countTangkapan() ?? 0);
$aktivitas = $tangkapanModel->latest(3);
$sudahLogin = isset($_SESSION['user_id']);
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Maritim Kupang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --navy:#07111f;--navy-light:#0d1b2d;--teal:#14b8a6;--muted:#94a3b8}
        *{box-sizing:border-box}
        html{
            scroll-behavior:smooth}
        body{
            margin:0;background:var(--navy);color:#f8fafc;font-family:'Poppins',sans-serif}
        .home-nav{
            position:fixed;inset:0 0 auto;z-index:1000;background:rgba(7,17,31,.86);border-bottom:1px solid rgba(148,163,184,.14);backdrop-filter:blur(14px)}
        .nav-wrap{
            height:76px;max-width:1180px;margin:auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between}
        .brand{
            color:#fff;text-decoration:none;font-size:20px;font-weight:700}.brand i{color:var(--teal);margin-right:8px}
        .nav-links{
            display:flex;align-items:center;gap:28px}
        .nav-links>a:not(.login-button){color:#cbd5e1;text-decoration:none;font-size:14px}
        .nav-links>a:hover{
            color:#5eead4}
        .login-button{
            background:var(--teal);color:#fff;text-decoration:none;padding:10px 19px;border-radius:10px;font-size:14px;font-weight:600;box-shadow:0 8px 25px rgba(20,184,166,.22)}
        .login-button:hover{
            background:#0d9488;color:#fff}
        .hero{
            min-height:720px;padding:155px 24px 90px;display:flex;align-items:center;position:relative;overflow:hidden;background:radial-gradient(circle at 80% 30%,rgba(20,184,166,.17),transparent 29%),radial-gradient(circle at 15% 80%,rgba(14,116,144,.17),transparent 26%),linear-gradient(145deg,#07111f,#0a1728)}
        .hero:after{
            content:"";position:absolute;width:620px;height:620px;border:1px solid rgba(45,212,191,.12);border-radius:50%;right:-220px;bottom:-330px;box-shadow:0 0 0 80px rgba(45,212,191,.025),0 0 0 160px rgba(45,212,191,.018)}
        .hero-wrap{
            max-width:1180px;width:100%;margin:auto;display:grid;grid-template-columns:1.15fr .85fr;align-items:center;gap:70px;position:relative;z-index:1}
        .eyebrow{
            display:inline-flex;align-items:center;gap:8px;color:#5eead4;background:rgba(20,184,166,.1);border:1px solid rgba(45,212,191,.18);padding:7px 12px;border-radius:999px;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase}
        .hero h1{
            font-size:58px;line-height:1.12;font-weight:700;margin:22px 0}
        .hero h1 span{
            color:#2dd4bf}
        .hero-copy{
            font-size:17px;line-height:1.8;color:#a9b7c9;max-width:660px}
        .hero-actions{
            display:flex;gap:12px;margin-top:30px}
        .primary-action,.secondary-action{
            text-decoration:none;padding:12px 21px;border-radius:10px;font-weight:600;font-size:14px}
        .primary-action{
            background:var(--teal);color:#fff}
        .secondary-action{
            border:1px solid #334155;color:#e2e8f0}
        .primary-action:hover{
            background:#0d9488;color:#fff}
        .secondary-action:hover{
            border-color:#14b8a6;color:#5eead4}
        .radar-card{
            width:350px;
            height:350px;
            margin:auto;
            border-radius:50%;
            position:relative;
            border:2px solid rgba(45,212,191,.3);

            background:
                radial-gradient(circle,
                transparent 24%,
                rgba(45,212,191,.08) 25%,
                transparent 26%),

                radial-gradient(circle,
                transparent 49%,
                rgba(45,212,191,.08) 50%,
                transparent 51%),

                radial-gradient(circle,
                transparent 74%,
                rgba(45,212,191,.08) 75%,
                    transparent 76%);

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .radar-card::before{
            content:'';
            position:absolute;

            width:100%;
            height:2px;

            background:rgba(45,212,191,.2);
        }

        .radar-card::after{
            content:'';
            position:absolute;

            width:2px;
            height:100%;

            background:rgba(45,212,191,.2);
        }

        .radar-center{
            width:90px;
            height:90px;
            border-radius:50%;
            background:#0f2934;
            border:2px solid #14b8a6;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:40px;
            color:#5eead4;
        }

        .radar-dot{
            position:absolute;
            width:12px;
            height:12px;
            background:#2dd4bf;
            border-radius:50%;
        }

        .dot-one{
            top:80px;
            left:100px;
        }

        .dot-two{
            right:90px;
            bottom:90px;
        }
        
        .section{
            padding:92px 24px}.section-alt{background:#0a1626}
        .section-wrap{
            max-width:1180px;margin:auto}
        .section-title{
            text-align:center;max-width:670px;margin:0 auto 45px}
        .section-title span{
            color:#2dd4bf;font-size:12px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
        .section-title h2{
            font-size:34px;font-weight:700;margin:9px 0 12px}.section-title p{color:var(--muted);line-height:1.7}
        .stats{
            display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:-54px;position:relative;z-index:4}.stat-card{background:#0f1e31;border:1px solid #203047;border-radius:16px;padding:25px;display:flex;align-items:center;gap:18px;box-shadow:0 18px 45px rgba(0,0,0,.22)}.stat-icon{width:50px;height:50px;border-radius:12px;display:grid;place-items:center;background:rgba(20,184,166,.12);color:#5eead4;font-size:23px}.stat-card strong{font-size:27px;display:block}.stat-card small{color:#8fa1b8}
        .feature-grid{
            display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .feature-card{
            background:#0e1c2e;border:1px solid #1d2e44;border-radius:16px;padding:27px;transition:.25s}
        .feature-card:hover{
            transform:translateY(-5px);border-color:rgba(45,212,191,.4)}
        .feature-card i{
            font-size:27px;color:#2dd4bf}
        .feature-card h3{
            font-size:18px;margin:18px 0 9px}
        .feature-card p{
            color:#8fa1b8;font-size:14px;line-height:1.7;margin:0}
        .news-grid{
            display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .news-card{
            background:#0e1c2e;border:1px solid #1d2e44;border-radius:16px;overflow:hidden}
        .news-visual{
            height:150px;display:grid;place-items:center;font-size:48px;color:#5eead4;background:linear-gradient(135deg,#113047,#0b2531)}
        .news-body{
            padding:22px}
        .news-meta{
            color:#5eead4;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.08em}
        .news-body h3{
            font-size:17px;line-height:1.5;margin:9px 0}
        .news-body p{
            color:#8fa1b8;font-size:13px;line-height:1.65;margin:0}
        .news-empty{
            grid-column:1/-1;text-align:center;color:#64748b;padding:35px}
        footer{padding:30px 24px;border-top:1px solid #1c2b3f;color:#718399;text-align:center;font-size:13px}.mobile-toggle{display:none;color:#fff;background:none;border:0;font-size:24px}
        @media(max-width:850px){.nav-links>a:not(.login-button){display:none}.hero{min-height:auto;padding-top:130px}.hero-wrap{grid-template-columns:1fr}.hero h1{font-size:42px}.radar-card{max-width:390px;width:100%;margin:auto}.stats,.feature-grid,.news-grid{grid-template-columns:1fr}.stats{margin-top:-35px}.section{padding:70px 20px}}
        @media(max-width:520px){.brand{font-size:16px}.nav-wrap{padding:0 16px}.login-button{padding:9px 13px}.hero h1{font-size:34px}.hero-actions{flex-direction:column}.hero-actions a{text-align:center}.section-title h2{font-size:28px}}
    </style>
</head>
<body>
<header class="home-nav">
    <nav class="nav-wrap">
        <a class="brand" href="?page=home"><i class="bi bi-tsunami"></i>Smart Maritim Kupang</a>
        <div class="nav-links">
            <a href="#beranda">Beranda</a><a href="#layanan">Layanan</a><a href="#kabar">Kabar Terbaru</a>
            <a class="login-button" href="?page=<?= $sudahLogin ? 'dashboard' : 'login' ?>"><i class="bi bi-box-arrow-in-right me-1"></i><?= $sudahLogin ? 'Dashboard' : 'Login' ?></a>
        </div>
    </nav>
</header>

<main>
    <section class="hero" id="beranda"><div class="hero-wrap">
        <div><span class="eyebrow"><i class="bi bi-broadcast"></i> Sistem Informasi Maritim</span><h1>Laut terpantau,<br><span>nelayan terbantu.</span></h1><p class="hero-copy">Platform terpadu untuk mengelola armada kapal, mencatat hasil tangkapan, dan memantau aktivitas maritim di wilayah Kupang.</p><div class="hero-actions"><a class="primary-action" href="?page=<?= $sudahLogin ? 'dashboard' : 'login' ?>">Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i></a><a class="secondary-action" href="#layanan">Pelajari Layanan</a></div></div>
        <div class="radar-card"><span class="radar-dot dot-one"></span><span class="radar-dot dot-two"></span><div class="radar-center"><i class="bi bi-ship"></i></div></div>
    </div></section>

    <div class="section-wrap stats">
        <div class="stat-card"><div class="stat-icon"><i class="bi bi-ship"></i></div><div><strong><?= number_format($totalKapal, 0, ',', '.') ?></strong><small>Kapal terdaftar</small></div></div>
        <div class="stat-card"><div class="stat-icon"><i class="bi bi-compass"></i></div><div><strong><?= number_format($kapalBerlayar, 0, ',', '.') ?></strong><small>Kapal berlayar</small></div></div>
        <div class="stat-card"><div class="stat-icon"><i class="bi bi-water"></i></div><div><strong><?= number_format($totalTangkapan, 0, ',', '.') ?> kg</strong><small>Total hasil tangkapan</small></div></div>
    </div>

    <section class="section" id="layanan"><div class="section-wrap"><div class="section-title"><span>Layanan Kami</span><h2>Satu sistem untuk aktivitas maritim</h2><p>Data yang lebih tertata membantu pengelolaan armada dan hasil laut menjadi lebih cepat dan mudah.</p></div><div class="feature-grid">
        <article class="feature-card"><i class="bi bi-ship"></i><h3>Manajemen Kapal</h3><p>Kelola identitas kapal, kapten, status operasional, dan dokumentasi foto armada.</p></article>
        <article class="feature-card"><i class="bi bi-basket"></i><h3>Data Tangkapan</h3><p>Catat jenis ikan, berat, lokasi, tanggal, dan foto bukti hasil tangkapan.</p></article>
        <article class="feature-card"><i class="bi bi-shield-check"></i><h3>Akses Terlindungi</h3><p>Admin mengelola data, sementara pengguna dapat memantau informasi dengan aman.</p></article>
    </div></div></section>

    <section class="section section-alt" id="kabar"><div class="section-wrap"><div class="section-title"><span>Aktivitas Terbaru</span><h2>Kabar terbaru dari laut</h2><p>Ringkasan hasil tangkapan yang terakhir dicatat oleh pengelola Smart Maritim.</p></div><div class="news-grid">
        <?php if ($aktivitas->num_rows === 0): ?><div class="news-empty">Belum ada aktivitas tangkapan terbaru.</div><?php endif; ?>
        <?php $icons = ['bi-fish','bi-water','bi-compass']; $i = 0; while ($item = $aktivitas->fetch_assoc()): ?>
            <article class="news-card"><div class="news-visual"><i class="bi <?= $icons[$i++ % 3] ?>"></i></div><div class="news-body"><div class="news-meta"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($item['tanggal_tangkap'])) ?></div><h3><?= $e($item['nama_kapal']) ?> membawa <?= $e($item['jenis_ikan']) ?></h3><p><?= number_format((float)$item['berat'], 2, ',', '.') ?> kg hasil tangkapan tercatat dari <?= $e($item['lokasi_tangkap']) ?>.</p></div></article>
        <?php endwhile; ?>
    </div></div></section>
</main>

<footer>&copy; <?= date('Y') ?> Smart Maritim Kupang · Sistem Informasi Kelautan dan Perikanan</footer>
</body>
</html>
