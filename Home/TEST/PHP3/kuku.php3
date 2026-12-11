<?

//구구단 출력 프로그램
// 제작일 : 1999년 12월 28일


function htmlheader() {
    echo "<html>
		<head>
		<title>구구단 출력 푸로그램</title>
		</head>
		<body bgcolor='white' text='black' link='blue' vllink='purple' alink='red'
topmargin='10' leftmargin='15' marginwidth='0' marginheght='0'>";
} //end of function htmlheader()

function htmlfooter() {
    echo "</body>
	</html>";
} //end of function htmlfooter()

function inputform() {
    echo "<form method='post' action='kuku.php3'>
	<input type='text' name='dan' size='2'>단 <p>
	<input type='submit' name='sel' value='OK'>";
} //end of function inputform()

function display($dan) {
    echo $dan . "단" . "<p>";
    for ( $i=1; $i<=9; $i++) {
	echo $dan . "X" . $i . "=" . ($dan*$i) . "<br>";
    } //end of for routine
    
} //end of function display()
    
    if ( !$sel ) {
	htmlheader();
	inputform();
	htmlfooter();
    }else{
	htmlheader();
	display($dan);
	htmlfooter();
    }
    
    ?>
