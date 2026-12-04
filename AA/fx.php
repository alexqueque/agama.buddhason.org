<?
ini_set('display_errors', 0);
$keyword = $_GET['keyword'];
$i= floor ($keyword);
if($i<0){$i=0;}
if($i>472){$i=472;}
if($i<10){$p = "AA00".$i.".htm";}
if($i>9 and $i<100){$p = "AA0".$i.".htm";}
if($i>99 and $i<1000){$p = "AA".$i.".htm";}
echo "<script>";
echo "  location.replace(\"$p\");";
echo "</script>";
?>
