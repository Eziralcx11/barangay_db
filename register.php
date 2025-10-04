<?php
include 'db/dbconn.php';

$swal = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO user (Username, Password, Role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        
        $swal = "Swal.fire({
            icon: 'success',
            title: 'Registration Successful',
            text: 'You can now log in!',
        }).then(function() {
            window.location = 'index.php';
        });";
    } else {
        
        $swal = "Swal.fire({
            icon: 'error',
            title: 'Registration Failed',
            text: 'Something went wrong. Try again.'
        });";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Barangay System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow p-4" style="width: 400px;">
    <h2 class="text-center mb-4">Register</h2>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">Login as</label>
        <select name="role" id="role" class="form-select" required>
          <option value="">-- Select Role --</option>
          <option value="admin">Admin</option>
          <option value="resident">Resident</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">Already registered? <a href="index.php">Login here</a></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($swal)) { ?>
<script>
  <?php echo $swal; ?>
</script>
<?php } ?>

</body>
</html>
