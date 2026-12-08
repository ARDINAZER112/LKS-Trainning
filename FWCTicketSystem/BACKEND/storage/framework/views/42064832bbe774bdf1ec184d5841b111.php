<?php $__env->startSection('title', 'Stadium List'); ?>
<?php $__env->startSection('content'); ?>
<section id="stadiums" class="space-y-6 scroll-mt-10">
                    <div class="border-b border-black pb-3">
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Stadium List
                        </h2>
                    </div>

                    <div
                        data-testid="stadium-list"
                        class="grid grid-cols-1 lg:grid-cols-2 gap-6"
                    >
<?php $__currentLoopData = $stadiums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div
                            data-testid="stadium-item"
                            class="border border-black p-4 space-y-3"
                        >
                            <div
                                class="flex justify-between items-start border-b border-black pb-2"
                            >
                                <div>
                                    <h3
                                        data-testid="stadium-name"
                                        class="font-bold text-base uppercase"
                                    >
                                        <?php echo e($s->name); ?>

                                    </h3>
                                    <p
                                        data-testid="stadium-city"
                                        class="text-xs text-stone-500 uppercase"
                                    >
                                        <?php echo e($s->city); ?>

                                    </p>
                                </div>
                                <div class="text-right">
                                    <p
                                        class="text-xs uppercase text-stone-500 font-bold"
                                    >
                                        Total Cap
                                    </p>
                                    <p
                                        data-testid="stadium-capacity"
                                        class="font-mono font-bold"
                                    >
                                        <?php echo e(number_format($s->capacity)); ?>

                                    </p>
                                </div>
                            </div>
                            <div>
                                <p
                                    class="text-xs uppercase tracking-wider font-bold mb-2"
                                >
                                    Sections Config:
                                </p>
                                <div
                                    class="grid grid-cols-2 gap-2 text-xs font-mono"
                                >
                                    <?php $__currentLoopData = $s->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div
                                        data-testid="stadium-section"
                                        class="border border-dashed border-black p-2 flex justify-between"
                                    >
                                        <span data-testid="stadium-section-name"
                                            ><?php echo e($sec->name); ?></span
                                        >
                                        <strong
                                            data-testid="stadium-section-capacity"
                                            ><?php echo e(number_format($sec->capacity)); ?></strong
                                        >
                                    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /run/media/ardianzer/Windows11_AtlasOS/Users/Ardinazer/Project/LKSTrainning/FWCTicketSystem/BACKEND/resources/views/admin/stadiums.blade.php ENDPATH**/ ?>