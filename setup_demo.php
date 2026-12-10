<?php
require 'config/database.php';
$demo = [
 ['Nofa Ariko','nofa','siswa','123456','2513025034','XII IPA 1',null],
 ['Ibu Ratna, S.Pd.','ratna','guru','123456',null,null,'Konseling akademik'],
 ['Bapak Andi, M.Pd.','andi','guru','123456',null,null,'Konseling pribadi']
];
foreach($demo as $d){$q=$pdo->prepare('SELECT id FROM users WHERE username=?');$q->execute([$d[1]]);if(!$q->fetch()){$q=$pdo->prepare('INSERT INTO users(name,username,password,role,nisn,kelas,specialization) VALUES(?,?,?,?,?,?,?)');$q->execute([$d[0],$d[1],password_hash($d[3],PASSWORD_DEFAULT),$d[2],$d[4],$d[5],$d[6]]);}}
echo 'Akun demo berhasil dibuat. Demi keamanan, hapus file setup_demo.php setelah selesai.';
