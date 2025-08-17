<?php
session_start();
//error_reporting(0);
include('includes/config.php');?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>School Result Management System</title>
        
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <!-- Custom CSS -->
        <style>
            :root {
                --primary-color: #4361ee;
                --secondary-color: #3f37c9;
                --accent-color: #4cc9f0;
                --light-color: #f8f9fa;
                --dark-color: #212529;
                --success-color: #4bb543;
                --border-radius: 12px;
                --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                color: var(--dark-color);
                line-height: 1.6;
            }
            
            .container {
                width: 100%;
                max-width: 1200px;
                padding: 20px;
            }
            
            .card {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--box-shadow);
                overflow: hidden;
                display: flex;
                max-width: 1000px;
                margin: 0 auto;
            }
            
            .card-left {
                flex: 1;
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
                color: white;
                padding: 40px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
            }
            
            .card-left h2 {
                font-size: 2rem;
                margin-bottom: 20px;
                font-weight: 600;
            }
            
            .card-left p {
                margin-bottom: 30px;
                opacity: 0.9;
            }
            
            .card-left img {
                width: 80%;
                max-width: 300px;
                margin-bottom: 30px;
            }
            
            .card-right {
                flex: 1;
                padding: 40px;
            }
            
            .logo {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .logo h1 {
                color: var(--primary-color);
                font-size: 1.8rem;
                font-weight: 700;
            }
            
            .logo p {
                color: #6c757d;
                font-size: 0.9rem;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
                color: #495057;
            }
            
            .form-control {
                width: 100%;
                padding: 12px 15px;
                border: 1px solid #ced4da;
                border-radius: var(--border-radius);
                font-size: 1rem;
                transition: all 0.3s ease;
            }
            
            .form-control:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
                outline: none;
            }
            
            .btn {
                display: inline-block;
                background: var(--primary-color);
                color: white;
                border: none;
                padding: 12px 25px;
                border-radius: var(--border-radius);
                cursor: pointer;
                font-size: 1rem;
                font-weight: 500;
                transition: all 0.3s ease;
                text-align: center;
                width: 100%;
            }
            
            .btn:hover {
                background: var(--secondary-color);
                transform: translateY(-2px);
            }
            
            .btn i {
                margin-left: 5px;
            }
            
            .back-link {
                display: block;
                text-align: center;
                margin-top: 20px;
                color: var(--primary-color);
                text-decoration: none;
                font-size: 0.9rem;
            }
            
            .back-link:hover {
                text-decoration: underline;
            }
            
            .footer {
                text-align: center;
                margin-top: 30px;
                color: #6c757d;
                font-size: 0.8rem;
            }
            
            @media (max-width: 768px) {
                .card {
                    flex-direction: column;
                }
                
                .card-left {
                    padding: 30px 20px;
                }
                
                .card-right {
                    padding: 30px 20px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
                <div class="card-left">
                    <img src="https://cdn-icons-png.flaticon.com/512/3976/3976626.png" alt="Education Illustration">
                    <h2>Check Your Results Online</h2>
                    <p>Enter your roll number and class to view your academic performance and results.</p>
                </div>
                <div class="card-right">
                    <div class="logo">
                        <h1>Semester Results</h1>
                        <p>Access your academic records securely</p>
                    </div>
                    
                    <form action="result.php" method="post">
                        <div class="form-group">
                            <label for="rollid">Roll Number</label>
                            <input type="text" class="form-control" size="10" id="rollid" placeholder="Enter your roll number" autocomplete="off" name="rollid" required maxlength="10">
                        </div>
                        
                        <div class="form-group">
                            <label for="default">Class</label>
                            <select name="class" class="form-control" id="default" required>
                                <option value="">Select your class</option>
                                <?php 
                                $sql = "SELECT * from tblclasses";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                if($query->rowCount() > 0) {
                                    foreach($results as $result) { 
                                ?>
                                <option value="<?php echo htmlentities($result->id); ?>">
                                    <?php echo htmlentities($result->ClassName); ?> &mdash; Section <?php echo htmlentities($result->Section); ?>
                                </option>
                                <?php }} ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn">
                            View Results <i class="fas fa-arrow-right"></i>
                        </button>
                        
                        <a href="index.php" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Home
                        </a>
                    </form>
                    
                    <div class="footer">
                        <p>Student Result Portal &copy; <?php echo date('Y'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <!-- Custom Script -->
        <script>
            $(document).ready(function() {
                // Add animation to form elements
                $('.form-control').each(function(i) {
                    $(this).delay(i * 100).animate({
                        opacity: 1
                    }, 400);
                });
                
                // Form submission feedback
                $('form').submit(function() {
                    $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin"></i> Processing...');
                });
            });
        </script>
    </body>
</html>