<?php
require 'Task.php';
$taskObj = new Task($conn);
$taskObj->delete($_GET['id']);
header("Location: index.php");
