//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

/**
 * @mixin \IPS\Theme\class_core_admin_memberprofile
 */
class membersuspension_hook_header extends _HOOK_CLASS_
{
    /* !Hook Data - DO NOT REMOVE */
    public static function hookData()
    {
        return array_merge_recursive(array(
         'header' =>
         array(
           0 =>
           array(
             'selector' => 'div.acpMemberView_stats.ipsSpacer_bottom.ipsSpacer_double',
             'type' => 'add_before',
             'content' => '{{if $member->suspended}}
	<div class="ipsMessage ipsMessage_error acpMemberView_message ipsSpacer_bottom ipsSpacer_double">
      	<a href="{url="app=membersuspension&module=system&controller=member&do=unsuspend&id=$member->member_id"}" class="ipsButton ipsButton_medium ipsButton_veryLight ipsPos_right">{lang="membersuspension_remove"}</a>
		<h4 class=\'ipsMessage_title\'>{lang="membersuspension_suspended"}</h4>
      	<p class=\'ipsType_reset ipsType_normal\'>{lang="membersuspension_suspended_desc_admin"}</p>
	</div>
{{endif}}',
           ),
         ),
), parent::hookData());
    }
    /* End Hook Data */


}
