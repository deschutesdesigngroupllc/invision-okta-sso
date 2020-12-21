<?php

namespace IPS\okta\modules\admin\system;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * handlers
 */
class _handlers extends \IPS\Dispatcher\Controller
{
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
        // Call parent
        parent::execute();
    }

    /**
     * Redirect
     *
     * @return  void
     */
    protected function manage()
    {
        // Redirect to login handlers page
        \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=core&module=settings&controller=login', 'admin'));
    }
}
