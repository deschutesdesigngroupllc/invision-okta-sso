<?php

$lang = array(

    // Application
	'__app_oidc'	=> "OIDC Single Sign-On Integration (SSO)",

    // Menu
	'menutab__oidc' => 'OIDC SSO',
    'menutab__oidc_icon' => 'sign-in',
    'menu__oidc_integrations' => 'Integrations',
	'menu__oidc_integrations_providers' => 'Identity Providers',
	'menu__oidc_integrations_tasks' => 'Tasks',
	'menu__oidc_system' => 'System',
    'menu__oidc_system_handlers' => 'Login Handlers',

    // Modules
    'module__oidc_system' => 'System',

    // Login Handler
    'oidc_login' => 'Login with OIDC',
    'oidc_login_success' => 'You have successfully logged in!',
    'oidc_login_handler' => 'OIDC Single Sign-On Integration',
    'oidc_login_handler_settings' => 'OIDC Single Sign-On Settings',
    'oidc_login_handler_info' => 'The Redirect URI to use is <code>%s</code>',
    'oidc_provider' => 'Identity Provider',
    'oidc_provider_desc' => 'Choose an identity provider from the list to perform the OIDC authentication/authorization.',

    // ACP Form
	'header' => 'Identity Provider Configuration',
	'message' => 'Once you\'ve created your client application in your OIDC provider, enter the credentials here. This application works by auto discovering your Open ID Connect Configuration located at https://your_provider_.com/.well-known/openid-configuration. If your application is OIDC compliant, this file must be present. If you receive an error about failure to auto-discover, please contact your OIDC application technical support to have them remedy the issue.',
	'company' => 'Pre-Defined Configurations',
	'company_desc' => 'Choose from a list of common OIDC providers or build your own.',
	'name' => 'Name',
    'name_desc' => 'The name of the Identity Provider.',
    'provider' => 'Provider',
    'provider_desc' => 'Also known as the OIDC issuer.',
    'client_id' => 'Client ID',
    'client_id_desc' => 'Your OIDC Client ID found in your client application settings.',
    'client_secret' => 'Client Secret',
    'client_secret_desc' => 'Your OIDC Client Secret found in your client application settings.',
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

    // Predefined Configs
	'okta_api_key' => 'Okta API Key',
    'okta_api_key_desc' => 'Enter your Okta API key to interact with the REST API.',
    'auth0_api_key' => 'Auth0 API Key',
	'auth0_api_key_desc' => 'Enter your Auth0 API key to interact with the Management and Authentication API.',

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
	'oidc_error_test' => 'Your OIDC Identity Provider configuration settings are not correct. Please re-check them and try again.',

	// Tasks
	'key' => 'Task',
	'last_run' => 'Last Time Run',
	'task_table_task' => 'Task',
	'task_table_message' => 'Message',
	'task_table_code' => 'Code',
	'task_table_time' => 'Time',
);
