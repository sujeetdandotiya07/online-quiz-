<?php
	session_start();
    if(!isset($_SESSION["studentloggedin"]) || $_SESSION["studentloggedin"] !== true){
      header("location: studentlogin.php");
      exit;
    }
	$rollnumber=$_SESSION["rollnumber"];
    $totalques=$_SESSION["numques"];
    $quiznumber=$_SESSION["quiznumber"];
	include "database.php";
	// fetch max marks for this quiz
	$maxmarks = 0;
	$stmt = $conn->prepare("SELECT maxmarks FROM quizconfig WHERE quiznumber = ?");
	if ($stmt) {
		$stmt->bind_param('i', $quiznumber);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($res && $r = $res->fetch_assoc()) {
			$maxmarks = intval($r['maxmarks']);
		}
		$stmt->close();
	}

	// Calculate total marks from responses (auto-gradable types: a,b,c,d)
	$totalmarks = 0;
	$respStmt = $conn->prepare("SELECT serialnumber, type, quesid, ans, quesmarks FROM response WHERE rollnumber = ? AND quiznumber = ?");
	if ($respStmt) {
		$respStmt->bind_param('ii', $rollnumber, $quiznumber);
		$respStmt->execute();
		$res = $respStmt->get_result();
		while ($row = $res->fetch_assoc()) {
			$type = $row['type'];
			$quesid = intval($row['quesid']);
			$ans = $row['ans'];
			$quesmarks = intval($row['quesmarks']);
			switch ($type) {
				case 'a': // MCQ: compare single letter
					$correct = null;
					$q = $conn->prepare("SELECT answer FROM mcqdb WHERE id = ?");
					if ($q) { $q->bind_param('i', $quesid); $q->execute(); $r = $q->get_result(); if ($r && $rr = $r->fetch_assoc()) $correct = strtoupper(trim($rr['answer'])); $q->close(); }
					if ($correct !== null && strtoupper(trim($ans)) === $correct) $totalmarks += $quesmarks;
					break;
				case 'b': // Numerical: numeric equality
					$correct = null;
					$q = $conn->prepare("SELECT answer FROM numericaldb WHERE id = ?");
					if ($q) { $q->bind_param('i', $quesid); $q->execute(); $r = $q->get_result(); if ($r && $rr = $r->fetch_assoc()) $correct = $rr['answer']; $q->close(); }
					if ($correct !== null && is_numeric($ans) && intval($ans) == intval($correct)) $totalmarks += $quesmarks;
					break;
				case 'c': // Dropdown: stored as index
					$correct = null;
					$q = $conn->prepare("SELECT answer FROM dropdown WHERE id = ?");
					if ($q) { $q->bind_param('i', $quesid); $q->execute(); $r = $q->get_result(); if ($r && $rr = $r->fetch_assoc()) $correct = intval($rr['answer']); $q->close(); }
					if ($correct !== null && intval($ans) === $correct) $totalmarks += $quesmarks;
					break;
				case 'd': // Fill in the blanks: string compare (case-insensitive, trimmed)
					$correct = null;
					$q = $conn->prepare("SELECT answer FROM fillintheblanks WHERE id = ?");
					if ($q) { $q->bind_param('i', $quesid); $q->execute(); $r = $q->get_result(); if ($r && $rr = $r->fetch_assoc()) $correct = $rr['answer']; $q->close(); }
					if ($correct !== null && strtolower(trim($ans)) === strtolower(trim($correct))) $totalmarks += $quesmarks;
					break;
				default:
					// types 'e' and 'f' (short answer / essay) are not auto-graded here
					break;
			}
		}
		$respStmt->close();
	}

	// Insert or update result (use ON DUPLICATE KEY UPDATE to handle re-submission)
	$ins = $conn->prepare("INSERT INTO result (rollnumber, quiznumber, totalmarks, submit, maxmarks) VALUES (?, ?, ?, 1, ?) ON DUPLICATE KEY UPDATE totalmarks = VALUES(totalmarks), submit = VALUES(submit), maxmarks = VALUES(maxmarks)");
	if ($ins) {
		$ins->bind_param('iiii', $rollnumber, $quiznumber, $totalmarks, $maxmarks);
		$ins->execute();
		$ins->close();
	}

	// redirect to results page so the student can see their score immediately
	// include an anchor to the student's roll so the page can highlight it
	header("Location: result.php?quiznumber=" . urlencode($quiznumber) . "#roll-" . urlencode($rollnumber));
?>