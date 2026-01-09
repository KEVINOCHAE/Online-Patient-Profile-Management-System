<?php
session_start();
include "../connect.php";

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


<body>

   
   <?php include 'includes/header.php';
include 'sidebar.php';
?> 

   
      <section id="main-content">
          <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i> Issue Prescription </h3>
                <div class="row">
                
                  
                      
                  <div class="col-md-12">
                      

        <form id="registrationpage" enctype="multipart/form-data"  method="post">
            
            
            <div class="form-group" >
            <input type="hidden" name="p_id"  value="<?php echo $id ;?>" class="form-control"  />
            <br>
        </div>
        <div class="form-group">
            <div class="col-sm-10">
            <input type="text" name="cdiagno" class="form-control" placeholder="Current Diagnosis" required />
            <br>
        </div>
        <div class="form-group">
            <div class="col-sm-10">
            <input type="hidden" name="sex" value="<?php echo $sex ?>" class="form-control" placeholder="Sex" readonly/>
            
        </div>
        <div class="form-group">
            <div class="col-sm-10">
            <input type="text" name="diagno" class="form-control" placeholder="Diagnostic Tests Required" required />
            <br>
        </div>
        <div class="form-group">
            <div class="col-sm-10">
            <input type="text" name="med" class="form-control" placeholder="Medicines and Corresponding Doses" required />
            <br>
        </div>
            <div class="form-group">
                <div class="col-sm-10">
            <input type="hidden" name="dname"  value="Admin" class="form-control" placeholder="Doctor's Name" required />
            
        </div>
      
        
        <div class="form-group">
            <div class="col-sm-10">
            <label style="color: grey"> Time :</label><br>
            <input type="time" name="time" class="form-control" placeholder="Current Date" required />
            <br>
        </div>

        <div class="form-group">
            <div class="col-sm-10">
            <label style="color: grey">Next Date to Visit :</label><br>
            <input type="date" name="ndate" class="form-control" placeholder="Next Date to Visit" required />
            <br>
        </div>
<div class="form-group">
    <div class="col-sm-10">
            <button type="submit" name="issue" style="margin-left: 50px" class="btn-lg btn-outline-primary" value="Submit"><i class="fa fa-check"></i>Issue Prescription</button>

 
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
</section>
      </section></section>
</body>

</html>