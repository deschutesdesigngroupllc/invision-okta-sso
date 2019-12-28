//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_request extends _HOOK_CLASS_
{
	/**
	 * Clear login cookies
	 *
	 * @return	void
	 */
	public function clearLoginCookies()
	{
	    // Clear our auth0 cookies
        $this->setCookie( 'auth0_id', NULL );

        // Clear all cookies
		return parent::clearLoginCookies();
	}

}
