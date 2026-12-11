<?

require "board_config/$db/config.php3";
require "pn_function.php3";
require "head_tail.php3";
require "error_table.php3";
$user_ip="$REMOTE_ADDR";

$admin_lock_path="board_config/$db/pass.lock";
if (!is_file($admin_lock_path)) {
  echo "<META http-equiv='REFRESH' content='0; URL=admin_home.php3?db=$db'>";
  exit;
}

head($db,$user_ip);
//  arti_list();
  echo"


</tr></table>

  ";
echo "</td></tr></table>";
tail($db);
?>