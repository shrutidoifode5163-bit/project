<?php
/**
 * Simple Bottom Navigation Bar
 *
 * Designed for mobile / Android WebView layout as well as desktop browsers.
 */

$current = $activePage ?? 'dashboard';

$navItems = [
    [
        'key' => 'dashboard',
        'label' => 'Home',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"></path></svg>',
    ],
    [
        'key' => 'message',
        'label' => 'Message',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>',
    ],
    [
        'key' => 'url',
        'label' => 'URL',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>',
    ],
    [
        'key' => 'offer',
        'label' => 'Offer',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>',
    ],
    [
        'key' => 'about',
        'label' => 'About',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>',
    ],
];
?>
<nav class="bottom-nav" aria-label="Main Navigation">
    <div class="bottom-nav-inner">
        <?php foreach ($navItems as $item): ?>
            <?php $isActive = ($current === $item['key']); ?>
            <a
                href="<?php echo e(page_url($item['key'])); ?>"
                class="nav-item<?php echo $isActive ? ' active' : ''; ?>"
                <?php echo $isActive ? 'aria-current="page"' : ''; ?>
            >
                <span class="nav-icon" aria-hidden="true"><?php echo $item['icon']; ?></span>
                <span class="nav-label"><?php echo e($item['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
