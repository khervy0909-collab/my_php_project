<?php include 'db.php'; ?>

<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare('SELECT name, age, email, phone, address, status FROM information WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? '';
    $age = isset($_POST["age"]) ? intval($_POST["age"]) : 0;
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $address = $_POST["address"] ?? '';
    $status = $_POST["status"] ?? 'Single';

    $update = $conn->prepare('UPDATE information SET name = ?, age = ?, email = ?, phone = ?, address = ?, status = ? WHERE id = ?');
    $update->bind_param('sissss', $name, $age, $email, $phone, $address, $status, $id);
    $update->execute();
    $update->close();

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Info</title></head>
<body>
    <h1>Edit Information</h1>
    <form method="POST">
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
        <input type="number" name="age" value="<?php echo $row['age']; ?>" required>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
        <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" required>
        <select name="status" required>
            <option value="Single" <?php echo $row['status'] === 'Single' ? 'selected' : ''; ?>>Single</option>
            <option value="Married" <?php echo $row['status'] === 'Married' ? 'selected' : ''; ?>>Married</option>
            <option value="Divorced" <?php echo $row['status'] === 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
            <option value="Widowed" <?php echo $row['status'] === 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
        </select>
        <button type="submit">Update</button>
    </form>
</body>
</html>