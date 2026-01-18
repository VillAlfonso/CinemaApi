

<?php $__env->startSection('content'); ?>
<div class="container">

    <h2 class="mb-4">➕ Add New Movie</h2>

    <form method="POST" action="<?php echo e(route('movies.web.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Movie Title</label>
            <input class="form-control" name="title" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input class="form-control" name="genre" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Director</label>
            <input class="form-control" name="director" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Release Date</label>
            <input class="form-control" type="date" name="release_date" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Duration (minutes)</label>
            <input class="form-control" type="number" name="duration_minutes" required min="1">
        </div>

        <div class="mb-3">
            <label class="form-label">Rating (0 - 5)</label>
            <input class="form-control" type="number" step="0.1" max="5" min="0" name="rating">
        </div>

        <div class="mb-3">
            <label class="form-label">Showtimes (comma separated)</label>
            <input class="form-control" name="showtimes" placeholder="14:00, 17:00, 20:00">
        </div>

        <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description"></textarea>
</div>


<div class="mb-3">
    <label class="form-label">Status</label>
    <select class="form-control" name="is_active">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
</div>


        <button class="btn btn-success">Save Movie</button>
        <a href="<?php echo e(route('movies.index')); ?>" class="btn btn-secondary">Cancel</a>

    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cinema-api\resources\views/movies/create.blade.php ENDPATH**/ ?>