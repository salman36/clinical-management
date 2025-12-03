<?php
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\ActivityLog
 *
 * @property int $id
 * @property int $user_id
 * @property string $content_type
 * @property int $content_id
 * @property string $action
 * @property string $description
 * @property string|null $detail
 * @property string|null $data
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereContentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereContentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereDetail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\ActivityLog whereUserId($value)
 */
	class ActivityLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Ivr
 *
 * @property int $id
 * @property string|null $ivr_chart
 * @property string|null $ivr_file_name
 * @property string|null $ivr_name
 * @property int|null $create_time
 * @property int|null $update_time
 * @property int|null $client_id
 * @property string|null $file_content
 * @property int|null $parent_id
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Ivr[] $children
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereCreateTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereFileContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereIvrChart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereIvrFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereIvrName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Ivr whereUpdateTime($value)
 */
	class Ivr extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\IvrFiles
 *
 * @property int $id
 * @property string|null $file_name
 * @property string|null $file_path
 * @property string|null $file_with_lang_path
 * @property string|null $file_type
 * @property int|null $client_id
 * @property string|null $campaign
 * @property string|null $language
 * @property string|null $file_detail
 * @property string|null $created_by
 * @property int|null $created_at
 * @property string|null $modified_by
 * @property int|null $modified_at
 * @property int|null $active
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereCampaign($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereFileDetail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereFileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereFileWithLangPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereLanguage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereModifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrFiles whereModifiedBy($value)
 */
	class IvrFiles extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\IvrVariable
 *
 * @property int $id
 * @property string|null $var_name
 * @property string|null $var_value
 * @property string|null $var_type
 * @property string|null $var_is_changeable
 * @property int|null $var_created_on
 * @property int|null $var_modified_on
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarCreatedOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarIsChangeable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarModifiedOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\IvrVariable whereVarValue($value)
 */
	class IvrVariable extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Menu
 *
 * @property int $id
 * @property string $title
 * @property string $display_name
 * @property string|null $icon
 * @property string|null $description
 * @property string $route_name
 * @property string|null $permission
 * @property int $super_admin
 * @property int $active
 * @property int $parent_id
 * @property int $order
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Menu[] $children
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Menu[] $childrens
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu wherePermission($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereRouteName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereSuperAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Menu whereUpdatedAt($value)
 */
	class Menu extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Permission
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property int $parent_id
 * @property int $super_admin
 * @property string|null $deleted_at
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \App\Models\Permission $module
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Permission[] $permissions
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereSuperAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Permission whereUpdatedAt($value)
 */
	class Permission extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Role
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property int $super_admin
 * @property string|null $deleted_at
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Permission[] $permissions
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $users
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Role onlyTrashed()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereSuperAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Role whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Role withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Role withoutTrashed()
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $username
 * @property string $first_name
 * @property string $last_name
 * @property string $contact_number
 * @property string $email
 * @property string $password
 * @property int $super_admin
 * @property string|null $deleted_at
 * @property string|null $remember_token
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Role[] $roles
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\User onlyTrashed()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereContactNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereSuperAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User whereUsername($value)
 * @method static \Illuminate\Database\Query\Builder|\App\Models\User withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\User withoutTrashed()
 */
	class User extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Agents
 *
 * @property int $uniqueid
 * @property string|null $membername
 * @property string|null $queue_name
 * @property string|null $interface
 * @property string|null $extension
 * @property string|null $password
 * @property string|null $email
 * @property int|null $penalty
 * @property int|null $paused
 * @property string|null $full_name
 * @property int|null $event_time
 * @property string|null $status
 * @property string|null $dial_mode
 * @property string|null $server_ip
 * @property string|null $call_id
 * @property int|null $calls_offered_in
 * @property int|null $calls_answered
 * @property int|null $calls_ignored
 * @property int|null $calls_hold_in
 * @property int|null $total_talk_time
 * @property string|null $aux_reason
 * @property int|null $total_acw_time
 * @property int|null $total_hold_time_in
 * @property int|null $total_aux_time
 * @property int|null $total_pause_time
 * @property int|null $total_transfer_calls_in
 * @property int|null $total_login_time
 * @property int|null $no_of_sessions
 * @property int|null $last_login_time
 * @property int|null $calls_ringing_time
 * @property int|null $calls_ignore_time_in
 * @property int|null $live_time
 * @property float|null $last_call_id
 * @property int|null $last_call_taken
 * @property int|null $last_call_ringing
 * @property string|null $last_status
 * @property int|null $auto_logout
 * @property int|null $ringnoanswer
 * @property string|null $allow_manual_dial
 * @property int|null $aux_id
 * @property int|null $login_id
 * @property string|null $req_type
 * @property string|null $agent_ip
 * @property int|null $primary_skill_id
 * @property string|null $primary_skill_name
 * @property int|null $is_active
 * @property int|null $client_id
 * @property int|null $portal_id
 * @property string|null $employee_id
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property string|null $user_ip
 * @property int|null $user_id
 * @property string|null $file_name
 * @property int|null $location_id
 * @property string|null $remote_number
 * @property int|null $is_remote
 * @property string|null $agent_title
 * @property string|null $profile_pic
 * @property string|null $remember_token
 * @property string|null $login_token
 * @property string|null $theme
 * @property string|null $password_new
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @property-read \App\Modules\CallCenter\Models\Client $clientsCampaigns
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Skills[] $skills
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAgentIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAgentTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAllowManualDial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAutoLogout($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAuxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereAuxReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsAnswered($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsHoldIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsIgnoreTimeIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsIgnored($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsOfferedIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCallsRingingTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereDialMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereEventTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereExtension($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereInterface($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereIsRemote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLastCallId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLastCallRinging($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLastCallTaken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLastLoginTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLastStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLiveTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLoginId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereLoginToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereMembername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereNoOfSessions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePasswordNew($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePaused($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePenalty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePortalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePrimarySkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents wherePrimarySkillName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereProfilePic($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereQueueName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereRemoteNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereReqType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereRingnoanswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTheme($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalAcwTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalAuxTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalHoldTimeIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalLoginTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalPauseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalTalkTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereTotalTransferCallsIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereUniqueid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Agents whereUserIp($value)
 */
	class Agents extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\BlacklistCaller
 *
 * @property int $id
 * @property int|null $campaign_id
 * @property string|null $block_on_all
 * @property string $caller_id
 * @property string $caller_type
 * @property string $notes
 * @property string $block_time
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Client[] $client
 * @property-read \App\Modules\CallCenter\Models\Skills|null $skill
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereBlockOnAll($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereBlockTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereCallerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereCallerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\BlacklistCaller whereNotes($value)
 */
	class BlacklistCaller extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Campaign
 *
 * @property int $id
 * @property int|null $client_id
 * @property string|null $campaign_name
 * @property string|null $campaign_type
 * @property string|null $active
 * @property string|null $show_voip
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Skills[] $QueuesRelation
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Skills[] $skills
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereCampaignName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereCampaignType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Campaign whereShowVoip($value)
 */
	class Campaign extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\CampaignMembers
 *
 * @property int $uniqueid
 * @property string|null $membername
 * @property string|null $queue_name
 * @property string|null $interface
 * @property int|null $penalty
 * @property int|null $paused
 * @property string|null $full_name
 * @property int|null $staff_time
 * @property int|null $extension
 * @property int|null $event_time
 * @property string|null $status
 * @property string|null $dial_mode
 * @property string|null $server_ip
 * @property int|null $calls_offered_in
 * @property int|null $calls_answered
 * @property int|null $calls_ignored
 * @property int|null $calls_hold_in
 * @property string|null $aux_reason
 * @property int|null $total_talk_time
 * @property int|null $total_aux_time
 * @property int|null $total_acw_time
 * @property int|null $total_hold_time_in
 * @property int|null $total_transfer_calls_in
 * @property int|null $no_of_sessions
 * @property int|null $last_login_time
 * @property int|null $calls_ringing_time
 * @property int|null $calls_ignore_time_in
 * @property string|null $reg_ip
 * @property string|null $active
 * @property int|null $aux_id
 * @property int|null $login_id
 * @property int|null $client_campaign_id
 * @property int|null $client_id
 * @property int|null $ccm_campaign_id
 * @property string|null $remote_number
 * @property int|null $is_remote
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereAuxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereAuxReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsAnswered($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsHoldIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsIgnoreTimeIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsIgnored($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsOfferedIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCallsRingingTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereCcmCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereClientCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereDialMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereEventTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereExtension($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereInterface($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereIsRemote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereLastLoginTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereLoginId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereMembername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereNoOfSessions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers wherePaused($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers wherePenalty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereQueueName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereRegIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereRemoteNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereStaffTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereTotalAcwTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereTotalAuxTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereTotalHoldTimeIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereTotalTalkTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereTotalTransferCallsIn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\CampaignMembers whereUniqueid($value)
 */
	class CampaignMembers extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Client
 *
 * @property int $Id
 * @property string|null $client_name
 * @property string|null $active
 * @property string|null $url
 * @property string|null $poc_name
 * @property string|null $poc_cell_num
 * @property string|null $poc_email
 * @property int|null $seats_num
 * @property string|null $business
 * @property string|null $other_info
 * @property string|null $show_voip
 * @property-read \App\Modules\CallCenter\Models\Client $ClientRelation
 * @property-read \App\Modules\CallCenter\Models\ClientExtensions $ExtensionRange
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Server[] $Servers
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Skills[] $Skills
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Campaign[] $campaigns
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereClientName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereOtherInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client wherePocCellNum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client wherePocEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client wherePocName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereSeatsNum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereShowVoip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Client whereUrl($value)
 */
	class Client extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\ClientCampaigns
 *
 * @property int $id
 * @property int|null $client_id
 * @property string|null $campaign_name
 * @property string|null $campaign_type
 * @property string|null $active
 * @property string|null $show_voip
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereCampaignName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereCampaignType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientCampaigns whereShowVoip($value)
 */
	class ClientCampaigns extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\ClientExtensions
 *
 * @property int $id
 * @property int|null $client_id
 * @property int|null $ext_start
 * @property int|null $ext_end
 * @property string|null $updated
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientExtensions whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientExtensions whereExtEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientExtensions whereExtStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientExtensions whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\ClientExtensions whereUpdated($value)
 */
	class ClientExtensions extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\OffHourFile
 *
 * @property int $file_id
 * @property int|null $file_client
 * @property string|null $file_name
 * @property string|null $file_path
 * @property string|null $file_type
 * @property string|null $file_uploaded_by
 * @property string|null $file_created_on
 * @property int|null $file_modified_on
 * @property string $file_detail
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileCreatedOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileDetail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileModifiedOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\OffHourFile whereFileUploadedBy($value)
 */
	class OffHourFile extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Offhours_Dates
 *
 * @property int $id
 * @property string|null $holiday_date
 * @property string|null $off_start_time
 * @property string|null $off_end_time
 * @property int|null $client_id
 * @property int|null $client_campaign_id
 * @property string|null $ext
 * @property string|null $play_file
 * @property string|null $level
 * @property string|null $is_active
 * @property string $is_file_play
 * @property string|null $skill
 * @property-read \App\Modules\CallCenter\Models\Campaign|null $CampaignRelation
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereClientCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereExt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereHolidayDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereIsFilePlay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereOffEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereOffStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates wherePlayFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Dates whereSkill($value)
 */
	class Offhours_Dates extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Offhours_Days
 *
 * @property int $id
 * @property string|null $off_start_time Start time where off time is on
 * @property string|null $off_end_time Indicate end of Off time
 * @property int|null $client_id
 * @property int|null $campaign_id
 * @property string|null $play_file
 * @property string|null $ext
 * @property string|null $sat
 * @property string|null $sun
 * @property string|null $mon
 * @property string|null $tue
 * @property string|null $wed
 * @property string|null $thu
 * @property string|null $fri
 * @property string|null $level
 * @property string|null $is_active
 * @property string $is_file_play
 * @property string|null $skill
 * @property-read \App\Modules\CallCenter\Models\Campaign|null $CampaignRelation
 * @property-read \App\Modules\CallCenter\Models\Client|null $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereExt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereFri($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereIsFilePlay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereMon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereOffEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereOffStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days wherePlayFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereSat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereSkill($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereSun($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereThu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereTue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Offhours_Days whereWed($value)
 */
	class Offhours_Days extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Server
 *
 * @property int $id
 * @property string|null $server_ip
 * @property string|null $trunk
 * @property string|null $ami_user
 * @property string|null $ami_password
 * @property string|null $db_user
 * @property string|null $db_password
 * @property string|null $active
 * @property string|null $is_login_allowed
 * @property string|null $server_type
 * @property string|null $acd_dns
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Client[] $Clients
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereAcdDns($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereAmiPassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereAmiUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereDbPassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereDbUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereIsLoginAllowed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereServerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Server whereTrunk($value)
 */
	class Server extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Skills
 *
 * @property string $name
 * @property string|null $musiconhold
 * @property string|null $announce
 * @property string|null $context
 * @property int|null $timeout
 * @property int|null $monitor_join
 * @property string|null $monitor_format
 * @property string|null $queue_youarenext
 * @property string|null $queue_thereare
 * @property string|null $queue_callswaiting
 * @property string|null $queue_holdtime
 * @property string|null $queue_minutes
 * @property string|null $queue_seconds
 * @property string|null $queue_lessthan
 * @property string|null $queue_thankyou
 * @property string|null $queue_reporthold
 * @property int|null $announce_frequency
 * @property int|null $announce_round_seconds
 * @property string|null $announce_holdtime
 * @property int|null $retry
 * @property int|null $wrapuptime
 * @property int|null $maxlen
 * @property int|null $servicelevel
 * @property string|null $strategy
 * @property string|null $joinempty
 * @property string|null $leavewhenempty
 * @property int|null $eventmemberstatus
 * @property int|null $eventwhencalled
 * @property int|null $reportholdtime
 * @property int|null $memberdelay
 * @property int|null $weight
 * @property int|null $timeoutrestart
 * @property int|null $cluster_id
 * @property string|null $server_ip
 * @property int $campaign_id
 * @property int $form_id
 * @property int $client_id
 * @property string|null $interface
 * @property string|null $recording_format
 * @property string|null $recording_file_format
 * @property string|null $active
 * @property string|null $type
 * @property string|null $crm_table
 * @property string|null $crm_file
 * @property string $js_file
 * @property string $css_file
 * @property string|null $crm_post_file
 * @property string|null $periodic-announce
 * @property int|null $periodic-announce-frequency
 * @property string|null $recording_path
 * @property int|null $crm_reload
 * @property string|null $crm_data_query
 * @property float|null $auto_dial_level
 * @property int|null $hopper_level
 * @property int|null $dial_prefix
 * @property string|null $campaign_script
 * @property string|null $alt_number_dialing
 * @property string|null $scheduled_callbacks
 * @property int|null $drop_call_seconds
 * @property string|null $use_internal_dnc
 * @property string|null $dial_method
 * @property float|null $adaptive_dropped_percentage
 * @property float|null $adaptive_maximum_level
 * @property string|null $dial_order_field
 * @property string|null $dial_order
 * @property string|null $recycle_preference
 * @property string|null $campaign_callerid
 * @property string|null $amd
 * @property string|null $setinterfacevar
 * @property string|null $virtual_queue
 * @property string|null $virtual_queue_name
 * @property string|null $disposition_field
 * @property string|null $campaign
 * @property string|null $form_name
 * @property string|null $disposition_query
 * @property string|null $subdisposition_field
 * @property int|null $client_campaign_id
 * @property string|null $short_name
 * @property string|null $acd_rec_path
 * @property int|null $skill_timeout
 * @property string|null $qa_leads_report
 * @property string|null $ringinuse
 * @property string|null $show_voip
 * @property string|null $timeout_treatment possible values are hangup, VM, SKILL,IVR
 * @property string|null $timeout_context
 * @property string|null $timeout_exten
 * @property string|null $timeout_priority
 * @property string|null $exitkey_context
 * @property string|null $agent_moh
 * @property string|null $preview_dial
 * @property int|null $preview_dial_delay_in_sec
 * @property string|null $preview_dial_number_field
 * @property int $is_transfer_recording
 * @property int $lhc_dept_id
 * @property int|null $show_history_popup
 * @property int|null $auto_history_popup
 * @property string|null $popup_history_query
 * @property string|null $folder_name
 * @property string|null $inbound_script
 * @property string|null $outbound_script
 * @property string|null $show_fetch_lead_button
 * @property string|null $show_new_lead_button
 * @property int|null $show_sms_panel
 * @property int|null $is_afiniti
 * @property int|null $priority
 * @property-read \App\Modules\CallCenter\Models\Campaign|null $CampaignRelation
 * @property-read \App\Modules\CallCenter\Models\Client $ClientRelation
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Modules\CallCenter\Models\Agents[] $agents
 * @property-read \App\Modules\CallCenter\Models\Client $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAcdRecPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAdaptiveDroppedPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAdaptiveMaximumLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAgentMoh($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAltNumberDialing($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAmd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAnnounce($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAnnounceFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAnnounceHoldtime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAnnounceRoundSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAutoDialLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereAutoHistoryPopup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCampaign($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCampaignCallerid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCampaignScript($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereClientCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereClusterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCrmDataQuery($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCrmFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCrmPostFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCrmReload($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCrmTable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereCssFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDialMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDialOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDialOrderField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDialPrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDispositionField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDispositionQuery($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereDropCallSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereEventmemberstatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereEventwhencalled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereExitkeyContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereFolderName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereFormId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereFormName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereHopperLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereInboundScript($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereInterface($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereIsAfiniti($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereIsTransferRecording($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereJoinempty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereJsFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereLeavewhenempty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereLhcDeptId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereMaxlen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereMemberdelay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereMonitorFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereMonitorJoin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereMusiconhold($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereOutboundScript($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePeriodicAnnounce($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePeriodicAnnounceFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePopupHistoryQuery($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePreviewDial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePreviewDialDelayInSec($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePreviewDialNumberField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQaLeadsReport($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueCallswaiting($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueHoldtime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueLessthan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueReporthold($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueThankyou($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueThereare($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereQueueYouarenext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRecordingFileFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRecordingFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRecordingPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRecyclePreference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereReportholdtime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRetry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereRinginuse($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereScheduledCallbacks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereServicelevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereSetinterfacevar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShortName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShowFetchLeadButton($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShowHistoryPopup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShowNewLeadButton($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShowSmsPanel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereShowVoip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereSkillTimeout($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereStrategy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereSubdispositionField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeout($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeoutContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeoutExten($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeoutPriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeoutTreatment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereTimeoutrestart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereUseInternalDnc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereVirtualQueue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereVirtualQueueName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Skills whereWrapuptime($value)
 */
	class Skills extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\Vdn
 *
 * @property int $id
 * @property string|null $dnis
 * @property string|null $ext
 * @property string|null $context
 * @property string|null $context_priority
 * @property string|null $active
 * @property int|null $client_campaign_id
 * @property string|null $full_did
 * @property int|null $vendor_id
 * @property string|null $tfn
 * @property string|null $vendor_name
 * @property string|null $pri
 * @property string|null $did
 * @property-read \App\Modules\CallCenter\Models\Campaign|null $CampaignRelation
 * @property-read \App\Modules\CallCenter\Models\Client $client
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereClientCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereContextPriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereDid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereDnis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereExt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereFullDid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn wherePri($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereTfn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereVendorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\Vdn whereVendorName($value)
 */
	class Vdn extends \Eloquent {}
}

namespace App\Modules\CallCenter\Models{
/**
 * App\Modules\CallCenter\Models\VirtualQueue
 *
 * @property int $id
 * @property \App\Modules\CallCenter\Models\Client|null $client
 * @property string|null $queue
 * @property string|null $virtual_queue
 * @property string|null $active
 * @property string|null $short_name
 * @property int|null $client_id
 * @property int|null $client_campaign_id
 * @property int|null $ccm_campaign_id
 * @property string|null $virtual_queue_type
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereCcmCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereClientCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereQueue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereShortName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereVirtualQueue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Modules\CallCenter\Models\VirtualQueue whereVirtualQueueType($value)
 */
	class VirtualQueue extends \Eloquent {}
}

