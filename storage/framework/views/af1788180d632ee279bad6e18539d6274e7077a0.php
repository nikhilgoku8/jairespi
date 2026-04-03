

<?php $__env->startSection('content'); ?>     

    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Adverse Events</h1>
                    <ul class="breadcrumb">
                        <li><a href="<?php echo e(url('gdppa/dashboard')); ?>">Home</a></li>
                        <li><a href="<?php echo e(url('gdppa/adverse')); ?>">Adverse Events</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="orange_hollow_btn">
                        <a id="filter_option" class="reject_option">Reject</a>
                    </div>
                    <div class="blue_filled_btn">
                        <a href="gdppa/adverse">Back</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <?php echo $__env->make('admin.adverse.reject', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    <div class="row">

            <div class="my_panel form_box">

                <?php if(Session::has('success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
                <?php endif; ?>

                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">View Adverse Events</div>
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
                                <label>Patient ( #<?php echo e($result->patient_uid); ?> )</label>
                                <div class="error form_error" id="form-error-patient_id"></div>
                                <input type="hidden" name="patient_id" id="patient_id" value="<?php echo e($result->patient_id); ?>">
                                <input type="hidden" name="patient_uid" id="patient_uid" value="<?php echo e($result->patient_uid); ?>">
                                <input type="text" name="patient_name" id="patient_name" value="<?php echo e($result->fname); ?> <?php echo e($result->mname); ?> <?php echo e($result->lname); ?>" disabled>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Adverse Event Summary</label>
                                <div class="error form_error" id="form-error-summary"></div>
                                <input type="text" name="summary" value="<?php echo e($result->summary); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Awareness Date</label>
                                <div class="error form_error" id="form-error-event_awareness_date"></div>
                                <input type="text" name="event_awareness_date" placeholder="Date" class="datepicker" value="<?php echo e($result->event_awareness_date); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Reporting Date</label>
                                <div class="error form_error" id="form-error-event_reporting_date"></div>
                                <input type="text" name="event_reporting_date" placeholder="Date" class="datepicker" value="<?php echo e($result->event_reporting_date); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Interaction Step</label>
                                <div class="error form_error" id="form-error-interaction_step"></div>
                                <input type="text" name="interaction_step" value="<?php echo e($result->interaction_step); ?>">
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Event Narrative</label>
                                <div class="error form_error" id="form-error-event_narrative"></div>
                                <textarea name="event_narrative" placeholder="Narrative"><?php echo e($result->event_narrative); ?></textarea>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>PDF File</label>
                                <div class="error form_error" id="form-error-pdf_file1"></div>
                                <a href="uploads/adverse/<?php echo e($result->pdf_file1); ?>" target="_blank"><?php echo e($result->pdf_file1); ?></a>
                                <?php
                                if(strlen($result->pdf_file1)>15 && file_exists('uploads/adverse/'.$result->pdf_file1)){
                                    echo '<div class="file_exist_cont" id="pop_exist_cont_'.$result->id.'">';
                                        echo '<input type="hidden" name="pdf_file1_exist" id="pdf_file1_exist" value="'.$result->pdf_file1.'">';
                                        echo '<img src="admin/assets/images/docs.png" width="30">';                                        
                                    echo '</div>';

                                }else{
                                    echo '<input type="file" name="pdf_file1">';
                                }

                                ?>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <?php if( in_array(Session::get('userType'), array('superadmin','manager'))): ?>
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <a id="AdverseApprBtn" data-id="<?php echo e($result->id); ?>" class="btn btn-primary">Approve</a>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

    </div>
    <!-- /.row -->

    <div class="row">
        <div class="my_panel form_box">
            <?php if(Session::has('success')): ?>
                    <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if(Session::has('error')): ?>
                    <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
                <?php endif; ?>

                <form id="acknowledgement_form" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dataID" value="<?php echo e($result->id); ?>">
                <div class="page-header my_style less_margin">
                    <div class="left_section">
                        <div class="title_text">
                            <div class="title">Edit Adverse Acknowlegment</div>
                            <div class="sub_title">Please fillup the form </div>
                        </div>
                    </div>
                </div>

                <div class="inner_boxes">
                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowlegment ID</label>
                                <div class="error form_error" id="form-error-acknowledgement_id"></div>
                                <input type="text" name="acknowledgement_id" value="<?php echo e($result->acknowledgement_id ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowledgement Date</label>
                                <div class="error form_error" id="form-error-acknowledgement_date"></div>
                                <input type="text" name="acknowledgement_date" class="datepicker" value="<?php echo e($result->acknowledgement_date ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Executive Name</label>
                                <div class="error form_error" id="form-error-executive_name"></div>
                                <input type="text" name="executive_name" value="<?php echo e(Session::get('username') ?? ''); ?>" readonly>
                            </div>
                        </div>
                        <div class="clr"></div>
                    </div>

                    <div class="input_boxes">
                        <div class="col-sm-4">
                            <div class="input_box">
                                <label>Acknowledgement File</label>
                                <div class="error form_error" id="form-error-acknowledgement_file"></div>
                                <!-- @if(strlen($result->acknowledgement_file)>15 && file_exists('uploads/adverse/acknowledgement/'.$result->acknowledgement_file)) -->
                                <?php if($result->acknowledgement_file): ?>
                                    <?php if(strlen($result->acknowledgement_file)>15 && file_exists('uploads/adverse/acknowledgement/'.$result->acknowledgement_file)): ?>
                                    <a href="uploads/adverse/acknowledgement/<?php echo e($result->acknowledgement_file); ?>" target="_blank"><?php echo e($result->acknowledgement_file); ?></a>
                                    <?php else: ?>
                                    <?php echo e($result->acknowledgement_file); ?> &larr; This file is deleted.
                                    <?php endif; ?>
                                    <div class="file_exist_cont">
                                        <input type="hidden" name="acknowledgement_file_exist" id="acknowledgement_file_exist" value="<?php echo e($result->acknowledgement_file); ?>">
                                        <br>
                                        <label>Replace Acknowledgement File</label>
                                        <input type="file" name="acknowledgement_file">
                                    </div>
                                <?php else: ?>
                                    <input type="file" name="acknowledgement_file">
                                <?php endif; ?>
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


<script type="text/javascript">
$(document).ready(function() {

    $("input").prop('disabled', true);
    $("textarea").prop('disabled', true);
    $("select").prop('disabled', true);

    $("#AdverseApprBtn").on('click', function(){

        var adverse_id = $(this).data('id'); 
        var patient_id = $("#patient_id").val();
        var patient_uid = $("#patient_uid").val();
        var patient_name = $("#patient_name").val();
        var pdf_file1 = $("#pdf_file1_exist").val();

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/adverse/approve",
            data: {"_token":"<?php echo e(csrf_token()); ?>", "adverse_id":adverse_id, "patient_id":patient_id, "patient_uid":patient_uid, "patient_name":patient_name, "pdf_file1":pdf_file1},
            dataType: 'json',
            success: function(result) {
                window.location.reload(true);
            },
            error: function(data){
                
            }
        });

    });

});
</script>
            
<?php $__env->stopSection(); ?>    
<?php echo $__env->make('admin.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/jairespi/resources/views/admin/adverse/view.blade.php ENDPATH**/ ?>