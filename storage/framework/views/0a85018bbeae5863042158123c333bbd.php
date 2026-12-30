<?php $__env->startSection('title', 'Payment receipt'); ?>

<?php $__env->startSection('content'); ?>
    <div class="receipt-toolbar"><a class="back-link" href="<?php echo e(route('admin.payments')); ?>">← Payment register</a><button class="button button-dark no-print" type="button" onclick="window.print()">Print / Save as PDF <span>↗</span></button></div>
    <article class="receipt-sheet">
        <div class="receipt-header"><div class="receipt-brand"><span class="brand-mark">+</span><span><strong>Calibration Office</strong><small>Medical equipment services</small></span></div><div class="receipt-paid"><span class="status-pill status-not-due"><i></i>Payment received</span></div></div>
        <div class="receipt-title"><div><p class="eyebrow">PAYMENT CONFIRMATION</p><h1>Receipt</h1></div><div class="receipt-number"><span>RECEIPT NUMBER</span><strong><?php echo e($record->receipt_number); ?></strong></div></div>
        <div class="receipt-rule"></div>
        <div class="receipt-info-grid"><div><span class="receipt-label">Received from / department</span><strong><?php echo e($record->department); ?></strong><small><?php echo e($record->responsible_technician); ?></small></div><div><span class="receipt-label">Date confirmed</span><strong><?php echo e($record->paid_at?->format('F j, Y')); ?></strong><small><?php echo e($record->paid_at?->format('g:i A')); ?></small></div></div>
        <h2 class="receipt-section-title">Calibration service</h2>
        <div class="receipt-line-item"><div><strong><?php echo e($record->equipment_name); ?></strong><span>Asset / serial: <?php echo e($record->asset_number); ?></span></div><strong>₹<?php echo e(number_format((float) $record->fee_amount, 2)); ?></strong></div>
        <div class="receipt-total"><span>Total received <small>INR</small></span><strong>₹<?php echo e(number_format((float) $record->fee_amount, 2)); ?></strong></div>
        <div class="receipt-footer"><span>Payment was manually confirmed by an administrator.</span><span>Keep this receipt for your records.</span></div>
    </article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calibration-management-system\resources\views/admin/receipt.blade.php ENDPATH**/ ?>