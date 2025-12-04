<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? '';
    $age = isset($_POST["age"]) ? intval($_POST["age"]) : 0;
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $address = $_POST["address"] ?? '';
    $status = $_POST["status"] ?? 'Single';

    $stmt = $conn->prepare('INSERT INTO information (name, age, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sissss', $name, $age, $email, $phone, $address, $status);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="padding: 40px 0;">
        <h1> Personal Information</h1>

        <div class="layout">
        <aside id="addPanel" class="panel panel--visible">
            <div class="panel-inner">
                <h2>Add Person</h2>
                <form id="addForm" method="POST">
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="number" name="age" placeholder="Age" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="tel" name="phone" placeholder="Phone" required>
                    <input type="text" name="address" placeholder="Address" required>
                    <select name="status" required style="display:block;width:100%;padding:12px 14px;border:1.5px solid rgba(6, 182, 212, 0.3);background:rgba(15, 23, 42, 0.5);border-radius:10px;margin:12px 0;color:var(--text-primary);font-family:'Inter',sans-serif;font-size:14px;">
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Divorced">Divorced</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </aside>

        <main id="infoPanel" class="panel panel--visible">
            <div class="panel-inner">
                <div class="panel-header">
                    <h2>Information</h2>
                    <div class="panel-controls">
                        <button id="toggleAdd" class="btn">Toggle Add</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table id="infoTable">
                        <thead>
                        <tr>
                            <th>Name</th><th>Age</th><th>Email</th><th>Phone</th><th>Address</th><th>Status</th><th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM information ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()) {
                            $statusMap = ['Single' => 'blue', 'Married' => 'green', 'Divorced' => 'orange', 'Widowed' => 'purple'];
                            $statusClass = 'status-badge ' . ($statusMap[$row['status']] ?? 'blue');
                            echo "<tr>
                                    <td>{$row['name']}</td>
                                    <td>{$row['age']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['phone']}</td>
                                    <td>{$row['address']}</td>
                                    <td><span class='$statusClass'>{$row['status']}</span></td>
                                    <td>
                                        <a href='edit.php?id={$row['id']}'>Edit</a> |
                                        <a href='delete.php?id={$row['id']}'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>