<?php include 'includes/config.php'; ?>
<?php if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<?php
$id = $_GET['id'] ?? $_SESSION['user_id'];

// VULNERABILITY: Insecure Direct Object Reference. Any logged-in user can view another profile by changing ?id=.
$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<?php include 'includes/header.php'; ?>
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold mb-4">User Profile</h1>
    <?php if ($user): ?>
        <div class="space-y-3 text-sm">
            <p><strong>ID:</strong> <?= $user['id'] ?></p>
            <p><strong>Full Name:</strong> <?= $user['full_name'] ?></p>
            <p><strong>Email:</strong> <?= $user['email'] ?></p>
            <p><strong>Role:</strong> <?= $user['role'] ?></p>
            <p><strong>Password Stored:</strong> <span class="text-red-700 font-mono"><?= $user['password'] ?></span></p>
            <p><strong>API Key:</strong> <span class="text-red-700 font-mono"><?= $user['api_key'] ?></span></p>
        </div>
    <?php else: ?>
        <p>User not found.</p>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
