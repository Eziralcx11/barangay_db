<?php
session_start();
if (!isset($_SESSION["User_ID"])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION["username"];
$role = $_SESSION["role"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barangay Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    .sidebar {
      height: 100vh;
      background: #003366;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      padding-top: 20px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin: 5px 0;
      border-radius: 4px;
    }
    .sidebar a:hover {
      background: #005599;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
    .welcome {
      background: linear-gradient(to right, #0066cc, #0099cc);
      color: white;
      padding: 15px;
      border-radius: 8px;
    }

     @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        transform: translateX(-100%);
        z-index: 1000;
      }
      .sidebar.active {
        transform: translateX(0);
      }
      .hamburger {
        display: block;
      }
      .content {
        margin-left: 0;
        padding-top: 60px;
      }
    }
  </style>
</head>
<body>
  <div class="hamburger" onclick="toggleSidebar()">☰</div>
  
  <div class="sidebar">
    <div class="text-center mb-4">
      <img src="logo.png" width="80" height="80" alt="Logo" class="mb-2">
      <h5>BRGY. HUGO PEREZ</h5>
    </div>
    <a href="#">Dashboard</a>
    <a href="#">Resident Records</a>
    <a href="#">Blotter Records</a>
    <a href="#">Clearances</a>
    <a href="#">Reports</a>
    <a href="logout.php" class="bg-danger">Logout</a>
  </div>

  
  <div class="content">
    <div class="welcome">
      <h3>Hello, <?= $username ?> 👋</h3>
      <p>You are logged in as: <b><?= $role ?></b></p>
    </div>

    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h5>Total Residents</h5>
            <p class="fs-3 text-primary">120</p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h5>Households</h5>
            <p class="fs-3 text-success">35</p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h5>Clearances</h5>
            <p class="fs-3 text-warning">15</p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h5>Blotter Cases</h5>
            <p class="fs-3 text-danger">8</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
