<?php

namespace Xin\Auth\Contracts;


interface Factory
{

	/**
	 * 尝试从本地缓存获取守卫者
	 *
	 * @param string|null $name
	 * @return \Xin\Auth\Contracts\Guard|\Xin\Auth\Contracts\StatefulGuard
	 */
	public function guard($name = null);

	/**
	 * 选择一个默认的守卫者
	 *
	 * @param string $name
	 * @return void
	 */
	public function shouldUse($name);

}
