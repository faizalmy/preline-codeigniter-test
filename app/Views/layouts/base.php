<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CodeIgniter + Preline UI' ?></title>

    <!-- Tailwind CSS -->
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <?= $this->renderSection('content') ?>

    <!-- Preline UI JavaScript -->
    <script src="<?= base_url('js/preline.js') ?>"></script>
    <script>
        // Initialize Preline components
        document.addEventListener('DOMContentLoaded', function() {
            if (window.HSStaticMethods) {
                window.HSStaticMethods.autoInit();
            }
        });
    </script>
</body>
</html>
