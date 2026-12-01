<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata</title>
</head>
<body>

<h2>Biodata Pelajar</h2>

<p>Nama: <?php echo htmlspecialchars($_SESSION['nama']); ?></p>

<p>Nombor Matrik: <?php echo htmlspecialchars($_SESSION['matrik']); ?></p>

<p>Kursus: <?php echo htmlspecialchars($_SESSION['kursus']); ?></p>

<p>Nombor telefon: <?php echo htmlspecialchars($_SESSION['telefon']); ?></p>

<p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>

<a href="index.php">Back to Form</a>

</body>
</html>