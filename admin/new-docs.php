<?php
session_start();
include'../connect.php';
// checking session is valid for not 
if (strlen($_SESSION['id']==0)) {
  header('location:logout.php');
  } else{

// for deleting user
if(isset($_GET['uid']))
{
$id=$_GET['uid'];
$msg=mysqli_query($con,"update doctor set status='2' where d_id='$id'");

}

if(isset($_GET['did']))
{
$did=$_GET['did'];
$msg=mysqli_query($con,"update doctor set status='1' where d_id='$did'");

header('location: new-docs.php');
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
                          <table class="table table-advance table-hover">
                            <h4><i class="fa fa-angle-right"></i> join Requests </h4>
                            <hr>
                              <thead>
                              <tr>
                                  <th>#</th>
                                  <th class="hidden-phone">Name</th>
                                 
                                 
                                  <th>Field</th>
                                  <th>Gender</th>
                                 
                                  <th colspan="3">Action</th>
                              </tr>
                              </thead>
                              <tfoot>
                                <tr>
                                <th>#</th>
                                  <th class="hidden-phone">Name</th>
                               
                               
                                  <th>Field</th>
                                  <th>Gender</th>
                                 
                                  <th colspan="3">Action</th>
                                </tr>
                              </tfoot>
                              <tbody>
                              <?php $ret=mysqli_query($con,"select * from doctor where status= '0' ");
							  $cnt=1;
							  while($row=mysqli_fetch_array($ret))
							  {?>
                              <tr>
                              <td><?php echo $cnt;?></td>
                                  <td><?php echo ucwords($row['dname']);?></td>
                                
                                 
                                  <td><?php echo ucfirst($row['dfield']);?></td>
                                  <td><?php echo $row['sex'];?></td> 
                                  <td>
                                    <a href="doc-profile.php?uid=<?php echo $row['d_id'];?>" title="View Profile" >
                                    <button class="btn btn-outline-primary"> &uarr; </i> </button></td>
                                  <td>
                                     
                                     <a href="new-docs.php?uid=<?php echo htmlentities($row['d_id']);?>" onclick="return confirm('Confirm ?');" >  <button class="btn btn-primary"> Confirm</button></td>
                                     <td> <a href="new-docs.php?did=<?php echo htmlentities($row['d_id']);?>" onclick="return confirm('Are you sure you want to block this User?');" >  <button class="btn btn-danger"> Decline</button>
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