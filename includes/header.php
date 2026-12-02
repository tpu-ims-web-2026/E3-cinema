<?php
// includes/header.php
// Sayfa başlığı tanımlanmadıysa varsayılan başlık ata
$page_title = $page_title ?? 'NovaScreen Cinema';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> | NovaScreen Cinema</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-flex">
        <a href="index.php" class="brand">Nova<span>Screen</span></a>
        
        <nav class="main-nav" aria-label="Ana Menü">
            <a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Ana Sayfa</a>
            <a href="movies.php" class="<?php echo $current_page === 'movies.php' ? 'active' : ''; ?>">Filmler &amp; Seanslar</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="my_tickets.php" class="<?php echo $current_page === 'my_tickets.php' ? 'active' : ''; ?>">Biletlerim</a>
                
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin.php" class="nav-admin <?php echo $current_page === 'admin.php' ? 'active' : ''; ?>">Admin Paneli</a>
                <?php endif; ?>
                
                <span class="user-badge">
                    Merhaba, <?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <a href="logout.php" class="btn-outline">Çıkış</a>
            <?php else: ?>
                <a href="login.php" class="<?php echo $current_page === 'login.php' ? 'active' : ''; ?>">Giriş Yap</a>
                <a href="register.php" class="btn-primary">Kayıt Ol</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">