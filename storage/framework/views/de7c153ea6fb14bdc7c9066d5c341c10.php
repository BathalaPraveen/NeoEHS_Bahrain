
<style>
    .btn-matching {
        background-color: rgb(83, 107, 245) !important;
        color: white !important;
        border: none;
        transition: background-color 0.3s ease;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 4px;
    }

    .btn-matching:hover {
        /* background-color: #1120f0 !important; */
        background-color: #9ea3ea !important;
        /* Darker blue on hover */
        color: white !important;
    }

    .btn-icon-start i {
        margin-right: 6px;
    }
</style>
<a href="<?php echo e($href); ?>">
<button <?php echo e($attributes->merge(['class' => 'btn btn-matching ms-1 ' . ($class ?? '')])); ?> type="button">
    view stock
</button></a>

<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\components\button-view.blade.php ENDPATH**/ ?>