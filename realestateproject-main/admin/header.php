<?php
session_start();
require("config.php");
////code
 
if(!isset($_SESSION['auser']))
{
	header("location:index.php");
}
?>  
  <div class="header">
			
				<!-- Logo -->
                <div class="header-left">
                    <a href="dashboard.php" class="logo">
						<img src="assets/img/logo copy 2.png" alt="Logo">
					</a>
					<a href="dashboard.php" class="logo logo-small">
						<img src="assets/img/logo copy_01.png" alt="Logo" width="20" height="20">
					</a>
                </div>
				<!-- /Logo -->
				
				<a href="javascript:void(0);" id="toggle_btn">
					<i class="fe fe-text-align-left"></i>
				</a>
				

				
				<!-- Mobile Menu Toggle -->
				<a class="mobile_btn" id="mobile_btn">
					<i class="fa fa-bars"></i>
				</a>
				<!-- /Mobile Menu Toggle -->
				
				<!-- Header Right Menu -->
				<ul class="nav user-menu">

					
					<!-- User Menu -->
					<h4 style="color:white;margin-top:13px;text-transform:capitalize;"><?php echo $_SESSION['auser'];?></h4>
					<li class="nav-item dropdown app-dropdown">
						<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
							<span class="user-img"><img class="rounded-circle" src="assets/img/profiles/avatar-01.png" width="31" alt="Ryan Taylor"></span>
						</a>
						
						<div class="dropdown-menu">
							<div class="user-header">
								<div class="avatar avatar-sm">
									<img src="assets/img/profiles/avatar-01.png" alt="User Image" class="avatar-img rounded-circle">
								</div>
								<div class="user-text">
									<h6><?php echo $_SESSION['auser'];?></h6>
									<p class="text-muted mb-0">Менежер</p>
								</div>
							</div>
							<a class="dropdown-item" href="profile.php">Профайл</a>
							<a class="dropdown-item" href="logout.php">Гарах</a>
						</div>
					</li>

					<!-- /User Menu -->
					
				</ul>
				<!-- /Header Right Menu -->
				
            </div>
			
			<!-- header --->
			
			
			
						<!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
							<li class="menu-title"> 
								<span>Нүүр</span>
							</li>
							<li> 
								<a href="dashboard.php"><i class="fe fe-home"></i> <span>Хянах самбар</span></a>
							</li>
							
							<li class="menu-title"> 
								<span>Бүртгэл, нэвтрэх</span>
							</li>
						
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Бүртгэх </span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="index.php"> Нэвтрэх </a></li>
									<li><a href="register.php"> Бүртгүүлэх </a></li>
									
								</ul>
							</li>
							<li class="menu-title"> 
								<span>Хэрэглэгчид</span>
							</li>
						
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Хэрэглэгчид </span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="adminlist.php"> Менежер </a></li>
									<li><a href="userlist.php"> Үйлчлэгчид </a></li>
									<li><a href="useragent.php"> Агентууд </a></li>
									<li><a href="userbuilder.php"> Хамтрагчид </a></li>
								</ul>
							</li>
						
							<li class="menu-title"> 
								<span>Property</span>
							</li>
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Үл хөдлөх хөрөнгө</span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="propertyadd.php"> Зар нэмэх</a></li>
									<li><a href="propertyview.php"> Зар үзэх </a></li>
									
								</ul>
							</li>
							
							<li class="menu-title"> 
								<span>Харьяа</span>
							</li>
						
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span>Харьяа</span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="stateadd.php"> Дүүрэг харьяа </a></li>
									<li><a href="cityadd.php"> Хот, аймаг </a></li>
								</ul>
							</li>
							
							<li class="menu-title"> 
								<span>Хүсэлт</span>
							</li>
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Хүсэлт </span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="contactview.php"> Холбогдох </a></li>
									<li><a href="feedbackview.php"> Хүсэлт  </a></li>
								</ul>
							</li>
							<li class="menu-title"> 
								<span>Бидний тухай</span>
							</li>
							<li class="submenu">
								<a href="#"><i class="fe fe-user"></i> <span> Бидний тухай </span> <span class="menu-arrow"></span></a>
								<ul style="display: none;">
									<li><a href="aboutadd.php"> Бидний тухай </a></li>
									<li><a href="aboutview.php"> Бидний тухай жагсаалт </a></li>
								</ul>
							</li>
							
						</ul>
					</div>
                </div>
            </div>
			<!-- /Sidebar -->
