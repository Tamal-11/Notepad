<?php
require 'db.php';

/* -------- Books CRUD (Manual ID) -------- */
if (isset($_POST['b_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO books(book_id, title, author) VALUES(?, ?, ?)");
  $stmt->bind_param("iss", $_POST['book_id'], $_POST['title'], $_POST['author']);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

if (isset($_POST['b_update'])) {
  $stmt = $mysqli->prepare("UPDATE books SET title=?, author=? WHERE book_id=?");
  $stmt->bind_param("ssi", $_POST['title'], $_POST['author'], $_POST['book_id']);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

if (isset($_GET['b_delete'])) {
  $id = (int)$_GET['b_delete'];
  $stmt = $mysqli->prepare("DELETE FROM books WHERE book_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

/* -------- Admins CRUD (Manual ID) -------- */
if (isset($_POST['a_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO admins(admin_id, name, email) VALUES(?, ?, ?)");
  $stmt->bind_param("iss", $_POST['admin_id'], $_POST['name'], $_POST['email']);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

if (isset($_GET['a_delete'])) {
  $id = (int)$_GET['a_delete'];
  $stmt = $mysqli->prepare("DELETE FROM admins WHERE admin_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

/* -------- Book Notes CRUD (Manual ID) -------- */
if (isset($_POST['n_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO booknotes(note_id, book_id, admin_id, note_text) VALUES(?, ?, ?, ?)");
  $stmt->bind_param("iiis", $_POST['note_id'], $_POST['book_id'], $_POST['admin_id'], $_POST['note_text']);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

if (isset($_GET['n_delete'])) {
  $id = (int)$_GET['n_delete'];
  $stmt = $mysqli->prepare("DELETE FROM booknotes WHERE note_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: books.php");
  exit;
}

/* -------- Fetch Data -------- */
$books = $mysqli->query("SELECT * FROM books ORDER BY book_id DESC");
$admins = $mysqli->query("SELECT * FROM admins ORDER BY admin_id DESC");
$notes = $mysqli->query("
    SELECT n.note_id, n.created_at, n.note_text,
           b.book_id, b.title, b.author,
           a.admin_id, a.name AS admin_name
    FROM booknotes n
    JOIN books b ON b.book_id = n.book_id
    JOIN admins a ON a.admin_id = n.admin_id
    ORDER BY n.note_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Books & Notes</title>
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
    <h1>📚 Books & Notes</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="students.php">Students</a>
      <a href="patients.php">Patients</a>
      <a href="doctors.php">Doctors</a>
      <a class="active" href="books.php">Books</a>
      <a class="active" href="inventory.php">Inventory</a>
    </nav>
  </header>

  <main>
    <!-- Books Management -->
    <section>
      <h2>Manage Books</h2>
      <form method="post">
        <input type="number" name="book_id" placeholder="Book ID" required>
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author" required>
        <button type="submit" name="b_add">Add Book</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Author</th>
          <th>Actions</th>
        </tr>
        <?php while ($b = $books->fetch_assoc()): ?>
          <tr>
            <td><?= $b['book_id'] ?></td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['author']) ?></td>
            <td class="actions">
              <a class="btn danger" href="?b_delete=<?= $b['book_id'] ?>" onclick="return confirm('Delete book?')">Delete</a>
              <details>
                <summary>Edit</summary>
                <form method="post">
                  <input type="hidden" name="book_id" value="<?= $b['book_id'] ?>">
                  <input type="text" name="title" value="<?= htmlspecialchars($b['title']) ?>" required>
                  <input type="text" name="author" value="<?= htmlspecialchars($b['author']) ?>" required>
                  <button type="submit" name="b_update">Update</button>
                </form>
              </details>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>

    <!-- Book Notes -->
    <section>
      <h2>Book Notes</h2>
      <form method="post">
        <input type="number" name="note_id" placeholder="Note ID" required>
        <select name="book_id" required>
          <option value="" disabled selected>Select Book</option>
          <?php $b2 = $mysqli->query("SELECT book_id, title FROM books ORDER BY title ASC");
          while ($row = $b2->fetch_assoc()): ?>
            <option value="<?= $row['book_id'] ?>"><?= htmlspecialchars($row['title']) ?></option>
          <?php endwhile; ?>
        </select>
        <select name="admin_id" required>
          <option value="" disabled selected>Select Admin</option>
          <?php $a2 = $mysqli->query("SELECT admin_id, name FROM admins ORDER BY name ASC");
          while ($row = $a2->fetch_assoc()): ?>
            <option value="<?= $row['admin_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <textarea name="note_text" placeholder="Enter note..." required></textarea>
        <button type="submit" name="n_add">Add Note</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Book</th>
          <th>Admin</th>
          <th>Note</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
        <?php while ($n = $notes->fetch_assoc()): ?>
          <tr>
            <td><?= $n['note_id'] ?></td>
            <td><?= htmlspecialchars($n['title']) ?> (<?= htmlspecialchars($n['author']) ?>)</td>
            <td><?= htmlspecialchars($n['admin_name']) ?></td>
            <td><?= nl2br(htmlspecialchars($n['note_text'])) ?></td>
            <td><?= $n['created_at'] ?></td>
            <td class="actions">
              <a class="btn danger" href="?n_delete=<?= $n['note_id'] ?>" onclick="return confirm('Delete note?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>

      <h3>Admins</h3>
      <form method="post">
        <input type="number" name="admin_id" placeholder="Admin ID" required>
        <input type="text" name="name" placeholder="Admin Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit" name="a_add">Add Admin</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Actions</th>
        </tr>
        <?php while ($a = $admins->fetch_assoc()): ?>
          <tr>
            <td><?= $a['admin_id'] ?></td>
            <td><?= htmlspecialchars($a['name']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td><a class="btn danger" href="?a_delete=<?= $a['admin_id'] ?>" onclick="return confirm('Delete admin?')">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>
  </main>

  <footer>&copy; <?= date('Y') ?> Notepad Management System</footer>
</body>

</html>