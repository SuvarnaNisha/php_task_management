<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../Task.php';

class TaskTest extends TestCase
{
    private $task;

    protected function setUp(): void
    {
        global $conn;
        $this->task = new Task($conn);
    }

    public function testCreateTask()
    {
        $result = $this->task->create("Unit Test Task", "Testing create", "pending");
        $this->assertTrue($result);
    }

    public function testGetAllTasks()
    {
        $tasks = $this->task->getAll();
        $this->assertIsArray($tasks);
        $this->assertNotEmpty($tasks);
    }

    public function testUpdateTask()
    {
        $tasks = $this->task->getAll();
        $id = $tasks[0]['id'];

        $result = $this->task->update($id, "Updated Task", "Updated Desc", "done");
        $this->assertTrue($result);
    }

    public function testDeleteTask()
    {
        $this->task->create("Delete Me", "To be removed", "pending");
        $tasks = $this->task->getAll();
        $id = end($tasks)['id'];

        $result = $this->task->delete($id);
        $this->assertTrue($result);
    }
}
