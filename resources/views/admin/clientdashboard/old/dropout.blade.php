@extends('admin.layout.master')

@section('content')


<div class="row">
    <div class="col-lg-12">
        <div class="page-header my_style">
            <div class="left_section">
                <h1 class="">Dropout Patients</h1>
                <ul class="breadcrumb">
                    <li><a>Home</a></li>
                    <li><a>Dashboard</a></li>
                </ul>    
            </div>
            
            <div class="right_section">
                <div class="dropdown_btn">
                    <select id="YearDrpdwn">
                        <?php for($year=2023; $year>=2022; $year--){ ?>
                        <option value="<?php echo $year; ?>" <?php if($request_year==$year){ echo 'selected'; } ?>><?php echo $year; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>                    
    </div>
    <!-- /.col-lg-12 -->
</div>


<div class="row">
        <div class="second_row">

            <div class="col-sm-12">
                <div class="my_panel overview_box">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Overview</div>
                                <div class="sub_title">Dropout Patients</div>
                            </div>
                            
                        </div>
                        <!-- <div class="right_section">
                            <div class="month_year">
                                <a class="active">Month</a>
                                <a>Year</a>
                            </div>
                        </div> -->
                    </div>
                    <div class="lower_sec">
                        <!------------------------CHART------------------------------>
                        <div class="chart_box">
                            <!-- <img src="admin/assets/images/chart.jpg"> -->
                            <div id="DropoutPatientsAnimatedBarChart" class="bcBar"></div>
                        </div>
                        <!------------------------CHART------------------------------>
                    </div>
                </div>
            </div>
            <div class="clr"></div>

        </div>
        <!-- second_row end -->
</div>            
<!-- /.row -->




<script>
    var chart;

    $(function() {
      initDropoutPatientsChart();
    });

    initDropoutPatientsChart = function() {
      var data = getData_DropoutPatients();
      chart = $('#DropoutPatientsAnimatedBarChart').animatedBarChart({
         data: data,
         show_legend: true,
         legend: {
            position: LegendPosition.bottom
        },
         params: {
            group_name: 'group_name',
            name: 'month',
            value: 'count'
         },
         bars: {
            hover_name_text: 'Month',
            hover_value_text: 'Count'
         },
         number_format: {
            format: ',.0f'
         },
         x_grid_lines: true
      });
    }
    getData_DropoutPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }


   $(document).ready(function(){

        $("#YearDrpdwn").on('change', function(){
            var year = $(this).val();
            window.location.href = "<?php echo URL::to('/'); ?>/gdppa/clientdashboard/dropout/?year="+year;
        })

    })

</script>


@endsection