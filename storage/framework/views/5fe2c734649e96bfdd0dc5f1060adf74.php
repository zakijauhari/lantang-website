<?php if (isset($component)) { $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.public','data' => ['title' => 'Halaman Tidak Ditemukan — LANTANG.COM','metaDescription' => 'Halaman yang Anda cari tidak ditemukan di Lantang.com.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Halaman Tidak Ditemukan — LANTANG.COM','meta-description' => 'Halaman yang Anda cari tidak ditemukan di Lantang.com.']); ?>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">404</p>
            <h1 class="page-title">Halaman tidak ditemukan</h1>
            <p class="page-lead">Halaman yang Anda cari tidak tersedia, sudah dipindahkan, atau tautannya tidak tepat.</p>
            <div class="page-hero-meta">
                <a class="btn-primary" href="<?php echo e(route('home')); ?>">Kembali ke beranda</a>
            </div>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container">
            <div class="empty-state">
                <p class="eyebrow">Bantuan</p>
                <h2 class="section-title section-title-sm">Coba langkah berikut</h2>
                <p class="section-lead">Periksa kembali alamat halaman, gunakan pencarian, atau buka rubrik yang tersedia.</p>
                <div class="hero-actions">
                    <a class="btn-secondary" href="<?php echo e(route('search')); ?>">Buka pencarian</a>
                    <a class="btn-secondary" href="<?php echo e(route('contact')); ?>">Hubungi redaksi</a>
                </div>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $attributes = $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $component = $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
<?php /**PATH D:\program\lantang\resources\views\errors/404.blade.php ENDPATH**/ ?>