<?php include 'includes/config.php'; ?>
<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $pwd = $_POST['password'];

    // VULNERABILITY: Plaintext password storage and direct SQL concatenation.
    $sql = "INSERT INTO users (full_name, email, password, role, api_key) VALUES ('$fullName', '$email', '$pwd', 'student', 'sk-new-user-key')";
    if (mysqli_query($conn, $sql)) {
        $message = 'Registration successful. You may now login.';
    } else {
        $message = 'Registration error: ' . mysqli_error($conn);
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold mb-4">Register</h1>
    <?php if ($message): ?><div class="bg-blue-100 text-blue-700 p-3 rounded mb-4 text-sm"><?= $message ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <div><label class="block text-sm font-semibold">Full Name</label><input name="full_name" class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-semibold">Email</label><input name="email" class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-semibold">Password</label><input name="password" type="password" class="w-full border rounded px-3 py-2"></div>
        <button class="w-full bg-green-700 text-white py-2 rounded">Create Account</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
