<nav class="result-portal-navbar">
    <div class="navbar-container">
        <!-- Brand Section -->
        <div class="brand-section">
            <div class="portal-name">Result Portal</div>
            <div class="admin-label">Admin</div>
        </div>
        
        <!-- Logout Button -->
        <a href="logout.php" class="logout-button">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</nav>

<style>
/* Base Styles */
.result-portal-navbar {
    background-color: #ffffff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 0.8rem 1.5rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
}

/* Brand Section Styling */
.brand-section {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
}

.portal-name {
    font-size: 1.4rem;
    font-weight: 700;
    color: #2c3e50;
    letter-spacing: 0.5px;
}

.admin-label {
    background-color: #3498db;
    color: white;
    padding: 0.2rem 0.6rem;
    border-radius: 4px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Logout Button Styling */
.logout-button {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background-color: #e74c3c;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.logout-button:hover {
    background-color: #c0392b;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.logout-button i {
    font-size: 0.9rem;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .portal-name {
        font-size: 1.2rem;
    }
    
    .admin-label {
        font-size: 0.75rem;
        padding: 0.15rem 0.5rem;
    }
    
    .logout-button span {
        display: none;
    }
    
    .logout-button {
        padding: 0.5rem;
        border-radius: 50%;
        width: 34px;
        height: 34px;
        justify-content: center;
    }
}
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">