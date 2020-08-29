<?php

// Require IPS
\define('REPORT_EXCEPTIONS', TRUE);
require_once '../../../../init.php';

// Make sure we have some basic auth
if ( array_key_exists( 'X-Ipb-Webhook-Authentication', getallheaders() ) )
{
	// Make sure the secret matches
	if ( getallheaders()['X-Ipb-Webhook-Authentication'] === 'oktaverificationtest' )
	{
		// If a GET request
		if ( $_SERVER['REQUEST_METHOD'] == 'GET' )
		{
			// If we are verifying the webhook
			if ( array_key_exists( 'X-Okta-Verification-Challenge', getallheaders() ) )
			{
				// Return the verification
				header( 'HTTP/1.1 200 OK' );
				echo json_encode( [ 'verification' => getallheaders()['X-Okta-Verification-Challenge'] ] );
				exit;
			}
		}

		// If POST request
		if ( $_SERVER['REQUEST_METHOD'] == 'POST' )
		{
			// Get POST body
			$body = json_decode( file_get_contents('php://input'), TRUE );

			// If we have any events
			if ( is_array( $body["data"]["events"] ) AND count( $body["data"]["events"] ) > 0 )
			{
				// Loop through each event
				foreach( $body["data"]["events"] as $event )
				{
					// If logout event hook
					if ( isset( $event["eventType"] ) AND $event["eventType"] == 'user.session.end' )
					{
						// Get the actor
						$user = $event['actor'];

						// Try find user
						try
						{
							// Find member
							$sub = \IPS\Db::i()->select( '*', 'okta_members', array( 'sub=?', $user['id'] ) )->first();

							// Load the member
							$member = \IPS\Member::load( $sub['member_id'] );

							// If we have a session ID
							if ( $member->member_id )
							{
								// Delete session
								header( 'HTTP/1.1 200 OK' );
								\IPS\Session\Store::i()->deleteByMember( $member->member_id );
								exit;
							}
						}

						// Unable to find member
						catch ( \Exception $exception ) {}
					}
				}
			}
		}

		// We authenticated but cant handle any reques
		header( 'HTTP/1.1 200 OK' );
		exit;
	}
}

// Unauthorized
header( 'HTTP/1.1 401 Unauthorized' );
exit;
?>