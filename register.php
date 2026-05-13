<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Register - Tamblingan</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

 
  <script src="https://kit.fontawesome.com/4dfd690ec1.js" crossorigin="anonymous"></script>


  <link rel="stylesheet" href="assets/css/register.css">
  
</head>

<body>

<form
  action="includes/proses_register.php"
  method="POST"
  enctype="multipart/form-data"
  class="auth-container"
>

  <h3>Create Account</h3>


  <div class="input-group custom-group">

    <span class="input-group-text">
      <i class="fa-solid fa-user"></i>
    </span>

    <input
      name="username"
      class="form-control"
      placeholder="Username"
      required
    >

  </div>

  <div class="input-group custom-group">

    <span class="input-group-text">
      <i class="fa-solid fa-envelope"></i>
    </span>

    <input
      name="email"
      type="email"
      class="form-control"
      placeholder="Email"
      required
    >

  </div>

  <div class="input-group custom-group password-group">

    <span class="input-group-text">
      <i class="fa-solid fa-lock"></i>
    </span>

    <input
      id="password"
      name="password"
      type="password"
      class="form-control password-input"
      placeholder="Password"
      required
    >

    <span class="show-pass" id="togglePassword">
      <i class="fa-solid fa-eye"></i>
    </span>

  </div>

  <div class="mb-2">

    <label class="upload-box w-100">

      <i class="fa-solid fa-image"></i>
      Upload Photo

      <input
        type="file"
        name="foto"
        id="fotoInput"
        hidden
        required
      >

    </label>

    <div class="text-center mt-3">

      <img
        id="preview"
        class="preview-img"
      >

    </div>

  </div>

  <button class="btn btn-register w-100 mt-2">
    Register
  </button>

  <div class="extra-links">
    <a href="login.php">
      Already have an account? Login
    </a>
  </div>

  <div class="extra-links">
    <a href="index.php">
      ← Back to Home
    </a>
  </div>

</form>

<script src="assets/js/regis.js"></script>

</body>
</html>