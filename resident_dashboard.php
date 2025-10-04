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
$hasRecord = $result->num_rows > 0;
$stmt->close();

if (!$hasRecord) {
    header("Location: resident_form.php");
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
  <title>Resident Dashboard</title>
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
      transition: transform 0.3s ease-in-out;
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
  
    .content {
      flex-grow: 1;
      padding: 20px;
      background: #f9f9f9;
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

    .announcements, .calendar {
      background: white;
      padding: 20px;
      margin-top: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .announcements h3, .calendar h3 {
      margin-top: 0;
      color: #0a3d91;
    }
    .announcements ul {
      list-style: none;
      padding: 0;
    }
    .announcements li {
      padding: 8px;
      margin-bottom: 6px;
      background: #f1f5fb;
      border-radius: 6px;
    }
    .calendar table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }
    .calendar th {
      background: #0a3d91;
      color: white;
    }
    .calendar td {
      height: 50px;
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

  <div class="content container-fluid">
    <h2>Welcome, <span class="text-primary"><?php echo ucfirst($username); ?></span>!</h2>
    <p>You logged in as: <b><?php echo $role; ?></b></p>

    <div class="row">
      <div class="col-12 col-md-6">
        <div class="announcements">
          <h3>📢 Barangay Announcements</h3>
          <ul>
            <li>Barangay Assembly – Oct 15, 2025 (2:00 PM @ Covered Court)</li>
            <li>Free Medical Check-up – Oct 20, 2025</li>
            <li>Reminder: Curfew Hours 10:00 PM – 4:00 AM</li>
          </ul>
        </div>
      </div>

      
      <div class="col-12 col-md-6">
        <div class="calendar">
          <h3>📆 Calendar</h3>
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <tr>
                <th>Sun</th><th>Mon</th><th>Tue</th>
                <th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
              </tr>
              <tr>
                <td></td><td>1</td><td>2</td><td>3</td>
                <td>4</td><td>5</td><td>6</td>
              </tr>
              <tr>
                <td>7</td><td>8</td><td>9</td><td>10</td>
                <td>11</td><td>12</td><td>13</td>
              </tr>
              <tr>
                <td>14</td><td>15</td><td>16</td><td>17</td>
                <td>18</td><td>19</td><td>20</td>
              </tr>
              <tr>
                <td>21</td><td>22</td><td>23</td><td>24</td>
                <td>25</td><td>26</td><td>27</td>
              </tr>
              <tr>
                <td>28</td><td>29</td><td>30</td><td>31</td>
                <td></td><td></td><td></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div> 

  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("active");
    }
  </script>
</body>
</html>
