<?php

$lang = array(

    // Application
	'__app_auth0'	=> "Auth0 Single Sign-On Integration",

    // Modules
    'module__auth0_system' => 'System',

    // Login Handler
    'auth0_login' => 'Login with Auth0',
    'auth0_login_success' => 'You have successfully logged in!',
    'auth0_login_handler' => 'Auth0 Single Sign-On Integration',
    'auth0_login_handler_settings' => 'Auth0 Single Sign-On Settings',
    'auth0_login_handler_settings_message' => 'Once you\'ve created your application in Auth0, enter the credentials here. If you are using a custom domain, make sure to use that instead of the Auth0 provided domain.',
    'auth0_login_handler_info' => 'The Redirect URI to use is <code>%s</code>',

    // ACP Form
    'auth0_domain' => 'Application Domain',
    'auth0_domain_desc' => 'Can be obtained from your Auth0 application settings.',
    'auth0_client_id' => 'Client ID',
    'auth0_client_id_desc' => 'Your Auth0 application Client ID found in the application settings.',
    'auth0_client_secret' => 'Client Secret',
    'auth0_client_secret_desc' => 'Your Auth0 application Client Secret found in the application settings.',
    'auth0_custom_domain' => 'Custom Domain',
    'auth0_custom_domain_desc' => 'If you are using a custom domain, enter it here. Further information on using custom domains can be found here.',
    'auth0_logout_redirect' => 'Logout Redirect',
    'auth0_logout_redirect_desc' => 'Where should Auth0 redirect a user after logout? Must be set in Auth0 Application Allowed Logout URLs field within the Auth0 dashboard.',
    'auth0_full_logout' => 'Full Logout',
    'auth0_full_logout_desc' => 'Logout of Auth0 when a user logs out of Invision Power Board locally.',
    'auth0_jwt_signing_signature' => 'JWT Signature Algorithm',
    'auth0_jwt_signing_signature_desc' => 'Choose the algorithm used to sign the JsonWebToken. This settings can be found in the Advanced Settings of your Auth0 Application.',
    'auth0_client_secret_base64' => 'Client Secret Base64 Encoded',
    'auth0_client_secret_base64_desc' => 'Enable this if your Client Secret is base64 encoded. This information is found below the Client Secret field in the Auth0 dashboard.',

    // API Settings
    'auth0_api_header' => 'Authentication and Management API Access Settings',
    'auth0_api_message' => 'Within Auth0, a Machine-to-Machine application will need to be created to allow API access. Once created, enter the applications credentials below. These credentials are separate from your login application.',
    'auth0_api_client_id' => 'API Client ID',
    'auth0_api_client_id_desc' => 'Your machine-to-machine Client ID found in the application settings.',
    'auth0_api_client_secret' => 'API Client Secret',
    'auth0_api_client_secret_desc' => 'Your machine-to-machine Client Secret found in the application settings.',
    'auth0_api_identifier' => 'API Identifier',
    'auth0_api_identifier_desc' => 'Your machine-to-machine API Identifier found in the application settings.',
    'auth0_api_sync_users' => 'Sync Profile Data',
    'auth0_api_sync_users_desc' => 'Sync the user\'s profile data with Auth0. The data will be set as the user\'s metadata. The information can then be retrieved by other applications that use Auth0 for authentication and authorization.',
    'auth0_api_sync_users_overwrite' => 'Overwrite Profile Data',
    'auth0_api_sync_users_overwrite_desc' => 'When syncing profile data in a multi-application scenario, typically new data is merged with the old metadata. This prevents one application from overwriting user data that was saved by another application. You can override this behavior and force each profile sync to save all new data and erase what was previously saved.',
    'auth0_api_delete_users' => 'Delete User',
    'auth0_api_delete_users_desc' => 'Delete the user from Auth0 when the member is deleted locally.',
    'auth0_settings_custom_profile_fields' => 'Custom Profile Fields',

    // Errors
    'auth0_error' => 'Error',
    'auth0_error_no_id_token' => 'No ID token was returned with the OAuth authorization flow. Please contact your system administrator for more assistance.',
    'auth0_error_no_remote_id' => 'No user ID was found in your ID token. Please contact your system administrator for more assistance.',
    'auth0_error_no_email' => 'No email was found in your ID token. Please contact your system administrator for more assistance.',
    'auth0_error_member_not_found_link' => 'Unable to find the member your account is linked with.',
    'auth0_error_invalid_token' => 'The ID token associated with your account is invalid.',
    'auth0_error_token_not_found' => 'Unable to locate the ID token associated with your account.',
    'auth0_error_title' => 'Oops, there\'s been an error!',
    'auth0_error_message' => 'If this error continues to happen, please contact one our administrators for additional assistance.',
    'auth0_error_try_again' => 'Try Again',
    'auth0_error_login_handler_disabled' => 'The Auth0 Login Handler has not been created or it is not enabled. Please enable the Login Handler to continue.',

    // Profile Fields
    'auth0_pfield_settings' => 'Auth0 Settings',
    'auth0_pfield_key' => 'User Metadata Key',
    'auth0_pfield_key_desc' => 'If you choose to sync user data with Auth0, this will be the key the data is saved under within the user\'s metadata.',
);
