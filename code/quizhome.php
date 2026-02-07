<?php
  session_start();
  if(!isset($_SESSION["studentloggedin"]) || $_SESSION["studentloggedin"] !== true){
      header("location: studentlogin.php");
      exit;
  }
  if(isset($_SESSION["quizset"])){
      header("location: quizpage.php");
      exit;
  }
  $rollnumber=$_SESSION["rollnumber"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="./assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="./assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>
    Quiz Selection
  </title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
  <link href="./assets/css/material-kit.css?v=2.0.4" rel="stylesheet" />
  <style>
    :root{ --accent:#4f46e5; --muted:#6b7280; --success:#16a34a; --warning:#dc2626 }
    body{ font-family:Inter,system-ui,Arial; background:#f6f9ff }
    .modal-bg { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(60,72,100,0.18); display: flex; align-items: center; justify-content: center; z-index: 1000; }
    .modal-card { background: white; border-radius: 16px; box-shadow: 0 8px 32px rgba(15,23,42,.18); max-width: 900px; width: 98vw; max-height: 80vh; overflow-y: auto; padding: 32px 24px; display: flex; flex-direction: column; }
    .modal-title { font-size: 24px; font-weight: 700; color: var(--accent); margin-bottom: 18px; text-align: center; }
    .quiz-grid{ display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-top: 24px; }
    .quiz-card{ background:white; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(15,23,42,.06); border-left:4px solid var(--accent); display: flex; flex-direction: column; justify-content: space-between; min-width:0; }
    .quiz-title{ font-size:20px; font-weight:600; color:#111827; margin:0 0 10px 0 }
    .quiz-info{ display:grid; grid-template-columns:repeat(2,minmax(120px,1fr)); gap:10px; margin:10px 0 }
    .info-item{ font-size:14px; color:var(--muted) }
    .info-label{ font-weight:600; color:#374151 }
    .badge{ display:inline-block; padding:4px 10px; border-radius:999px; font-size:13px; font-weight:600 }
    .badge-ready{ background:rgba(22,163,74,.15); color:var(--success) }
    .badge-done{ background:rgba(220,38,38,.15); color:var(--warning) }
    .btn-start{ background:var(--accent); color:white; padding:10px 18px; border:none; border-radius:8px; cursor:pointer; font-size:16px; margin-top:10px; }
    .btn-start:hover:not(:disabled){ background:#4338ca }
    .btn-start:disabled{ background:var(--muted); cursor:not-allowed }
    @media (max-width: 600px) {
      .modal-card { padding: 12px 4px; }
      .quiz-grid { grid-template-columns: 1fr; }
      .quiz-card { padding: 14px; }
      .quiz-title { font-size: 18px; }
    }
  </style>
</head>
<body class="sidebar-collapse">
<?php   
  include "database.php";
  
  // Fetch all available quizzes
  $quizzes = [];
  $query = "SELECT * FROM quizconfig ORDER BY quiznumber ASC";
  $result = $conn->query($query);
  while ($row = $result->fetch_assoc()) {
    $quizzes[] = $row;
  }
  
  // For each quiz, check if student has already submitted
  $submissions = [];
  $query = "SELECT quiznumber FROM result WHERE rollnumber=" . intval($rollnumber) . " AND submit=1";
  $result = $conn->query($query);
  while ($row = $result->fetch_assoc()) {
    $submissions[] = intval($row['quiznumber']);
  }
  
  $conn->close();
?>
  <nav class="navbar navbar-transparent navbar-color-on-scroll fixed-top navbar-expand-lg" color-on-scroll="100" id="sectionsNav">
    <div class="container">
      <div class="navbar-translate">
        <a class="navbar-brand" href="studenthome.php">
          Genesis (Roll: <?php echo htmlspecialchars($rollnumber); ?>) </a>        
      </div>      
    </div>
  </nav>

  <div class="page-header header-filter" style="background-image: url('./assets/img/bg7.jpg'); background-size: cover; background-position: top center;">
    <div class="container">
      <div class="row" style="margin-top: 100px">
        <div class="col-lg-10 col-md-10 ml-auto mr-auto">
          <div class="card card-login">
            <div class="card-header card-header-primary text-center">
              <h4 class="card-title">Available Quizzes</h4>
            </div>
            <div class="card-body" style="padding: 20px">
              <div class="modal-bg">
                <div class="modal-card">
                  <div class="modal-title">Select a Quiz</div>
                  <?php if (empty($quizzes)): ?>
                    <p style="text-align:center; color:#6b7280">No quizzes available at this time.</p>
                  <?php else: ?>
                    <div class="quiz-grid">
                    <?php foreach ($quizzes as $quiz): 
                      $qno = intval($quiz['quiznumber']);
                      $isSubmitted = in_array($qno, $submissions);
                      $numq = intval($quiz['typea']) + intval($quiz['typeb']) + intval($quiz['typec']) + intval($quiz['typed']) + intval($quiz['typee']) + intval($quiz['typef']);
                    ?>
                      <div class="quiz-card">
                        <h3 class="quiz-title">Quiz #<?php echo $qno; ?></h3>
                        <div class="quiz-info">
                          <div class="info-item"><span class="info-label">Questions:</span> <?php echo $numq; ?></div>
                          <div class="info-item"><span class="info-label">Duration:</span> <?php echo htmlspecialchars($quiz['duration']); ?> min</div>
                          <div class="info-item"><span class="info-label">Max Marks:</span> <?php echo intval($quiz['maxmarks']); ?></div>
                          <div class="info-item"><span class="info-label">MCQ:</span> <?php echo intval($quiz['typea']); ?></div>
                          <div class="info-item"><span class="info-label">Numerical:</span> <?php echo intval($quiz['typeb']); ?></div>
                          <div class="info-item"><span class="info-label">Dropdown:</span> <?php echo intval($quiz['typec']); ?></div>
                          <div class="info-item"><span class="info-label">Fill Blanks:</span> <?php echo intval($quiz['typed']); ?></div>
                          <div class="info-item"><span class="info-label">Short Ans:</span> <?php echo intval($quiz['typee']); ?></div>
                          <div class="info-item"><span class="info-label">Essay:</span> <?php echo intval($quiz['typef']); ?></div>
                        </div>
                        <div style="margin-top:10px;text-align:right">
                          <?php if ($isSubmitted): ?>
                            <span class="badge badge-done">✓ Submitted</span>
                            <br>
                            <button class="btn-start" disabled>Already Submitted</button>
                          <?php else: ?>
                            <span class="badge badge-ready">Ready</span>
                            <br>
                            <form method="post" action="randomqgen.php" style="display:inline">
                              <input type="hidden" name="quiznumber" value="<?php echo $qno; ?>">
                              <button type="submit" class="btn-start">Begin Quiz</button>
                            </form>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>  
  <script src="../assets/js/core/jquery.min.js" type="text/javascript"></script>
  <script src="../assets/js/core/popper.min.js" type="text/javascript"></script>
  <script src="../assets/js/core/bootstrap-material-design.min.js" type="text/javascript"></script>
  <script src="../assets/js/plugins/moment.min.js"></script>
  <script src="../assets/js/plugins/bootstrap-datetimepicker.js" type="text/javascript"></script>
  <script src="../assets/js/plugins/nouislider.min.js" type="text/javascript"></script>
  <script src="../assets/js/plugins/jquery.sharrre.js" type="text/javascript"></script>
  <script src="../assets/js/material-kit.js?v=2.0.4" type="text/javascript"></script>
</body>
</html>