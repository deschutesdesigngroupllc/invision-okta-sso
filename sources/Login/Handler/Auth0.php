<?php

namespace IPS\auth0\Login\Handler;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
    header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
    exit;
}

class _Auth0 extends \IPS\Login\Handler\OAuth2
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
        return 'auth0_login_handler';
    }

	/**
	 * Get the button color
	 *
	 * @return	string
	 */
	public function buttonColor()
	{
		// Button collor
		return '#4285F4';
	}

	/**
	 * Get the button icon
	 *
	 * @return	string
	 */
	public function buttonIcon()
	{
		// Button icon
		return 'server';
	}

	/**
	 * Get button text
	 *
	 * @return	string
	 */
	public function buttonText()
	{
		// Return the button text
		return 'auth0_login_handler';
	}

    /**
     * Get type
     *
     * @return	int
     */
    public function type()
    {
        // Return the login handler type
        return \IPS\Login::TYPE_BUTTON;
    }

	/**
	 * Grant Type
	 *
	 * @return	string
	 */
	protected function grantType()
	{
		// Return the authorization grant type
		return 'authorization_code';
	}

	/**
	 * Authorization Endpoint
	 *
	 * @param	\IPS\Login	$login	The login object
	 * @return	\IPS\Http\Url
	 */
	protected function authorizationEndpoint( \IPS\Login $login )
	{
		// Get the saved auth endpoint
		$domain = \IPS\Http\Url::external( $this->settings['auth0_domain'] );
		$domain = $domain->setScheme( 'https' );
		$domain = $domain->setPath( '/authorize' );

		// Return the authorization endpoint
		return \IPS\Http\Url::external( $domain->__toString() );
	}

	/**
	 * Token Endpoint
	 *
	 * @return	\IPS\Http\Url
	 */
	protected function tokenEndpoint()
	{
		// Get the saved auth endpoint
		$domain = \IPS\Http\Url::external( $this->settings['auth0_domain'] );
		$domain = $domain->setScheme( 'https' );
		$domain = $domain->setPath( '/token' );

		//  Return the token endpoint
		return \IPS\Http\Url::external( $domain->__toString() );
	}

	/**
	 * Get authenticated user's identifier (may not be a number)
	 *
	 * @param	string	$accessToken	Access Token
	 * @return	string
	 */
	protected function authenticatedUserId( $accessToken )
	{
		// Return the user data
		return $this->_userData( $accessToken )['sub'];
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
    	// Get parent form
	    echo "<pre>"; print_r(parent::acpForm()); exit;

    	// Add the auth0 header
        $return[] = array( 'login_handler_oauth_settings', \IPS\Member::loggedIn()->language()->addToStack( 'auth0_login_handler_info', FALSE, array( 'sprintf' => array( \IPS\Http\Url::internal( 'app=auth0&module=system&controller=login&do=start', 'front' )->__toString() ) ) ) );

        // Add the auth0 header
        $return[] = array( 'auth0_login_handler_settings', 'auth0_login_handler_settings_message' );

        // Our auth0 specific settings
        $return['auth0_domain'] = new \IPS\Helpers\Form\Url( 'auth0_domain', isset( $this->settings['auth0_domain'] ) ? (string) \IPS\Http\Url::external( $this->settings['auth0_domain'] ) : NULL, TRUE, array( 'placeholder' => 'https://www.example.auth0.com/' ) );
        $return['auth0_client_id'] = new \IPS\Helpers\Form\Text( 'auth0_client_id', isset( $this->settings['auth0_client_id'] ) ? $this->settings['auth0_client_id'] : NULL, TRUE );
		$return['auth0_client_secret'] = new \IPS\Helpers\Form\Text( 'auth0_client_secret', isset( $this->settings['auth0_client_secret'] ) ? $this->settings['auth0_client_secret'] : NULL, NULL, array(), NULL, NULL, NULL, 'auth0_client_secret' );
        $return['auth0_logout_redirect'] = new \IPS\Helpers\Form\Url( 'auth0_logout_redirect', isset( $this->settings['auth0_logout_redirect'] ) ? $this->settings['auth0_logout_redirect'] : NULL, TRUE, array( 'placeholder' => 'https://www.example.com/' ) );
        $return['auth0_client_secret_base64'] = new \IPS\Helpers\Form\YesNo( 'auth0_client_secret_base64', $this->settings['auth0_client_secret_base64'], FALSE );
        $return['auth0_jwt_signing_signature'] = new \IPS\Helpers\Form\Radio( 'auth0_jwt_signing_signature', $this->settings['auth0_jwt_signing_signature'], FALSE, array( 'options' => array( 'HS256' => 'HS256', 'RS256' => 'RS256' ) ) );
        $return['auth0_full_logout'] = new \IPS\Helpers\Form\YesNo( 'auth0_full_logout', $this->settings['auth0_full_logout'], FALSE );

        // Add the auth0 header
        $return[] = array( 'auth0_api_header', 'auth0_api_message' );

        // API Credentials
        $return['auth0_api_client_id'] = new \IPS\Helpers\Form\Text( 'auth0_api_client_id', isset( $this->settings['auth0_api_client_id'] ) ? $this->settings['auth0_api_client_id'] : NULL, TRUE );
        $return['auth0_api_client_secret'] = new \IPS\Helpers\Form\Text( 'auth0_api_client_secret', isset( $this->settings['auth0_api_client_secret'] ) ? $this->settings['auth0_api_client_secret'] : NULL, NULL, array(), NULL, NULL, NULL, 'auth0_api_client_secret' );
        $return['auth0_api_identifier'] = new \IPS\Helpers\Form\Text( 'auth0_api_identifier', isset( $this->settings['auth0_api_identifier'] ) ? $this->settings['auth0_api_identifier'] : NULL, TRUE, array( 'placeholder' => 'https://example.auth0.com/api/v2/') );
        $return['auth0_api_sync_users'] = new \IPS\Helpers\Form\YesNo( 'auth0_api_sync_users', isset( $this->settings['auth0_api_sync_users'] ) ? $this->settings['auth0_api_sync_users'] : NULL );
        $return['auth0_api_sync_users_overwrite'] = new \IPS\Helpers\Form\YesNo( 'auth0_api_sync_users_overwrite', isset( $this->settings['auth0_api_sync_users_overwrite'] ) ? $this->settings['auth0_api_sync_users_overwrite'] : NULL );
        $return['auth0_api_delete_users'] = new \IPS\Helpers\Form\YesNo( 'auth0_api_delete_users', isset( $this->settings['auth0_api_delete_users'] ) ? $this->settings['auth0_api_delete_users'] : NULL );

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

        // Auth0 settings
        $return['auth0_domain'] = (string) preg_replace('/^www\./', '', $return['auth0_domain']->data['host'] );
        $return['auth0_logout_redirect'] = (string) $return['auth0_logout_redirect'];

        // Return the settings
        return $return;
    }
}