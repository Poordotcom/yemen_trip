<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'ar'; ?>" dir="<?php echo get_dir(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('app_name'); ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af', // Blue 800
                        secondary: '#f59e0b', // Amber 500
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <?php include __DIR__ . '/../partials/navbar.php'; ?>

        <div class="flex flex-1">
            <!-- Sidebar (Only if logged in) -->
            <?php if (auth()): ?>
                <?php include __DIR__ . '/../partials/sidebar.php'; ?>
            <?php endif; ?>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>

                <?php echo $content ?? ''; ?>
            </main>
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t p-4 text-center text-gray-500 text-sm">
            &copy; <?php echo date('Y'); ?> <?php echo __('app_name'); ?>. All rights reserved.
        </footer>
    </div>

</body>

</html>