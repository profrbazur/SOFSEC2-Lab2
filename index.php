<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<section class="bg-white rounded-xl shadow p-8">
    <p class="text-sm uppercase tracking-wide text-green-700 font-semibold">SOFSEC2 Lab Activity 02 / Simulation</p>
    <h1 class="text-4xl font-bold mt-2">Benilde SecureLab Portal</h1>
    <p class="mt-4 text-slate-700 max-w-3xl">
        This is an intentionally vulnerable academic portal for learning web application security.
        Students will assess authentication, SQL injection, XSS, sensitive data exposure, and weak authorization issues.
    </p>
    <div class="grid md:grid-cols-3 gap-4 mt-8">
        <div class="border rounded-lg p-4"><h3 class="font-bold">1. Identify</h3><p class="text-sm">Find visible and hidden vulnerabilities.</p></div>
        <div class="border rounded-lg p-4"><h3 class="font-bold">2. Demonstrate</h3><p class="text-sm">Safely test vulnerabilities in localhost only.</p></div>
        <div class="border rounded-lg p-4"><h3 class="font-bold">3. Recommend</h3><p class="text-sm">Explain risk and propose secure fixes.</p></div>
    </div>
    <div class="mt-8">
        <a href="login.php" class="bg-green-700 text-white px-5 py-3 rounded-lg">Start Simulation</a>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
