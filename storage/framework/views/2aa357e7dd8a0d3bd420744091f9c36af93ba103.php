

<?php $__env->startSection('content'); ?>


<div class="row">
    <div class="col-lg-12">
        <div class="page-header my_style">
            <div class="left_section">
                <h1 class="">Welcome To CRM</h1>
                <ul class="breadcrumb">
                    <li><a>Home</a></li>
                    <li><a>Dashboard</a></li>
                </ul>    
            </div>
            
            <div class="right_section">                        
                <div class="purple_hollow_btn">
                    <a href="<?php echo e(url('gdppa/dashboard/export')); ?>" target="_blank">Export Data</a>
                </div>
                <div class="blue_filled_btn">
                    <a href="<?php echo e(url('gdppa/dashboard/log_activities')); ?>" target="_blank">Activities</a>
                </div>
            </div>
        </div>                    
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->

<div class="row">                       
    
        <div class="first_row">
            <div class="col-sm-3">
                <div class="my_panel box1">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Patients</span></div>
                        <div class="page_links">
                            <a href="<?php echo e(url('gdppa/patients')); ?>"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients')); ?>" target="_blank"><?php echo e($total_patients); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Active</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/activePatients')); ?>" target="_blank"><?php echo e($patients_active); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Registered </div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/registeredPatients')); ?>" target="_blank"><?php echo e($patients_registered); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Dropout </div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/dropoutPatients')); ?>" target="_blank"><?php echo e($patients_dropout); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Completed</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/activePatients')); ?>" target="_blank"><?php echo e($patients_completed); ?></a></div>
                        </div>

                        <!-- <div class="num_text">
                            <div class="small_txt">Total</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients')); ?>" target="_blank"><?php echo e($total_patients); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Active</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/activePatients')); ?>" target="_blank"><?php echo e($patients_active); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Completed</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/activePatients')); ?>" target="_blank"><?php echo e($patients_completed); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending Enrolment </div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/registeredPatients')); ?>" target="_blank"><?php echo e($patients_registered); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Dropout </div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/patients/dropoutPatients')); ?>" target="_blank"><?php echo e($patients_dropout); ?></a></div>
                        </div> -->

                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="my_panel box2">
                    <div class="upper_sec">
                        <div class="sub_title"><span>POP</span></div>
                        <div class="page_links">
                            <a><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total POP</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/pop/all')); ?>" target="_blank"><?php echo e($total_pop); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">POP Pendings</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/pop/pending')); ?>" target="_blank"><?php echo e($total_pop_pending); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Patient with 1 POP</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/pop/pop_one')); ?>" target="_blank"><?php echo e($total_pop_one); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Patient with 2 POP</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/pop/pop_two')); ?>" target="_blank"><?php echo e($total_pop_two); ?></a></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="my_panel box3">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Orders</span></div>
                        <div class="page_links">
                            <a href="<?php echo e(url('gdppa/orders')); ?>"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Total</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/orders')); ?>" target="_blank"><?php echo e($total_orders); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Dispatched</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/orders/dispatched')); ?>" target="_blank"><?php echo e($orders_completed); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Delivered</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/orders/delivered')); ?>" target="_blank"><?php echo e($orders_delivered); ?></a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending</div>
                            <div class="big_num"><a href="<?php echo e(url('gdppa/orders/pending')); ?>" target="_blank"><?php echo e($orders_pending); ?></a></div>
                        </div>
                        <!-- <div class="num_text">
                            <div class="small_txt">Order 1</div>
                            <div class="big_num"><a href="</a></div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Order 2</div>
                            <div class="big_num"><a href="</a></div>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="my_panel new_patient_box">
                    <div class="left_section">
                        <div class="sub_title"><span>New Patient</span></div>
                        <div class="small_txt">Add New Patient</div>
                    </div>
                    <div class="right_section">
                        <a href="<?php echo e(url('gdppa/patients/create')); ?>">+</a>
                    </div>
                </div>
            </div>
            <div class="clr"></div>
        </div>
        <!-- first_row end -->
        
</div>
<!-- /.row -->

<div class="row">
        <div class="second_row">

            <div class="col-sm-7">
                <div class="my_panel overview_box">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Overview</div>
                                <div class="sub_title">Comparision</div>
                            </div>
                            <div class="dropdown_btn">
                                <select id="chart_type">
                                    <option value="patients">Patients</option>
                                    <option value="POP">POP</option>
                                </select>
                            </div>
                        </div>
                        <!-- <div class="right_section">
                            <div class="month_year">
                                <a class="active">Month</a>
                                <a>Year</a>
                            </div>
                        </div> -->
                    </div>
                    <div class="lower_sec">
                        <!------------------------CHART------------------------------>
                        <div class="chart_box">
                            <!-- <img src="admin/assets/images/chart.jpg"> -->
                            <div id="chtAnimatedBarChart" class="bcBar"></div>
                        </div>
                        <!------------------------CHART------------------------------>
                    </div>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="my_panel inventory_data">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Balance Inventory Data</div>
                                <div class="sub_title">Products in Stock</div>
                            </div>
                        </div>
                        <div class="right_section">
                            <div class="orange_filled_btn">
                                <a href="<?php echo e(url('gdppa/productbatches/create')); ?>">Add Inventory <span class="plus_icon">+</span></a>
                            </div>
                        </div>
                    </div>
                    <div class="middle_sec">
                        <?php foreach($low_inventory as $row){ ?>
                        <div class="info">
                            <div class="box">
                                <span class="big_num"><?php echo e($row->total_qty); ?> <em>Units of</em></span>
                                 <?php echo e($row->product_name); ?>

                            </div>                                        
                        </div>
                        <?php } ?>

                    </div>
                    <!-- <div class="lower_sec">
                        <div class="updated_date">
                            Updated on <span>15-05-2022 @ 5.35 PM</span>
                        </div>
                        <div class="updated_by">
                            by <span>-</span>
                        </div>
                    </div> -->
                </div>
                <div class="my_panel patients_eligibility">
                    <div class="upper_sec">
                        <div class="title_text">
                            <div class="title">Patients Orders Data</div>
                            <div class="sub_title">Orders Overall Summary</div>
                        </div>
                    </div>
                    <div class="lower_sec">
                        <div class="three_boxes">
                            <div class="box">
                                <div class="box1">
                                    <div class="big_num"><?php echo e($total_patients_ordered); ?></div>
                                    <div class="text">Patients <br> Received the Orders</div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box3">
                                    <div class="big_num"><?php echo e($total_patients_unordered); ?></div>
                                    <div class="text">Patients <br> haven't Ordered</div>
                                </div>
                            </div>
                            <!-- <div class="box">
                                <div class="box3">
                                    <div class="big_num">364</div>
                                    <div class="text">Patients Eligible for 2 More Free Products Offer</div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="clr"></div>

        </div>
        <!-- second_row end -->
</div>            
<!-- /.row -->

<div class="row">
    <div class="third_row">
        
        <div class="col-sm-4">
            <div class="my_panel patients_manager">
                <div class="upper_sec">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Patients Manager Approval</div>
                            <div class="sub_title">Admin approval details</div>
                        </div>
                    </div>
                    <div class="right_section">
                        <div class="purple_filled_btn">
                            <a href="<?php echo e(url('gdppa/patients/waitingApprovalsPatients')); ?>">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="three_boxes">
                        <div class="box">
                            <div class="box1">
                                <div class="big_num"><?php echo e($patients_enrolled); ?></div>
                                <div class="text">Patients Approved By Manager</div>
                            </div>
                        </div>
                        <div class="box">
                            <div class="box2">
                                <div class="big_num"><?php echo e($patients_waiting); ?></div>
                                <div class="text">Patients Waiting For Approval </div>
                            </div>
                        </div>
                        <div class="box">
                            <div class="box3">
                                <div class="big_num"><?php echo e($patients_rejected); ?></div>
                                <div class="text">Patients Rejected</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="my_panel doctors_master_data">
                <div class="upper_sec">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Doctors</div>
                            <div class="sub_title">Doctor’s Master Data</div>
                        </div>
                    </div>
                    <div class="right_section">
                        <div class="green_filled_btn">
                            <a href="<?php echo e(url('gdppa/doctors')); ?>">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="single_box purple_text">
                        <div class="big_num"><?php echo e($total_doctors); ?></div>
                        <div class="text">Doctor’s Details Available With The <b>Doctor’s Master Data</b></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="my_panel location_master_data">
                <div class="upper_sec">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Dispatch Vendors</div>
                            <div class="sub_title">Vendors Master Data</div>
                        </div>
                    </div>
                    <div class="right_section">
                        <div class="blue_filled_btn">
                            <a href="<?php echo e(url('gdppa/vendors')); ?>">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="single_box green_text">
                        <div class="big_num"><?php echo e($total_vendors); ?></div>
                        <div class="text">Vendor Details Available With The <b> Dispatch Vendors Master Data</b></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="clr"></div>

    </div>
    <!-- third_row end -->
</div>
<!-- /.row -->

<div class="row">
    <div class="fourth_row">
        
        <div class="my_panel">
            <div class="upper_sec">
                <div class="left_section">
                    <div class="title">Patients</div>
                    <div class="sub_title">Patient details </div>
                </div>
                <div class="right_section">
                    <div class="purple_filled_btn">
                        <a>View All</a>
                    </div>
                </div>
            </div>
            <div class="details_table">
                <table>
                    <tbody>
                        <tr>
                            <th>#UID</th>
                            <th>USER DETAILS</th>
                            <th>LOCATION</th>
                            <th class="center">RX</th>
                            <th class="center">POP</th>
                            <th class="center">ORDERS</th>
                            <th class="center">STATUS</th>
                            <th>REG DATE</th>
                            <th class="center">ACTION</th>
                        </tr>
                        <?php 
                        if(!empty($result_patients)){
                           $i=1;
                           foreach ($result_patients as $row){
                        ?>
                        <tr>
                            <td><?php echo e($row->uid); ?></td>
                            <td>
                                <strong style="text-decoration: underline;"><?php echo e($row->fname); ?> <?php echo e($row->mname); ?> <?php echo e($row->lname); ?></strong><br>
                                <strong>Guardian Name</strong>: <?php echo e($row->guardian_name); ?><br>
                                <strong>DOB</strong>: <?php echo e($row->dob); ?> | 
                                <strong>Age</strong>: <?php echo e($row->age); ?><br>
                                <strong>Gender</strong>: <?php echo e($row->gender); ?><br>
                                <strong>Communication</strong>:<br>
                                <?php echo e($row->comm_address); ?> <br> <?php echo e($row->city); ?> <br> <?php echo e($row->state); ?> <?php echo e($row->comm_pincode); ?><br>

                                <strong>Mobile</strong> : <?php echo e($row->mobile_no); ?> <br>
                                <strong>Alt Mobile</strong> :  <?php echo e($row->mobile_alt_no); ?> <br>
                                <strong>Email</strong> : <?php echo e($row->email); ?>


                            </td>
                            <td><?php echo e($row->city); ?> <br> <?php echo e($row->state); ?></td>
                            <td>
                                <div class="rx_details">                                        
                                    <?php
                                    if(!empty($patients_rx) && count($patients_rx) > 0){
                                        $i=1;
                                        foreach($patients_rx as $patient_rx){
                                            if($patient_rx->patient_id==$row->id){
                                                if($i==1){ echo '<div class="sub_head">Showing Last 2</div>'; }
                                    ?>
                                                <div class="box">
                                                    <span> <?php if(!empty($patient_rx->updated_at)): ?> <?php echo e(date('d-M-Y', strtotime($patient_rx->updated_at))); ?> <?php endif; ?></span> <br>
                                                    <span><a href="uploads/rx/<?php echo e($patient_rx->rx_file1); ?>" target="_blank">View</a></span>
                                                </div>
                                    <?php
                                                $i++;
                                            }
                                        }
                                        if($i==1){ echo '-'; }
                                    }else{ echo '-'; }
                                    ?>
                                </div>
                            </td>
                            <td>
                                <div class="pop_details">
                                    <?php
                                    if(count($patients_pop) > 0){
                                        $i=1;
                                        foreach($patients_pop as $patient_pop){
                                            if($patient_pop->patient_id==$row->id){
                                                if($i==1){ echo '<div class="sub_head">Showing Last 2</div>'; }
                                    ?>
                                                <div class="box">
                                                    <span><?php echo e(date('d-M-Y', strtotime($patient_pop->pop_date))); ?></span> /
                                                    <span><a href="uploads/pop/<?php echo e($patient_pop->pop_file1); ?>" target="_blank">View</a></span>
                                                </div>
                                    <?php
                                                $i++;
                                            }
                                        }
                                        if($i==1){ echo '-'; }
                                    }else{ echo '-'; }
                                    ?>
                                </div>
                            </td>
                            <td>
                                <div class="order_details">
                                    <?php
                                    if(count($orders) > 0){
                                        $i=1;
                                        foreach($orders as $order){
                                            if($order->patient_id==$row->id){
                                                if($i==1){ echo '<div class="sub_head">Showing Last 2</div>'; }
                                    ?>
                                                <div class="box">
                                                    <span><?php echo e(date('d-M-Y', strtotime($order->created_at))); ?></span> /
                                                    <span><a href="gdppa/orders/view/<?php echo e($order->id); ?>" target="_blank">View</a></span>
                                                </div>
                                    <?php
                                                $i++;
                                            }
                                        }
                                        if($i==1){ echo '-'; }
                                    }else{ echo 'No records'; }
                                    ?>
                                </div>
                            </td>
                            <td class="center">
                                <?php
                                if(!empty($row->enrolment_date)){
                                        $to_date = time();
                                        $from_date = strtotime($row->enrolment_date);
                                        $day_diff = $to_date - $from_date;
                                        $completed_days = floor($day_diff/(60*60*24));
                                    }else{
                                        $completed_days = 0;
                                    }

                                    if($row->dropout_status=='yes'){
                                        echo '<span class="inactive">Dropout</span>';
                                    }else if($row->dropout_approval=='waiting'){
                                        echo '<span class="inactive">Dropout <br>Request</span>';
                                        if(in_array(Session::get('userType'), array('manager'))){
                                            echo '<br><br> <a href="'.url('gdppa/patients/editDropoutRequest/'.$row->id).'">Respond</a>';
                                        }
                                    }else if($row->reject_status=='yes'){
                                        echo '<span class="inactive">Rejected</span>';
                                        echo '<br><br><span>'.$row->reject_reason.'</span>';
                                    }else if($row->for_approval=='sent' && $row->approval_status=='yes' ){
                                        echo '<span class="active">Active</span>';
                                    }else if($row->for_approval=='sent' && $row->approval_status=='no' ){
                                        echo '<span class="pending">Waiting <br>for approval</span>';
                                    }else if($row->for_approval==NULL && $row->approval_status=='no' ){
                                        echo '<span class="pending">Registered</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                Created by<br>
                                <?php echo e($row->created_by); ?><br>
                                <?php echo e(date('d-M-Y', strtotime($row->created_at))); ?><br><br>

                                Updated by<br>
                                <?php echo e($row->updated_by); ?><br>
                                <?php echo e(date('d-M-Y', strtotime($row->updated_at))); ?><br><br>
                            </td>
                            <td class="center">
                                <span class="checkbox">
                                    <input name="dataID" class="styled" type="checkbox" value="<?php echo e($row->id); ?>">
                                    <label for="checkbox1"></label>
                                </span><br>
                                
                                <a href="<?php echo e(url('gdppa/patients/view/'.$row->id)); ?>" class="view_details">View</a>
                                <?php if($row->dropout_status=='no'){ ?>
                                    <?php if(!in_array(Session::get('userType'), array('manager'))){ ?>
                                        <a href="<?php echo e(url('gdppa/patients/edit/'.$row->id)); ?>" class="edit_details">Edit</a><br>
                                        <a href="<?php echo e(url('gdppa/appointments/book/'.$row->id)); ?>" target="_blank" class="book_appointment">Book Appointment</a>
                                    <?php } ?>
                                    <a href="<?php echo e(url('gdppa/pop/patientDetails/'.$row->id)); ?>" target="_blank" class="pop_details">POP</a>
                                    <a href="<?php echo e(url('gdppa/followups/view/'.$row->id)); ?>" target="_blank" class="followup_details">Followups</a>
                                <?php } ?>
                                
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
        </div>

    </div>
    <!-- fourth_row end -->
</div>
<!-- /.row -->


<script>
    var chart;

    $(function() {
      initChart();
    });

    initChart = function() {
      var data = getDataPatients();
      chart = $('#chtAnimatedBarChart').animatedBarChart({
         data: data,
         params: {
            group_name: 'group_name',
            name: 'month',
            value: 'count'
         },
         bars: {
            hover_name_text: 'Month',
            hover_value_text: 'Count'
         },
         x_grid_lines: false
      });
    }

    initChartPatients = function() {
      $('.link-active').removeClass('link-active');
      $('#lnkAll').addClass('link-active');

      var data = getDataPatients();
      chart.updateChart({ data: data });
    }

    getDataPatients = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['patient_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
   }

   initChartPOP = function() {
      $('.link-active').removeClass('link-active');
      $('#lnkFiltered').addClass('link-active');

      var data = getFilteredData();
      chart.updateChart({ data: data });
   }

   getFilteredData = function() {
      return [

        <?php
        $i=1;
        foreach($result_chart['pop_chart'] as $row){
            echo '{ "id": '.$i.', "group_name": "'.$row['group'].'", "month": "'.$row['month'].'", "count": '.$row['count'].' },';
            $i++;
        }
        ?>

      ];
   }


   $(document).ready(function(){

        $("#chart_type").on('change', function(){
            var chart_type = $(this).val();
            if(chart_type=='patients'){
                initChartPatients();
            }else if(chart_type=='POP'){
                initChartPOP();
            }
        })

    })

</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>