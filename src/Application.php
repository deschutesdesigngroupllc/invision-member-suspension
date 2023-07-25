<?php
/**
 * @brief		Member Suspension Application Class
 * @author		<a href='https://www.deschutesdesigngroup.com'>Deschutes Design Group LLC</a>
 * @copyright	(c) 2023 Deschutes Design Group LLC
 * @package		Invision Community
 * @subpackage	Member Suspension
 * @since		24 Jul 2023
 * @version
 */

namespace IPS\membersuspension;

/**
 * Member Suspension Application Class
 */
class _Application extends \IPS\Application
{
    /**
     * @return string
     */
    public function get__icon()
    {
        return 'ban';
    }
}
