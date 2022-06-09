<?php

namespace Xin\Auth\ThinkPHP\Guards;

use think\Container;
use Xin\Auth\Guards\AbstractStatefulGuard;
use Xin\Auth\Contracts\UserProvider as UserProviderContract;

/**
 * Class TokenUser
 */
class TokenGuard extends AbstractStatefulGuard
{

	use EventHelpers, TokenGuardHelpers;

	/**
	 * @var \think\App
	 */
	protected $app;

	/**
	 * @var \think\Request
	 */
	protected $request;

	/**
	 * @var \think\Cache
	 */
	protected $cache;

	/**
	 * TokenGuard constructor.
	 *
	 * @param string $name
	 * @param array $config
	 * @param UserProviderContract $provider
	 */
	public function __construct($name, array $config, UserProviderContract $provider)
	{
		parent::__construct($name, $config, $provider);

		$this->app = Container::getInstance();

		$this->request = $this->app['request'];
		$this->cache = $this->app['cache'];

		$this->authTokenResolver = $this->getDefaultAuthTokenResolver();
	}

	/**
	 * @inheritDoc
	 */
	public function logout()
	{
		parent::logout();
		$this->cache->delete($this->getAuthToken());
	}

	/**
	 * @inheritDoc
	 */
	protected function updateSession($user)
	{
		$this->cache->set($this->getAuthToken(), $user);
	}

	/**
	 * @inheritDoc
	 */
	protected function resolveUser()
	{
		return $this->cache->get($this->getAuthToken());
	}

}
