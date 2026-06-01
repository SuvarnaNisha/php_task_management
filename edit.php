<?php
require 'Task.php';
$taskObj = new Task($conn);

$id = $_GET['id'];
$task = $taskObj->get($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $taskObj->update($id, $_POST['title'], $_POST['description'], $_POST['status']);
    header("Location: index.php");
}
?>
 
<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Task</h2>

<form method="post">
<input class="form-control mb-2" name="title" value="<?= $task['title'] ?>" required>
<textarea class="form-control mb-2" name="description"><?= $task['description'] ?></textarea>
<select class="form-control mb-2" name="status">
<option <?= $task['status']=="pending"?'selected':'' ?>>pending</option>
<option <?= $task['status']=="done"?'selected':'' ?>>done</option>
</select>

<button class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
