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
                            <a class="nav-link" href="doclist.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Doctor</b></a></button></li>
                            
                        

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px" onClick="return confirm ('Confirm Exit')">
                            <a class="nav-link" href="logout.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Sign Out</b></a></button></li>
                    </ul>   </div>
            </div>
        </nav>
    </div>

<?php 
$sql = mysqli_query($con, "SELECT * from booking WHERE status < 4");
?>

    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div id="profile-info">
                        <div class="card bg-light">
                            <div class="card-body" style="margin-left:20px;">
                                <h2 style="font-family: courier-nw; color: green; margin-left: 30px"><b> MY REQUESTS</b></h2><br>
                                
                                      <h5>Patient ID : <?php echo $id;?></h5>
                                <table class=" table table-responsive-sm table-bordered">
                                    <thead>
                                        <th>#</th>
                                        <th>Request Code</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th> Status</th>
                                       
                                    </thead>
                                    <tfoot>
                                      <th>#</th>
                                        <th>Request Code</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th> Status</th>
                                         
                                    </tfoot>

                                    <tbody>
                <?php
                
                 foreach ($sql as $key => $value)
     { 
        ?>
        <tr>
                        <td> <?php echo $key + 1 ?></td>
                        <td> <?php echo $value['token'];?></td>
                        <td> <?php echo $value['created_on'];?></td>
                        <td> <?php echo $value['reason'];?> </td>
                        <td style="color: blue"> 
                            <?php if($value['status']==0)
                                            {
                                            echo htmlentities("Pending"); 

                                            } elseif($value['status']==3) {

                                     
                                            echo htmlentities("Declined");

}elseif ($value['status']==1) {

    echo htmlentities("Accepted");

} else
    echo htmlentities("Completed");

                                            ?></td>
</tr>
<?php } ?>
                                    </tbody>
                                </table>
                                
                              
                                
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
