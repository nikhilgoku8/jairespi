@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Patients</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/patients'); }}">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a href="{{ url('gdppa/patients/create'); }}">Add New</a>
                    </div>
                    <div class="orange_hollow_btn">
                        <a onclick="patientsFilters()">Filter</a>
                    </div>
                    <!-- <div class="blue_filled_btn">
                        <a href="#">My Activities</a>
                    </div> -->
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    {{-- @include('admin.patients.filter') --}}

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
                        <div class="title">Patients Data</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                        <div class="orange_filled_btn">
                            <a id="delete_records">Delete</a>
                        </div>
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">Date</th>
                                <th class="col-sm-1">UID</th>
                                <th>Patient Details</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php 
                            if(!empty($result)){
                               $i=1;
                               foreach ($result as $row){
                            ?>
                            <tr>
                                <td>{{ date('d-M-Y H:i:s', strtotime($row->created_at)) }}</td>
                                <td>{{ $row->uid }}</td>
                                <td>
                                    <strong>Name</strong><br>
                                    {{ $row->fname }} {{ $row->mname }} {{ $row->lname }}<br>
                                    <strong>Guardian Name</strong><br>
                                    {{ $row->guardian_name }}<br>
                                    <strong>DOB</strong>: {{ $row->dob }}<br>

                                    <?php 
                                    $from = new DateTime($row->dob);
                                    $to   = new DateTime('today');
                                    $age = $from->diff($to)->y;
                                    ?>
                                    <strong>Age</strong>: {{ $age }}<br>
                                    <strong>Gender</strong>: {{ $row->gender }}
                                </td>
                                <td><strong>Mobile</strong> : {{ $row->mobile_no }} <br><strong>Alt Mobile</strong> :  {{ $row->mobile_alt_no }} <br> <strong>Email</strong> : {{ $row->email }}</td>
                                <td>
                                    <strong>Communication</strong><br>
                                    {{ $row->comm_address }} <br> {{ $row->city }} <br> {{ $row->state }} {{ $row->comm_pincode }}
                                </td>
                                <td>{{ $row->created_by }} <br> {{ $row->created_at }}</td>
                                <td>{{ $row->updated_by }} <br> {{ $row->updated_at }}</td>
                                <td class="action">

                                    <div><?php if($row->for_approval=='sent' && $row->approval_status=='yes' ){ echo '<span class="active">Approved</span>'; }else{ echo '<span class="inactive">Pending</span>'; } ?></div>
                                    <div>
                                        <a href="{{ url('gdppa/patients/edit/'.$row->id) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                        <span class="checkbox">
                                            <input name="dataID" class="styled" type="checkbox" value="{{ $row->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            <?php
                                $i++;
                               }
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
                url: '<?php echo URL::to('/'); ?>/gdppa/patients/delete',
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