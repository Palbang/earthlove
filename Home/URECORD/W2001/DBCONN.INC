<?
        $sock = mysql_connect("localhost","sangjun","");
        if (!$sock) {
                echo("Unable to connect to SQL server");
		exit;
        }

        $status = mysql_select_db("urecord",$sock);
        if (!$status) {
                echo("Unable to select database");
		exit;
        }
?>
