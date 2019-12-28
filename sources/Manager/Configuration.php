<?php

namespace IPS\auth0\Manager;

use Auth0\SDK\Auth0;
use Auth0\SDK\API\Authentication;
use Auth0\SDK\API\Management;
use Auth0\SDK\Exception\ApiException;
use Auth0\SDK\Exception\CoreException;
use GuzzleHttp\Exception\ClientException;

class _Configuration extends \IPS\Patterns\Singleton
{
    /**
     * Auth0 Login Handler
     *
     * @var null
     */
    public $loginHandler = NULL;

    /**
     * Auth0 Domain
     *
     * @var |null
     */
    public $domain = NULL;

    /**
     * Authentication API
     *
     * @var null
     */
    public $authentication = NULL;

    /**
     * Management API
     *
     * @var null
     */
    public $management = NULL;

    /**
     * Constructor
     *
     * _Configuration constructor.
     */
    public function __construct()
    {
        // Find our login handler
        $this->loginHandler = \IPS\Login\Handler::findMethod( 'IPS\auth0\Login\Handler\Auth0' );

        // Get our domain
        $this->domain = $this->loginHandler->settings['auth0_custom_domain'] ?: $this->loginHandler->settings['auth0_domain'] ;

        // Set up our APIs
        $this->setUpAuthenticationApi();
        $this->setUpManagementApi();
    }

    /**
     * Auth0
     *
     * Creates our Auth0 object that we use to make all authentication
     * and authorization calls.
     *
     * @return Auth0
     * @throws \Auth0\SDK\Exception\CoreException
     */
    public function auth0()
    {
        // Set our approved token issuers
        $domain = \IPS\Http\Url::external( \IPS\auth0\Manager\Configuration::i()->domain );
        $domain = $domain->setScheme( 'https' );
        $domain = $domain->setPath( '/' );
        $issuer = array( $domain->__toString() );

        // Try and create Auth0 handler
        try
        {
            // Create our auth0 handler
            return new Auth0([
                'domain' => $this->domain,
                'client_id' => $this->loginHandler->settings['client_id'],
                'client_secret' => $this->loginHandler->settings['client_secret'],
                'redirect_uri' => \IPS\Settings::i()->base_url . 'applications/auth0/interface/callback/',
                'scope' => implode( ' ', $this->loginHandler->scopesToRequest() ),
                'persist_id_token' => true,
                'persist_access_token' => true,
                'persist_refresh_token' => true,
                'id_token_iss' => $issuer
            ]);
        }

        // Catch exceptions
        catch ( CoreException $e )
        {
            // Log error
            \IPS\Log::log( $e, 'auth0' );
        }
    }

    /**
     * Generate State
     *
     * Generates a state string that we use during the standard
     * OAuth2 authorization code flow
     *
     * @param \IPS\Login|NULL $login
     *
     * @return string
     */
    public function generateState( \IPS\Http\Url $redirectTo = NULL )
    {
        // Create our state
        return $this->loginHandler->id . '-' . base64_encode( $redirectTo ) . '-' . \IPS\Session::i()->csrfKey;
    }

    /**
     * Authentication API
     *
     * Set ups the authentication API
     *
     * @return Authentication|null
     */
    protected function setUpAuthenticationApi()
    {
        // Set up auth API
        $this->authentication = new Authentication(
            $this->domain,
            $this->loginHandler->settings['client_id'],
            $this->loginHandler->settings['client_secret'],
            $this->domain
        );

        // Return the API
        return $this->authentication;
    }

    /**
     * Cached Client Credentials
     *
     * @var array
     */
    public $clientCredentials = array();

    /**
     * Management API
     *
     * Perform the client credentials auth request to obtain an
     * access token for the management API.
     *
     * @param bool $refresh
     *
     * @return Management|null
     * @throws \GuzzleHttp\Exception\ClientException
     * @throws \Auth0\SDK\Exception\ApiException
     */
    public function setUpManagementApi( $refresh=FALSE )
    {
        // If we haven't fetched the client credentials yet
        if ( empty( $this->clientCredentials ) OR $refresh == TRUE )
        {
            // Try and get client credentials
            try
            {
                // Fetch our client credentials
                $this->clientCredentials = $this->authentication->client_credentials(
                    array( 'client_id' => \IPS\Settings::i()->auth0_settings_api_client_id,
                        'client_secret' => \IPS\Settings::i()->auth0_settings_api_client_secret,
                        'audience' => \IPS\Settings::i()->auth0_settings_api_identifier )
                );
            }

            // Catch any errors
            catch ( ClientException $e )
            {
                // Log errors
                \IPS\Log::log( $e, 'auth0' );
            }

            catch ( ApiException $e )
            {
                // Log errors
                \IPS\Log::log( $e, 'auth0' );
            }
        }

        // Make sure we have some client credentials
        if ( !empty( $this->clientCredentials ) )
        {
            // Try and set up management API
            try
            {
                // Set up management API
                $this->management = new Management(
                    $this->clientCredentials['access_token'],
                    $this->domain
                );
            }

            // Unable to set up
            catch ( ClientException $e )
            {
                // Log errors
                \IPS\Log::log( $e, 'auth0' );
            }
        }

        // Return managment api
        return $this->management;
    }

    /**
     * Perform Silent Authentication
     *
     * Performs a silent authentication request checking to see
     * if the member is logged in to the central identity provider
     */
    public function performSilentAuthentication()
    {
        // If we have no logged in member
        if ( !\IPS\Member::loggedIn()->member_id )
        {
            // If were not coming from the silent or perform a link
            if ( \IPS\Request::i()->cookie['auth0_silentAuth'] AND !isset( \IPS\Request::i()->cookie['auth0_link'] ) AND !isset( \IPS\Request::i()->cookie['auth0_uid'] ) )
            {
                // Perform a silent authentication request
                //\IPS\auth0\Manager\Configuration::i()->auth0()->login( \IPS\auth0\Manager\Configuration::i()->generateState( \IPS\Request::i()->url() ), NULL, array( 'prompt' => 'none' ) );
            }

            // Perform silent auth with next request
            \IPS\Request::i()->setCookie( 'auth0_silentAuth', 1 );
        }
    }
}