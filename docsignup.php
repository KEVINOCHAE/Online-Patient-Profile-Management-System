<?php
include "connect.php";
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

<body style=" background-image:url(assets/img/doc.jpg);background-attachment: fixed;">

   <div>
      <nav class="navbar navbar-light navbar-expand-md bg-dark navigation-clean-button">
         <div class="container-fluid"><a class="navbar-brand text-white" href="index.html"><i
                  class="fa fa-globe"></i>&nbsp;PPMS</a><button class="navbar-toggler" data-toggle="collapse"
               data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span
                  class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navcol-1">
               <ul class="nav navbar-nav ml-auto">

             <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="index.html"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-home"></i>&nbsp;<b>Home</b></a></button></li>

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="doctors.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Doctor</b></a></button></li>
                            
                        <li class="dropdown" style="font-family: courier new">

              <button class="dropbtn" > <a href="#" class="glyphicon glyphicon-user dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              <b style="color: #fff"><i class="fa fa-drivers-license"></i>&nbsp; Sign Up </a></b></button> 
            <div class="dropdown-content">
              <a style="color: white; text-align: left;" href="registartion.php">Patient</a>
                
                <a style="color: white; text-align: left;" href=" docsignup.php">Doctor</a>
              
          </div>

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="login.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Login</b></a></button></li>
                    </ul>
            </div>
         </div>
      </nav>
   </div>

   
   <div id="regbox">
<div class="login-darka">
  <br><br><br>
      <form id="registrationpage" enctype="multipart/form-data" action="docsignup.php" method="post">
         <h1>Doctor Registration</h1>
          <div class="form-group">
         <input type="text" name="dname" class="form-control" placeholder="Name" required />
         <br>
       </div><div class="form-group">
         <input type="number" name="idno" class="form-control" placeholder="National Id No." required />
         <br>
       </div>
          <div class="form-group">
         <input type="text" name="email" class="form-control" placeholder="Email" required />
         <br>
      </div>
         <div class="form-group">
         <input type="password" name="password" class="form-control" placeholder="Password" required />
         <br>
       </div>
       <div class="form-group">
         <input type="password" name="cpassword" class="form-control" placeholder="Re-enter Password" required />
         <br>
      
       </div>
       
         <div class="form-group">
         <input type="number" name="age" class="form-control" placeholder="Age" />
         <br>
       </div>
         <div class="form-group">
         <select name="sex" class="form-control" style="color: grey" required="required">
           <option value="" default selected>Gender</option>
           <option value="M"> Male</option>
           <option value="F">Female</option>

         </select>
         <br>
       </div>
         
         <div class="form-group">
         <input type="text" name="phone" class="form-control" placeholder="phone" required />
         <br>
       </div>
         <div class="form-group">
         <input type="text" name="dfield" class="form-control" placeholder="Field" />
         <br>
       </div>

         <div class="form-group">
         <label>Qualification Documents</label>
           <select name="doctype" class="form-control" style="color: grey" required="required">
           
           <option value="" default selected>Select Doc Type</option>
           <option > Certificate</option>
           <option >License</option>

         </select>
         <br>
            <label class="text-center"> Upload Document (Note: should be pdf,png,jgp formats only)</label><br>
         <input type="file" name="pic"  placeholder="Picture" />
         <br>
       </div>
         <br>
         <div class="form-group">

         <button type="submit" name="signup" class=" btn btn-primary">Register</button>
</div>
      </form>

      <?php

   if (isset($_POST['signup'])) {
      
      $email=$_POST['email'];
      $password=sha1($_POST['password']);
      $cpassword=sha1($_POST['cpassword']);
      $idno =$_POST['idno'];
      $dname=$_POST['dname'];
      $age=$_POST['age'];
      $sex=$_POST['sex'];
      $phone = $_POST['phone'];
      $dfield= $_POST['dfield'];
      $doctype =$_POST['doctype'];
      
      $pic=$_FILES['pic']['name'];
      $picTmp=$_FILES['pic']['tmp_name'];
      $folder="imgs/";

      move_uploaded_file($picTmp,$folder.$pic);


      if ($password == $cpassword) {
         $query = "SELECT * FROM doctor WHERE email = '$email' ";

         $query_run = mysqli_query ($con,$query);

         if (mysqli_num_rows($query_run)>0) {
            //all ready a user
            echo '<script type="text/javascript"> alert("User Exists !!")</script>';
         }
         else {

           $query1 = "INSERT INTO doctor ( dname, idno, email, password, doctype, pic,  age, sex, phone, dfield) VALUES ('$dname', 'idno','$email','$password','$doctype', '$pic','$age','$sex','$phone', '$dfield')";


            $query_run = mysqli_query ($con,$query1);
            if ($query_run) {
               echo '<script type="text/javascript"> alert("Registration Successfull !!")</script>';
            }
            else {
               echo (mysqli_error($con));
               //echo '<script type="text/javascript"> alert("!! Error !!")</script>';
            }


         }

      }
      else {
         echo '<script type="text/javascript"> alert("Invalid Fields!!")</script>';
      }
   }

mysqli_close($con);

    ?>

   </div>

</body>

</html>