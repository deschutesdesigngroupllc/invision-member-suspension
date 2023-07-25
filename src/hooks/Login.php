//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

/**
 * @mixin \IPS\Login
 */
class membersuspension_hook_Login extends _HOOK_CLASS_
{
    /**
     * Authenticate
     *
     * @param	\IPS\Login\Handler\NULL	$onlyCheck	If provided, will only check the given method
     * @return	\IPS\Login\Success|NULL
     * @throws	\IPS\Login\Exception
     */
    public function authenticate(?\IPS\Login\Handler $onlyCheck=null)
    {
        $authenticated = parent::authenticate($onlyCheck);

        if ($authenticated instanceof \IPS\Login\Success && $authenticated->member?->suspended) {
            throw new \IPS\Login\Exception($authenticated->member->language()->addToStack('membersuspension_suspended_desc'));
        }

        return $authenticated;
    }

}
