<!doctype html>
<html lang="en" class="scroll-smooth">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?php echo $__env->yieldContent('title', 'FWC26 Admin'); ?></title>
        <script src="<?php echo e(asset('js/tailwindcss.js')); ?>"></script>
        <style>
            body {
                font-family: Verdana, Geneva, sans-serif;
            }
        </style>
    </head>
    <body class="bg-white text-black antialiased text-sm">
        <div class="flex min-h-screen">
            <aside
                class="w-64 border-r border-black p-6 flex flex-col justify-between hidden md:flex"
            >
                <div>
                    <div
                        class="font-bold text-base tracking-widest uppercase mb-10 border-b border-black pb-4"
                    >
                        FWC26 Admin
                    </div>
                    <nav class="space-y-3">
                        <a
                            href="<?php echo e(url('/dashboard')); ?>"
                            class="block uppercase tracking-wider font-bold text-xs hover:underline"
                            >Dashboard</a
                        >
                        <a
                            href="<?php echo e(url('/fixtures')); ?>"
                            class="block uppercase tracking-wider font-bold text-xs hover:underline"
                            >Fixtures</a
                        >

                        <a
                            href="<?php echo e(url('/stadiums')); ?>"
                            class="block uppercase tracking-wider font-bold text-xs hover:underline"
                            >Stadium List</a
                        >
                        <a
                            href="<?php echo e(url('/teams')); ?>"
                            class="block uppercase tracking-wider font-bold text-xs hover:underline"
                            >Teams List</a
                        >
                        <a
                            href="<?php echo e(url('/logout')); ?>"
                            data-testid="logout-trigger"
                            class="block uppercase tracking-wider font-bold text-xs hover:underline"
                            >Logout</a
                        >
                    </nav>
                </div>
            </aside>
            <main class="flex-1 p-6 md:p-10 space-y-16 overflow-y-auto">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </body>
</html>
<?php /**PATH /run/media/ardianzer/Windows11_AtlasOS/Users/Ardinazer/Project/LKSTrainning/FWCTicketSystem/BACKEND/resources/views/admin/layout.blade.php ENDPATH**/ ?>