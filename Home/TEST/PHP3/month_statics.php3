<?
   
   if ( $year == "" && $mon == "" ) {
      $cur_year = date('Y');
      $cur_mon = date('m');
   } else {
      $cur_year = $year;
      $cur_mon = $mon;
   } 
   
   $CodeArray = array (
                "1" => array (
                       "1" => "click",
                       "2" => "THEGOOD 클릭" ),
                "2" => array (
                       "1" => "shop",
                       "2" => "THEGOOD 쇼핑" ),
                "3" => array (
                       "1" => "auction",
                       "2" => "THEGOOD 경매" ),
                "4" => array (
                       "1" => "event",
                       "2" => "THEGOOD 테마 이벤트" ),
                "5" => array (
                       "1" => "register",
                       "2" => "THEGOOD 회원등록" ),
                "6" => array (
                       "1" => "online",
                       "2" => "THEGOOD 온라인")
                );  
?>

