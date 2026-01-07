<?php
// File: test.php
// File untuk test apakah PHP berjalan

echo "<h1>Test PHP Berhasil!</h1>";
echo "<p>PHP Version: " . phpinfo() . "</p>";
echo "<p>Folder saat ini: " . __DIR__ . "</p>";
echo "<p>File ini: " . __FILE__ . "</p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test PHP</title>
</head>
<body>
    <h2>Jika Anda melihat halaman ini, berarti PHP berjalan dengan baik!</h2>
</body>
</html>