@extends('admin.layout.master')

@section('content')


<div class="row">
    <div class="col-lg-12">
        <div class="page-header my_style">
            <div class="left_section">
                <h1 class="">Welcome To Galderma-CRM</h1>
                <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Dashboard</a></li>
                </ul>    
            </div>
            
            <div class="right_section">                        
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
<div class="row">                       
    
        <div class="first_row">
            <div class="col-sm-3">
                <div class="my_panel box1">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Total Patients</span></div>
                        <div class="page_links">
                            <a href="#"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Enrolled Patients</div>
                            <div class="big_num">1336</div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Registered Patients </div>
                            <div class="big_num">698</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="my_panel box2">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Followup Calls</span></div>
                        <div class="page_links">
                            <a href="#"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Completed Calls</div>
                            <div class="big_num">4876</div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending Calls</div>
                            <div class="big_num">29</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="my_panel box3">
                    <div class="upper_sec">
                        <div class="sub_title"><span>Shipments</span></div>
                        <div class="page_links">
                            <a href="#"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                        </div>    
                    </div>
                    <div class="lower_sec">
                        <div class="num_text">
                            <div class="small_txt">Completed Shipments</div>
                            <div class="big_num">1059</div>
                        </div>
                        <div class="num_text">
                            <div class="small_txt">Pending Shipments </div>
                            <div class="big_num">78</div>
                        </div>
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
                        <a href="#">+</a>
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
                                <select>
                                    <option>Patients</option>
                                    <option>Lorem</option>
                                    <option>Lorem2</option>
                                    <option>Lorem3</option>
                                </select>
                            </div>
                        </div>
                        <div class="right_section">
                            <div class="month_year">
                                <a class="active" href="#">Month</a>
                                <a href="#">Year</a>
                            </div>
                        </div>
                    </div>
                    <div class="lower_sec">
                        <div class="chart_box">
                            <img src="https://via.placeholder.com/700x460">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="my_panel inventory_data">
                    <div class="upper_sec">
                        <div class="left_section">
                            <div class="title_text">
                                <div class="title">Inventory Data</div>
                                <div class="sub_title">Free Products in Stock</div>
                            </div>
                        </div>
                        <div class="right_section">
                            <div class="orange_filled_btn">
                                <a href="#">
                                    Add Inventory <span class="plus_icon">+</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="middle_sec">
                        <div class="left_info">
                            <div class="box">
                                <span class="big_num">119</span>
                                Units of Cetaphil In Stock
                            </div>                                        
                        </div>
                        <div class="right_info">
                            <div class="box">
                                <span class="big_num">41</span>
                                Units in Stock after today's Shipment
                            </div>
                        </div>
                    </div>
                    <div class="lower_sec">
                        <div class="updated_date">
                            Updated on <span>15-05-2022 @ 5.35 PM</span>
                        </div>
                        <div class="updated_by">
                            by <span>Nilesh Dhumale</span>
                        </div>
                    </div>
                </div>
                <div class="my_panel patients_eligibility">
                    <div class="upper_sec">
                        <div class="title_text">
                            <div class="title">Patients Eligibilty Data</div>
                            <div class="sub_title">Free Products eligibility data</div>
                        </div>
                    </div>
                    <div class="lower_sec">
                        <div class="three_boxes">
                            <div class="box">
                                <div class="box1">
                                    <div class="big_num">750</div>
                                    <div class="text">Patients Completed The 2 Free Products Offer</div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box2">
                                    <div class="big_num">386</div>
                                    <div class="text">Patients Eligible for 1 More Free  Products Offer</div>
                                </div>
                            </div>
                            <div class="box">
                                <div class="box3">
                                    <div class="big_num">364</div>
                                    <div class="text">Patients Eligible for 2 More Free Products Offer</div>
                                </div>
                            </div>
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
                            <a href="#">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="three_boxes">
                        <div class="box">
                            <div class="box1">
                                <div class="big_num">750</div>
                                <div class="text">Patients Approved By Manager</div>
                            </div>
                        </div>
                        <div class="box">
                            <div class="box2">
                                <div class="big_num">386</div>
                                <div class="text">Patients Waiting For Approval </div>
                            </div>
                        </div>
                        <div class="box">
                            <div class="box3">
                                <div class="big_num">126</div>
                                <div class="text">Patients Needs To Re-Upload Docs</div>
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
                            <a href="#">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="single_box purple_text">
                        <div class="big_num">11250</div>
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
                            <div class="title">Locations</div>
                            <div class="sub_title">Location Master Data</div>
                        </div>
                    </div>
                    <div class="right_section">
                        <div class="blue_filled_btn">
                            <a href="#">View All</a>
                        </div>
                    </div>
                </div>
                <div class="lower_sec">
                    <div class="single_box green_text">
                        <div class="big_num">15</div>
                        <div class="text">Location Details Available With The <b> Location Master Data</b></div>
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
        </div>

    </div>
    <!-- fourth_row end -->
</div>
<!-- /.row -->



@endsection