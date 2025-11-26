<?php
// dashboard.php
// Main menu. Requires login.
session_start();
require_once 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Optionally you can implement role-based access control using $_SESSION['role']
$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'staff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>CareLink — Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
/* NAVBAR FIX */
.navbar {
    width: 100%;
    box-sizing: border-box; /* include padding in width */
    background: #1e88e5;
    color: white;
    padding: 14px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    flex-wrap: wrap; /* allow wrapping on small screens */
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    overflow-x: hidden; /* prevent horizontal overflow */
    gap: 12px; /* space between wrapped items */
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 1;    /* logo can shrink if needed */
    min-width: 0;      /* allow flex item to shrink below content size */
    max-width: calc(100% - 200px); /* leave room for right side, but responsive */
}

.logo-container img {
    height: 40px;
    width: auto;
    object-fit: contain;
    display: block;
    flex-shrink: 0; /* don't shrink the image */
}

.logo-text {
    font-size: 20px;
    font-weight: bold;
    color: white;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis; /* truncate if too long */
    min-width: 0; /* allow text to shrink */
    max-width: 100%; /* respect container width */
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    flex-shrink: 1; /* allow shrinking on small screens */
    min-width: 0; /* allow flex item to shrink */
}

/* Responsive adjustments for smaller screens */
@media (max-width: 768px) {
    .navbar {
        padding: 12px 16px;
    }
    
    .logo-container {
        max-width: calc(100% - 150px);
    }
    
    .logo-text {
        font-size: 18px;
    }
}

@media (max-width: 480px) {
    .navbar {
        padding: 10px 12px;
        gap: 8px;
    }
    
    .logo-container {
        max-width: 100%; /* take full width when wrapped */
        width: 100%; /* force wrap on very small screens */
    }
    
    .logo-text {
        font-size: 16px;
    }
    
    .navbar-right {
        width: 100%; /* take full width when wrapped */
        justify-content: flex-end; /* align to right */
    }
}



/* DASHBOARD CARDS */
.dashboard {
    display:flex;
    justify-content:center;
    gap: 28px;

    /* Push content DOWN because navbar is fixed */
    margin: 140px auto;       /* FIXED HERE */
    max-width: 960px;
}

.card {
    width: 240px;
    height: 200px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    transition: transform .22s;
}

.card:hover { transform: translateY(-8px); }

.card h3 { color: #1e88e5; margin: 0 0 6px 0; }

.card a { text-decoration:none; color:#1565c0; font-weight:700; }
</style>

</head>
<body>
<div class="navbar">
    <div class="logo-container">
        <img src="carelinklogo.jpg" alt="CareLink Logo">
        <span class="logo-text">CareLink Dashboard</span>
    </div>

    <div class="navbar-right">
        Hi, <strong><?= htmlspecialchars($username) ?></strong> |
        <a href="logout.php" style="color:#fff;text-decoration:underline;">Logout</a>
    </div>
</div>



  <div class="dashboard" role="navigation" aria-label="main dashboard">
    <div class="card">
      <h3>Doctors</h3>
      <a href="doctors/list.php">Manage doctors →</a>
    </div>

    <div class="card">
      <h3>Patients</h3>
      <a href="patients/list.php">Manage patients →</a>
    </div>

    <div class="card">
      <h3>Medical Records</h3>
      <a href="records/list.php">Manage records →</a>
    </div>
  </div>
</body>
</html>
