<?php
session_start();
include'../connect.php';
// checking session is valid for not 
if (strlen($_SESSION['id']==0)) {
  header('location:logout.php');
  } else{




include 'includes/header.php';
include 'sidebar.php';

if(isset($_GET['uid']))
{
$id=$_GET['uid'];
$msg=mysqli_query($con,"update doctor set status='2' where d_id='$id'");

}

if(isset($_GET['did']))
{
$did=$_GET['did'];
$msg=mysqli_query($con,"update doctor set status='4' where d_id='$did'");


}
// for deleting user
if(isset($_GET['ded']))
{
$id=$_GET['ded'];
$msg=mysqli_query($con,"delete  from doctor where d_id='$id'");
if($msg)
{
echo "<script>alert('Data deleted');</script>";
}
}
?>
 <section id="main-content">
          <section class="wrapper">
          </br>
        <div class="row">
         <div class="col-md-12">
                      <div class="content-panel">
                          <table class="table table-striped table-advance table-hover">
                          <table class="table table-advance table-hover">
                            <h4><i class="fa fa-angle-right"></i> All Doctors Details </h4>
                            <hr>
                              <thead>
                              <tr>
                                  <th>#</th>
                                  <th class="hidden-phone">Name</th>
                                  <th> Phone</th>
                                
                                  <th>Field</th>
                                  <th>Gender</th>
                                  <th>Reg. Date</th>
                                  <th>Status</th>
                                  <th class="center" colspan="3">Action</th>
                              </tr>
                              </thead>
                              <tfoot>
                                <tr>
                                <th>#</th>
                                  <th class="hidden-phone">Name</th>
                                  <th> Phone</th>
                                
                                  <th>Field</th>
                                  <th>Gender</th>
                                  <th>Reg. Date</th>
                                  <th>Status</th>
                                  <th class="center" colspan="4">Action</th>
                                </tr>
                              </tfoot>
                              <tbody>
                              <?php $ret=mysqli_query($con,"select * from doctor where status >='2' ");
							  $cnt=1;
							  while($row=mysqli_fetch_array($ret))
							  {?>
                              <tr>
                              <td><?php echo $cnt;?></td>
                                  <td><?php echo ucwords($row['dname']);?></td>
                                  <td><?php echo $row['phone'];?></td>
                                  
                                  <td><?php echo ucfirst($row['dfield']);?></td>
                                  <td><?php echo strtoupper($row['sex']);?></td>  <td><?php echo $row['date'];?></td>
                                  <td class="center"><?php if($row['status']==2)
                                            {
                                                echo htmlentities("Active");
                                            } else {


                                            echo htmlentities("Blocked");
}
                                            ?></td>
                                             <td>
                                   <?php if($row['status'] ==4 )
 {?>  
                                     <a href="manage-doctors.php?uid=<?php echo htmlentities($row['d_id']);?>" onclick="return confirm('Confirm ?');" title= "Activate User" >   <button class="btn btn-outline-primary"><i class="fa fa-unlock"></i></button>
                              <?php } else {?>
                                    <a href="manage-doctors.php?did=<?php echo htmlentities($row['d_id']);?>" onclick="return confirm('Are you sure you want to block this User?');" title="Block ThisUser" >  <button class="btn btn-outline-danger"><i class="fa fa-ban"></i></button>
                                    

                                  <?php } ?></td>
                                  <td>
                                    <a href="doc-profile.php?uid=<?php echo $row['d_id'];?>" title="View Profile" >
                                    <button class="btn btn-outline-primary"> &uarr; </i> </button></td>
                                  <td>
                                     
                                     <a href="update-profile.php?uid=<?php echo $row['d_id'];?>" title="Edit this Field" > 
                                     <button class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></button></a></td>
                                     <td> <a href="manage-doctors.php?ded=<?php echo $row['d_id'];?>"> 
                                     <button class="btn btn-outline-danger btn-xs" onClick="return confirm('Do you really want to delete This User and All Associated records');" title="delete all associated records"><i class="fa fa-trash-o "></i></button></a>
                                  </td>
                              </tr>
                              <?php $cnt=$cnt+1; }?>
                             
                                   
                              </tbody>
                          </table>
                     
    </section>
      </section>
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