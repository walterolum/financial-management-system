<?php
/**
 * Authentication Layout - LOMAM-MOT AIFMS
 * Used for login, forgot password, and other auth pages
 *
 * Variables available:
 *   $content (string) - rendered child view HTML
 *   $pageTitle (string) - optional page title
 */

$_pageTitle = $pageTitle ?? 'Sign In';
$_csrfToken = csrf_token();
$_businessName = Helper::getSetting('business_name', 'LOMAM-MOT AIFMS');

$_flashMessages = Session::getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LOMAM-MOT Agro Inputs and Financial Management System - Authentication">
    <meta name="theme-color" content="#2d7a3a">
    <meta name="csrf-token" content="<?= $_csrfToken ?>">
    <title><?= htmlspecialchars($_pageTitle, ENT_QUOTES, 'UTF-8') ?> &mdash; <?= htmlspecialchars($_businessName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png" href="<?= asset('img/favicon.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="auth-body">

    <div class="auth-wrapper" id="authWrapper">

        <div class="auth-bg-pattern"></div>

        <div class="auth-card" id="authCard">

            <div class="auth-card-header">
                <a href="<?= url('login') ?>" class="auth-logo">
                    <div class="auth-logo-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h1 class="auth-logo-text"><?= htmlspecialchars($_businessName, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="auth-logo-subtitle">Agro Inputs &amp; Financial Management</p>
                </a>
            </div>

            <?php if (!empty($_flashMessages)): ?>
                <div class="auth-flash" id="authFlash">
                    <?php foreach ($_flashMessages as $_type => $_messages): ?>
                        <?php foreach ($_messages as $_message): ?>
                            <div class="flash-message flash-<?= htmlspecialchars($_type, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                                <div class="flash-icon">
                                    <?php if ($_type === 'success'): ?>
                                        <i class="fas fa-check-circle"></i>
                                    <?php elseif ($_type === 'error'): ?>
                                        <i class="fas fa-exclamation-circle"></i>
                                    <?php elseif ($_type === 'warning'): ?>
                                        <i class="fas fa-exclamation-triangle"></i>
                                    <?php else: ?>
                                        <i class="fas fa-info-circle"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="flash-text"><?= htmlspecialchars($_message, ENT_QUOTES, 'UTF-8') ?></div>
                                <button class="flash-close" aria-label="Dismiss" onclick="this.parentElement.remove()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="auth-card-body">
                <?= $content ?>
            </div>

        </div>

        <div class="auth-footer">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($_businessName, ENT_QUOTES, 'UTF-8') ?>. All rights reserved.</p>
            <p class="auth-footer-version">Powered by LOMAM-MOT &middot; v<?= htmlspecialchars(APP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

    </div>

    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <script>
        window.APP_BASE_URL = '<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>';
        window.APP_CSRF_TOKEN = '<?= $_csrfToken ?>';
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.flash-message').forEach(function(msg) {
                setTimeout(function() {
                    msg.style.opacity = '0';
                    msg.style.transform = 'translateX(100%)';
                    setTimeout(function() { msg.remove(); }, 300);
                }, 6000);
            });
        });
    </script>
</body>
</html>
