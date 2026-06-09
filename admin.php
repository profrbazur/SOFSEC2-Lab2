<?php include 'includes/config.php'; ?>
<?php if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<?php
// VULNERABILITY: Broken authorization. Page checks only if logged in, not if role is admin.
$result = mysqli_query($conn, "SELECT id, full_name, email, password, role, api_key FROM users ORDER BY id");
?>
<?php include 'includes/header.php'; ?>
<div class="bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold mb-2">Admin Dashboard</h1>
    <p class="text-sm text-red-700 mb-6">Simulation issue: this page is accessible to any logged-in user.</p>
    <div class="overflow-auto">
        <table class="w-full text-sm border">
            <thead class="bg-slate-200"><tr><th class="p-2 border">ID</th><th class="p-2 border">Name</th><th class="p-2 border">Email</th><th class="p-2 border">Password</th><th class="p-2 border">Role</th><th class="p-2 border">API Key</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="p-2 border"><?= $row['id'] ?></td>
                    <td class="p-2 border"><?= $row['full_name'] ?></td>
                    <td class="p-2 border"><?= $row['email'] ?></td>
                    <td class="p-2 border font-mono text-red-700"><?= $row['password'] ?></td>
                    <td class="p-2 border"><?= $row['role'] ?></td>
                    <td class="p-2 border font-mono text-red-700"><?= $row['api_key'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
