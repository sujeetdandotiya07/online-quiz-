<?php
// result.php
require_once 'database.php';

// Which quiz number to show? default to 1 if not provided.
$quiznumber = intval($_GET['quiznumber'] ?? 1);

// CSV export? (clicking "Export CSV" will download)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=quiz_' . $quiznumber . '_results.csv');

    $out = fopen('php://output', 'w');
    // header row
    fputcsv($out, ['Roll Number', 'Student Name', 'Quiz Number', 'Total Marks', 'Max Marks', 'Submitted (1=yes)']);

    $sql = "SELECT r.rollnumber, s.name AS student_name, r.quiznumber, r.totalmarks, r.maxmarks, r.submit
            FROM `result` r
            LEFT JOIN `studentinfo` s ON s.rollnumber = r.rollnumber
            WHERE r.quiznumber = ?
            ORDER BY r.totalmarks DESC, r.rollnumber ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $quiznumber);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, [
            $row['rollnumber'],
            $row['student_name'] ?? '',
            $row['quiznumber'],
            $row['totalmarks'],
            $row['maxmarks'],
            $row['submit']
        ]);
    }
    fclose($out);
    exit;
}

// Fetch results to display
$sql = "SELECT r.rollnumber, s.name AS student_name, r.quiznumber, r.totalmarks, r.maxmarks, r.submit
        FROM `result` r
        LEFT JOIN `studentinfo` s ON s.rollnumber = r.rollnumber
        WHERE r.quiznumber = ?
        ORDER BY r.totalmarks DESC, r.rollnumber ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $quiznumber);
$stmt->execute();
$res = $stmt->get_result();

$results = [];
while ($row = $res->fetch_assoc()) {
    $results[] = $row;
}

// Fetch list of quiz numbers available (from quizconfig)
$qnums = [];
$qr = $conn->query("SELECT quiznumber FROM quizconfig ORDER BY quiznumber ASC");
if ($qr) {
    while ($r = $qr->fetch_assoc()) $qnums[] = intval($r['quiznumber']);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Quiz Results - Quiz #<?php echo htmlspecialchars($quiznumber); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">

  <style>
    /* style.css - simple modern styling for result page */
:root{
  --bg:#f4f7fb;
  --card:#ffffff;
  --accent:#4f46e5;
  --muted:#6b7280;
  --success:#16a34a;
  --danger:#dc2626;
}

*{box-sizing:border-box}
body{
  margin:0;
  font-family:Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  background:linear-gradient(180deg,#eef2ff 0%,var(--bg) 100%);
  color:#111827;
  padding:30px;
}

.container{
  max-width:1100px;
  margin:0 auto;
}

.header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:20px;
  margin-bottom:20px;
}

.header h1{
  margin:0;
  font-size:20px;
  color:var(--accent);
}

.card{
  background:var(--card);
  border-radius:12px;
  padding:18px;
  box-shadow:0 6px 20px rgba(15,23,42,0.06);
  margin-bottom:18px;
}

.filters{
  display:flex;
  gap:12px;
  align-items:center;
  flex-wrap:wrap;
}

.select, .btn{
  padding:8px 12px;
  border-radius:8px;
  border:1px solid #e6e9ef;
  background:white;
  font-size:14px;
}

.btn{
  cursor:pointer;
  background:var(--accent);
  color:white;
  border:none;
}

.table-wrap{
  overflow:auto;
}

table{
  width:100%;
  border-collapse:collapse;
  margin-top:12px;
  min-width:700px;
}

th, td{
  padding:12px 10px;
  text-align:left;
  border-bottom:1px solid #f1f5f9;
  font-size:14px;
}

th{
  color:var(--muted);
  font-weight:600;
  font-size:13px;
  text-transform:uppercase;
}

.badge{
  display:inline-block;
  padding:6px 9px;
  border-radius:999px;
  font-size:13px;
  font-weight:600;
}

.badge.success{ background: rgba(22,163,74,0.15); color:var(--success); }
.badge.warn{ background: rgba(253,186,116,0.15); color:#b45309; }
.badge.danger{ background: rgba(220,38,38,0.12); color:var(--danger); }

.empty{
  text-align:center;
  color:var(--muted);
  padding:36px 12px;
  font-size:15px;
}

  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Quiz Results</h1>
      
    </div>

    <div class="card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <div>
          <strong>Showing results for quiz #<?php echo htmlspecialchars($quiznumber); ?></strong>
          <div style="color:var(--muted);font-size:13px;margin-top:6px;">Total entries: <?php echo count($results); ?></div>
        </div>

        <div class="filters">
          <form method="get" style="display:flex;gap:8px;align-items:center;">
            <label style="font-size:13px;color:var(--muted)">Select quiz</label>
            <select name="quiznumber" class="select">
              <?php
              // If quizconfig table is empty, show 1..5 fallback
              if (empty($qnums)) {
                  for ($i=1;$i<=5;$i++){
                      $sel = ($i === $quiznumber) ? 'selected' : '';
                      echo "<option value=\"$i\" $sel>Quiz #$i</option>";
                  }
              } else {
                  foreach ($qnums as $qn) {
                      $sel = ($qn === $quiznumber) ? 'selected' : '';
                      echo "<option value=\"" . intval($qn) . "\" $sel>Quiz #".intval($qn)."</option>";
                  }
              }
              ?>
            </select>
            <button class="btn" type="submit">Show</button>
          </form>
        </div>
      </div>

      <div class="table-wrap">
        <?php if (empty($results)): ?>
          <div class="empty card">No results found for quiz #<?php echo htmlspecialchars($quiznumber); ?>.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Roll Number</th>
                <th>Student Name</th>
                <th>Total Marks</th>
                <th>Max Marks</th>
                <th>Submitted</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i = 1;
                foreach ($results as $r):
                  $submitted = $r['submit'] == 1 ? '<span class="badge success">Yes</span>' : '<span class="badge warn">No</span>';
              ?>
                <tr id="roll-<?php echo htmlspecialchars($r['rollnumber']); ?>">
                  <td><?php echo $i++; ?></td>
                  <td><?php echo htmlspecialchars($r['rollnumber']); ?></td>
                  <td><?php echo htmlspecialchars($r['student_name'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($r['totalmarks']); ?></td>
                  <td><?php echo htmlspecialchars($r['maxmarks']); ?></td>
                  <td><?php echo $submitted; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <div style="text-align:center;color:var(--muted);font-size:13px;margin-top:8px;">
      Database: <strong><?php echo htmlspecialchars($db_name ?? 'quiz'); ?></strong>
    </div>
  </div>
</body>
</html>

<script>
// If the URL contains a hash like #roll-123, highlight that row and scroll it into view.
document.addEventListener('DOMContentLoaded', function(){
  try{
    var h = location.hash;
    if(h){
      var el = document.querySelector(h);
      if(el){
        el.style.background = 'rgba(79,70,229,0.06)';
        el.style.transition = 'background 0.4s ease';
        el.scrollIntoView({behavior: 'smooth', block: 'center'});
      }
    }
  }catch(e){ /* ignore */ }
});
</script>
