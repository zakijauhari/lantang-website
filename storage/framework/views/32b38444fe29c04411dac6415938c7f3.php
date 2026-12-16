<?php if (isset($component)) { $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.public','data' => ['title' => $title,'metaDescription' => $metaDescription,'categories' => $categories,'activeCategory' => $activeCategory]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title),'meta-description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($metaDescription),'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($categories),'active-category' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeCategory)]); ?>
    <section class="hero-section">
        <div class="container">
            <?php if($featured): ?>
                <div class="hero-grid">
                    <?php if (isset($component)) { $__componentOriginal6846f8603afb9d3dbc253f5e44857b5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6846f8603afb9d3dbc253f5e44857b5c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.news.featured','data' => ['article' => $featured]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('news.featured'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['article' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($featured)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6846f8603afb9d3dbc253f5e44857b5c)): ?>
<?php $attributes = $__attributesOriginal6846f8603afb9d3dbc253f5e44857b5c; ?>
<?php unset($__attributesOriginal6846f8603afb9d3dbc253f5e44857b5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6846f8603afb9d3dbc253f5e44857b5c)): ?>
<?php $component = $__componentOriginal6846f8603afb9d3dbc253f5e44857b5c; ?>
<?php unset($__componentOriginal6846f8603afb9d3dbc253f5e44857b5c); ?>
<?php endif; ?>

                    <aside class="hero-panel" aria-label="Berita terpopuler">
                        <h2 class="section-title section-title-sm">Paling banyak dibaca</h2>
                        <?php if($popular->count() > 0): ?>
                            <ol class="popular-list">
                                <?php $__currentLoopData = $popular->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="popular-item">
                                        <span class="popular-rank"><?php echo e($index + 1); ?></span>
                                        <div class="popular-body">
                                            <?php if($article->category_slug): ?>
                                                <a class="popular-kicker" href="<?php echo e(route('category.show', $article->category_slug)); ?>"><?php echo e($article->category_name); ?></a>
                                            <?php else: ?>
                                                <span class="popular-kicker"><?php echo e($article->category_name); ?></span>
                                            <?php endif; ?>
                                            <h3 class="popular-title"><a class="news-link" href="<?php echo e(route('article.show', $article->slug)); ?>"><?php echo e($article->title); ?></a></h3>
                                            <p class="popular-meta"><?php echo e($article->date_label); ?></p>
                                        </div>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        <?php else: ?>
                            <p class="sidebar-text">Belum ada data populer.</p>
                        <?php endif; ?>
                    </aside>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h1 class="section-title section-title-sm">Berita utama akan tampil di sini.</h1>
                    <p class="section-lead">Saat artikel dipublikasikan, laporan utama akan muncul otomatis di beranda.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="home-grid">
                <div class="home-main">
                    <div class="section-head section-head-row">
                        <h2 class="section-title">Berita terbaru</h2>
                        <a class="section-link" href="<?php echo e(route('search')); ?>">Jelajahi semua <span aria-hidden="true">&rarr;</span></a>
                    </div>

                    <?php if($latest->count() > 0): ?>
                        <div class="news-grid">
                            <?php $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal81b71ab7624bb59f4b8e0c591cd1d24b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81b71ab7624bb59f4b8e0c591cd1d24b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.news.card','data' => ['article' => $article]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('news.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['article' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($article)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal81b71ab7624bb59f4b8e0c591cd1d24b)): ?>
<?php $attributes = $__attributesOriginal81b71ab7624bb59f4b8e0c591cd1d24b; ?>
<?php unset($__attributesOriginal81b71ab7624bb59f4b8e0c591cd1d24b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal81b71ab7624bb59f4b8e0c591cd1d24b)): ?>
<?php $component = $__componentOriginal81b71ab7624bb59f4b8e0c591cd1d24b; ?>
<?php unset($__componentOriginal81b71ab7624bb59f4b8e0c591cd1d24b); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3 class="section-title section-title-sm">Belum ada berita terbaru untuk ditampilkan.</h3>
                            <p class="section-lead">Artikel yang sudah dipublikasikan akan muncul di bagian ini.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <aside class="home-sidebar" aria-label="Sisi editorial">
                    <div class="sidebar-block sidebar-block-accent">
                        <p class="eyebrow">Catatan redaksi</p>
                        <h2 class="section-title section-title-sm">Jernih bukan berarti ragu.</h2>
                        <p class="sidebar-text">Lantang.com hadir untuk menyampaikan fakta dengan konteks yang utuh, bahasa yang bisa dipahami, dan keberanian untuk tetap bertanya.</p>
                        <a class="text-link" href="<?php echo e(route('about')); ?>">Baca tentang redaksi</a>
                    </div>

                    <div class="sidebar-block">
                        <h2 class="section-title section-title-sm">Pilihan redaksi</h2>
                        <?php if($editorPicks->count() > 0): ?>
                            <div class="pick-list">
                                <?php $__currentLoopData = $editorPicks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <article class="pick-item">
                                        <p class="news-meta">
                                            <span class="news-kicker"><?php echo e($article->category_name); ?></span>
                                        </p>
                                        <h3 class="pick-title"><a class="news-link" href="<?php echo e(route('article.show', $article->slug)); ?>"><?php echo e($article->title); ?></a></h3>
                                        <p class="pick-meta">Oleh <?php echo e($article->author_name); ?></p>
                                    </article>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <p class="sidebar-text">Belum ada artikel pilihan.</p>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <?php if($categoryHighlights->count() > 0): ?>
    <section class="section section-soft">
        <div class="container">
            <div class="section-head section-head-row">
                <h2 class="section-title">Jelajahi rubrik</h2>
                <p class="section-lead">Dari nasional hingga lingkungan, ikuti isu yang paling dekat dengan Anda.</p>
            </div>

            <div class="category-grid">
                <?php $__currentLoopData = $categoryHighlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal2691c4d8b60d106fdeeee5700839881a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2691c4d8b60d106fdeeee5700839881a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.news.category-section','data' => ['category' => $item['category'],'article' => $item['article']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('news.category-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['category' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['category']),'article' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['article'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2691c4d8b60d106fdeeee5700839881a)): ?>
<?php $attributes = $__attributesOriginal2691c4d8b60d106fdeeee5700839881a; ?>
<?php unset($__attributesOriginal2691c4d8b60d106fdeeee5700839881a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2691c4d8b60d106fdeeee5700839881a)): ?>
<?php $component = $__componentOriginal2691c4d8b60d106fdeeee5700839881a; ?>
<?php unset($__componentOriginal2691c4d8b60d106fdeeee5700839881a); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="section">
        <div class="container">
            <div class="newsletter-panel">
                <div>
                    <h2 class="section-title">Dapatkan ringkasan kabar pilihan.</h2>
                    <p class="section-lead">Fitur langganan akan aktif ketika integrasi newsletter siap.</p>
                </div>
                <form class="newsletter-form" action="#" method="get" onsubmit="return false;" aria-label="Form langganan (belum aktif)">
                    <label class="field-label" for="newsletter-email">Alamat email</label>
                    <div class="newsletter-row">
                        <input class="field-input" id="newsletter-email" type="email" name="email" placeholder="nama@email.com" autocomplete="email">
                        <button class="btn-primary" type="button" data-demo-submit="Langganan belum aktif. Fitur ini akan tersedia setelah integrasi newsletter.">Langganan</button>
                    </div>
                    <p class="form-note" data-demo-note aria-live="polite">Fitur langganan belum aktif.</p>
                </form>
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
<?php /**PATH D:\program\lantang\resources\views/pages/home.blade.php ENDPATH**/ ?>