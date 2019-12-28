<?php
/**
 * @brief		ACP Member Profile Tab
 * @author		<a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright	(c) Invision Power Services, Inc.
 * @license		https://www.invisioncommunity.com/legal/standards/
 * @package		Invision Community
 * @subpackage	Auth0 Single Sign-On Integration
 * @since		06 Dec 2019
 */

namespace IPS\auth0\extensions\core\MemberACPProfileTabs;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * @brief	ACP Member Profile Tab
 */
class _MemberACPProfileTab extends \IPS\core\MemberACPProfile\MainTab
{
	/**
	 * Get main-column blocks
	 *
	 * @return	array
	 */
	public function mainColumnBlocks()
	{
	    // Return our blocks
		return array(
			'IPS\auth0\extensions\core\MemberACPProfileBlocks\AccountData',
		);
	}

    /**
     * Get Output
     *
     * @return	string
     */
    public function output()
    {
        // Get our blocks
        $mainColumnBlocks = array();
        foreach ( $this->mainColumnBlocks() as $class )
        {
            $mainColumnBlocks[] = new $class( $this->member );
        }

        // Return the tab template
        return \IPS\Theme::i()->getTemplate( 'member', 'auth0', 'admin' )->tabTemplate($mainColumnBlocks );
    }
}