<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['categories' => []]));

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

foreach (array_filter((['categories' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-wordmark"><svg class="brand-logo" viewBox="0 0 32 32" aria-hidden="true"><rect class="logo-bg" width="32" height="32" rx="9"/><circle class="logo-dot" cx="11.5" cy="16" r="4.6"/><path class="logo-arc" d="M18.5 10.5a8 8 0 0 1 0 11"/><path class="logo-arc logo-arc-2" d="M23.5 7.2a13 13 0 0 1 0 17.6"/></svg><span>Lantang<span class="brand-dot">.</span><span class="brand-com">com</span></span></div>
                <p class="footer-tagline"><?php echo e(config('site.tagline')); ?></p>
                <p class="footer-about">Portal berita digital yang mengutamakan kejelasan fakta, konteks yang utuh, dan keberanian bertanya demi kepentingan publik.</p>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Rubrik</h2>
                <ul class="footer-list">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $catSlug = is_array($category) ? $category['slug'] : $category->slug; $catName = is_array($category) ? $category['name'] : $category->name; ?>
                        <li><a class="footer-link" href="<?php echo e(route('category.show', $catSlug)); ?>"><?php echo e($catName); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Perusahaan</h2>
                <ul class="footer-list">
                    <li><a class="footer-link" href="<?php echo e(route('about')); ?>">Tentang Kami</a></li>
                    <li><a class="footer-link" href="<?php echo e(route('contact')); ?>">Kontak</a></li>
                    <li><a class="footer-link" href="<?php echo e(route('search')); ?>">Pencarian</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Redaksi</h2>
                <ul class="footer-list footer-list-plain">
                    <li><span class="footer-muted">Email:</span> <?php echo e(config('site.contact_email')); ?></li>
                    <li><span class="footer-muted">Kontak:</span> +62 811 0000 000</li>
                    <li><span class="footer-muted">Alamat:</span> Jakarta, Indonesia</li>
                </ul>
                <p class="footer-note">Untuk informasi lebih lanjut, silakan hubungi redaksi.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">&copy; <?php echo e(date('Y')); ?> <?php echo e(config('site.name')); ?>. <?php echo e(config('site.tagline')); ?>.</p>
            <p class="footer-copy footer-copy-muted">Portal berita digital Indonesia.</p>
        </div>
    </div>
</footer>
<?php /**PATH D:\program\lantang\resources\views/components/site/footer.blade.php ENDPATH**/ ?>