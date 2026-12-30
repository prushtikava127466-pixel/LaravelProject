<div class="table-wrap">
    <table class="records-table">
        <thead><tr><th>Equipment</th><th>Department</th><th>Last calibrated</th><th>Next due</th><th>Status</th><th>Result</th><th class="action-column">Actions</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><div class="equipment-cell"><span class="equipment-icon">✚</span><span><strong><?php echo e($record->equipment_name); ?></strong><small><?php echo e($record->asset_number); ?></small></span></div></td>
                <td><?php echo e($record->department); ?></td>
                <td><?php echo e($record->last_calibration_date->format('M j, Y')); ?></td>
                <td class="due-date"><?php echo e($record->next_due_date->format('M j, Y')); ?></td>
                <td><span class="status-pill status-<?php echo e($record->due_status); ?>"><i></i><?php echo e($record->due_status === 'due-soon' ? 'Due soon' : ucfirst(str_replace('-', ' ', $record->due_status))); ?></span></td>
                <td><span class="result-text result-<?php echo e($record->calibration_result === 'Fail' ? 'fail' : 'pass'); ?>"><?php echo e($record->calibration_result); ?></span></td>
                <td><div class="row-actions"><a href="<?php echo e(route('records.edit', $record)); ?>" aria-label="Edit <?php echo e($record->equipment_name); ?>">Edit</a><form method="POST" action="<?php echo e(route('records.destroy', $record)); ?>" data-confirm="Delete this calibration record? This action cannot be undone."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="link-danger" type="submit">Delete</button></form></div></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if(!isset($compact) || !$compact): ?>
                <tr><td colspan="7" class="table-empty">No records match your search. Try another term or add an equipment record.</td></tr>
            <?php endif; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\laragon\www\calibration-management-system\resources\views/records/table.blade.php ENDPATH**/ ?>