<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    $conn = mysqli_connect("localhost", "root", "", "contact", 3306);
    if(!$conn) { die("DB Error: ".mysqli_connect_error()); }
    
    $sql = "INSERT INTO contacts(name, email, message) VALUES('$name', '$email', '$message')";
    mysqli_query($conn, $sql);
    
    // Mail - XAMPP needs config, so just show success for demo
    // mail("your_email@gmail.com", "New Contact", "From: $name\n$message");
    
    echo "Message sent & saved!<br><a href='index.html'>Back</a>";
    mysqli_close($conn);
}
?>