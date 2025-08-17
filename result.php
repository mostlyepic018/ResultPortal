<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Management System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js script removed -->

    <style>
        /* Original CSS styles remain unchanged */
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4bb543;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --border-radius: 8px;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h2 {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .student-info {
            padding: 25px;
            border-bottom: 1px solid #eee;
        }
        .student-info p {
            margin-bottom: 10px;
            display: flex;
        }
        .student-info b {
            min-width: 150px;
            display: inline-block;
            color: #555;
        }
        .result-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .result-table thead {
            background-color: #f8f9fa;
        }
        .result-table th,
        .result-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .result-summary {
            background-color: #f8f9fa;
            font-weight: 500;
        }
        .alert {
            padding: 15px;
            margin: 20px;
            border-radius: var(--border-radius);
            border: 1px solid transparent;
        }
        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
        }
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .back-link {
            display: inline-block;
            margin: 20px;
            padding: 10px 15px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
        }
        .back-link:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }
        .print-btn {
            text-align: center;
            margin: 20px 0;
        }
        .print-btn i {
            color: var(--primary-color);
            cursor: pointer;
            font-size: 24px;
            transition: all 0.3s ease;
        }
        .print-btn i:hover {
            color: var(--secondary-color);
            transform: scale(1.1);
        }
        
        /* Chart container styles removed */
        
        /* Performance indicator styles */
        .performance-indicator {
            margin: 25px auto;
            max-width: 600px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        .grade-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .grade {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .grade-text {
            font-size: 1.2rem;
            color: #555;
        }
        .performance-bar {
            height: 30px;
            background: #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            margin: 15px 0;
        }
        .performance-progress {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--accent-color) 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 500;
            transition: width 1s ease-in-out;
        }
        .skill-bars {
            margin-top: 25px;
        }
        .skill-item {
            margin-bottom: 15px;
        }
        .skill-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .skill-bar {
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
        }
        .skill-progress {
            height: 100%;
            border-radius: 5px;
            transition: width 1s ease-in-out;
        }
        
        /* Specific class for print-only content */
        .print-only {
            display: none;
        }
        
        @media (max-width: 768px) {
            .student-info p {
                flex-direction: column;
            }
            .student-info b {
                margin-bottom: 5px;
            }
            /* Chart-box style removed */
        }
        
        /* Hide elements with no-print class when printing */
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Student Result</h2>
            <p>Result Management System</p>
        </div>

        <div id="exampl">
            <?php
            $rollid = $_POST['rollid'];
            $classid = $_POST['class'];
            $_SESSION['rollid'] = $rollid;
            $_SESSION['classid'] = $classid;

            // Get student info
            $qery = "SELECT tblstudents.StudentName,tblstudents.RollId,tblstudents.RegDate,tblstudents.StudentId,tblstudents.Status,tblclasses.ClassName,tblclasses.Section 
                     FROM tblstudents 
                     JOIN tblclasses ON tblclasses.id=tblstudents.ClassId 
                     WHERE tblstudents.RollId=:rollid AND tblstudents.ClassId=:classid";
            $stmt = $dbh->prepare($qery);
            $stmt->bindParam(':rollid', $rollid, PDO::PARAM_STR);
            $stmt->bindParam(':classid', $classid, PDO::PARAM_STR);
            $stmt->execute();
            $resultss = $stmt->fetchAll(PDO::FETCH_OBJ);

            if($stmt->rowCount() > 0) {
                foreach($resultss as $row) {
            ?>
                <div class="student-info">
                    <p><b>Student Name:</b> <?php echo htmlentities($row->StudentName); ?></p>
                    <p><b>Student Roll Id:</b> <?php echo htmlentities($row->RollId); ?></p>
                    <p><b>Student Class:</b> <?php echo htmlentities($row->ClassName); ?> (<?php echo htmlentities($row->Section); ?>)</p>
                </div>

                <?php
                $query = "SELECT t.StudentName,t.RollId,t.ClassId,t.marks,SubjectId,tblsubjects.SubjectName 
                          FROM (SELECT sts.StudentName,sts.RollId,sts.ClassId,tr.marks,SubjectId 
                                FROM tblstudents AS sts 
                                JOIN tblresult AS tr ON tr.StudentId=sts.StudentId) AS t 
                          JOIN tblsubjects ON tblsubjects.id=t.SubjectId 
                          WHERE (t.RollId=:rollid AND t.ClassId=:classid)";
                $query = $dbh->prepare($query);
                $query->bindParam(':rollid', $rollid, PDO::PARAM_STR);
                $query->bindParam(':classid', $classid, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                $cnt = 1;
                $totlcount = 0;
                $subjectCount = 0;
                $subjectNames = array();
                $subjectMarks = array();

                if($query->rowCount() > 0) {
                    foreach($results as $result) {
                        $totalmarks = $result->marks;
                        $totlcount += $totalmarks;
                        $subjectCount++;
                        $subjectNames[] = $result->SubjectName;
                        $subjectMarks[] = $totalmarks;
                    }
                    
                    $percentageScore = ($totlcount/($subjectCount*100))*100;
                    $formattedPercentage = number_format($percentageScore, 2);
                    
                    // Determine grade based on percentage
                    $grade = '';
                    $gradeComment = '';
                    
                    if($percentageScore >= 90) {
                        $grade = 'A+';
                        $gradeComment = 'Outstanding Performance';
                        $gradeColor = '#4BB543';
                    } elseif($percentageScore >= 80) {
                        $grade = 'A';
                        $gradeComment = 'Excellent Performance';
                        $gradeColor = '#4361EE';
                    } elseif($percentageScore >= 70) {
                        $grade = 'B';
                        $gradeComment = 'Very Good Performance';
                        $gradeColor = '#3A86FF';
                    } elseif($percentageScore >= 60) {
                        $grade = 'C';
                        $gradeComment = 'Good Performance';
                        $gradeColor = '#4CC9F0';
                    } elseif($percentageScore >= 50) {
                        $grade = 'D';
                        $gradeComment = 'Average Performance';
                        $gradeColor = '#FFB703';
                    } elseif($percentageScore >= 40) {
                        $grade = 'E';
                        $gradeComment = 'Below Average';
                        $gradeColor = '#FB8500';
                    } else {
                        $grade = 'F';
                        $gradeComment = 'Needs Improvement';
                        $gradeColor = '#DC3545';
                    }
                    
                    // Convert PHP arrays to JSON for JavaScript
                    $subjectNamesJSON = json_encode($subjectNames);
                    $subjectMarksJSON = json_encode($subjectMarks);
                ?>
                    <!-- Main result table (will be included in print) -->
                    <table class="result-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cnt = 1;
                            foreach($results as $result) {
                                $totalmarks = $result->marks;
                            ?>
                            <tr>
                                <td><?php echo htmlentities($cnt); ?></td>
                                <td><?php echo htmlentities($result->SubjectName); ?></td>
                                <td><?php echo htmlentities($totalmarks); ?></td>
                            </tr>
                            <?php
                                $cnt++;
                            }
                            ?>
                            <tr class="result-summary">
                                <td colspan="2">Total Marks</td>
                                <td><b><?php echo htmlentities($totlcount); ?></b> out of <b><?php echo htmlentities($subjectCount*100); ?></b></td>
                            </tr>
                            <tr class="result-summary">
                                <td colspan="2">Percentage</td>
                                <td><b><?php echo htmlentities($formattedPercentage); ?>%</b></td>
                            </tr>
                            <tr class="result-summary">
                                <td colspan="2">Grade</td>
                                <td><b><?php echo htmlentities($grade); ?></b> (<?php echo htmlentities($gradeComment); ?>)</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <!-- This simplified section will only be visible when printing -->
                    <div class="print-only">
                        <p style="text-align: center; margin: 20px 0; font-style: italic;">
                            This report is generated by the Result Management System on <?php echo date('F j, Y'); ?>.
                        </p>
                    </div>
                    
                    <!-- Performance Indicator Section - will be hidden in print -->
                    <div class="performance-indicator no-print">
                        <div class="grade-info">
                            <div class="grade" style="color: <?php echo $gradeColor; ?>"><?php echo $grade; ?></div>
                            <div class="grade-text"><?php echo $gradeComment; ?></div>
                        </div>
                        
                        <div>
                            <p>Overall Performance</p>
                            <div class="performance-bar">
                                <div class="performance-progress" style="width: <?php echo $formattedPercentage; ?>%">
                                    <?php echo $formattedPercentage; ?>%
                                </div>
                            </div>
                        </div>
                        
                        <div class="skill-bars">
                            <?php
                            foreach($results as $key => $result) {
                                $subjectMark = $result->marks;
                                $subjectPercentage = ($subjectMark/100)*100;
                                
                                // Determine color based on performance
                                if($subjectPercentage >= 80) {
                                    $barColor = 'var(--success-color)';
                                } elseif($subjectPercentage >= 60) {
                                    $barColor = 'var(--primary-color)';
                                } elseif($subjectPercentage >= 40) {
                                    $barColor = 'var(--warning-color)';
                                } else {
                                    $barColor = 'var(--danger-color)';
                                }
                            ?>
                            <div class="skill-item">
                                <div class="skill-info">
                                    <span><?php echo htmlentities($result->SubjectName); ?></span>
                                    <span><?php echo htmlentities($subjectMark); ?>/100</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: <?php echo $subjectPercentage; ?>%; background-color: <?php echo $barColor; ?>"></div>
                                </div>
                            </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Charts for Visual Representation - will be hidden in print -->
                    <!-- Charts container removed -->
                    
                    <script>
                    // Chart initialization script removed
                    </script>

                    <div class="print-btn no-print">
                        <i class="fas fa-print" onclick="CallPrint()" title="Print Result"></i>
                    </div>
                <?php
                } else {
                ?>
                    <div class="alert alert-warning">
                        <strong>Notice!</strong> Your result has not been declared yet.
                    </div>
                <?php
                }
                } // end foreach
            } else {
                ?>
                <div class="alert alert-danger">
                    <strong>Error!</strong> Invalid Roll Id or Class.
                </div>
                <?php
            }
            ?>
        </div>

        <div style="text-align: center;" class="no-print">
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        function CallPrint() {
            // Create a new window for printing
            var printWindow = window.open('', '', 'width=800,height=900');
            
            // Create the print content with only essential elements
            printWindow.document.write('<html><head><title>Student Result</title>');
            printWindow.document.write('<style>');
            printWindow.document.write(`
                body { font-family: 'Arial', sans-serif; margin: 20px; line-height: 1.6; }
                .header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #4361ee; }
                .header h2 { margin: 0; color: #4361ee; }
                .header p { margin: 5px 0 0; }
                .student-info { margin-bottom: 20px; }
                .student-info p { margin: 5px 0; }
                .student-info b { font-weight: bold; display: inline-block; width: 120px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { padding: 10px; text-align: center; border: 1px solid #ddd; }
                thead { background-color: #f8f9fa; }
                .result-summary { font-weight: bold; background-color: #f8f9fa; }
                .footer { margin-top: 30px; text-align: center; font-style: italic; font-size: 0.9em; color: #666; }
                @media print { body { -webkit-print-color-adjust: exact; color-adjust: exact; } }
            `);
            printWindow.document.write('</style></head><body>');
            
            // Header
            printWindow.document.write('<div class="header">');
            printWindow.document.write('<h2>Student Result</h2>');
            printWindow.document.write('<p>Result Management System</p>');
            printWindow.document.write('</div>');
            
            // Student info
            printWindow.document.write('<div class="student-info">');
            <?php if(isset($row)): ?>
            printWindow.document.write('<p><b>Student Name:</b> <?php echo htmlentities($row->StudentName); ?></p>');
            printWindow.document.write('<p><b>Roll Id:</b> <?php echo htmlentities($row->RollId); ?></p>');
            printWindow.document.write('<p><b>Class:</b> <?php echo htmlentities($row->ClassName); ?> (<?php echo htmlentities($row->Section); ?>)</p>');
            <?php endif; ?>
            printWindow.document.write('</div>');
            
            // Results table
            printWindow.document.write('<table>');
            printWindow.document.write('<thead><tr><th>#</th><th>Subject</th><th>Marks</th></tr></thead>');
            printWindow.document.write('<tbody>');
            
            <?php if(isset($results)): ?>
            <?php $cnt = 1; foreach($results as $result): ?>
            printWindow.document.write('<tr>');
            printWindow.document.write('<td><?php echo $cnt; ?></td>');
            printWindow.document.write('<td><?php echo htmlentities($result->SubjectName); ?></td>');
            printWindow.document.write('<td><?php echo htmlentities($result->marks); ?></td>');
            printWindow.document.write('</tr>');
            <?php $cnt++; endforeach; ?>
            
            // Summary rows
            printWindow.document.write('<tr class="result-summary">');
            printWindow.document.write('<td colspan="2">Total Marks</td>');
            printWindow.document.write('<td><b><?php echo htmlentities($totlcount); ?></b> out of <b><?php echo htmlentities($subjectCount*100); ?></b></td>');
            printWindow.document.write('</tr>');
            
            printWindow.document.write('<tr class="result-summary">');
            printWindow.document.write('<td colspan="2">Percentage</td>');
            printWindow.document.write('<td><b><?php echo htmlentities($formattedPercentage); ?>%</b></td>');
            printWindow.document.write('</tr>');
            
            printWindow.document.write('<tr class="result-summary">');
            printWindow.document.write('<td colspan="2">Grade</td>');
            printWindow.document.write('<td><b><?php echo htmlentities($grade); ?></b> (<?php echo htmlentities($gradeComment); ?>)</td>');
            printWindow.document.write('</tr>');
            <?php endif; ?>
            
            printWindow.document.write('</tbody></table>');
            
            // Footer with date
            printWindow.document.write('<div class="footer">');
            printWindow.document.write('This report was generated on <?php echo date("F j, Y"); ?>');
            printWindow.document.write('</div>');
            
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            
            // Wait for content to load before printing
            printWindow.onload = function() {
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            };
        }
    </script>
</body>
</html>