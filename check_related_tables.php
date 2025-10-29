<?php
$cons = new mysqli('localhost', 'root', '', 'vitech');
if ($cons->connect_error) {
    die('Connection failed: ' . $cons->connect_error);
}

echo "Countries:\n";
$result = $cons->query('SELECT id, country FROM countries LIMIT 10');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['id'] . ': ' . $row['country'] . "\n";
    }
}

echo "\nAccount Types:\n";
$result = $cons->query('SELECT id, account_type FROM account_types');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['id'] . ': ' . $row['account_type'] . "\n";
    }
}

echo "\nCurrencies:\n";
$result = $cons->query('SELECT id, currency_code, currency_symbol FROM currencies');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['id'] . ': ' . $row['currency_code'] . ' (' . $row['currency_symbol'] . ')' . "\n";
    }
}

$cons->close();
?>
