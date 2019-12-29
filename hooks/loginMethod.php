//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_loginMethod extends _HOOK_CLASS_
{
	/**
	 * Log a user out
	 *
	 * @param	\IPS\Http\Url	$redirectUrl	The URL the user will be redirected to after logging out
	 * @return	void
	 */
	static public function logout( \IPS\Http\Url $redirectUrl=NULL )
	{
        // Clear our auth0 cookie
        \IPS\Request::i()->setCookie( 'auth0_uid', NULL );
        \IPS\Request::i()->setCookie( 'auth0_silentAuth', 1 );

        // Remove all active login link sessions
        \IPS\Db::i()->update( 'auth0_login_links', array( 'token_session_active' => 0 ), array( 'token_session_active=? AND token_member=?', 1, \IPS\Member::loggedIn()->member_id ) );

        // Logout of Invision
        parent::logout( NULL );

        // If logging out of Auth0 too
        if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_full_logout'] )
        {
            // Create a redirect url to auth0
            $logout = \IPS\Http\Url::external( 'https://' . \IPS\auth0\Manager\Configuration::i()->domain . '/v2/logout' )->setQueryString( array(
                'client_id' => \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['client_id'],
                'returnTo' => \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_logout_redirect']
            ) );

            // Redirect to auth0
            \IPS\Output::i()->redirect( $logout );
        }
	}

    /**
     * Authenticate
     *
     * @param	\IPS\Login\Handler\NULL	$onlyCheck	If provided, will only check the given method
     * @return	\IPS\Login\Success|NULL
     * @throws	\IPS\Login\Exception
     */
    public function authenticate( \IPS\Login\Handler $onlyCheck = NULL )
    {
        // Try and follow standard auth process
        try
        {
            // Call parent
            return parent::authenticate( $onlyCheck );
        }

        // Catch any exceptions
        catch ( \IPS\Login\Exception $exception )
        {
            // We want to catch our specific exception
            if ( $exception->getCode() === \IPS\auth0\Login\Exception::AUTH0_CREATE_LOCAL_LOGIN_LINK )
            {
                // Redirect user to link screen
                \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=link', 'front', 'auth0_link' ), '', 303 );
            }

            // User still needs to validate their email
            elseif ( $exception->getCode() === \IPS\auth0\Login\Exception::AUTH0_VALIDATE_EMAIL AND \IPS\Settings::i()->auth0_settings_registration_email_verification )
            {
                // Redirect user to verify screen
                \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=verify', 'front', 'auth0_verify' ) );
            }

            // Not an auth0 exception
            else
            {
                // Call parent
                return parent::authenticate( $onlyCheck );
            }
        }
    }
}