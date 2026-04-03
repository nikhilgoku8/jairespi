@extends('admin.layout.master')

@section('content')   
    <div class="row">
        <div class="col-lg-12">
            <div class="page-header my_style">
                <div class="left_section">
                    <h1 class="">Welcome To Galderma-CRM</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Patients</a></li>
                    </ul>    
                </div>
                
                <div class="right_section">
                    <div class="orange_hollow_btn">
                        <a onclick="patientsFilters()">Filter</a>
                    </div>
                    <div class="purple_hollow_btn">
                        <a href="#">Export Data</a>
                    </div>
                    <div class="blue_filled_btn">
                        <a href="#">My Activities</a>
                    </div>
                </div>
            </div>                    
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->

    <div class="filter_box" id="filter_box">
        <div class="row">
                
                <div class="my_panel">
                    <div class="inner_box">
                        <div class="left_text">
                            Filter Patients Data
                        </div>
                        <div class="filter_inputs">
                            <div class="col-sm-3">
                                <div class="radio_boxes">
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">All patients</label>
                                    </div>
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">Registered Patients</label>
                                    </div>
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">Enrolled Patients</label>
                                    </div>
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">Waiting For Admin Approval</label>
                                    </div>
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">Waiting For Documents</label>
                                    </div>
                                    <div class="radio_box">
                                        <input type="radio" name="">
                                        <label for="">Process Completed Patients</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="input_boxes">
                                    <div class="input_box">
                                        <select>
                                            <option>Select State</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                    <div class="input_box">
                                        <select>
                                            <option>Select City</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                    <div class="input_box">
                                        <select>
                                            <option>Select Area</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="input_boxes">
                                    <div class="input_box">
                                        <select>
                                            <option>Select Pin</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                    <div class="input_box">
                                        <input type="text" name="" placeholder="Enter User ID">
                                    </div>
                                    <div class="input_box">
                                        <select>
                                            <option>Select Doctor</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="input_boxes">
                                    <div class="input_box">
                                        <select>
                                            <option>2 Free Product Received</option>
                                            <option>Opt 1</option>
                                        </select>
                                    </div>
                                    <div class="filter_btn_box">
                                        <button>Filter</button>
                                    </div>
                                </div></div>
                            <div class="clr"></div>
                        </div>
                    </div>
                    <!-- patients_filter_box end -->
                </div>

        </div>
        <!-- /.row -->
    </div>
    <!-- patients_filter end -->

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
                            <a href="#">View All</a>
                        </div>
                    </div>
                </div>
                <div class="details_table">
                    <table>
                        <tbody>
                            <tr>
                                <th>#UID</th>
                                <th>USER DETAILS</th>
                                <th>REG DATE</th>
                                <th>DOCTOR</th>
                                <th>LOCATION</th>
                                <th>DOCUMENTS</th>
                                <th>SHIPMENTS</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                            <tr>
                                <td>GD 0045789</td>
                                <td>
                                    <div class="patient_name">Mr. Pravin Karjavkar </div>
                                    <div class="patient_info">
                                        <div class="address">219, Avdham Co op Society, Ram mandir Road, Goregaon west Mumbai - 400104</div>
                                        <div class="phone">Ph : 9326 030 343</div>
                                        <div class="email">Mail. jo.codzera@gmail.com</div>
                                    </div>
                                </td>
                                <td>12-05-2022</td>
                                <td>Dr. Jacob Antony</td>
                                <td>MWES104</td>
                                <td>
                                    <div class="first_purchase">
                                        <div class="sub_head">First Purchase</div>
                                        <div class="rx_pos">
                                            <div class="rx">
                                                <span class="done">Rx</span>
                                            </div>
                                            <div class="pos">
                                                <span class="done">POS</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="second_purchase">
                                        <div class="sub_head">Second Purchase</div>
                                        <div class="rx_pos">
                                            <div class="rx">
                                                <span class="not_done">Rx</span>
                                            </div>
                                            <div class="pos">
                                                <span class="not_done">POS</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="first_shipment">
                                        <div class="sub_head">First Shipment</div>
                                        <div class="shipment_status">
                                            <span class="done">Completed</span>
                                        </div>
                                    </div>
                                    <div class="second_shipment">
                                        <div class="sub_head">Second Shipment</div>
                                        <div class="shipment_status">
                                            <span>NA</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Admin Approval Completed</td>
                                <td>
                                    <a href="#" class="view_details">View Details</a><br>
                                    <a href="#" class="edit_details">Edit Details</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="table_pagination">
                    <ul>
                        <li><a href="#">Prev</a></li>
                        <li><a href="#">1</a></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">...</a></li>
                        <li><a href="#">6</a></li>
                        <li><a href="#">7</a></li>
                        <li><a href="#">Next</a></li>
                    </ul>
                </div>
            </div>

        </div>
        <!-- fourth_row end -->
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="last_row">
            
            <div class="left_section">
                All Rights Reserved @ <b>Kartavya Healtheon Private limited</b> and <br> <b>Galderma India private Limited</b>.
            </div>
            <div class="right_section">
                <div class="text">D’zine and Developed by <br> <b>Codzera Technologies Private Limited.</b> </div>
                <div class="codzera_logo">
                    <img src="images/codzera-logo.png">
                </div>
            </div>

        </div>
        <!-- last_row end -->
    </div>
    <!-- /.row -->


@endsection            