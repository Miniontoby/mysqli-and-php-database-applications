<h2>View My Guest Book!!</h2>

<?php
include("dbconnect.php");
$result = mysqli_query($mylink, "select * from guestbook");
if ($result) {
//	echo "<table><tr><th>Name</th><th>Location</th><th>Email</th><th>URL</th><th>Comments</th></tr>";
	while ($row = mysqli_fetch_array($result)) {
		//echo "<table><tr><th>Name</th><th>Location</th><th>Email</th><th>URL</th><th>Comments</th></tr>";
		//echo "<tr><td>${row['name']}</td><td>${row['location']}</td><td>${row['email']}</td><td>${row['url']}</td><td>${row['comments']}</td></tr>";
		//echo "</table>";
		print "<b>Name:</b> ${row['name']}<br><b>Location:</b> ${row['location']}<br><b>Email:</b> ${row['email']}<br>";
		print "<b>URL:</b> <a href='${row['url']}'>${row['url']}</a><br><b>Comments:</b> ${row['comments']}<br><br><br>";
	}
//	echo "</table>";
	mysqli_free_result($result);
}
?>

<h2><a href="sign.php">Sign My Guest Book!!</a></h2>

