<?php
  session_start();
  if(!isset($_SESSION["studentloggedin"]) || $_SESSION["studentloggedin"] !== true){
      header("location: studentlogin.php");
      exit;
  }
  $rollnumber=$_SESSION["rollnumber"];
?>
<html>
    <body>
		<form name="randomqgen" action="randomqgen.php" method="post" >
			<input type="submit" value="Register">
		</form>
		<?php			
			include "database.php";
		    // Get quiz number from POST (if student selected one) or use max quiz
		    $quiznumber = isset($_POST['quiznumber']) ? intval($_POST['quiznumber']) : null;
		    
		    if ($quiznumber === null) {
		        $query = "select quiznumber from quizconfig order by quiznumber desc limit 1;";
		        $result = $conn->query($query);
		        if ($result && $row = $result->fetch_assoc()) {
		            $quiznumber = intval($row['quiznumber']);
		        } else {
		            echo '<p style="color:red">No quizzes available.</p>';
		            exit;
		        }
		    }
		    
		    $query = "select * from quizconfig where quiznumber=" . intval($quiznumber) . ";";
		    $result = $conn->query($query);
		    if (!$result || $result->num_rows == 0) {
		        echo '<p style="color:red">Quiz not found.</p>';
		        exit;
		    }
		    
		    $row = $result->fetch_assoc();
		    $typea=$row["typea"];
		    $typeb=$row["typeb"];
		    $typec=$row["typec"];
		    $typed=$row["typed"];
		    $typee=$row["typee"];
		    $typef=$row["typef"];
		    $typeamarks=$row["typeamarks"];
		    $typebmarks=$row["typebmarks"];
		    $typecmarks=$row["typecmarks"];
		    $typedmarks=$row["typedmarks"];
		    $typeemarks=$row["typeemarks"];
		    $typefmarks=$row["typefmarks"];
			selectrand($typea,$typeamarks,'a',$rollnumber,$quiznumber); 
		    selectrand($typeb,$typebmarks,'b',$rollnumber,$quiznumber); 
		    selectrand($typec,$typecmarks,'c',$rollnumber,$quiznumber); 
		    selectrand($typed,$typedmarks,'d',$rollnumber,$quiznumber); 
		    selectrand($typee,$typeemarks,'e',$rollnumber,$quiznumber); 
		    selectrand($typef,$typefmarks,'f',$rollnumber,$quiznumber); 
			$_SESSION["quiznumber"] = $quiznumber;
			$_SESSION["numques"] = $typea + $typeb + $typec + $typed + $typee + $typef;
			$_SESSION["quizset"] = true;
		    header("location: quizpage.php");		
      		function selectrand($typen,$typemarks,$type,$rollno,$quizno){	      		
				static $serialnumber=1;			
				$servername = "localhost";
				$username = "root";
				$dbpassword = "";
				$dbname = "quiz";
			    $conn1 = new mysqli($servername, $username, $dbpassword, $dbname);
				if ($conn1->connect_error) {
				    die("Connection failed: " . $conn1->connect_error);
				}          
	            if($type=='a'){
					$sql = "select id,question
					from mcqdb
					order by rand()
					limit ".$typen.";";
				}
				if($type=='b'){
					$sql = "select id,question
					from numericaldb
					order by rand()
					limit ".$typen.";";
				}
				if($type=='c'){
					$sql = "select id,question
					from dropdown
					order by rand()
					limit ".$typen.";";
				}
				if($type=='d'){
					$sql = "select id,question
					from fillintheblanks
					order by rand()
					limit ".$typen.";";
				}
				if($type=='e'){
					$sql = "select id,question
					from shortanswer
					order by rand()
					limit ".$typen.";";
				}
				if($type=='f'){
					$sql = "select id,question
					from essay
					order by rand()
					limit ".$typen.";";
				}
				$result= $conn1->query($sql);
	            if ($result->num_rows > 0) {
				    while($row = $result->fetch_assoc()) {   
		        		$insert = "insert into response (serialnumber,rollnumber,quiznumber,quesid,type,quesmarks) values (".$serialnumber.",".$rollno.",".$quizno.",".$row["id"].",'".$type."',".$typemarks.");";						
						$conn1->query($insert);
						$serialnumber=$serialnumber+1;
			   		}
	   			 	mysqli_free_result($result);
				} 
				else {
	    			echo "0 results";
				}
	      		$conn1->close();
      		}				
		?>
	</body>
</html>
