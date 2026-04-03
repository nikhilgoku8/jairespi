
<?php $userType = Session::get('userType'); ?>

<!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">

            <div class="header_bar">
                <div class="logo_box">
                    <div class="logo">
                        <img src="admin/assets/images/logo.png">
                    </div>
                </div>
                <!-- <div class="orange_filled_btn"><button id="dark_mode">Dark Mode Toggle</button></div> -->
                <div class="right_section">
                    <div class="admin_info">
                        <div class="admin_name">Welcome <span> <?php echo e(Session::get('username')); ?></span></div>
                        <div class="last_login">
                            last login on <span><?php echo e(date('d-M-Y H:i', strtotime(Session::get('last_login')))); ?></span>
                        </div>
                    </div>
                    <!-- <div class="purple_hollow_btn">
                        <a>My Roles</a>
                    </div> -->
                    <!-- <div class="blue_hollow_btn">
                        <a>Sign Out</a>
                    </div> -->

                    <ul class="nav navbar-top-links navbar-right">
                        
                        <!-- /.dropdown -->
                        <li class="dropdown">
                            <a class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-user">
                                <!-- <li><a><i class="fa fa-key fa-fw"></i> Change Password</a></li>
                                <li class="divider"></li> -->
                                <li><a href="<?php echo e(url('gdppa/logout')); ?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                                </li>
                            </ul>
                            <!-- /.dropdown-user -->
                        </li>
                        <!-- /.dropdown -->
                    </ul>
                    <!-- /.navbar-top-links -->

                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand"><img src="admin/assets/images/logo_admin.png"></a>
                    </div>
                    <!-- /.navbar-header -->
                    
                </div>
            </div>

            

            <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="menu_header">
                            <!-- <div class="user_profile">
                                <span class="user_icon"><img src="admin/assets/images/user.png" width="40"></span>
                                <span class="user_name">Welcome Admin</span>
                            </div> -->
                            <div>Menu</div>
                        </li>
                        <?php if(in_array($userType, array('superadmin','manager','executive','warehouse_manager'))){ ?>
                            <li><a href="<?php echo e(url('gdppa/dashboard')); ?>" class="active"><i class="fa fa-line-chart" aria-hidden="true"></i> Dashboard</a></li>
                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin','manager'))){ ?>

                            <li>
                                <a><i class="fa fa-list-ul" aria-hidden="true"></i> Masters<span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level">
                                    <?php if(in_array($userType, array('superadmin'))){ ?>
                                        <li><a href="<?php echo e(url('gdppa/admins')); ?>">Admins</a></li>
                                    <?php } ?>
                                    <li><a href="<?php echo e(url('gdppa/abmmanagers')); ?>">ABM Manager</a></li>
                                    <li><a href="<?php echo e(url('gdppa/abm')); ?>">ABM</a></li>
                                    <li><a href="<?php echo e(url('gdppa/doctors')); ?>">Doctors</a></li>
                                    <li><a href="<?php echo e(url('gdppa/vendors')); ?>">Dispatch Vendors</a></li>
                                    <li><a href="<?php echo e(url('gdppa/countries')); ?>">Countries</a></li>
                                    <li><a href="<?php echo e(url('gdppa/states')); ?>">States</a></li>
                                    <li><a href="<?php echo e(url('gdppa/cities')); ?>">Cities</a></li>
                                    <li><a href="<?php echo e(url('gdppa/productcategories')); ?>">Product Categories</a></li>
                                </ul>
                                <!-- /.nav-second-level -->
                            </li>

                            <li><a href="<?php echo e(url('gdppa/products')); ?>" class="active"><i class="fa fa-medkit" aria-hidden="true"></i> Products</a></li>

                            <li>
                                <a><i class="fa fa-list-alt" aria-hidden="true"></i> Inventory<span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="<?php echo e(url('gdppa/productbatches')); ?>">Product Batches</a></li>
                                </ul>
                                <!-- /.nav-second-level -->
                            </li>

                            <li><a href="<?php echo e(url('gdppa/offers')); ?>" class="active"><i class="fa fa-link" aria-hidden="true"></i> Offers</a></li>

                        <?php } ?>
                        
                        <?php if(in_array($userType, array('superadmin','manager','executive'))){ ?>
                        <li>
                            <a><i class="fa fa-male" aria-hidden="true"></i> Patients<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo e(url('gdppa/patients/create')); ?>">Add New Patient</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients')); ?>">All Patients</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/viaLinkPatients')); ?>">Patients via Link</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/enrolledPatients')); ?>">Enrolled Patients</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/registeredPatients')); ?>">Pending Enrolment Patients</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/waitingApprovalsPatients')); ?>">Waiting For Approval</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/dropoutPatients')); ?>">Dropout Patients</a></li>
                                <li><a href="<?php echo e(url('gdppa/patients/dropoutRequests')); ?>">Dropout Requests</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <!-- <li><a href="<?php echo e(url('gdppa/followups')); ?>" class="active"><i class="fa fa-history" aria-hidden="true"></i> Followups</a></li> -->

                        <li>
                            <a><i class="fa fa-file-text-o" aria-hidden="true"></i> POP<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo e(url('gdppa/pop/all')); ?>">All</a></li>
                                <li><a href="<?php echo e(url('gdppa/pop/pending')); ?>">Approval Pending</a></li>
                                <li><a href="<?php echo e(url('gdppa/pop/approved')); ?>">Approved</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>

                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin','manager','executive','warehouse_manager'))){ ?>
                        <li>
                            <a><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Orders<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo e(url('gdppa/orders')); ?>">All Orders</a></li>
                                <li><a href="<?php echo e(url('gdppa/orders/pending')); ?>">Orders Pending</a></li>
                                <li><a href="<?php echo e(url('gdppa/orders/dispatched')); ?>">Orders Dispatched</a></li>
                                <li><a href="<?php echo e(url('gdppa/orders/delivered')); ?>">Orders Delivered</a></li>
                                <li><a href="<?php echo e(url('gdppa/orders/cancelled')); ?>">Orders Cancelled</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin'))){ ?>
                        <li>
                            <a><i class="fa fa-user" aria-hidden="true"></i> System Users<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/superadmin')); ?>">Admins</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/manager')); ?>">Managers</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/executive')); ?>">Care Executives</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/warehouse_manager')); ?>">Warehouse Managers</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/digital_executor')); ?>">Digital Executor</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/yoga')); ?>">Yoga</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/dietician')); ?>">Dietician</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/physiotherapist')); ?>">Physiotherapist</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/spirometry')); ?>">Spirometry</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/psychologist')); ?>">Psychologist</a></li>
                                <li><a href="<?php echo e(url('gdppa/admins/usertype/client')); ?>">Clients</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin','manager','executive'))){ ?>
                        <li>
                            <a><i class="fa fa-history" aria-hidden="true"></i> Tasks<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks')); ?>">All</a></li> -->
                                <li><a href="<?php echo e(url('gdppa/tasks/pending')); ?>">Pending</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/completed')); ?>">Completed</a></li>
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks/upcoming')); ?>">Upcoming</a></li> -->
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <li>
                            <a><i class="fa fa-history" aria-hidden="true"></i>Registered Patients Tasks<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks')); ?>">All</a></li> -->
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-pending')); ?>">Pending</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-done')); ?>">Done</a></li>
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-follow-up')); ?>">Follow Up</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-completed')); ?>">Completed</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-no-call')); ?>">No Call</a></li> -->
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <li>
                            <a><i class="fa fa-history" aria-hidden="true"></i>Appointment Reminders Tasks<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks')); ?>">All</a></li> -->
                                <li><a href="<?php echo e(url('gdppa/tasks/appointment-reminders')); ?>">Pending</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/appointment-reminders-completed')); ?>">Completed</a></li>
                                <!-- <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-follow-up')); ?>">Follow Up</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-completed')); ?>">Completed</a></li>
                                <li><a href="<?php echo e(url('gdppa/tasks/registered-patients-no-call')); ?>">No Call</a></li> -->
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin','manager','executive','digital_executor','yoga','dietician','physiotherapist','spirometry','psychologist'))){ ?>
                        <li>
                            <a><i class="fa fa-history" aria-hidden="true"></i> Appointments<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <?php if(in_array($userType, array('superadmin','manager'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/appointments')); ?>">All</a></li>
                                <?php } ?>
                                
                                <?php if(in_array($userType, array('superadmin','manager','executive','digital_executor'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/digital')); ?>" class="active">Digital</a></li>
                                    <li><a href="<?php echo e(url('gdppa/digital/others')); ?>" class="active">Digital - Others (<b>&lt;</b>Today)</a></li>
                                    <li><a href="<?php echo e(url('gdppa/digital/completed')); ?>" class="active">Digital - Completed</a></li>
                                <?php } ?>
                                <?php if(in_array($userType, array('superadmin','manager','executive','yoga'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/yoga')); ?>" class="active">Yoga Sessions</a></li>
                                <?php } ?>
                                <?php if(in_array($userType, array('superadmin','manager','executive','dietician'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/dietician')); ?>" class="active">Dietician</a></li>
                                <?php } ?>
                                <?php if(in_array($userType, array('superadmin','manager','executive','physiotherapist'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/physio')); ?>" class="active">Physiotherapist</a></li>
                                <?php } ?>
                                <?php if(in_array($userType, array('superadmin','manager','executive','spirometry'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/spirometry')); ?>" class="active">Spirometry</a></li>
                                <?php } ?>
                                <?php if(in_array($userType, array('superadmin','manager','executive','psychologist'))){ ?>
                                    <li><a href="<?php echo e(url('gdppa/psychologist')); ?>" class="active">Psychologist</a></li>
                                <?php } ?>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php } ?>
                        

                        <?php if(in_array($userType, array('superadmin','manager','executive'))){ ?>
                            <li><a href="<?php echo e(url('gdppa/adverse')); ?>" class="active"><i class="fa fa-fire" aria-hidden="true"></i> Adverse</a></li>
                        <?php } ?>

                        <?php if(in_array($userType, array('superadmin','manager','client'))){ ?>
                            <!-- <li><a href="<?php echo e(url('gdppa/clientdashboard')); ?>/?year=<?php echo e(date('Y')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> Enrolment Overview</a></li>
                            <li><a href="<?php echo e(url('gdppa/clientdashboard/abmwise_enrolment')); ?>/?year=<?php echo e(date('Y')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> ABM wise Enrolment</a></li>
                            <li><a href="<?php echo e(url('gdppa/clientdashboard/zonewise_enrolment')); ?>/?year=<?php echo e(date('Y')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> Zone wise Enrolment</a></li>
                            <li><a href="<?php echo e(url('gdppa/clientdashboard/orders_dispatched')); ?>/?year=<?php echo e(date('Y')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> Orders Dispatched</a></li>
                            <li><a href="<?php echo e(url('gdppa/clientdashboard/dropout')); ?>/?year=<?php echo e(date('Y')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> Dropout Patients</a></li> -->
                        <?php } ?>
                        
                        <li><a href="<?php echo e(url('gdppa/clientdashboard')); ?>"><i class="fa fa-bar-chart" aria-hidden="true"></i> Dashboard</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/patients')); ?>"><i class="fa fa-male" aria-hidden="true"></i> Patients</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/doctorwise_enrol')); ?>"><i class="fa fa-male" aria-hidden="true"></i>Doctorwise Enrolment</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/mewise_enrol')); ?>"><i class="fa fa-male" aria-hidden="true"></i> ME wise Registration</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/jairespi_eduwise_enrol')); ?>"><i class="fa fa-male" aria-hidden="true"></i> Jairespi Educatorwise Registration</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/enrol_vs_drop')); ?>"><i class="fa fa-male" aria-hidden="true"></i> Enrolment / Dropout</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/ecodewise_top_reg')); ?>"><i class="fa fa-male" aria-hidden="true"></i> Top Registrations (Ecode)</a></li>
                        <li><a href="<?php echo e(url('gdppa/clientdashboard/ecodewise_top_state')); ?>"><i class="fa fa-male" aria-hidden="true"></i> Top Performing States (Ecode)</a></li>
                        
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>

        <script>
            // $('#dark_mode').on('click',function(){
            //     $('html').css({"filter":"invert(1)"});
            // });

            // Check for saved theme preference on page load
            $(document).ready(function() {
              const savedTheme = localStorage.getItem('theme');
              if (savedTheme === 'dark') {
                $('html').addClass('dark-mode');
              }
            });
            
            $('#dark_mode').on('click', function() {
              // Toggle the filter on and off
              $('html').toggleClass('dark-mode');
              
              // You can also store the preference in localStorage, like this:
              const isDark = $('html').hasClass('dark-mode');
              localStorage.setItem('theme', isDark ? 'dark' : 'light');
            });

        </script><?php /**PATH C:\laragon\www\jairespi\resources\views/admin/layout/navigation.blade.php ENDPATH**/ ?>