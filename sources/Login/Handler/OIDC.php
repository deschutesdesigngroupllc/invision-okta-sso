<?php

namespace IPS\oidc\Login\Handler;

/* To prevent PHP errors (extending class does not exist) revealing path */

use GuzzleHttp\Client;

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
	 * Authorization Endpoint
	 *
	 * @param	\IPS\Login	$login	The login object
	 * @return	\IPS\Http\Url
	 */
	public function authorizationEndpoint( \IPS\Login $login )
	{
		// Return the authorization endpoint
		return \IPS\Http\Url::external( json_decode( $this->settings['oidc_configuration'], TRUE )['authorization_endpoint'] );
	}

	/**
	 * Token Endpoint
	 *
	 * @return	\IPS\Http\Url
	 */
	public function tokenEndpoint()
	{
		//  Return the token endpoint
		return \IPS\Http\Url::external( json_decode( $this->settings['oidc_configuration'], TRUE )['token_endpoint'] );
	}

	/**
	 * Redirect URL
	 *
	 * @return	\IPS\Http\Url
	 */
	public function redirectUrl()
	{
		//  Return the token endpoint
		return \IPS\Http\Url::internal( 'app=oidc&module=system&controller=login&do=start', 'front' );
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
        $return[] = array( 'login_handler_oauth_settings', \IPS\Member::loggedIn()->language()->addToStack( 'oidc_login_handler_info', FALSE, array( 'sprintf' => array( $this->redirectUrl()->__toString() ) ) ) );

        // Add the OIDC header
        $return[] = array( 'oidc_login_handler_settings', 'oidc_login_handler_settings_message' );

	    // Our OIDC specific settings
        $return['oidc_provider'] = new \IPS\Helpers\Form\Text( 'oidc_provider', isset( $this->settings['oidc_provider'] ) ? $this->settings['oidc_provider'] : NULL, TRUE );
        $return['oidc_client_id'] = new \IPS\Helpers\Form\Text( 'oidc_client_id', isset( $this->settings['oidc_client_id'] ) ? $this->settings['oidc_client_id'] : NULL, TRUE );
		$return['oidc_client_secret'] = new \IPS\Helpers\Form\Text( 'oidc_client_secret', isset( $this->settings['oidc_client_secret'] ) ? $this->settings['oidc_client_secret'] : NULL, TRUE );
	    $return['oidc_scopes'] = new \IPS\Helpers\Form\Stack( 'oidc_scopes', isset( $this->settings['oidc_scopes'] ) ? $this->settings['oidc_scopes'] : array(), TRUE );
	    $return['oidc_ignore_verification'] = new \IPS\Helpers\Form\YesNo( 'oidc_ignore_verification', isset( $this->settings['oidc_ignore_verification'] ) ? $this->settings['oidc_ignore_verification'] : FALSE, TRUE );
	    $cert = $this->settings['oidc_certificate'] ? \IPS\File::get( 'oidc_Certificate', $this->settings['oidc_certificate_url'] ) : NULL;
	    $return['oidc_certificate'] = new \IPS\Helpers\Form\Upload( 'oidc_certificate', $cert, FALSE, array( 'storageExtension' => 'oidc_Certificate', 'obscure' => FALSE, 'storageContainer' => 'oidc_certificates', 'multiple' => FALSE, 'allowedFileTypes' => array( 'cer', 'p12', 'pem' ) ) );
	    $return['oidc_register_url'] = new \IPS\Helpers\Form\Text( 'oidc_register_url', isset( $this->settings['oidc_register_url'] ) ? $this->settings['oidc_register_url'] : NULL, FALSE );
	    $return['oidc_logout_url'] = new \IPS\Helpers\Form\Text( 'oidc_logout_url', isset( $this->settings['oidc_logout_url'] ) ? $this->settings['oidc_logout_url'] : NULL, FALSE );
	    $return['oidc_logout_url_id_token'] = new \IPS\Helpers\Form\YesNo( 'oidc_logout_url_id_token', isset( $this->settings['oidc_logout_url_id_token'] ) ? $this->settings['oidc_logout_url_id_token'] : FALSE, FALSE, array( 'togglesOn' => array( 'oidc_logout_url_id_token_parameter' ) ) );
	    $return['oidc_logout_url_id_token_parameter'] = new \IPS\Helpers\Form\Text( 'oidc_logout_url_id_token_parameter', isset( $this->settings['oidc_logout_url_id_token_parameter'] ) ? $this->settings['oidc_logout_url_id_token_parameter'] : NULL, FALSE, array(), NULL, NULL, NULL, 'oidc_logout_url_id_token_parameter' );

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

	    // Configure request options
	    $config = array(
		    'verify' => $return['oidc_ignore_verification'] ? FALSE : FALSE
	    );

        // If we have a certificate
	    if ( isset( $return['oidc_certificate'] ) AND $return['oidc_certificate'] instanceof \IPS\File\FileSystem )
	    {
		    // Set the cert path
		    $file = $return['oidc_certificate'];
		    $return['oidc_certificate_url'] = $file->url->__toString();
		    $return['oidc_certificate_path'] = $file->configuration['dir'] . DIRECTORY_SEPARATOR . $file->container . DIRECTORY_SEPARATOR . $file->filename;
	    }

	    // Get our OIDC configuration
	    $configUrl = rtrim( $return['oidc_provider'],"/" ) . "/.well-known/openid-configuration";

	    // Setup HTTP client
	    $client = new Client();

	    // Perform the request
	    $response = $client->request('GET', $configUrl, $config );

	    // If we got a response
	    if ( $response->getStatusCode() == 200 AND $body = $response->getBody() )
	    {
		    // Save our settings
		    $return['oidc_configuration'] = $body->__toString();
	    }

        // Return the settings
        return $return;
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