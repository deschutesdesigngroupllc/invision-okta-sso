//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_register extends _HOOK_CLASS_
{
	/**
	 * Register
	 *
	 * @return	void
	 */
	protected function manage()
	{
	    // Generate a new login handler
        $login = new \IPS\Login( \IPS\Http\Url::internal( "app=core&module=system&controller=login", 'front', 'login' ) );

		// Forward to authorization endpoint
        \IPS\auth0\Manager\Configuration::i()->auth0()->login( \IPS\auth0\Manager\Configuration::i()->generateState( $login->url ) );
    }
}
