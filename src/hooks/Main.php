//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

/**
 * @mixin \IPS\core\extensions\core\MemberACPProfileTabs\Main
 */
class membersuspension_hook_Main extends _HOOK_CLASS_
{
    /**
     * Get left-column blocks
     *
     * @return	array
     */
    public function leftColumnBlocks()
    {
        $blocks = parent::leftColumnBlocks();
        $blocks[] = 'IPS\membersuspension\extensions\core\MemberACPProfileBlocks\MemberSuspension';

        return $blocks;
    }

}
