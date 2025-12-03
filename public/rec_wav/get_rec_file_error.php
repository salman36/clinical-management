<?php 
if(!function_exists("remoteFileExists")){
    function remoteFileExists($url) {
        $curl = curl_init($url);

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

        return $ret;
    }
}

//echo $rec_path;
//echo "<br><br>";
//Getting the IP from where the recording are fetching
$getIP =   substr( $rec_path , 7 , 12 );
//Getting the recording filename
$getFileInfo = pathinfo($rec_path);
$getFileName = $getFileInfo["basename"];

//Getting the date value from the filename ; this is comming in the recording filename.

$getFileNameVals = explode("-" , $getFileName );

$totalCount =  count($getFileNameVals) - 1;
$getFileName = $getFileNameVals[$totalCount];

$getFileNameVals = explode("." , $getFileName);
$getCallDate = $getFileNameVals[0];

//echo date("Y-m-d H:i:s" , $getCallDate);
//echo "<br>";

$getCurrentDate = date("U");

//Getting the date difference ; call date time and current date time.
$dateDiff = $getCurrentDate - $getCallDate;

//Standard recording sync time is 12 hours (43200 in sec)

$standardSyncTime = 43200;

//Check is the recording file exist or not return 0 in case of not exist ; return 1 in case of exist.
$isFileExist = remoteFileExists($rec_path);

//check if the recording file not found on the central server and date difference less than 12 hours (recording sync time) then throw error and exit.
//check if the recording file not found on the central server and date difference grater than 12 hours (recording sync time) then throw error and exit.

$flag = 0;

if( $dateDiff <= $standardSyncTime  &&  !$isFileExist )
{
	$flag = 1;
?>
	<table width="450" border="0" cellspacing="0" cellpadding="0" align="center">
	  <tr>
		<td  style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:bold; color:#FF0000;" align="center" bgcolor="#EFEFEF">
			Recordings sync is in progress. <br><br> Please try again later!
		</td>
	  </tr>
	</table>
<?php  
} 
elseif( $dateDiff > $standardSyncTime  &&  !$isFileExist  ) 
{ 
	$flag = 1;
?>
	<table width="450" border="0" cellspacing="0" cellpadding="0" align="center">
	  <tr>
		<td  style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:bold; color:#FF0000;" align="center" bgcolor="#EFEFEF">
			Recording file not found. <br /> Please contact support!
		</td>
	  </tr>
	</table>
<?php  } 
	if( $flag )  
	{
		exit;
	}
?>