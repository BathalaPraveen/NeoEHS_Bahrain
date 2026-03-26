<style>
    .custom-add-btn {
        background-color: #4b65fb;
        color: #ffffff;
        padding: 8px 16px;
    }

    .custom-add-btn:hover {
        background-color: #9ea3ea !important;
        color: #ffffff;
    }
</style>


<a href="{{ $href }}">
    <button href="{{ $href }}"  class="btn custom-add-btn {{ $class }}">{{ __('common.add') }}</button>
</a>
