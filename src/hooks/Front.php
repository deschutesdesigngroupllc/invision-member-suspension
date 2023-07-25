//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

/**
 * @mixin \IPS\Dispatcher\Front
 */
class membersuspension_hook_Front extends _HOOK_CLASS_
{
    /**
     * Init
     *
     * @return    void
     * @throws \Exception
     */
    public function init()
    {
        $parent = parent::init();

        if (\IPS\Member::loggedIn()->member_id && \IPS\Member::loggedIn()->suspended) {
            \IPS\Output::i()->sidebar = false;
            \IPS\Output::i()->bodyClasses[] = 'ipsLayout_minimal';

            $output = \IPS\Theme::i()->getTemplate('system', 'membersuspension', 'front')->suspended();

            \IPS\Output::i()->sendOutput(\IPS\Theme::i()->getTemplate('global', 'core')->globalTemplate('test', $output, array( 'app' => \IPS\Dispatcher::i()->application->directory, 'module' => \IPS\Dispatcher::i()->module->key, 'controller' => \IPS\Dispatcher::i()->controller )), 403, 'text/html', array(), false);
        }

        return $parent;
    }
}
