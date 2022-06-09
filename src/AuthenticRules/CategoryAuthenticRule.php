<?php

namespace Xin\Auth\AuthenticRules;

use Xin\Auth\AuthenticRule;

class CategoryAuthenticRule extends AuthenticRule
{

	/**
	 * 规则方案
	 */
	public const SCHEME_NAME = 'category';

	/**
	 * CategoryAuthenticRule constructor.
	 *
	 * @param string $id
	 */
	public function __construct($id)
	{
		parent::__construct(self::SCHEME_NAME, $id);
	}

}
