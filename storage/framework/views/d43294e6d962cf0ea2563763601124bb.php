<?php $__env->startSection('title', 'Admin sign in'); ?>

<?php $__env->startSection('content'); ?>
    <section class="login-wrap"><div class="login-card"><div class="login-mark">+</div><p class="eyebrow">CALIBRATION OFFICE · ADMIN</p><h1>Administrator sign in</h1><p class="page-subtitle">Sign in to manage records and confirm payments.</p>
        <?php if($errors->any()): ?><div class="login-error" role="alert"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>"><?php echo csrf_field(); ?>
            <div class="field"><label for="email">Email address</label><input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="username" required autofocus></div>
            <div class="field login-password"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
            <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button button-dark login-button" type="submit">Sign in to admin <span>→</span></button>
        </form>
    </div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calibration-management-system\resources\views/admin/login.blade.php ENDPATH**/ ?>