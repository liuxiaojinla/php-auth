<?php

namespace Xin\Auth\Contracts;

interface AuthVerifyType
{

	/**
	 * 不验证
	 */
	public const NOT = 0;

	/**
	 * 验证基础信息
	 */
	public const BASE = 1;

}
