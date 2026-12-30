<?php $__env->startSection('title', 'Payment register'); ?>

<?php $__env->startSection('content'); ?>
    <div class="section-heading records-title-row"><div><p class="eyebrow">ADMINISTRATION · INR</p><h1>Payment register</h1><p class="page-subtitle">Confirm incoming payments and open receipts for paid records.</p></div><a class="button button-outline" href="<?php echo e(route('admin.dashboard')); ?>">← Admin overview</a></div>
    <section class="table-panel records-panel">
        <form class="filter-bar" method="GET" action="<?php echo e(route('admin.payments')); ?>">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search equipment, asset ID, receipt…" aria-label="Search payments"></label>
            <label class="filter-select"><span class="sr-only">Payment status filter</span><select name="status"><option value="">All payments</option><option value="pending" <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>Pending</option><option value="paid" <?php if(request('status') === 'paid'): echo 'selected'; endif; ?>>Paid</option></select></label>
            <button class="button button-dark filter-button" type="submit">Apply filters</button>
            <?php if(request()->hasAny(['search', 'status'])): ?><a class="clear-filter" href="<?php echo e(route('admin.payments')); ?>">Clear</a><?php endif; ?>
        </form>
        <div class="table-wrap"><table class="records-table admin-table"><thead><tr><th>Equipment / asset</th><th>Department</th><th>Calibration fee</th><th>Payment status</th><th>Receipt number</th><th>Action</th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><div class="equipment-cell"><span class="equipment-icon">✚</span><span><strong><?php echo e($record->equipment_name); ?></strong><small><?php echo e($record->asset_number); ?></small></span></div></td><td><?php echo e($record->department); ?></td><td class="due-date">₹<?php echo e(number_format((float) $record->fee_amount, 2)); ?></td><td><span class="status-pill <?php echo e($record->payment_status === 'paid' ? 'status-not-due' : 'status-due-soon'); ?>"><i></i><?php echo e(ucfirst($record->payment_status)); ?></span></td><td><?php echo e($record->receipt_number ?: '—'); ?></td><td><?php if($record->payment_status === 'paid'): ?><a class="row-action-link" href="<?php echo e(route('admin.receipt', $record)); ?>">Open receipt</a><?php else: ?><form method="POST" action="<?php echo e(route('admin.payments.confirm', $record)); ?>" data-confirm="Confirm that ₹<?php echo e(number_format((float) $record->fee_amount, 2)); ?> has been received for <?php echo e($record->asset_number); ?>?"><?php echo csrf_field(); ?><button class="row-action-link" type="submit">Confirm payment</button></form><?php endif; ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="table-empty">No payments match your filter.</td></tr><?php endif; ?>
        </tbody></table></div>
        <?php if($records->hasPages()): ?><div class="pagination-wrap"><?php echo e($records->links()); ?></div><?php endif; ?>
    </section>
    <p class="date-note"><span>ⓘ</span> Confirm payment only after you have verified payment outside this app.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calibration-management-system\resources\views/admin/payments.blade.php ENDPATH**/ ?>