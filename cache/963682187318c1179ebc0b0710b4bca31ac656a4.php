<?php $__env->startSection('title', 'Find Doctors'); ?>

<?php $__env->startSection('content'); ?>
<div style="padding: 32px 48px;">

    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 26px; font-weight: 700; margin-bottom: 4px;">Find a Doctor</h1>
        <p style="color: var(--muted); font-size: 14px;">Browse by specialty or search by name</p>
    </div>

    <form method="GET" action="/categories" style="display:flex; gap: 10px; margin-bottom: 24px;">
        <input class="input" type="text" name="search" placeholder="Search doctors..." value="<?php echo e($search); ?>" style="max-width: 320px;">
        <button class="btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
    </form>

    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 32px;">
        <a href="/categories" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:99px;font-size:13px;border:1px solid <?php echo e($selected === 'all' ? 'var(--blue)' : 'var(--border2)'); ?>;background:<?php echo e($selected === 'all' ? 'rgba(74,158,255,0.12)' : 'transparent'); ?>;color:<?php echo e($selected === 'all' ? 'var(--blue)' : 'var(--muted)'); ?>;text-decoration:none;">
            <i class="fa fa-th"></i> All
        </a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="/categories?category=<?php echo e(urlencode($cat['name'])); ?>" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:99px;font-size:13px;border:1px solid <?php echo e($selected === $cat['name'] ? 'var(--blue)' : 'var(--border2)'); ?>;background:<?php echo e($selected === $cat['name'] ? 'rgba(74,158,255,0.12)' : 'transparent'); ?>;color:<?php echo e($selected === $cat['name'] ? 'var(--blue)' : 'var(--muted)'); ?>;text-decoration:none;">
            <i class="fa <?php echo e($cat['icon'] ?? 'fa-stethoscope'); ?>"></i> <?php echo e($cat['name']); ?>

        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
        <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card" style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div class="avatar-circle" style="width:48px;height:48px;font-size:14px;flex-shrink:0;">
                    <?php echo e(strtoupper(substr($doctor['name'], 4, 2))); ?>

                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:15px;"><?php echo e($doctor['name']); ?></div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;"><?php echo e($doctor['category']); ?></div>
                </div>
                <span class="badge <?php echo e($doctor['available'] ? 'badge-confirmed' : 'badge-cancelled'); ?>">
                    <?php echo e($doctor['available'] ? 'Available' : 'Unavailable'); ?>

                </span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid var(--border);">
                <div style="display:flex;gap:16px;">
                    <span style="font-size:13px;color:var(--muted);"><i class="fa fa-star" style="color:var(--yellow);"></i> <?php echo e($doctor['rating']); ?></span>
                    <span style="font-size:13px;color:var(--muted);">RM <?php echo e($doctor['fee']); ?></span>
                </div>
                <?php if($doctor['available']): ?>
                    <a href="/booking/confirm" class="btn-primary" style="padding:7px 18px;font-size:13px;">Book</a>
                <?php else: ?>
                    <button class="btn-secondary" disabled style="padding:7px 18px;font-size:13px;opacity:0.4;cursor:not-allowed;">Unavailable</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <i class="fa fa-user-doctor"></i>
            <p>No doctors found.</p>
            <a href="/categories" class="btn-primary">Clear filters</a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dada/Documents/University/4th Semester/Collab/Dockbook/views/pages/categories.blade.php ENDPATH**/ ?>