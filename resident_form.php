<?php
session_start();
include 'db/dbconn.php';

$user_id = $_SESSION['User_ID'] ?? null;

$swal = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && $user_id) {
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $Birthdate = $_POST['Birthdate'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $household_num = $_POST['household_num'];
    $family_position = $_POST['family_position'];

    if (empty($mname)) {
    $mname = "N/A";
}  

    $stmt = $conn->prepare("INSERT INTO residents 
        (user_id, Fname, Mname, Lname, Address, Birthdate, Gender, Contact, Household_Num, FamilyPosition) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("isssssssis", 
            $user_id, $fname, $mname, $lname, $address, $Birthdate, $gender, $contact, $household_num, $family_position);

        if ($stmt->execute()) {
            
            $swal = "
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved Successfully!',
                    text: 'Resident information has been saved.',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href = 'resident_dashboard.php';
                });
            });
            </script>
            ";
        } else {
            
            $swal = "
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Database error: " . addslashes($stmt->error) . "'
                });
            });
            </script>
            ";
        }
        $stmt->close();
    } else {
        $swal = "
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Prepare failed: " . addslashes($conn->error) . "'
            });
        });
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resident Information Form</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Resident Information Form</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">First Name:</label>
                    <input type="text" name="fname" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Middle Name:</label>
                    <input type="text" name="mname" class="form-control">
                    <label>
                      <input type="checkbox" id="noMiddleName" onclick="handleNoMiddleName()"> No Middle Name
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name:</label>
                    <input type="text" name="lname" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address:</label>
                    <input type="text" name="address" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Birthdate:</label>
                    <input type="date" name="Birthdate" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender:</label>
                    <select name="gender" class="form-select" required>
                        <option value="" disabled selected>-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact:</label>
                    <input type="text" name="contact" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Household Number:</label>
                    <input type="text" name="household_num" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Family Position:</label>
                    <select name="family_position" class="form-select">
                        <option value="" disabled selected>-- Select Position --</option>
                        <option value="Father">Father</option>
                        <option value="Mother">Mother</option>
                        <option value="Son">Son</option>
                        <option value="Daughter">Daughter</option>
                        <option value="Grandparent">Grandparent</option>
                        <option value="Relative">Relative</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $swal ?>

<script>
function handleNoMiddleName() {
    let checkbox = document.getElementById("noMiddleName");
    let middleInput = document.getElementById("middleNameInput");

    if (checkbox.checked) {
        middleInput.value = "N/A";
        middleInput.readOnly = true; 
    } else {
        middleInput.value = "";
        middleInput.readOnly = false; 
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</html>


