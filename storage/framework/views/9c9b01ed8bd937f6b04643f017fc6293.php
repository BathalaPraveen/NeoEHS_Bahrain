<style>
    .btn-match {
        background-color: rgb(83, 107, 245) !important;
        color: white !important;
        border: none;
        padding: 8px 16px;
        font-weight: 500;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }

    .btn-match:hover {
        background-color: #9ea3ea !important;
        color: white !important;
    }

    .btn-icon-start i {
        margin-right: 6px;
    }
</style>


<a href="<?php echo e($href); ?>">
    <button type="button" class="btn btn-match">
        <span class="btn-icon-start text-white">
            <i class="fa fa-upload"></i>
        </span>
        <span><?php echo e(__('common.import')); ?></span>
    </button>
</a>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\components\button-import.blade.php ENDPATH**/ ?>