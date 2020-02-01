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
        // Redirect to login page
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login', 'front', 'auth0_login' ) );
    }
}
