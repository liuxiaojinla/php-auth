<?php

namespace Xin\Auth\Contracts;

use think\Model;

/**
 * 登录服务接口
 * @template TUser of Model
 */
interface Guard
{

	/**
	 * 尝试登录
	 *
	 * @param array $credentials
	 * @param bool $remember
	 * @return string
	 */
	public function attempt(array $credentials = [], $remember = false);

	/**
	 * 登录
	 *
	 * @param Model $user
	 * @return string
	 */
	public function login($user);

	/**
	 * 验证
	 *
	 * @return bool
	 */
	public function check();

	/**
	 * 登出
	 *
	 * @return mixed
	 */
	public function logout();

	/**
	 * 获取用户信息
	 *
	 * @return Model
	 */
	public function user();

	/**
	 * 是否有用户
	 *
	 * @return bool
	 */
	public function hasUser();

	/**
	 * 设置用户
	 *
	 * @param Model $user
	 * @return void
	 */
	public function setUser($user);

	/**
	 * 忘记用户
	 *
	 * @return void
	 */
	public function forgetUser();

	/**
	 * 游客
	 *
	 * @return bool
	 */
	public function guest();

	/**
	 * 获取用户ID
	 *
	 * @return int|string
	 */
	public function id();

	/**
	 * 获取token
	 *
	 * @return string
	 */
	public function token();

	/**
	 * 验证
	 * @param array $credentials
	 * @return bool
	 */
	public function validate(array $credentials = []);
}
