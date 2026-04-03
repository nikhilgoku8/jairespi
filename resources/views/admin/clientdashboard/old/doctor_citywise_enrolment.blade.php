@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">ABM wise Enrolment</h1>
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
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-2">Doctor City</th>
                                <th class="col-sm-2 center">ABM Name</th>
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
                            <?php
                            if(!empty($result)){
                               foreach ($result as $row_key => $row_data){
                            ?>
                            <tr>
                                <?php
                                $i = 1;
                                $total_patient_count = 0;
                                foreach ($row_data as $row_value){
                                    $total_patient_count += $row_value['patient_count'];
                                    if($i==1){
                                ?>
                                        <td><?php echo $row_value['doctor_id'].' - '.$row_value['city']; ?></td>
                                        <td class="center"><?php echo $row_value['abm_name']; ?></td>
                                        <td class="center"><?php echo $row_value['patient_count']; ?></td>

                                <?php }else{ ?>
                                        <td class="center"><?php echo $row_value['patient_count']; ?></td>
                                <?php
                                    }
                                    $i++;
                                }
                                    echo '<td class="center"><strong>'.$total_patient_count.'</strong></td>';

                                ?>
                            </tr>
                            <?php
                               }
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
            window.location.href = "<?php echo URL::to('/'); ?>/gdppa/clientdashboard/abmwise_enrolment/?year="+year;
        })

    })

});
</script>

@endsection            