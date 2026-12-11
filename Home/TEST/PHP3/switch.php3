<?

//Switch 프로그램
// 제작일 : 1999년 12월 28일


function htmlheader() {
    echo "<html>
		<head>
		<title>Switch 푸로그램</title>
		</head>
		<body bgcolor='white' text='black' link='blue' vllink='purple' alink='red'
topmargin='10' leftmargin='15' marginwidth='0' marginheight='0'>";
} //end of function htmlheader()

function htmlfooter() {
    echo "</body>
	</html>";
} //end of function htmlfooter()

function inputform() {
    echo "<form method='post' action='switch.php3'>
	<input type='text' name='su1' size='2'>&nbsp;&nbsp;
	<input type='text' name='su2' size='2'><br>	
    <input type='radio' name='mode' value='sum'>+<br>
	<input type='radio' name='mode' value='sub'>-<br>
    <input type='radio' name='mode' value='mat'>*<br>
    <input type='radio' name='mode' value='div'>/<br>
    <input type='submit' name='sel' value='OK'>"; 
} //end of function inputform()

function display($su1, $su2, $mode) {
	switch ($mode) {
	case "sum":
		echo $su1 . "+" . $su2 . "=" . ($su1 + $su2);
    break;
	case "sub":
	echo $su1 . "-" . $su2 . "=" . ($su1 - $su2);
    break;	
} //end of switch
} // end of function diaplay()


    
    
    if ( !$sel ) {
	htmlheader();
	inputform();
	htmlfooter();
    }else{
	htmlheader();
	display($su1, $su2, $mode);
	htmlfooter();
    }
    
    ?>
