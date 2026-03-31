<?php
// ===== CONFIG =====
$host = 'localhost';
$db   = 'webapp_db';
$user = 'webapp_user';
$pass = 'securepassword';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== HANDLE ACTIONS =====
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
    $stmt->close();
    header("Location: webapp.php");
    exit;
}

if ($action === 'edit' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: webapp.php");
    exit;
}

if ($action === 'delete' && $id) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: webapp.php");
    exit;
}

// ===== FETCH DATA =====
$users = $conn->query("SELECT * FROM users");

function escape($str) {
    return htmlspecialchars($str, ENT_QUOTES);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP WebApp</title>
</head>
<body>
<h1>Users</h1>

<?php if ($action === 'add'): ?>
    <h2>Add User</h2>
    <form method="POST">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <input type="submit" value="Add User">
    </form>
    <br><a href="webapp.php">Back to Users</a>

<?php elseif ($action === 'edit' && $id): ?>
    <?php
    $user_result = $conn->query("SELECT * FROM users WHERE id=$id");
    $user = $user_result->fetch_assoc();
    ?>
    <h2>Edit User</h2>
    <form method="POST">
        Name: <input type="text" name="name" value="<?= escape($user['name']) ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= escape($user['email']) ?>" required><br><br>
        <input type="submit" value="Update User">
    </form>
    <br><a href="webapp.php">Back to Users</a>

<?php else: ?>
    <a href="webapp.php?action=add">Add New User</a><br><br>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= escape($row['name']) ?></td>
            <td><?= escape($row['email']) ?></td>
            <td>
                <a href="webapp.php?action=edit&id=<?= $row['id'] ?>">Edit</a> |
                <a href="webapp.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

</body>
</html>