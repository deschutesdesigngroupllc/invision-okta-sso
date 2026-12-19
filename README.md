# Single Sign-On with Okta (SSO)

Single Sign-On with Okta is an Invision Community application by Deschutes Design Group LLC that replaces the community's login with [Okta](https://www.okta.com) using OpenID Connect (OIDC). Members sign in on Okta's login page with one set of credentials and are sent back to the community already logged in. Registration, logout, and password management can also be handed off to Okta, so Okta is the single place where member identities are managed.

## Features

- Okta login handler for Invision Community, using the OIDC authorization code flow.
- Identity Providers managed in the AdminCP, each with its Okta domain, client ID, client secret, and scopes.
- While the application is enabled, every login is redirected to Okta, whatever other login handlers are configured.
- Members are matched to or created from the email address Okta returns for the signed-in user.
- Optional registration URL: members who try to register are sent to Okta (or any URL you choose).
- Optional logout URL: members are sent to Okta to end their Okta session on logout, with the ID token passed as `id_token_hint`.
- Password changes are disabled in the community, because passwords are managed in Okta.
- Optional "Remember Me" to keep login sessions after the browser is closed.
- Options for SSL host and peer verification, and upload of a custom root certificate (`.cer`, `.p12`, or `.pem`) for OIDC hosts that do not use a publicly trusted certificate authority.

## Requirements

- Invision Community 4 (the app uses the 4.x application and hook system).
- An [Okta](https://developer.okta.com) account (a free Okta developer account works) with an OIDC web application integration.

## Installation

1. Before installing, create an OIDC application integration in Okta. See Okta's guide on [registering an app in Okta](https://developer.okta.com/docs/guides/add-an-external-idp/apple/register-app-in-okta/).
2. Get the application from the Invision Community Marketplace.
3. In the AdminCP, go to **System > Site Features > Applications** and install the application's `.tar` file.

## Configuration

1. In the AdminCP, go to **Single Sign-On > Integrations > Identity Providers** and create an Identity Provider. The form shows the Redirect URI to add to your Okta application integration.
2. Fill in the fields with the details from your Okta application integration:
   - **Name**: a display name, such as "Okta".
   - **Provider**: your Okta domain, for example `https://yourcompany.okta.com`.
   - **Client ID** and **Client Secret**.
   - **Scopes**: `openid`, `profile`, and `email`. The `email` scope is required to link an identity to a member account.
   - **Verify Host SSL** and **Verify Peer SSL**: leave enabled in production.
   - **Certificate**: only needed if your OIDC host's certificate authority is not publicly trusted.
   - **Registration URL** and **Logout URL**: optional URLs that members are sent to when they register or log out.
   - **Remember Me**: keep members logged in after the browser is closed.
3. Go to **Single Sign-On > System > Login Handlers** and create a login handler. Select the Identity Provider you created and save.

Once the application is enabled, all logins are redirected to Okta regardless of your other login handler settings. Disable the application to restore your default login handlers.

## Support

For support, visit [https://deschutesdesigngroup.com](https://deschutesdesigngroup.com).

## License

This is source-available software, free to use. You may install and run it on your own sites and contribute improvements back through issues and pull requests. You may not copy, redistribute, resell, or use any part of it in other works without written permission from Deschutes Design Group LLC. See [LICENSE.md](LICENSE.md) for the full terms.
