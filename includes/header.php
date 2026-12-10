<?php
require_once __DIR__.'/functions.php';
$user = current_user(); $role = $user['role'] ?? 'siswa'; $page = $_GET['page'] ?? 'dashboard';
$menus = $role === 'guru' ? [
 ['dashboard','▦','Dashboard'],['appointments','▣','Pengajuan Jadwal'],['chats','▤','Pesan & Curhat'],['anonymous_inbox','◌','Curhat Anonim'],['records','▧','Rekam Jejak'],['students','♙','Data Siswa'],['profile','⚙','Profil']
] : [
 ['dashboard','⌂','Beranda'],['teachers','♙','Guru BK'],['appointment','＋','Janji Temu'],['chat','▤','Chat BK'],['anonymous','◌','Curhat Anonim'],['history','▧','Arsip'],['profile','⚙','Profil']
];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($page==='dashboard'?'Beranda':ucfirst($page)) ?> | BK Digital</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app-shell"><aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">✿</span><span><b>ruang<span class="brand-accent">BK</span></b><small>LAYANAN KONSELING DIGITAL</small></span></a><div class="side-label">MENU UTAMA</div><nav><?php foreach($menus as $m): ?><a class="nav-link <?= $page===$m[0]?'active':'' ?>" href="index.php?page=<?= $m[0] ?>"><span class="nav-icon"><?= $m[1] ?></span><?= e($m[2]) ?><?php if($m[0]==='appointments' && $role==='guru'): ?><span class="nav-dot"></span><?php endif; ?></a><?php endforeach; ?></nav><div class="sidebar-bottom"><div class="help-card"><span>♡</span><b>Butuh bantuan?</b><p>Guru BK siap mendengarkan ceritamu.</p></div><a class="nav-link logout" href="logout.php"><span class="nav-icon">↪</span>Keluar</a></div></aside>
<main class="main-area"><header class="topbar"><div><span class="eyebrow">SISTEM LAYANAN BIMBINGAN KONSELING</span><h1><?= $role==='guru'?'Ruang kerja Guru BK':'Ruang aman untuk bertumbuh' ?></h1></div><div class="top-actions"><a class="icon-button" href="index.php?page=notifications" title="Notifikasi">♧</a><div class="user-chip"><span class="avatar"><?= e(initials($user['name'])) ?></span><span><b><?= e($user['name']) ?></b><small><?= $role==='guru'?'Guru BK':'Siswa' ?></small></span></div></div></header>
<?php if($f=get_flash()): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
