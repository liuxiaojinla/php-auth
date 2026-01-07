<?php

namespace Xin\Auth;

class AuthenticationException extends \Exception
{
	/**
	 * 所有被检查的守卫。
	 *
	 * @var array
	 */
	protected $guards;

	/**
	 * 应将用户重定向到的路径。
	 *
	 * @var string|null
	 */
	protected $redirectTo;

	/**
	 * 创建新的身份验证异常。
	 *
	 * @param  string  $message
	 * @param  array  $guards
	 * @param  string|null  $redirectTo
	 * @return void
	 */
	public function __construct($message = 'Unauthenticated.', array $guards = [], $redirectTo = null)
	{
		parent::__construct($message);

		$this->guards = $guards;
		$this->redirectTo = $redirectTo;
	}

	/**
	 * 获取检查过的守卫。
	 *
	 * @return array
	 */
	public function guards()
	{
		return $this->guards;
	}

	/**
	 * 获取用户应重定向到的路径。
	 *
	 * @return string|null
	 */
	public function redirectTo()
	{
		return $this->redirectTo;
	}
}
