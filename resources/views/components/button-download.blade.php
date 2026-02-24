
<style>
    .custom-down-btn {
        background-color: #4b65fb;
        color: #ffffff;
    }

    .custom-down-btn:hover {
        background-color: #9ea3ea !important;
        color: #ffffff;
    }
</style>

<a href="{{ $href }}">
    <button type="button" class="btn custom-down-btn"><span class="btn-icon-start text-secondary"><i
                class="fa fa-download color-secondary"></i>
        </span>{{ __('common.sample_export') }}</button>
</a>
