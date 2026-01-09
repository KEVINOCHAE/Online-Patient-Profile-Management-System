<?php
session_start();
include "connect.php";

error_reporting(0);
 $email=$_SESSION['email'];
if(strlen($_SESSION['email'])==0)
  { 
header('location:login.php');
}
else{

$result = mysqli_query($con,"SELECT `d_id`, `email`, `password`, `dname`,'pic',`phone`, `dfield` FROM `doctor` WHERE email = '$email'");
$retrive = mysqli_fetch_array($result);

//print_r($retrive);

$id = $retrive['d_id'];
$name = $retrive['dname'];
$dfield = $retrive['dfield'];
$phone = $retrive['phone'];
$pic = $retrive['pic'];

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPMS</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
    <style>
    .dropbtn {
  background-color: inherit;
  color: white;
  padding: 16px;
  font-size: 16px;
  border: none;
}

.dropdown {
  position: relative;
  display: inline-block;
  color: white;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: grey;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {background-color: #ddd;}

.dropdown:hover .dropdown-content {display: block;}

.dropdown:hover .dropbtn {background-color: inherit;}

  </style>
</head>

<body style="background-image:url(assets/img/doc.jpg);background-attachment: fixed;">
    <div>
        <nav class="navbar navbar-light navbar-expand-md bg-dark navigation-clean-button">
            <div class="container-fluid"><a class="navbar-brand text-white" href="index.html"><i
                        class="fa fa-globe"></i>&nbsp;PPMS</a><button class="navbar-toggler" data-toggle="collapse"
                    data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span
                        class="navbar-toggler-icon">
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <div>


        <div class="container">

            <div class="col-md-12" id="profile-info">

                <div class="card" style="width:950px; margin-top:20px;">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body" style="padding-top:20px; padding-left : 30px; h5">
                                
                                <h2 style=" font-family: arial; color: indigo">
                                PPMS DOCTOR DASHBOARD</h2>
                                
                                <hr>
                               
                                <h5 style="font-family: Berlin Sans FB Demi; color: lightgreen">EMAIL : <?php echo $email;?></h5>
                                <h5 style="font-family: Berlin Sans FB Demi; color: indigo">FIELD : <?php echo strtoupper($dfield);?></h5>
                                <h5 style="font-family: Berlin Sans FB Demi; color: indigo">CONTACT : +254<?php echo strtoupper($phone);?></h5>
                                
                                <br>
                               <hr>
                               

                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       <br/>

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


<div class="container">
        <div class="card bg-light"  style="width: 950px; margin-top: 10px; margin-top: 10px; margin-bottom: 80px">
            <div class="card-body">
                <h4 class="card-title" style="color: Red">Declined Requests<br></h4><br>

<div class="table-responsive-sm table-bordered">

    <table class="table table-striped table-bordered table-hover ">
                                     
                <thead>
                  
              <a href="doctor.php"><button class="btn btn-outline-success" style="margin-left: 20px">Pending Requests   </button></a>

                  
              <a href="declined_requests.php" style="color: white"><button class="btn btn-success" style="margin-left: 25px">Declined Requests   </button></a>
              
              <a href="approved_requests.php"><button class="btn btn-outline-info" style="margin-left: 25px"> Approved Requests   </button></a>
             
              <a href="completed_requests.php"> <button class="btn btn-outline-primary" style="margin-left: 25px"> Completed Requests </button> </a>  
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
            <a href="declined_requests.php?a_id=<?php echo htmlentities($value['id']);?>" title="Approve this Request"> <button class="btn-outline-primary">Reconsider & Approve </button></a>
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
        <div class="container" id="doctor">
            <div class="col-md-10" style="padding:10px; margin-left: 1px;">
                <h2 class="text-center" style="color:#FFF; padding-bottom: 20px;">Patient List</h2>
                <ul class="list-group" style="margin-bottom: 100px">

                    <?php

$datas = mysqli_query($con, "SELECT `name`,`p_id` FROM `patient`");


foreach($datas as $key => $data)
{ ?>

                    <li class="list-group-item" style=" width: 940px;margin-left: -20px">
                        <a class="text-monospace" href="profile.php?id=<?php echo $data['p_id'];?>"
                            style="color:#17202A; font-size: 18px; width: 940px "><i class="fa fa-user-circle">

                            </i>&nbsp;<?php echo $data['name'];?>
                        </a>
                    </li>

                    <?php
        };
        ?>
                </ul>
            </div>
        </div>
    </div>
<footer>
    <div class="container">
                <div class="row">
                    
                    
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