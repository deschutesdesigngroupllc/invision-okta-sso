<?php

namespace IPS\auth0\Manager;

use Auth0\SDK\API\Authentication;
use Auth0\SDK\API\Management;
use Auth0\SDK\Exception\ApiException;
use GuzzleHttp\Exception\ClientException;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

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
        $this->domain = $this->loginHandler->settings['auth0_domain'];

        // Set up our APIs
        $this->setUpAuthenticationApi();
        $this->setUpManagementApi();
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
            $this->loginHandler->settings['auth0_client_id'],
            $this->loginHandler->settings['auth0_client_secret'],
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
                $this->clientCredentials = $this->authentication->client_credentials( array(
                    'client_id' => $this->loginHandler->settings['auth0_api_client_id'],
                    'client_secret' => $this->loginHandler->settings['auth0_api_client_secret'],
                    'audience' => $this->loginHandler->settings['auth0_api_identifier'] )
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

        // Return management api
        return $this->management;
    }
}