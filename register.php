<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register | TokoBaju</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet" />
  </head>
  <body id="bg-register">
    <div class="box-register">
      <h2>Register</h2>
      <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" class="input-control" required />
        <input type="password" name="password" placeholder="Password" class="input-control" required />
        <input type="email" name="email" placeholder="Email" class="input-control" required />
        <input type="text" name="phone" placeholder="Phone Number" class="input-control" required />
        <input type="text" name="address" placeholder="Address" class="input-control" required />
        <input type="submit" name="submit" value="Register" class="btn" />
      </form>
      <?php
        if(isset($_POST['submit'])){
          session_start();
          include 'db.php';

          $username = mysqli_real_escape_string($conn, $_POST['username']);
          $password = mysqli_real_escape_string($conn, $_POST['password']);
          $email = mysqli_real_escape_string($conn, $_POST['email']);
          $phone = mysqli_real_escape_string($conn, $_POST['hp']);
          $address = mysqli_real_escape_string($conn, $_POST['address']);

          // Check if the username already exists
          $check_username = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username = '$username'");
          if (mysqli_num_rows($check_username) > 0) {
            echo '<script>alert("Username already exists!")</script>';
          } else {
            // Insert the new user into the database
            $hashed_password = md5($password); // You should consider using stronger hashing methods like bcrypt
            $insert_user = mysqli_query($conn, "INSERT INTO tb_admin (username, password, email, telp, address) VALUES ('$username', '$hashed_password', '$email', '$phone', '$address')");
            
            if ($insert_user) {
              echo '<script>alert("Registration successful!")</script>';
              echo '<script>window.location="login.php"</script>';
            } else {
              echo '<script>alert("Registration failed!")</script>';
            }
          }
        }
      ?>
    </div>
  </body>
</html>

