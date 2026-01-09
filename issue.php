<?php
session_start();
include "connect.php";

$user = $_GET["id"];

$result = mysqli_query($con,"SELECT `p_id`, `email`, `pic`, `name`, `age`, `sex`, `primaryD`, 'patient_id' FROM `patient` WHERE p_id = '$user'");
$retrive = mysqli_fetch_array($result);

///print_r($retrive);

$id = $retrive['p_id'];
$image = $retrive['pic'];
$name = $retrive['name'];
$email = $retrive['email'];
$age = $retrive['age'];
$sex = $retrive['sex'];
$pd = $retrive['primaryD'];
$patient_id = $retrive['patient_id'];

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
                            <a class="nav-link" href="doctor.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-home"></i>&nbsp;<b>Dashboard</b></a></button></li>

                        
                            
                      

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px" onClick="return confirm ('Confirm Exit')">
                            <a class="nav-link" href="logout.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Sign Out</b></a></button></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <?php
$email = $_SESSION['email'];
$sql = mysqli_query($con, "SELECT * FROM doctor WHERE email = '$email' ");
$result1 = mysqli_fetch_array($sql);
$doc = $result1['dname'];
    ?>
    <div class="login-darkx">
    <link rel="stylesheet" href="style.css">
    <div id="regbox">

        <form id="registrationpage" enctype="multipart/form-data"  method="post">
            <h1 style="color: indigo">Issue Prescription </h1>
            
            <div class="form-group" >
            <input type="hidden" name="p_id"  value="<?php echo $id ;?>" class="form-control"  />
            <br>
        </div>
        <div class="form-group">
            <input type="text" name="cdiagno" class="form-control" placeholder="Current Diagnosis" required />
            <br>
        </div>
        <div class="form-group">
            <input type="hidden" name="sex" value="<?php echo $sex ?>" class="form-control" placeholder="Sex" readonly/>
            
        </div>
        <div class="form-group">
            <input type="text" name="diagno" class="form-control" placeholder="Diagnostic Tests Required" required />
            <br>
        </div>
        <div class="form-group">
            <input type="text" name="med" class="form-control" placeholder="Medicines and Corresponding Doses" required />
            <br>
        </div>
            <div class="form-group">
            <input type="hidden" name="dname"  value="<?php echo $doc; ?>" class="form-control" placeholder="Doctor's Name" required />
            
        </div>
      
        
        <div class="form-group">
            <label style="color: grey"> Time :</label><br>
            <input type="time" name="time" class="form-control" placeholder="Current Date" required />
            <br>
        </div>

        <div class="form-group">
            <label style="color: grey">Next Date to Visit :</label><br>
            <input type="date" name="ndate" class="form-control" placeholder="Next Date to Visit" required />
            <br>
        </div>
<div class="form-group">
            <button type="submit" name="issue" style="margin-left: 50px" class="btn-lg btn-outline-primary" value="Submit"><i class="fa fa-check"></i>Issue Prescription</button>

 <button class="btn-lg btn btn-outline-danger" style="margin-left: 50px">
     <a href="doctor.php?"><i class="fa fa-sign-out"></i>Cancel</a>
 </button>
          </div>  

        </form>

        <?php

if (isset($_POST['issue'])) {
      //echo '<script type="text/javascript"> alert("Register button click")</script>';

      $p_id=$_POST['p_id'];
      $cdiagno=$_POST['cdiagno'];
      $sex=$_POST['sex'];
      $diagno=$_POST['diagno'];
      $med=$_POST['med'];
      $dname=ucwords($_POST['dname']);
      $time=$_POST['time'];
      
      $ndate=$_POST['ndate'];

        $query1 = "INSERT INTO `issue` (`p_id`, `cdiagno`, `sex`, `diagno`, `med`, `dname`,  `time`, `ndate`) VALUES ('$p_id','$cdiagno','$sex','$diagno','$med','$dname','$time','$ndate' )";


            $query_run = mysqli_query ($con,$query1);
            if ($query_run) {
                echo '<script type="text/javascript"> alert("Prescription Issued Successfully !!")</script>';
              exit();  
            }
            else {
                echo (mysqli_error($con));
               //echo '<script type="text/javascript"> alert("!! Error !!")</script>';
            }
    

}

mysqli_close($con);

    ?>

    </div>

</body>

</html>