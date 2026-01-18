

<?php $__env->startSection('content'); ?>
<div class="container">

    <h2 class="mb-4">🎬 Movie Management Dashboard</h2>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <form method="GET" class="row mb-4 g-2">

        <div class="col-md-3">
            <input type="text" name="search" placeholder="Search title, genre, director..." class="form-control" value="<?php echo e(request('search')); ?>">
        </div>

        <div class="col-md-2">
            <select name="genre" class="form-control">
                <option value="">All Genres</option>
                <?php $__currentLoopData = $genres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g); ?>" <?php echo e(request('genre') == $g ? 'selected' : ''); ?>><?php echo e($g); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="col-md-2">
            <select name="active" class="form-control">
                <option value="">Active Status</option>
                <option value="1" <?php echo e(request('active')==="1" ? 'selected':''); ?>>Active</option>
                <option value="0" <?php echo e(request('active')==="0" ? 'selected':''); ?>>Inactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="sort" class="form-control">
                <option value="">Sort By</option>
                <option value="release_date">Release Date</option>
                <option value="rating">Rating</option>
                <option value="duration_minutes">Duration</option>
            </select>
        </div>

        <div class="col-md-1">
            <button class="btn btn-primary w-100">Go</button>
        </div>

    </form>

    <div class="d-flex justify-content-between mb-3">
        <a href="<?php echo e(route('movies.create')); ?>" class="btn btn-success">➕ Add New Movie</a>
        <a href="<?php echo e(route('movies.trash')); ?>" class="btn btn-secondary">🗑️ Trash Bin</a>
    </div>

    
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th>Title</th>
                <th>Genre</th>
                <th>Rating</th>
                <th>Release Date</th>
                <th>Showtimes</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $movies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="text-center">
                    <td><?php echo e($movie->title); ?></td>
                    <td><?php echo e($movie->genre); ?></td>
                    <td><?php echo e($movie->rating); ?></td>
                    <td><?php echo e($movie->release_date); ?></td>
                    <td>
                        <?php $__currentLoopData = explode(',', $movie->showtimes); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge bg-info text-dark"><?php echo e(trim($time)); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('movies.edit',$movie->id)); ?>" class="btn btn-warning btn-sm">Edit</a>

                        <form method="POST" action="<?php echo e(route('movies.destroy',$movie->id)); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</button>
                        </form>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center">No movies found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <div class="d-flex justify-content-center mt-3">
        <?php echo e($movies->links()); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cinema-api\resources\views/movies/index.blade.php ENDPATH**/ ?>