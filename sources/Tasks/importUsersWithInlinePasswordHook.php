<?php

namespace IPS\oidc\Tasks;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

class _importUsersWithInlinePasswordHook extends \IPS\oidc\Tasks\Task
{
	/**
	 * The task title
	 *
	 * @var string
	 */
	public static $title = "Import Users With Inline Password Hook";

	/**
	 * The company the task belongs to
	 *
	 * @var
	 */
	public static $company = \IPS\oidc\Integration\Provider::OIDC_PROVIDER_OKTA;

	/**
	 * Run the task
	 */
	public static function run()
	{
		// Get members
		$members = \IPS\Db::i()->select( '*', 'core_members' );

		// Compsoe our request
		$request = \IPS\Http\Url::external( 'https://accounts.deschutesdesigngroup.com/api/v1/users?activate=true' )->request()
			->forceTls()
			->setHeaders( array( 'Accept'=> 'application/json', 'Content-Type' => 'application/json', 'Authorization' => 'SSWS ' ) );

		// Foreach member
		foreach ( $members as $member )
		{
			// Get the name
			$name = preg_split( '/\s+/', $member['name'] );

			// Create our user payload
			$profile = json_encode( array( 'profile' => array( 'firstName' => $name[0], 'lastName' => empty( $name[1] ) ? "User" : $name[1], 'email' => $member['email'], 'login' => $member['email'] ), 'credentials' => array( 'password' => array( 'hook' => array( 'type' => 'default' ) ) ) ) );

			// Post the request
			$response = $request->post( $profile );

			// Log the response
			\IPS\oidc\Tasks\Log::log( $response->content, \IPS\Request::i()->id );
		}
	}
}