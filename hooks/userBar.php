//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class auth0_hook_userBar extends _HOOK_CLASS_
{

/* !Hook Data - DO NOT REMOVE */
public static function hookData() {
 return array_merge_recursive( array (
  'userBar' => 
  array (
    0 => 
    array (
      'selector' => '#elUserSignIn',
      'type' => 'replace',
      'content' => '<a href="{url=\'app=auth0&module=system&controller=login\' seoTemplate=\'auth0_login\'}" id="elUserSignIn">{lang="sign_in"}  <i class="fa fa-caret-down"></i>
</a>',
    ),
  ),
), parent::hookData() );
}
/* End Hook Data */


}
