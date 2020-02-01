<?php

/**
 * @brief		Member Sync
 * @author		<a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright	(c) Invision Power Services, Inc.
 * @license		https://www.invisioncommunity.com/legal/standards/
 * @package		Invision Community
 * @subpackage	Auth0 Single Sign-On Integration
 * @since		01 Dec 2019
 */

namespace IPS\auth0\extensions\core\MemberSync;

use GuzzleHttp\Exception\ClientException;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * Member Sync
 */
class _MemberSync
{
	/**
	 * Member account has been created
	 *
	 * @param	$member	\IPS\Member	New member account
	 * @return	void
	 */
	public function onCreateAccount( $member )
	{
	
	}
	
	/**
	 * Member has validated
	 *
	 * @param	\IPS\Member	$member		Member validated
	 * @return	void
	 */
	public function onValidate( $member )
	{
	
	}
	
	/**
	 * Member has logged on
	 *
	 * @param	\IPS\Member	$member		Member that logged in
	 * @return	void
	 */
	public function onLogin( $member )
	{

	}
	
	/**
	 * Member has logged out
	 *
	 * @param	\IPS\Member		$member			Member that logged out
	 * @param	\IPS\Http\Url	$returnUrl	    The URL to send the user back to
	 * @return	void
	 */
	public function onLogout( $member, $returnUrl )
	{

	}
	
	/**
	 * Member account has been updated
	 *
	 * @param	$member		\IPS\Member	Member updating profile
	 * @param	$changes	array		The changes
	 * @return	void
	 */
	public function onProfileUpdate( $member, $changes )
	{
	    // If syncing display name
        if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_api_sync_users'] AND !empty( $changes ) )
        {
            // Update the users data
            \IPS\auth0\Manager\Helper::updateUserData( $member );
        }
	}
	
	/**
	 * Member is flagged as spammer
	 *
	 * @param	$member	\IPS\Member	The member
	 * @return	void
	 */
	public function onSetAsSpammer( $member )
	{
		
	}
	
	/**
	 * Member is unflagged as spammer
	 *
	 * @param	$member	\IPS\Member	The member
	 * @return	void
	 */
	public function onUnSetAsSpammer( $member )
	{
		
	}
	
	/**
	 * Member is merged with another member
	 *
	 * @param	\IPS\Member	$member		Member being kept
	 * @param	\IPS\Member	$member2	Member being removed
	 * @return	void
	 */
	public function onMerge( $member, $member2 )
	{
		
	}
	
	/**
	 * Member is deleted
	 *
	 * @param	$member	\IPS\Member	The member
	 * @return	void
	 */
	public function onDelete( $member )
	{
	    //If updating with Auth0
        if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_api_delete_users'] )
        {
            // Try and get their login link
            try
            {
                // Get login link
                $logins = \IPS\Db::i()->select( '*', 'auth0_login_links', array( 'token_member=?', $member->member_id ) );

                // Loop through the logins
                foreach ( $logins as $login )
                {
                    // Try and perform the update
                    try
                    {
                        // Update the email
                        \IPS\auth0\Manager\Configuration::i()->management->users->delete( $login['token_identifier'] );
                    }

                    // Catch exceptions
                    catch ( ClientException $e )
                    {
                        // Log any errors
                        \IPS\Log::log( $e, 'auth0' );
                    }
                }
            }

            // Unable to find login links
            catch ( \UnderflowException $e ) {}
        }
	}

	/**
	 * Email address is changed
	 *
	 * @param	\IPS\Member	$member	The member
	 * @param 	string		$new	New email address
	 * @param 	string		$old	Old email address
	 * @return	void
	 */
	public function onEmailChange( $member, $new, $old )
	{
        // Try and get their login link
        try
        {
            // Get login link
            $logins = \IPS\Db::i()->select( '*', 'auth0_login_links', array( 'token_member=?', $member->member_id ) );

            // Loop through the logins
            foreach ( $logins as $login )
            {
                // Try and perform the update
                try
                {
                    // Update the email
                    \IPS\auth0\Manager\Configuration::i()->management->users->update( $login['token_identifier'], array( 'email' => (string) $new ) );

                    // Send validation email
                    \IPS\auth0\Manager\Configuration::i()->management->jobs->sendVerificationEmail( $login['token_identifier'] );
                }

                // Catch exceptions
                catch ( ClientException $e )
                {
                    // Log any errors
                    \IPS\Log::log( $e, 'auth0' );
                }
            }
        }

        // Unable to find login links
        catch ( \UnderflowException $e ) {}
	}

	/**
	 * Password is changed
	 *
	 * @param	\IPS\Member	$member	The member
	 * @param 	string		$new		New password, wrapped in an object that can be cast to a string so it doesn't show in any logs
	 * @return	void
	 */
	public function onPassChange( $member, $new )
	{

	}
}