<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>
<style>
body {
  font-family: Poppins, sans-serif;
  background: linear-gradient(135deg, #6e8efb, #a777e3);
  color: white;
  text-align: center;
  padding-top: 100px;
}
button {
  background: white;
  color: #6e8efb;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
}
</style>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h1>
  <a href="logout.php"><button>Logout</button></a>
</body>
</html>
