<?php
header("Content-Type: text/plain; charset=UTF-8");

$username = $_POST["username"];

if ($username === "abc") {
    echo "Verified";
} else {
    echo "Error";
}
?>