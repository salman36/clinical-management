<?php
require_once("/data/dialer_scripts/sys_config.php");
$masterDb = mysqli_connect($MASTER_DB_HOST, $MASTER_DB_USER, $MASTER_DB_PASSWORD,$MASTER_DB_NAME) or die(mysqli_connect_error());

$skill = $_REQUEST["skill"];
$sql = "SELECT
                cli.client_name,
                camp.campaign_name
        FROM
                ccm_campaigns que
        INNER JOIN client_campaigns camp ON camp.Id = que.client_campaign_id
        INNER JOIN ccm_clients cli ON cli.Id = camp.client_id
        WHERE
        que.`name` = '$skill'";

$result = mysqli_query($masterDb, $sql);
$row = mysqli_fetch_assoc($result);
mysqli_close($masterDb);

$rec_serv = $MASTER_RECORDING_SERVER_IP;
$client = $row['client_name'];//$_REQUEST["client"];
$campaign = $row['campaign_name'];//$_REQUEST["campaign"];
$type = strtolower($_REQUEST["type"]);
$agent = $_REQUEST["agent"];
$caller_id = $_REQUEST["caller_id"];
$call_id = $_REQUEST["call_id"];

$month = date("m-Y",$call_id);
$dateA = date("d-m-Y",$call_id);
$dateB = date("d-m-y",$call_id);
$fileName = "$client-$skill-$agent-$caller_id-$dateB-$call_id.gsm";
if(strtolower($type) == 'manual'){
    $type = 'outbound';
    $fileName = "$agent-$caller_id-$call_id.gsm";
}
$rec_path = "http://$rec_serv/realtime/$client/$campaign/$skill/$type/$month/$dateA/$fileName";
include_once("get_rec_file_error.php"); ?>

<body oncontextmenu="return false;">
<audio  style="width: 100%" controls controlsList="nodownload">
    <source src="get_recording.php?rec_path=<?php echo urlencode($rec_path); ?>" type="audio/wav">
</audio>

