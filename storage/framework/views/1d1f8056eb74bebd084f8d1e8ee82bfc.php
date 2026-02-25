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
<button <?php echo e($attributes->merge(['class' => 'btn btn-matching ms-1 ' . ($class ?? '')])); ?> type="button"
    data-bs-toggle="collapse" data-bs-target="#search" aria-expanded="false" aria-controls="search">
    <span class="btn-icon-start text-secondary">
        <i class="fa fa-filter color-success"></i>
    </span>
    <?php echo e(__('common.filter')); ?>

</button>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\components\button-filter.blade.php ENDPATH**/ ?>