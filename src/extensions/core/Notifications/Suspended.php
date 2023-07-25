<?php
/**
 * @brief		Notification Options
 * @author		<a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright	(c) Invision Power Services, Inc.
 * @license		https://www.invisioncommunity.com/legal/standards/
 * @package		Invision Community
 * @subpackage	Member Suspension
 * @since		24 Jul 2023
 */

namespace IPS\membersuspension\extensions\core\Notifications;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header((isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0') . ' 403 Forbidden');
    exit;
}

/**
 * Notification Options
 */
class _Suspended
{
    /**
     * Get fields for configuration
     *
     * @param	\IPS\Member|null	$member		The member (to take out any notification types a given member will never see) or NULL if this is for the ACP
     * @return	array
     */
    public static function configurationOptions(\IPS\Member $member = null): array
    {
        return array(
            'membersuspension' => array(
                'type' => 'standard',
                'notificationTypes' => ['suspended', 'unsuspended'],
                'default' => ['email', 'inline'],
                'disabled' => ['push'],
                'description' => 'notifications__membersuspension_Suspended_desc',
                'showTitle' => true,
                'title' => 'notifications__membersuspension_Suspended'
            ),
        );
    }

    /**
     * Parse notification: suspended
     *
     * @param	\IPS\Notification\Inline	$notification	The notification
     * @param	bool						$htmlEscape		TRUE to escape HTML in title
     * @return	array
     */
    public function parse_suspended(\IPS\Notification\Inline $notification, $htmlEscape=true): array
    {
        return array(
            'title'		=> \IPS\Member::loggedIn()->language()->addToStack('membersuspension_notification_suspended'),
            'url'		=> \IPS\Http\Url::internal(''),
            'content'	=> \IPS\Member::loggedIn()->language()->addToStack('membersuspension_notification_suspended_desc'),
            'author'	=>  \IPS\Member::loggedIn(),
        );
    }

    /**
     * Parse notification: unsuspended
     *
     * @param	\IPS\Notification\Inline	$notification	The notification
     * @param	bool						$htmlEscape		TRUE to escape HTML in title
     * @return	array
     */
    public function parse_unsuspended(\IPS\Notification\Inline $notification, $htmlEscape=true): array
    {
        return array(
            'title'		=> \IPS\Member::loggedIn()->language()->addToStack('membersuspension_notification_unsuspended'),
            'url'		=> \IPS\Http\Url::internal(''),
            'content'	=> \IPS\Member::loggedIn()->language()->addToStack('membersuspension_notification_unsuspended_desc'),
            'author'	=>  \IPS\Member::loggedIn(),
        );
    }
}
