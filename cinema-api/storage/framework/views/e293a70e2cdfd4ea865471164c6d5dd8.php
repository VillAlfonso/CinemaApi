<!DOCTYPE html>
<html>
<head>
    <title>Cinema App</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('movies.index')); ?>">🎬 Cinema Management</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="<?php echo e(route('movies.index')); ?>" class="nav-link">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('movies.create')); ?>" class="nav-link">Add Movie</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cinema-api\resources\views/layouts/app.blade.php ENDPATH**/ ?>