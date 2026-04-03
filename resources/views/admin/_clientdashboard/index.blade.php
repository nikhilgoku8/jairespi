@extends('admin.layout.master')

@section('content')


<div class="row">
    <div class="col-lg-12">
        <div class="page-header my_style">
            <div class="left_section">
                <h1 class="">Client Dashboard</h1>
                <ul class="breadcrumb">
                    <li><a>Home</a></li>
                    <li><a>Dashboard</a></li>
                </ul>    
            </div>
            
            <div class="right_section">
                <div class="dropdown_btn">
                    <select id="enolledPatientsYearDrpdwn">
                        <?php for($year=date('Y'); $year>=2022; $year--){ ?>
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
    
        <div class="first_row">
            <div class="col-sm-4">
                <div class="my_panel box1">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Patients</span></div>
                        <div class="page_links">
                            <a><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total</div>
                            <div class="big_num"><a href="{{ url('gdppa/patients') }}" target="_blank">{{ $total_patients }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Active</div>
                            <div class="big_num"><a href="{{ url('gdppa/patients/activePatients') }}" target="_blank">{{ $patients_active }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Completed</div>
                            <div class="big_num"><a href="{{ url('gdppa/patients/activePatients') }}" target="_blank">{{ $patients_completed }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending Enrolment </div>
                            <div class="big_num"><a href="{{ url('gdppa/patients/registeredPatients') }}" target="_blank">{{ $patients_registered }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Dropout </div>
                            <div class="big_num"><a href="{{ url('gdppa/patients/dropoutPatients') }}" target="_blank">{{ $patients_dropout }}</a></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-sm-4">
                <div class="my_panel box2">
                    <div class="upper_sec">
                        <div class="sub_title"><span>POP</span></div>
                        <div class="page_links">
                            <a><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total POP</div>
                            <div class="big_num"><a href="{{ url('gdppa/pop/all') }}" target="_blank">{{ $total_pop }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">POP Pendings</div>
                            <div class="big_num"><a href="{{ url('gdppa/pop/pending') }}" target="_blank">{{ $total_pop_pending }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Patient with 1 POP</div>
                            <div class="big_num"><a href="{{ url('gdppa/pop/pop_one') }}" target="_blank">{{ $total_pop_one }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Patient with 2 POP</div>
                            <div class="big_num"><a href="{{ url('gdppa/pop/pop_two') }}" target="_blank">{{ $total_pop_two }}</a></div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-sm-4">
                <div class="my_panel box2">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Inventory</span></div>
                        <div class="page_links">
                            <a><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <?php foreach($inventory as $inventory_row){ ?>
                        <div class="num_text">
                            <div class="small_txt">{{ $inventory_row->product_name }}</div>
                            <div class="big_num"><a href="{{ url('gdppa/pop/all') }}" target="_blank">{{ $inventory_row->total_qty }}</a></div>
                        </div>
                        <?php } ?>
                        <div class="num_text">
                            <div class="small_txt">&nbsp;</div>
                            <div class="big_num">&nbsp;</div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">&nbsp;</div>
                            <div class="big_num">&nbsp;</div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">&nbsp;</div>
                            <div class="big_num">&nbsp;</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="my_panel box3">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Orders</span></div>
                        <div class="page_links">
                            <a><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total</div>
                            <div class="big_num"><a href="{{ url('gdppa/orders') }}" target="_blank">{{ $total_orders }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Dispatched</div>
                            <div class="big_num"><a href="{{ url('gdppa/orders/dispatched') }}" target="_blank">{{ $orders_completed }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Delivered</div>
                            <div class="big_num"><a href="{{ url('gdppa/orders/delivered') }}" target="_blank">{{ $orders_delivered }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending</div>
                            <div class="big_num"><a href="{{ url('gdppa/orders/pending') }}" target="_blank">{{ $orders_pending }}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">&nbsp;</div>
                            <div class="big_num">&nbsp;</div>
                        </div>
                        <!-- <div class="num_text">
                            <div class="small_txt">Order 1</div>
                            <div class="big_num"><a href="{{-- url('gdppa/orders/ordered_one') }}" target="_blank">{{ $total_patients_ordered_one --}}</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Order 2</div>
                            <div class="big_num"><a href="{{-- url('gdppa/orders/ordered_two') }}" target="_blank">{{ $total_patients_ordered_two --}}</a></div>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="clr"></div>
        </div>
        <!-- first_row end -->
        
</div>
<!-- /.row -->

<div class="row">
        <div class="second_row">

            <div class="col-sm-12">
                <div class="my_panel overview_box">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Overview</div>
                                <div class="sub_title">Enrolled Patients</div>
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
                            <div id="EnrolledPatientsAnimatedBarChart" class="bcBar"></div>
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


<div class="row">
        <div class="second_row">

            <div class="col-sm-12">
                <div class="my_panel overview_box">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Process Overview</div>
                                <div class="sub_title">Zonewise Enrolment</div>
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
                        <div class="col-sm-4">
                            <!------------------------West Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">West Enrolment</div>
                                <div id="WestZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------West Enrolment CHART------------------------------>
                        </div>
                        <div class="col-sm-4">
                            <!------------------------East Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">East Enrolment</div>
                                <div id="EastZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------East Enrolment CHART------------------------------>
                        </div>
                        <div class="col-sm-4">
                            <!------------------------South 1 Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">South 1 Enrolment</div>
                                <div id="South1ZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------South 1 Enrolment CHART------------------------------>
                        </div>
                        <div class="col-sm-4">
                            <!------------------------South 2 Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">South 2 Enrolment</div>
                                <div id="South2ZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------South 2 Enrolment CHART------------------------------>
                        </div>
                        <div class="col-sm-4">
                            <!------------------------North Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">North Enrolment</div>
                                <div id="NorthZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------North Enrolment CHART------------------------------>
                        </div>
                        <div class="col-sm-4">
                            <!------------------------Central Enrolment CHART------------------------------>
                            <div class="chart_box">
                                <div class="chart_title">Central Enrolment</div>
                                <div id="CentralZoneEnrolmentAnimatedBarChart" class="bcBar"></div>
                            </div>
                            <!------------------------Central Enrolment CHART------------------------------>
                        </div>
                        <div class="clr"></div>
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
      initEnrolledPatientsChart();
      initWestZoneEnrolledPatientsChart();
      initEastZoneEnrolledPatientsChart();
      initSouth1ZoneEnrolledPatientsChart();
      initSouth2ZoneEnrolledPatientsChart();
      initNorthZoneEnrolledPatientsChart();
      initCentralZoneEnrolledPatientsChart();
    });

    initEnrolledPatientsChart = function() {
      var data = getData_EnrolledPatients();
      chart = $('#EnrolledPatientsAnimatedBarChart').animatedBarChart({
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
    getData_EnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['patient_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initWestZoneEnrolledPatientsChart = function() {
      var data = getData_WestZoneEnrolledPatients();
      chart = $('#WestZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_WestZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['west_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initEastZoneEnrolledPatientsChart = function() {
      var data = getData_EastZoneEnrolledPatients();
      chart = $('#EastZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_EastZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['east_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initSouth1ZoneEnrolledPatientsChart = function() {
      var data = getData_South1ZoneEnrolledPatients();
      chart = $('#South1ZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_South1ZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['south1_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initSouth2ZoneEnrolledPatientsChart = function() {
      var data = getData_South2ZoneEnrolledPatients();
      chart = $('#South2ZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_South2ZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['south2_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initNorthZoneEnrolledPatientsChart = function() {
      var data = getData_NorthZoneEnrolledPatients();
      chart = $('#NorthZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_NorthZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['north_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }

    
    initCentralZoneEnrolledPatientsChart = function() {
      var data = getData_CentralZoneEnrolledPatients();
      chart = $('#CentralZoneEnrolmentAnimatedBarChart').animatedBarChart({
         data: data,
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
    getData_CentralZoneEnrolledPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['central_enrolment_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
    }


   $(document).ready(function(){

        $("#enolledPatientsYearDrpdwn").on('change', function(){
            var year = $(this).val();
            window.location.href = "<?php echo URL::to('/'); ?>/gdppa/clientdashboard/?year="+year;
        })

    })

</script>


@endsection