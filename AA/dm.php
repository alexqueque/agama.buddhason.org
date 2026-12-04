<?
ini_set('display_errors', 0);
$keyword = $_GET['keyword'];
if($keyword ==""){$keyword=1.1;}
$key = str_replace(".", "品", $keyword);
$key = "增壹阿含".$key."經";
$i ="000";
$path = "ax.txt";
if(file_exists ($path) == false){echo "<center>抱歉！資料庫正更新中，請5分鐘後再使用。<br><br><br><br><br><br><br><br><br><br><br><br><br><br>"; exit;}
$file=fopen($path, "r");
for($j=0;$j<473;$j++)
{
	$buffer=fgets($file,2048);
	if($a = strstr($buffer,$key)!=false)
	{$i = mb_substr($buffer, 0, 3, "utf8");}
}
fclose($file);
$p = "AA".$i.".htm";

echo "<script>";
echo "  location.replace(\"$p\");";
echo "</script>";
?>
