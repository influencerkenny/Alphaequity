<?php
// Debug URL parsing for user dashboard
require_once('../admin/conf/config.inc.php');

echo "<h2>URL Debug Information</h2>";

echo "<h3>Server Information:</h3>";
echo "<p><strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p><strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p><strong>HTTP_HOST:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";

echo "<h3>URL Parsing:</h3>";
$tk = explode("/", $_SERVER['REQUEST_URI']);
echo "<p><strong>URL Parts:</strong> " . print_r($tk, true) . "</p>";

echo "<h3>Parsed Values:</h3>";
echo "<p><strong>req:</strong> '" . $req . "'</p>";
echo "<p><strong>paging:</strong> '" . $paging . "'</p>";

echo "<h3>File Check:</h3>";
if($req !== './' && $req !== '' && !empty($req)){
  $filename = $req . '.php';
  echo "<p><strong>Looking for file:</strong> " . $filename . "</p>";
  echo "<p><strong>File exists:</strong> " . (file_exists($filename) ? 'YES' : 'NO') . "</p>";
  if(file_exists($filename)){
    echo "<p><strong>File path:</strong> " . realpath($filename) . "</p>";
  }
} else {
  echo "<p>No specific page requested (showing dashboard)</p>";
}

echo "<h3>Available Files in Directory:</h3>";
$files = glob("*.php");
echo "<ul>";
foreach($files as $file){
  echo "<li>" . $file . "</li>";
}
echo "</ul>";

echo "<h3>Test Links:</h3>";
echo "<p><a href='./transfer'>Test Transfer Page</a></p>";
echo "<p><a href='./deposit'>Test Deposit Page</a></p>";
echo "<p><a href='./transaction-logs'>Test Transaction Logs Page</a></p>";
?>
