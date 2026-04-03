<?php $__env->startSection('content'); ?>


<div class="row">
    <div class="col-lg-12">
        <div class="page-header my_style">
            <div class="left_section">
                <h1 class="">Enrolment vs Dropout</h1>
                <ul class="breadcrumb">
                    <li><a href="<?php echo e(url('gdppa/clientdashboard/dashboard')); ?>">Home</a></li>
                    <li><a href="<?php echo e(url('gdppa/clientdashboard/enrol_vs_drop')); ?>">Enrolments vs Dropout</a></li>
                </ul>    
            </div>
            
            <div class="right_section">
                <div class="dropdown_btn">
                    <select id="enolledPatientsYearDrpdwn">
                        <?php for($year=date('Y'); $year>=2022; $year--){ ?>
                        <option value="<?php echo $year; ?>" <?php if($request_year==$year){ echo 'selected'; } ?>><?php echo $year; ?></option>
                        <?php } ?>
                    </select>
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

<div class="row">
        <div class="second_row">

            <div class="col-sm-12">
                <div class="my_panel overview_box">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Mothwise Enrolment / Dropout</div>
                                <div class="sub_title">-</div>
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
                        <div class="col-sm-12">
                            <div class="box1">
                                <div class="upper_sec">
                                    <!-- <div class="sub_title"><span>Total Patients</span></div> -->
                                    <div class="page_links">
                                        <!-- <a><i class="fa fa-external-link" aria-hidden="true"></i></a> -->
                                    </div>    
                                </div>
                                <div class="lower_sec">
                                    <div id="monthwise_enrol_graph" class="graph" ></div>
                                </div>
                            </div>
                        </div>

                        <div class="clr"></div>
                    </div>
                </div>
            </div>
            <div class="clr"></div>

        </div>
        <!-- second_row end -->
</div>            
<!-- /.row -->


<script>
  $(function () {

    var blue = '#9ad6ff'; 
    var green = '#5be5e5 ';
    var red = '#ffafc0  ';
    var orange = '#ffbe7f ';
    var grey = '#c9cbcf ';
    var yellow = '#ffcd56';

    

    Morris.Bar({
      element: 'monthwise_enrol_graph',
      data: [
        {x: 'Jan', y: 3, z: 1},
        {x: 'Feb', y: 2, z: null},
        {x: 'Mar', y: 0, z: 1},
        {x: 'Apr', y: 2, z: 1},
        {x: 'May', y: 2, z: 1},
        {x: 'Jun', y: 2, z: 1},
        {x: 'Jul', y: 2, z: 1},
        {x: 'Aug', y: 2, z: 1},
        {x: 'Sep', y: 2, z: 2},
        {x: 'Oct', y: 2, z: 1},
        {x: 'Nov', y: 2, z: 1},
        {x: 'Dec', y: 2, z: 1}
      ],
      xkey: 'x',
      ykeys: ['y', 'z'],
      labels: ['Enrolment', 'Dropout'],
      stacked: true,
      barColors: [blue, red],
      xLabelAngle: 60,
    });

  });
</script>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.master_clientdashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/clientdashboard/enrol_vs_drop.blade.php ENDPATH**/ ?>