<?php

$lang = array(

    // Application
	'__app_okta'	=> "Single Sign-On with Okta (SSO)",

    // Menu
	'menutab__okta' => 'Single Sign-On',
    'menutab__okta_icon' => 'sign-in',
    'menu__okta_integrations' => 'Integrations',
	'menu__okta_integrations_providers' => 'Identity Providers',
	'menu__okta_system' => 'System',
    'menu__okta_system_handlers' => 'Login Handlers',

    // Modules
    'module__okta_system' => 'System',

    // ACP Restrictions
	'r__providers' => 'Identity Providers',
	'r__providers_manage' => 'Can view identity providers?',
    'r__providers_add' => 'Can add an identity provider?',
	'r__providers_edit' => 'Can edit an identity provider?',
	'r__providers_delete' => 'Can delete an identity provider?',

    // File Storage
	'filestorage__okta_Certificate' => 'Okta Single Sign-On (SSO)',

    // Login Handler
    'okta_login' => 'Login with Okta',
    'okta_login_success' => 'You have successfully logged in!',
    'okta_login_handler' => 'Single Sign-On with Okta',
    'okta_login_handler_settings' => 'Okta Single Sign-On (SSO) Settings',
    'okta_login_handler_info' => 'The Redirect URI to use is <code>%s</code>',
    'okta_provider' => 'Identity Provider',
    'okta_provider_desc' => 'Choose an identity provider from the list to perform the authentication/authorization.',

    // ACP Form
	'header' => 'Identity Provider Configuration',
	'message' => 'Once you\'ve created your client application in Okta, enter the credentials here. This application works by auto discovering your Open ID Connect Configuration located at https://your_provider_.com/.well-known/openid-configuration. If your application is OIDC compliant, this file must be present. If you receive an error about failure to auto-discover, please contact your OIDC application technical support to have them remedy the issue.',
	'name' => 'Name',
    'name_desc' => 'The name of the Identity Provider.',
    'provider' => 'Provider',
    'provider_desc' => 'Also known as the Okta issuer.',
    'client_id' => 'Client ID',
    'client_id_desc' => 'Your Okta Client ID found in your client application settings.',
    'client_secret' => 'Client Secret',
    'client_secret_desc' => 'Your Okta Client Secret found in your client application settings.',
	'scopes' => 'Scopes',
    'scopes_desc' => 'Scopes to request. You must at least request the email scope to associate an identity with their member profile.',
	'verify_host' => 'Verify Host SSL',
    'verify_host_desc' => 'In some cases you may need to disable SSL security on your development systems. Note: This is not recommended on production systems.',
	'verify_peer' => 'Verify Peer SSL',
	'verify_peer_desc' => 'In some cases you may need to disable SSL security on your development systems. Note: This is not recommended on production systems.',
	'certificate' => 'Certificate',
    'certificate_desc' => 'The root certificate authority of your OIDC host allowing you to verify their identity and establish a secure connection. Only needed if the CA is not signed by an official trusted CA.',
	'register_url' => 'Registration URL',
    'register_url_desc' => 'If provided, the user will be taken to this URL when attempting to create an account.',
	'logout_url' => 'Logout URL',
	'logout_url_desc' => 'If provided, the user will be taken to this URL when attempting to logout.',
	'logout_url_id_token' => 'Append ID Token',
    'logout_url_id_token_desc' => 'Attach the member\'s ID token to the end of the logout URL. You can specify the parameter below.',
	'logout_url_id_token_parameter' => 'ID Token Parameter',
    'logout_url_id_token_parameter_desc' => 'The name of the parameter the ID token will be set as within the logout URL.',
    'remember_me' => 'Remember Me',
    'remember_me_desc' => 'Persist login sessions when a browser is closed.',

    // Errors
    'okta_error' => 'Error',
    'okta_error_no_id_token' => 'No ID token was returned with the OAuth authorization flow. Please contact your system administrator for more assistance.',
    'okta_error_no_remote_id' => 'No user ID was found in your ID token. Please contact your system administrator for more assistance.',
    'okta_error_no_email' => 'No email was found in your ID token. Please contact your system administrator for more assistance.',
    'okta_error_member_not_found_link' => 'Unable to find the member your account is linked with.',
    'okta_error_invalid_token' => 'The ID token associated with your account is invalid.',
    'okta_error_token_not_found' => 'Unable to locate the ID token associated with your account.',
    'okta_error_title' => 'Oops, there\'s been an error!',
    'okta_error_message' => 'If this error continues to happen, please contact one our administrators for additional assistance.',
    'okta_error_try_again' => 'Try Again',
    'okta_error_login_handler_disabled' => 'The Okta Login Handler has not been created or it is not enabled. Please enable the Login Handler to continue.',
	'okta_error_test' => 'Your Okta Identity Provider configuration settings are not correct. Please re-check them and try again.',
);
