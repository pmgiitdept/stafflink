<?php
$password = "test123"; // change to your desired admin password
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;

// $2y$10$aWeyxB4vMG7/yEUEnHVtY.M6TrQcZYH2jBjgt22r/v9khH/QsmkMS
?>
