<? 

####### 주소 #######
$from = "\"곽노태\" <knt@earthlove.co.kr>";

####### 제목 만들기 ########
//$subject = $company." 견적 의뢰(".$div.")";

####### 본문 만들기 ########
//$content = "$my_name\r\n\r\n".$content;

$headers .= "From: $from\r\n"; 
$headers .= "X-Mailer: PHP WORLD\r\n"; 

// 첨부할 파일이 있는지 없는지 체크한다...... 
if ($upfile && $upfile_size) 
{ 
// 파일 함수를 이용하여 첨부할 파일의 내용을 $file에 저장한다. 
        $filename=basename($upfile_name); 
        $result=fopen($upfile,"r"); 
        $file=fread($result,$upfile_size); 
        fclose($result); 
// 파일 타입을 정의해준다. 
        $upfile_type = "application/octet-stream"; 

        $boundary = "--------" . uniqid("part"); 
        $headers .= "MIME-Version: 1.0\r\n"; 
        $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\""; 
// 메세지 부분 
        $body .= "This is a multi-part message in MIME format.\r\n\r\n"; 
        $body .= "--$boundary\r\n"; 
        $body .= "Content-Type: text/html; charset=euc-kr\r\n"; 
        $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n"; 
        $body .= nl2br(stripslashes($content)) . "\r\n\r\n"; 
        $body .= nl2br(stripslashes($phpworld)) . "\r\n\r\n"; 
        $body .= "--$boundary\r\n"; 
// 파일 부분 
        $body .= "Content-Type: $upfile_type; name=\"$filename\"\r\n"; 
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n"; 
        $body .= ereg_replace("(.{80})","\\1\r\n",base64_encode($file)); 
} 
else 
{ 
// 첨부된 파일이 없을때..... 
        $body = stripslashes($content)."\r\n\r\n"; 
} 

mail($to,$subject,$body,$headers); 
echo " 
<HTML> 
<HEAD> 
<SCRIPT LANGUAGE='javascript'> 
function cc() 
{ 
        setTimeout('window.close()',3000); 
} 
</SCRIPT> 
</HEAD> 
<BODY onload='cc();' bgcolor=eeeeee> 
<TABLE WIDTH=100%> 
<TR> 
        <TD HEIGHT=280 VALIGN=MIDDLE ALIGN=CENTER><FONT SIZE=2 COLOR=BLUE>메일을 발송하였습니다.</FONT></TD>
</TR> 
</TABLE> 
</BODY> 
</HTML>"; 
?> 


