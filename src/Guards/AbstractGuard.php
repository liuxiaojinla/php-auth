<?php

namespace Xin\Auth\Guards;

use Xin\Auth\Contracts\AuthVerifyType;
use Xin\Auth\Contracts\Guard as GuardContract;
use Xin\Auth\Contracts\UserProvider as UserProviderContract;
use Xin\Auth\Exceptions\AuthenticationException;

abstract class AbstractGuard implements GuardContract
{

    /**
     * @var string
     */
    protected $name;

    /**
     * @var mixed
     */
    protected $user;

    /**
     * @var array
     */
    protected $config;

    /**
     * @var UserProviderContract
     */
    protected $provider;

    /**
     * @var \Closure
     */
    protected $preCheckCallback;

    /**
     * AbstractGuard constructor.
     *
     * @param string $name
     * @param array $config
     * @param UserProviderContract|null $provider
     */
    public function __construct($name, array $config, UserProviderContract $provider = null)
    {
        $this->name = $name;
        $this->config = $config;
        $this->provider = $provider;
    }

    /**
     * @inheritDoc
     */
    public function temporaryUser($user)
    {
        $this->user = $user;
    }

    /**
     * @inheritDoc
     */
    public function guest()
    {
        return !$this->check();
    }

    /**
     * @inheritDoc
     */
    public function check()
    {
        try {
            return $this->getUserId(AuthVerifyType::NOT);
        } catch (AuthenticationException $e) {
            return false;
        }
    }

    /**
     * @inheritDoc
     * @throws \Xin\Auth\AuthenticationException
     */
    public function getUserId($verifyType = AuthVerifyType::BASE)
    {
        return $this->getUser('id', 0, $verifyType);
    }

    /**
     * @inheritDoc
     * @throws \Xin\Auth\AuthenticationException
     */
    public function getUser($field = null, $default = null, $verifyType = AuthVerifyType::BASE)
    {
        if (is_null($this->user)) {
            $this->user = $this->resolveUser();
        }

        if ($verifyType && is_null($this->user)) {
            throw new AuthenticationException(
                $this->name,
                isset($this->config['auth_url']) ? $this->config['auth_url'] : '',
                $this->config
            );
        }

        if ($verifyType) {
            $this->preCheck($this->user, $verifyType);
        }

        if (empty($field)) {
            return $this->user;
        }

        return isset($this->user[$field]) ? $this->user[$field] : $default;
    }

    /**
     * @return mixed
     */
    abstract protected function resolveUser();

    /**
     * 预检查数据
     *
     * @param mixed $user
     * @param int $verifyType
     */
    protected function preCheck($user, $verifyType)
    {
        if (!$this->preCheckCallback) {
            return;
        }

        call_user_func($this->preCheckCallback, $user, $verifyType);
    }

    /**
     * @return array
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * @inheritDoc
     */
    public function setPreCheckCallback(\Closure $preCheckCallback)
    {
        if (!is_callable($preCheckCallback)) {
            throw new \RuntimeException("setPreCheckCallback first parameter must callback.");
        }

        $this->preCheckCallback = $preCheckCallback;
    }

    /**
     * 获取用户提供者
     *
     * @return \Xin\Auth\Contracts\UserProvider|null
     */
    public function getProvider()
    {
        return $this->provider;
    }

}
