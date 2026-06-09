<?php include 'includes/config.php'; ?>
<?php if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<?php include 'includes/header.php'; ?>
<div class="bg-white rounded-xl shadow p-8">
    <h1 class="text-3xl font-bold">Welcome, <?= $_SESSION['full_name'] ?></h1>
    <p class="text-slate-600 mt-2">Role: <?= $_SESSION['role'] ?></p>
    <div class="grid md:grid-cols-4 gap-4 mt-8">
        <a class="border rounded-lg p-4 hover:bg-slate-50" href="search.php"><h3 class="font-bold">Search Records</h3><p class="text-sm">Find student grades.</p></a>
        <a class="border rounded-lg p-4 hover:bg-slate-50" href="comments.php"><h3 class="font-bold">Comments</h3><p class="text-sm">View and post comments.</p></a>
        <a class="border rounded-lg p-4 hover:bg-slate-50" href="profile.php?id=<?= $_SESSION['user_id'] ?>"><h3 class="font-bold">Profile</h3><p class="text-sm">View account details.</p></a>
        <a class="border rounded-lg p-4 hover:bg-slate-50" href="admin.php"><h3 class="font-bold">Admin</h3><p class="text-sm">Administrative panel.</p></a>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
