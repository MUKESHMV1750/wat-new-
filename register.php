<?php
// register.php
require_once 'includes/session.php';
require_once 'includes/database.php';

if (isLoggedIn()) {
    header("Location: chat.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone_number'] ?? '');

    if (!empty($username) && !empty($email) && !empty($password)) {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, phone_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword, $phone]);
            $success = "Registration successful! You can now login.";
        } catch (PDOException $e) {
            $error = "Registration failed. Username or email might already exist.";
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - WhatsApp Web Clone</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#075e54,#128c7e,#25d366);
    padding: 20px 0;
}

.auth-container{
    width:380px;
    padding:40px;
    border-radius:18px;
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(12px);
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
    color:#fff;
    animation:fadeIn 0.8s ease-in-out;
}

.auth-container h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
    color:#25d366;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    font-size:14px;
    color:#ccc;
}

.form-group input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.2);
    background:rgba(255,255,255,0.1);
    color:#fff;
    transition:0.3s;
}

.form-group input:focus{
    border-color:#25d366;
    box-shadow:0 0 12px rgba(37,211,102,0.6);
    outline:none;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(45deg,#25d366,#128c7e);
    color:#fff;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(37,211,102,0.4);
}

.error{
    background:#ff4d4d;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:14px;
}

.success{
    background:#25d366;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:14px;
    color: #fff;
}

.auth-container p{
    margin-top:18px;
    text-align:center;
    font-size:14px;
}

.auth-container a{
    color:#25d366;
    text-decoration:none;
    font-weight:500;
}

.auth-container a:hover{
    text-decoration:underline;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:480px){
    .auth-container{
        width:90% !important;
        padding:20px;
    }
}
</style>
</head>

<body>
    <div class="auth-container">
        <h2>Register</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <form method="post" action="register.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone_number" placeholder="Enter your phone number">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
