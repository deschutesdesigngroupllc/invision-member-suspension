<?php

namespace IPS\membersuspension\modules\admin\system;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header((isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0') . ' 403 Forbidden');
    exit;
}

/**
 * member
 */
class _member extends \IPS\Dispatcher\Controller
{
    /**
     * @brief	Has been CSRF-protected
     */
    public static $csrfProtected = true;

    /**
     * Execute
     *
     * @return	void
     */
    public function execute()
    {
        \IPS\Dispatcher::i()->checkAcpPermission('member_manage');
        parent::execute();
    }

    /**
     * @return void
     */
    protected function suspend()
    {
        $member = \IPS\Member::load(\IPS\Request::i()->id);

        if ($member && $member->member_id) {
            $member->suspend();
        }

        \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=core&module=members&controller=members&do=view', 'admin')->setQueryString('id', \IPS\Request::i()->id), 'membersuspension_suspend_message');
    }

    /**
     * @return void
     */
    protected function unsuspend()
    {
        $member = \IPS\Member::load(\IPS\Request::i()->id);

        if ($member && $member->member_id) {
            $member->unsuspend();
        }

        \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=core&module=members&controller=members&do=view', 'admin')->setQueryString('id', \IPS\Request::i()->id), 'membersuspension_unsuspend_message');
    }
}
