<?php


session_start();
include "connect.php";

$email=$_SESSION['email'];
$result = mysqli_query($con,"SELECT `p_id`, `pic`, `name`, `age`, `sex`, `primaryD` FROM `patient` WHERE email = '$email'");
$retrive = mysqli_fetch_array($result);

//print_r($retrive);

$id = $retrive['p_id'];
$image = $retrive['pic'];
$name = $retrive['name'];
$age = $retrive['age'];
$sex = $retrive['sex'];
$pd = $retrive['primaryD'];


$charity  = mysqli_query($con, "select * from ")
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
        <nav class="navbar navbar-light navbar-expand-md bg-dark navigation-clean-button" >
            <div class="container-fluid" style="width: 950px">
                <a class="navbar-brand text-white" href="index.html"><i
                        class="fa fa-globe"></i>&nbsp;PPMS</a><button class="navbar-toggler" data-toggle="collapse"
                    data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span
                        class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navcol-1">
                    <ul class="nav navbar-nav ml-auto">

        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="reqs.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Requests</b></a></button></li>                        

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="doclist.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Doctor</b></a></button></li>
                            
                        

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px" onClick="return confirm ('Confirm Exit')">
                            <a class="nav-link" href="logout.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Sign Out</b></a></button></li>
                    </ul>   </div>
            </div>
        </nav>
    </div>



    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div id="profile-info">
                        <div class="card bg-light" style="margin-top:20px; width:1080px; background-color: lightgrey">
                            <div class="card-body" style="margin-left:20px;">
                                <h2 style="font-family: courier-nw; color: green; margin-left: 30px"><b> PPMS PATIENT DASHBOARD</b></h2><br>
                                <img class="rounded-circle"
                                    src="<?php echo "img/$image";?>" style="width:150px;height:150px;">
                                <h4 class="card-title" style="padding-top:20px;"><?php echo $name;?></h4>
                                <h5> Email : <?php echo $email;?></h5>
                                <h5>Age : <?php echo $age;?></h5>
                                <h5>Sex &nbsp;: <?php echo $sex;?></h5>
                                <h5>Patient ID : <?php echo $id;?></h5>
                                
                                        <div class="form-group">
            
        </div>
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

        <div class="container">
            <div class="row">
                <div class="col">

                    <div class="card bg-light" style="padding-top:20px; width:1080px; background-color: lightblue">
                        <div class="card-body">

                            <h4 class="card-title" style="color: green">Prescriptions History<br></h4>
<div class="table-responsive-sm table-bordered" id="exampl">

                                <table class="table" border = "1">
                                     
                <thead >
                    <th >#</th>
                    <th >Current Diadonistic</th>
                    <th >Diagonistic Tests </th>
                    <th >Medicine & Corresponding Doses</th >
                    <th >Doctor</th>
                    <th >Time</th>
                    <th >Date</th>
                    <th >Next Date Of Visit</th>
                    <th >Action</th>
                </thead>
                <tfoot>
                    <th >#</th>
                    <th >Current Diadonistic</th>
                    <th >Diagonistic Tests</th>
                    <th >Medicine & Corresponding Doses</th>
                    <th >Doctor</th>
                    <th >Time</th>
                    <th >Date</th>
                    <th >Next Date Of Visit</th>
                    <th >Action</th>
                </tfoot>
                <?php
$pres = mysqli_query ($con, "SELECT * from issue WHERE p_id= $id");
                ?>
                
                <tbody>
                   <?php 
                   foreach ($pres as $key => $pre)
                   {?>
                    <tr>
                        <td ><?php echo $key + 1 ?></td>
                    <td ><?php echo $pre['cdiagno'] ;?></td>
                    <td ><?php echo $pre['diagno'] ; ?></td>
                    <td ><?php echo $pre['med'] ;?></td>
                    <td ><?php echo $pre['dname']; ?></td>
                    <td ><?php echo $pre['time']; ?></td>
                    <td ><?php echo $pre['cdate']; ?></td>
                <td ><?php echo $pre['ndate']; ?></td>
                <td >
                    <a href="view-presc.php?id=<?php echo $pre['id'] ?>">View & Print </a>
                </td>
</tr>
<?php
};
?>
                </tbody>
            </table>   

                               
                        </div>
                        
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Prescription</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <pre>
        <h5>Name: <?php echo $name;?></h5>
        <h5>Current Diagnosis : <?php echo $cdiagno;?></h5>
        <h5>Sex &nbsp;: <?php echo $sex;?></h5>
        <h5>Diagnostic Tests : <?php echo $diagno;?></h5>
        <h5>Medicines and corresponding doses : <?php echo $med;?></h5>
        <h5>Doctor's Name : <?php echo $dname;?></h5>
        <h5>Time &nbsp;: <?php echo $time;?></h5>
        <h5>Date : <?php echo $cdate;?></h5>
        <h5>Next date of visit: <?php echo $ndate;?></h5>
        </pre>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div></div>&nbsp;
               
     <div class="card bg-light" style="margin-top:10px; width: 1080px; margin-left: 10px; background-color: lightgrey">
                        <div class="card-body">
                            <h4 class="card-title" style="color: green">Primary Diagnosis:<br></h4>
                            <p style="font-size:19px; "><?php echo $pd;?><br></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row">
                <div class="col">
                    <?php
   
     $datas = mysqli_query($con, "SELECT * FROM `report` WHERE p_id = $id");
     
  ?>
                    <div class="card bg-light" style="margin-top:20px; width:1080px; margin-left: 15px; margin-bottom: 80px; background-color: lightblue">
                        <div class="card-body">
                            <h4 class="card-title text-center" style="color: green"> Doctors' Reports<br></h4>
                            <div class="table-responsive-sm table-bordered">
                                <table class="table "  border="1">
                                    <thead ><th >#</th>
                                        <th >Report Name</th>
                                        <th >File</th>
                                        <th >Uploaded by</th>
                                    </thead>
                                    <tfoot >
                                       <th >#</th>
                                 <th >Report Name</th>
                                 <th >File</th>
                                <th >Uploaded by</th> 
                                </tfoot>
                                    <tbody>
                                        <?php
          foreach($datas as $key => $data)
          { ?>
                                        <tr>
         <td >
            <?php echo $key + 1; ?></td>
        <td >
            <?php echo $data['rname'];?></td>
        <td  >
            <a href="files/<?php echo $data['file'];?>">Report
            </a></td>
        <td >
            <?php echo $data['uname'] ?></td>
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
                <input type="file" name="file" class="form-control" style="margin-left: 200px; width: 500px; height: 60px">
            </div>
            <div class="form-group">
                <input type="hidden" class="form-control" value="self" name="uname" style="width: 500px; height: 40px; margin-left: 200px; background-color: lightgrey" placeholder="Report Name" required >
            </div>
                <div class="form-group">
                <button class="btn-lg btn-outline-success" type="submit" name="upload" id="psubmit" style="margin-left: 390px; width: 100px "> <i class="fa fa-upload"></i>Submit</button>
            </div>
            </form>

                    </div>

                </div>
            </div>
        </div>






        

            



        <?php

    if (isset($_POST['upload'])) {
    //echo '<script type="text/javascript"> alert("Register button click")</script>';
    
    $uname = $_POST['uname'];
    $rname=$_POST['rname'];
    $report=$_FILES['file']['name'];
    $reportTmp=$_FILES['file']['tmp_name'];
    $folder="files/";

      move_uploaded_file($reportTmp,$folder.$report);

    $query1 = "INSERT INTO report (p_id, rname, file, uname) VALUES ('$id','$rname','$report', '$uname')";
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
<footer>
    <div class="container">
                
    <p class="copyright">
       <p class="copyright">PPMS © Kevin Ochae 2020. All Rights Reserved</p>
    </p>
</div>
</footer>

        <div class="container-fluid" id="book"></div>
        <script src="assets/script/jquery.min.js"></script>
        <script src="assets/script/bootstrap.bundle.min.js"></script>
        <script src="assets/script/jquery.dataTables.min.js"></script>
        <script src="assets/script/dataTables.bootstrap.min.js"></script>

<script>
        var toggle = true;

        $(".sidebar-icon").click(function() {                
            if (toggle)
            {
                $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
                $("#menu span").css({"position":"absolute"});
            }
            else
            {
                $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
                setTimeout(function() {
                    $("#menu span").css({"position":"relative"});
                }, 400);
            }

            toggle = !toggle;
        });
    </script>
   
</body>

</html>
