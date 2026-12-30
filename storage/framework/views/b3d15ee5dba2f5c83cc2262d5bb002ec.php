<?php $__env->startSection('title', 'Equipment records'); ?>

<?php $__env->startSection('content'); ?>
    <div class="section-heading records-title-row"><div><p class="eyebrow">REGISTER · <?php echo e($records->total()); ?> TOTAL</p><h1>Equipment records</h1><p class="page-subtitle">Review calibration history and keep upcoming work on schedule.</p></div><a class="button button-dark" href="<?php echo e(route('records.create')); ?>"><span>＋</span> Add record</a></div>
    <section class="table-panel records-panel">
        <form class="filter-bar" method="GET" action="<?php echo e(route('records.index')); ?>">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search equipment, asset ID, department…" aria-label="Search records"></label>
            <label class="filter-select"><span class="sr-only">Due date filter</span><select name="status"><option value="">All calibration dates</option><option value="due" <?php if(request('status') === 'due'): echo 'selected'; endif; ?>>Due within 30 days</option></select></label>
            <button class="button button-dark filter-button" type="submit">Apply filters</button>
            <?php if(request()->hasAny(['search', 'status'])): ?><a class="clear-filter" href="<?php echo e(route('records.index')); ?>">Clear</a><?php endif; ?>
        </form>
        <?php echo $__env->make('records.table', ['records' => $records], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($records->hasPages()): ?><div class="pagination-wrap"><?php echo e($records->links()); ?></div><?php endif; ?>
    </section>
    <p class="date-note"><span>ⓘ</span> The due filter shows overdue equipment and items due within the next 30 days.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calibration-management-system\resources\views/records/index.blade.php ENDPATH**/ ?>