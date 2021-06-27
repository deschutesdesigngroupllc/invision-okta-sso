# Single Sign On with Okta (SSO)

### Providing A Seamless and Secure Login Experience with Okta for Invision Power Board

Powered with Okta, Single Sign On with Okta allows your clients a seamless and secure login experience using only one set of login credentials. Okta is the leading provider in SSO technology, allowing businesses to efficiently manage their client identities and provide an easy user experience for their customers. By setting up Okta as your central account identity management solution, this application is a one click solution directing your clients to authenticate with a central login page and then redirected back to Invision Power Board. Registration and password management are also managed within Okta using this application.

**Sign Up** for a free Okta Developer Account [here](https://developer.okta.com/).

## Installation

Prior to installing this application, you will need to create a corresponding new OIDC application integration in Okta. Instructions can be found [here](https://developer.okta.com/docs/guides/add-an-external-idp/apple/register-app-in-okta/).

***

1. Install the application via the Invision Power Board marketplace.
2. Browse to the application in your ACP and create a new Identity Provider.
3. Fill in all the applicable fields using the information obtained from your OIDC application integration in Okta.
4. The only scopes needed are `profile`, `email` and `openid`.
5. Enter all your redirect URLs which will redirect the client to the applicable parts of Okta to handle the associated actions.
6. Once the Identity Provider has been created, select the Login Handlers link and create a new Login Handler.
7. Select the Identity Provider that you just created and save the Login Handler.
8. Once the Single Sign On with Okta application is enabled, all logins will be redirected to Okta regardless of your login handler settings. Disable the application to enable your default login handlers again.

## Support
Support can be reached by submitting a ticket at [https://www.deschutesdesigngroup.com/support](https://www.deschutesdesigngroup.com/support) or emailing [support@deschutesdesigngroup.com](mailto://support@deschutesdesigngroup.com).