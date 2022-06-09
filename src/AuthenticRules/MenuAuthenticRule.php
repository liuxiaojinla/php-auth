<?php

namespace Xin\Auth\AuthenticRules;

use Xin\Auth\AuthenticRule;

class MenuAuthenticRule extends AuthenticRule
{

	/**
	 * 规则方案
	 */
	public const SCHEME_NAME = 'url';

	/**
	 * MenuAuthenticRule constructor.
	 *
	 * @param string $rule
	 */
	public function __construct($rule)
	{
		parent::__construct(self::SCHEME_NAME, $rule);
	}

}
