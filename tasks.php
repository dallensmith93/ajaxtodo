<?php
require_once 'config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $result = mysqli_query($db, "SELECT id, task, (status='Completed') AS completed FROM task");
  $tasks = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $tasks[] = $row;
  }
  echo json_encode($tasks);
  exit;
}

parse_str(file_get_contents('php://input'), $data);

if ($method === 'POST') {
  $task = mysqli_real_escape_string($db, $_POST['task']);
  mysqli_query($db, "INSERT INTO task (task, status) VALUES ('$task','Pending')");
  echo json_encode(['id' => mysqli_insert_id($db)]);
  exit;
}

if ($method === 'PUT') {
  $id = (int)$data['id'];
  $completed = (int)$data['completed'];
  $status = $completed ? 'Completed' : 'Pending';
  mysqli_query($db, "UPDATE task SET status='$status' WHERE id=$id");
  echo json_encode(['id' => $id, 'completed' => $completed]);
  exit;
}

if ($method === 'DELETE') {
  $id = (int)$data['id'];
  mysqli_query($db, "DELETE FROM task WHERE id=$id");
  echo json_encode(['id' => $id]);
  exit;
}
?>

<!-- Database setup: run this SQL once to create your `task` table -->
-- MySQL DDL
CREATE TABLE `task` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `task` VARCHAR(255) NOT NULL,
  `status` ENUM('Pending','Completed') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
<?php