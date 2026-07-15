<?php
/**
 * Main Application Layout - LOMAM-MOT AIFMS
 * Used for all authenticated pages
 *
 * Variables available (extracted from $data via Controller::view):
 *   $content    (string) - rendered child view HTML
 *   $pageTitle  (string) - page title for header
 *   $currentPage (string) - page identifier for sidebar active state
 *   Any other data passed from the controller
 */

$_pageTitle = $pageTitle ?? 'Dashboard';
$_currentPage = $currentPage ?? '';
$_csrfToken = csrf_token();
$_userName = Session::get('user_name', 'User');
$_userRole = Session::get('user_role', 'user');
$_userId = Session::getUserId();
$_businessName = Helper::getSetting('business_name', 'LOMAM-MOT AIFMS');

$_flashMessages = Session::getFlash();
$_isPOS = ($_currentPage === 'sales-create');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LOMAM-MOT Agro Inputs and Financial Management System">
    <meta name="theme-color" content="#2d7a3a">
    <meta name="csrf-token" content="<?= $_csrfToken ?>">
    <title><?= htmlspecialchars($_pageTitle, ENT_QUOTES, 'UTF-8') ?> &mdash; <?= htmlspecialchars($_businessName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="manifest" href="<?= url('manifest.json') ?>">
    <link rel="icon" type="image/png" href="<?= asset('img/favicon.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="app-body<?= $_isPOS ? ' pos-mode' : '' ?>">

    <div class="app-wrapper" id="appWrapper">

        <?php include __DIR__ . '/sidebar-nav.php'; ?>

        <div class="main-area" id="mainArea">

            <header class="top-header" id="topHeader">
                <div class="header-left">
                    <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="header-title"><?= htmlspecialchars($_pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                </div>

                <div class="header-right">
                    <button class="header-theme-toggle" id="themeToggle" title="Toggle dark mode" aria-label="Toggle dark mode">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>

                    <div class="header-search" id="headerSearch">
                        <form action="<?= url('products') ?>" method="GET" class="search-form">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="q" class="search-input" placeholder="Search products, customers..." aria-label="Search" autocomplete="off">
                        </form>
                    </div>

                    <div class="header-notifications" id="headerNotifications">
                        <a href="<?= url('notifications') ?>" class="notification-bell" id="notificationBell" title="Notifications">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge" id="notificationBadge" style="display:none;">0</span>
                        </a>
                    </div>

                    <div class="header-user" id="headerUser">
                        <button class="header-user-btn" id="headerUserBtn" aria-label="User menu">
                            <div class="header-user-avatar">
                                <?= htmlspecialchars(strtoupper(substr($_userName, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <span class="header-user-name"><?= htmlspecialchars($_userName, ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="fas fa-chevron-down header-user-chevron"></i>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-dropdown-header">
                                <div class="user-dropdown-avatar">
                                    <?= htmlspecialchars(strtoupper(substr($_userName, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div>
                                    <div class="user-dropdown-name"><?= htmlspecialchars($_userName, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="user-dropdown-role">
                                        <span class="role-badge role-<?= htmlspecialchars($_userRole, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars(ucfirst($_userRole), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="user-dropdown-divider"></div>
                            <a href="<?= url('settings') ?>" class="user-dropdown-item">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <a href="<?= url('logout') ?>" class="user-dropdown-item user-dropdown-logout" onclick="return confirm('Are you sure you want to logout?')">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main-content" id="mainContent">

                <?php if (!empty($_flashMessages)): ?>
                    <div class="flash-messages" id="flashMessages">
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
                                        <?php elseif ($_type === 'info'): ?>
                                            <i class="fas fa-info-circle"></i>
                                        <?php else: ?>
                                            <i class="fas fa-bell"></i>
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

                <div class="page-content">
                    <?= $content ?>
                </div>

            </main>

        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script>
        window.APP_BASE_URL = '<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>';
        window.APP_CSRF_TOKEN = '<?= $_csrfToken ?>';
        window.APP_USER_ID = <?= json_encode($_userId) ?>;
        window.APP_USER_ROLE = '<?= htmlspecialchars($_userRole, ENT_QUOTES, 'UTF-8') ?>';
    </script>
    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <script src="<?= asset('js/app.js') ?>"></script>
    <?php if ($_isPOS): ?>
        <script src="<?= asset('js/pos.js') ?>"></script>
    <?php endif; ?>
    <?php if (in_array($_currentPage, ['reports', 'dashboard', 'finance'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script src="<?= asset('js/charts.js') ?>"></script>
    <?php endif; ?>
    <?php if ($_currentPage === 'reports'): ?>
        <script src="<?= asset('js/reports.js') ?>"></script>
    <?php endif; ?>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('<?= url('sw.js') ?>')
                    .then(function(reg) { console.log('SW registered:', reg.scope); })
                    .catch(function(err) { console.log('SW registration failed:', err); });
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var hamburger = document.getElementById('hamburgerBtn');
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var closeBtn = document.getElementById('sidebarClose');
            var userBtn = document.getElementById('headerUserBtn');
            var userDropdown = document.getElementById('userDropdown');
            var themeToggle = document.getElementById('themeToggle');

            if (hamburger) {
                hamburger.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('active');
                    document.body.classList.toggle('sidebar-open');
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                    document.body.classList.remove('sidebar-open');
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                    document.body.classList.remove('sidebar-open');
                });
            }

            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('open');
                });

                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target) && e.target !== userBtn) {
                        userDropdown.classList.remove('open');
                    }
                });
            }

            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    var current = document.documentElement.getAttribute('data-theme');
                    var next = current === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', next);
                    localStorage.setItem('theme', next);
                });
            }

            var flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(function(msg) {
                setTimeout(function() {
                    msg.style.opacity = '0';
                    msg.style.transform = 'translateX(100%)';
                    setTimeout(function() { msg.remove(); }, 300);
                }, 5000);
            });

            <?php if (Session::isLoggedIn()): ?>
            (function fetchNotifications() {
                fetch(window.APP_BASE_URL + '/api/dashboard/stats', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    var badge = document.getElementById('notificationBadge');
                    if (badge && data.unread_notifications !== undefined) {
                        var count = parseInt(data.unread_notifications) || 0;
                        if (count > 0) {
                            badge.textContent = count > 99 ? '99+' : count;
                            badge.style.display = 'inline-flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                })
                .catch(function() {});
                setTimeout(fetchNotifications, 60000);
            })();
            <?php endif; ?>
        });
    </script>
</body>
</html>
