<?php

namespace IPS\okta\modules\admin\integrations;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * providers
 */
class _providers extends \IPS\Node\Controller
{
    /**
     * Node Class
     */
    protected $nodeClass = 'IPS\okta\Integration\Provider';

    /**
     * @brief   Has been CSRF-protected
     */
    public static $csrfProtected = true;
    
    /**
     * Execute
     *
     * @return  void
     */
    public function execute()
    {
        // Check permissions
        \IPS\Dispatcher::i()->checkAcpPermission('providers_manage');

        // Call parent
        parent::execute();
    }
}
