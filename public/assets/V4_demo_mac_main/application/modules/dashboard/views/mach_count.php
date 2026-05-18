<div class="card">
    <div class="card-header">
        
        <h3 class="card-title">MACHINERY REPORT - LOCATION BASED </h3>
    </div>
    <div class="card-body">
       <div class="pie" style="height: 460px;box-shadow: rgb(0 0 0 / 56%) 0px 22px 70px 4px;">
                                <div id="locmeeting" style="width: 100%;height: 100%;"></div> 

              </div>

    </div>
</div>

<style>
    #chartdiv {
        width: 100%;
        height: 500px;
    }
  


</style>

 <script src="<?php echo LAYOUT_PLUG_PATH; ?>Flot/jquery.flot.js"></script>
  <script src="<?php echo LAYOUT_PLUG_PATH; ?>Flot/jquery.flot.pie.js"></script>



<script>

function labelFormatter(label, series) {
        return "<div style='font-size:8pt; text-align:center; padding:2px; color:white;'>" + label + "<br/>" + Math.round(series.percent) + "%</div>";

    }

   var data = <?php echo $meetres; ?>;
   //alert(JSON.stringify(data));

        var options = {
            series: {
               pie: {
            show: true,
            innerRadius: 0.5,
            tilt: 0.5,

           label: {
                show: true,
                radius: 3/4,
                formatter: labelFormatter,
                background: { 
                    opacity: 0.5,
                    color: '#000'
                }
            },

            combine: {
                color: '#999',
                threshold: 0.1
            }
        }
            },
            legend: {
                show: false
            },
            grid: {clickable: true}
        };
        $.plot($("#locmeeting"), data, options);

       // $("#locmeeting").bind("plotclick", function (event, pos, item) {
            //alert(item.series);
            //console.log(JSON.stringify(item.series.url))
       // });

        $('#locmeeting').bind("plotclick", function(event,pos,obj) {
  window.location.replace(data[obj.seriesIndex].url);
});
</script>

