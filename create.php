<?php
require 'Task.php';
$taskObj = new Task($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $taskObj->create($_POST['title'], $_POST['description'], $_POST['status']);
    header("Location: index.php");
}
?>
 
<!DOCTYPE html>
<html>
<head>
<title>Add Task</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Add Task</h2>

<form method="post">
<input class="form-control mb-2" name="title" placeholder="Title" required>
<textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>
<select class="form-control mb-2" name="status">
<option value="pending">Pending</option>
<option value="done">Done</option>
</select>

<button class="btn btn-success">Save</button>
<a href="index.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
