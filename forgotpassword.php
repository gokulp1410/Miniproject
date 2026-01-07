<?php
session_start();
include("connection.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $new_password = trim($_POST["new_password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Check if email exists
    $sql = "SELECT * FROM login WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        if ($new_password === $confirm_password) {
            // Update password
            $update = "UPDATE login SET password='$new_password' WHERE email='$email'";
            if (mysqli_query($conn, $update)) {
                $message = "<div class='alert alert-success text-center'>Password updated successfully! <a href='login.php' class='alert-link'>Login now</a></div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>Error updating password. Please try again.</div>";
            }
        } else {
            $message = "<div class='alert alert-warning text-center'>Passwords do not match!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>Email not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('indexheader.php'); ?>
<body>
    <?php include('indexnav.php'); ?>

    <div class="container-fluid pt-5">
        <div class="container">
            <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                <h1 class="display-5 text-uppercase mb-0">Forgot Password</h1>
            </div>

            <?= $message; ?>

            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="email" class="form-control bg-light border-0 px-4" 
                                       name="email" placeholder="Enter your registered email" required 
                                       style="height: 55px;">
                            </div>

                            <div class="col-12">
                                <input type="password" class="form-control bg-light border-0 px-4" 
                                       name="new_password" placeholder="Enter new password" required 
                                       style="height: 55px;">
                            </div>

                            <div class="col-12">
                                <input type="password" class="form-control bg-light border-0 px-4" 
                                       name="confirm_password" placeholder="Confirm new password" required 
                                       style="height: 55px;">
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">
                                    Reset Password
                                </button>
                            </div>

                            <div class="col-12 text-center mt-2">
                                <a href="login.php" class="text-primary fw-bold" style="text-decoration: none;">
                                    Back to Login
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="bg-light p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                        <img src="https://images.unsplash.com/photo-16017581259
