

<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Admins</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/admins')); ?>">Admins</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/admins">Back</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="row">

            <div class="my_panel form_box">
                <form id="data_form" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dataID" value="<?php echo e($result->id); ?>">
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit Admin</div>
                            <div class="sub_title">Please fillup the form </div>
                        </div>
                    </div>
                    <div class="right_section">
                        <!-- <div class="purple_filled_btn">
                            <a href="#">Save</a>
                        </div> -->
                    </div>
                </div>

                <div class="inner_boxes">

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Name</label>
                                <div class="error form_error" id="form-error-fname"></div>
                                <input type="text" name="fname" placeholder="Name" value="<?php echo e($result->fname); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Email</label>
                                <div class="error form_error" id="form-error-email"></div>
                                <input type="text" name="email" placeholder="Email" value="<?php echo e($result->email); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Password</label>
                                <div class="error form_error" id="form-error-password"></div>
                                <input type="text" name="password" placeholder="Password">
                                <p>
                                    <ul>
                                        <li>Should have At least one Uppercase letter.</li>
                                        <li>At least one Lower case letter.</li>
                                        <li>Also,At least one numeric value.</li>
                                        <li>And, At least one special character.</li>
                                        <li>Must be more than 8 characters long.</li>
                                    </ul>
                                </p>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Role</label>
                                <div class="error form_error" id="form-error-role"></div>
                                <select name="role" id="role">
                                    <option value="">Select Role</option>
                                    <option value="superadmin" <?php if($result->role=='superadmin'){ echo 'selected'; } ?>>Super Admin</option>
                                    <option value="manager" <?php if($result->role=='manager'){ echo 'selected'; } ?>>Manager</option>
                                    <option value="executive" <?php if($result->role=='executive'){ echo 'selected'; } ?>>Executive</option>
                                    <option value="warehouse_manager" <?php if($result->role=='warehouse_manager'){ echo 'selected'; } ?>>Warehouse Managers</option>
                                    <option value="digital_executor" <?php if($result->role=='digital_executor'){ echo 'selected'; } ?>>Digital</option>
                                    <option value="yoga" <?php if($result->role=='yoga'){ echo 'selected'; } ?>>Yoga</option>
                                    <option value="dietician" <?php if($result->role=='dietician'){ echo 'selected'; } ?>>Dietician</option>
                                    <option value="physiotherapist" <?php if($result->role=='physiotherapist'){ echo 'selected'; } ?>>Physiotherapist</option>
                                    <option value="spirometry" <?php if($result->role=='spirometry'){ echo 'selected'; } ?>>Spirometry</option>
                                    <option value="psychologist" <?php if($result->role=='psychologist'){ echo 'selected'; } ?>>Psychologist</option>
                                    <option value="client" <?php if($result->role=='client'){ echo 'selected'; } ?>>Client</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Status</label>
                                <div class="error form_error" id="form-error-status"></div>
                                <select name="status" id="status">
                                    <option value="active" <?php if($result->status == 'active'): ?> selected <?php endif; ?>>Active</option>
                                    <option value="inactive" <?php if($result->status == 'inactive'): ?> selected <?php endif; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Locked Status</label>
                                <div class="error form_error" id="form-error-is_locked"></div>
                                <select name="is_locked" id="is_locked">
                                    <option value="1" <?php if($result->is_locked == 1): ?> selected <?php endif; ?>>Locked</option>
                                    <option value="0" <?php if($result->is_locked == 0): ?> selected <?php endif; ?>>Unlocked</option>
                                </select>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <input type="submit" name="submit" id="submit" value="Save" class="btn btn-primary">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                </div>
                </form>
            </div>

    </div>
    <!-- /.row -->


<script type="text/javascript">
$(document).ready(function() {

    $("#data_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/admins/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/admins/";
            },
            error: function(data){
                var responseData = data.responseJSON;
                if(responseData.error_type=='form'){
                    jQuery.each( responseData.errors, function( i, val ) {
                        $("#form-error-"+i).html(val);
                        $("#form-error-"+i).addClass('alert alert-danger');
                    });
                }
            }
        });

    }));

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/admins/edit.blade.php ENDPATH**/ ?>