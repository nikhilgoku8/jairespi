<?php $userType = Session::get('userType'); ?>

@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Appointment Reminder Tasks - @if(!empty($result) && $result->count() > 0){{ date('d M Y', strtotime($result[0]->appointment_date)) }}@endif</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/tasks/appointment-reminders'); }}">Appointment Reminder Tasks</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <!-- <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
                    </div> -->
                    <div class="blue_filled_btn">
                        <a id="export_csv">Export</a>
                    </div>
                    
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    @include('admin.tasks.filter')

    @include('admin.tasks.export')


    <div class="row">
        <div class="fourth_row">
            
            <div class="my_panel">
                
                @if(Session::has('success'))
                    <div class="alert alert-success">{{Session::get('success')}}</div>
                @endif
                @if(Session::has('error'))
                    <div class="alert alert-danger">{{Session::get('error')}}</div>
                @endif


                <div class="upper_sec">
                    <div class="left_section">
                        <div class="title">All Tasks - {{ $result->count() }}</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table class="data_table">
                        <tbody>
                            <tr>
                                <th class="col-sm-1">PATIENT ID</th>
                                <th class="col-sm-2">PATIENT</th>
                                <th class="col-sm-2">MOBILE</th>
                                <th class="col-sm-2">APPOINTMENT TYPE</th>
                                <th class="col-sm-2">APPOINTMENT TIME</th>
                                <!-- <th class="col-sm-1 center">STATUS</th> -->
                                <th class="col-sm-2 center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result) && count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td>{{ $row->p_id }}</td>
                                <td>
                                    <a href="{{ url('gdppa/patients/view/'.$row->p_id) }}" target="_blank">{{ $row->fname }} {{ $row->mname }} {{ $row->lname }}</a>
                                </td>
								<td>{{ $row->mobile_no }} @if(!empty($row->mobile_alt_no)){{ ' / '.$row->mobile_alt_no }} @endif</td>
                                <td>{{ $row->appointment_type }}</td>
                                <td>{{ $row->appointment_time }}</td>
                                <!-- <td class="center">
                                    @if($row->status=='completed')
                                        <span class="active">Completed</span>
                                    @else
                                        @if(strtotime($row->appointment_date) > strtotime(date('d-M-Y')))
                                            <span class="pending">Upcoming</span>
                                        @else
                                            <span class="inactive">Pending</span>
                                        @endif
                                    @endif
                                </td> -->
                                <td class="center">
                                    @if($row->status!='completed')
                                        <a data-appointmentid="{{ $row->appointment_id }}" data-appointmenttype="{{ $row->appointment_type }}" data-patientid="{{ $row->p_id }}" class="mark_completed">Mark Done</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <?php
                                $i++;
                               }
                            }else{
                            ?>
                                <tr>
                                    <td colspan="9" class="no_records"> No records </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                @if(method_exists($result, 'links'))
                <div class="table_pagination">
                    {{ $result->links() }}
                    <div class="clr"></div>
                </div>
                @endif
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<script type="text/javascript">
$(document).ready(function() {

    // $(document).on("click", '.inititeCallBtn', (function(event) { 
    //     $(this).html("Calling...");
    //     var patient_uid = $(this).data('uid');        
    //     $.ajax({
    //         type: "POST",
    //         url: '<?php echo URL::to('/'); ?>/gdppa/tasks/initiateCall',
    //         data: {"_token":"{{ csrf_token() }}", "patient_uid":patient_uid},
    //         dataType: 'json',
    //         success: function(response) {
                
    //         }
    //     });
    // }));

    $(document).on("click", '.mark_completed', (function(event) { 
        // $(this).html("Calling...");
        var patient_id = $(this).data('patientid');
        var appointment_id = $(this).data('appointmentid');
        var appointment_type = $(this).data('appointmenttype');

        if (confirm('Are you sure you want to mark this task Completed?')) {      
            $.ajax({
                type: "POST",
                url: '<?php echo URL::to('/'); ?>/gdppa/tasks/markCompletedAppointmentRemindersTasks',
                data: {"_token":"{{ csrf_token() }}", "appointment_id":appointment_id, "appointment_type":appointment_type, "patient_id":patient_id},
                dataType: 'json',
                success: function(response) {
                    // window.location.reload();
                    var lastTaskId = response.success.lastTaskId;
                    window.location.href='gdppa/tasks/edit-appointment-reminder/'+lastTaskId;
                    // console.log(response.success.lastTaskId);
                },
                error: function(data){
                    window.location.reload();
                }
            });
        }

    }));

});
</script>

<script src="{{ asset('admin/assets/js/export-csv-plugin.js') }}"></script>
<script>
    $('#export_csv').click(function(){
        $.exportCSV(
            [
        this, //Do not change
        '.data_table', //Selected table, Required, Type: string
        6, //All columns number,  Required, Type: number
        ['TASK DATE', 'PATIENT ID', 'PATIENT', 'MOBILE', 'STATUS', 'ACTION'],  //Column names, Required, Type: array
        'pending-tasks-csv', //The download prefix name, Required, Default: 'download', Type: string
        '-', // A date separator in a file, Default: '-', Type: string
        '_', // A time separator in a file, Default: '_', Type: string
        10 // The length of random digits, Default: 6, Type: number
        ]
    );
    })
</script>

@endsection            