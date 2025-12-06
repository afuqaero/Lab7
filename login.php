<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<form action="authenticate.php" method="post">
    <label>Matric:</label>
    <input type="text" name="matric" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p>
    <a href="register_form.php">Register</a> here if you have not.
</p>

</body>
</html>
