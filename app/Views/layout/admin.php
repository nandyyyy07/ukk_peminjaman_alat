<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Sidebar -->
    <?= $this->include('layout/sidebar') ?>

    <!-- Konten -->
    <div class="ml-64 p-6">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>
