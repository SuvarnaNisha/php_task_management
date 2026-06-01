<?php
require 'Task.php';
$taskObj = new Task($conn);
$tasks = $taskObj->getAll();
?>
 
<!DOCTYPE html> 
<html>
<head>
<title>Task Manager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Task Manager</h2>
<a href="create.php" class="btn btn-primary mb-3 ">+ Add Task</a>

<table class="table table-bordered">
<tr>
<th>ID</th><th>Title</th><th>Status</th><th>Actions</th>
</tr>

<?php 
if( !empty($tasks) ){
   foreach($tasks as $task):   
 ?>
<tr>
<td><?= $task['id'] ?></td>
<td><?= $task['title'] ?></td>
<td><?= $task['status'] ?></td>
<td>
<a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?= $task['id'] ?>" class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this task?')">Delete</a>
</td>
</tr>
<?php endforeach; 
}
?>
</table>

</body>
</html>
