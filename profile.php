<?php
session_start();
include "connect.php";

$user = $_GET["id"];

$result = mysqli_query($con,"SELECT `p_id`, `email`, `pic`, `name`, `age`, `sex`, `primaryD` FROM `patient` WHERE p_id = '$user'");
$retrive = mysqli_fetch_array($result);

///print_r($retrive);

$id = $retrive['p_id'];
$image = $retrive['pic'];
$name = $retrive['name'];
$email = $retrive['email'];
$age = $retrive['age'];
$sex = $retrive['sex'];
$pd = $retrive['primaryD'];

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

    <div class="container">
        <div class="row">
            <div class="col">
                <div id="profile-info">
                    <div class="card bg-light" style="margin-top:20px; width:1080px;">
                        <div class="card-body" style="margin-left:20px;">
                            <h3  style="font-family: courier-new; color: green">PPMS PATIENT PROFILE</h3>
                            <img class="rounded-circle"
                                src="<?php echo "img/$image";?>" style="width:150px;height:150px;">
                            <h4 class="card-title" style="padding-top:20px; font-family: courier-new; font-size: 25px">Name:<?php echo ucwords($name);?></h4>
                            <h5 style="font-family: courier-new; font-size: 25px"> Email : <?php echo $email;?></h5>
                            <h style="font-family: courier-new; font-size: 25px"5>Age : <?php echo $age;?></h5>
                            <h5 style="font-family: courier-new; font-size: 25px">Sex &nbsp;: <?php echo ucwords($sex);?></h5>
                            
                            <button type="button" class="btn btn-danger"><a class="text-monospace" href="doctor.php"
                                    style="color:#ffffff;"><i class="fa fa-sign-out"></i>&nbsp;Back</a></button>
                        </div>
                    </div>
                    <br>
                </div>

            </div>
        </div>
    </div>

<?php 

$result2 = mysqli_query($con,"SELECT `p_id`, `cdiagno`, `sex`, `diagno`, `med`, `dname`, `time`, `cdate`, `ndate` FROM `issue` WHERE p_id = $id");
$retrive = mysqli_fetch_array($result2);

$p_id=$retrive['p_id'];
$cdiagno=$retrive['cdiagno'];
$sex=$retrive['sex'];
$diagno=$retrive['diagno'];
$med=$retrive['med'];
$dname=$retrive['dname'];
$time=$retrive['time'];
$cdate=$retrive['cdate'];
$ndate=$retrive['ndate'];


?>
    <div class="container" >
        <div class="card bg-light" style="width: 1080px">
            <div class="card-body">
                <h4 class="card-title" style="color: green">Prescriptions History<br></h4>
<div class="table-responsive-sm table-bordered">

                                <table class="table table-striped table-bordered table-hover">
                                     
                <thead>
                    <th>#</th>
                    <th>Current Diadonistic</th>
                    <th>Diagonistic Tests </th>
                    <th>Medicine & Corresponding Doses</th>
                    <th>Doctor</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th>Next Date Of Visit</th>
                </thead>
                <tfoot>
                    <th>#</th>
                    <th>Current Diadonistic</th>
                    <th>Diagonistic Tests</th>
                    <th>Medicine & Corresponding Doses</th>
                    <th>Doctor</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th>Next Date Of Visit</th>
                </tfoot>
                <?php
$pres = mysqli_query($con, "SELECT * from issue WHERE p_id=$id");

                ?>
                
                <tbody>
                    <?php foreach ($pres as $key => $pre)
                    {?>
                  <tr> 
                    <td><?php echo $key + 1 ?></td>
                    <td><?php echo $pre['cdiagno'] ;?></td>
                    <td><?php echo $pre['diagno']; ?></td>
                    <td><?php echo $pre['med']?></td>
                    <td><?php echo $pre['dname']?></td>
                    <td><?php echo $pre['time']?></td>
                    <td><?php echo $pre['cdate'] ?></td>
                    <td><?php echo $pre['ndate'] ?></td>
</tr>
<?php
};?>
                </tbody>
            </table>   

                           
                            
                        </div>
                    </div>
                <p>
                    <a href="issue.php?id=<?php echo $id;?>" style="font-size:20px;"><br></p>
                        <div class="form-group">
                <button class="btn btn-success" style="margin-left: 300px" type="button" data-toggle="modal"
                    data-target="#exampleModalCenter">Issue
                    New Prescription<br></button>
                </a><br/></div>
            </div>

        </div>
    </div>



    <div class="container">
            <div class="row">
                <div class="col">
                    <?php
   
     $datas = mysqli_query($con, "SELECT * FROM `report` WHERE p_id = $id");

     $user_email = $_SESSION['email'];
$result1 = mysqli_query($con, "SELECT * FROM doctor WHERE email = '$user_email'");
$ret1 = mysqli_fetch_array($result1);
$d_name = $ret1['dname'];
     
  ?>
                   <div class="card bg-light" style="margin-top:20px; width:1080px; margin-left: 1px; background-color: lightblue; margin-bottom: 200px">
                        <div class="card-body">
                            <h4 class="card-title text-center" style="color: green">  Reports<br></h4> 
                            <div class="table-responsive-sm table-bordered">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead><th>#</th>
                                        <th>Report Name</th>
                                        <th>File</th>
                                        <th>Uploaded By</th>
                                    </thead>
                                    <tfoot>
                                       <th>#</th>
                                        <th>Report Name</th>
                                        <th>File</th> 
                                         <th>Uploaded By</th>

                                    </tfoot>
                                    <tbody>
                                        <?php
          foreach($datas as $key => $data)
          { ?>
                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td style="width:300px;"><?php echo $data['rname'];?></td>
                                            <td><a href="files/<?php echo $data['file'];?>">Report</a></td>
                                            <td><?php echo $data['uname']?></td>
                                        </tr>
                                        <?php
          };
         ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <br/>
                        <hr style="height: 20px; color: indigo; size: 4px">
                        <form method="post" id="patient" enctype="multipart/form-data">
                <h3 class="text-capitalize text-center" style="padding:8px; color: green">Upload New Report</h3>
                <div>
                    
                <div class="form-group">
                <input class="form-control" type="text" name="rname" style="width: 500px; height: 40px; margin-left: 200px; " placeholder="Report Name" required >
            </div>
<div class="form-group">
                <input type="file" name="file" class="form-control" style="margin-left: 200px; width: 500px; height: 60px;" required>
            </div>
            <div class="form-group">
                <input type="hidden" name="uname" class="form-control" value="<?php echo $d_name?>" style="width: 500px; height: 40px; margin-left: 200px; " placeholder="Report Name" required >
            </div>
                <div class="form-group">
                <button class="btn btn-outline-success" type="submit" name="upload" id="psubmit" style="margin-left: 390px; width: 100px "><i class="fa fa-upload"></i> Upload</button>

            </div>
            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>






        

        <?php

    if (isset($_POST['upload'])) {
   // echo '<script type="text/javascript"> alert("Register button click")</script>';
    
    $uname = $_POST['uname'];
    $rname=$_POST['rname'];
    $report=$_FILES['file']['name'];
    $reportTmp=$_FILES['file']['tmp_name'];
    $folder="files/";
    
      move_uploaded_file($reportTmp,$folder.$report);

    $query1 = "INSERT INTO report (p_id, rname, file, uname) VALUES ('$id','$rname','$report','$uname' )";
    $query_run = mysqli_query ($con,$query1);
        if ($query_run) {
            echo '<script type="text/javascript"> alert("Report Upload Successful !!")</script>';
        }
        else {
            echo (mysqli_error($con));
            //echo '<script type="text/javascript"> alert("!! Error !!")</script>';
        }
    }

mysqli_close($con);

    ?>


        <div class="container-fluid" id="book"></div>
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