<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> · Calibration Office</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?php echo e(route('dashboard')); ?>" aria-label="Calibration Office home">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span><strong>Calibration</strong><small>Equipment office</small></span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">Overview</a>
            <a class="<?php echo e(request()->routeIs('records.*') ? 'active' : ''); ?>" href="<?php echo e(route('records.index')); ?>">Equipment records</a>
        </nav>
        <div class="topbar-meta"><span class="online-dot"></span> Calibration office <span class="meta-divider">/</span> <?php echo e(now()->format('D, M j')); ?></div>
    </header>

    <main class="page-shell">
        <?php if(session('success')): ?>
            <div class="flash-success" role="status"><span class="flash-check">✓</span><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer class="site-footer"><span>Calibration Office</span><span>Medical equipment records · <?php echo e(now()->year); ?></span></footer>
    <script>
        document.querySelectorAll('[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(form.dataset.confirm)) event.preventDefault();
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\calibration-management-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>