//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_login extends _HOOK_CLASS_
{
	/**
	 * Log In
	 *
	 * @return	void
	 */
	protected function manage()
	{
	    // Check if we have an error in the oauth flow
        if ( isset( \IPS\Request::i()->error ) AND \IPS\Request::i()->error != NULL )
        {
            // Redirect to our error page
            \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=error', 'front', 'auth0_error' )->setQueryString( array( 'error' => \IPS\Request::i()->error, 'error_description' =>  \IPS\Request::i()->error_description ) ) );
        }

        // Continue the login flow
		return parent::manage();
	}
}