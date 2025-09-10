

<?php $__env->startSection('title', 'Facilities'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Our Facilities</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <?php if($facility->image_path): ?>
                    <img src="<?php echo e(asset('storage/' . $facility->image_path)); ?>" alt="<?php echo e($facility->name); ?>" class="w-full h-48 object-cover rounded mb-4">
                <?php endif; ?>
                <h3 class="text-xl font-semibold"><?php echo e($facility->name); ?></h3>
                <p class="text-gray-600"><?php echo e($facility->description); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/facilities/index.blade.php ENDPATH**/ ?>