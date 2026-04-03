<div class="row">

        <div class="my_panel form_box">
                
            <div class="page-header my_style less_margin">
                <div class="left_section">
                    <div class="box_title style1">Product Details</div>
                </div>
                <div class="right_section">
                    <!-- <div class="purple_filled_btn">
                        <a href="#">Save</a>
                    </div> -->
                </div>
            </div>

            <div class="inner_boxes">

            	<div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th class="col-sm-4">Product</th>
                                <th class="col-sm-4">Qty</th>
                                <th class="col-sm-4">Batch Ids</th>
                            </tr>
                            <?php 
                            if(!empty($products) && count($products) > 0){
                               $i=1;
                               foreach ($products as $row){
                            ?>
                            <tr>
                                <td>{{ $row->product_name }}</td>
                                <td>{{ $row->qty }}</td>
                                <td>{{ $row->batch_ids }}</td>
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

            <!-- End inner_boxes -->

        </div>

    </div>
    <!-- /.row -->