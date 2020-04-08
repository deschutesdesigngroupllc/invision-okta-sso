<?php

namespace IPS\oidc\Manager;

/* To prevent PHP errors (extending class does not exist) revealing path */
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
}