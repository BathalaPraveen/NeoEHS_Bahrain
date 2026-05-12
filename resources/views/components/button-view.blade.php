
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
<a href="{{ $href }}">
<button {{ $attributes->merge(['class' => 'btn btn-matching ms-1 ' . ($class ?? '')]) }} type="button">
       View Stock
</button></a>

