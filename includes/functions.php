<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header('Location: '.$url); exit; }
function flash($type, $message) { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function get_flash() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function require_login() { if (empty($_SESSION['user'])) redirect('login.php'); }
function require_role($role) { require_login(); if (($_SESSION['user']['role'] ?? '') !== $role) redirect('index.php'); }
function current_user() { return $_SESSION['user'] ?? null; }
function initials($name) { $parts = preg_split('/\s+/', trim($name)); $out=''; foreach(array_slice($parts,0,2) as $p) $out .= strtoupper(substr($p,0,1)); return $out ?: 'BK'; }
function make_code() { return 'BK-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(2))); }
