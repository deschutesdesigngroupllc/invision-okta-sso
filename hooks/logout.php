//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class oidc_hook_logout extends _HOOK_CLASS_
{
	/**
	 * Log a user out
	 *
	 * @param	\IPS\Http\Url	$redirectUrl	The URL the user will be redirected to after logging out
	 * @return	void
	 */
	static public function logout( \IPS\Http\Url $redirectUrl=NULL )
	{
		// Logout out of system
		parent::logout( $redirectUrl );

		// Do we have a specific logout url
		$url = \IPS\oidc\Manager\Configuration::i()->loginHandler->settings['oidc_logout_url'];
		if ( isset( $url ) AND $url != NULL )
		{
			// Redirect to logout link
			\IPS\Output::i()->redirect( \IPS\Http\Url::external( $url ) );
		}
	}
}
