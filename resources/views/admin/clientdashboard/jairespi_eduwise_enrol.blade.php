@extends('admin.layout.master_clientdashboard')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Jairespi Educator Wise Enrolments</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/clientdashboard/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/clientdashboard/jairespi_eduwise_enrol'); }}">Jairespi Educator Wise Enrolments</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="orange_hollow_btn">
                        <a id="filter_option">Filter</a>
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

    @include('admin.clientdashboard.filter')

    @include('admin.clientdashboard.export')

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
                        <div class="title">Enrolments</div>
                        <div class="sub_title"> </div>
                    </div>
                    <div class="right_section">
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-2">ME Code</th>
                                <th class="col-sm-2">Name</th>
                                <th class="col-sm-2">Registrations</th>
                                <th class="col-sm-2">Enrolments</th>
                            </tr>
                            <?php 
                            // if(!empty($result)){
                            //    $i=1;
                            //    foreach ($result as $row){
                            ?>
                            <tr>
                                <td>JE20001</td>
                                <td>Atif Khan</td>
                                <td>100</td>
                                <td>80</td>
                            </tr>
                            <tr>
                                <td>JE20002</td>
                                <td>Ketan Yedre</td>
                                <td>100</td>
                                <td>80</td>
                            </tr>
                            <?php
                            //     $i++;
                            //    }
                            // }else{
                            ?>
                                <!-- <tr>
                                    <td colspan="9" class="no_records"> No records </td>
                                </tr> -->
                            <?php
                            // }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

@endsection            