<nav class="bg-white shadow-md z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo url('home'); ?>" class="text-2xl font-bold text-primary">
                        <?php echo __('app_name'); ?>
                    </a>
                </div>
            </div>
            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                <!-- Language Switcher -->
                <div class="relative">
                    <?php $current_lang = $_SESSION['lang'] ?? 'ar'; ?>
                    <a href="index.php?lang=<?php echo $current_lang === 'ar' ? 'en' : 'ar'; ?>" class="text-gray-600 hover:text-gray-900">
                        <?php echo $current_lang === 'ar' ? 'English' : 'العربية'; ?>
                    </a>
                </div>

                <?php if (auth()): ?>
                    <div class="relative ml-3">
                        <div class="flex items-center">
                            <span class="text-gray-700 mx-2"><?php echo $_SESSION['name']; ?></span>
                            <a href="<?php echo url('logout'); ?>" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                <?php echo __('logout'); ?>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo url('login'); ?>" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        <?php echo __('login'); ?>
                    </a>
                    <a href="<?php echo url('register'); ?>" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                        <?php echo __('register'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>