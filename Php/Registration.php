<?php
if (isset($_POST['email'])and isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    try {
        $db = new mysqli("localhost", "root", "", "real_estate");
        $qrString="select * from member";
        $result = $db->query($qrString);
        for ($i=0; $i<$result->num_rows; $i++) {
            $row = $result->fetch_object();
            if ($row->Admin_Name==$email and $row->Admin_Pass==sha1($password)) {
                header('Location:../Pages/choose.html');
            }elseif($row->Admin_Pass==$password){
                echo "<h3>wrong password</h3>";
            }else{
                echo "<h3>wrong email</h3>";
            }
    }

    }catch (exception $e){
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../Style/Registration.css">
    <title>Login.com</title>
    <link rel="icon" href="../Img/Logo/Homepage.png">
</head>

<body>

<div class="container" id="container">
    <div class="form-container sign-up">
        <form>
            <h1>Create Account</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <span>or use your email for registeration</span>
            <input type="text" placeholder="Name">
            <input type="email" placeholder="Email">
            <input type="password" placeholder="Password">
            <button>Sign Up</button>
        </form>
    </div>
    <div class="form-container sign-in">
        <form  action="../Php/Registration.php" method="post">
            <h1>Sign In</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>

            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">

            <button>Sign In</button>
        </form>
    </div>
    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>Welcome Back!</h1>
                <p>Enter your personal details to use all of site features</p>
                <button class="hidden" id="login">Sign In</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Hello, Friend!</h1>
                <p>this site for only Admin DO NOT TRY TO SIGN IN</p>

            </div>
        </div>
    </div>
</div>


</body>
</html>