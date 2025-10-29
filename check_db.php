<?php
$cons = new mysqli('localhost', 'root', '', 'vitech');
if ($cons->connect_error) {
    die('Connection failed: ' . $cons->connect_error);
}

echo "User table structure:\n";
$result = $cons->query('DESCRIBE users');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Null'] . ' - ' . $row['Key'] . ' - ' . $row['Default'] . "\n";
    }
} else {
    echo 'Error: ' . $cons->error;
}

echo "\n\nSample user data:\n";
$result = $cons->query('SELECT * FROM users LIMIT 1');
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    foreach ($row as $field => $value) {
        echo $field . ': ' . (is_null($value) ? 'NULL' : $value) . "\n";
    }
} else {
    echo 'No users found or error: ' . $cons->error;
}

$cons->close();
?>
