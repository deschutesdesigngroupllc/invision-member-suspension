<?php

namespace IPS\membersuspension\modules\admin\system;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header((isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0') . ' 403 Forbidden');
    exit;
}

/**
 * settings
 */
class _settings extends \IPS\Dispatcher\Controller
{
    /**
     * Execute
     *
     * @return	void
     */
    public function execute()
    {
        \IPS\Dispatcher::i()->checkAcpPermission('settings_manage');
        parent::execute();
    }

    /**
     * ...
     *
     * @return	void
     */
    protected function manage()
    {
        $form = new \IPS\Helpers\Form();

        $groups = [];
        foreach (\IPS\Member\Group::groups(true, false) as $group) {
            $groups[$group->g_id] = $group->name;
        }

        $form->addHeader(\IPS\Member::loggedIn()->language()->addToStack('membersuspension_suspension_settings'));
        $form->add(new \IPS\Helpers\Form\Select('membersuspension_suspension_group', explode(',', \IPS\Settings::i()->membersuspension_suspension_group), false, [
            'options' => $groups,
            'multiple' => true,
        ]));
        $form->add(new \IPS\Helpers\Form\Editor('membersuspension_suspension_email', \IPS\Settings::i()->membersuspension_suspension_email, true, [
            'app' => 'membersuspension',
            'key' => 'MemberSuspensionEmail',
            'autoSaveKey' => 'membersuspension',
        ]));
        $form->add(new \IPS\Helpers\Form\Editor('membersuspension_unsuspension_email', \IPS\Settings::i()->membersuspension_unsuspension_email, true, [
            'app' => 'membersuspension',
            'key' => 'MemberUnsuspensionEmail',
            'autoSaveKey' => 'memberunsuspension',
        ]));

        if ($values = $form->values()) {
            $form->saveAsSettings();
        }

        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('settings');
        \IPS\Output::i()->output = $form;
    }
}
