<?php

namespace IPS\oidc\modules\front\system;

use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * Login
 */
class _login extends \IPS\Dispatcher\Controller
{
    /**
	 * Start Authentication Process
	 *
	 * @return	void
	 */
	protected function manage()
	{
        // Do not cached version of this page
        \IPS\Request::i()->setCookie( 'noCache', 1 );

        // Set session login
        \IPS\Session::i()->setLocation( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login', 'front', 'oidc_login' ), array(), 'loc_logging_in' );

        // Redirect to login page
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=start', 'front', 'oidc_start' ) );
	}

    /**
     * Login
     *
     * Perform OIDC Authorization Code Flow
     *
     * @throws \Jumbojett\OpenIDConnectClientException
     */
	protected function start()
    {
        // Get our login handler
        $handler = \IPS\oidc\Manager\Configuration::i()->loginHandler;

        // If we dont have a handler enabled
        if ( $handler AND $handler->enabled )
        {
            // Try and authenticate
            try
            {
            	// Get our selected provider
	            $provider = \IPS\oidc\Integration\Provider::load( $handler->settings['oidc_provider'] );

                // Start authentication flow
                $oidc = new OpenIDConnectClient(
                	$provider->getProvider(),
	                $provider->getClientId(),
	                $provider->getClientSecret()
                );

                // Add scopes
                $oidc->addScope( $provider->getScopes() );

	            // Set SSL settings
	            $oidc->setVerifyHost( $provider->setVerifyHost() );
	            $oidc->setVerifyPeer( $provider->setVerifyPeer() );

	            // If we are using a custom certificate
	            if ( $provider->getCertificate() )
	            {
		            // Set the cert path
		            $oidc->setCertPath( $provider->getCertificatePath() );
	            }

	            // Set redirect URL
	            $oidc->setRedirectURL( \IPS\oidc\Manager\Configuration::i()->redirectUrl );

                // Process authorization and authentication
	            $oidc->authenticate();

	            // Process the login
				\IPS\oidc\Manager\Configuration::i()->processLogin( $oidc );
            }

            // Catch our errors
            catch ( OpenIDConnectClientException $exception )
            {
                // Log the exception
                \IPS\Log::log( $exception, 'oidc' );

                // Redirect to error page
                \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=error', 'front', 'oidc_error' )->setQueryString( array( 'code' => $exception->getCode(), 'description' => $exception->getMessage() ) ) );
            }
        }

        // No handler or its not enabled
        else
        {
            // Log the exception
            \IPS\Log::log( 'oidc_error_login_handler_disabled', 'oidc' );

            // Redirect to error page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=error', 'front', 'oidc_error' )->setQueryString( array( 'code' => '1', 'description' => 'oidc_error_login_handler_disabled' ) ) );
        }
    }

    /**
     * Display Error
     *
     * Shows an error that occurred during the oauth flow
     *
     * @return	void
     */
    protected function error()
    {
        // Output our error
        \IPS\Output::i()->bodyClasses[] = 'ipsLayout_minimal';
        \IPS\Output::i()->sidebar['enabled'] = FALSE;
        \IPS\Output::i()->pageCaching = FALSE;
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'oidc_error' );
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'system' )->error( \IPS\Request::i()->code, \IPS\Request::i()->description );
    }
}