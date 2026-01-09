<?php
session_start();
include "../connect.php";

$user = $_GET["id"];

$result = mysqli_query($con,"SELECT * FROM `patient` WHERE p_id = '$user'");
$retrive = mysqli_fetch_array($result);

///print_r($retrive);

$id = $retrive['p_id'];
$image = $retrive['pic'];
$name = $retrive['name'];
$email = $retrive['email'];
$age = $retrive['age'];
$sex = $retrive['sex'];
$pd = $retrive['primaryD'];
$regDate = $retrive['date'];
?>




   <?php include 'includes/header.php';
include 'sidebar.php';
?> 

   
                
                  
                      
         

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
    
       <section id="main-content" style="margin-top: 50px">
            
         <section class="wrapper">       
                    <div id="profile-info">
                        
                           
                                <h2 style="font-family: courier-nw; color: green; margin-left: 30px"><b> PPMS PATIENT DASHBOARD</b></h2><br>
                <img 
                src="<?php echo "../img/$image";?>" style="width:150px;height:150px; margin-left: 60px"><br>
                <b style="margin-left: 50px">Patient ID : #<?php echo $id;?></br></b>

        <b style="margin-left: 50px">Full Name: <?php echo ucwords($name);?></b>
            <b style="margin-left: 50px"></b><br>
                <b style="margin-left: 50px"> Email : <?php echo $email;?><br>

             <b style="margin-left: 50px">Age: <?php echo $age;?></b><br>
              <b style="margin-left: 50px">Registration Date: <?php echo $regDate ;?></b></b>
          
  <section class="wrapper">
            <h3 style="padding-bottom: 10px"><i class="fa fa-angle-right"></i> Prescriptions for <?php echo ucwords($name) ?></h3>
                <div class="row">
                
                  
                      
                  <div class="col-md-12">
                      <div class="content-panel">
                          <table class="table table-striped table-advance table-hover">
                            <h4><i class="fa fa-angle-right"></i> User Prescriptions </h4>  
                              <hr>
                              <thead>
                              <tr>
                    <th>#</th>
                    <th>Current Diadonistic</th>
                    <th>Diagonistic Tests </th>
                    <th>Medicine & Corresponding Doses</th>
                    <th>Doctor</th>
                    <th>Time</th>
                    <th>Date</th>
                    <th>Next Date Of Visit</th>
                    <th>Action</th>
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
                    <th>Action</th>
                </tfoot>
                <?php
$pres = mysqli_query($con, "SELECT * from issue WHERE p_id=$id");

                ?>
                
                <tbody>
                    <?php foreach ($pres as $key => $pre)
                    {?>
                  <tr> 
                    <td><?php echo $key + 1 ?></td>
                    <td><?php echo ucwords($pre['cdiagno'] );?></td>
                    <td><?php echo ucwords($pre['diagno']); ?></td>
                    <td><?php echo ucwords($pre['med'])?></td>
                    <td><?php echo ucwords($pre['dname'])?></td>
                    <td><?php echo $pre['time']?></td>
                    <td><?php echo $pre['cdate'] ?></td>
                    <td><?php echo $pre['ndate'] ?></td>
</tr>
<?php
};?>
                </tbody>
            </table>   

                           
                            
                        </div>
                    </div></section>
               <section class="wrapper">
           
                <div class="row">
                
                  
                      
                  <div class="col-md-12">
                      <div class="content-panel">
                    <a href="issue.php?id=<?php echo $id;?>" style="font-size:20px;">
                        <div class="form-group"><h4><i class="fa fa-angle-right"></i> Issue Prescriptions </h4>  
                              <hr>
                <button class="btn btn-success" style="margin-left: 300px" type="button" data-toggle="modal"

                    data-target="#exampleModalCenter">Issue
                    New Prescription<br></button>
                </a><br/></div>
            </div>

        </div>
   </section>

<br/><br>

    
           
                    <?php
    if (isset($_GET['id'])) {
      $id = $_GET['id'];
 $datas = mysqli_query($con, "SELECT * FROM `report` WHERE p_id = $id");
}

     $user_email = $_SESSION['id'];
$result1 = mysqli_query($con, "SELECT * FROM admin WHERE id = '$user_email'");
$ret1 = mysqli_fetch_array($result1);
$username = $ret1['username'];
     

     if (isset($_GET['id'])) {
      $id = $_GET['id'];
      $query= mysqli_query($con, "delete from report where id='$id'");
      
       
     }
  ?>
                  
                       
                            <div class="col-md-12">
                      <div class="content-panel">
                          <table class="table table-striped table-advance table-hover">
                              <h4><i class="fa fa-angle-right"></i> User Reports </h4>
                              <hr>
                              <thead>
                              <tr><th>#</th>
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
                                            <td ><?php echo ucwords($data['rname']);?></td>
                                            <td><a style="color: blue" href="files/<?php echo $data['file'];?>"title="Download This Report" >Report</a></td>
                                            <td>
                                              
                                              <?php echo ucwords($data['uname'])?></td>
                      <td><a href="patient-profile.php?id=<?php echo $data['id']?>"> <button class="btn btn-outline-success btn-xs"><i class="fa fa-trash-o"></i> </button></a></td>
                                        </tr>
                                        <?php
          };
         ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>
 
          <section class="wrapper">
           
                <div class="row">
                
                  
                      
                  <div class="col-md-12">
                      <div class="content-panel">
                     
                      <h4><i class="fa fa-angle-right"></i> Upload New  Report Reports </h4> 

                      <br/>        
                        <form method="post" id="patient" enctype="multipart/form-data">
             
                <div>
                    
                <div class="form-group">
                <input class="form-control" type="text" name="rname" style="width: 500px; height: 40px; margin-left: 100px; " placeholder="Report Name" required >
            </div>
<div class="form-group">
                <input type="file" name="file" class="form-control" style="margin-left: 100px; width: 500px; height: 60px;" required>
            </div>
            <div class="form-group">
                <input type="hidden" name="uname" class="form-control" value="<?php echo $username?>" style="width: 500px; height: 40px; margin-left: 100px; " placeholder="Report Name" required >
            </div>
                <div class="form-group">
                <button class="btn btn-outline-success" type="submit" name="upload" id="psubmit" style="margin-left: 290px; width: 100px "><i class="fa fa-upload"></i> Upload</button>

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
    
    $uname = "Admin";
    $rname=$_POST['rname'];
    $report=$_FILES['file']['name'];
    $reportTmp=$_FILES['file']['tmp_name'];
    $folder="../files/";
    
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
       <p class="copyright" style="margin-left: 180px">PPMS © Kevin Ochae 2020. All Rights Reserved</p>
    </p>
</div>
</footer>
        <script src="../assets/script/jquery.min.js"></script>
        <script src="../assets/script/bootstrap.bundle.min.js"></script>
        <script src="../assets/script/jquery.dataTables.min.js"></script>
        <script src="../assets/script/dataTables.bootstrap.min.js"></script>

</body>

</html>