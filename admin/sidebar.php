  <aside>

          <div id="sidebar"  class="nav-collapse ">

              <ul class="sidebar-menu" id="nav-accordion">
              
                  <p class="centered"><a href="#"><img src="assets/img/ui-sam.jpg" class="img-circle" width="60" height="70"></a></p>
                  <h5 class="centered"><?php echo $_SESSION['login'];?><br><i style="color: #000;font-family: times new roman; font-size: 12px">Super Admin</h5></i>

                  <li class="mt">
                      <a href="home.php">
                          <i class="fa fa-building"></i>
                          <span>Dashboard</span>
                      </a>
                  </li>  
                  <li class="sub-menu">
                      <a href="change-password.php">
                          <i class="fa fa-file"></i>
                          <span>Change Password</span>
                      </a>
                  </li>

                  <li class="sub-menu">
                      <a href="manage-doctors.php" >
                          <i class="fa fa-users"></i>
                          <span>Manage Doctors</span></a>
                   
                  </li>

                  <li class="sub-menu">
                      <a href="manage-patients.php" >
                          <i class="fa fa-users"></i>
                          <span>Manage Patients</span></a>
                   
                  </li>

              
              
                 <li class="mt">
                      <a href="logout.php" >
                         <b style="color: red; font-size: 20px"> <i class="fa fa-log-out"></i>
                          Logout</b></a>
                   
                  </li>
              </ul>
          </div>
      </aside><section/>