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
	    // Logout of Invision
        parent::logout( NULL );

        // If logging out of Auth0 too
        if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_full_logout'] )
        {
            // Create a redirect url to auth0
            $logout = \IPS\Http\Url::external( 'https://' . \IPS\auth0\Manager\Configuration::i()->domain . '/v2/logout' )->setQueryString( array(
                'client_id' => \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_client_id'],
                'returnTo' => \IPS\Http\Url::external( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_logout_redirect'] )
            ) );

            // Redirect to auth0
            \IPS\Output::i()->redirect( $logout );
        }
	}
}