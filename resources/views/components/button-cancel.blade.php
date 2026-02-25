<style>
    .custom-cancel-btn {
        background-color: #4b65fb;
        color: #ffffff;
    }

    .custom-cancel-btn:hover {
        background-color: #9ea3ea !important;
        color: #ffffff;
    }
</style>


<a href="{{ $href }}">
    <button type="button" class="btn custom-cancel-btn">{{ __('common.cancel') }}</button>
</a>
