<!DOCTYPE html>
<html lang="en">
<head>
	<base href="<?php echo e(URL::to('/')); ?>/">
	<?php echo $__env->make('admin.layout.head_script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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

    <?php echo $__env->make('admin.layout.footer_script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH C:\laragon\www\jairespi\resources\views/admin/layout/master.blade.php ENDPATH**/ ?>