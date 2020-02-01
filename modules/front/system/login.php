<?php

namespace IPS\auth0\modules\front\system;

use Auth0\SDK\Exception\CoreException;
use Auth0\SDK\Exception\InvalidTokenException;
use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * login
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
        \IPS\Session::i()->setLocation( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login', 'front', 'auth0_login' ), array(), 'loc_logging_in' );

        // Redirect to login page
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=start', 'front', 'auth0_start' ) );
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
        $handler = \IPS\auth0\Manager\Configuration::i()->loginHandler;

        // If we dont have a handler enabled
        if ( $handler AND $handler->enabled )
        {
            // Get our auth0 domain
            $domain = \IPS\Http\Url::external( $handler->settings['auth0_domain'] );
            $domain = $domain->setScheme( 'https' );
            $domain = $domain->setPath( '/' );

            // Try and authenticate
            try
            {
                // Start authentication flow
                $oidc = new OpenIDConnectClient( $domain->__toString(), $handler->settings['auth0_client_id'], $handler->settings['auth0_client_secret'] );
                $oidc->addScope( array( 'profile', 'email', 'openid' ) );
                $oidc->redirectURL = \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=start', 'front' )->__toString();
                $oidc->authenticate();

                // Get the email
                $email = $oidc->requestUserInfo( 'email' );

                // Check if we have someone logged in already
                if ( \IPS\Member::loggedIn()->member_id )
                {
                    // Log them out
                    \IPS\Login::logout();
                }

                // Try and load the member
                $member = \IPS\Member::load( $email, 'email' );

                // We don't have a member with that ID
                if ( !$member->member_id )
                {
                    // Try and create an account
                    try
                    {
                        // Create an account
                        $member = $handler->createAccount( NULL, $email );

                        // Login the member
                        \IPS\Session::i()->setMember( $member );

                        // Forward to the completion page
                        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=core&module=system&controller=register&do=complete' ) );
                    }

                    // Unable to create account
                    catch ( \IPS\Login\Exception $exception )
                    {
                        // Log the exception
                        \IPS\Log::log( $exception, 'auth0' );

                        // Redirect to error page
                        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=error', 'front', 'auth0_error' )->setQueryString( array( 'code' => $exception->getCode(), 'description' => $exception->getMessage() ) ) );
                    }
                }

                // We have a member
                {
                    // Log our user in
                    \IPS\Session::i()->setMember( $member );
                }

                // Redirect to previous page
                \IPS\Output::i()->redirect( \IPS\Http\Url::internal( '' )->setQueryString( '_fromLogin', 1 ) );
            }

            // Catch our errors
            catch ( OpenIDConnectClientException $exception )
            {
                // Log the exception
                \IPS\Log::log( $exception, 'auth0' );

                // Redirect to error page
                \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=error', 'front', 'auth0_error' )->setQueryString( array( 'code' => $exception->getCode(), 'description' => $exception->getMessage() ) ) );
            }
        }

        // No handler or its not enabled
        else
        {
            // Redirect to error page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=error', 'front', 'auth0_error' )->setQueryString( array( 'code' => '1', 'description' => 'auth0_error_login_handler_disabled' ) ) );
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
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'auth0_error' );
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'system' )->error( \IPS\Request::i()->code, \IPS\Request::i()->description );
    }
}