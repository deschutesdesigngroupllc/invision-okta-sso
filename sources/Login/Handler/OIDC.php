<?php

namespace IPS\oidc\Login\Handler;

/* To prevent PHP errors (extending class does not exist) revealing path */

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

class _OIDC extends \IPS\Login\Handler
{
    /**
     * @brief    Can we have multiple instances of this handler?
     */
    public static $allowMultiple = FALSE;

    /**
     * Get title
     *
     * @return    string
     */
    public static function getTitle()
    {
        // The login handler title
        return 'oidc_login_handler';
    }

    /**
     * Get type
     *
     * @return	int
     */
    public function type()
    {
        // Return the login handler type
        return \IPS\Login::TYPE_USERNAME_PASSWORD;
    }

	/**
	 * Get auth type
	 *
	 * @return	int
	 */
	public function authType()
	{
		// Return the login handler type
		return \IPS\Login::AUTH_TYPE_EMAIL;
	}

    /**
     * ACP Settings Form
     *
     * @return	array	List of settings to save - settings will be stored to core_login_methods.login_settings DB field
     * @code
     * @return array( 'savekey'    => new \IPS\Helpers\Form\[Type]( ... ), ... );
     * @endcode
     */
    public function acpForm()
    {
    	// Add the OIDC header
        $return[] = array( 'login_handler_oauth_settings', \IPS\Member::loggedIn()->language()->addToStack( 'oidc_login_handler_info', FALSE, array( 'sprintf' => array( \IPS\oidc\Manager\Configuration::i()->redirectUrl ) ) ) );

	    // Choose our OIDC provider
        $return['oidc_provider'] = new \IPS\Helpers\Form\Node( 'oidc_provider', isset( $this->settings['oidc_provider'] ) ? $this->settings['oidc_provider'] : 0, TRUE, array( 'class' => 'IPS\oidc\Integration\Provider', 'subnodes' => FALSE, 'permissionCheck' => function() { return TRUE; } ) );

        // Return the form settings
        return $return;
    }

    /**
     * Save Handler Settings
     *
     * @param	array	$values	Values from form
     * @return	array
     */
    public function acpFormSave( &$values )
    {
	    // Format our save values
        $return = parent::acpFormSave( $values );

        // Set the OIDC provider
	    $return['oidc_provider'] = $return['oidc_provider']->id;

        // Return the settings
        return $return;
    }

	/**
	 * Test Settings
	 *
	 * @return	bool
	 * @throws	\LogicException
	 */
	public function testSettings()
	{
		// Try and perform our test
		try
		{
			// Call test
			$test = \IPS\oidc\Integration\Provider::load( $this->settings['oidc_provider'] )->testSettings();

			// If test didnt pass
			if ( !$test )
			{
				// Throw error
				throw new \LogicException( \IPS\Member::loggedIn()->language()->addToStack( 'oidc_error_test' ) );
			}

			// Return
			return $test;
		}

		// We got an error
		catch ( \Exception $exception )
		{
			// Throw exception
			throw new \LogicException( \IPS\Member::loggedIn()->language()->addToStack( 'oidc_error_test' ) );
		}
	}

	/**
	 * Can this handler process a password change for a member?
	 *
	 * @return	bool
	 */
	public function canChangePassword( \IPS\Member $member )
	{
		// Prevent changing password
		return FALSE;
	}

	/**
	 * Create new IPB account from email
	 *
	 * @param $email
	 *
	 * @return mixed
	 */
	public function createNewAccount( $email )
	{
		// Create new account
		return $this->createAccount( NULL, $email );
	}
}