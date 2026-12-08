<?php $__env->startSection('title', 'Fixtures'); ?>
<?php $__env->startSection('content'); ?>
<section id="fixtures" class="space-y-6 scroll-mt-10">
                    <div
                        class="border-b border-black pb-3 flex justify-between items-end"
                    >
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Fixtures
                        </h2>
                    </div>

                    <div class="overflow-x-auto border border-black">
                        <table
                            data-testid="fixture-table"
                            class="w-full text-left border-collapse"
                        >
                            <thead>
                                <tr
                                    class="border-b border-black bg-stone-50 text-xs uppercase tracking-wider font-bold"
                                >
                                    <th class="p-3 border-r border-black">
                                        Stage
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Match
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Stadium
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Date & Time
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Status
                                    </th>
                                    <th class="p-3 text-center">Tickets</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black">
                                <?php $__currentLoopData = $fixtures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-black/5">
                                    <td class="p-3 border-r border-black">
                                        <span class="border border-black px-1.5 py-0.5 text-xs font-bold font-mono"><?php echo e($f->stage); ?></span>
                                    </td>
                                    <td class="p-3 border-r border-black font-bold">
                                        <?php echo e($f->home->flag); ?> <?php echo e($f->home->code); ?> vs <?php echo e($f->away->code); ?> <?php echo e($f->away->flag); ?>

                                    </td>
                                    <td class="p-3 border-r border-black"><?php echo e($f->stadium); ?></td>
                                    <td class="p-3 border-r border-black"><?php echo e($f->datetime); ?></td>
                                    <td class="p-3 border-r border-black"><?php echo e($f->status); ?></td>
                                    <td class="p-3 text-center font-mono">
                                        <table class="w-full text-left border-collapse">
                                            <thead>
                                                <tr class="border border-black bg-stone-50 text-xs uppercase tracking-wider font-bold">
                                                    <th class="px-1.5 py-1.5 border-r border-black">Section</th>
                                                    <th class="px-1.5 py-1.5 border-r border-black">Remaining / Total</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-black">
                                                <?php $__currentLoopData = $f->tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td class="border bg-white border-black px-1.5 py-0.5"><?php echo e($t->stadiumSection->name); ?></td>
                                                    <td class="border bg-white border-black px-1.5 py-0.5"><?php echo e(number_format($t->remaining_quota)); ?> / <?php echo e(number_format($t->quota)); ?></td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /run/media/ardianzer/Windows11_AtlasOS/Users/Ardinazer/Project/LKSTrainning/FWCTicketSystem/BACKEND/resources/views/admin/fixtures.blade.php ENDPATH**/ ?>