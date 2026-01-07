<?php

namespace Xin\Auth;

use think\Service;
use Xin\Auth\Contracts\Factory;
use Xin\Auth\Contracts\Guard;
use Xin\Support\Arr;

class AuthServiceProvider extends Service
{
	/**
	 * Register the service provider.
	 *
	 * @return void
	 */
	public function register()
	{
		$this->app->bind([
			'auth' => Factory::class,
			Factory::class => AuthManager::class,
			AuthManager::class => function () {
				$config = $this->app->config->get('auth');
				Arr::set($config, 'defaults.key', $this->app->config->get('app.key'));

				$auth = new AuthManager($config);
				$auth->setContainer($this->app);

				return $auth;
			},
		]);

		$this->app->bind('auth.guard', function () {
			return $this->app->make('auth')->guard();
		});

		$this->app->bind(Guard::class, function () {
			return $this->app->make('auth')->guard();
		});
	}
}
