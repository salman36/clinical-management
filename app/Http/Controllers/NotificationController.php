<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Notification;


class NotificationController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getNotifictions()
    {
        $html             = "";
        $html_sos         = "";
        $is_add_info_case = false;
        
        $user_districts   = getUserDistricts('ids_arr');
    
        $now              = time();
    
        $case_types       = [
            'Add-Info'    => 'Info added',
            'Merge-Case'  => 'Associated',
            'Re-Open'     => 'Re-Open'
        ];
    
        // get all notifications
        $notifications              = Notification::whereIn("district_id", $user_districts)
                                    ->whereRaw("time_id BETWEEN ({$now} - 7200) AND {$now}")
                                    ->whereRaw("notification_type IN ('Merge-Case','Re-Open','Add-Info','SOS')")
                                    ->orderBy('time_id', 'DESC')
                                    ->get();
    
    
        $notifications_counts       = Notification::selectRaw("SUM( IF( (time_id >= ({$now} - 86400) AND time_id <= {$now}) AND (notification_type IN ('Merge-Case','Re-Open','Add-Info')), 1 ,0)) as total_notifs_count,
	                                                           SUM( IF( (time_id >= ({$now} - 600) AND time_id <= {$now}) AND (notification_type IN ('Merge-Case','Re-Open','Add-Info')), 1 ,0)) as recent_notifs_count,
	                                                           SUM( IF( (time_id >= ({$now} - 86400) AND time_id <= {$now}) AND (notification_type IN ('SOS')), 1 ,0)) as total_sos_notifs_count,
	                                                           SUM( IF( (time_id >= ({$now} - 600) AND time_id <= {$now}) AND (notification_type IN ('SOS')), 1 ,0)) as recent_sos_notifs_count")
                                    ->whereIn("district_id", $user_districts)
                                    ->whereRaw("time_id BETWEEN ({$now} - 7200) AND {$now}")
                                    ->whereRaw("notification_type IN ('Merge-Case','Re-Open','Add-Info','SOS')")
                                    ->first();
        
        $html       .= '<table>';
        $html       .= '<tbody>';
    
        $html_sos   .= '<table>';
        $html_sos   .= '<tbody>';
    
        foreach($notifications as $key => $notification)
        {
            if( in_array($notification->notification_type, array('Merge-Case','Re-Open','Add-Info')) )
            {
                $html .= "<tr class=notif-row>";
    
                $html .= "<td>";
                $html .= "<a href =" . url("case_report/detail/{$notification->lead_id}") . " target ='_blank' ". (($notification->time_id >= ( time() - 600) && $notification->time_id <= time()) ? "class='notif-text notif-recent'" : "class='notif-text'") .">";
                $html .= "{$notification->case_number}";
                $html .= "</a>";
                $html .= "</td>";
    
    
                $html .= "<td>";
                $html .= "<a href =" . url("case_report/detail/{$notification->lead_id}") . " target ='_blank' ". (($notification->time_id >= ( time() - 600) && $notification->time_id <= time()) ? "class='notif-type notif-recent'" : "class='notif-type'") .">";
                $html .= "{$case_types[$notification->notification_type]}";
                $html .= "</a>";
                $html .= "</td>";
    
                $html .= "</tr>";
                
                // when a new add-info case is added, ringer should ring if it is created within 30 secs
                if($notification->notification_type == 'Add-Info' && ( $notification->time_id >= ( time() - 30) && $notification->time_id <= time()) )
                {
                    $is_add_info_case = true;
                }
                
            }
            elseif($notification->notification_type == "SOS")
            {
                $html_sos .= "<tr class=sos-notif-row>";
    
                $html_sos .= "<td>";
                $html_sos .= "<a href =" . url("case_report/detail/{$notification->lead_id}") . " target ='_blank' ". (($notification->time_id >= ( time() - 600) && $notification->time_id <= time()) ? "class='sos-notif-text notif-recent'" : "class='sos-notif-text'") .">";
                $html_sos .= "{$notification->case_number}";
                $html_sos .= "</a>";
                $html_sos .= "</td>";
    
    
                $html_sos .= "<td>";
                $html_sos .= "<a href =" . url("case_report/detail/{$notification->lead_id}") . " target ='_blank' ". (($notification->time_id >= ( time() - 600) && $notification->time_id <= time()) ? "class='sos-notif-type notif-recent'" : "class='sos-notif-type'") .">";
                $html_sos .= "{$notification->source}";
                $html_sos .= "</a>";
                $html_sos .= "</td>";
    
                $html_sos .= "</tr>";
    
            }
            
        }
    
        $html       .= '</tbody>';
        $html       .= '</table>';
    
        $html_sos   .= '</tbody>';
        $html_sos   .= '</table>';
    
        $data['html']                       = empty($html)      ? null : $html;
        $data['html_sos']                   = empty($html_sos)  ? null : $html_sos;
        
        $data['total_notifs_count']         = empty($notifications_counts->total_notifs_count) ? 0 : $notifications_counts->total_notifs_count;
        $data['recent_notifs_count']        = empty($notifications_counts->recent_notifs_count) ? 0 : $notifications_counts->recent_notifs_count;
        
        $data['total_notifs_count_sos']     = empty($notifications_counts->total_sos_notifs_count) ? 0 : $notifications_counts->total_sos_notifs_count;
        $data['recent_notifs_count_sos']    = empty($notifications_counts->recent_sos_notifs_count) ? 0 : $notifications_counts->recent_sos_notifs_count;
        
        $data['is_add_info_case']           = $is_add_info_case;
        
        return $data;
    }
}
