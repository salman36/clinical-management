<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Http\Controllers;

use DB;
use Auth;
use Illuminate\Http\Request;
use App\Models\User;

/**
 * Description of ChatController
 *
 * @author mwbadar
 */
class ChatController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * 
     * @param Request $request
     * @return string
     */
    public function saveGroupChat(Request $request)
    {
        if ($request->get('secret_chat') &&
                $request->get('secret_chat') === config("custom.chat_api_secret"))
        {
            DB::table('chats.group_chat_history')
                    ->insert(
                            [
                                'user_id' => $request->get('user_id'),
                                'department_id' => $request->get('department_id'),
                                'send_at' => date("Y-m-d H:i:s"),
                                'group_id' => $request->get('group_id'),
                                'message' => $request->get('message'),
                                'level' => $request->get('level'),
            ]);
            return "inserted";
        }

        return "negative ";
    }

    /**
     * 
     * @param Request $request
     */
    public function getGroupChat(Request $request)
    {
        $user = Auth::user();
        $groupId = $request->get('group_id');
        $ret = [];

        $sql = "SELECT      *"
                . " FROM   ("
                . "         SELECT      *"
                . "             FROM    chats.group_chat_history"
                . "             WHERE   group_id = ? "
                . "             ORDER BY send_at desc"
                . "             LIMIT 10"
                . "         ) a"
                . " ORDER BY send_at asc";
        $rows = DB::select($sql, [$groupId]);
        
        foreach($rows as $row)
        {
            $info = $this->chatUserInfo($row->user_id, $row->department_id, $row->level);
           
            $row->name = $info['name'];
            $ret[] = $row;
        }
        
        return $ret;
    }

    /**
     * 
     * @param Request $request
     * @return string
     */
    public function saveChat(Request $request)
    {
        if ($request->get('secret_save_chat') &&
                $request->get('secret_save_chat') === config("custom.chat_api_secret"))
        {
            DB::table('chats.chat_history')
                    ->insert(
                            [
                                'from_user_id' => $request->get('from_user_id'),
                                'to_user_id' => $request->get('to_user_id'),
                                'message' => $request->get('message'),
                                'message_type' => $request->get('message_type'), //either file or text
                                'created_at' => date("Y-m-d H:i:s"),
                                'updated_at' => date("Y-m-d H:i:s"),
                                'from_department_id' => $request->get('from_department_id'),
                                'to_department_id' => $request->get('to_department_id'),
                                'from_level' => $request->get('from_level'),
                                'to_level' => $request->get('to_level'),
                                'session_id' => $request->get('session_id'),
            ]);
            return "inserted";
        }

        return "negative ";
    }

    /**
     * 
     * @param Request $request
     * @param type $groupId
     * @return type
     */
    public function getGroupMembers(Request $request, $groupId)
    {
        if ($request->get('secret_chat') &&
                $request->get('secret_chat') === config("custom.chat_api_secret"))
        {
            return DB::table('chats.group_members')
                            ->where('group_id', $groupId)
                            ->get();
        }
        return "negative";
    }

    /**
     * 
     * @param Request $request
     * @return string
     */
    public function getGroup(Request $request)
    {
        $user = Auth::user();
        $groups = [];
        $groupId = $request->get("group_id", 0);


        //getting those groups 
        $sql = "SELECT      *   
                    FROM    chats.groups
                    WHERE   id IN (
                                SELECT      group_id
                                    FROM    chats.group_members
                                    WHERE   user_id = " . $user->id . " and department_id = " . $user->department_id . ")"
                . "ORDER BY name";

        //if in monitoring
        if ($groupId > 0)
        {
            $sql = "SELECT      *   
                    FROM    chats.groups
                    WHERE   id = " . intval($groupId);
        }

        $rows = DB::select($sql);
        $rows = json_decode(json_encode($rows), true);

        foreach ($rows as $row)
        {
            $groups[$row['id']] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'created_by' => $row['created_by'],
                'level' => $row['level'],
                'department_id' => $row['department_id'],
                'members' => []
            ];

            $sql = "SELECT      *"
                    . " FROM    chats.group_members"
                    . " WHERE   group_id = " . $row['id'];
            $members = DB::select($sql);
            $members = json_decode(json_encode($members), true);

            foreach ($members as $member)
            {
                $groups[$row['id']]['members'][] = $member['user_id'] . "_" . $member['department_id'] . "_" . $member['level'];
            }
        }


        return $groups;
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function createGroup(Request $request)
    {
        $user = Auth::user();
        $name = $request->get('name');
        $members = $request->get('members');
        $groupId = $request->get('group_id', 0);

        if ($groupId > 0)
        {
            //Users can modify group only theirs
            $cnt = DB::table('chats.groups')
                    ->where('id', $groupId)
                    ->where('department_id', $user->department_id)
                    ->where('created_by', $user->id)
                    ->where('level', $user->level)
                    ->count();

            if ($cnt == 0)
            {
                return ["error" => 1, "msg" => "Not acuthorised"];
            }

            DB::table('chats.groups')
                    ->where('id', $groupId)
                    ->update(
                            [
                                //'name' => $name,
                                'updated_at' => date("Y-m-d H:i:s"),
                                'department_id' => $user->department_id,
            ]);
        }
        else
        {
            $groupId = DB::table('chats.groups')
                    ->insertGetId(
                    [
                        'name' => $name,
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s"),
                        'created_by' => $user->id,
                        'department_id' => $user->department_id,
                        'level' => $user->level,
                    ]
            );
        }

        DB::table('chats.group_members')
                ->where('group_id', $groupId)
                ->delete();

        //creator is default member
        DB::table('chats.group_members')
                ->insert(
                        [
                            'group_id' => $groupId,
                            'user_id' => $user->id,
                            'department_id' => $user->department_id,
                            'user_name' => $user->first_name,
                            'level' => $user->level,
                            'entered_at' => date("Y-m-d H:i:s")
        ]);

        if (is_array($members) && count($members) > 0)
        {
            foreach ($members as $member)
            {
                list($userId, $deptId, $userName, $level) = explode("_", $member);

                DB::table('chats.group_members')
                        ->insert(
                                [
                                    'group_id' => $groupId,
                                    'user_id' => $userId,
                                    'department_id' => $deptId,
                                    'user_name' => $userName,
                                    'entered_at' => date("Y-m-d H:i:s"),
                                    'level' => $level,
                ]);
            }
        }

        return ["success" => 1, "group_id" => $groupId];
    }

    public function createSession(Request $request)
    {
        $user = Auth::user();
        $toUserId = $request->get('to_id');
        $toDeptId = $request->get('to_department_id');
        $toLevel = $request->get('to_level');

        return DB::table('chats.chat_sessions')
                        ->insertGetId(
                                [
                                    'started_at' => date("Y-m-d H:i:s"),
                                    'from_user_id' => $user->id,
                                    'from_department_id' => $user->department_id,
                                    'from_level' => $user->level,
                                    'to_user_id' => $toUserId,
                                    'to_department_id' => $toDeptId,
                                    'to_level' => $toLevel
        ]);
    }

    /**
     * Return user list for group
     * @param Request $request
     * @return array
     */
    public function getUsers(Request $request)
    {
        $ret = [];
        $user = Auth::user();

        //agent not allowed to create group. Rare chance if occur then someone is doing wrong with systems
        if ($user->level === 1)
        {
            return ["error" => 1, "msg" => "You are not authorized to create group"];
        }

        $grpInfo = null;
        $groupId = $request->get('group_id', 0);

        if ($groupId === 0)
        {
            return ['success' => 1, 'users' => $ret, 'group_info' => []];
        }

        $grpInfo = DB::table('chats.groups')->find($groupId);
        $members = DB::table('chats.group_members')
                ->where('group_id', $groupId)
                ->orderBy('user_name', 'asc')
                ->get();
        return ['success' => 1, 'users' => $members, 'group_info' => $grpInfo];
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getChat(Request $request)
    {
        $toUserId = $request->get('to_user_id');
        $toLevel = $request->get('to_level');
        $toDepartmentId = $request->get('to_department_id');

        $fromUserId = $request->has('from_user_id') ? $request->get('from_user_id') : Auth::user()->id;
        $fromLevel = $request->has('from_level') ? $request->get('from_level') : Auth::user()->level;
        $fromDepartmentId = $request->has('from_department_id') ? $request->get('from_department_id') : Auth::user()->department_id;

        $ret = [];

        $sql = "SELECT      *"
                . " FROM   ("
                . "         SELECT      *"
                . "             FROM    chats.chat_history"
                . "             WHERE   (from_user_id = ? AND "
                . "                         from_department_id = ? AND"
                . "                         from_level = ? AND "
                . "                         to_user_id = ?  AND"
                . "                         to_department_id = ? AND"
                . "                         to_level = ?)"
                . "                     OR (from_user_id = ? AND "
                . "                         from_department_id = ? AND"
                . "                         from_level = ? AND "
                . "                         to_user_id = ?  AND"
                . "                         to_department_id = ? AND"
                . "                         to_level = ?)"
                . "             ORDER BY created_at desc"
                . "             LIMIT 10"
                . "         ) a"
                . " ORDER BY created_at asc";

        $rows = DB::select($sql, [
                    $fromUserId, $fromDepartmentId, $fromLevel, $toUserId, $toDepartmentId, $toLevel,
                    $toUserId, $toDepartmentId, $toLevel, $fromUserId, $fromDepartmentId, $fromLevel
        ]);

        foreach ($rows as $row)
        {
            $ret[] = $row;
        }

        return $ret;
    }

    public function saveMonitoringChat(Request $request)
    {
       
        $user1 = json_decode($request->get('user1'), true);
        $user2 = json_decode($request->get('user2'), true);
        $senderId = $request->get('sender_id');
        $senderDeptId = $request->get('sender_department_id');
        $senderLevel = $request->get('sender_level');
        $sessionId = $request->get('session_id');
        $monUsers = json_decode($request->get('monitoring_users'), true);

        $sessionId = explode("_", $sessionId);
        $sessionId = $sessionId[1];

        DB::table('chats.chat_history')
                ->insert(
                        [
                            'from_user_id' => $senderId,
                            'to_user_id' => $user1['id'],
                            'message' => $request->get('message'),
                            'message_type' => 'text', //either file or text
                            'created_at' => date("Y-m-d H:i:s"),
                            'updated_at' => date("Y-m-d H:i:s"),
                            'from_department_id' => $senderDeptId,
                            'to_department_id' => $user1['department_id'],
                            'from_level' => $senderLevel,
                            'to_level' => $user1['level'],
                            'session_id' => $sessionId,
                            'in_monitoring' => 1
        ]);

        DB::table('chats.chat_history')
                ->insert(
                        [
                            'from_user_id' => $senderId,
                            'to_user_id' => $user2['id'],
                            'message' => $request->get('message'),
                            'message_type' => 'text', //either file or text
                            'created_at' => date("Y-m-d H:i:s"),
                            'updated_at' => date("Y-m-d H:i:s"),
                            'from_department_id' => $senderDeptId,
                            'to_department_id' => $user2['department_id'],
                            'from_level' => $senderLevel,
                            'to_level' => $user2['level'],
                            'session_id' => $sessionId,
                            'in_monitoring' => 1
        ]);

        foreach ($monUsers as $monUser)
        {
            if ($monUser['id'] === $senderId &&
                    $monUser['department_id'] === $senderDeptId &&
                    $monUser['level'] === $senderLevel)
            {
                continue;
            }

            DB::table('chats.chat_history')
                    ->insert(
                            [
                                'from_user_id' => $senderId,
                                'to_user_id' => $monUser['id'],
                                'message' => $request->get('message'),
                                'message_type' => 'text', //either file or text
                                'created_at' => date("Y-m-d H:i:s"),
                                'updated_at' => date("Y-m-d H:i:s"),
                                'from_department_id' => $senderDeptId,
                                'to_department_id' => $monUser['department_id'],
                                'from_level' => $senderLevel,
                                'to_level' => $monUser['level'],
                                'session_id' => $sessionId,
                                'in_monitoring' => 1
            ]);
        }

        return "success";
    }

    public function chatUserInfo($userId, $departmentId, $level)
    {
        $sql = "";
        $ret = ["id" => $userId,
            "department_id" => $departmentId,
            "level" => $level,
            "name" => ""];

        switch ($departmentId)
        {
            case 1:
                switch ($level)
                {
                    case 1:
                        $sql = "SELECT      *"
                                . " FROM        ccm.ccm_agents"
                                . " WHERE       uniqueid = " . intval($userId);
                        $rows = DB::select($sql);
                        $row = array_pop($rows);
                        $ret["name"] = $row->full_name;
                        break;

                    default:
                        $sql = "SELECT      *"
                                . " FROM        admin_ccms.users"
                                . " WHERE       id = " . intval($userId);
                        $rows = DB::select($sql);
                        $row = array_pop($rows);
                        $ret["name"] = $row->first_name;
                        break;
                }

                break;

            case 11:
                $sql = "SELECT      *"
                        . " FROM        psca_15.users"
                        . " WHERE       id = " . intval($userId);
                $rows = DB::select($sql);
                $row = array_pop($rows);
                $ret["name"] = $row->first_name;
                break;

            case 21:
                $sql = "SELECT      *"
                        . " FROM        police_cms.users"
                        . " WHERE       id = " . intval($userId);
                $rows = DB::select($sql);
                $row = array_pop($rows);
                $ret["name"] = $row->first_name;
                break;
        }

        return $ret;
    }

    public function getUserInfo(Request $request)
    {
        list($userId, $departmentId, $level) = explode("_", $request->get('user'));
        
        return $this->chatUserInfo($userId, $departmentId, $level);
    }
    
    public function viewRealtime(Request $request)
    {
        $user = auth::user();
        $page_title = "Realtime Chat";
        $hide_back_route_name = true;
        
        return view('chat.realtime', compact('page_title', 'hide_back_route_name'));
    }

}
