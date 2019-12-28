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
        if ( \IPS\Settings::i()->auth0_settings_sync_profile_information )
        {
            // Update the user's data
            \IPS\auth0\Manager\Helper::updateUserData( $this );
        }

        // Return
        return $return;
	}
}
