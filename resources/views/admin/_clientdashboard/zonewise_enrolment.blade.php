@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Zone wise Enrolment</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ url('gdppa/dashboard'); }}">Home</a></li>
                        <li><a href="{{ url('gdppa/abm'); }}">ABM</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="dropdown_btn">
                        <select id="abmwiseEnrolmentYearDrpdwn">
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
    <!-- /.row -->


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
                    <table id="gdtable">
                        <thead>
                            <tr>
                                <th class="col-sm-2 center">Zone</th>
                                <th class="center">Jan</th>
                                <th class="center">Feb</th>
                                <th class="center">Mar</th>
                                <th class="center">Apr</th>
                                <th class="center">May</th>
                                <th class="center">Jun</th>
                                <th class="center">Jul</th>
                                <th class="center">Aug</th>
                                <th class="center">Sep</th>
                                <th class="center">Oct</th>
                                <th class="center">Nov</th>
                                <th class="center">Dec</th>
                                <th class="center">Total</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php
                            if(!empty($result_chart)){
                            ?>
                            <tr>
                                <td class="col-sm-2 center">West</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['west_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <tr>
                                <td class="col-sm-2 center">East</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['east_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>                        
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <tr>
                                <td class="col-sm-2 center">South 1</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['south1_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>                          
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <tr>
                                <td class="col-sm-2 center">South 2</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['south2_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>                         
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <tr>
                                <td class="col-sm-2 center">North</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['north_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>                      
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <tr>
                                <td class="col-sm-2 center">Central</td>
                                <?php
                                $total_enrolment_count = 0;
                                foreach($result_chart['central_enrolment_chart'] as $row){
                                    $total_enrolment_count += $row['count'];
                                ?>                        
                                    <td class="center"><?php echo $row['count']; ?></td>
                                <?php } ?>
                                <td class="center"><?php echo $total_enrolment_count; ?></td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="table_pagination">
                    {{-- $result->links() --}}
                    <div class="clr"></div>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->    

<script type="text/javascript">
$(document).ready(function() {


  $(document).ready(function(){

        $("#abmwiseEnrolmentYearDrpdwn").on('change', function(){
            var year = $(this).val();
            window.location.href = "<?php echo URL::to('/'); ?>/gdppa/clientdashboard/zonewise_enrolment/?year="+year;
        })

    })

});
</script>

@endsection            