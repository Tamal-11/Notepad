<?php
require 'db.php';

/* ------------------ Products CRUD (Manual ID) ------------------ */
if (isset($_POST['p_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO products(product_id,name,quantity) VALUES(?,?,?)");
  $stmt->bind_param("isi", $_POST['product_id'], $_POST['name'], $_POST['quantity']);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

if (isset($_POST['p_update'])) {
  $stmt = $mysqli->prepare("UPDATE products SET name=?, quantity=? WHERE product_id=?");
  $stmt->bind_param("sii", $_POST['name'], $_POST['quantity'], $_POST['product_id']);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

if (isset($_GET['p_delete'])) {
  $id = (int)$_GET['p_delete'];
  $stmt = $mysqli->prepare("DELETE FROM products WHERE product_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

/* ------------------ Suppliers CRUD (Manual ID) ------------------ */
if (isset($_POST['s_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO suppliers(supplier_id,name,contact) VALUES(?,?,?)");
  $stmt->bind_param("iss", $_POST['supplier_id'], $_POST['name'], $_POST['contact']);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

if (isset($_POST['s_update'])) {
  $stmt = $mysqli->prepare("UPDATE suppliers SET name=?, contact=? WHERE supplier_id=?");
  $stmt->bind_param("ssi", $_POST['name'], $_POST['contact'], $_POST['supplier_id']);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

if (isset($_GET['s_delete'])) {
  $id = (int)$_GET['s_delete'];
  $stmt = $mysqli->prepare("DELETE FROM suppliers WHERE supplier_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

/* ------------------ Stock Notes CRUD ------------------ */
if (isset($_POST['n_add'])) {
  $stmt = $mysqli->prepare("INSERT INTO stocknotes(note_id,product_id,supplier_id,note_text) VALUES(?,?,?,?)");
  $stmt->bind_param("iiis", $_POST['note_id'], $_POST['product_id'], $_POST['supplier_id'], $_POST['note_text']);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

if (isset($_GET['n_delete'])) {
  $id = (int)$_GET['n_delete'];
  $stmt = $mysqli->prepare("DELETE FROM stocknotes WHERE note_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: products.php");
  exit;
}

/* ------------------ Fetch Data ------------------ */
$products = $mysqli->query("SELECT * FROM products ORDER BY product_id DESC");
$suppliers = $mysqli->query("SELECT * FROM suppliers ORDER BY supplier_id DESC");
$notes = $mysqli->query("
    SELECT n.note_id, n.created_at, n.note_text,
           p.name AS product_name, p.quantity,
           s.name AS supplier_name
    FROM stocknotes n
    JOIN products p ON p.product_id = n.product_id
    JOIN suppliers s ON s.supplier_id = n.supplier_id
    ORDER BY n.note_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Inventory Management</title>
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
      min-height: 100vh;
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

    nav a:hover,
    nav a.active {
      text-decoration: underline;
    }

    main {
      flex: 1;
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      padding: 20px;
      max-width: 1000px;
      margin: auto;
    }

    section {
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      overflow: auto;
    }

    h2 {
      color: #2e7d32;
      margin-top: 0;
    }

    form input,
    form textarea,
    form select,
    form button {
      width: 100%;
      padding: 10px;
      margin: 5px 0;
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
      margin-top: 10px;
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
    <h1>📦 Inventory Management</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="students.php">Students</a>
      <a href="patients.php">Patients</a>
      <a href="doctors.php">Doctors</a>
      <a href="books.php">Books</a>
      <a class="active" href="inventory.php">Inventory</a>
    </nav>
  </header>

  <main>
    <!-- Products Section -->
    <section>
      <h2>Products</h2>
      <form method="post">
        <input type="number" name="product_id" placeholder="Product ID" required>
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit" name="p_add">Add Product</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Quantity</th>
          <th>Actions</th>
        </tr>
        <?php while ($p = $products->fetch_assoc()): ?>
          <tr>
            <td><?= $p['product_id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= $p['quantity'] ?></td>
            <td class="actions">
              <a class="btn danger" href="?p_delete=<?= $p['product_id'] ?>" onclick="return confirm('Delete product?')">Delete</a>
              <details>
                <summary>Edit</summary>
                <form method="post">
                  <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
                  <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
                  <input type="number" name="quantity" value="<?= $p['quantity'] ?>" required>
                  <button type="submit" name="p_update">Update</button>
                </form>
              </details>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>

    <!-- Suppliers Section -->
    <section>
      <h2>Suppliers</h2>
      <form method="post">
        <input type="number" name="supplier_id" placeholder="Supplier ID" required>
        <input type="text" name="name" placeholder="Supplier Name" required>
        <input type="text" name="contact" placeholder="Contact" required>
        <button type="submit" name="s_add">Add Supplier</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Actions</th>
        </tr>
        <?php while ($s = $suppliers->fetch_assoc()): ?>
          <tr>
            <td><?= $s['supplier_id'] ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['contact']) ?></td>
            <td class="actions">
              <a class="btn danger" href="?s_delete=<?= $s['supplier_id'] ?>" onclick="return confirm('Delete supplier?')">Delete</a>
              <details>
                <summary>Edit</summary>
                <form method="post">
                  <input type="hidden" name="supplier_id" value="<?= $s['supplier_id'] ?>">
                  <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
                  <input type="text" name="contact" value="<?= htmlspecialchars($s['contact']) ?>" required>
                  <button type="submit" name="s_update">Update</button>
                </form>
              </details>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>

    <!-- Stock Notes Section -->
    <section>
      <h2>Stock Notes</h2>
      <form method="post">
        <input type="number" name="note_id" placeholder="Note ID" required>
        <select name="product_id" required>
          <option disabled selected>Choose Product</option>
          <?php
          $p2 = $mysqli->query("SELECT * FROM products ORDER BY name");
          while ($row = $p2->fetch_assoc()): ?>
            <option value="<?= $row['product_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <select name="supplier_id" required>
          <option disabled selected>Choose Supplier</option>
          <?php
          $s2 = $mysqli->query("SELECT * FROM suppliers ORDER BY name");
          while ($row = $s2->fetch_assoc()): ?>
            <option value="<?= $row['supplier_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <textarea name="note_text" placeholder="Stock Note..." required></textarea>
        <button type="submit" name="n_add">Add Note</button>
      </form>
      <table>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Supplier</th>
          <th>Note</th>
          <th>Created</th>
          <th>Action</th>
        </tr>
        <?php while ($n = $notes->fetch_assoc()): ?>
          <tr>
            <td><?= $n['note_id'] ?></td>
            <td><?= htmlspecialchars($n['product_name']) ?> (<?= $n['quantity'] ?>)</td>
            <td><?= htmlspecialchars($n['supplier_name']) ?></td>
            <td><?= nl2br(htmlspecialchars($n['note_text'])) ?></td>
            <td><?= $n['created_at'] ?></td>
            <td><a class="btn danger" href="?n_delete=<?= $n['note_id'] ?>" onclick="return confirm('Delete note?')">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </section>

  </main>

  <footer>&copy; <?= date('Y') ?> Inventory Management System</footer>
</body>

</html>