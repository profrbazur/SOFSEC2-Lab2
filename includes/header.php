<?php
$currentUser = $_SESSION['full_name'] ?? null;
$currentRole = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benilde SecureLab Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/app.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900">
<nav class="bg-green-800 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="index.php" class="font-bold text-xl">Benilde SecureLab Portal</a>
        <div class="space-x-4 text-sm">
            <a href="index.php" class="hover:underline">Home</a>
            <?php if ($currentUser): ?>
                <a href="dashboard.php" class="hover:underline">Dashboard</a>
                <a href="search.php" class="hover:underline">Search</a>
                <a href="comments.php" class="hover:underline">Comments</a>
                <a href="profile.php?id=<?= $_SESSION['user_id'] ?>" class="hover:underline">Profile</a>
                <a href="admin.php" class="hover:underline">Admin</a>
                <a href="logout.php" class="bg-white text-green-800 px-3 py-1 rounded">Logout</a>
            <?php else: ?>
                <a href="login.php" class="hover:underline">Login</a>
                <a href="register.php" class="bg-white text-green-800 px-3 py-1 rounded">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="max-w-6xl mx-auto px-4 py-8">
