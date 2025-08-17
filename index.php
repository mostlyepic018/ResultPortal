<?php
error_reporting(0);
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Student Result Portal</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Custom CSS -->
    <link href="css/styles.css" rel="stylesheet">
    <style>
        :root {
            --primary: #00eaff;
            --secondary: #ff00ff;
            --dark: #0f0f0f;
            --darker: #1a1a2e;
            --light: #ffffff;
            --transition: all 0.3s ease;
        }
        
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background-color: var(--dark);
            color: var(--light);
            line-height: 1.6;
        }
        
        /* Navbar Styling */
        .navbar {
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            padding: 15px 0;
            transition: var(--transition);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .navbar-brand:hover {
            color: var(--secondary);
        }
        
        .navbar-nav .nav-link {
            color: var(--primary);
            font-weight: 500;
            margin: 0 10px;
            position: relative;
            transition: var(--transition);
        }
        
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--secondary);
            bottom: -2px;
            left: 0;
            transition: var(--transition);
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--secondary);
            text-shadow: 0 0 5px var(--secondary), 0 0 10px var(--secondary);
        }
        
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }
        
        /* Hero Section */
        .parallax {
            height: 100vh;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            /* Replace this with the new background image */
            background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop');
        }
        
        .parallax::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 15, 15, 0.7) 0%, rgba(26, 26, 46, 0.8) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
            animation: fadeInDown 1s;
        }
        
        .hero-content p {
            font-size: 1.4rem;
            margin-bottom: 30px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.8);
            animation: fadeInUp 1s;
        }
        
        /* Section Styling */
        .section {
            padding: 100px 20px;
            text-align: center;
        }
        
        .section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
            color: var(--primary);
        }
        
        .section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        /* Notice Board */
        .notice-board {
            background: var(--darker);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border-radius: 15px;
            padding: 40px;
            transform: translateY(0);
            transition: var(--transition);
            border: 1px solid rgba(0, 234, 255, 0.1);
        }
        
        .notice-board:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 234, 255, 0.2);
        }
        
        .notice-title {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .notice-title i {
            font-size: 1.8rem;
            margin-right: 15px;
            color: var(--primary);
        }
        
        .notice-list {
            list-style: none;
            padding: 0;
        }
        
        .notice-list li {
            padding: 15px;
            margin-bottom: 10px;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }
        
        .notice-list li:last-child {
            border-bottom: none;
        }
        
        .notice-list li:hover {
            background: rgba(0, 234, 255, 0.05);
            border-radius: 8px;
        }
        
        .notice-list li a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .notice-list li a:before {
            content: '\f0da';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .notice-list li a:hover {
            color: var(--secondary);
            text-shadow: 0 0 5px var(--secondary);
            transform: translateX(5px);
        }
        
        /* Floating Button */
        .floating-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: var(--dark);
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0, 234, 255, 0.3);
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: var(--transition);
            z-index: 100;
        }
        
        .floating-button i {
            margin-right: 10px;
        }
        
        .floating-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 0, 255, 0.4);
            color: white;
        }
        
        /* Footer with Background */
        footer {
            background: var(--darker);
            color: var(--light);
            padding: 50px 0 30px;
            text-align: center;
            margin-top: 50px;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1491895200222-0fc4a4c35e18?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 26, 46, 0.95);
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            color: var(--primary);
            margin: 0 15px;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--secondary);
        }
        
        .social-icons {
            margin-bottom: 20px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(0, 234, 255, 0.1);
            border-radius: 50%;
            margin: 0 10px;
            color: var(--primary);
            transition: var(--transition);
        }
        
        .social-icons a:hover {
            background: var(--primary);
            color: var(--dark);
            transform: translateY(-5px);
        }
        
        .copyright {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 20px;
        }
        
        /* Stats Section */
        .stats-section {
            background-image: url('https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            padding: 80px 0;
            margin: 80px 0;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 15, 15, 0.9) 0%, rgba(26, 26, 46, 0.9) 100%);
        }
        
        .stats-container {
            position: relative;
            z-index: 2;
        }
        
        .stat-item {
            padding: 30px;
            text-align: center;
            transition: var(--transition);
        }
        
        .stat-item:hover {
            transform: translateY(-10px);
        }
        
        .stat-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light);
            margin-bottom: 10px;
        }
        
        .stat-text {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content p {
                font-size: 1.2rem;
            }
            
            .section {
                padding: 70px 15px;
            }
            
            .notice-board {
                padding: 30px;
            }
            
            .stat-item {
                margin-bottom: 30px;
            }
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Result Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="find-result.php"><i class="fas fa-user-graduate me-1"></i> Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-login.php"><i class="fas fa-user-shield me-1"></i> Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Parallax Hero Section -->
    <div id="home" class="parallax">
        <div class="hero-content">
            <h1 class="animate__animated animate__fadeInDown">Student Result Portal</h1>
            <p class="animate__animated animate__fadeInUp">A seamless way to access and manage student results efficiently</p>
            <a href="find-result.php" class="btn btn-lg" style="background: linear-gradient(45deg, var(--primary), var(--secondary)); color: var(--dark); font-weight: 600; padding: 12px 30px; border-radius: 50px; transition: var(--transition);">
                <i class="fas fa-search me-2"></i> Find Your Results
            </a>
        </div>
    </div>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container stats-container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number" id="studentCount">2500+</div>
                        <div class="stat-text">Students</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-number" id="facultyCount">150+</div>
                        <div class="stat-text">Faculty Members</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="stat-number" id="courseCount">50+</div>
                        <div class="stat-text">Courses</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-number" id="achievementCount">95%</div>
                        <div class="stat-text">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notice Board Section -->
    <section class="section container">
        <h2 class="animate__animated animate__fadeIn">Latest Announcements</h2>
        <div class="notice-board animate__animated animate__fadeInUp">
            <div class="notice-title">
                <i class="fas fa-bullhorn"></i>
                <h3>Notice Board</h3>
            </div>
            <div class="notice-content">
                <marquee direction="up" scrollamount="3" onmouseover="this.stop();" onmouseout="this.start();" style="height: 300px;">
                    <ul class="notice-list">
                        <?php 
                        $sql = "SELECT * FROM tblnotice ORDER BY postingDate DESC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        
                        if ($query->rowCount() > 0) {
                            foreach ($results as $result) {
                                $postingDate = date('d M Y', strtotime($result->postingDate));
                                echo '<li>
                                    <a href="notice-details.php?nid='.htmlentities($result->id).'">
                                        '.htmlentities($result->noticeTitle).'
                                        <span class="float-end text-muted small">'.$postingDate.'</span>
                                    </a>
                                </li>';
                            }
                        } else {
                            echo '<li>No notices available at the moment.</li>';
                        }
                        ?>
                    </ul>
                </marquee>
            </div>
        </div>
    </section>

    <!-- Floating Button -->
    <a href="find-result.php" class="floating-button">
        <i class="fas fa-search"></i> Check Results
    </a>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="find-result.php">Results</a>
                    <a href="about.php">About</a>
                    <a href="contact.php">Contact</a>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> Student Result Portal. All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Navbar color change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(26, 26, 46, 0.98)';
                navbar.style.padding = '10px 0';
            } else {
                navbar.style.background = 'rgba(26, 26, 46, 0.95)';
                navbar.style.padding = '15px 0';
            }
        });
        
        // Add animation classes when elements come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__fadeIn');
                    entry.target.style.opacity = 1;
                }
            });
        }, {threshold: 0.1});
        
        document.querySelectorAll('.section h2, .notice-board, .stat-item').forEach(el => {
            el.style.opacity = 0;
            observer.observe(el);
        });
        
        // Counter animation for stats
        function animateCounter(elementId, end, duration) {
            const obj = document.getElementById(elementId);
            let start = 0;
            const range = end - start;
            const increment = end > start ? 1 : -1;
            const stepTime = Math.abs(Math.floor(duration / range));
            
            const timer = setInterval(() => {
                start += increment;
                obj.textContent = start + (elementId === 'achievementCount' ? '%' : '+');
                if (start === end) {
                    clearInterval(timer);
                }
            }, stepTime);
        }
        
        // Trigger counter animation when stats section is in view
        const statsObserver = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                animateCounter('studentCount', 2500, 2000);
                animateCounter('facultyCount', 150, 2000);
                animateCounter('courseCount', 50, 2000);
                animateCounter('achievementCount', 95, 2000);
                statsObserver.disconnect();
            }
        }, {threshold: 0.5});
        
        statsObserver.observe(document.querySelector('.stats-section'));
    </script>
</body>
</html>