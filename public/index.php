<?php
session_start();

require_once __DIR__ . '/../app/config/database.php';

$page = $_GET['page'] ?? 'dashboard';

switch($page){

    case 'tahun-ajaran':
        require_once __DIR__ . '/../app/modules/tahun_ajaran/index_tahun_ajaran.php';
        break;

    default:
        echo "<h1>Dashboard</h1>";
}