<?php $__env->startSection('title', 'Teams'); ?>
<?php $__env->startSection('content'); ?>
<section id="teams" class="space-y-6 scroll-mt-10 mb-20">
                    <div class="border-b border-black pb-3">
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Teams
                        </h2>
                    </div>

                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4"
                    >
<?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div
                            data-testid="team-item"
                            class="border border-black p-4 flex flex-col items-center justify-center text-center space-y-2"
                        >
                            <span
                                data-testid="team-flag"
                                class="text-3xl"
                                title="<?php echo e($t->name); ?> Flag"
                                ><?php echo e($t->flag); ?></span
                            >
                            <div>
                                <p
                                    data-testid="team-name"
                                    class="font-bold uppercase tracking-tight"
                                >
                                    <?php echo e($t->name); ?>

                                </p>
                                <p
                                    data-testid="team-code"
                                    class="text-xs font-mono text-stone-500"
                                >
                                    <?php echo e($t->code); ?>

                                </p>
                            </div>
                        </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /run/media/ardianzer/Windows11_AtlasOS/Users/Ardinazer/Project/LKSTrainning/FWCTicketSystem/BACKEND/resources/views/admin/teams.blade.php ENDPATH**/ ?>