<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "includes/koneksi.php";

if(isset($_POST['save'])){

    $username = $_POST['username'];

    $_SESSION['username'] = $username;

    mysqli_query($conn,"
        UPDATE users 
        SET username='$username'
        WHERE email='".$_SESSION['email']."'
    ");

    if($_FILES['foto']['name'] != ""){

        $namaFoto = time() . "_" . $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "assets/foto/" . $namaFoto);

        $_SESSION['foto'] = $namaFoto;

        mysqli_query($conn,"
            UPDATE users 
            SET foto='$namaFoto'
            WHERE email='".$_SESSION['email']."'
        ");
    }

    $success = "Profile updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/profile.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>
<body>

<div class="profile-box text-center">

    <h2 class="fw-bold mb-4">My Profile</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

<img 
    src="assets/foto/<?php echo $_SESSION['foto']; ?>?v=<?php echo time(); ?>" 
    class="profile-img mb-4"
>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <input 
                type="text"
                name="username"
                class="form-control"
                value="<?php echo $_SESSION['username']; ?>"
            >
        </div>

        <div class="mb-3">
            <input 
                type="file"
                name="foto"
                class="form-control"
            >
        </div>

        <button type="submit" name="save" class="btn-save">
            Save Changes
        </button>

    </form>

    <a href="index.php" class="btn btn-light mt-3 rounded-pill px-4">
        Back
    </a>

</div>

</body>
</html>