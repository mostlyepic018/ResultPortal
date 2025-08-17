<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin']) == 0) {   
    header("Location: index.php"); 
    exit;
}

$msg = $error = "";

if(isset($_POST['submit'])) {
    $subjectname = trim($_POST['subjectname']);
    $subjectcode = trim($_POST['subjectcode']);

    // Case-insensitive check for duplicate subject name or code
    $sql = "SELECT * FROM tblsubjects WHERE LOWER(SubjectName) = LOWER(:subjectname) OR LOWER(SubjectCode) = LOWER(:subjectcode)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':subjectname', $subjectname, PDO::PARAM_STR);
    $query->bindParam(':subjectcode', $subjectcode, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() > 0) {
        $error = "Subject already exists with the same name or code.";
    } else {
        $sql = "INSERT INTO tblsubjects (SubjectName, SubjectCode) VALUES (:subjectname, :subjectcode)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':subjectname', $subjectname, PDO::PARAM_STR);
        $query->bindParam(':subjectcode', $subjectcode, PDO::PARAM_STR);
        if($query->execute()) {
            $msg = "Subject created successfully";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SMS Admin | Subject Creation</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="top-navbar-fixed">
<div class="main-wrapper">
    <?php include('includes/topbar.php');?>
    <div class="content-wrapper">
        <div class="content-container">
            <?php include('includes/leftbar.php');?>  
            <div class="main-page">
                <div class="container-fluid">
                    <div class="row page-title-div">
                        <div class="col-md-6"><h2 class="title">Subject Creation</h2></div>
                    </div>
                    <div class="row breadcrumb-div">
                        <div class="col-md-6">
                            <ul class="breadcrumb">
                                <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                                <li>Subjects</li>
                                <li class="active">Create Subject</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel">
                                <div class="panel-heading"><h5>Create Subject</h5></div>
                                <div class="panel-body">
                                    <form class="form-horizontal" method="post" id="subjectForm">
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Subject Name</label>
                                            <div class="col-sm-10">
                                                <input type="text" name="subjectname" id="subjectname" class="form-control" placeholder="Subject Name" required>
                                                <span id="subjectname-status" class="text-danger small"></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Subject Code</label>
                                            <div class="col-sm-10">
                                                <input type="text" name="subjectcode" id="subjectcode" class="form-control" placeholder="Subject Code" required>
                                                <span id="subjectcode-status" class="text-danger small"></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-2 col-sm-10">
                                                <button type="submit" name="submit" class="btn btn-primary" id="submitBtn">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php if($msg): ?>
                                        <script>
                                            Swal.fire('Success!', '<?= $msg ?>', 'success');
                                        </script>
                                    <?php elseif($error): ?>
                                        <script>
                                            Swal.fire('Error!', '<?= $error ?>', 'error');
                                        </script>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>
<script>
    // Prevent spaces in Subject Code
    $('#subjectcode').on('keypress', function(e) {
        if (e.which === 32) return false;
    });

    // AJAX live validation
    $('#subjectname, #subjectcode').on('input', function () {
        const name = $('#subjectname').val().trim();
        const code = $('#subjectcode').val().trim();
        if (name.length === 0 && code.length === 0) return;

        $.ajax({
            url: "check_subject_ajax.php",
            method: "POST",
            data: { subjectname: name, subjectcode: code },
            success: function(response) {
                const data = JSON.parse(response);
                $('#subjectname-status').text(data.nameExists ? 'Subject name already exists.' : '');
                $('#subjectcode-status').text(data.codeExists ? 'Subject code already exists.' : '');

                $('#submitBtn').prop('disabled', data.nameExists || data.codeExists);
            }
        });
    });
</script>
</body>
</html>
