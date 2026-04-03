<?php $userType = Session::get('userType'); ?>

@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Completed Tasks</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/tasks/pending'); }}">Tasks</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <!-- <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
                    </div> -->
                    <div class="blue_filled_btn">
                        <a id="export_option">Export</a>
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
                        <div class="title">All Tasks</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table class="data_table">
                        <tbody>
                            <tr>
                                <th class="col-sm-1">TASK DATE</th>
                                <th class="col-sm-1">ENROL DATE</th>
                                <th class="col-sm-1">PATIENT UID</th>
                                <th class="col-sm-2">PATIENT</th>
                                <th class="col-sm-2">REMARK</th>
                                <th class="col-sm-1 center">STATUS</th>
                                <th class="col-sm-1">Created By</th>
                                <th class="col-sm-1">Updated By</th>
                                <th class="col-sm-1 center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result) && count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td>{{ date('d-M-Y', strtotime($row->task_date)) }}</td>
                                <td>{{ date('d-M-Y', strtotime($row->enrolment_date)) }}</td>
                                <td>{{ $row->patient_uid }}</td>
                                <td>
                                    <a href="{{ url('gdppa/patients/view/'.$row->patient_id) }}" target="_blank">{{ $row->fname }} {{ $row->mname }} {{ $row->lname }}</a><br>
                                    <?php //echo '<span class="pending">'.$row->call_type.'</span>'; ?>
                                </td>
                                <td>{{ $row->remark }}</td>
                                <td>
                                    @if($row->status=='completed')
                                        <span class="active">Completed</span>
                                    @else
                                        @if(strtotime($row->task_date) > strtotime(date('d-M-Y')))
                                            <span class="pending">Upcoming</span>
                                        @else
                                            <span class="inactive">Pending</span>
                                        @endif
                                    @endif
                                </td>
                                <td>{{ $row->created_by }} <br> {{ $row->created_at }}</td>
                                <td>{{ $row->updated_by }} <br> {{ $row->updated_at }}</td>
                                <td class="center">
                                    <!-- @@if($row->status!='completed') -->
                                        <a class="followup_details __inititeCallBtn" data-uid="{{ $row->patient_uid; }}">Call</a>
                                        <a href="{{ url('gdppa/tasks/edit/'.$row->id) }}" class="edit_details">Edit Details</a>
                                    <!-- @@else
                                        -
                                    @@endif -->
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

    $(document).on("click", '.inititeCallBtn', (function(event) { 
        $(this).html("Calling...");
        var patient_uid = $(this).data('uid');        
        $.ajax({
            type: "POST",
            url: '<?php echo URL::to('/'); ?>/gdppa/tasks/initiateCall',
            data: {"_token":"{{ csrf_token() }}", "patient_uid":patient_uid},
            dataType: 'json',
            success: function(response) {
                
            }
        });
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
        9, //All columns number,  Required, Type: number
        ['TASK DATE', 'ENROL DATE', 'PATIENT UID', 'PATIENT', 'REMARK', 'STATUS', 'Created By', 'Updated By ', 'ACTION'],  //Column names, Required, Type: array
        'completed-tasks-csv', //The download prefix name, Required, Default: 'download', Type: string
        '-', // A date separator in a file, Default: '-', Type: string
        '_', // A time separator in a file, Default: '_', Type: string
        10 // The length of random digits, Default: 6, Type: number
        ]
    );
    })
</script>

@endsection            