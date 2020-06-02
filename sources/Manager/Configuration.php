<?php

namespace IPS\oidc\Manager;

/* To prevent PHP errors (extending class does not exist) revealing path */

use Jumbojett\OpenIDConnectClient;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

class _Configuration extends \IPS\Patterns\Singleton
{
    /**
     * OIDC Login Handler
     *
     * @var null
     */
    public $loginHandler = NULL;

    /**
     * Redirect URL
     *
     * @var |null
     */
    public $redirectUrl = NULL;

    /**
     * Constructor
     *
     * _Configuration constructor.
     */
    public function __construct()
    {
        // Find our login handler
        $this->loginHandler = \IPS\Login\Handler::findMethod( 'IPS\oidc\Login\Handler\OIDC' );

        // Set redirect URL
        $this->redirectUrl = \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=start', 'front' )->__toString();
    }

	/**
	 * @param  OpenIDConnectClient  $oidc
	 */
    public function processLogin( OpenIDConnectClient $oidc, \IPS\oidc\Integration\Provider $provider )
    {
	    // Check if we have someone logged in already
	    if ( \IPS\Member::loggedIn()->member_id )
	    {
		    // Log them out
		    \IPS\Login::logout();
	    }

	    // Get the ID token payload
	    $token = $oidc->getIdTokenPayload();

		// Check to see if the user has signed in before
	    try
	    {
		    // Get the associated member to the sub claim
		    $member = \IPS\Db::i()->select( '*', 'oidc_members', array( 'sub=?', $token->sub ) )->first();

		    // Try and load the member
		    $member = \IPS\Member::load( $member['member_id'] );

		    // We don't have a member with that ID
		    if ( !$member->member_id )
		    {
		    	// Get the user's email
			    $email = $oidc->requestUserInfo( 'email' );

				// Create new member
			    $member = $this->getMember( $email );
		    }
	    }

	    // No SSO link has been created
	    catch ( \UnderflowException $exception )
	    {
		    // Get the user's email
		    $email = $oidc->requestUserInfo( 'email' );

		    // Create/update user in IPB
		    $member = $this->getMember( $email );
	    }

	    // Create login success method
	    $success = new \IPS\Login\Success( $member, $this->loginHandler, $provider->remember_me ? TRUE : FALSE, FALSE );
	    $success->process();

	    // Update their SSO login link
	    \IPS\Db::i()->insert( 'oidc_members', array( 'member_id' => $member->member_id, 'sub' => $token->sub, 'id_token' => $oidc->getIdToken(), 'access_token' => $oidc->getAccessToken(), 'session_id' => session_id() ), TRUE );

	    // Redirect to previous page
	    \IPS\Output::i()->redirect( \IPS\Http\Url::internal( '' )->setQueryString( '_fromLogin', 1 ) );
    }

	/**
	 * Load the member by email or create a new one
	 *
	 * @param $email
	 *
	 * @return \IPS\Member
	 */
    protected function getMember( $email )
    {
	    // Try and create an account
	    try
	    {
	    	// Try and see if we even have a user with that email
		    $member = \IPS\Member::load( $email, 'email' );

		    // If we don't have a member
		    if ( !$member->member_id )
		    {
		    	// Create an account
			    $member = $this->loginHandler->createNewAccount( $email );
		    }

		    // Return the member
		    return $member;
	    }

	    // Unable to create account
	    catch ( \IPS\Login\Exception $exception )
	    {
		    // Log the exception
		    \IPS\Log::log( $exception, 'oidc' );

		    // Redirect to error page
		    \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=error', 'front', 'oidc_error' )->setQueryString( array( 'code' => $exception->getCode(), 'description' => $exception->getMessage() ) ) );
	    }
    }
}