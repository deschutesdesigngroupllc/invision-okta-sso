//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_member extends _HOOK_CLASS_
{
	/**
	 * Profile Sync
	 *
	 * @return	array
	 */
	public function profileSync()
	{
	    // Fire parent sync
		$return = parent::profileSync();

        // If we are updating profile information
        if ( \IPS\auth0\Manager\Configuration::i()->loginHandler->settings['auth0_api_sync_users'] )
        {
            // Update the user's data
            \IPS\auth0\Manager\Helper::updateUserData( $this );
        }

        // Return
        return $return;
	}
}
