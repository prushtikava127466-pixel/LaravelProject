<?php $__env->startSection('title', 'Overview'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero-banner">
        <div class="hero-copy">
            <p class="eyebrow hero-eyebrow">BIOMEDICAL EQUIPMENT · CALIBRATION</p>
            <h1>Equipment confidence,<br>at a glance.</h1>
            <p class="hero-description">Keep every instrument documented, current, and ready for care.</p>
            <a class="button button-light" href="<?php echo e(route('records.create')); ?>"><span>＋</span> Add calibration record</a>
        </div>
        <div class="hero-caption"><span class="caption-line"></span>Calibration &amp; quality control</div>
    </section>

    <div class="section-heading dashboard-heading">
        <div><p class="eyebrow">TODAY’S SNAPSHOT</p><h2>Calibration overview</h2></div>
        <a class="text-link" href="<?php echo e(route('records.index')); ?>">View all records <span>↗</span></a>
    </div>

    <section class="stat-grid" aria-label="Calibration status summary">
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Total equipment</span><span class="stat-symbol">▤</span></div><div class="stat-number"><?php echo e($totalCount); ?></div><div class="stat-note">Tracked in the register</div></article>
        <article class="stat-card stat-overdue"><div class="stat-top"><span class="stat-label">Overdue</span><span class="status-dot"></span></div><div class="stat-number"><?php echo e($overdueCount); ?></div><div class="stat-note">Needs calibration attention</div></article>
        <article class="stat-card stat-soon"><div class="stat-top"><span class="stat-label">Due soon</span><span class="status-dot"></span></div><div class="stat-number"><?php echo e($dueSoonCount); ?></div><div class="stat-note">Due within the next 30 days</div></article>
        <article class="stat-card stat-current"><div class="stat-top"><span class="stat-label">Not due</span><span class="status-dot"></span></div><div class="stat-number"><?php echo e($notDueCount); ?></div><div class="stat-note">On the current schedule</div></article>
    </section>

    <section class="table-panel dashboard-table">
        <div class="panel-heading"><div><p class="eyebrow">PRIORITY LIST</p><h2>Next due for calibration</h2></div><a class="button button-outline" href="<?php echo e(route('records.index', ['status' => 'due'])); ?>">See due records <span>→</span></a></div>
        <?php echo $__env->make('records.table', ['records' => $upcomingRecords, 'compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($upcomingRecords->isEmpty()): ?>
            <div class="empty-state"><span class="empty-icon">✓</span><h3>No calibration records yet</h3><p>Add your first equipment record to start tracking due dates.</p><a class="button button-dark" href="<?php echo e(route('records.create')); ?>">Add a record</a></div>
        <?php endif; ?>
    </section>
    <p class="date-note"><span>ⓘ</span> “Due soon” includes equipment overdue or due within 30 days.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calibration-management-system\resources\views/dashboard.blade.php ENDPATH**/ ?>