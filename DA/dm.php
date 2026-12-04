<?
ini_set('display_errors', 0);
$keyword = $_GET['keyword'];
$i= floor ($keyword);
if($i<1){$i=1;}
if($i>30){$i=30;}
if($i<10){$p = "DA0".$i.".htm";}
if($i>9 and $i<100){$p = "DA".$i.".htm";}
echo "<script>";
echo "  location.replace(\"$p\");";
echo "</script>";
?>
