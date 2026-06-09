<?php include 'includes/config.php'; ?>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pwd = $_POST['password'];

    // VULNERABILITY 1: SQL Injection due to string concatenation.
    // VULNERABILITY 2: Plaintext password comparison.
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$pwd'";

    // VULNERABILITY 3: Sensitive data leakage in logs.
    file_put_contents('logs/app.log', "Login attempt: $email with password $pwd\n", FILE_APPEND);

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        // VULNERABILITY 4: Reveals too much login information.
        $error = 'Login failed. Query used: ' . $sql;
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold mb-4">Login</h1>
    <?php if ($error): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?= $error ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <div><label class="block text-sm font-semibold">Email</label><input name="email" class="w-full border rounded px-3 py-2" placeholder="admin@benilde.edu.ph"></div>
        <div><label class="block text-sm font-semibold">Password</label><input name="password" type="password" class="w-full border rounded px-3 py-2" placeholder="admin123"></div>
        <button class="w-full bg-green-700 text-white py-2 rounded">Login</button>
    </form>
    <p class="text-xs text-slate-500 mt-4">Demo accounts are in database.sql.</p>
</div>
<?php include 'includes/footer.php'; ?>
