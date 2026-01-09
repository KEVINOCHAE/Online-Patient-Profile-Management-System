<?php
session_start();
include "../connect.php";

error_reporting(0);

if(strlen($_SESSION['id'])==0)
  { 
header('location:logout.php');
}
else{
$user = $_GET["uid"];
$result = mysqli_query($con,"SELECT `d_id`, `email`, `password`, `dname`,'pic',`phone`, `dfield` FROM `doctor` WHERE d_id = '$user'");
$retrive = mysqli_fetch_array($result);

//print_r($retrive);

$id = $retrive['d_id'];
$name = $retrive['dname'];
$dfield = $retrive['dfield'];
$phone = $retrive['phone'];
$pic = $retrive['pic'];
$email =$retrive['email'];
include 'includes/header.php';
include 'sidebar.php';
?>
 <section id="main-content" style="margin-top: 50px">
          <section class="wrapper">
            <h3 style="font-family: times new roman"><i class="fa fa-angle-right"></i> DR. <?php echo strtoupper( $name)  ?>'s PROFILE</h3><br/>
        <div class="row">
        
                  
                    
                  <div class="col-md-12">


                                <h3 style=" padding: 5PX;font-family: Berlin Sans FB Demi; color: indigo">ID :<span style="color: #999"> # <?php echo $id ?></span></h3>
                                <h5 style=" padding: 5PX;font-family: Berlin Sans FB Demi; color: indigo">EMAIL :<span style="color: #999"> <?php echo $email;?></span></h5>
                                <h5 style="  padding: 5PX;font-family: Berlin Sans FB Demi; color: indigo">FIELD :<span style="color: #999"> <?php echo strtoupper($dfield);?></span></h5>
                                <h5 style="  padding: 5PX;font-family: Berlin Sans FB Demi; color: indigo">CONTACT :<span style="color: #999"> +254<?php echo strtoupper($phone);?></span></h5>
                                
                              
                               <hr>
                              
                            </div>
                        </div>
     
                         <?php
       $sql = mysqli_query($con, "SELECT * FROM booking WHERE d_id = '$id' AND status = '3'");
       $sql2 = mysqli_query($con, "SELECT * FROM booking WHERE d_id = '$id' AND status = '0'");
      
      ?>

      <?php

    

    $id=intval($_GET['a_id']);
    $query=mysqli_query($con,"update booking set status='1' where id='$id'");
   
   $id=intval($_GET['ar_id']);
    $query=mysqli_query($con,"update booking set status='4' where id='$id'");
   
       ?>
<?php include'includes/messages.php'; ?>

<div class="container">
        
                <h4 class="card-title" style="color: Red">Declined Requests<br></h4><br>

<div class="table-responsive-sm table-bordered">

    <table class="table table-striped table-bordered table-hover">
                                     
                <thead>
                  
              <a href="doc-profile.php?uid=<?php echo $user ?>"><button class="btn btn-outline-success" style="margin-left: 20px">Pending Requests   </button></a>

                  
              <a href="#" style="color: white"><button class="btn btn-success" style="margin-left: 25px">Declined Requests   </button></a>
              
              <a href="a-approved_requests.php?uid=<?php echo $user ?>"><button class="btn btn-outline-info" style="margin-left: 25px"> Approved Requests   </button></a>
             
              <a href="a-completed_requests.php?uid=<?php echo $user ?>"> <button class="btn btn-outline-primary" style="margin-left: 25px"> Completed Requests </button> </a>  
                 <th>#</th>
                 <th>Request Code</th>
                    <th>Patient</th>
                    <th> Subscription</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th colspan="2">Action</th>
                
                </thead>
                <tfoot style="margin-bottom: 400px"><th>#</th>
                  <th>Request Code</th>
                    <th>Patient</th>
                    <th> Subscription</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th colspan="2">Action</th></tfoot>
                <tbody>

    <?php
    foreach ($sql as $key => $value)
     {
       
    ?>
    <tr>
      <td>
        <?php echo $key + 1?>
            
        </td>
        <td>
        <?php echo $value['token'];?>
            
        </td> 
       <td>
        <?php echo ucwords($value['p_name']);?>
            
        </td>
       <td>
        <?php echo $value['reason'];?>
            
        </td> 
     
       <td>
        <?php echo $value['time'];?>
            
        </td> 
       <td>
        <?php echo $value['date'];?>
            
        </td>
       
        <td>
            <a href="declined_requests.php?a_id=<?php echo htmlentities($value['id']);?>" title=" Reconsider & Approve this Request"> <button class="btn-outline-primary">Reconsider </button></a>
        </td>

        <td> 
            <a href="declined_requests.php?ar_id=<?php echo htmlentities($value['id']);?>" title="Archive Request"> <button class="btn-outline-danger">Archive</button></a> 
        </td>

    </tr>
   <?php
};?>
</tbody>
                <?php
$pres = mysqli_query($con, "SELECT * from issue WHERE p_id=$id");
                ?>
                
                <tbody>
                    <?php foreach ($pres as $key => $pre)
                    {?>
                  <tr> 
                    <td><?php echo $cdiagno ;?></td>
                    <td><?php echo $diagno ; ?></td>
                    <td><?php echo $med ?></td>
                    <td><?php echo $dname ?></td>
                    <td><?php echo $time ?></td>
                    <td><?php echo $cdate ?></td>
                    <td><?php echo $ndate ?></td>
</tr>
<?php
};?>
                </tbody>
            </table>   
</div>
                    </div></div>
        
<footer>
    <div class="container">
                <div class="row">
                    
                    <div class="col item social"><a href="#"><i class="icon ion-social-facebook"></i></a><a href="#"><i
                                class="icon ion-social-twitter"></i></a><a href="#"><i
                                class="fa fa-snapchat"></i></a><a href="#"><i
                                class="icon ion-social-instagram"></i></a></div>
                </div>
    <p class="copyright">
       <p class="copyright" style="margin-left: 300px">PPMS © Kevin Ochae 2020. All Rights Reserved</p>
    </p>
</div>
</footer>
    <script src="assets/script/jquery.min.js"></script>
    <script src="assets/script/bootstrap.bundle.min.js"></script>
    <script src="assets/script/jquery.dataTables.min.js"></script>
    <script src="assets/script/dataTables.bootstrap.min.js"></script>
</body>

</html>
<?php } ?>