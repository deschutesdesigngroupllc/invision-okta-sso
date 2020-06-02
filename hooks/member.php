//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class oidc_hook_member extends _HOOK_CLASS_
{
	/**
     * Get the member's OIDC login link
     *
	 * @return |null
	 */
	public function oidcLoginLink()
    {
        // Try and get the memebrs OIDC login link
	    try
	    {
            // Load the SSO link
            $link = \IPS\Db::i()->select( '*', 'oidc_members', array( 'member_id=?', $this->member_id ) )->first();

            // Return the link
            return $link;
	    }

	    // Unable to find the link
        catch ( \UnderflowException $exception ) {}

        // Return nothing
        return NULL;
    }
}
