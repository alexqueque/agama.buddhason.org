<?
ini_set('display_errors', 0);
$keyword = $_GET['keyword'];
$i= floor ($keyword);
if($i<1){$i=1;}
if($i>222){$i=222;}
if($i<10){$p = "MA00".$i.".htm";}
if($i>9 and $i<100){$p = "MA0".$i.".htm";}
if($i>99 and $i<1000){$p = "MA".$i.".htm";}
echo "<script>";
echo "  location.replace(\"$p\");";
echo "</script>";
?>
