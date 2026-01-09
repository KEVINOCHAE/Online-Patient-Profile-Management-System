<?php
session_start();
include "connect.php";
 $uid = $_SESSION['email'];

$sql = mysqli_query($con, "SELECT * FROM patient WHERE p_id = '$uid'");
$slt = mysqli_fetch_array($sql);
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

<body style="background-image:url(assets/img/doc.jpg);background-attachment: fixed;">

    <div>
        <nav class="navbar navbar-light navbar-expand-md bg-dark navigation-clean-button">
            <div class="container-fluid"><a class="navbar-brand text-white" href="index.html"><i
                        class="fa fa-globe"></i>&nbsp;PPMS</a><button class="navbar-toggler" data-toggle="collapse"
                    data-target="#navcol-1"><span class="sr-only">Toggle navigation</span><span
                        class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navcol-1">
                    <ul class="nav navbar-nav ml-auto">

                        <ul class="nav navbar-nav ml-auto">

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px">
                            <a class="nav-link" href="patient.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-home"></i>&nbsp;<b>Dashboard</b></a></button></li>

            
                            
                        

                        <li class="nav-item" role="presentation"><button style="background-color: inherit; border: none; font-size: 16px; padding: 10px" onClick="return confirm ('Confirm Exit')">
                            <a class="nav-link" href="logout.php"
                                style="color: #76cccd; font-family: courier-new; "><i class="fa fa-sign-in"></i>&nbsp;<b>Sign Out</b></a></button></li>
                    </ul>                </div>
            </div>
        </nav>
    </div>
    <div>

        <div class="container">
            <div id="profile-info">
                <div class="card" style="width:1080px; margin-top:20px;">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-body">




                                    <?php
  
     $datas = mysqli_query($con, "SELECT * FROM `doctor` ORDER by dfield");
     $ret = mysqli_fetch_array($datas);
     $id = $ret['d_id'];
     $d_name = $ret['dname'];
  ?>

                                    <div class="card-body">
                                        <center>
                                            <h4 class="card-title">Doctor List<br></h4>
                                        </center>
                                        <div class="table-responsive-sm table-bordered" style="width:760px;">
                                            <table class="table table-striped table-bordered table-hover">
                                                
                                                <thead>

                                                    <th>Name</th>
                                                    <th>Field</th>
                                                    <th>Phone</th>
                                                    <th>Action</th>
                                                </thead>
                                                <tbody>
                                                    <?php
          foreach($datas as $data)
          { ?>
                                                    <tr>
                                                        <td style="width:272px;"><?php echo ucwords($data['dname']);?></td>
                                                        <td style="width:272px;"><?php echo ucwords($data['dfield']);?></td>
                                                        <td style="width:172px;"><?php echo "+254" ,$data['phone'];?></td>
                 <td><button class="btn btn-primary" type="submit" name="book" style="margin-left:2px;margin-top:19px;"><a href="booking.php?id= <?php echo $data['d_id'] ?>" style="color:#ffffff;margin-top:19px;"><i
                        class="fa fa-sign-out"></i>Book
                    Appointment</a>                                       
                
                  
                </button>
              </td>
                                                    </tr>
                                                    <?php
          };
         ?>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="assets/script/jquery.min.js"></script>
    <script src="assets/script/bootstrap.bundle.min.js"></script>
    <script src="assets/script/jquery.dataTables.min.js"></script>
    <script src="assets/script/dataTables.bootstrap.min.js"></script>
</body>

</html>