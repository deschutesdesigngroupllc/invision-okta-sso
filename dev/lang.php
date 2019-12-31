<?php

$lang = array(

    // Application
	'__app_auth0'	=> "Auth0 Single Sign-On Integration",

    // Permissions
    'r__users' => 'Users',
    'r__users_manage' => 'Can manage user settings?',
    'r__config' => 'Configuration',
    'r__config_manage' => 'Can manage configuration settings?',

    // Login Handler
    'auth0_login' => 'Login with Auth0',
    'auth0_login_handler' => 'Auth0 Single Sign-On Integration',
    'auth0_login_handler_settings' => 'Auth0 Single Sign-On Settings',
    'auth0_login_handler_info' => 'The Redirect URI to use is <code>{internal.interface.applications/auth0/interface/callback/}</code>',

    // ACP Form
    'auth0_domain' => 'Application Domain',
    'auth0_domain_desc' => 'Can be obtained from your Auth0 Application settings.',
    'auth0_custom_domain' => 'Custom Domain',
    'auth0_custom_domain_desc' => 'If you are using a custom domain, enter it here. Further information on using custom domains can be found here.',
    'auth0_logout_redirect' => 'Logout Redirect',
    'auth0_logout_redirect_desc' => 'Where should Auth0 redirect a user after logout? Must be set in Auth0 Application Allowed Logout URLs field.',

    // Menu
    'menutab__auth0_icon' => 'sign-in',
    'menutab__auth0' => 'Auth0 SSO',
    'menu__auth0_settings' => 'Configuration',
    'menu__auth0_settings_config' => 'API Access',
    'menu__auth0_settings_settings' => 'Settings',
    'menu__auth0_settings_handler' => 'Login Handler',
    'menu__auth0_support' => 'Support',
    'menu__auth0_support_support' => 'Customer Support',
    'menu__auth0_support_support_forums' => 'Community Forums',
    'menu__auth0_support_support_auth0' => 'Auth0 Documentation',

    // Settings
    'auth0_settings_transfer_users_header' => 'Sync Users',
    'auth0_settings_transfer_users_message' => 'Sync members to Auth0 central identity provider and set login link within Invision Power Board. This function will not overwrite users but only sync them with Auth0.',
    'auth0_settings_api_header' => 'Authentication and Management API Access',
    'auth0_settings_api_message' => 'Within Auth0, a Machine-to-Machine application will need to be created to allow API access. Once created, enter the applications credentials below. These credentials are separate from your login application.',
    'auth0_settings_api_client_id' => 'API Client ID',
    'auth0_settings_api_client_secret' => 'API Client Secret',
    'auth0_settings_api_identifier' => 'API Identifier',
    'auth0_settings_login_handler_header' => 'Login Handler',
    'auth0_settings_login_handler_message' => 'The custom Auth0 Login Handler settings are available in the Login and Registration section of the ACP. Click here to go to the login handler settings.',
    'auth0_settings_sync_header' => 'Member Sync',
    'auth0_settings_sync_message' => 'Manage how member\'s data will be updated with Auth0 when it is changed locally. These actions happen when a member updates their profile on their own or the ProfileSync task is executed. User\'s data will be merged with their Auth0 User and App Metadata. This allows other applications that integrate with Auth0 to use information about a user from Invision Power Board. Each custom profile field can be synced to Auth0 with it\'s own custom key. To view a user\'s current metadata, visit their ACP Member Profile and click on the Auth0 tab.',
    'auth0_settings_sync_profile_information' => 'Sync Profile Data',
    'auth0_settings_sync_profile_information_desc' => 'Sync the user\'s profile data with Auth0. The data will be set as the user\'s metadata. The information can then be retrieved by other applications that use Auth0 for authentication and authorization.',
    'auth0_settings_sync_delete' => 'Delete User',
    'auth0_settings_sync_delete_desc' => 'Delete the user from Auth0 when the member is deleted locally.',
    'auth0_jwt_signing_signature' => 'JWT Signature Algorithm',
    'auth0_jwt_signing_signature_desc' => 'Choose the algorithm used to sign the JsonWebToken. This settings can be found in the Advanced Settings of your Auth0 Application.',
    'auth0_client_secret_base64' => 'Client Secret Base64 Encoded',
    'auth0_client_secret_base64_desc' => 'Enable this if your Client Secret is base64 encoded. This information is found below the Client Secret field in the Auth0 dashboard.',
    'auth0_full_logout' => 'Full Logout',
    'auth0_full_logout_desc' => 'Logout of auth0 when a user logs out of Invision Power Board locally.',
    'auth0_settings_registration_header' => 'Registration',
    'auth0_settings_registration_message' => 'Adjust settings for new users registering with your community through Auth0.',
    'auth0_settings_registration_email_verification' => 'Require Email Verification',
    'auth0_settings_registration_email_verification_desc' => 'Does a user need to verify their email address before they can login?',
    'auth0_settings_sync_profile_overwrite' => 'Overwrite Profile Data',
    'auth0_settings_sync_profile_overwrite_desc' => 'When syncing profile data in a multi-application scenario, typically new data is merged with the old metadata. This prevents one application from overwriting user data that was saved by another application. You can override this behavior and force each profile sync to save all new data and erase what was previously saved.',
    'auth0_settings_custom_profile_fields' => 'Custom Profile Fields',

    // Messages
    'auth0_message_users_synced' => 'All users have been synced with Auth0',
    'auth0_message_discrepancies' => 'There are %s member(s) that do not have accounts in Auth0.',
    'auth0_message_no_discrepancies' => 'All members have been imported into Auth0.',
    'auth0_message_verify_title' => 'Email Not Verified',
    'auth0_message_verify_message' => 'Your email has not been verified yet. Before you can login, please verify your email.',
    'auth0_message_verify_button' => 'Resend Verification Email',
    'auth0_message_verify_resend' => 'Your verification email has been sent.',

    // Linking
    'auth0_link_accounts' => 'Link Accounts',
    'auth0_link_accounts_message' => 'Below are the incoming user credentials supplied by login service.',
    'auth0_link_id' => 'User Identifier',
    'auth0_link_email' => 'Email',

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

    // Member ACP Profile Tab
    'memberACPProfileTitle_auth0_MemberACPProfileTab' => 'Auth0 Account',
    'auth0_member_button_disassociate' => 'Disassociate Account',
    'auth0_member_button_user_metadata' => 'View User Metadata',
    'auth0_member_button_app_metadata' => 'View App Metadata',

    // Profile Fields
    'auth0_pfield_settings' => 'Auth0 Settings',
    'auth0_pfield_key' => 'User Metadata Key',
    'auth0_pfield_key_desc' => 'If you choose to sync user data with Auth0, this will be the key the data is saved under within the user\'s metadata.',
);
