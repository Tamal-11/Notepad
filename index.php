<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Notepad Management System</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body,
    html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #4caf50, #2e7d32);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .landing {
      max-width: 1000px;
      padding: 40px;
    }

    h1 {
      font-size: 3em;
      margin-bottom: 20px;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
      color: #f1f1f1;
    }

    p {
      font-size: 1.2em;
      margin-bottom: 40px;
    }

    .nav-links {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
    }

    .nav-links a {
      background: white;
      color: #2e7d32;
      text-decoration: none;
      padding: 20px;
      border-radius: 12px;
      font-size: 1.2em;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      transition: transform 0.2s, background 0.3s;
    }

    .nav-links a:hover {
      background: #f1f1f1;
      transform: scale(1.05);
    }

    footer {
      margin-top: 40px;
      font-size: 0.9em;
      opacity: 0.8;
    }
  </style>
</head>

<body>
  <div class="landing">
    <h1>📒 Notepad Management System</h1>
    <p>Select a module to manage records and notes.</p>
    <div class="nav-links">
      <a href="students.php">👩‍🎓 Students</a>
      <a href="patients.php">🏥 Patients</a>
      <a href="doctors.php">🩺 Doctors</a>
      <a href="books.php">📚 Books</a>
      <a href="inventory.php">📦 Inventory</a>
    </div>
    <footer>
      &copy; <?= date('Y') ?> Notepad Management System
    </footer>
  </div>
</body>

</html>