<?php

namespace IPS\oidc\Integration;

/* To prevent PHP errors (extending class does not exist) revealing path */

use GuzzleHttp\Client;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

class _Provider extends \IPS\Node\Model implements \IPS\oidc\Integration\Factory
{
	/**
	 * List of OIDC providers
	 */
	const OIDC_PROVIDER_OKTA = 'okta';
	const OIDC_PROVIDER_AUTH0 = 'auth0';
	const OIDC_PROVIDER_CUSTOM = 'custom';

	/**
	 * [ActiveRecord] Multiton Store
	 *
	 * @var string
	 */
	protected static $multitons;

	/**
	 * [ActiveRecord] Database Table
	 *
	 * @var string
	 */
	public static $databaseTable = 'oidc_integrations';

	/**
	 * [ActiveRecord] Database Prefix
	 *
	 * @var string
	 */
	public static $databaseColumnId = 'id';

	/**
	 * [Node] Node Title
	 *
	 * @var string
	 */
	public static $nodeTitle = 'Identity Providers';

	/**
	 * [Node] Node Modal View
	 *
	 * @var bool
	 */
	public static $modalForms = FALSE;

	/**
	 * [Node] Node ACP Restrictions
	 *
	 * @var array
	 */
	protected static $restrictions = array(
		'app' => 'oidc',
		'module' => 'integrations',
		'prefix' => 'integration_'
	);

	/**
	 * [Node] Get title
	 *
	 * @return    string
	 */
	protected function get__title()
	{
		// Return the node's title
		return $this->name;
	}

	/**
	 * [Db] Return the string representation of the object, the id
	 *
	 * @return    string
	 */
	public function __toString()
	{
		// Return the id
		return (string) $this->name;
	}

	/**
	 * Search
	 *
	 * @param	string		$column	Column to search
	 * @param	string		$query	Search query
	 * @param	string|null	$order	Column to order by
	 * @param	mixed		$where	Where clause
	 * @return	array
	 */
	public static function search( $column, $query, $order, $where=array() )
	{
		// If the column is title which is passed using the default node search table
		if ( $column == '_title' )
		{
			// Set the column to what we actually want to look at
			$column = 'name';
		}

		// Call parent
		return parent::search( $column, $query, 'name', $where=array() );
	}

	/**
	 * [Node] Add/Edit Form
	 *
	 * @param    \IPS\Helpers\Form $form The form
	 * @return    void
	 */
	public function form( &$form )
	{
		// Form
		$form->addHeader( 'header' );
		$form->addMessage( 'message' );
		$form->addMessage( \IPS\Member::loggedIn()->language()->addToStack( 'oidc_login_handler_info', FALSE, array( 'sprintf' => array( \IPS\oidc\Manager\Configuration::i()->redirectUrl ) ) ) );
		$form->add( new \IPS\Helpers\Form\Select( 'company', $this->company ? $this->company : NULL, TRUE, array( 'options' => array( static::OIDC_PROVIDER_CUSTOM => 'Custom', static::OIDC_PROVIDER_AUTH0 => 'Auth0', static::OIDC_PROVIDER_OKTA => 'Okta' ), 'toggles' => array( static::OIDC_PROVIDER_AUTH0 => array( 'auth0_api_key'), static::OIDC_PROVIDER_OKTA => array( 'okta_api_key' ) ) ) ) );
		$form->add( new \IPS\Helpers\Form\Text( 'name', $this->name ? $this->name : NULL, TRUE ) );
		$form->add( new \IPS\Helpers\Form\Text( 'provider', $this->provider ? $this->provider : NULL, TRUE ) );
		$form->add( new \IPS\Helpers\Form\Text( 'client_id', $this->client_id ? $this->client_id : NULL, TRUE ) );
		$form->add( new \IPS\Helpers\Form\Text( 'client_secret', $this->client_secret ? $this->client_secret : NULL, TRUE ) );
		$form->add( new \IPS\Helpers\Form\Stack( 'scopes', $this->scopes ? json_decode( $this->scopes, TRUE ) : array(), TRUE ) );
		$form->add( new \IPS\Helpers\Form\YesNo( 'verify_host', $this->verify_host, TRUE ) );
		$form->add( new \IPS\Helpers\Form\YesNo( 'verify_peer', $this->verify_peer, TRUE ) );
		$cert = $this->certificate ? \IPS\File::get( 'Certificate', $this->certificate_url ) : NULL;
		$form->add( new \IPS\Helpers\Form\Upload( 'certificate', $cert, FALSE, array( 'storageExtension' => 'Certificate', 'obscure' => FALSE, 'storageContainer' => 'certificates', 'multiple' => FALSE, 'allowedFileTypes' => array( 'cer', 'p12', 'pem' ) ) ) );
		$form->add( new \IPS\Helpers\Form\Text( 'register_url', $this->register_url ? $this->register_url : NULL, FALSE ) );
		$form->add( new \IPS\Helpers\Form\Text( 'logout_url', $this->logout_url ? $this->logout_url : NULL, FALSE ) );
		$form->add( new \IPS\Helpers\Form\YesNo( 'remember_me', $this->remember_me, TRUE ) );
		$form->add( new \IPS\Helpers\Form\YesNo( 'logout_url_id_token', $this->logout_url_id_token, FALSE, array( 'togglesOn' => array( 'logout_url_id_token_parameter' ) ) ) );
		$form->add( new \IPS\Helpers\Form\Text( 'logout_url_id_token_parameter', $this->logout_url_id_token_parameter ? $this->logout_url_id_token_parameter : NULL, FALSE, array(), NULL, NULL, NULL, 'logout_url_id_token_parameter' ) );

		// Predefined Configs
		$form->add( new \IPS\Helpers\Form\Text( 'okta_api_key', $this->okta_api_key ? $this->okta_api_key : NULL, FALSE, array(), NULL, NULL, NULL, 'okta_api_key' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'auth0_api_key', $this->auth0_api_key ? $this->auth0_api_key : NULL, FALSE, array(), NULL, NULL, NULL, 'auth0_api_key' ) );
	}

	/**
	 * [Node] Format form values from add/edit form for save
	 *
	 * @param    array $values Values from the form
	 * @return    array
	 */
	public function formatFormValues( $values )
	{
		// JSON encode the scopes
		if ( isset( $values['scopes'] ) )
		{
			// JSON
			$values['scopes'] = json_encode( $values['scopes'] );
		}

		// If we have a certificate
		if ( isset( $values['certificate'] ) AND $values['certificate'] instanceof \IPS\File\FileSystem )
		{
			// Set the cert path
			$file = $values['certificate'];
			$values['certificate'] = $file->url->__toString();
			$values['certificate_path'] = $file->configuration['dir'] . DIRECTORY_SEPARATOR . $file->container . DIRECTORY_SEPARATOR . $file->filename;
		}

		// Return the values
		return $values;
	}

	/**
	 * Return the OIDC Provider
	 * 
	 * @return string
	 */
	public function getProvider() : string
	{
		// Return the provider
		return $this->provider;
	}

	/**
	 * Return the Client ID
	 * 
	 * @return string
	 */
	public function getClientId() : string
	{
		// Return the Client Id
		return $this->client_id;
	}

	/**
	 * Return the Client Secret
	 * 
	 * @return string
	 */
	public function getClientSecret() : string
	{
		// Return the Client secret
		return $this->client_secret;
	}

	/**
	 * Return the Requested Scopes
	 * 
	 * @return array
	 */
	public function getScopes() : array
	{
		// Return the scopes
		return json_decode( $this->scopes );
	}

	/**
	 * Whether or not to verify the host
	 *
	 * @return bool
	 */
	public function setVerifyHost() : bool
	{
		// Verify host
		return $this->verify_host;
	}

	/**
	 * Whether or not to verify the peer
	 *
	 * @return bool
	 */
	public function setVerifyPeer() : bool
	{
		/// Verify peer
		return $this->verify_peer;
	}

	/**
	 * Get the certificate
	 *
	 * @return mixed
	 */
	public function getCertificate()
	{
		// Return the certificate
		return $this->certificate;
	}

	/**
	 * Get the certificate path
	 *
	 * @return mixed
	 */
	public function getCertificatePath()
	{
		// Return the certificate path
		return $this->certificate_path;
	}

	/**
	 * Get the logout URL
	 *
	 * @return mixed
	 */
	public function getLogoutUrl()
	{
		// Return the logout url
		return $this->logout_url;
	}

	/**
	 * Get the registration URL
	 *
	 * @return mixed
	 */
	public function getRegistrationUrl()
	{
		// Return the registration url
		return $this->register_url;
	}

	/**
	 * Test the current OIDC settings
	 *
	 * @return bool
	 */
	public function testSettings()
	{
		// Configure request options
		$config = array(
			'verify' => $this->verify_host ? FALSE : FALSE
		);

		// Get our OIDC configuration
		$configUrl = rtrim( $this->provider,"/" ) . "/.well-known/openid-configuration";

		// Setup HTTP client
		$client = new Client();

		// Perform the request
		$response = $client->request('GET', $configUrl, $config );

		// If we got a response
		if ( $response->getStatusCode() == 200 AND $response->getBody() )
		{
			// Test past
			return TRUE;
		}

		// Test did not pass
		return FALSE;
	}
}