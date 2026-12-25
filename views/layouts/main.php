<?php
$basePath = '/teacher-management-system/public';
$cssVersion = @filemtime(__DIR__ . '/../../public/assets/css/style.css') ?: time();
$jsVersion = @filemtime(__DIR__ . '/../../public/assets/js/main.js') ?: time();
$isAuthenticated = isset($_SESSION['user_id']);
$fullName = $_SESSION['full_name'] ?? 'Administrator';
$role = $_SESSION['role'] ?? 'admin';

// Compute safe user initials
$nameParts = preg_split('/\s+/', trim($fullName)) ?: [];
$initials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    $initials .= strtoupper(mb_substr($part, 0, 1));
}
$initials = $initials !== '' ? $initials : 'AD';

// Determine active nav item
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$relativePath = '/' . trim(str_replace($basePath, '', $requestPath), '/');
if (!isset($activeNav)) {
    if ($relativePath === '/' || $relativePath === '') {
        $activeNav = 'dashboard';
    } elseif ($relativePath === '/teachers/create') {
        $activeNav = 'teachers_create';
    } elseif (str_starts_with($relativePath, '/teachers')) {
        $activeNav = 'teachers';
    } elseif ($relativePath === '/schools/create') {
        $activeNav = 'schools_create';
    } elseif (str_starts_with($relativePath, '/schools')) {
        $activeNav = 'schools';
    } elseif ($relativePath === '/deployments/create') {
        $activeNav = 'deployments_create';
    } elseif (str_starts_with($relativePath, '/deployments')) {
        $activeNav = 'deployments';
    } elseif (str_starts_with($relativePath, '/requests')) {
        $activeNav = 'requests';
    } elseif (str_starts_with($relativePath, '/promotions')) {
        $activeNav = 'promotions';
    } elseif (str_starts_with($relativePath, '/attendance')) {
        $activeNav = 'attendance';
    } elseif (str_starts_with($relativePath, '/performance')) {
        $activeNav = 'performance';
    } elseif (str_starts_with($relativePath, '/reports')) {
        $activeNav = 'reports';
    } else {
        $activeNav = '';
    }
}

$resolvedPageTitle = $pageTitle ?? match ($activeNav) {
    'dashboard' => 'Dashboard',
    'teachers' => 'Teachers',
    'teachers_create' => 'Add Teacher',
    'schools' => 'Schools',
    'schools_create' => 'Add School',
    'deployments' => 'Deployments',
    'deployments_create' => 'New Deployment',
    'requests' => 'Requests',
    'promotions' => 'Promotions',
    'attendance' => 'Attendance',
    'performance' => 'Performance',
    'reports' => 'Reports',
    't_promotions' => 'Career & Promotions',
    default => 'Teacher Management System',
};

$pendingBadge = isset($stats['pending_deployments']) && (int)$stats['pending_deployments'] > 0
    ? (int)$stats['pending_deployments']
    : 0;
$requestsPendingBadge = ((int)($stats['pending_leaves'] ?? 0)) + ((int)($stats['pending_transfers'] ?? 0));
$promotionsPendingBadge = (int)($stats['pending_promotions'] ?? 0);
$isTeacherPortal = ($activePortal ?? '') === 'teacher' || $role === 'teacher';
$portalPendingBadge = (int)($portalOpenRequests ?? 0);
$brandHomeUrl = $isTeacherPortal ? "{$basePath}/teacher/dashboard" : "{$basePath}/";
$brandSubLabel = $isTeacherPortal ? 'Teacher Portal' : 'Teacher Management';
$isAdminRole = in_array($role, ['admin', 'manager'], true);

$renderFlashMessages = static function (): void {
    if (empty($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        return;
    }

    $alertMap = [
        'success' => ['class' => 'success', 'icon' => 'bi-check-circle-fill'],
        'error'   => ['class' => 'danger',  'icon' => 'bi-exclamation-octagon-fill'],
        'danger'  => ['class' => 'danger',  'icon' => 'bi-exclamation-octagon-fill'],
        'warning' => ['class' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
        'info'    => ['class' => 'info',    'icon' => 'bi-info-circle-fill'],
    ];

    foreach ($_SESSION['_flash'] as $type => $message):
        $meta = $alertMap[$type] ?? $alertMap['info'];
        ?>
        <div class="alert tms-alert alert-<?= $meta['class'] ?> alert-dismissible fade show" role="alert">
            <i class="bi <?= $meta['icon'] ?> flex-shrink-0"></i>
            <div class="flex-grow-1"><?= htmlspecialchars((string)$message) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
    endforeach;
    unset($_SESSION['_flash']);
};
$isMinimalShell = !empty($minimalShell) || !empty($_SESSION['must_change_password']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Teacher Management System') ?></title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom Design System -->
    <link href="<?= $basePath ?>/assets/css/style.css?v=<?= $cssVersion ?>" rel="stylesheet">
</head>
<body>
<?php if ($isAuthenticated && !$isMinimalShell): ?>
    <div class="app-shell">
        <!-- Mobile Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <!-- Sidebar Navigation -->
        <aside class="app-sidebar" id="appSidebar" aria-label="Main navigation">
            <a class="sidebar-brand" href="<?= $brandHomeUrl ?>">
                <span class="sidebar-brand-mark">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <span class="sidebar-brand-text">
                    <span class="sidebar-brand-name">EduStaff</span>
                    <span class="sidebar-brand-sub"><?= $brandSubLabel ?></span>
                </span>
            </a>

            <nav class="sidebar-nav-scroll">
                <?php if ($isTeacherPortal): ?>
                    <?php if ($isAdminRole): ?>
                        <a href="<?= $basePath ?>/" class="sidebar-switch-btn mb-3">
                            <i class="bi bi-arrow-left"></i>
                            <span>Back to Admin Console</span>
                        </a>
                    <?php endif; ?>

                    <div class="sidebar-section-label">My Workspace</div>
                    <a href="<?= $basePath ?>/teacher/dashboard" class="sidebar-link <?= $activeNav === 't_dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-grid-1x2"></i>
                        <span>My Dashboard</span>
                    </a>
                    <a href="<?= $basePath ?>/teacher/deployment" class="sidebar-link <?= $activeNav === 't_deployment' ? 'active' : '' ?>">
                        <i class="bi bi-building-check"></i>
                        <span>My Posting</span>
                    </a>
                    <a href="<?= $basePath ?>/teacher/attendance" class="sidebar-link <?= $activeNav === 't_attendance' ? 'active' : '' ?>">
                        <i class="bi bi-calendar-check"></i>
                        <span>My Attendance</span>
                    </a>
                    <a href="<?= $basePath ?>/teacher/profile" class="sidebar-link <?= $activeNav === 't_profile' ? 'active' : '' ?>">
                        <i class="bi bi-person-vcard"></i>
                        <span>My Profile</span>
                    </a>

                    <div class="sidebar-section-label">Requests &amp; Growth</div>
                    <a href="<?= $basePath ?>/teacher/leave" class="sidebar-link <?= $activeNav === 't_leave' ? 'active' : '' ?>">
                        <i class="bi bi-calendar2-week"></i>
                        <span>Leave Requests</span>
                    </a>
                    <a href="<?= $basePath ?>/teacher/transfers" class="sidebar-link <?= $activeNav === 't_transfers' ? 'active' : '' ?>">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Transfer Requests</span>
                        <?php if ($portalPendingBadge > 0): ?>
                            <span class="sidebar-link-badge" title="Open requests"><?= $portalPendingBadge ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= $basePath ?>/teacher/evaluations" class="sidebar-link <?= $activeNav === 't_evaluations' ? 'active' : '' ?>">
                        <i class="bi bi-award"></i>
                        <span>Performance</span>
                    </a>
                    <a href="<?= $basePath ?>/teacher/promotions" class="sidebar-link <?= $activeNav === 't_promotions' ? 'active' : '' ?>">
                        <i class="bi bi-arrow-up-circle"></i>
                        <span>Career &amp; Promotions</span>
                    </a>
                <?php else: ?>
                    <div class="sidebar-section-label">Overview</div>
                    <a href="<?= $basePath ?>/" class="sidebar-link <?= $activeNav === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-grid-1x2"></i>
                        <span>Dashboard</span>
                    </a>

                    <div class="sidebar-section-label">Workforce</div>
                    <a href="<?= $basePath ?>/teachers" class="sidebar-link <?= $activeNav === 'teachers' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i>
                        <span>Teachers</span>
                    </a>
                    <a href="<?= $basePath ?>/schools" class="sidebar-link <?= $activeNav === 'schools' ? 'active' : '' ?>">
                        <i class="bi bi-buildings"></i>
                        <span>Schools</span>
                    </a>
                    <a href="<?= $basePath ?>/deployments" class="sidebar-link <?= $activeNav === 'deployments' ? 'active' : '' ?>">
                        <i class="bi bi-geo-alt"></i>
                        <span>Deployments</span>
                        <?php if ($pendingBadge > 0): ?>
                            <span class="sidebar-link-badge" title="Pending deployments"><?= $pendingBadge ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="sidebar-section-label">Management</div>
                    <a href="<?= $basePath ?>/requests" class="sidebar-link <?= $activeNav === 'requests' ? 'active' : '' ?>">
                        <i class="bi bi-inbox"></i>
                        <span>Requests</span>
                        <?php if ($requestsPendingBadge > 0): ?>
                            <span class="sidebar-link-badge" title="Pending leave &amp; transfer requests"><?= $requestsPendingBadge ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= $basePath ?>/promotions" class="sidebar-link <?= $activeNav === 'promotions' ? 'active' : '' ?>">
                        <i class="bi bi-arrow-up-circle"></i>
                        <span>Promotions</span>
                        <?php if ($promotionsPendingBadge > 0): ?>
                            <span class="sidebar-link-badge" title="Pending promotion reviews"><?= $promotionsPendingBadge ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= $basePath ?>/attendance" class="sidebar-link <?= $activeNav === 'attendance' ? 'active' : '' ?>">
                        <i class="bi bi-calendar-check"></i>
                        <span>Attendance</span>
                    </a>
                    <a href="<?= $basePath ?>/performance" class="sidebar-link <?= $activeNav === 'performance' ? 'active' : '' ?>">
                        <i class="bi bi-bar-chart"></i>
                        <span>Performance</span>
                    </a>
                    <a href="<?= $basePath ?>/reports" class="sidebar-link <?= $activeNav === 'reports' ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Reports</span>
                    </a>

                    <div class="sidebar-section-label">Quick Create</div>
                    <a href="<?= $basePath ?>/teachers/create" class="sidebar-link <?= $activeNav === 'teachers_create' ? 'active' : '' ?>">
                        <i class="bi bi-person-plus"></i>
                        <span>Add Teacher</span>
                    </a>
                    <a href="<?= $basePath ?>/schools/create" class="sidebar-link <?= $activeNav === 'schools_create' ? 'active' : '' ?>">
                        <i class="bi bi-building-add"></i>
                        <span>Add School</span>
                    </a>
                    <a href="<?= $basePath ?>/deployments/create" class="sidebar-link <?= $activeNav === 'deployments_create' ? 'active' : '' ?>">
                        <i class="bi bi-plus-square"></i>
                        <span>New Deployment</span>
                    </a>

                    <div class="sidebar-section-label">Portals</div>
                    <a href="<?= $basePath ?>/teacher/dashboard" class="sidebar-link">
                        <i class="bi bi-person-workspace"></i>
                        <span>Teacher Portal</span>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <span class="sidebar-user-avatar"><?= htmlspecialchars($initials) ?></span>
                    <div class="sidebar-user-meta">
                        <div class="sidebar-user-name" title="<?= htmlspecialchars($fullName) ?>">
                            <?= htmlspecialchars($fullName) ?>
                        </div>
                        <div class="sidebar-user-role"><?= htmlspecialchars($role) ?></div>
                    </div>
                    <a href="<?= $basePath ?>/logout"
                       class="sidebar-logout-btn"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       title="Sign out"
                       aria-label="Sign out">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="app-main">
            <!-- Sticky Topbar -->
            <header class="app-topbar">
                <div class="topbar-left">
                    <button type="button" class="topbar-menu-btn" id="sidebarToggle" aria-label="Toggle navigation menu" aria-controls="appSidebar" aria-expanded="false">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="topbar-breadcrumb">
                        <span class="d-none d-sm-inline">EduStaff</span>
                        <i class="bi bi-chevron-right d-none d-sm-inline" style="font-size: 0.7rem;"></i>
                        <span class="topbar-breadcrumb-current"><?= htmlspecialchars($resolvedPageTitle) ?></span>
                    </div>
                </div>

                <div class="topbar-right">
                    <?php if (!$isTeacherPortal): ?>
                        <form action="<?= $basePath ?>/teachers" method="GET" class="topbar-search" role="search">
                            <i class="bi bi-search"></i>
                            <input
                                type="search"
                                name="search"
                                id="topbarGlobalSearch"
                                placeholder="Search teachers..."
                                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                autocomplete="off"
                                aria-label="Search teachers">
                            <span class="topbar-search-kbd">/</span>
                        </form>
                    <?php endif; ?>

                    <div class="topbar-date-pill">
                        <i class="bi bi-calendar3 text-muted"></i>
                        <span><?= date('D, M j, Y') ?></span>
                    </div>

                    <div class="dropdown">
                        <button type="button"
                                class="topbar-user-btn dropdown-toggle"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <span class="topbar-user-avatar"><?= htmlspecialchars($initials) ?></span>
                            <span class="d-none d-md-inline"><?= htmlspecialchars($fullName) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border" style="min-width: 210px; border-radius: 11px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small text-dark"><?= htmlspecialchars($fullName) ?></div>
                                <div class="text-muted" style="font-size: 0.74rem;"><?= htmlspecialchars(ucfirst($role)) ?> Account</div>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= $basePath ?>/">
                                    <i class="bi bi-grid-1x2 me-2 text-muted"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= $basePath ?>/requests">
                                    <i class="bi bi-inbox me-2 text-muted"></i>Requests &amp; Approvals
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= $basePath ?>/teachers/create">
                                    <i class="bi bi-person-plus me-2 text-muted"></i>Add Teacher
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= $basePath ?>/deployments/create">
                                    <i class="bi bi-geo-alt me-2 text-muted"></i>New Deployment
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="<?= $basePath ?>/account/change-password">
                                    <i class="bi bi-key me-2 text-muted"></i>Change Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item small py-2 text-danger" href="<?= $basePath ?>/logout">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign out
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Workspace -->
            <main class="app-content">
                <?php $renderFlashMessages(); ?>
                <?= $content ?? '' ?>
            </main>

            <!-- Footer -->
            <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>&copy; <?= date('Y') ?> Teacher Management System</span>
                <span>Workforce &amp; School Deployment Portal</span>
            </footer>
        </div>
    </div>
<?php else: ?>
    <div class="guest-shell">
        <?php if (!empty($fullBleedGuest)): ?>
            <?= $content ?? '' ?>
        <?php else: ?>
            <main class="guest-main container">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <?php $renderFlashMessages(); ?>
                    </div>
                </div>
                <?= $content ?? '' ?>
            </main>
        <?php endif; ?>
    </div>
<?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (!empty($useCharts)): ?>
        <!-- Chart.js for Dashboard Analytics -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <?php endif; ?>

    <!-- Custom JS -->
    <script src="<?= $basePath ?>/assets/js/main.js?v=<?= $jsVersion ?>"></script>
</body>
</html>
