<?php
$submitted = false;
$data = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization for display only — do not use as security for production
    $data['name'] = htmlspecialchars($_POST['name'] ?? '');
    $data['email'] = htmlspecialchars($_POST['email'] ?? '');
    $data['student_id'] = htmlspecialchars($_POST['student_id'] ?? '');
    $submitted = true;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Registration - Student MIS</title>
    <style>
      body{font-family:system-ui,Arial,Helvetica,sans-serif;background:#f1f5f9;margin:0;display:flex;align-items:center;justify-content:center;height:100vh}
      .card{background:#fff;padding:2rem;border-radius:8px;box-shadow:0 6px 24px rgba(2,6,23,0.08);width:360px}
      label{display:block;margin-top:.75rem;color:#0f172a}
      input{width:100%;padding:.5rem;margin-top:.25rem;border:1px solid #e2e8f0;border-radius:6px}
      button{margin-top:1rem;padding:.6rem .9rem;background:#1e40af;color:#fff;border:none;border-radius:6px;cursor:pointer}
      .success{background:#ecfdf5;border:1px solid #bbf7d0;padding:1rem;border-radius:6px;color:#065f46}
    </style>
  </head>
  <body>
    <div class="card">
      <h2>Student Registration</h2>
      <?php if ($submitted): ?>
        <div class="success">
          <strong>Registration received</strong>
          <p>Name: <?= $data['name'] ?: '&mdash;' ?></p>
          <p>Email: <?= $data['email'] ?: '&mdash;' ?></p>
          <p>Student ID: <?= $data['student_id'] ?: '&mdash;' ?></p>
        </div>
        <p style="margin-top:1rem"><a href="index.html">Back to Home</a></p>
      <?php else: ?>
        <form method="post" action="registration.php">
          <label for="name">Full name</label>
          <input id="name" name="name" required>

          <label for="email">Email</label>
          <input id="email" name="email" type="email" required>

          <label for="student_id">Student ID</label>
          <input id="student_id" name="student_id" required>

          <button type="submit">Register</button>
        </form>
        <p style="margin-top:1rem"><a href="index.html">Cancel</a></p>
      <?php endif; ?>
    </div>
  </body>
</html>
