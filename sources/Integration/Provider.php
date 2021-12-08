<?php

namespace IPS\okta\Integration;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

class _Provider extends \IPS\Node\Model implements \IPS\okta\Integration\Factory
{
    /**
     * [ActiveRecord] Multiton Store
     *
     * @var string
     */
    protected static $multitons;

    /**
     * [ActiveRecord] Database Table
     *
     * @var string
     */
    public static $databaseTable = 'okta_integrations';

    /**
     * [ActiveRecord] Database Prefix
     *
     * @var string
     */
    public static $databaseColumnId = 'id';

    /**
     * [Node] Node Title
     *
     * @var string
     */
    public static $nodeTitle = 'Identity Providers';

    /**
     * [Node] Node Modal View
     *
     * @var bool
     */
    public static $modalForms = false;

    /**
     * [Node] Node ACP Restrictions
     *
     * @var array
     */
    protected static $restrictions = array(
        'app' => 'okta',
        'module' => 'integrations',
        'prefix' => 'providers_'
    );

    /**
     * [Node] Get title
     *
     * @return    string
     */
    protected function get__title()
    {
        // Return the node's title
        return $this->name;
    }

    /**
     * [Db] Return the string representation of the object, the id
     *
     * @return    string
     */
    public function __toString()
    {
        // Return the id
        return (string) $this->name;
    }

    /**
     * Search
     *
     * @param   string      $column Column to search
     * @param   string      $query  Search query
     * @param   string|null $order  Column to order by
     * @param   mixed       $where  Where clause
     * @return  array
     */
    public static function search($column, $query, $order, $where = array())
    {
        // If the column is title which is passed using the default node search table
        if ($column == '_title') {
            // Set the column to what we actually want to look at
            $column = 'name';
        }

        // Call parent
        return parent::search($column, $query, 'name', $where=array());
    }

    /**
     * [Node] Add/Edit Form
     *
     * @param    \IPS\Helpers\Form $form The form
     * @return    void
     */
    public function form(&$form)
    {
        // Form
        $form->addHeader('header');
        $form->addMessage('message');
        $form->addMessage(\IPS\Member::loggedIn()->language()->addToStack('okta_login_handler_info', false, array( 'sprintf' => array( \IPS\okta\Manager\Configuration::i()->redirectUrl ) )));
        $form->add(new \IPS\Helpers\Form\Text('name', $this->name ? $this->name : null, true, array( 'placeholder' => 'Okta' )));
        $form->add(new \IPS\Helpers\Form\Text('provider', $this->provider ? $this->provider : null, true, array( 'placeholder' => 'https://yourcompany.okta.com' )));
        $form->add(new \IPS\Helpers\Form\Text('client_id', $this->client_id ? $this->client_id : null, true));
        $form->add(new \IPS\Helpers\Form\Text('client_secret', $this->client_secret ? $this->client_secret : null, true));
        $form->add(new \IPS\Helpers\Form\Stack('scopes', $this->scopes ? json_decode($this->scopes, true) : array(), true));
        $form->add(new \IPS\Helpers\Form\YesNo('verify_host', $this->verify_host, true));
        $form->add(new \IPS\Helpers\Form\YesNo('verify_peer', $this->verify_peer, true));
        $cert = $this->certificate ? \IPS\File::get('Certificate', $this->certificate_url) : null;
        $form->add(new \IPS\Helpers\Form\Upload('certificate', $cert, false, array( 'storageExtension' => 'okta_Certificate', 'obscure' => false, 'storageContainer' => 'certificates', 'multiple' => false, 'allowedFileTypes' => array( 'cer', 'p12', 'pem' ) )));
        $form->add(new \IPS\Helpers\Form\Text('register_url', $this->register_url ? $this->register_url : null, false));
        $form->add(new \IPS\Helpers\Form\Text('logout_url', $this->logout_url ? $this->logout_url : null, false));
        $form->add(new \IPS\Helpers\Form\YesNo('remember_me', $this->remember_me, true));
    }

    /**
     * [Node] Format form values from add/edit form for save
     *
     * @param    array $values Values from the form
     * @return    array
     */
    public function formatFormValues($values)
    {
        // JSON encode the scopes
        if (isset($values['scopes'])) {
            // JSON
            $values['scopes'] = json_encode($values['scopes']);
        }

        // If we have a certificate
        if (isset($values['certificate']) and $values['certificate'] instanceof \IPS\File\FileSystem) {
            // Set the cert path
            $file = $values['certificate'];
            $values['certificate'] = $file->url->__toString();
            $values['certificate_path'] = $file->configuration['dir'] . DIRECTORY_SEPARATOR . $file->container . DIRECTORY_SEPARATOR . $file->filename;
        }

        // Return the values
        return $values;
    }

    /**
     * Return the OIDC Provider
     *
     * @return string
     */
    public function getProvider() : string
    {
        // Return the provider
        return $this->provider;
    }

    /**
     * Return the Client ID
     *
     * @return string
     */
    public function getClientId() : string
    {
        // Return the Client Id
        return $this->client_id;
    }

    /**
     * Return the Client Secret
     *
     * @return string
     */
    public function getClientSecret() : string
    {
        // Return the Client secret
        return $this->client_secret;
    }

    /**
     * Return the Requested Scopes
     *
     * @return array
     */
    public function getScopes() : array
    {
        // Return the scopes
        return json_decode($this->scopes);
    }

    /**
     * Whether or not to verify the host
     *
     * @return bool
     */
    public function setVerifyHost() : bool
    {
        // Verify host
        return $this->verify_host;
    }

    /**
     * Whether or not to verify the peer
     *
     * @return bool
     */
    public function setVerifyPeer() : bool
    {
        // Verify peer
        return $this->verify_peer;
    }

    /**
     * Get the certificate
     *
     * @return mixed
     */
    public function getCertificate()
    {
        // Return the certificate
        return $this->certificate;
    }

    /**
     * Get the certificate path
     *
     * @return mixed
     */
    public function getCertificatePath()
    {
        // Return the certificate path
        return $this->certificate_path;
    }

    /**
     * Get the logout URL
     *
     * @return mixed
     */
    public function getLogoutUrl()
    {
        // Return the logout url
        return $this->logout_url;
    }

    /**
     * Get the registration URL
     *
     * @return mixed
     */
    public function getRegistrationUrl()
    {
        // Return the registration url
        return $this->register_url;
    }

    /**
     * Test the current OIDC settings
     *
     * @return bool
     */
    public function testSettings()
    {
        // Get our OIDC configuration
        $configUrl = rtrim($this->provider, "/") . "/.well-known/openid-configuration";

        // Make our test request
        $response = \IPS\Http\Url::external($configUrl)->request()->get();

        // If we got a response
        if ($response->httpResponseCode == 200 and $response->content != '') {
            // Test passed
            return true;
        }

        // Test did not pass
        return false;
    }
}
