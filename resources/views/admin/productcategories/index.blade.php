@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Product Categories</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/productcategories'); }}">Product Categories</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a href="{{ url('gdppa/productcategories/create'); }}">Add New</a>
                    </div>
                    <!-- <div class="orange_hollow_btn">
                        <a onclick="patientsFilters()">Filter</a>
                    </div> -->
                    <!-- <div class="blue_filled_btn">
                        <a href="#">My Activities</a>
                    </div> -->
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    {{-- @include('admin.productcategories.filter') --}}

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
                        <div class="title">Categories Data</div>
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
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($result)){
                               $i=1;
                               foreach ($result as $row){
                                    if($row->parent_id==0){
                            ?>
                                        <tr>
                                            <td>{{ $row->category }}</td>
                                            <td>@if($row->status=='s_act') Active @else Inactive @endif </td>
                                            <td>{{ $row->created_by }} <br> {{ $row->created_at }}</td>
                                            <td>{{ $row->updated_by }} <br> {{ $row->updated_at }}</td>
                                            <td class="action">
                                                <a href="{{ url('gdppa/productcategories/edit/'.$row->id) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                <span class="checkbox">
                                                    <input name="dataID" class="styled" type="checkbox" value="{{ $row->id }}">
                                                    <label for="checkbox1"></label>
                                                </span>
                                            </td>
                                        </tr>
                            <?php
                                        foreach($result as $row_subcategories){
                                            if($row->id==$row_subcategories->parent_id){
                            ?>

                                                <tr>
                                                    <td>{{ $row->category }} <span style="font-size:10px;">>></span> {{ $row_subcategories->category }} </td>
                                                    <td>@if($row->status=='s_act') Active @else Inactive @endif </td>
                                                    <td>{{ $row_subcategories->created_by }} <br> {{ $row_subcategories->created_at }}</td>
                                                    <td>{{ $row_subcategories->updated_by }} <br> {{ $row_subcategories->updated_at }}</td>
                                                    <td class="action">
                                                        <a href="{{ url('gdppa/productcategories/edit/'.$row_subcategories->id) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                        <span class="checkbox">
                                                            <input name="dataID" class="styled" type="checkbox" value="{{ $row_subcategories->id }}">
                                                            <label for="checkbox1"></label>
                                                        </span>
                                                    </td>
                                                </tr>
                            <?php
                                            }
                                        }
                                    }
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
                url: '<?php echo URL::to('/'); ?>/gdppa/productcategories/delete',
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