<?php

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Project Dashboard</title>
  <link href="./assets/css/material-kit.css?v=2.0.4" rel="stylesheet" />
  <style>
    :root{ --bg:#f4f7fb; --card:#fff; --accent:#4f46e5; --muted:#6b7280 }
    *{box-sizing:border-box}
    body{ margin:0; font-family:Inter, system-ui, Arial; background:linear-gradient(180deg,#eef2ff 0%,var(--bg) 100%); color:#111827; padding:30px }
    .container{ max-width:1100px; margin:0 auto }
    header{ display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px }
    h1{ margin:0; color:var(--accent); font-size:22px }
    .grid{ display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px }
    .card{ background:var(--card); padding:16px; border-radius:12px; box-shadow:0 6px 20px rgba(15,23,42,0.06) }
    .card h3{ margin:0 0 8px 0; font-size:16px }
    .links{ display:flex; flex-direction:column; gap:8px }
    .links a{ text-decoration:none; color:#0f172a; padding:8px 10px; border-radius:8px; border:1px solid #eef2ff; background:#fff }
    .links a:hover{ background:linear-gradient(90deg, rgba(79,70,229,0.06), rgba(79,70,229,0.02)); border-color:rgba(79,70,229,0.12) }
    .muted{ color:var(--muted); font-size:13px }
    .topbar .right{ display:flex; gap:10px; align-items:center }
    .big{ font-size:18px; font-weight:600 }
    footer{ text-align:center; color:var(--muted); margin-top:18px }
  </style>
</head>
<body>
  <div class="container">
    <header class="topbar">
      <div>
        <h1>DSG
        </h1>
        <div class="muted">Quick links to student, instructor and admin pages</div>
      </div>
      <div class="right">
        <div class="card muted"> <strong class="big">Quiz</strong></div>
      </div>
    </header>

    <div class="grid">
      <div class="card" style="grid-column: 1 / -1; text-align:center; padding:28px">
        <h2 style="margin-top:0">Welcome to the Quiz Application</h2>
        <p class="muted">Choose your path below — students can login or register; instructors can login or create an account.</p>
        <div style="display:flex;gap:12px;justify-content:center;margin-top:18px;flex-wrap:wrap">
          <a href="studentlogin.php" style="padding:12px 20px;background:var(--accent);color:white;border-radius:10px;text-decoration:none;">Student Login</a>
          <a href="studentregister.php" style="padding:12px 20px;background:#10b981;color:white;border-radius:10px;text-decoration:none;">Student Register</a>
          <a href="instructorlogin.php" style="padding:12px 20px;background:#2563eb;color:white;border-radius:10px;text-decoration:none;">Instructor Login</a>
          <a href="instructorregister.php" style="padding:12px 20px;background:#7c3aed;color:white;border-radius:10px;text-decoration:none;">Instructor Register</a>
          <a href="result.php" style="padding:12px 20px;background:#6b7280;color:white;border-radius:10px;text-decoration:none;">View Results</a>
        </div>
      </div>
    </div>


  </div>
</body>
</html>
