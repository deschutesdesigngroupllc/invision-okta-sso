<?php

// Import our needed files
\define('REPORT_EXCEPTIONS', TRUE);
require_once '../../../../init.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;

// Start our session
\IPS\Session\Front::i();

// Add some leeway time for server time discrepancies
JWT::$leeway = 60;

// Make sure our state is set
if ( isset( \IPS\Request::i()->state ) and $explodedData = explode( '-', \IPS\Request::i()->state ) AND $destination = @base64_decode( $explodedData[1] ) )
{
    // Redirect to home
    $destination = \IPS\Http\Url::external( $destination );

    // If no error
    if ( !isset( \IPS\Request::i()->error ) )
    {
        // Perform code exchange
        $user = \IPS\auth0\Manager\Configuration::i()->auth0()->getUser();

        // Set our cookie
        \IPS\Request::i()->setCookie( 'auth0_uid', $user['sub'] );
    }

    // Do not perform silent auth anymore
    \IPS\Request::i()->setCookie( 'auth0_silentAuth', 0 );

    // Perform the redirect
    \IPS\Output::i()->redirect( $destination );
}



