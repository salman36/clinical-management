<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Http\Controllers;

use DB;
use App\Models\RecordingTempFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\AesCipher;

/**
 * Description of RecordingController
 *
 * @author waqas.badar
 */
class RecordingController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    function random_str($length, $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ')
    {
        $pieces = [];
        $max = mb_strlen($keyspace, '8bit') - 1;
        for ($i = 0; $i < $length; ++$i)
        {
            $pieces [] = $keyspace[random_int(0, $max)];
        }
        return implode('', $pieces);
    }

    public function getRecSrc(Request $request)
    {
        $MASTER_RECORDING_SERVER_IP = "10.20.63.231";

        if (file_exists('/data/dialer_scripts/sys_config.php'))
        {
            include_once '/data/dialer_scripts/sys_config.php';
        }

        //$MASTER_RECORDING_SERVER_IP = "10.111.5.169";
        //include_once '/data/dialer_scripts/sys_config.php';
        $skill = $request->get('skill');

        $sql = "SELECT
			que.campaign_id,
                        cli.client_name,
                        camp.campaign_name
                FROM
                        ccm.ccm_campaigns que
                INNER JOIN ccm.client_campaigns camp ON camp.Id = que.client_campaign_id
                INNER JOIN ccm.ccm_clients cli ON cli.Id = camp.client_id
                WHERE
                que.`name` = ?";
        $result = DB::select($sql, [$skill]);
        $row = array_pop($result);
        $row = json_decode(json_encode($row), true);

        $rec_serv = $MASTER_RECORDING_SERVER_IP;
        $client = $row['client_name']; //$_REQUEST["client"];
        $campaign = $row['campaign_name']; //$_REQUEST["campaign"];
        $campaign_id = $row['campaign_id'];
        $type = strtolower($request->get("type"));
        $agent = $request->get("agent");
        $caller_id = $request->get("caller_id");
        $call_id = $request->get("call_id");
        $manual_id = $request->get("manual_id");

        $month = date("m-Y", $call_id);
        $dateA = date("d-m-Y", $call_id);
        $dateB = date("d-m-y", $call_id);
        $fileName = "$client-$skill-$agent-$caller_id-$dateB-$call_id.mp3";

        if (strtolower($type) == 'manual')
        {
            $type = 'outbound';
            $fileName = "$agent-$caller_id-$call_id.mp3";
            if (!empty($manual_id))
            {
                $fileName = "{$agent}-{$manual_id}_{$caller_id}_{$campaign_id}-{$call_id}.mp3";
            }
        }


        $params = ["time" => time(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'remote_ip' => $_SERVER['REMOTE_ADDR'],
            'file_path' => "/recordings/web-LHE/Audio/$client/$campaign/$skill/$type/$month/$dateA/$fileName"
        ];

        $rec_serv = 'rec1.psca.gop.pk';

        //getting file from recording server
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://$rec_serv/get_recordings2/get_file.php?msg=" . urlencode(AesCipher::encrypt(json_encode($params))));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        //curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $rawAudioData = curl_exec($ch);
        curl_close($ch);

        //saving file in temp for processing
        $tempFileName = $this->random_str(16) . "_" . microtime(true);
        //$tmpFilePath = storage_path() . "/rec_1/" . $tempFileName;
        $curDate = date("Y-m-d");
        $tmpFilePath = storage_path() . "/recordings/" . $curDate;
        $user = Auth::user();

        if (!file_exists($tmpFilePath))
        {
            mkdir($tmpFilePath);
        }

        $tmpFilePath .= "/rec_" . $user->id;

        if (!file_exists($tmpFilePath))
        {
            mkdir($tmpFilePath);
        }

        $tmpFilePath .= "/" . $tempFileName;

        file_put_contents($tmpFilePath . ".mp3", $rawAudioData);
        //shell_exec("chmod 755 " . $tmpFilePath . ".mp3");
        //converting to mp4
        $x = shell_exec("ffmpeg -i " . $tmpFilePath . ".mp3 " . $tmpFilePath . ".mp4");

        //echo "ffmpeg -i " . $tmpFilePath . ".mp3 " . $tmpFilePath . ".mp4";exit;
        //generating DRM.xml file
        $encPass = $this->random_str(32, "123456789");

        $drmXml = '<?xml version="1.0" encoding="UTF-8" ?>
                        <GPACDRM type="CENC AES-CTR">
                        <DRMInfo type="pssh" version="1">
                          <BS ID128="1077efecc0b24d02ace33c1e52e2fb4b"/>
                          <BS bits="32" value="1"/>
                          <BS ID128="43215678123412341234123412341234"/>
                        </DRMInfo>

                        <CrypTrack trackID="1" IsEncrypted="1" IV_size="8" first_IV="0x22ee7d4745d3a26a" saiSavedBox="senc">
                          <key KID="0x43215678123412341234123412341234" value="0x' . $encPass . '"/>
                        </CrypTrack>
                        </GPACDRM>';
        file_put_contents($tmpFilePath . ".xml", $drmXml);

        //encrypting file
        shell_exec("MP4Box -crypt " . $tmpFilePath . ".xml " . $tmpFilePath . ".mp4 -out " . $tmpFilePath . "_enc.mp4");

        //making dash      
        $dashDir = "recording_stream/" . $curDate;

        if (!file_exists($dashDir))
        {
            mkdir($dashDir);
        }

        $dashDir .= "/rec_" . $user->id;

        if (!file_exists($dashDir))
        {
            mkdir($dashDir);
        }

        //shell_exec('rm -rf out');
        shell_exec('MP4Box -dash 6000 -segment-name "' . $dashDir . '/seg-%s" -url-template -bs-switching no -out ' . $tempFileName . '.mpd -rap ' . $tmpFilePath . '_enc.mp4');


        //now cleaning 
        unlink($tmpFilePath . ".mp3");
        unlink($tmpFilePath . ".mp4");
        unlink($tmpFilePath . ".xml");
        unlink($tmpFilePath . "_enc.mp4");
        /*            shell_exec("rm -f " . $tmpFilePath . ".mp3");
          shell_exec("rm -f " . $tmpFilePath . ".mp4");
          shell_exec("rm -f " . $tmpFilePath . ".xml");
          shell_exec("rm -f " . $tmpFilePath . "_enc.mp4");
         */
        $id = RecordingTempFiles::insertGetId([
                    'mpd_file_path' => public_path() . "/" . $tempFileName . '.mpd',
                    "created_at" => date("Y-m-d H:i:s"),
                    "updated_at" => date("Y-m-d H:i:s"),
                    "user_id" => $user->id,
                    "mpd_file_deleted" => "N",
                    "skill" => $skill,
                    "type" => $type,
                    'agent' => $agent,
                    'caller_id' => $caller_id,
                    'call_id' => $call_id,
                    'enc_pass' => $encPass,
                    'rec_file_name' => "/recordings/web-LHE/Audio/$client/$campaign/$skill/$type/$month/$dateA/$fileName"
        ]);

        //Session::put('rec_file_key', $encPass);
        //$request->session()->set('rec_file_key', $encPass);

        return ["manifest_url" => url("/") . '/' . $tempFileName . '.mpd', 'id' => $id];
        //return "https://$rec_serv/get_recordings/get_file.php?msg=" . urlencode(AesCipher::encrypt(json_encode($params)));
    }

    public function laUrl(Request $request)
    {
        header("Expires: Mon, 20 Dec 1998 01:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-cache, must-revalidate");
        header("Pragma: no-cache");

        if ($_SERVER['REQUEST_METHOD'] == "OPTIONS")
        {
            header("Content-Length: 0");
            header("Expires: -1");
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        $json = json_decode($request->getContent());
        $kidb = $json->{"kids"}[0]; // base64 format
        $kid = bin2hex(base64_decode($kidb, true)); // hex format

        $id = $request->get('id');
        $fileRec = RecordingTempFiles::find($id);

        $keys = array(
            "43215678123412341234123412341234" => $fileRec->enc_pass
        );

        $key = base64_encode(hex2bin($keys[$kid]));
        $key = str_replace("=", "", $key);

        $data = "{\"keys\": [{\"k\": \$key, \"kty\": \"oct\", \"kid\": \$kid }], \"type\": \"temporary\"}";
        $data = str_replace("\$key", "\"" . $key . "\"", $data);
        $data = str_replace("\$kid", "\"" . $kidb . "\"", $data);

        return $data;
    }

    public function playRecording(Request $request)
    {
        $skill = $request->get('skill');
        $type = strtolower($request->get("type"));
        $agent = $request->get("agent");
        $call_id = $request->get("call_id");
        $caller_id = $request->get("caller_id");
        $manual_id = $request->get("manual_id");

        return view('recording.play_recroding', compact('type', 'agent', 'caller_id', 'call_id', 'skill', 'manual_id'));
    }

}
