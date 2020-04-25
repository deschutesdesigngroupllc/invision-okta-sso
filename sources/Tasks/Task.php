<?php

namespace IPS\oidc\Tasks;

/* To prevent PHP errors (extending class does not exist) revealing path */

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

class _Task extends \IPS\Node\Model
{
	/**
	 * [ActiveRecord] Database Table
	 *
	 * @var string
	 */
	public static $databaseTable = 'oidc_tasks';

	/**
	 * Return the task title
	 *
	 * @return mixed
	 */
	public function get__title()
	{
		// Return the task title
		$class = "\\IPS\\oidc\\Tasks\\{$this->key}";
		return $class::$title;
	}

	/**
	 * Return the task title
	 *
	 * @return string
	 */
	public function __toString()
	{
		// Return the task title
		return (string) $this->_title;
	}
}