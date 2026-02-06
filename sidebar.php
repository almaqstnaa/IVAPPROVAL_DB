<?php
// Simulasi data dari MongoDB / Array Configuration
$current_controller = $this->request->getParam('controller');
$current_action = $this->request->getParam('action');
$user_role = $this->Identity->get('user_group_id'); // 1 = Admin
$is_logged_in = $this->Identity->isLoggedIn();

$menu_items = [
    // Public/Guest Items
    [
        'title' => 'Sign-in',
        'icon' => 'fa-solid fa-code',
        'link' => ['controller' => 'Users', 'action' => 'login', 'prefix' => false],
        'visible' => !$is_logged_in
    ],
    [
        'title' => 'Dashboard',
        'icon' => 'fa-solid fa-house-flag',
        'link' => ['controller' => 'Dashboards', 'action' => 'index', 'prefix' => false],
        'visible' => $is_logged_in
    ],
    [
        'title' => 'Applications',
        'icon' => 'fa-regular fa-folder-open',
        'link' => ['controller' => 'Applications', 'action' => 'index', 'prefix' => false],
        'visible' => $is_logged_in,
        'active_on' => ['Applications']
    ],
    
    // Admin Section Header
    [
        'title' => 'Administrator',
        'is_header' => true,
        'visible' => ($is_logged_in && $user_role == '1')
    ],
    
    // Admin Specific Items (MongoDB style structure)
    [
        'title' => 'Programs',
        'icon' => 'fa-solid fa-chalkboard',
        'link' => ['prefix' => 'Admin', 'controller' => 'Programs', 'action' => 'index'],
        'visible' => ($is_logged_in && $user_role == '1'),
        'active_on' => ['Programs']
    ],
    [
        'title' => 'Semesters',
        'icon' => 'fa-solid fa-vector-square',
        'link' => ['prefix' => 'Admin', 'controller' => 'Semesters', 'action' => 'index'],
        'visible' => ($is_logged_in && $user_role == '1'),
        'active_on' => ['Semesters']
    ],
    [
        'title' => 'Application Management',
        'icon' => 'fa-solid fa-folder-open',
        'link' => ['prefix' => 'Admin', 'controller' => 'Applications', 'action' => 'index'],
        'visible' => ($is_logged_in && $user_role == '1'),
        'badge' => $total_applications_pending ?? 0,
        'active_on' => ['Applications']
    ]
];
?>

<nav id="sidebar" class="bg-body-tertiary shadow">
    <div class="sidebar-header pt-2 ps-3">
        <b class="gradient-animate-small">
            <b class="logo-small"><i class="fa-solid fa-check-double"></i></b> 
            <?= h($system_abbr); ?>
        </b>
    </div>

    <div class="px-0">
        <ul class="list-unstyled components">
            <?php foreach ($menu_items as $item): ?>
                <?php if (!$item['visible']) continue; ?>

                <?php if (isset($item['is_header'])): ?>
                    <li class="menu-header fw-bold text-uppercase mt-4 mb-3">
                        <span class="menu-header-text ps-4"><?= $item['title'] ?></span>
                        <div class="tricolor_line mb-3"></div>
                    </li>
                <?php else: ?>
                    <?php 
                        // Logik 'Active' class
                        $active_class = '';
                        if (isset($item['active_on']) && in_array($current_controller, $item['active_on'])) {
                            $active_class = 'active';
                        }
                    ?>
                    <li class="menu-item <?= $active_class ?>">
                        <?= $this->Html->link(
                            '<i class="menu-icon ' . $item['icon'] . '"></i> ' . 
                            __($item['title']) . 
                            (isset($item['badge']) && $item['badge'] > 0 ? ' <span class="badge text-bg-warning">' . $item['badge'] . '</span>' : ''),
                            $item['link'],
                            ['class' => 'menu-link', 'escape' => false]
                        ) ?>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>