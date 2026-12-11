<?

if (!$receiver){
    echo("
	    <script>
	    window.alert('받는이의 주소가 없습니다. 다시 입력하세요')
	    history.go(-1)
	    </script>
	    ");
	exit;
}
if (!$topic){
    echo("
	    <script>
	    window.alert('메일 제목이 없습니다. 다시 입력하세요')
	    history.go(-1)
	    </script>
	    ");
	exit;
}
if (!$conten){
    echo("
	    <script>
	    window.alert('메일 내용이 없습니다. 다시 입력하세요')
	    history.go(-1)
	    </script>
	    ");
	exit;

}
$result=mail($receiver,$topic, $conten);

if ($result){
    echo "<br><br><center><b>";
    echo "메일이 성공적으로 전송되었습니다<p>";
    echo "받느이 : $receiver<br>";
    echo "메일제목 : $topic";
    echo "</b></center>";
}
else{
    echo("<script>
	    window.alert('메일전송에 실패햇습니다. 다시 시도하세요')
	    history.go(-1)
	    </script>
	    ");
	exit;
}

?>
	
