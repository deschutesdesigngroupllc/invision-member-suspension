//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

/**
 * @mixin \IPS\Member
 */
class membersuspension_hook_Member extends _HOOK_CLASS_
{
    /**
     * @return \IPS\membersuspension\Member\Suspension|\IPS\Patterns\Bitwise|mixed
     */
    public function suspend()
    {
        $suspension = $this->suspension ?? new \IPS\membersuspension\Member\Suspension();
        $suspension->member_id = $this->member_id;
        $suspension->suspended = true;
        $suspension->updated_at = \IPS\DateTime::create()->getTimestamp();
        $suspension->save();

        $groups = explode(',', $this->mgroup_others);
        $groupsToAdd = explode(',', \IPS\Settings::i()->membersuspension_suspension_group);
        $newGroups = array_filter(array_unique(array_merge($groups, $groupsToAdd)));

        $this->mgroup_others = implode(',', $newGroups);
        $this->save();

        $notification = new \IPS\Notification(\IPS\Application::load('membersuspension'), 'suspended', null, [\IPS\Settings::i()->membersuspension_suspension_email]);
        $notification->recipients->attach($this);
        $notification->send();

        return $suspension;
    }

    /**
     * @return \IPS\membersuspension\Member\Suspension|\IPS\Patterns\Bitwise|mixed
     */
    public function unsuspend()
    {
        $suspension = $this->suspension ?? new \IPS\membersuspension\Member\Suspension();
        $suspension->member_id = $this->member_id;
        $suspension->suspended = false;
        $suspension->updated_at = \IPS\DateTime::create()->getTimestamp();
        $suspension->save();

        $groups = explode(',', $this->mgroup_others);
        $groupsToRemove = explode(',', \IPS\Settings::i()->membersuspension_suspension_group);
        $newGroups = array_filter(array_unique($groups), static function ($groupId) use ($groupsToRemove) {
            return ! \in_array($groupId, $groupsToRemove, false);
        });

        $this->mgroup_others = implode(',', $newGroups);
        $this->save();

        $notification = new \IPS\Notification(\IPS\Application::load('membersuspension'), 'unsuspended', null, [\IPS\Settings::i()->membersuspension_unsuspension_email]);
        $notification->recipients->attach($this);
        $notification->send();

        return $suspension;
    }

    /**
     * @return \IPS\membersuspension\Member\Suspension|null
     */
    public function get_suspension()
    {
        try {
            return \IPS\membersuspension\Member\Suspension::load($this->member_id, 'member_id');
        } catch (\OutOfRangeException $exception) {
            return null;
        }
    }

    /**
     * @return bool
     */
    public function get_suspended()
    {
        return (bool) $this->suspension?->suspended;
    }
}
