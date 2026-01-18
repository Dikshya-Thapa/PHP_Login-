<?php
require 'db.php'; // MUST create $pdo (PDO connection)

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate email
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $errors[] = "Invalid email format";
    }

    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if (empty($errors)) {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        try {
            // PDO prepared statement
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $hashed]);

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            // Handle duplicate email (unique constraint)
            if ($e->getCode() === "23000") {
                $errors[] = "Email already exists";
            } else {
                $errors[] = "Something went wrong";
            }
        }
    }
}
?>

<form method="post" action="signup.php">
    <input type="email" name="email" required placeholder="Email">
    <input type="password" name="password" required placeholder="Password">
    <button type="submit">Signup</button>
</form>

<?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
