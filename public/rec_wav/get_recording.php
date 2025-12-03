<?PHP
$rec_path = $_REQUEST["rec_path"];
$rec_path = substr($rec_path, 0, -3) . "mp3";

$curl = curl_init($rec_path);
//don't fetch the actual page, you only want to check the connection is ok
curl_setopt($curl, CURLOPT_NOBODY, true);
//do request
$result = curl_exec($curl);
$ret = 0;
//if request did not fail
if ($result !== false) {
    //if request was ok, check response code
    $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    if ($statusCode == 200 ) {
        $ret = 1;
    }
}
curl_close($curl);
if(empty($ret))
    $rec_path = substr($rec_path, 0, -3) . "gsm";

include_once("get_rec_file_error.php");

$date = date('Y-m-d');
$path = "/var/www/html/rec_wav/$date/";

if( ! is_dir($path) )
{
   if( ! mkdir($path, 0777, true) )
   {
       echo "Permission denied"; exit;
   }
}

if(trim($rec_path)!="")
{
    $pi = pathinfo($rec_path);
    $filename = $pi['basename'];
    $filename_mp3 = substr($filename, 0, -3) . "mp3";
    if(! file_exists($path . $filename_mp3)){
	$fp = fopen ($path . $filename, 'w+');

        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: audio/wav");

        if(strpos($rec_path, "http:") !== False)
        {
            $ch = curl_init($rec_path);
        }
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 50);
        //give curl the file pointer so that it can write to it
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_exec($ch);
        curl_close($ch);
	
        $source = $path.$filename;
        $dest   = $path.$filename_mp3;
        $command =  "/usr/local/bin/sox  $source $dest";
        shell_exec($command);
    }
}
else
{
    echo "Invalid Request";
    exit;
}


$file_path = "http://".$_SERVER['HTTP_HOST']."/rec_wav/{$date}/$filename_mp3";
header("Content-Length: " . filesize("/var/www/html/rec_wav/$date/" . $filename_mp3) );
echo file_get_contents( "/var/www/html/rec_wav/$date/" . $filename_mp3);
shell_exec("rm -f /var/www/html/rec_wav/$date/" . $filename_mp3);
?>
