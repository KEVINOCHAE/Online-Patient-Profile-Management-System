
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">

    <title>ppms Admin</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
    <link href="assets/css/styless.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
        <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="vendors/jqvmap/dist/jqvmap.min.css">
  </head>

  <body>

  
      <header class="header black-bg">
              <div class="sidebar-toggle-box">
                  <div class="fa fa-bars tooltips" data-placement="right" data-original-title="Toggle Navigation"></div>
              </div>
            <a href="#" class="logo"><b> PPMS Admin Dashboard</b></a>
            
            
<div class="top-menu">
              <ul class="nav pull-right top-menu">
                    <a  style="color: white; margin-right: 40px;padding-top: 10px; border:none; " href="new-docs.php">New Doctors <sup style="color: yellow; font-size: 15px;"> <span class="badge badge-danger badge-counter"><?php $query=mysqli_query($con,"Select * from  doctor where status = '0' ");
$usercounts=mysqli_num_rows($query);
if ($usercounts > 0) {
 echo $usercounts, "+";
} else{
echo $usercounts;
}

?></span></sup></a>
              </ul>
 
                                        
  

            </div>
</header>