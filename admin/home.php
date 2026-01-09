<?php
session_start();
error_reporting(0);
include'../connect.php';
//Checking session is valid or not
if (strlen($_SESSION['id']==0)) {
  header('location:logout.php');
  } else {



 

include 'includes/header.php';
include 'sidebar.php';
?>
   
 
   

       
<section id="main-content">
          <section class="wrapper">
          </br>
        <div class="row">
         <div class="col-md-12">
                
                 
                                    

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                All Doctors</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
  <?php $query=mysqli_query($con,"Select * from  doctor");
$usercounts=mysqli_num_rows($query);

?> </div>  <span class="count"><?php echo "$usercounts";  ?></span>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                All Patients</div>
         <div class="h5 mb-0` font-weight-bold text-gray-800">
          <?php $query=mysqli_query($con,"Select * from  patient");
$patients=mysqli_num_rows($query);
echo $patients;
?>
                                       </div> </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pending Tasks</div>
                                               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
 <?php $query=mysqli_query($con,"Select * from  booking where status= '0' ");
$pbooking=mysqli_num_rows($query);
echo $pbooking;
?></div>
  
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-building fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                              Tasks in progress</div>
                                               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
 <?php $query=mysqli_query($con,"Select * from  booking where status = '1'");
$books=mysqli_num_rows($query);
echo $books;
?>
</div>
  
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div></div>

                    


                        </div>
                        <div class="col-lg-12 mb-4">

                        
                                  
                               
                              
                                    
                                </div>
                            </div>



                        </div>
                    

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script class="include" type="text/javascript" src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="assets/js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="assets/js/common-scripts.js"></script>
  <script>
      $(function(){
          $('select.styled').customSelect();
      });

  </script>
<script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

  </body>

</html>
<?php } ?>