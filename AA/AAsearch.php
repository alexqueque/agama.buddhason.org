<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>搜尋增壹阿含經南北傳對讀</title>
</head>

<body bgcolor="#EDFFE1" link="#54547E" vlink="#005B00" alink="#FF7777">
<style="font-family:Tahoma, Arial Narrow, 標楷體, SimSun">
<center>
<table border="0" cellpadding="0" cellspacing="0" width="98%">
    <tr><td><div align="center">
<center>
 <table border="0" cellpadding="0" cellspacing="0" width="800">
    <tr>
    <td><div align="center">　　<a href="../index.htm"><img border="0" width="100%" src="title0.jpg" alt="增壹阿含經南北傳對讀/莊春江編譯"></a>
  </div></td>
  </tr>
   <tr>
     <td><div align="center">
   <form name="search_form" action="AAsearch.php">
       <input type="text" name="keyword" style="font-size: 16pt; color: #54547E"  size="20">
       <input type="submit" name="button1" value="本書內容檢索" style="font-size: 16pt; background-color: #EDFFE1; color: #003AE8">
   </form></div></td>
    </tr>
  </table>
<center>
<table border="0" cellpadding="0" cellspacing="0" width="700">
    <tr>
    <td><div align="left">
   <form name="search_form" action="dm.php"><span style="font-size: 20pt; color: #525000">
       　經號：大正本
       <input type="text" name="keyword" style="font-size: 16pt; color: #525000" size="1">(x.y=x品y經)
       <input type="submit" name="button1" value="進入" style="font-size: 14pt; background-color: #EDFFE1; color: #003AE8"> 
  </form></td>
    <td><div align="left">
   <form name="search_form" action="fx.php"><span style="font-size: 20pt; color: #525000">
       佛光本
    <input type="text" name="keyword" style="font-size: 16pt; color:"#525000"  size="1">
       <input type="submit" name="button1" value="進入" style="font-size: 14pt; background-color: #EDFFE1; color: #003AE8"> 
  </form></td>
 </tr>
</table>

<center>
  <table border="0" cellpadding="0" cellspacing="1" width="95%">
   <tr>
     <td width="100%">
<p style="line-height: 150%; margin-left: 20; margin-right: 10; font-size: 20pt;  color: #006A00; font-family:Tahoma">
您所查詢的「<font color="#CC330">

<?
ini_set('display_errors', 0);
$keyword = $_GET['keyword'];
$keywordlen =mb_strlen($keyword, "utf8");
if($keywordlen < 1)
{
?>
<script lanuage="javascript">
window.location="leww.htm";
</script>
<?
exit;
}
echo $keyword;
?>
<font color="#006A00">」相關內容：
<?
$SutraNo=473;
$FoundNo=0;
$done=0;
$remain=0;
$RunEnd = 30;
for ($i=0; $i<$SutraNo; $i++)
{ 
	if($i<10){$path = "AA00".$i.".htm";}
	if($i>9 and $i<100){$path = "AA0".$i.".htm";}
	if($i>99 and $i<1000){$path = "AA".$i.".htm";}
	$file=fopen($path,"r");
	$buffer = file_get_contents($path);
	fclose($file);
	$buffer = strip_tags($buffer);
	if($a = strstr($buffer,$keyword)!=false){$FoundNo = $FoundNo+1;}
}
if($FoundNo==0){echo "查詢不到。<br><br><br><br><br><br><br><br><br><br><br><br><br><br>";exit;}
else{echo "(共有".$FoundNo."個經有)<br>";}

$file1=fopen("ax.txt","r");
for ($i=0; $i<$SutraNo; $i++)
{ 
	$name=fgetss($file1);
	$namelen =mb_strlen($name, "utf8");
	$namelen =$namelen-5;
	$name = mb_substr($name, 3, $namelen, "utf8");
	if($i<10){$path = "AA00".$i.".htm";}
	if($i>9 and $i<100){$path = "AA0".$i.".htm";}
	if($i>99 and $i<1000){$path = "AA".$i.".htm";}
	$file=fopen($path,"r");
	$buffer = file_get_contents($path);
	fclose($file);
	$buffer = strip_tags($buffer);
	if ($a=strstr($buffer,$keyword)!=false)
	{
	$count = 0;
	$show = "";
	while ($a=strstr($buffer,$keyword)!=false)
		{
	$bufferlen = mb_strlen($buffer, "utf8");
	$c = strstr($buffer,$keyword);
	$clen = mb_strlen($c, "utf8");
	$count = $count+1;
	$tlen = $bufferlen-$clen; 
	$t = mb_substr($buffer, 0, $tlen, "utf8");
	$c1len = $keywordlen+15;
	$c1 = mb_substr($c, 0, $c1len, "utf8");
	$t1 = mb_substr($t, -3, 3, "utf8");
	$buffer = mb_substr($c, $keywordlen, $clen, "utf8");
	$s =$count.")…".$t1.$c1."…";
	$show = $show.$s;
		}
	$change = "<font color=#CC330>".$keyword."</font>";
	$show = str_replace($keyword, $change, $show);
	$keywordT = str_replace(" ", "♀", $keyword);
	$keyword1="str=".$keywordT."&path=".$path;
	$linkdata="AAsearch1.php?".$keyword1;
	$link="(<a href=".$linkdata.">詳細內容</a>)<br>";
	echo "<br>".$name."/".$i."經(".$count."筆)：<br>".$show."<br>".$link;
	$done=$done+1;
	$remain=$FoundNo-$done;
	if($done==$RunEnd){$i=$SutraNo;}
	}
}
fclose($file1);
if($remain>0)
{
	$linkdata="AAsearch2.php?"."str=".$keywordT."&fn=".$FoundNo."&done=".$done;
	$link="<br>……<a href=".$linkdata.">看下面".$remain."筆</a>……<br><br>";
	echo $link;
}
else
{echo "------------------------------------#<br>";}
if($FoundNo<8){$n=8-$FoundNo;for($i=1;$i<$n;$i++){echo "<br>";}}
?>
</tr>
</table>
</center>
</tr>
</table>
</center>
</body>
</html>