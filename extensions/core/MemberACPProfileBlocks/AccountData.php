<?php
/**
 * @brief		ACP Member Profile Block
 * @author		<a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright	(c) Invision Power Services, Inc.
 * @license		https://www.invisioncommunity.com/legal/standards/
 * @package		Invision Community
 * @subpackage	Auth0 Single Sign-On Integration
 * @since		06 Dec 2019
 */

namespace IPS\auth0\extensions\core\MemberACPProfileBlocks;

/* To prevent PHP errors (extending class does not exist) revealing path */

use GuzzleHttp\Exception\ClientException;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * @brief	ACP Member Profile Block
 */
class _AccountData extends \IPS\core\MemberACPProfile\Block
{
	/**
	 * Get output
	 *
	 * @return	string
	 */
	public function output()
	{
        // Query ID token
        $rows = \IPS\Db::i()->select( '*', 'auth0_login_links', array( 'token_member=?', $this->member->member_id ) );

        // If we have any rows
        if ( \count( $rows ) )
        {
            // Get all possible connections
            $connections = \IPS\auth0\Manager\Configuration::i()->management->connections->getAll( NULL, array( 'strategy', 'name', 'id' ), TRUE );

            // Loop through our login links
            $links = array();
            foreach( $rows AS $link )
            {
                // Try and get the user
                try
                {
                    // Call the management API to get user data
                    $links[ $link['token_identifier'] ] = \IPS\auth0\Manager\Configuration::i()->management->users->get( $link['token_identifier'] );

                    // Get connection strategy
                    $connection = explode( '|', $link['token_identifier'] )[0];
                    $links[ $link['token_identifier'] ]['connection'] = ucwords( $connections[ array_search($connection, array_column($connections, 'strategy') ) ]['name'] );
                }

                // Unable to get the user
                catch ( ClientException $exception ) {}
            }

            // Set an array of parameters we want to display for all accounts
            $parameters = array(
                'created_at' => array( 'name' => 'Created At', 'function' => function( $item ) { $date = new \IPS\DateTime( $item ); return $date->relative( \IPS\DateTime::RELATIVE_FORMAT_NORMAL ); } ),
                'email_verified' => array( 'name' => 'Email Verified', 'function' => function( $item ) { return $item ? "Yes" : "No"; } ),
                'updated_at' => array( 'name' => 'Updated At', 'function' => function( $item ) { $date = new \IPS\DateTime( $item ); return $date->relative( \IPS\DateTime::RELATIVE_FORMAT_NORMAL ); } ),
                'user_id' => array( 'name' => 'User ID', 'function' => function( $item ) { return $item; } ),
                'last_login' => array( 'name' => 'Last Login', 'function' => function( $item ) { $date = new \IPS\DateTime( $item ); return $date->relative( \IPS\DateTime::RELATIVE_FORMAT_NORMAL ); } ),
                'last_ip' => array( 'name' => 'Last IP Address', 'function' => function( $item ) { return $item; } ),
            );

            // Create an array of
            $icons = array(
                'Facebook' => 'facebook',
                'Username-Password-Authentication' => 'lock',
                'Github' => 'github',
                'Google-oauth2' => 'google'
            );

            // Load JS
            \IPS\Output::i()->jsFiles = array_merge( \IPS\Output::i()->jsFiles, \IPS\Output::i()->js( 'admin_members.js', 'auth0', 'admin' ) );

            // Return the theme
            return \IPS\Theme::i()->getTemplate( 'member', 'auth0', 'admin' )->accountData( $this->member, $links, $parameters, $icons );
        }

        // No links
        return NULL;
	}
}