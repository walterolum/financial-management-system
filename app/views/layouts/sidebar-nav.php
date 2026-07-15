<?php
$_currentPage = $currentPage ?? '';
$_userName = Session::get('user_name', 'User');
$_userRole = Session::get('user_role', 'attendant');
$_userId = Session::get('user_id', 0);
$_businessLogo = Helper::getSetting('business_logo', '');
$_businessName = Helper::getSetting('business_name', 'LOMAM-MOT');
$_isAdmin = Session::isAdmin();

$_navSections = [
    [
        'title' => '',
        'items' => [
            ['label' => 'Dashboard', 'icon' => 'fa-th-large', 'url' => '/dashboard', 'page' => 'dashboard', 'admin' => false],
        ],
    ],
    [
        'title' => 'SELL',
        'items' => [
            ['label' => 'Point of Sale', 'icon' => 'fa-cash-register', 'url' => '/sales/create', 'page' => 'sales-create', 'admin' => false],
            ['label' => 'Sales History', 'icon' => 'fa-receipt', 'url' => '/sales', 'page' => 'sales', 'admin' => false],
        ],
    ],
    [
        'title' => 'CATALOG',
        'items' => [
            ['label' => 'Products', 'icon' => 'fa-box', 'url' => '/products', 'page' => 'products', 'admin' => false],
            ['label' => 'Categories', 'icon' => 'fa-tags', 'url' => '/categories', 'page' => 'categories', 'admin' => false],
        ],
    ],
    [
        'title' => 'PEOPLE',
        'items' => [
            ['label' => 'Customers', 'icon' => 'fa-users', 'url' => '/customers', 'page' => 'customers', 'admin' => false],
            ['label' => 'Suppliers', 'icon' => 'fa-truck', 'url' => '/suppliers', 'page' => 'suppliers', 'admin' => false],
        ],
    ],
    [
        'title' => 'STOCK',
        'items' => [
            ['label' => 'Inventory', 'icon' => 'fa-warehouse', 'url' => '/inventory', 'page' => 'inventory', 'admin' => false],
            ['label' => 'Stock Alerts', 'icon' => 'fa-exclamation-triangle', 'url' => '/inventory/alerts', 'page' => 'inventory-alerts', 'admin' => false],
            ['label' => 'Stock Movements', 'icon' => 'fa-exchange-alt', 'url' => '/inventory/movements', 'page' => 'inventory-movements', 'admin' => false],
        ],
    ],
    [
        'title' => 'FINANCE',
        'items' => [
            ['label' => 'Expenses', 'icon' => 'fa-money-bill', 'url' => '/expenses', 'page' => 'expenses', 'admin' => true],
            ['label' => 'Financial Overview', 'icon' => 'fa-chart-line', 'url' => '/finance', 'page' => 'finance', 'admin' => true],
            ['label' => 'Debtors', 'icon' => 'fa-user-clock', 'url' => '/finance/debtors', 'page' => 'finance-debtors', 'admin' => true],
            ['label' => 'Creditors', 'icon' => 'fa-handshake', 'url' => '/finance/creditors', 'page' => 'finance-creditors', 'admin' => true],
        ],
    ],
    [
        'title' => 'REPORTS',
        'items' => [
            ['label' => 'Sales Report', 'icon' => 'fa-chart-bar', 'url' => '/reports/sales', 'page' => 'reports-sales', 'admin' => true],
            ['label' => 'Inventory Report', 'icon' => 'fa-boxes', 'url' => '/reports/inventory', 'page' => 'reports-inventory', 'admin' => true],
            ['label' => 'Financial Report', 'icon' => 'fa-file-invoice-dollar', 'url' => '/reports/financial', 'page' => 'reports-financial', 'admin' => true],
            ['label' => 'Sales Performance', 'icon' => 'fa-trophy', 'url' => '/sales/performance', 'page' => 'sales-performance', 'admin' => true],
        ],
    ],
    [
        'title' => 'ADMIN',
        'items' => [
            ['label' => 'Sales Persons', 'icon' => 'fa-user-tie', 'url' => '/users?role=attendant', 'page' => 'users', 'admin' => true],
            ['label' => 'All Users', 'icon' => 'fa-users-cog', 'url' => '/users', 'page' => 'users-all', 'admin' => true],
            ['label' => 'Notifications', 'icon' => 'fa-bell', 'url' => '/notifications', 'page' => 'notifications', 'admin' => true],
            ['label' => 'Settings', 'icon' => 'fa-cog', 'url' => '/settings', 'page' => 'settings', 'admin' => true],
        ],
    ],
];

$_userInitials = strtoupper(substr($_userName, 0, 1));
$_nameParts = explode(' ', $_userName);
if (count($_nameParts) >= 2) {
    $_userInitials = strtoupper(substr($_nameParts[0], 0, 1) . substr(end($_nameParts), 0, 1));
}
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= url('dashboard') ?>" class="sidebar-logo">
            <?php if (!empty($_businessLogo) && file_exists(UPLOAD_DIR . '/' . $_businessLogo)): ?>
                <img src="<?= url('uploads/' . htmlspecialchars($_businessLogo, ENT_QUOTES, 'UTF-8')) ?>" alt="Logo" class="sidebar-logo-img">
            <?php else: ?>
                <div class="sidebar-logo-icon">
                    <i class="fas fa-leaf"></i>
                </div>
            <?php endif; ?>
            <div class="sidebar-logo-text">
                <span class="sidebar-brand"><?= htmlspecialchars($_businessName, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="sidebar-subtitle">Agro Inputs</span>
            </div>
        </a>
        <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="sidebar-nav" id="sidebarNav">
        <?php foreach ($_navSections as $_section): ?>
            <?php
            $_visibleItems = array_filter($_section['items'], function ($item) use ($_isAdmin) {
                return !$item['admin'] || $_isAdmin;
            });
            if (empty($_visibleItems)) continue;
            ?>
            <div class="nav-section">
                <?php if ($_section['title']): ?>
                    <div class="nav-section-title"><?= htmlspecialchars($_section['title'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <ul class="nav-list">
                    <?php foreach ($_visibleItems as $_item): ?>
                        <?php
                        $_isActive = ($_currentPage === $_item['page']);
                        ?>
                        <li class="nav-item <?= $_isActive ? 'active' : '' ?>">
                            <a href="<?= url(ltrim($_item['url'], '/')) ?>" class="nav-link" title="<?= htmlspecialchars($_item['label'], ENT_QUOTES, 'UTF-8') ?>">
                                <i class="fas <?= htmlspecialchars($_item['icon'], ENT_QUOTES, 'UTF-8') ?> nav-icon"></i>
                                <span class="nav-text"><?= htmlspecialchars($_item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= url('profile') ?>" class="sidebar-user" style="text-decoration:none; color:inherit;">
            <div class="sidebar-user-avatar">
                <?= htmlspecialchars($_userInitials, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= htmlspecialchars($_userName, ENT_QUOTES, 'UTF-8') ?></div>
                <span class="sidebar-user-role role-badge role-<?= htmlspecialchars($_userRole, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($_userRole === 'attendant' ? 'Sales Person' : ucfirst($_userRole), ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
            <a href="<?= url('logout') ?>" class="sidebar-logout" title="Logout" onclick="event.stopPropagation(); return confirm('Are you sure you want to logout?')">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </a>
    </div>
</aside>
