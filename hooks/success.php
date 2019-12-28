//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_success extends _HOOK_CLASS_
{
	/**
	 * Process the login - set the session data, and send required cookies
	 *
	 * @return	void
	 */
	public function process()
	{
	    // Set auth0 id
        \IPS\Request::i()->setCookie( 'auth0_uid', $this->handler->userId( $this->member ) );

        // Call parent
		return parent::process();
	}

}
