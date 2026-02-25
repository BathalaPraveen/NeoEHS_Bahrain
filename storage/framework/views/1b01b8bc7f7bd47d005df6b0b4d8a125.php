<div id="legalRegisterCarAgingStatusWise"></div>

<style>
    #legalRegisterCarAgingStatusWise {
        width: 100%;
        height: 450px;
        position: relative;
    }

    .no-data {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 18px;
        font-weight: bold;
        color: #dc3545;
        text-align: center;
    }
</style>

<?php
    $status_map = collect([
        '1 Week' => encryptId(ONE_WEEK),
        '2 Weeks' => encryptId(TWO_WEEK),
        '1 Month' => encryptId(ONE_MONTH),
        '3 Months' => encryptId(THREE_MONTH),
        'More than 3 Months' => encryptId(MORE_THAN_3_MONTH),
    ])->mapWithKeys(function ($val, $key) {
        return [strtolower(trim($key)) => $val];
    });
?>

<script src="<?php echo e(asset('assets/plugins/funnel-js/js/d3-min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/plugins/funnel-js/js/d3-funnel.min.js')); ?>"></script>

<script>
    (function() {
        const agingLabels = <?php echo json_encode(array_keys($action_status)); ?>;
        const agingData = <?php echo json_encode(array_values($action_status)); ?>;
        const baseRedirectUrl = <?php echo json_encode($url, 15, 512) ?>;
        const encryptedStatusMap = <?php echo json_encode($status_map, 15, 512) ?>;

        if (agingData.every(val => val === 0)) {
            document.getElementById("legalRegisterCarAgingStatusWise").innerHTML =
                "<div class='no-data'>No Data Available</div>";
            return;
        }

        const funnelData = agingLabels.map((label, index) => {
            return {
                label: `${label} : ${agingData[index]}`,
                value: agingData[index]
            };
        }).reverse();

        const getInspectionAging = () => {
            return {
                chart: {
                    width: document.getElementById("legalRegisterCarAgingStatusWise").clientWidth,
                    height: 400,
                    bottomWidth: 0.3
                },
                block: {
                    dynamicHeight: false,
                    fill: {
                        scale: d3.scaleOrdinal().range([
                            '#F44F5E', '#E55A89', '#D863B1', '#CA6CD8', '#B57BED'
                        ])
                    },
                    highlight: true
                },
                label: {
                    fontSize: '16px',
                    color: '#ffffff',
                    format: '{l}'
                },
                events: {
                    click: {
                        block: function(d, i) {
                            const reversedLabels = agingLabels.slice().reverse();

                            const label = reversedLabels[i.index];

                            if (label) {
                                const normalizedLabel = label.toLowerCase().trim();
                                const encrypted = encryptedStatusMap[normalizedLabel];
                                if (encrypted) {
                                    redirectchartUrl('legal_car_aging_status', encrypted, baseRedirectUrl);
                                }
                            } else {
                                console.error("Label not found at index:", i.index);
                            }
                        }
                    }
                }
            };
        };



        const chart = new D3Funnel("#legalRegisterCarAgingStatusWise");
        chart.draw(funnelData, getInspectionAging());

        window.addEventListener('resize', () => {
            chart.draw(funnelData, getInspectionAging());
        });
    })();
</script>
<?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\dashboard_chart\legal_register_car_aging_status.blade.php ENDPATH**/ ?>