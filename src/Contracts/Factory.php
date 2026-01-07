<?php

namespace Xin\Auth\Contracts;

interface Factory
{
	/**
	 * 获取认证实例
	 *
	 * @param string|null $name
	 * @return mixed
	 */
	public function guard(string $name = null);

	/**
	 * 配置默认的认证实例
	 *
	 * @param string $name
	 * @return void
	 */
	public function shouldUse(string $name);
}
