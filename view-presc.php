<?php
include "connect.php";

session_start();
$email=$_SESSION['email'];
$i_id = $_GET["id"];
$result = mysqli_query($con,"SELECT `p_id`, `pic`, `name`, `age`, `sex`, `primaryD` FROM `patient` WHERE email = '$email'");
$retrive = mysqli_fetch_array($result);

//print_r($retrive);

$id = $retrive['p_id'];
$image = $retrive['pic'];
$name = $retrive['name'];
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
     <link rel="stylesheet" href="assets/css/font-awesome.css">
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
                            <a class="nav-link" href="patient.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-user-circle-o"></i>&nbsp;<b>Dashboard</b></a></button></li> <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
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

                    <div class="card bg-light" style="padding-top:20px; width:950px; background-color: lightblue">
                        <div class="card-body">

                      
<div class="table-responsive-sm table-bordered" id="exampl">
<div class="card bg-light" style="margin-top:20px">

                            <div class="card-body" style="margin-left:20px;">
                                
                                
                 
                                <table class="table table-bordered" width="100%" border="1"> 
                                    
               
                <h5 class="card-title" style="color: green">Medical Prescriptions</h5>
                <?php
$pres = mysqli_query ($con, "SELECT * from issue WHERE id= $i_id");
                ?>
                
                <tbody>
                   <?php 
                   foreach ($pres as $key => $pre)
                   {?>
                    

                        <td">  
     <i style="margin-left: 2px; font-family: Kristen ITC; font-size: 16px">Patient ID : <?php echo "#", $p_id;?></i> </b><i/></td>
        <td colspan="5">
        <b style="font-family: print-your-receipt; margin-left: 20; color:green; font-size: 12px">&nbsp;&nbsp; Date of issue : <?php echo $pre['cdate']; ?>&nbsp; At : <?php echo $pre['time']; ?></b>
        <hr>
     
        <b style="color: grey">PATIENT NAME: </b><?php echo strtoupper($name);?><br/><br/>
        <b style="color: grey">EMAIL : </b><?php echo strtoupper($email);?>&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; <br/><br/><b style="color: grey"> AGE : </b><?php echo $age , " YEARS";?><br/>
                                
       <br/>
        <b style="color: grey">Issued By: </b><i style="font-family: Lucida Calligraphy; font-size: 12px"><?php echo "DR. ", ucwords($pre[ 'dname']); ?></i>
                                
                            </td>
                                <tr>
                    <td> Current Diagonistic: <br/></b><br/><p style="font-family: courier-new"><?php echo ucwords($pre['cdiagno']) ;?></td>
                    <td>Diagonistic Tests:</b><br/><br/><p style="font-family: courier-new"><?php echo ucwords($pre['diagno']) ; ?></p></td>
                    <td>Medicine & Corresponding Doses:</b><br/><br/><p style="font-family: courier-new"><?php echo ucwords($pre['med']) ;?></p></td>
                    
                    
                <td>Next Date Of Visit:</b> <p style="font-family: courier-new"><br/><?php echo $pre['ndate']; ?></td>
                
</tr>
<?php
};
?>
                </tbody>
            </table>   

                               
      </div>                  </div></div>
                        <button class="btn btn-outline-primary" style="margin-left: 40px; margin-top: 10px; margin-bottom: 50px">
  
                     <i class="fa fa-print" style="cursor: pointer;"  OnClick="CallPrint(this.value)" >Print </i> 
       </button>
                    

  <footer>                  
    <p class="copyright">
       <p class="copyright" style="margin-left: 300px">PPMS © Kevin Ochae 2020. All Rights Reserved</p>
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
        <script>
function CallPrint(strid) {
var prtContent = document.getElementById("exampl");
var WinPrint = window.open('', '', 'left=20,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
WinPrint.document.write(prtContent.innerHTML);
WinPrint.document.close();
WinPrint.focus();
WinPrint.print();
WinPrint.close();
}
</script>
</body>

</html>