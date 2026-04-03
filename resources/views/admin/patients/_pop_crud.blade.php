<div class="row" id="pop">

        <div class="my_panel form_box">

            @if(Session::has('pop_success'))
                <div class="alert alert-success">{{Session::get('pop_success')}}</div>
            @endif
            @if(Session::has('pop_error'))
                <div class="alert alert-danger">{{Session::get('pop_error')}}</div>
            @endif

            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">POP Details</div>
                </div>
                <div class="right_section">
                    <div class="purple_hollow_btn">
                        <a id="add_pop_btn">Add New</a>
                    </div>
                    <div class="orange_filled_btn">
                        <a id="delete_pop_records">Bulk Delete</a>
                    </div>
                </div>
            </div>
                
            <!-- Start inner_boxes -->
            <form id="pop_form" action="" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="patientID" value="{{ $result->id; }}">    

            <div class="inner_boxes" id="add_pop_form">    

                <div class="input_boxes">
                    <div class="col-sm-2">
                        <div class="input_box">
                            <label>Qty</label>
                            <div class="error form_error" id="form-error-qty"></div>
                            <input type="text" name="qty" placeholder="Qty">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Date</label>
                            <div class="error form_error" id="form-error-pop_date"></div>
                            <input type="text" name="pop_date" placeholder="Date" class="datepicker">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="input_box">
                            <label>Document</label>
                            <div class="error form_error" id="form-error-pop_file1"></div>
                            <input type="file" name="pop_file1">
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="input_box center">
                            <input type="submit" name="submit" id="submit" value="Add" class="btn btn-primary">
                        </div>
                    </div>
                    <div class="clr"></div>
                </div>
            </div>
            </form>
            <!-- End inner_boxes -->

            <div class="details_table">
                <div class="col-lg-12">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-1">Date</th>
                                <th class="col-sm-3">Qty</th>
                                <th class="col-sm-3">POP File</th>
                                <th class="col-sm-2">Created</th>
                                <th class="col-sm-2">Updated</th>
                                <th class="action">ACTION</th>
                            </tr>
                            <?php
                            if(!empty($patient_pop)){
                               foreach ($patient_pop as $row){
                            ?>
                            <tr>
                                <td>{{ $row->pop_date }}</td>
                                <td>{{ $row->qty }}</td>
                                <td>
                                    <?php if(!empty($row->pop_file1)){ ?>
                                        <a href="uploads/pop/{{ $row->pop_file1 }}" target="_blank">{{ $row->pop_file1 }}</a>
                                    <?php }else{ ?>
                                        No file
                                    <?php } ?>
                                </td>
                                <td>{{ $row->created_by }}<br>{{ $row->created_at }}</td>
                                <td>{{ $row->updated_by }}<br>{{ $row->updated_at }}</td>
                                <td class="action">
                                    <a class="pop_edit_btn" data-id="{{ $row->id }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                    <span class="checkbox">
                                        <input name="POPDataID_checkbox" class="styled" type="checkbox" value="{{ $row->id; }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                            </tr>
                            <tr class="row_form_edit" id="row_pop_edit_{{ $row->id }}">
                                <td colspan="6">
                                    <div class="inner_boxes">  
                                        <form class="popEdit_form" action="" method="POST">
                                        @csrf
                                        <input type="hidden" name="patientID" value="{{ $result->id; }}">    
                                        <input type="hidden" name="POPDataID" value="{{ $row->id; }}">   
                                        <div class="input_boxes"> 
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>QTY</label>
                                                    <div class="error form_error" id="form-error-qty"></div>
                                                    <input type="text" name="qty" placeholder="Qty" class="datepicker" value="{{ $row->qty }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input_box">
                                                    <label>POP Date</label>
                                                    <div class="error form_error" id="form-error-pop_date"></div>
                                                    <input type="text" name="pop_date" placeholder="POP Date" class="datepicker" value="{{ $row->pop_date }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input_box">
                                                    <label>Document</label>
                                                    <div class="error form_error" id="form-error-pop_file1"></div>
                                                    <?php
                                                    if(strlen($row->pop_file1)>15 && file_exists('uploads/pop/'.$row->pop_file1)){
                                                        echo '<div class="file_exist_cont" id="pop_exist_cont_'.$row->id.'">';
                                                            echo '<input type="hidden" name="pop_file1_exist" id="pop_file1_exist" value="'.$row->pop_file1.'">';
                                                            echo '<img src="admin/assets/images/docs.png" width="30">';
                                                            echo '<span class="delete_icon delete_pop_file" data-id="'.$row->id.'" data-file="'.$row->pop_file1.'" data-field="pop_file1"><i class="fa fa-minus-circle" aria-hidden="true"></i></span>';
                                                        echo '</div>';

                                                    }else{
                                                        echo '<input type="file" name="pop_file1">';
                                                    }

                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="input_box center">
                                                    <input type="submit" name="submit" id="submit" value="Update" class="btn btn-primary">
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php
                               }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="clr"></div>
            </div>

        </div>

    </div>
    <!-- /.row -->

<script type="text/javascript">
$(document).ready(function() {

    $("#add_pop_btn").on('click',(function(){   
        $("#add_pop_form").toggleClass("active");        
    }));

    $("#pop_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/store_pop",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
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



    $(".popEdit_form").on('submit',(function(e){
        e.preventDefault();
        $(".form_error").html("");
        $(".form_error").removeClass("alert alert-danger");

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/store_pop",
            data:  new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                window.location.reload(true);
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

    $(".delete_pop_file").on('click',(function(){
        var data_id = $(this).data('id');
        var data_file = $(this).data('file');
        var data_field = $(this).data('field');

        $.ajax({
            type: "POST",
            url: "<?php echo URL::to('/'); ?>/gdppa/patients/deletePOPFile",
            data: {"_token":"{{ csrf_token() }}",data_id:data_id,data_file:data_file,data_field:data_field},
            dataType: 'json',
            success: function(result) {
                $("#pop_exist_cont_"+data_id).html('<input type="file" name="pop_file1">');
              //location.reload(true);
            },
            error: function(data){
                var responseData = data.responseJSON;     
                jQuery.each( responseData.error.errors, function( i, val ) {
                    $("#form-error-"+i).html(val);
                }); 
            }
        });

    }));

    $(".pop_edit_btn").on('click',(function(){
        var data_id = $(this).data('id');
        $('#row_pop_edit_'+data_id).css({'display':'table-row'})
    }));


    $("#delete_pop_records").on('click',(function(e){
        e.preventDefault();

        var dataID = [];
        $.each($("input[name='POPDataID_checkbox']:checked"), function(){            
            dataID.push($(this).val());
        });
        
        if(dataID.length == 0){
            alert('No records are selected');
        }else{
            if (confirm('Are you sure you want to delete these records?')) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo URL::to('/'); ?>/gdppa/patients/deletePOP',
                    data: {"_token":"{{ csrf_token() }}", "dataID":dataID},
                    dataType: 'json',
                    success: function(response) {
                        window.location.reload(true);
                    }
                });
            }
        }

      }));

});
</script>