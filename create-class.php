<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['submit'])) {
        $classname = $_POST['classname'];
        $classnamenumeric = $_POST['classnamenumeric']; 
        $section = $_POST['section'];
        $sql = "INSERT INTO tblclasses(ClassName,ClassNameNumeric,Section) VALUES(:classname,:classnamenumeric,:section)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':classname',$classname,PDO::PARAM_STR);
        $query->bindParam(':classnamenumeric',$classnamenumeric,PDO::PARAM_STR);
        $query->bindParam(':section',$section,PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        
        if($lastInsertId) {
            $msg = "Class created successfully";
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Portal Admin | Create Class</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" media="screen">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen">
    <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen">
    <link rel="stylesheet" href="css/main.css" media="screen">
    <style>
        :root {
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-wrapper {
            background-color: #f5f7fa;
        }
        
        .panel {
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            border: none;
        }
        
        .panel-heading {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        
        .panel-title {
            font-weight: 600;
            font-size: 18px;
        }
        
        .form-control {
            border-radius: 5px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
            border-color: #27ae60;
            transform: translateY(-2px);
        }
        
        .help-block {
            color: #7f8c8d;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .alert {
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            border-left: 4px solid var(--success-color);
            color: #27ae60;
        }
        
        .alert-danger {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--danger-color);
            color: #c0392b;
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin: 0;
        }
        
        .page-title-div h2 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .has-success .control-label {
            color: #2c3e50;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .btn-labeled {
            padding-left: 44px;
            position: relative;
        }
        
        .btn-label {
            position: absolute;
            left: 0;
            top: 0;
            display: inline-block;
            padding: 10px 15px;
            background: rgba(0,0,0,0.1);
            border-radius: 5px 0 0 5px;
        }
        
        .btn-label i {
            vertical-align: middle;
        }
        
        .btn-labeled .btn-label-right {
            right: 0;
            left: auto;
            border-radius: 0 5px 5px 0;
        }
        
        .btn-labeled.btn-success .btn-label {
            background-color: rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="top-navbar-fixed">
    <div class="main-wrapper">
        <!-- Top Navigation -->
        <?php include('includes/topbar.php');?>
        
        <div class="content-wrapper">
            <div class="content-container">
                <!-- Left Sidebar -->
                <?php include('includes/leftbar.php');?>
                
                <div class="main-page">
                    <div class="container-fluid">
                        <div class="row page-title-div">
                            <div class="col-md-6">
                                <h2 class="title">Create New Class</h2>
                                <p class="sub-title">Add a new student class to the system</p>
                            </div>
                        </div>
                        
                        <div class="row breadcrumb-div">
                            <div class="col-md-6">
                                <ul class="breadcrumb">
                                    <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                                    <li><a href="#">Classes</a></li>
                                    <li class="active">Create Class</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <section class="section">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-8 col-md-offset-2">
                                    <div class="panel">
                                        <div class="panel-heading">
                                            <div class="panel-title">
                                                <h5>Class Information</h5>
                                            </div>
                                        </div>
                                        
                                        <?php if($msg){ ?>
                                            <div class="alert alert-success" role="alert">
                                                <i class="fas fa-check-circle"></i> <?php echo htmlentities($msg); ?>
                                            </div>
                                        <?php } else if($error){ ?>
                                            <div class="alert alert-danger" role="alert">
                                                <i class="fas fa-exclamation-circle"></i> <?php echo htmlentities($error); ?>
                                            </div>
                                        <?php } ?>
                                        
                                        <div class="panel-body">
                                            <form method="post">
                                                <div class="form-group has-success">
                                                    <label for="classname" class="control-label">Class Name</label>
                                                    <div class="">
                                                        <input type="text" name="classname" class="form-control" required id="classname" placeholder="Enter class name">
                                                        <span class="help-block"><i class="fas fa-info-circle"></i> Example: Third, Fourth, Sixth etc.</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group has-success">
                                                    <label for="classnamenumeric" class="control-label">Class Numeric Value</label>
                                                    <div class="">
                                                        <input type="number" name="classnamenumeric" required class="form-control" id="classnamenumeric" placeholder="Enter numeric value">
                                                        <span class="help-block"><i class="fas fa-info-circle"></i> Example: 1, 2, 3, 4 etc.</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group has-success">
                                                    <label for="section" class="control-label">Section</label>
                                                    <div class="">
                                                        <input type="text" name="section" class="form-control" required id="section" placeholder="Enter section">
                                                        <span class="help-block"><i class="fas fa-info-circle"></i> Example: A, B, C etc.</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group mt-4">
                                                    <button type="submit" name="submit" class="btn btn-success btn-labeled">
                                                        <span class="btn-label"><i class="fas fa-save"></i></span> Create Class
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/jquery-ui/jquery-ui.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/pace/pace.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php } ?>