<?php
require 'session.php';
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch logged-in user (PDO)
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // safety fallback
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome </h2>
<p>You are logged in as:</p>
<strong><?= htmlspecialchars($user['email']) ?></strong>

<form method="post" action="logout.php">
    <button type="submit">Logout</button>
</form>

</body>
</html>
