//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class okta_hook_logout extends _HOOK_CLASS_
{
	/**
	 * Log a user out
	 *
	 * @param	\IPS\Http\Url	$redirectUrl	The URL the user will be redirected to after logging out
	 * @return	void
	 */
	static public function logout( \IPS\Http\Url $redirectUrl=NULL )
	{
	    // Save member who is logging out
		$member = \IPS\Member::loggedIn();

		// Logout out of system
		parent::logout( $redirectUrl );

		// Try and get logout url
		try
		{
            // Load provider
            $provider = \IPS\okta\Integration\Provider::load( \IPS\okta\Manager\Configuration::i()->loginHandler->settings['okta_provider'] );

			// Do we have a specific logout url
			if ( $provider->getLogoutUrl() )
			{
				// Compose our logout URL
				$logout = \IPS\Http\Url::external( $provider->getLogoutUrl() );

				// If we are appending the ID token
				if ( $provider->logout_url_id_token AND $member->oidcLoginLink() )
				{
					// Add our ID token to the URL
					$logout = \IPS\Http\Url::external( $provider->getLogoutUrl() )->setQueryString( array( $provider->logout_url_id_token_parameter => $member->oidcLoginLink()['id_token'] ) );
				}

				// Redirect
				\IPS\Output::i()->redirect( $logout );
			}
		}

		// Unable to load provider
        catch ( \OutOfRangeException $exception ) {}
	}
}
