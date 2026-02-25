<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/zabuto-calendar/css/zabuto_calendar.min.css')); ?>">
<style>
    .nav-icon {
        font-size: 20px;
        color: black;
    }

    .nav-icon:hover {
        color: #555;
    }

    table.lightgrey-weekends tbody td:nth-child(n+6) {
        background-color: #f3f3f3;
    }

    .event-green {
        background-color: green !important;
        color: white !important;
        cursor: pointer;
    }

    .no-data {
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        font-size: 18px;
        font-weight: bold;
        color: red;
    }

    #event-details {
        height: 300px;
    }

    .list-group-item {
        height: 200px;
        padding: 10px;
    }

    .tooltip-inner {
        background-color: white !important;
        color: black !important;
        font-weight: bold;
        border: 1px solid black;
        font-size: 14px;
        padding: 8px 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        text-align: left;
    }

    .tooltip.bs-tooltip-top .arrow::before,
    .tooltip.bs-tooltip-bottom .arrow::before,
    .tooltip.bs-tooltip-left .arrow::before,
    .tooltip.bs-tooltip-right .arrow::before {
        border-color: white !important;
    }
</style>

<div class="container mt-4">
    <div id="demo-calendar-styled"></div>
</div>

<div class="container mt-3 responsive">
    <div id="event-details" class="border p-3 responsive" style="max-height: 400px; overflow: auto;">
        <h5 class="fw-bold text-center text-black">Event Details <span id="event-date"></span></h5>
        <ul id="contractor-list" class="list-group">
            <li class="list-group-item text-center text-muted" style="border: 1px solid black;">No data available</li>
        </ul>
    </div>
</div>


<script>
    $(document).ready(function() {
        const calendarData = <?php echo $events; ?>;
        let currentlyShownDate = null;

        if (!calendarData || calendarData.length === 0) {
            $("#demo-calendar-styled").html(
                "<div class='no-data text-center text-danger fw-bold'>No Data Found</div>");
            $("#event-details").hide(); // Hide the right-side event panel
            return;
        }



        $("#event-details").show();
        $("#contractor-list").html(`
                       <li class="list-group-item" style="height: 150px;">
                            <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                <span class="fw-bold">No data available</span>
                            </div>
                        </li>

                    `);

        $("#demo-calendar-styled").zabuto_calendar({
            data: calendarData,
            header_format: '[year] [month]',
            week_starts: 'sunday',
            show_days: true,
            today_markup: '<span class="badge bg-primary">[day]</span>',
            navigation_markup: {
                prev: '<i class="fas fa-chevron-left nav-icon"></i>',
                next: '<i class="fas fa-chevron-right nav-icon"></i>'
            },
            action: function() {
                const date = $("#" + this.id).data("date");
                if (date) {
                    if (currentlyShownDate === date) {
                        // Reset to default message
                        $("#event-details").show();
                        $("#contractor-list").html(`
                       <li class="list-group-item" style="height: 150px;">
                        <div class="d-flex justify-content-center align-items-center h-100 w-100">
                            <span class="fw-bold">No data available</span>
                        </div>
                    </li>

                    `);
                        $("#event-date").text('');
                        currentlyShownDate = null;
                    } else {
                        showContractorDetails(date);
                        currentlyShownDate = date;
                    }
                }
            }
        });

        function showContractorDetails(date) {
            const matched = calendarData.find(e => e.date === date);

            if (matched && matched.contractors && matched.contractors.length > 0) {
                $("#event-date").text(`(${date})`);

                const listHTML = matched.contractors.map(item => `
                <li class="list-group-item mt-4 " style="border: 1px solid black;">
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Contractor PIC:</div>
                        <div class="col-sm-8">${item.contractor_pic}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Contractor Email:</div>
                        <div class="col-sm-8">${item.contractor_pic_email}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Company:</div>
                        <div class="col-sm-8">${item.company_name}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Contractor ID:</div>
                        <div class="col-sm-8">${item.contractor_id}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Business Unit:</div>
                        <div class="col-sm-8">${item.business_unit}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Line:</div>
                        <div class="col-sm-8">${item.line_id}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-bold">Type:</div>
                        <div class="col-sm-8">${item.type_id}</div>
                    </div>
                </li>
            `).join('');

                $("#contractor-list").html(listHTML);
                $("#event-details").show();
            } else {
                $("#contractor-list").html(`
                       <li class="list-group-item" style="height: 150px;">
                <div class="d-flex justify-content-center align-items-center h-100 w-100">
                    <span class="fw-bold">No data available</span>
                </div>
            </li>

                    `);
                $("#event-date").text(`(${date})`);
                $("#event-details").show();
            }
        }
    });
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\dashboard_chart\monthwiseContractorPic.blade.php ENDPATH**/ ?>