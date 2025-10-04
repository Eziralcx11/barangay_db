<?php
session_start();
include "db/dbconn.php"; 

if (!isset($_SESSION["User_ID"])) {
    header("Location: index.php");
    exit(); 
}  

$user_id = $_SESSION['User_ID'];

$stmt = $conn->prepare("SELECT * FROM residents WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$resident = $result->fetch_assoc();
$stmt->close();

if (!$resident) {
    echo "<div class='alert alert-danger'>No resident record found. Please complete your profile.</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      width: 250px;
      background: #004085;
      color: white;
      padding: 20px;
      text-align: center;
    }
    .sidebar img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      margin-bottom: 15px;
    }
    .sidebar h4 {
      margin-bottom: 20px;
      text-transform: uppercase;
      font-size: 18px;
    }
    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      margin: 8px 0;
      padding: 10px;
      border-radius: 5px;
      font-size: 15px;
      text-align: left;
    }
    .sidebar a:hover {
      background: #0056b3;
    }

    .hamburger {
      display: none;
      position: fixed;
      top: 15px;
      left: 15px;
      font-size: 28px;
      cursor: pointer;
      color: #003366;
      z-index: 1001;
      background: white;
      padding: 5px 10px;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .content {
      flex-grow: 1;
      padding: 20px;
      background: #f9f9f9;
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
<body class="bg-light"> 

<div class="hamburger" onclick="toggleSidebar()">☰</div>

<div class="sidebar" id="sidebar">
    <img src="logo.png" alt="Barangay Logo">
    <h4>Resident Menu</h4>
    <a href="my_profile.php"> My Profile</a>
    <a href="Resident.php"> Residents Clearance</a>
    <a href="request_clearance.php"> Request Clearance</a>
    <a href="barangay_blotter.php">File a Blotter</a>
    <a href="Household.php">Household</a>
    <hr>
    <a href="logout.php" class="btn btn-danger btn-sm w-100">Logout</a>
  </div>


<div class="container container-fluid">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-primary text-white text-center">
      <h3 class="mb-0">My Profile</h3>
    </div>
    <div class="card-body p-4">
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">First Name:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Fname']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Middle Name:</div>
        <div class="col-sm-8">
        <?= !empty($resident['Mname']) ? htmlspecialchars($resident['Mname']) : 'N/A'; ?>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Last Name:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Lname']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Address:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Address']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Birthdate:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Birthdate']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Gender:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Gender']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Contact:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Contact']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Household #:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['Household_Num']) ?></div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Family Position:</div>
        <div class="col-sm-8"><?= htmlspecialchars($resident['FamilyPosition']) ?></div>
      </div>
    </div>
    <div class="card-footer text-center">
      <a href="resident_dashboard.php" class="btn btn-secondary">Back</a>
    </div>
  </div>
</div>

<script>
  function toggleSidebar() {
    var sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
