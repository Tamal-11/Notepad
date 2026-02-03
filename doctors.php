<?php
require 'db.php';

/* -------- Doctors CRUD (Manual ID) -------- */
if (isset($_POST['d_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO doctors(doctor_id, name, specialization) VALUES(?, ?, ?)");
  $stmt->bind_param("iss", $_POST['doctor_id'], $_POST['name'], $_POST['specialization']);
  $stmt->execute();
  header("Location: doctors.php");
  exit;
}

if (isset($_POST['d_update'])) {
  $stmt = $mysqli->prepare("UPDATE doctors SET name=?, specialization=? WHERE doctor_id=?");
  $stmt->bind_param("ssi", $_POST['name'], $_POST['specialization'], $_POST['doctor_id']);
  $stmt->execute();
  header("Location: doctors.php");
  exit;
}

if (isset($_GET['d_delete'])) {
  $id = (int)$_GET['d_delete'];
  $stmt = $mysqli->prepare("DELETE FROM doctors WHERE doctor_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: doctors.php");
  exit;
}

/* -------- Fetch Doctors -------- */
$doctors = $mysqli->query("SELECT * FROM doctors ORDER BY doctor_id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Doctors</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body,
    html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      display: flex;
      flex-direction: column;
    }

    header {
      background: #2e7d32;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      margin: 0;
      font-size: 1.8em;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    main {
      flex: 1;
      padding: 20px;
    }

    section {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      height: 100%;
      overflow-y: auto;
    }

    h2 {
      margin-top: 0;
      color: #2e7d32;
    }

    form input,
    form button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    form button {
      background: #2e7d32;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }

    form button:hover {
      background: #256428;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    th {
      background: #e8f5e9;
    }

    .actions a {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
      font-size: .9em;
    }

    .btn.danger {
      background: #e53935;
      color: white;
    }

    .btn.danger:hover {
      background: #c62828;
    }

    details summary {
      cursor: pointer;
      display: inline-block;
      margin-top: 5px;
      background: #4caf50;
      color: white;
      padding: 4px 8px;
      border-radius: 5px;
    }

    footer {
      background: #2e7d32;
      color: white;
      text-align: center;
      padding: 10px;
      font-size: .9em;
    }
  </style>
</head>

<body>
  <header>
    <h1>🩺 Doctors</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="students.php">Students</a>
      <a href="patients.php">Patients</a>
      <a class="active" href="doctors.php">Doctors</a>
      <a href="books.php">Books</a>
      <a class="active" href="inventory.php">Inventory</a>
    </nav>
  </header>

  <main>
    <section>
      <h2>Manage Doctors</h2>
      <form method="post">
        <input type="number" name="doctor_id" placeholder="Doctor ID" required>
        <input type="text" name="name" placeholder="Doctor Name" required>
        <input type="text" name="specialization" placeholder="Specialization" required>
        <button type="submit" name="d_add">Add Doctor</button>
      </form>

      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Specialization</th>
          <th>Actions</th>
        </tr>
        <?php while ($d = $doctors->fetch_assoc()): ?>
          <tr>
            <td><?= $d['doctor_id'] ?></td>
            <td><?= htmlspecialchars($d['name']) ?></td>
            <td><?= htmlspecialchars($d['specialization']) ?></td>
            <td class="actions">
              <a class="btn danger" href="?d_delete=<?= $d['doctor_id'] ?>" onclick="return confirm('Delete doctor?')">Delete</a>
              <details>
                <summary>Edit</summary>
                <form method="post">
                  <input type="hidden" name="doctor_id" value="<?= $d['doctor_id'] ?>">
                  <input type="text" name="name" value="<?= htmlspecialchars($d['name']) ?>" required>
                  <input type="text" name="specialization" value="<?= htmlspecialchars($d['specialization']) ?>" required>
                  <button type="submit" name="d_update">Update</button>
                </form>
              </details>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>
  </main>

  <footer>&copy; <?= date('Y') ?> Notepad Management System</footer>
</body>

</html>