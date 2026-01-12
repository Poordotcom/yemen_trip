<?php ob_start(); ?>

<div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-md">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                <?php echo __('register'); ?>
            </h2>
        </div>
        <form class="mt-8 space-y-6" action="<?php echo url('register'); ?>" method="POST">
            <input type="hidden" name="action" value="register">
            <div class="rounded-md shadow-sm space-y-2">
                <div>
                    <label for="name" class="sr-only">Name</label>
                    <input id="name" name="name" type="text" required class="appearance-none rounded relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" placeholder="Name">
                </div>
                <div>
                    <label for="email-address" class="sr-only"><?php echo __('email'); ?></label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" placeholder="<?php echo __('email'); ?>">
                </div>
                <div>
                    <label for="phone" class="sr-only">Phone</label>
                    <input id="phone" name="phone" type="text" required class="appearance-none rounded relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" placeholder="Phone">
                </div>
                <div>
                    <label for="password" class="sr-only"><?php echo __('password'); ?></label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none rounded relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" placeholder="<?php echo __('password'); ?>">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <?php echo __('register'); ?>
                </button>
            </div>

            <div class="text-center mt-4">
                <a href="<?php echo url('login'); ?>" class="text-sm text-primary hover:text-blue-700">
                    <?php echo __('login'); ?>
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>