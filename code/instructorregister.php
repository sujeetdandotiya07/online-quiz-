<?php
// instructorregister.php
// Simple instructor registration compatible with existing login (plaintext password)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'database.php';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $errors = [];
    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($password === '') $errors[] = 'Password is required.';

    if (empty($errors)) {
        // Check if email already exists
        $check = $conn->prepare('SELECT email FROM instructorinfo WHERE email = ?');
        if ($check) {
            $check->bind_param('s', $email);
            $check->execute();
            $res = $check->get_result();
            if ($res && $res->num_rows > 0) {
                $errors[] = 'An account with this email already exists.';
            }
            $check->close();
        }
    }

    if (empty($errors)) {
        $ins = $conn->prepare('INSERT INTO instructorinfo (name, email, password) VALUES (?, ?, ?)');
        if ($ins) {
            $ins->bind_param('sss', $name, $email, $password);
            if ($ins->execute()) {
                $ins->close();
                header('Location: instructorlogin.php');
                exit;
            } else {
                $errors[] = 'Failed to create account (database error).';
            }
        } else {
            $errors[] = 'Failed to prepare database statement.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Instructor Register</title>
  <link href="assets/css/material-kit.css?v=2.0.4" rel="stylesheet" />
  <style>
    body{font-family:Inter,system-ui,Arial;background:#f6f9ff;padding:40px}
    .card{max-width:540px;margin:0 auto;background:white;padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,.08)}
    h2{color:#4f46e5;margin-top:0}
    .input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ef}
    .btn{background:#4f46e5;color:white;padding:10px 14px;border-radius:8px;border:none}
    .muted{color:#6b7280}
    .errors{color:#dc2626;margin-bottom:10px}
  </style>
</head>
<body>
  <div class="card">
    <h2>Create Instructor Account</h2>
    <p class="muted">Register a new instructor account. After registering, use the instructor login to access instructor features.</p>
    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul>
        <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="instructorregister.php">
      <input class="input" type="text" name="name" placeholder="Full name" value="<?php echo htmlspecialchars($_POST['name'] ?? '') ?>" />
      <input class="input" type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>" />
      <input class="input" type="password" name="password" placeholder="Password" />
      <div style="margin-top:12px">
        <button class="btn" type="submit">Register</button>
        <a href="instructorlogin.php" style="margin-left:12px;color:#374151">Back to Login</a>
      </div>
    </form>
  </div>
</body>
</html>
