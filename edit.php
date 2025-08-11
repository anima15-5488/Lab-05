<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $hometown = trim($_POST['hometown']);
    $department = trim($_POST['department']);

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, hometown=?, department=? WHERE id=?");
    $stmt->bind_param("ssssss", $name, $email, $phone, $hometown, $department, $id);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Edit User</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7f9;
    margin: 30px;
    color: #444;
  }
  .edit-form {
    max-width: 400px;
    background: white;
    margin: auto;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.07);
  }
  h2 {
    color: #00796b;
    margin-bottom: 20px;
    text-align: center;
  }
  label {
    display: block;
    margin: 15px 0 6px;
    font-weight: 600;
  }
  input[type=text], input[type=email] {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #b2dfdb;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s ease;
  }
  input[type=text]:focus, input[type=email]:focus {
    border-color: #004d40;
    outline: none;
  }
  input[readonly] {
    background: #e0e0e0;
    cursor: not-allowed;
  }
  button {
    margin-top: 25px;
    background: #00796b;
    border: none;
    color: white;
    font-weight: 700;
    font-size: 16px;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
  }
  button:hover {
    background: #004d40;
  }
</style>
</head>
<body>

<div class="edit-form">
  <h2>Edit User</h2>
  <form method="POST" action="">
    <label for="id">ID (read-only)</label>
    <input type="text" id="id" name="id" value="<?= htmlspecialchars($user['id']) ?>" readonly />

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required />

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />

    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" />

    <label for="hometown">Hometown</label>
    <input type="text" id="hometown" name="hometown" value="<?= htmlspecialchars($user['hometown']) ?>" />

    <label for="department">Department</label>
    <input type="text" id="department" name="department" value="<?= htmlspecialchars($user['department']) ?>" />

    <button type="submit">Update User</button>
  </form>
</div>

</body>
</html>
