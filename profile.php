<?php
session_start();
if (isset($_SESSION["role"]) && isset($_SESSION["id"])) {
    
    include "config/db.php";
    include "controllers/User/getUsersCtrls.php";

    $data = [$_SESSION["id"], $_SESSION["role"]];
    $user = get_profile($conn, $data);

    if (!$user["success"]) {
        header("Location: index.php?error=" . urlencode($user['message']));
        exit();
    }
    // GET - USER OBJECT 
    $user_profile = $user["user"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
   <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/inputs.style.css" />


  <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      crossorigin="anonymous"
  />
  <link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded"
  />
</head>
<body>
    <div class="wrapper" id="wrapper">
        <?php
        if ($_SESSION['role'] === 'admin') {
            include "./includes/admin-menu.php";
        } elseif ($_SESSION['role'] === 'employee') {
            include "./includes/employer-menu.php";
        } else {
            header("Location: login.php");
            exit();
        }
        ?>

        <div class="main-content">

            <!-- Page Header -->
            <div class="page-header mb-2">
              <h1 class="page-title">Profile Settings</h1>
              <p class="page-subtitle text-muted">Update your personal information and account details</p>
            </div>

                  <?php if(isset($_GET['error'])) { ?>
        <div class="alert alert-danger" role="alert">
          <?= stripslashes($_GET['error']); ?>
        </div>
      <?php } ?>
      <?php if(isset($_GET["success"])) { ?>
        <div class="alert alert-success" role="alert">
          <?= stripslashes($_GET['success']); ?>
        </div>
      <?php } ?>

            <div class="row justify-content-start">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="my-4">
                        <form method="POST" action="app/updateProfile.php">
                            <hr class="my-4" />

                            <!-- Firstname and Lastname in the same row -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="fullname" class="form-label">Full Name</label>
                                    <input type="text" id="fullname" class="form-control" placeholder="Fullname..." name="full_name" value="<?= htmlspecialchars($user_profile['full_name'] ?? '') ?>" />
                                </div>
                                <div class="col-md-6">
                                    <label for="username" class="form-label">User name</label>
                                    <input type="text" id="username" class="form-control" placeholder="User name..." name="username" value="<?= htmlspecialchars($user_profile['username'] ?? '') ?>"/>
                                </div>
                            </div>

                            <hr class="my-4" />

                            <!-- Password Section -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="inputPassword4">Old Password</label>
                                        <input type="password" class="form-control" id="inputPassword5" name="old_password"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="inputPassword5">New Password</label>
                                        <input type="password" class="form-control" id="inputPassword5" name="new_password" />
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="inputPassword6">Confirm Password</label>
                                        <input type="password" class="form-control" id="inputPassword6" name="confirm_password" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">Password requirements</p>
                                    <p class="small text-muted mb-2">To create a new password, you have to meet all of the following requirements:</p>
                                    <ul class="small text-muted ps-3 mb-0">
                                        <li>Minimum 8 characters</li>
                                        <li>At least one special character</li>
                                        <li>At least one number</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="d-flex justify-content-start">
  <button class="btn text-white d-flex align-items-center gap-2" type="submit" style="background-color: #151a2d;">
    <span class="material-symbols-rounded">
      save
    </span>
    Save changes
  </button>
</div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
      <script src="js/script.js"></script>
</body>
</html>

<?php
} else {
    $error = "Please log in first to access this page.";
    header("Location: login.php?error=" . urlencode($error));
    exit();
}
?>
