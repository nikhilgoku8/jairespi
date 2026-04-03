

<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Doctors</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/doctors')); ?>">Doctors</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="blue_filled_btn">
                        <a href="gdppa/doctors">Back</a>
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
                            <div class="title">Edit Doctor</div>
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
                                <label>Mobile</label>
                                <div class="error form_error" id="form-error-mobile"></div>
                                <input type="text" name="mobile" placeholder="Mobile" value="<?php echo e($result->mobile); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Speciality</label>
                                <div class="error form_error" id="form-error-speciality"></div>
                                <input type="text" name="speciality" placeholder="Speciality" value="<?php echo e($result->speciality); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Clinic Name</label>
                                <div class="error form_error" id="form-error-clinic_name"></div>
                                <input type="text" name="clinic_name" placeholder="Clinic Name" value="<?php echo e($result->clinic_name); ?>">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="input_box">
                                <label>Clinic Address</label>
                                <div class="error form_error" id="form-error-clinic_address"></div>
                                <input type="text" name="clinic_address" placeholder="Clinic Address" value="<?php echo e($result->clinic_address); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Clinic State</label>
                                <div class="error form_error" id="form-error-state_id"></div>
                                <select name="state_id" id="state_id">
                                    <option value="">Select State</option>
                                    <?php foreach ($states as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->clinic_state_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Clinic City</label>
                                <div class="error form_error" id="form-error-city_id"></div>
                                <select name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                    <?php foreach ($cities as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->clinic_city_id==$row->id){ echo 'selected'; } ?>><?php echo $row->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Clinic Pincode</label>
                                <div class="error form_error" id="form-error-clinic_pincode"></div>
                                <input type="text" name="clinic_pincode" placeholder="Clinic Pincode" value="<?php echo e($result->clinic_pincode); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>ABM</label>
                                <div class="error form_error" id="form-error-abm_id"></div>
                                <select name="abm_id" id="abm_id">
                                    <option value="">Select ABM</option>
                                    <?php foreach ($abm as $row){ ?>
                                    <option value="<?php echo $row->id; ?>" <?php if($result->abm_id==$row->id){ echo 'selected'; } ?>><?php echo $row->fname; ?></option>
                                    <?php } ?>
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
            url: "<?php echo URL::to('/'); ?>/gdppa/doctors/store",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                location.href="<?php echo URL::to('/'); ?>/gdppa/doctors/";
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


    $("#state_id").on('change', function(){
        
        var state_id = $(this).val();        

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/doctors/getData_cities",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "state_id":state_id},
            dataType: 'json',
            success: function(result) {
                $("#city_id option").remove();
                $("#city_id").append('<option value="">Select City</option>');
                jQuery.each( result, function( i, val ) {                    
                    $("#city_id").append('<option value="'+val['id']+'">'+val['name']+'</option>');
                });
            },
            error: function(data){
                
            }
        });

    });

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/doctors/edit.blade.php ENDPATH**/ ?>