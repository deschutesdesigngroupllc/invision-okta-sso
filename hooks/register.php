//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class oidc_hook_register extends _HOOK_CLASS_
{
	/**
	 * Register
	 *
	 * @return	void
	 */
	protected function manage()
	{
	    // Do we have a specific registration url
		$url = \IPS\oidc\Manager\Configuration::i()->loginHandler->settings['oidc_register_url'];
        if ( isset( $url ) AND $url != NULL )
		{
			// Redirect to registration link
			\IPS\Output::i()->redirect( \IPS\Http\Url::external( $url ) );
		}

        // No specific link
		else
		{
			// Redirect to login page
			\IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login', 'front', 'oidc_login' ) );
		}
    }
}
