<?php include 'includes/config.php'; ?>
<?php if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<?php
$keyword = $_GET['keyword'] ?? '';
$records = [];
$sql = '';
if ($keyword !== '') {
    // VULNERABILITY: SQL Injection through search keyword.
    $sql = "SELECT student_records.*, users.full_name, users.email
            FROM student_records
            JOIN users ON users.id = student_records.user_id
            WHERE users.full_name LIKE '%$keyword%'
            OR student_records.course LIKE '%$keyword%'
            OR student_records.student_no LIKE '%$keyword%'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold mb-4">Search Student Records</h1>
    <form method="GET" class="flex gap-2 mb-6">
        <input name="keyword" value="<?= $keyword ?>" class="flex-1 border rounded px-3 py-2" placeholder="Search by name, course, or student number">
        <button class="bg-green-700 text-white px-4 rounded">Search</button>
    </form>
    <?php if ($sql): ?><div class="bg-slate-100 p-3 rounded text-xs mb-4 overflow-auto"><strong>Debug SQL:</strong> <?= $sql ?></div><?php endif; ?>
    <div class="overflow-auto">
        <table class="w-full text-sm border">
            <thead class="bg-slate-200"><tr><th class="p-2 border">Student No</th><th class="p-2 border">Name</th><th class="p-2 border">Course</th><th class="p-2 border">Grade</th><th class="p-2 border">Remarks</th></tr></thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td class="p-2 border"><?= $record['student_no'] ?></td>
                    <td class="p-2 border"><?= $record['full_name'] ?></td>
                    <td class="p-2 border"><?= $record['course'] ?></td>
                    <td class="p-2 border"><?= $record['grade'] ?></td>
                    <td class="p-2 border"><?= $record['remarks'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
