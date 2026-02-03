<?php
require 'db.php';

/* ------------------ Patients CRUD (Manual ID) ------------------ */
if (isset($_POST['p_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO patients(patient_id, name, age) VALUES(?, ?, ?)");
  $stmt->bind_param("isi", $_POST['patient_id'], $_POST['name'], $_POST['age']);
  $stmt->execute();
  header("Location: patients.php");
  exit;
}

if (isset($_POST['p_update'])) {
  $stmt = $mysqli->prepare("UPDATE patients SET name=?, age=? WHERE patient_id=?");
  $stmt->bind_param("sii", $_POST['name'], $_POST['age'], $_POST['patient_id']);
  $stmt->execute();
  header("Location: patients.php");
  exit;
}

if (isset($_GET['p_delete'])) {
  $id = (int)$_GET['p_delete'];
  $stmt = $mysqli->prepare("DELETE FROM patients WHERE patient_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: patients.php");
  exit;
}

/* ------------------ Patient Notes CRUD (Manual ID) ------------------ */
if (isset($_POST['n_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO patientnotes(note_id, patient_id, doctor_id, note_text) VALUES(?,?,?,?)");
  $stmt->bind_param("iiis", $_POST['note_id'], $_POST['patient_id'], $_POST['doctor_id'], $_POST['note_text']);
  $stmt->execute();
  header("Location: patients.php");
  exit;
}

if (isset($_GET['n_delete'])) {
  $nid = (int)$_GET['n_delete'];
  $stmt = $mysqli->prepare("DELETE FROM patientnotes WHERE note_id=?");
  $stmt->bind_param("i", $nid);
  $stmt->execute();
  header("Location: patients.php");
  exit;
}

/* ------------------ Fetch Data ------------------ */
$patients = $mysqli->query("SELECT * FROM patients ORDER BY patient_id DESC");
$notes = $mysqli->query("
    SELECT n.note_id, n.created_at, n.note_text,
           p.name AS patient_name, d.name AS doctor_name
    FROM patientnotes n
    JOIN patients p ON p.patient_id=n.patient_id
    JOIN doctors d ON d.doctor_id=n.doctor_id
    ORDER BY n.note_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Patients & Notes</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body,
    html {
      margin: 0;
      padding: 0;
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
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      padding: 20px;
    }

    section {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      overflow: auto;
    }

    h2 {
      margin-top: 0;
      color: #2e7d32;
    }

    form input,
    form textarea,
    form select,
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

    .actions a,
    .actions button {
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
    <h1>🏥 Patients & Notes</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="students.php">Students</a>
      <a class="active" href="patients.php">Patients</a>
      <a href="doctors.php">Doctors</a>
      <a href="books.php">Books</a>
      <a class="active" href="inventory.php">Inventory</a>
    </nav>
  </header>

  <main>
    <!-- Patients Management -->
    <section>
      <h2>Manage Patients</h2>
      <form method="post">
        <input type="number" name="patient_id" placeholder="Patient ID" required>
        <input type="text" name="name" placeholder="Patient Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <button type="submit" name="p_add">Add Patient</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Age</th>
          <th>Actions</th>
        </tr>
        <?php while ($p = $patients->fetch_assoc()): ?>
          <tr>
            <td><?= $p['patient_id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= $p['age'] ?></td>
            <td class="actions">
              <a class="btn danger" href="?p_delete=<?= $p['patient_id'] ?>" onclick="return confirm('Delete patient?')">Delete</a>
              <details>
                <summary>Edit</summary>
                <form method="post">
                  <input type="hidden" name="patient_id" value="<?= $p['patient_id'] ?>">
                  <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
                  <input type="number" name="age" value="<?= $p['age'] ?>" required>
                  <button type="submit" name="p_update">Update</button>
                </form>
              </details>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>

    <!-- Patient Notes -->
    <section>
      <h2>Patient Notes</h2>
      <form method="post">
        <input type="number" name="note_id" placeholder="Note ID" required>
        <select name="patient_id" required>
          <option disabled selected>Choose patient</option>
          <?php $p2 = $mysqli->query("SELECT * FROM patients ORDER BY name");
          while ($row = $p2->fetch_assoc()): ?>
            <option value="<?= $row['patient_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <select name="doctor_id" required>
          <option disabled selected>Choose doctor</option>
          <?php $d2 = $mysqli->query("SELECT * FROM doctors ORDER BY name");
          while ($row = $d2->fetch_assoc()): ?>
            <option value="<?= $row['doctor_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <textarea name="note_text" placeholder="Note..." required></textarea>
        <button type="submit" name="n_add">Add Note</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Patient</th>
          <th>Doctor</th>
          <th>Note</th>
          <th>Created</th>
          <th>Action</th>
        </tr>
        <?php while ($n = $notes->fetch_assoc()): ?>
          <tr>
            <td><?= $n['note_id'] ?></td>
            <td><?= htmlspecialchars($n['patient_name']) ?></td>
            <td><?= htmlspecialchars($n['doctor_name']) ?></td>
            <td><?= nl2br(htmlspecialchars($n['note_text'])) ?></td>
            <td><?= $n['created_at'] ?></td>
            <td><a class="btn danger" href="?n_delete=<?= $n['note_id'] ?>" onclick="return confirm('Delete note?')">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>
  </main>

  <footer>&copy; <?= date('Y') ?> Notepad Management System</footer>
</body>

</html>