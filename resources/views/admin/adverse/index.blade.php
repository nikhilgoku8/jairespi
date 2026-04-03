@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Adverse Events</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/adverse'); }}">Adverse Events</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">                    
                    <div class="purple_hollow_btn">
                        <a href="{{ url('gdppa/adverse/create/'); }}">Add New</a>
                    </div>
                    <div class="blue_filled_btn">
                        <a id="export_option">Export</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    @include('admin.adverse.export')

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
                        <div class="title">Adverse Data</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th class="col-sm-1">Date</th>
                                <th class="col-sm-1">Patient</th>
                                <th class="col-sm-1">Awareness <br>Date</th>
                                <th class="col-sm-1">Reporting <br>Date</th>
                                <th class="col-sm-2">Narrative</th>
                                <th>Doc</th>
                                <th class="col-sm-1 center">Last Reject<br>Reason</th>
                                <th class="col-sm-1 center">Status</th>
                                <th class="col-sm-1">Modified</th>
                                <th class="col-sm-1 action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($result) &&  count($result) > 0){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ date('d-M-Y', strtotime($row->created_at)) }}</td>
                                <td>
                                    <a href="{{ url('gdppa/patients/view/'); }}/{{ $row->patient_id }}" target="_blank"> <strong>{{ $row->patient_uid }}</strong>  <br> {{ $row->fname }} {{ $row->mname }} {{ $row->lname }}</a>
                                </td>
                                <td>{{ date('d-M-Y', strtotime($row->event_awareness_date)) }}</td>
                                <td>{{ date('d-M-Y', strtotime($row->event_reporting_date)) }}</td>
                                <td>{{ $row->event_narrative }}</td>
                                <td><a href="uploads/adverse/{{ $row->pdf_file1 }}" target="_blank">{{ $row->pdf_file1 }}</a></td>
                                <td class="center">{{ $row->reject_reason }}</td>
                                <td class="center">
                                    <?php 
                                    if($row->reject_status=='yes'){
                                        echo '<span class="inactive">Rejected</span>';                                        
                                    }else if($row->approval_status=='no'){
                                        echo '<span class="pending">Pending</span>';
                                    }else if($row->approval_status=='yes'){
                                        echo '<span class="active">Approved</span><br>';
                                        echo date('d-M-Y H:i', strtotime($row->approval_status_date));
                                    }
                                    ?>
                                </td>
                                <td>
                                    {{ $row->created_by }} <br> {{ $row->created_at }}<br><br>
                                    {{ $row->updated_by }} <br> {{ $row->updated_at }}
                                </td>

                                <td class="action">
                                    <span class="checkbox">
                                        <input name="dataID" class="styled" type="checkbox" value="{{ $row->id }}">
                                        <label for="checkbox1"></label>
                                    </span><br>

                                    <a href="{{ url('gdppa/adverse/view/'.$row->id) }}" class="view_details">View</a><br>
                                    <a href="{{ url('gdppa/adverse/edit/'.$row->id) }}" class="edit_details">Edit</a>
                                    
                                </td>
                            </tr>
                            <?php
                                $i++;
                               }
                            }else{
                            ?>
                                <tr>
                                    <td colspan="11" class="no_records"> No records </td>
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
                url: '<?php echo URL::to('/'); ?>/gdppa/adverse/delete',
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