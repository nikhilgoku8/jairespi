<!DOCTYPE html>
<html lang="en">
<head>
	<base href="<?php echo e(URL::to('/')); ?>/">
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Jairespi – CARE</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo e(asset('admin/assets/css/bootstrap.min.css')); ?>" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo e(asset('admin/assets/css/metisMenu.min.css')); ?>" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo e(asset('admin/assets/css/sb-admin-2.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/css/responsive.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('admin/assets/css/form_elements.css')); ?>" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo e(asset('admin/assets/css/font-awesome.min.css')); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

    <!--Datepicker-->
    <link href="<?php echo e(asset('admin/assets/css/bootstrap-datetimepicker.min.css')); ?>" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('admin/assets/css/custom.css')); ?>">

    <!-- Select Search -->
    <link rel="stylesheet" href="<?php echo e(asset('admin/assets/plugins/selects_search/select2.min.css')); ?>">

    <!-- Chart Client Dashboard -->    
    <link rel="stylesheet" href="<?php echo e(asset('admin/assets/plugins/chart-clientdashboard/morris.css')); ?>">
    <!-- <style>
    .graph {
      width: 800px;
      height: 250px;
      margin: 20px auto 0 auto;
    }
    </style> -->

    <!-- jQuery -->
    <script src="<?php echo e(asset('admin/assets/js/jquery.min.js')); ?>"></script>
</head>

<body>

    <div id="wrapper">

        <?php echo $__env->make('admin.layout.navigation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div id="page-wrapper">
            

            <?php echo $__env->yieldContent('content'); ?>


            <div class="row">
                <div class="last_row">
                    
                    <div class="left_section">
                        All Rights Reserved @ <b>Kartavya Healtheon Private limited</b>.
                    </div>
                    <div class="right_section">
                        <!-- <div class="text">D’zine and Developed by <br> <b>Codzera Technologies Private Limited.</b> </div>
                        <div class="codzera_logo">
                            <img src="admin/assets/images/codzera-logo.png">
                        </div> -->
                    </div>

                </div>
                <!-- last_row end -->
            </div>
            <!-- /.row -->


        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    
    <script src="<?php echo e(asset('admin/assets/js/custom.js')); ?>"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo e(asset('admin/assets/js/bootstrap.min.js')); ?>"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo e(asset('admin/assets/js/metisMenu.min.js')); ?>"></script>

    <!-- Custom Theme JavaScript -->
    <script src="<?php echo e(asset('admin/assets/js/sb-admin-2.js')); ?>"></script>

    <!-- Select Search JavaScript -->
    <script src="<?php echo e(asset('admin/assets/plugins/selects_search/select2.min.js')); ?>"></script>
    <script>
    $(document).ready(function(){
        
        //$(".selSearch").select2();
        $("select").select2();

        // Read selected option
        // $('#but_read').click(function(){
        //     var username = $('#selUser option:selected').text();
        //     var userid = $('#selUser').val();
       
        //     $('#result').html("id : " + userid + ", name : " + username);
        // });
    });
    </script>

    <!-- Chart Client Dashboard -->
    <script src="<?php echo e(asset('admin/assets/plugins/chart-clientdashboard/raphael-2.1.2.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin/assets/plugins/chart-clientdashboard/morris.js')); ?>"></script>

    <!--Start calender -->
    <script src="<?php echo e(asset('admin/assets/js/bootstrap-datetimepicker.js')); ?>"></script>
    <script type="text/javascript">  
        $('.datepicker').datetimepicker({
            weekStart: 1,
            todayBtn:  1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            minView: 2,
            forceParse: 0,
            format: 'yyyy-mm-dd'
        });

        $('.future_datepicker').datetimepicker({
            startDate: new Date(),
            weekStart: 1,
            todayBtn:  1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            minView: 2,
            forceParse: 0,
            format: 'yyyy-mm-dd'
        });

        var start_date = new Date();
        start_date.setDate(start_date.getDate() + 3);
        $('.appointment_datepicker').datetimepicker({
            //startDate: start_date,
            startDate:new Date(),
            weekStart: 1,
            todayBtn:  1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            minView: 2,
            forceParse: 0,
            format: 'yyyy-mm-dd',
            daysOfWeekDisabled: [0]
        });
      
    </script>
    <!-- End calender -->

    <!-- Custom Js -->
    <script type="text/javascript">
        function patientsFilters(){
            document.getElementById("filter_box").classList.toggle("show");
        }
    </script>

</body>

</html>
<?php /**PATH /var/www/jairespi/resources/views/admin/layout/master_clientdashboard.blade.php ENDPATH**/ ?>