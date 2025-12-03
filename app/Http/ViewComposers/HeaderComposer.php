<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Models\Notification;

class HeaderComposer
{
    public function __construct()
    {
    }
    
    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        
//        $user_districts             = getUserDistricts('ids_arr');
//
//        $now                        = time();
//
//        // get all notifications
//        $notifications              = Notification::whereIn("district_id", $user_districts)
//                                        ->whereRaw("time_id BETWEEN ({$now} - 86400) AND {$now}")
//                                        ->whereRaw("notification_type IN ('Merge-Case','Re-Open','Add-Info')")
//                                        ->orderBy('time_id', 'DESC')
//                                        ->limit(100)->get();
//
//        $notifications_counts       = Notification::selectRaw("SUM( IF( (time_id >= ({$now} - 86400) AND time_id <= {$now} ) ,1 ,0)) as total_notifs_count,
//	                                                           SUM( IF( (time_id >= ({$now} - 600) AND time_id <= {$now} ) ,1 ,0)) as recent_notifs_count")
//                                        ->whereIn("district_id", $user_districts)
//                                        ->whereRaw("time_id BETWEEN ({$now} - 86400) AND {$now}")
//                                        ->whereRaw("notification_type IN ('Merge-Case','Re-Open','Add-Info')")
//                                        ->first();
//
//        $case_types                 = [
//                                        'Add-Info'      => 'Info added',
//                                        'Merge-Case'    => 'Associated',
//                                        'Re-Open'       => 'Re-Open'
//                                      ];

        // passing the all notifications to the header file upon opening of every page
//         $view->with('notifications', $notifications)->with('notifications_counts', $notifications_counts)->with('case_types', $case_types);
    }
}