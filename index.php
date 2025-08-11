<?php
include 'config.php';

if (isset($_POST['create'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $hometown = $_POST['hometown'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO users (id, name, email, phone, hometown, department) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $id, $name, $email, $phone, $hometown, $department);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $hometown = $_POST['hometown'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, hometown=?, department=? WHERE id=?");
    $stmt->bind_param("ssssss", $name, $email, $phone, $hometown, $department, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>User Management</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f9fafb;
    margin: 20px;
    color: #444;
  }

  h2 {
    text-align: center;
    color: #3a3f51;
    margin-bottom: 15px;
  }

  form {
    background: #fff;
    max-width: 650px;
    margin: 30px auto 50px auto;
    padding: 25px 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(60, 64, 67, 0.15);
  }

  label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
  }

  input[type="text"], input[type="email"] {
    width: 100%;
    padding: 8px 10px;
    margin-top: 6px;
    border: 1.5px solid #cbd5e0;
    border-radius: 6px;
  }
  input[type="text"]:focus, input[type="email"]:focus {
    outline: none;
    border-color: #5a67d8;
    background-color: #edf2ff;
  }

  input[type="submit"] {
    margin-top: 25px;
    width: 100%;
    background-color: #5a67d8;
    border: none;
    color: white;
    padding: 12px 0;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
  }
  input[type="submit"]:hover {
    background-color: #434190;
  }

  table {
  width: 90%;
  margin: 0 auto 50px auto;
  border-collapse: separate;
  border-spacing: 0 8px;
  table-layout: fixed; /* Fix column widths */
}

th, td {
  padding: 12px 10px;
  text-align: left;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Set fixed widths */
th:nth-child(1), td:nth-child(1) { width: 60px; }   /* ID */
th:nth-child(2), td:nth-child(2) { width: 120px; }  /* Name */
th:nth-child(3), td:nth-child(3) { width: 150px; }  /* Email - reduced */
th:nth-child(4), td:nth-child(4) { width: 100px; }  /* Phone */
th:nth-child(5), td:nth-child(5) { width: 100px; }  /* Hometown */
th:nth-child(6), td:nth-child(6) { width: 100px; }  /* Department */
th:nth-child(7), td:nth-child(7) { width: 110px; }  /* Actions */

  thead tr {
    background: #5a67d8;
    color: white;
    text-transform: uppercase;
  }


  tbody tr {
    background: #fff;
    box-shadow: 0 1px 3px rgba(60, 64, 67, 0.1);
    border-radius: 4px;
  }

  tbody tr:hover {
    background-color: #f1f3ff;
  }

  /* Buttons for actions */
  .btn {
    padding: 6px 12px;
    margin: 0 3px;
    font-size: 14px;
    font-weight: bold;
    color: white;
    border-radius: 5px;
    text-decoration: none;
  }

  .btn.edit {
    background-color: #48bb78;
  }

  .btn.edit:hover {
    background-color: #2f855a;
  }

  .btn.delete {
    background-color: #f56565;
  }

  .btn.delete:hover {
    background-color: #c53030;
  }
</style>
</head>
<body>

<h2>User Management System</h2>

<form method="POST" action="">
  <label for="id">ID:</label>
  <input type="text" name="id" id="id" required />

  <label for="name">Name:</label>
  <input type="text" name="name" id="name" required />

  <label for="email">Email:</label>
  <input type="email" name="email" id="email" required />

  <label for="phone">Phone Number:</label>
  <input type="text" name="phone" id="phone" />

  <label for="hometown">Hometown:</label>
  <input type="text" name="hometown" id="hometown" />

  <label for="department">Department:</label>
  <input type="text" name="department" id="department" />

  <input type="submit" name="create" value="Add User" />
</form>

<table>
  <thead>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Hometown</th><th>Department</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td><?= htmlspecialchars($row['hometown']) ?></td>
      <td><?= htmlspecialchars($row['department']) ?></td>
      <td>
        <a href="edit.php?id=<?= urlencode($row['id']) ?>" class="btn edit">Edit</a>
        <a href="?delete=<?= urlencode($row['id']) ?>" class="btn delete" onclick="return confirm('Delete this user?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>
