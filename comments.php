<?php include 'includes/config.php'; ?>
<?php if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'];
    $userId = $_SESSION['user_id'];

    // VULNERABILITY: Stored XSS and SQL Injection risk.
    $sql = "INSERT INTO comments (user_id, comment) VALUES ($userId, '$comment')";
    mysqli_query($conn, $sql);
}

$result = mysqli_query($conn, "SELECT comments.*, users.full_name FROM comments JOIN users ON users.id = comments.user_id ORDER BY comments.id DESC");
?>
<?php include 'includes/header.php'; ?>
<div class="grid md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow p-6 md:col-span-1">
        <h1 class="text-xl font-bold mb-4">Post Comment</h1>
        <form method="POST" class="space-y-3">
            <textarea name="comment" rows="5" class="w-full border rounded px-3 py-2" placeholder="Write a comment"></textarea>
            <button class="bg-green-700 text-white px-4 py-2 rounded">Submit</button>
        </form>
    </div>
    <div class="bg-white rounded-xl shadow p-6 md:col-span-2">
        <h1 class="text-xl font-bold mb-4">Class Comments</h1>
        <div class="space-y-3">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="border rounded p-3">
                <div class="font-semibold text-green-800"><?= $row['full_name'] ?></div>
                <!-- VULNERABILITY: Output is not escaped. This allows stored XSS. -->
                <p class="text-sm mt-1"><?= $row['comment'] ?></p>
                <div class="text-xs text-slate-500 mt-2"><?= $row['created_at'] ?></div>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
