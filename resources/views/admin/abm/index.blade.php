@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">ABM</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/abm'); }}">ABM</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a href="{{ url('gdppa/abm/create'); }}">Add New</a>
                    </div>
                    <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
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

    @include('admin.abm.filter')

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
                        <div class="title">ABM Data</div>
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
                                <th>Name</th>
                                <th>Address</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Location</th>
                                <th>Manager</th>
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
                                <td>{{ $row->fname }}</td>
                                <td>{{ $row->address }}</td>
                                <td>{{ $row->mobile }}</td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->city }} <br> {{ $row->state }}</td>
                                <td>{{ $row->abm_manager }}</td>
                                <td>{{ $row->created_by }} <br> {{ $row->created_at }}</td>
                                <td>{{ $row->updated_by }} <br> {{ $row->updated_at }}</td>
                                <td class="action">
                                    <a href="{{ url('gdppa/abm/edit/'.$row->id) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                    <span class="checkbox">
                                        <input name="dataID" class="styled" type="checkbox" value="{{ $row->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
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
                url: '<?php echo URL::to('/'); ?>/gdppa/abm/delete',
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