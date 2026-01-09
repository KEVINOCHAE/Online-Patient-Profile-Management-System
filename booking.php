<?php
session_start();
include "connect.php";



    $id = $_GET["id"];
   
     $datas = mysqli_query($con, "SELECT * FROM `doctor`  WHERE d_id='$id'");
     $ret = mysqli_fetch_array($datas);
     $id = $ret['d_id'];
     $d_name = $ret['dname'];


   $user_id  = $_SESSION['email'];
   $sq = mysqli_query($con, "SELECT * FROM patient WHERE email = '$user_id'");
   $re = mysqli_fetch_array($sq);
   $patient_id =$re['p_id'];
   $p_name =$re['name'];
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

<body>

   <div>
      <nav class="navbar navbar-light navbar-expand-md bg-dark navigation-clean-button">
         <div class="container-fluid"><a class="navbar-brand text-white" href="index.html"><i
                  class="fa fa-globe"></i>&nbsp;PPMS</a><button class="navbar-toggler" data-toggle="collapse"
               data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span
                  class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navcol-1">
               <ul class="nav navbar-nav ml-auto">

                   <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="patient.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-home"></i>&nbsp;<b>Dashboard</b></a></button></li>

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="doclist.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Doctor</b></a></button></li>
                            
                       

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="logout.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Sign Out</b></a></button></li>
                    </ul>
            </div>
         </div>
      </nav>
   </div>
<div class="login-darkx">
   <link rel="stylesheet" href="style.css">
   <div id="regbox">

      <form id="booking" enctype="multipart/form-data"  method="post">
         <h1>Book Appointment With</h1> <h4 style="color: green"> Dr. <?php echo $d_name ?></h4><br/>
   <div class="form-group">
         <input type="hidden" name="d_id" class="form-control" value="<?php echo $id?>" readonly />
         
      </div>
      <div class="form-group">
         <input type="hidden" name="p_id" class="form-control" value="<?php echo $patient_id ?>" placeholder="Email" required readonly />
         
      </div>
      <div class="form-group">
         <input type="hidden" name="p_name" class="form-control" value="<?php echo $p_name ?>" placeholder="Name" required />
        
      </div>
      
     
      
      <div class="form-group">
         
      </div>
      <div class="form-group">
         <select name="reason" class="form-control" required="required">

            <option value= "" default selected> -- Choose Option-- </option>
            <option >CT Scan</option>
            <option >MRI</option>
            <option >X-Ray</option>
            <option >Consultant</option>
         </select>
         <br>
      </div>
      <div class="form-group">
         <label for="form-control">Time :</label><br>
         <input type="time" name="time" class="form-control" placeholder="Time" required />
         <br>
      </div>
      <div class="form-group">
         <label for="form-control">Date :</label><br>
         <input type="date" name="date" class="form-control" placeholder="Date" required />
         <br>
      </div>
      <div class="form-group">
         <input type="submit" name="book" class="btn btn-lg btn-primary" style="margin-left: 150px" value="Submit" />
</div>
      </form>

      <?php

   if (isset($_POST['book'])) {
      //echo '<script type="text/javascript"> alert("Register button click")</script>';

      $p_id=$_POST['p_id'];
      $d_id=$_POST['d_id'];
      $p_name=$_POST['p_name'];
      $reason=strtoupper($_POST['reason']);
      $time=$_POST['time'];
      $date=$_POST['date'];
      $token =strtoupper(substr(md5(rand()), 0, 7));


 $query1 = "INSERT INTO booking (p_id, p_name, d_id, reason,  time, date, token ) VALUES ('$p_id','$p_name','$d_id','$reason','$time',  '$date', '$token')";


            $query_run = mysqli_query ($con,$query1);
            if ($query_run) {
               echo '<script type="text/javascript"> alert("Successful !!")</script>';
               exit();
            }
            
             else {
         echo '<script type="text/javascript"> alert("Error Try Again !!")</script>';


         }

      
     
      }
   

mysqli_close($con);

    ?>

   </div>

</body>

</html>