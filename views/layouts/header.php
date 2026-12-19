<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$user = $_SESSION['user'] ?? [];

$namaUser = $user['nama'] ?? 'Pengguna';
$roleUser = ucfirst($user['role'] ?? 'user');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | Rental PS</title>

    <link rel="stylesheet" href="public/css/style.css?v=11">
</head>
<body>

<div class="app-container">

    <header class="topbar">

        <div class="topbar-left">
            <div class="topbar-page">
                <span class="topbar-indicator"></span>
                <span><?= htmlspecialchars($pageTitle) ?></span>
            </div>
        </div>

        <!-- Identitas pengguna -->
        <div class="topbar-user"
             style="display:flex; align-items:center; gap:12px; margin-left:auto;">

            <div class="topbar-user-avatar"
                 style="width:42px; height:42px; min-width:42px; border-radius:50%; background:#ff7a00; color:#fff; display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700;">

                <?= strtoupper(substr($namaUser, 0, 1)) ?>

            </div>

            <div class="topbar-user-info"
                 style="display:flex; flex-direction:column; gap:4px;">

                <span class="topbar-user-name"
                      style="color:#1f2937; font-size:14px; font-weight:700;">

                    <?= htmlspecialchars($namaUser) ?>

                </span>

                <span class="topbar-user-role"
                      style="color:#6b7280; font-size:12px;">

                    <?= htmlspecialchars($roleUser) ?>

                </span>

            </div>

        </div>

    </header>

    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">