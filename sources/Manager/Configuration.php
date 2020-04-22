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
     * OIDC Provider
     *
     * @var |null
     */
    public $provider = NULL;

    /**
     * Constructor
     *
     * _Configuration constructor.
     */
    public function __construct()
    {
        // Find our login handler
        $this->loginHandler = \IPS\Login\Handler::findMethod( 'IPS\oidc\Login\Handler\OIDC' );

        // Get our domain
        $this->provider = $this->loginHandler->settings['oidc_provider'];
    }

	/**
	 * Get the Provider
	 *
	 * @return |null
	 */
    public function getProvider()
    {
    	// Return the provider
	    return $this->provider;
    }

	/**
	 * Get the Client ID
	 *
	 * @return mixed
	 */
    public function getClientId()
    {
	    // Return the scopes
	    return $this->loginHandler->settings['oidc_client_id'];
    }

	/**
	 * Get the Client Secret
	 *
	 * @return mixed
	 */
    public function getClientSecret()
    {
	    // Return the scopes
	    return $this->loginHandler->settings['oidc_client_secret'];
    }

	/**
	 * Get the requested scopes
	 *
	 * @return mixed
	 */
    public function getScopes()
    {
    	// Return the scopes
	    return $this->loginHandler->settings['oidc_scopes'];
    }

	/**
	 * Get the redirect URL
	 *
	 * @return mixed
	 */
    public function getRedirectUrl()
    {
    	// Return the redirect URL
	    return $this->loginHandler->redirectUrl()->__toString();
    }

	/**
	 * Return the certificate
	 *
	 * @return mixed
	 */
    public function getCertificate()
    {
    	// Return the certificate
	    return $this->loginHandler->settings['oidc_certificate_path'];
    }

	/**
	 * @param  OpenIDConnectClient  $oidc
	 */
    public function processLogin( OpenIDConnectClient $oidc )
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

	    // Update their SSO login link
	    \IPS\Db::i()->insert( 'oidc_members', array( 'member_id' => $member->member_id, 'sub' => $token->sub, 'id_token' => $oidc->getIdToken(), 'access_token' => $oidc->getAccessToken() ), TRUE );

	    // Create login success method
	    $success = new \IPS\Login\Success( $member, $this->loginHandler, FALSE, FALSE );
	    $success->process();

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