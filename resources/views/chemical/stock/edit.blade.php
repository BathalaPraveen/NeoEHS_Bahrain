@extends('admin.layouts.layout')
@section('title', ' Saftey Equipment Add')
@section('pageurl', admin_url('chemical/stock'))
@section('content')
<style>
    .invalid-input {
        border: 1px solid red;
    }

    span#useeafterfix\[\]-error {
        padding: 86px;
    }

    .btn-info {
        border-radius: 7px;
        color: white;
        background-color: rgb(10, 108, 255);
    }

    .btn-info:hover {
        color: white;
        background-color: rgb(10, 108, 255);
    }

    .btn-info:focus {
        color: white;
        background-color: rgb(10, 108, 255);
    }
</style>
 <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Chemical Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('chemical/stock') }}"
                                    class="">Chemical List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chemical Stock Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Edit Chemical Stock</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('chemical/stock') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                    <div class="card">
                        <div class="card-body">
                            <div class="basic-form">
                                <form method="POST" id="safetppeadd" action="{{ admin_url('chemical/stock/update') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div>
                                            <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                <label for="" class="fw-bold p-2 bg-primary"
                                                    style="color:white; font-size:18px;"
                                                    id="card-header-box">Basic Details</label>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Stock ID</label>
                                                        <input type="text" readonly name="stock_id" id='stock_id'
                                                            class="form-control" value="{{ $stockData->unique_id }}"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Stock Reported By</label>
                                                        <input type="text" name="DES_NAME" id='DES_NAME'
                                                            class="form-control" value="{{ $username }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Stock Reported Date</label>
                                                        <input type="text" readonly name="reported_date"
                                                            id='reported_date' class="form-control"
                                                            value="{{ Displaydatetimeformat($currentDateTime) }}"
                                                            disabled>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                <label for="" class="fw-bold p-2 bg-primary"
                                                    style="color:white; font-size:18px;"
                                                    id="card-header-box">Operating Management Details</label>
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.company_name')
                                                            }}</label>
                                                        <select name="cont_company" id="cont_company"
                                                            class=" form-control select2" style="width: 100%"
                                                            disabled>
                                                            <option value="">{{ __('common.select_comp') }}</option>
                                                            @foreach ($companyList as $list)
                                                            <option value="{{ encryptId($list->id) }}"
                                                                @if($selectedcompany==$list->id) selected
                                                                @endif>
                                                                {{ $list->company_name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.loc_name')
                                                            }}</label>
                                                        <select name="cont_location" id="cont_location"
                                                            class=" form-control select2" style="width: 100%"
                                                            disabled>
                                                            <option value="">{{ __('common.select_loc') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_location_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.unit_name')
                                                            }}</label>
                                                        <select name="cont_unit" id="cont_unit"
                                                            class=" form-control select2" style="width: 100%"
                                                            disabled>
                                                            <option value="">{{ __('common.select_unit') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_unit_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.dept_name')
                                                            }}</label>
                                                        <select name="cont_dept" id="cont_dept"
                                                            class=" form-control select2" style="width: 100%"
                                                            disabled>
                                                            <option value="">{{ __('common.select_dept') }}</option>
                                                        </select>
                                                        <span class="text-danger cont_dept_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <input type="hidden" name=stock_id value="{{ $stockautoid }}">
                                                <input type="hidden" name=supplier_id value="{{ $selectedSupplier }}">
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                <label for="" class="fw-bold p-2 bg-primary"
                                                    style="color:white; font-size:18px;"
                                                    id="card-header-box">Supplier Details
                                                </label>
                                                <div class="d-flex justify-content-center">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Supplier Name</label>
                                                            <select name="supplier" id="supplier"
                                                                class="form-control select2" style="width: 100%"
                                                                disabled>
                                                                <option value="">Select Supplier Name</option>
                                                                @foreach ($supplier as $key => $value)
                                                                <option value="{{ $value->id }}" {{ $value->id ==
                                                                    $selectedSupplier ? 'selected' : '' }}>
                                                                    {{ $value->company_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 border rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                <label for="" class="fw-bold p-2 bg-primary"
                                                    style="color:white; font-size:18px;"
                                                    id="card-header-box">
                                                    Chemical Item List
                                                    <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                        <i class="fa fa-plus-square"> Add More</i>
                                                    </span>
                                                </label>
                                                @foreach ($chemDetails as $index => $item)
                                                <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box"
                                                    data-id="{{ $item->id }}">
                                                    <button type="button"
                                                        class="btn btn-sm btn-danger position-absolute delete-stock"
                                                        style="top: 10px; right: 10px;">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    <div class="row ">
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Category</label>
                                                                <select name="category[{{ $index + 1 }}]"
                                                                    class="form-control select2 cat_id"
                                                                    style="width: 100%">
                                                                    <option value="">Select Category</option>
                                                                    @foreach ($category as $cat)
                                                                    <option value="{{ $cat->id }}" {{ $cat->id ==
                                                                        $item->fk_cat_id ? 'selected' : '' }}>
                                                                        {{ $cat->category }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger cont_company_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">SubCategory</label>
                                                                <select name="subcategory[{{ $index + 1 }}]"
                                                                    class="form-control select2 subcat"
                                                                    style="width: 100%"
                                                                    data-selected="{{ $item->fk_subcat_id }}">
                                                                    <option value="">Select SubCategory
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Chemical</label>
                                                                <select name="chemical[{{ $index + 1 }}]"
                                                                    class="form-control select2 chem"
                                                                    style="width: 100%"
                                                                    data-selected="{{ $item->fk_chem_id }}">
                                                                    <option value="">Select Chemical
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mt-2">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">Quantity(Liters)</label>
                                                                <input type="number" name="quantity[{{ $index + 1 }}]"
                                                                    class="form-control" placeholder="Enter Quantity"
                                                                    min="1" step="1"
                                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                                                                    onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'"
                                                                    value="{{ $item->total_quantity }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mt-2">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Purchase
                                                                    Date</label>
                                                                <input type="date"
                                                                    name="purchase_date[{{ $index + 1 }}]"
                                                                    class="form-control purchase-date"
                                                                    value="{{ $item->purchase_date }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mt-2">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Expiry
                                                                    Date</label>
                                                                <input type="date" name="expiry_date[{{ $index + 1 }}]"
                                                                    class="form-control expiry-date"
                                                                    value="{{ $item->expiry_date }}">
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="chem_detail_id[{{ $index + 1 }}]"
                                                            value="{{ $item->id }}">
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            <div class="submit-button" style="text-align:center;">
                                                <x-button-submit class="submit" attr_sub="1"></x-button-submit>

                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
@stop
@push('script')
<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        $(document).ready(function() {
            $('.select2').select2();
            $('.addmoreform').each(function() {
                var row = $(this);
                var catId = row.find('.cat_id').val();
                var subcatId = row.find('.subcat').data('selected');
                var chemId = row.find('.chem').data('selected');

                if (catId) {
                    getSubcategoryData(catId, row.find('.subcat'), function() {
                        if (subcatId) {
                            row.find('.subcat').val(subcatId).trigger('change');
                            getEquipmentData(subcatId, row.find('.chem'), function() {
                                if (chemId) {
                                    row.find('.chem').val(chemId).trigger('change');
                                }
                            });
                        }
                    });
                }
            });

            $(document).on('change', '.cat_id', function() {
                var catId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var subcategoryDropdown = row.find('.subcat');
                var chemicalDropdown = row.find('.chem');

                subcategoryDropdown.empty().append('<option value="">Select Subcategory</option>');
                chemicalDropdown.empty().append('<option value="">Select Chemical</option>');

                if (catId) {
                    getSubcategoryData(catId, subcategoryDropdown);
                }
            });

            function getSubcategoryData(catId, subcategoryDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/stock/getsub') }}",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        subcategoryDropdown.empty().append(
                            '<option value="">Select Subcategory</option>');
                        $.each(data, function(index, item) {
                            subcategoryDropdown.append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }

            $(document).on('change', '.subcat', function() {
                var subcatId = $(this).val();
                var row = $(this).closest('.addmoreform');
                var chemicalDropdown = row.find('.chem');

                chemicalDropdown.empty().append('<option value="">Select Equipment</option>');

                if (subcatId) {
                    getEquipmentData(subcatId, chemicalDropdown);
                }
            });

            function getEquipmentData(subcatId, chemicalDropdown, callback) {
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('chemical/stock/getchem') }}",
                    data: {
                        subcatId: subcatId
                    },
                    success: function(data) {
                        chemicalDropdown.empty().append('<option value="">Select Equipment</option>');
                        $.each(data, function(index, item) {
                            chemicalDropdown.append($('<option>', {
                                value: item.id,
                                text: item.chemical
                            }));
                        });
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error occurred: ", status, error);
                    }
                });
            }

            $(document).on('submit', '#safetppeadd', function(e) {
                e.preventDefault();
            });

            $('#safetppeadd').validate({
                rules: {
                    'category[1]': {
                        required: true,
                    },
                    'subcategory[1]': {
                        required: true,
                    },
                    'chemical[1]': {
                        required: true,
                    },
                    'quantity[1]': {
                        required: true,
                    },
                    'purchase_date[1]': {
                        required: true,
                    },
                    'expiry_date[1]': {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true

                    },
                    supplier: {
                        required: true

                    }
                },
                messages: {
                    'category[1]': {
                        required: "Category is required",

                    },
                    'subcategory[1]': {
                        required: "SubCategory is required",

                    },
                    'quantity[1]': {
                        required: "Quantity is required",

                    },
                    'chemical[1]': {
                        required: "Equipment is required",

                    },
                    'purchase_date[1]': {
                        required: "Purchase is required",

                    },
                    'expiry_date[1]': {
                        required: "Expiry is required",

                    },
                    cont_unit: {
                        required: "Unit is required"
                    },
                    supplier: {
                        required: "Supplier is required"
                    },
                    cont_location: {
                        required: "Location is required"
                    },
                    cont_dept: {
                        required: "Departmnet is required"

                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });

            var rowCount = $('.addmoreform').length;

            $('.addMorcerti').click(function() {
                rowCount++;
                let inputGroup = `
             <div class="position-relative border p-3 mb-3 rounded addmoreform stock-box"data-id="">
            <button type="button"
                class="btn btn-sm btn-danger position-absolute delete-stock"
                style="top: 10px; right: 10px;">
                <i class="fa fa-trash "></i>
            </button>
            <div class="row ">
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require">Category</label>
                        <select name="category[${rowCount}]"
                            class="form-control select2 cat_id"
                            style="width: 100%">
                            <option value="">Select Category</option>
                            @foreach ($category as $key => $value)
                                <option value="{{ $value->id }}">
                                    {{ $value->category }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                 <input type="hidden"
                name="eq_detail_id[${rowCount}]" >
                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require"> SubCategory</label>
                        <select name="subcategory[${rowCount}]"
                            class="form-control select2 subcat"
                            style="width: 100%">
                            <option value="">Select SubCategory</option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group form-input">
                        <label class="form-label require "> Chemical </label>
                        <select name="chemical[${rowCount}]"
                            class="form-control select2 chem"
                            style="width: 100%">
                            <option value="">Select Chemical</option>

                        </select>
                        <span class="text-danger cont_company_error"
                            style="font-size: 12px;"></span>
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Quantity(Liters)</label>
                        <input type="number" name="quantity[${rowCount}]"
                            class="form-control"
                            placeholder=" Enter Quantity" min="1"
                            step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '');"
                            onkeydown="return event.key !== 'e' && event.key !== '-' && event.key !== '.'">
                    </div>
                </div>

                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Purchase Date
                        </label>
                        <input type="date" name ="purchase_date[${rowCount}]"
                             class="form-control purchase-date">
                    </div>
                </div>
                <div class="col-md-4 mt-2">
                    <div class="form-group form-input">
                        <label class="form-label require">Expiry Date</label>
                        <input type="date"
                            name="expiry_date[${rowCount}]" class="form-control expiry-date">
                    </div>
                </div>
            </div>

        </div>
            `;
                $('#stock-section').append(inputGroup);
                $('.select2').select2();
                $(`[name="category[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Category is required"
                    }
                });
                $(`[name="subcategory[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Subcategory is required"
                    }
                });
                $(`[name="chemical[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Equipment is required"
                    }
                });
                $(`[name="quantity[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Quantity is required"
                    }
                });
                $(`[name="purchase_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Purchase date is required"
                    }
                });
                $(`[name="expiry_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "Expiry date is required"
                    }
                });
            });

            $(document).on('click', '.delete-stock', function() {
                let equipBoxes = $('.stock-box:visible');

                if (equipBoxes.length > 1) {
                    let box = $(this).closest('.stock-box');
                    let equipId = box.data('id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to delete this Stock?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (equipId) {
                                $.ajax({
                                    url: "{{ admin_url('chemical/delete') }}",
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        id: equipId
                                    },
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            box.remove();
                                            renumberInputs();
                                        } else {
                                            Swal.fire('Error',
                                                'Unable to delete chemical.',
                                                'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Error', 'Server error occurred.',
                                            'error');
                                    }
                                });
                            } else {
                                box.remove();
                                renumberInputs();
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'At least one Chemical is required.',
                        confirmButtonColor: '#d33'
                    });
                }
            });

        });
        $(document).ready(function() {
            $(document).on('change', '.purchase-date', function() {
                var purchaseDate = $(this).val();
                var expiryInput = $(this).closest('.form-group').parent().next().find('.expiry-date');
                expiryInput.attr('min', purchaseDate);
            });
        });

        $(document).ready(function() {
            $(document).on('click', '.delete-chemical', function() {
                if ($('.chem_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one chemical is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.chem_box').remove();
                }
            });
        });

        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($selectedlocation) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($selectedplant) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($selecteddepartment) ?? '0' }}";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                    });
                });
            }
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                fetchLocations(cont_company, preselectedLocationId, function() {
                    $('#cont_location').trigger('change');
                });
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                fetchUnits(cont_location, preselectedUnitId, function() {
                    $('#cont_unit').trigger('change');
                });
            });
            $('#cont_unit').on('change', function() {
                var cont_unit = $(this).val();
                fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                    $('#cont_dept').trigger('change');
                });
            });
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' + preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);

                            $('#cont_location').empty().append('<option value="">Select Location</option>');
                            $.each(data, function (key, value) {
                                console.log("Comparing:", value.id, "with", preselectedLocationId);
                                var selected = (String(value.id).trim() === String(preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger('change');
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                }
            }
            function fetchUnits(cont_location, preselectedUnitId, callback) {
                if (cont_location) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                    '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                }
            }
            function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                if (cont_unit) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedDepartmentId) ?
                                    'selected' : '';
                                $('#cont_dept').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
        });
</script>
@endpush
