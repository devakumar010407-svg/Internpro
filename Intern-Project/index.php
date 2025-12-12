

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
    <title>Intern Shop - Login</title>
</head>
<body>



<div class="log">
    <h2>Sign In</h2>
<form action="login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <button class="but" style="width:100%;">Sign In</button>
</form>

    <a href="#" style="display:block; margin-top:10px;">Forgot Password?</a>

    <p style="margin-top:30px;">Or continue with</p>

    <button class="oauth-btn">Google</button>
    <button class="oauth-btn">Apple</button>
    <button class="oauth-btn">Microsoft</button>
</div>

</body>
</html>
