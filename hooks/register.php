//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class okta_hook_register extends _HOOK_CLASS_
{
	/**
	 * Register
	 *
	 * @return	void
	 */
	protected function manage()
	{
		// Try and get logout url
		try
		{
			// Load provider
			$provider = \IPS\okta\Integration\Provider::load( \IPS\okta\Manager\Configuration::i()->loginHandler->settings[ 'okta_provider' ] );

			// Do we have a specific registration url
			if ( $provider->getRegistrationUrl() )
			{
				// Compose our registration URL
				$register = \IPS\Http\Url::external( $provider->getRegistrationUrl() );

				// Redirect to registration link
				\IPS\Output::i()->redirect( \IPS\Http\Url::external( $register ) );
			}
		}

		// Unable to load provider
        catch ( \OutOfRangeException $exception ) {}

        // Redirect to login page
        \IPS\Output::i()->redirect( \IPS\Http\Url::internal( 'app=okta&module=system&controller=login', 'front', 'okta_login' ) );
    }
}
