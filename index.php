<?php
session_start();
include "db/dbconn.php"; 

$swal = ""; 



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    $stmt = $conn->prepare("SELECT User_ID, Username, Password, Role FROM user WHERE Username = ? AND Role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['Password'];

        if (password_verify($password, $hashed_password)) {
            $_SESSION['User_ID'] = $row['User_ID'];
            $_SESSION['username'] = $row['Username'];
            $_SESSION['role'] = $row['Role'];

            if ($row['Role'] == "admin") {
             $swal = "Swal.fire({
            icon: 'success',
            title: 'Login Successful',
            text: 'Welcome back, " . $row['Username'] . "!',
            timer: 2000,
            showConfirmButton: false
             }).then(function() {
             window.location = 'admin_dashboard.php';
            });";
        } else {
             $swal = "Swal.fire({
                icon: 'success',
                title: 'Login Successful',
                text: 'Welcome back, " . $row['Username'] . "!',
                timer: 2000,
                showConfirmButton: false
                }).then(function() {
                window.location = 'resident_dashboard.php';
            });";
        }} else {
            $swal = "Swal.fire({ icon: 'error', title: 'Invalid Password', text: 'Please try again.' });";
        }
    } else {
        $swal = "Swal.fire({ icon: 'warning', title: 'User Not Found', text: 'Check your username and role.' });";
    }
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Barangay System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: url('lg.jpg') no-repeat center center fixed; background-size: auto;">  

<header>
<div class="p-3 text-white" style="background: linear-gradient(to right, #0066cc, #0099cc);">
    <div class="d-flex align-items-center">
      <img src="logo.png" alt="Logo" width="60" height="60" class="me-2">
      <h3 class="mb-0">BRGY. HUGO PEREZ TRECE MARTIRES</h3>
    </div>
</div>
</header>

<div class="container" class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <div class="row justify-content-center">
    <div class="col-md-4 mt-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="text-center mb-4">Login</h2>

          <form method="POST">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="mb-3">
              <label for="role" class="form-label">Login as</label>
              <select name="role" id="role" class="form-select" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="resident">Resident</option>
              </select>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>

          <p class="text-center mt-3">New user? <a href="register.php">Register here</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($swal)) { ?>
<script>
  <?php echo $swal; ?>
</script>
<?php } ?>


</body>
</html>
