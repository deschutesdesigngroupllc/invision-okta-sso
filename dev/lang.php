<?php

$lang = array(

    // Application
	'__app_oidc'	=> "OIDC Sign-On Integration",

    // Modules
    'module__oidc_system' => 'System',

    // Login Handler
    'oidc_login' => 'Login with OIDC',
    'oidc_login_success' => 'You have successfully logged in!',
    'oidc_login_handler' => 'OIDC Single Sign-On Integration',
    'oidc_login_handler_settings' => 'OIDC Single Sign-On Settings',
    'oidc_login_handler_settings_message' => 'Once you\'ve created your client application in your OIDC provider, enter the credentials here. This application works by auto discovering your Open ID Connect Configuration located at https://your_provider_.com/.well-known/openid-configuration. If your application is OIDC compliant, this file must be present. If you receive an error about failure to auto-discover, please contact your OIDC application technical support to have them remedy the issue.',
    'oidc_login_handler_info' => 'The Redirect URI to use is <code>%s</code>',

    // ACP Form
    'oidc_provider' => 'Provider',
    'oidc_provider_desc' => 'Also known as the OIDC issuer.',
    'oidc_client_id' => 'Client ID',
    'oidc_client_id_desc' => 'Your OIDC Client ID found in your client application settings.',
    'oidc_client_secret' => 'Client Secret',
    'oidc_client_secret_desc' => 'Your OIDC Client Secret found in your client application settings.',
	'oidc_scopes' => 'Scopes',
    'oidc_scopes_desc' => 'Scopes to request. You must at least request the email scope to associate an identity with their member profile.',
	'oidc_ignore_verification' => 'Disable SSL Verification',
    'oidc_ignore_verification_desc' => 'In some cases you may need to disable SSL security on your development systems. Note: This is not recommended on production systems.',
	'oidc_certificate' => 'Certificate',
    'oidc_certificate_desc' => 'The root certificate authority of your OIDC host allowing you to verify their identity and establish a secure connection. Only needed if the CA is not signed by an official trusted CA.',
	'oidc_register_url' => 'Registration URL',
    'oidc_register_url_desc' => 'If provided, the user will be taken to this URL when attempting to create an account.',
	'oidc_logout_url' => 'Logout URL',
	'oidc_logout_url_desc' => 'If provided, the user will be taken to this URL when attempting to logout.',
	'oidc_logout_url_id_token' => 'Append ID Token',
    'oidc_logout_url_id_token_desc' => 'Add member\'s ID token to the end of the logout URL.',
	'oidc_logout_url_id_token_parameter' => 'ID Token Paramter',
    'oidc_logout_url_id_token_parameter_desc' => 'The name of the parameter the ID token will be set as within the logout URL',

    // Errors
    'oidc_error' => 'Error',
    'oidc_error_no_id_token' => 'No ID token was returned with the OAuth authorization flow. Please contact your system administrator for more assistance.',
    'oidc_error_no_remote_id' => 'No user ID was found in your ID token. Please contact your system administrator for more assistance.',
    'oidc_error_no_email' => 'No email was found in your ID token. Please contact your system administrator for more assistance.',
    'oidc_error_member_not_found_link' => 'Unable to find the member your account is linked with.',
    'oidc_error_invalid_token' => 'The ID token associated with your account is invalid.',
    'oidc_error_token_not_found' => 'Unable to locate the ID token associated with your account.',
    'oidc_error_title' => 'Oops, there\'s been an error!',
    'oidc_error_message' => 'If this error continues to happen, please contact one our administrators for additional assistance.',
    'oidc_error_try_again' => 'Try Again',
    'oidc_error_login_handler_disabled' => 'The OIDC Login Handler has not been created or it is not enabled. Please enable the Login Handler to continue.',
);
