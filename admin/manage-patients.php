<?php
session_start();
include'../connect.php';
// checking session is valid for not 
if (strlen($_SESSION['id']==0)) {
  header('location:logout.php');
  } else{

// for deleting user
if(isset($_GET['id']))
{
$patient_id=$_GET['id'];
$msg=mysqli_query($con,"delete from patient where p_id='$patient_id'");
if($msg)
{
echo "<script>alert('Data deleted');</script>";
}
}

include 'includes/header.php';
include 'sidebar.php';
?>


      <section id="main-content">
          <section class="wrapper">
          </br>
				<div class="row">
				 <div class="col-md-12">
                      <div class="content-panel">
                          <table class="table table-striped table-advance table-hover">
	                  	  	  <h4><i class="fa fa-angle-right"></i> All Patient Details </h4>
	                  	  	  <hr>
                              <thead>
                              <tr>
                                  <th>Sno.</th>
                                  <th class="hidden-phone">Name</th>
                                  <th> Age</th>
                                  <th> Email Id</th>
                                  <th>Primary Diagnosis</th>
                                  <th>Gender</th>
                                  <th>Reg. Date</th>
                                  <th colspan="3">Action</th>
                              </tr>
                              </thead>
                              <tbody>
                              <?php $ret=mysqli_query($con,"select * from patient");
							  $cnt=1;
							  while($row=mysqli_fetch_array($ret))
							  {?>
                              <tr>
                              <td><?php echo $cnt;?></td>
                                  <td><?php echo ucwords($row['name']);?></td>
                                  <td><?php echo $row['age'];?></td>
                                  <td><?php echo $row['email'];?></td>
                                  <td><?php echo ucwords($row['primaryD']);?></td>
                                  <td><?php echo $row['sex'];?></td>  <td><?php echo $row['date'];?></td>
                    <td><a href="editpatient.php?pid=<?php echo $row['p_id'];?>"> 
                  <button class="btn-outline-primary"><a class="text-monospace" href="patient-profile.php?id=<?php echo $row['p_id'];?>">&uarr;</button></a></td></td>
                                  <td>
                                     
                    <a href="editpatient.php?pid=<?php echo $row['p_id'];?>"> 
                  <button class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></button></a></td>
                  <td>
                 <a href="manage-patients.php?id=<?php echo $row['p_id'];?>"> 
               <button class="btn btn-danger btn-xs" onClick="return confirm('Do you really want to delete');"><i class="fa fa-trash-o "></i></button></a>
                                  </td>
                              </tr>
                              <?php $cnt=$cnt+1; }?>
                             
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
		</section>
      </section
  ></section>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script class="include" type="text/javascript" src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="assets/js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="assets/js/common-scripts.js"></script>
  <script>
      $(function(){
          $('select.styled').customSelect();
      });

  </script>
    <?php include'includes/footer.php'; ?>
  </body>
</html>
<?php } ?>