<?php

namespace Xin\Auth;

use Xin\Auth\Contracts\Factory;
use Xin\Capsule\Manager;

class AuthManager extends Manager implements Factory
{
	/**
	 * 默认的驱动键名
	 */
	public const DEFAULT_DRIVER_KEY = 'guard';

	/**
	 * 驱动的列表键名
	 */
	public const DRIVER_CONFIG_KEY = 'guards';

	/**
	 * 默认的驱动类型
	 */
	public const DEFAULT_DRIVER_VALUE = 'api';

	/**
	 * @inheritDoc
	 */
	public function guard(string $name = null)
	{
		return $this->driver($name);
	}

	/**
	 * @inheritDoc
	 */
	public function shouldUse(string $name)
	{
		$this->setDefaultDriver($name);
	}

	/**
	 * 创建Jwt驱动
	 * @param string $name
	 * @param array $config
	 * @return mixed
	 */
	protected function createJwtDriver(string $name, array $config)
	{
		if (empty($config['key']) && $this->getConfig('defaults.key')) {
			$config['key'] = $this->getConfig('defaults.key');
		}

		if (empty($config['cipher']) && $this->getConfig('defaults.cipher')) {
			$config['cipher'] = $this->getConfig('defaults.cipher');
		}

		return $this->container->make(JwtTokenGuard::class, [
			'config' => array_merge($config, [
				'name' => $name,
			]),
		]);
	}

	/**
	 * 创建令牌驱动
	 * @param string $name
	 * @param array $config
	 * @return mixed
	 */
	protected function createTokenDriver(string $name, array $config)
	{
		return $this->container->make(TokenGuard::class, [
			'config' => array_merge($config, [
				'name' => $name,
			]),
		]);
	}

	/**
	 * 创建会话驱动
	 * @param string $name
	 * @param array $config
	 * @return mixed
	 */
	protected function createSessionDriver(string $name, array $config)
	{
		return $this->container->make(SessionGuard::class, [
			'config' => array_merge($config, [
				'name' => $name,
			]),
		]);
	}
}
