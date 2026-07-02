<?php session_start();
if(isset($_POST['login'])) {
    $conn = mysqli_connect("localhost", "root", "", "contact", 3306);
    $u = $_POST['username'];
    $p = $_POST['password'];
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q) == 1) {
        $_SESSION['admin'] = $u;
        header("Location: view_messages.php");
    } else { $error = "Wrong username/password"; }
}
?>
<h2>Admin Login</h2>
<?php if(isset($error)) echo $error; ?>
<form method="POST">
Username: <input name="username" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="submit" name="login" value="Login">
</form>