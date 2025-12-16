<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Collect form data safely
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    //  VALIDATION   
      if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    
    if (!empty($password) && $confirm_password !== $password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // If no errors, proceed to save user
    if (empty($errors)) {

        // 3. Read users.json
        $jsonFile = "users.json";

        if (!file_exists($jsonFile)) {
            file_put_contents($jsonFile, "[]");
        }

        $jsonData = file_get_contents($jsonFile);

        if ($jsonData === false) {
            die("Error reading users.json file.");
        }

        $users = json_decode($jsonData, true);

        if (!is_array($users)) {
            $users = [];
        }

        // 5. Create new user array
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $password
        ];

        // 6. Add user to array
        $users[] = $newUser;

        // 7. Write back to JSON
        $writeStatus = file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT));

        if ($writeStatus === false) {
            die("Error writing to users.json file.");
        }

        // Success
        $success = "Registration successful!";
        $name = $email = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-width: 450px;
    width: 100%;
}

h2 {
    color: #667eea;
    margin-bottom: 30px;
    text-align: center;
}

label {
    display: block;
    color: #333;
    font-weight: 600;
    margin-bottom: 8px;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 14px;
    margin-bottom: 5px;
    transition: border-color 0.3s;
}

input:focus {
    outline: none;
    border-color: #667eea;
}

.error {
    color: #e74c3c;
    font-size: 13px;
    min-height: 20px;
    margin-bottom: 10px;
}

.success {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    border: 1px solid #c3e6cb;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 600;
}

button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

button:active {
    transform: translateY(0);
}
</style>

<body>

<div class="container">

<h2>Registration Form</h2>

<?php if ($success): ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="POST" action="">

    <!-- Name -->
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    <div class="error"><?= $errors['name'] ?? "" ?></div>

    <!-- Email -->
    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <div class="error"><?= $errors['email'] ?? "" ?></div>

    <!-- Password -->
    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? "" ?></div>

    <!-- Confirm Password -->
    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? "" ?></div>

    <br>
    <button type="submit">Register</button>

</form>

</div>

</body>
</html>
