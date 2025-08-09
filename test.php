<?php
$host = 'smtp.gmail.com';
$port = 465;
$timeout = 10;
$socket = fsockopen($host, $port, $errno, $errstr, $timeout);
if (!$socket) {
    echo "Connection failed: $errstr ($errno)";
} else {
    echo "Connected to $host on port $port";
    fclose($socket);
}
?>