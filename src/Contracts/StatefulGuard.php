<?php

namespace Xin\Auth\Contracts;

interface StatefulGuard extends Guard
{

	/**
	 * 登录
	 *
	 * @param mixed $user
	 * @return \Xin\Auth\Auth\Guard
	 */
	public function login($user);

	/**
	 * 根据ID登录
	 *
	 * @param mixed $id
	 * @return \Xin\Auth\Auth\Guard
	 */
	public function loginUsingId($id);

	/**
	 * 根据属性登录
	 *
	 * @param array $credentials
	 * @param \Closure|null $notExistCallback
	 * @param \Closure|null $preCheckCallback
	 * @return \Xin\Auth\Auth\Guard
	 */
	public function loginUsingCredential(
		array    $credentials,
		\Closure $notExistCallback = null,
		\Closure $preCheckCallback = null
	);

	/**
	 * 退出登录
	 *
	 * @return void
	 */
	public function logout();

}
