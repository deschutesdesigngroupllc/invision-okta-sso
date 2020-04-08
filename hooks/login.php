//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class oidc_hook_login extends _HOOK_CLASS_
{
	/**
	 * Log In
	 *
	 * @return	void
	 */
	protected function manage()
	{
		// Redirect to login page
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login', 'front', 'oidc_login' ) );
	}
}
