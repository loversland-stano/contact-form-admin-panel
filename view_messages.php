<?php session_start();
if(!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
$conn = mysqli_connect("localhost", "root", "", "contact", 3306);
$result = mysqli_query($conn, "SELECT * FROM contacts ORDER BY date_sent DESC");
?>
<h2>All Messages</h2>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['date_sent']; ?></td>
</tr>
<?php } ?>
</table>
<br><a href="logout.php">Logout</a>