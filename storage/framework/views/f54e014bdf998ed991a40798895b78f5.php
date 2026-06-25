<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login — <?php echo e(filament()->getBrandName()); ?></title>

    <?php echo \Filament\Support\Facades\FilamentAsset::renderStyles() ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body>

    <?php echo e($slot); ?>


    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo \Filament\Support\Facades\FilamentAsset::renderScripts() ?>

</body>

</html>
<?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\components\layouts\auth.blade.php ENDPATH**/ ?>