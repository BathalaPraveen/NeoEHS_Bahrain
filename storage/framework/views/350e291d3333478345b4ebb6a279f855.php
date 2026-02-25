<?php $__env->startSection('title', 'Safety Meeting'); ?>
<?php $__env->startSection('pageurl', admin_url('meeting/list')); ?>
<?php $__env->startSection('content'); ?>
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
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting</li>
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting List</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Meeting</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Edit Meeting</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('meeting/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonBack::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $attributes = $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $component = $__componentOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="meetingAdd" novalidate method="POST"
                                    action="<?php echo e(admin_url('meeting/update')); ?>" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Reporter Name</label>
                                                        <input type="text" readonly name="report_name" id='report_name'
                                                            class="form-control" value="<?php echo e($username); ?>">
                                                    </div>
                                                    <input type="hidden" id="user_id" name="user_id"
                                                        value="<?php echo e($user_id); ?>">
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Designation</label>
                                                        <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                            class="form-control" value="<?php echo e(getDesignationname($MeetingData->designation)); ?>">
                                                        <input type="hidden" id="designation_id" name="designation_id"
                                                            value="<?php echo e($user->designation_id); ?>">
                                                    </div>
                                                </div>
                                                <input type="hidden" name="meeting_id" id="meeting_id"
                                                    value="<?php echo e($MeetingData->meeting_id); ?>">

                                                <input type="hidden" name="unique_id"
                                                    value="<?php echo e($MeetingData->meeting_unique_id); ?>">

                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Created Date and Time</label>
                                                        <input type="text" readonly name="reported_date"
                                                            id='reported_date' class="form-control"
                                                            value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                    </div>
                                                </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Operating Management Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                        <select name="cont_company" id="cont_company"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                <?php if($MeetingData->company_id == $list->id): ?> selected
                                                                <?php endif; ?>>
                                                                <?php echo e($list->company_name); ?>

                                                            </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                        <select name="cont_location" id="cont_location"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                        </select>
                                                        <span class="text-danger cont_location_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                        <select name="cont_unit" id="cont_unit"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                        </select>
                                                        <span class="text-danger cont_unit_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                        <select name="cont_dept" id="cont_dept"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                        </select>
                                                        <span class="text-danger cont_dept_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Meeting Details</h5>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Title of the Meeting</label>
                                                        <input type="text" name="meeting_title" id='meeting_title'
                                                            class="form-control" placeholder="Enter Title of Meeting"
                                                            value="<?php echo e($MeetingData->meeting_title); ?>">
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Start Date</label>
                                                        <input type="date" name="start_date"
                                                            class="form-control start_date"
                                                            value="<?php echo e($MeetingData->sdate); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">End Date</label>
                                                        <input type="date" name="end_date" class="form-control end_date"
                                                            value="<?php echo e($MeetingData->edate); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input clockpicker"
                                                        data-autoclose="true">
                                                        <label class="form-label require">Start Time</label>
                                                        <input type="text" name="start_time" id="start_time"
                                                            class="form-control"
                                                            value="<?php echo e($MeetingData->meetingstarttime); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <div class="form-group form-input clockpicker"
                                                        data-autoclose="true">
                                                        <label class="form-label require">End Time</label>
                                                        <input type="text" name="end_time" id="end_time"
                                                            class="form-control"
                                                            value="<?php echo e($MeetingData->meetingendtime); ?>">
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Meeting Agenda</label>
                                                        <textarea name="meet_agenda" id="meet_agenda"
                                                            class="form-control"><?php echo e($MeetingData->meeting_agenda); ?></textarea>
                                                    </div>
                                                </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Employee Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                        <select name="department[]" id="department"
                                                            class="form-control select2" multiple
                                                            style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_dept')); ?>

                                                            </option>
                                                            <!-- Add your dynamic options here -->
                                                        </select>
                                                        <span class="text-danger department_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Employee</label>
                                                        <select name="employee[]" id="employee"
                                                            class="form-control select2" multiple
                                                            style="width: 100%">
                                                            <option value=""><?php echo e(__('common.select_dept')); ?>

                                                            </option>
                                                            <!-- Add your dynamic options here -->
                                                        </select>
                                                        <span class="text-danger employee_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript" nonce="projectcab">
    CKEDITOR.replace('meet_agenda', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor']
                }
            ]
        });
        $('.clockpicker').clockpicker({
            autoclose: true,
            donetext: 'Done',
            afterDone: function() {
                $('#meetingAdd').validate().element('#start_time');
                $('#meetingAdd').validate().element('#end_time');
            }
        });

        $(document).ready(function() {

            var today = new Date().toISOString().split('T')[0];
            $('.start_date, .end_date').attr('min', today);
            $(document).on('change', '.start_date', function() {
                var startDate = $(this).val();
                $('.end_date').attr('min', startDate);
            });

            $.validator.addMethod("greaterThanStartTime", function(value, element) {
                var startTime = $('#start_time').val();
                if (!startTime || !value) return true;

                var startParts = startTime.split(':');
                var endParts = value.split(':');

                var startDate = new Date(0, 0, 0, parseInt(startParts[0]), parseInt(startParts[1]));
                var endDate = new Date(0, 0, 0, parseInt(endParts[0]), parseInt(endParts[1]));

                return endDate > startDate;
            }, "End Time must be greater than Start Time");

            $('#meetingAdd').validate({
                ignore: [],
                rules: {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    meeting_title: {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength:3,

                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    start_time: {
                        required: true
                    },
                    end_time: {
                        required: true,
                        greaterThanStartTime: true
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                    meet_agenda: {
                        required: function() {
                            const data = CKEDITOR.instances['meet_agenda'].getData();
                            const plainText = $('<div>').html(data).text().trim();
                            return plainText.length === 0;
                        },
                        minlength: 5,
                        maxlength: 600
                    }
                },
                messages: {
                    cont_company: {
                        required: "Company is required"
                    },
                    cont_unit: {
                        required: "Unit is required"
                    },
                    cont_location: {
                        required: "Location is required"
                    },
                    cont_dept: {
                        required: "Department is required"
                    },
                    meeting_title: {
                        required: "Title of the Meeting is required",
                        minlength: "Minimum 3 characters required",
                    },
                    start_date: {
                        required: "Start date is required"
                    },
                    end_date: {
                        required: "End date is required"
                    },
                    start_time: {
                        required: "Start time is required"
                    },
                    end_time: {
                        required: "End time is required"
                    },
                    "employee[]": {
                        required: "Employee is required"
                    },
                    "department[]": {
                        required: "Department is required"
                    },
                    meet_agenda: {
                        required: "Meeting Agenda is required",
                        minlength: "Minimum 5 characters required",
                        maxlength: "Maximum 600 characters allowed"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    if (element.attr('name') === 'meet_agenda') {
                        error.insertAfter($('#meet_agenda').closest('.form-input').find('.cke'))
                            .addClass('text-danger');
                    } else {
                        error.addClass('invalid-feedback');
                        element.closest('.form-input').append(error);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    for (let instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance]
                            .updateElement();
                    }

                    if (!$('#meetingAdd').valid()) {
                        return false;
                    }

                    form.submit();
                }
            });
            CKEDITOR.instances['meet_agenda'].on('change', function() {
                $('#meet_agenda').valid();
            });
            CKEDITOR.instances['meet_agenda'].on('blur', function() {
                $('#meet_agenda').valid();
            });
            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one equipment is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });

            $(document).ready(function() {
                var initialCompanyId = $('#cont_company').val();
                var preselectedLocationId = "<?php echo e(encryptId($MeetingData->location_id) ?? '0'); ?>";
                var preselectedUnitId = "<?php echo e(encryptId($MeetingData->plant_id) ?? '0'); ?>";
                var preselectedDepartmentId = "<?php echo e(encryptId($MeetingData->department) ?? '0'); ?>";
                var decryptedDepartments = <?php echo json_encode($decryptedDepartments, 15, 512) ?>;
                if (initialCompanyId) {
                    fetchLocations(initialCompanyId, preselectedLocationId, function() {
                        var cont_location = preselectedLocationId;
                        fetchUnits(cont_location, preselectedUnitId, function() {
                            var cont_unit = preselectedUnitId;

                            fetchDepartments(cont_unit, preselectedDepartmentId);
                            getmultidept(cont_unit);
                        });
                    });
                }
                $('#cont_company').on('change', function() {
                    var cont_company = $(this).val();
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    $('#department').empty().append('<option value="">Select Department</option>');
                    $('#employee').empty().append('<option value="">Select Employee</option>');

                    if (cont_company) {
                        fetchLocations(cont_company, preselectedLocationId, function() {
                            $('#cont_location').trigger('change');
                        });
                    }
                });
                $('#cont_location').on('change', function() {
                    var cont_location = $(this).val();
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    $('#department').empty().append('<option value="">Select Department</option>');
                    $('#employee').empty().append('<option value="">Select Employee</option>');
                    if (cont_location) {
                        fetchUnits(cont_location, preselectedUnitId, function() {
                            $('#cont_unit').trigger('change');
                        });
                    }
                });
                $('#cont_unit').on('change', function() {
                    var cont_unit = $(this).val();
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    $('#department').empty().append('<option value="">Select Department</option>');
                    $('#employee').empty().append('<option value="">Select Employee</option>');
                    if (cont_unit) {
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                        getmultidept(cont_unit);
                    }
                });
                $('#department').on('change', function() {
                    var selectedDeptIds = $(this).val();
                    getEmployee(selectedDeptIds);
                });
                function getEmployee(deptIds) {
                    $.ajax({
                        type: 'GET',
                        url: "<?php echo e(route('meeting.getmultemp')); ?>",
                        data: {
                            'empIds[]': deptIds,
                            _token: '<?php echo e(csrf_token()); ?>'
                        },
                        success: function(response) {
                            var selectedEmployees = <?php echo json_encode($selectedEmployee, 15, 512) ?>;
                            var $employeeSelect = $('#employee');
                            $employeeSelect.empty();

                            $.each(response.result, function(index, employee) {
                                var isSelected = selectedEmployees.includes(employee.user_id.toString());
                                $employeeSelect.append($('<option>', {
                                    value: employee.user_id,
                                    text: employee.emp_name,
                                    selected: isSelected
                                }));
                            });

                            $employeeSelect.trigger('change');
                        },
                        error: function() {
                            console.log("Error fetching employee list");
                        }
                    });
                }
                function getmultidept(cont_unit) {
                    if (cont_unit) {
                        $.ajax({
                            url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + cont_unit + "/0",
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var selectedDepartments = <?php echo json_encode($decryptedDepartments, 15, 512) ?>;
                                console.log('Preselected Departments:', selectedDepartments);

                                var $department = $('#department').empty();
                                $.each(data, function(index, dept) {
                                    var isSelected = selectedDepartments.includes(dept.id.toString());
                                    $department.append($('<option>', {
                                        value: dept.id,
                                        text: dept.name,
                                        selected: isSelected
                                    }));
                                });
                                $department.trigger('change');
                            },
                            error: function() {
                                alert('Error fetching departments. Please try again.');
                            }
                        });
                    } else {
                        $('#department').empty().append('<option value="">Select Department</option>').trigger('change');
                    }
                }
                function fetchLocations(cont_company, preselectedLocationId, callback) {
                    if (cont_company) {
                        $.ajax({
                            url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' + preselectedLocationId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_location').empty().append('<option value="">Select Location</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedLocationId) ? 'selected' : '';
                                    $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                                });
                                $('#cont_location').val(preselectedLocationId).trigger('change');
                                if (callback) callback();
                                $('#cont_location').append('<option value="">Select Location</option>');
                            }
                        });
                    } else {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                    }
                }
                function fetchUnits(cont_location, preselectedUnitId, callback) {
                    if (cont_location) {
                        $.ajax({
                            url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' + preselectedUnitId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedUnitId) ? 'selected' : '';
                                    $('#cont_unit').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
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
                            url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + cont_unit + '/' + preselectedDepartmentId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                                $.each(data, function(key, value) {
                                    var selected = (value.id == preselectedDepartmentId) ? 'selected' : '';
                                    $('#cont_dept').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                                });
                                if (callback) callback();
                            }
                        });
                    } else {
                        $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    }
                }
            });
        });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\safety_meeting\edit.blade.php ENDPATH**/ ?>