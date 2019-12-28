//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_front extends _HOOK_CLASS_
{

	/**
	 * Read Session
	 *
	 * @param	string	$sessionId	Session ID
	 * @return	string
	 */
	public function read( $sessionId )
	{
	    // Get results
        $result = \call_user_func_array( 'parent::read', \func_get_args() );

        // If we have a member
        if( $this->member->member_id )
        {
            // Return the session
            return $result;
        }

        // Attempt auth0 cookie based login
        if ( isset( \IPS\Request::i()->cookie['auth0_uid'] ) )
        {
            // Try and load the member
            try
            {
                // Get login link
                $token_member = \IPS\Db::i()->select( 'token_member', 'auth0_login_links', array( 'token_identifier=?', \IPS\Request::i()->cookie['auth0_uid'] ) )->first();

                // Try and load the member
                $member = \IPS\Member::load( (int) $token_member );

//                // If we get a member
//                if ( $member->member_id )
//                {
//                    // We successfully loaded a member
//                    $this->member = $member;
//                    $this->setMember( $this->member );
//
//                    // Get the members device
//                    $device = \IPS\Member\Device::loadOrCreate( $this->member );
//                    $device->anonymous = 0;
//                    $device->updateAfterAuthentication( TRUE, \IPS\Login\Handler::findMethod( 'IPS\auth0\Login\Handler\Auth0' ) );
//                }
            }

            // Unable to find member link
            catch ( \UnderflowException $e )
            {
                // Unset the cookie so we dont fire again
                \IPS\Request::i()->setCookie( 'auth0_uid', NULL );
            }
        }

        // Return the results
        return $result;
	}
}