<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['categories' => [], 'activeCategory' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['categories' => [], 'activeCategory' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<header class="site-header" data-site-header>
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span class="topbar-date"><?php echo e(\Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y')); ?></span>
                <span class="topbar-sep" aria-hidden="true"></span>
                <span class="topbar-tagline"><?php echo e(config('site.tagline')); ?></span>
            </div>
            <div class="topbar-right">
                <a class="topbar-link" href="<?php echo e(route('about')); ?>">Tentang</a>
                <a class="topbar-link" href="<?php echo e(route('contact')); ?>">Kontak</a>
            </div>
        </div>
    </div>

    <div class="masthead">
        <div class="container masthead-inner">
            <a class="brand" href="<?php echo e(route('home')); ?>" aria-label="<?php echo e(config('site.name')); ?> beranda">
                <svg class="brand-logo" viewBox="0 0 32 32" aria-hidden="true"><rect class="logo-bg" width="32" height="32" rx="9"/><circle class="logo-dot" cx="11.5" cy="16" r="4.6"/><path class="logo-arc" d="M18.5 10.5a8 8 0 0 1 0 11"/><path class="logo-arc logo-arc-2" d="M23.5 7.2a13 13 0 0 1 0 17.6"/></svg>
                <span class="brand-mark">Lantang<span class="brand-dot">.</span><span class="brand-com">com</span></span>
            </a>

            <div class="masthead-actions">
                <a class="search-trigger" href="<?php echo e(route('search')); ?>" data-search-open aria-label="Cari berita">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="M16.2 16.2L21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <span class="search-trigger-text">Cari berita</span>
                    <kbd class="search-kbd" aria-hidden="true">/</kbd>
                </a>

                <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Ganti tema terang atau gelap">
                    <svg class="icon-moon" width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    <svg class="icon-sun" width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>

                <div class="header-auth">
                    <?php if(auth()->guard()->check()): ?>
                        <div class="header-user" data-user-menu>
                            <button type="button" class="header-user-btn" data-user-menu-toggle aria-expanded="false" aria-haspopup="true">
                                <span class="header-user-avatar" aria-hidden="true"><?php echo e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></span>
                                <span class="header-user-name"><?php echo e(\Illuminate\Support\Str::limit(auth()->user()->name, 18, '')); ?></span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div class="header-user-menu" data-user-menu-panel>
                                <a href="<?php echo e(route('reader.account')); ?>">Profil</a>
                                <a href="<?php echo e(route('reader.bookmarks')); ?>">Bookmark</a>
                                <a href="<?php echo e(route('reader.reading-history')); ?>">Riwayat Bacaan</a>
                                <a href="<?php echo e(route('reader.comments')); ?>">Komentar</a>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>">Dasbor Redaksi</a>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('reader.logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit">Keluar</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="header-auth-link header-auth-link-primary" href="<?php echo e(route('reader.login')); ?>">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
        <div class="container">
            <ul class="nav-list" data-nav-rail>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') ? 'is-active' : ''); ?>" href="<?php echo e(route('home')); ?>">Beranda</a>
                </li>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $catSlug = is_array($category) ? $category['slug'] : $category->slug; $catName = is_array($category) ? $category['name'] : $category->name; ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e($activeCategory === $catSlug ? 'is-active' : ''); ?>" href="<?php echo e(route('category.show', $catSlug)); ?>"><?php echo e($catName); ?></a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </nav>
</header>
<?php /**PATH D:\program\lantang\resources\views/components/site/header.blade.php ENDPATH**/ ?>