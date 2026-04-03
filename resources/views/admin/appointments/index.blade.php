<?php $userType = Session::get('userType'); ?>

@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Appointments</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/appointments'); }}">Appointments</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    
                    <div class="blue_filled_btn">
                        <a id="export_option">Export</a>
                    </div>
                    
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    @include('admin.appointments.export')
    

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
                        <div class="title">All Appointments</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">Patient UID</th>
                                <th class="col-sm-1">Name</th>
                                <th class="col-sm-1">Mobile</th>
                                <th class="col-sm-2">Email</th>
                                <th class="col-sm-1">Doctor</th>
                                <th class="col-sm-1 center">Appointment</th>
                                <th class="col-sm-1">Created By</th>
                                <th class="col-sm-1">Updated By</th>
                                <th class="col-sm-1 center">Status</th>
                                <th class="col-sm-1 center">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result) && count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td>{{ $row->patient_uid  }}</td>
                                <td>{{ $row->fname }} {{ $row->mname }} {{ $row->lname }}</td>
                                <td>{{ $row->mobile_no }} / {{ $row->mobile_alt_no }}</td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->doctor_name }}</td>
                                <td class="center">{{ $row->appointment_type }} <br><br> {{ $row->appointment_date }} <br> {{ $row->appointment_time }}</td>
                                <td>{{ $row->created_by }} <br> {{ $row->created_at }}</td>
                                <td>{{ $row->updated_by }} <br> {{ $row->updated_at }}</td>
                                <td class="center">
                                    <?php if($row->status=='completed'){
                                        echo '<span class="active">COMPLETED</span>'; 
                                    }else if($row->status=='pending'){
                                        echo '<span class="inactive">PENDING</span>';
                                    }else if($row->status=='rescheduled'){
                                        echo '<span class="completed">RESCHEDULED</span>';
                                    }else if($row->status=='cancelled'){
                                        echo '<span class="cancelled">CANCELLED</span>';
                                    }else{
                                        echo '<span class="pending">UPCOMING</span>';
                                    } ?>
                                </td>
                                <td class="center">
                                    @if($row->status!='completed')
                                        <a href="{{ url('gdppa/appointments/edit/'.$row->id) }}" class="edit_details">Edit Details</a>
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
                <div class="table_pagination">
                    {{ $result->links() }}
                    <div class="clr"></div>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<script type="text/javascript">
$(document).ready(function() {

  $("#delete_records").on('click',(function(e){
    e.preventDefault();

    var dataID = [];
    $.each($("input[name='dataID']:checked"), function(){            
        dataID.push($(this).val());
    });

    if(dataID.length == 0){
        alert('No records are selected');
    }else{
        if (confirm('Are you sure you want to delete these records?')) {
            $.ajax({
                type: "POST",
                url: '<?php echo URL::to('/'); ?>/gdppa/digital/delete',
                data: {"_token":"{{ csrf_token() }}", "dataID":dataID},
                dataType: 'json',
                success: function(response) {
                    window.location.reload(true);
                }
            });
        }
    }
    
    

  }));

});
</script>

@endsection            