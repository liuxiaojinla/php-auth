<?php
namespace Xin\Auth;

use Xin\Auth\Contracts\AuthenticRule as AuthenticRuleContract;
use Xin\Auth\Exceptions\AuthenticRuleException;

class AuthenticRule implements AuthenticRuleContract
{

	/**
	 * 规则方案
	 *
	 * @var string
	 */
	protected $scheme;

	/**
	 * 规则实体
	 *
	 * @var string
	 */
	protected $rule;

	/**
	 * 规则参数
	 *
	 * @var array
	 */
	protected $options;

	/**
	 * AuthenticRule constructor.
	 *
	 * @param string $scheme
	 * @param string $rule
	 * @param array $options
	 */
	public function __construct($scheme, $rule, array $options = [])
	{
		$this->scheme = $scheme;
		$this->rule = $rule;
		$this->options = $options;
	}

	/**
	 * 解析字符串规则
	 *
	 * @param string $fullRule
	 * @return static
	 * @throws \Xin\Auth\Exceptions\AuthenticRuleException
	 */
	public static function parse($fullRule)
	{
		if (empty($fullRule)) {
			throw new AuthenticRuleException("authentic rule invalid.");
		}

		$result = parse_url($fullRule);

		if (!isset($result['scheme']) || empty($scheme = $result['scheme'])) {
			throw new AuthenticRuleException("authentic rule scheme invalid.");
		}

		$path = ($result['host'] ?: '') . ($result['path'] ?: '');
		if (empty($path)) {
			throw new AuthenticRuleException("authentic rule path invalid.");
		}

		$options = $result['query'] ?: [];
		if (is_string($options)) {
			parse_str($options, $options);
		}

		return new static($scheme, $path, $options);
	}

	/**
	 * 获取规则方案
	 *
	 * @return string
	 */
	public function getScheme()
	{
		return $this->scheme;
	}

	/**
	 * 获取规则实体
	 *
	 * @return string
	 */
	public function getEntity()
	{
		return $this->rule;
	}

	/**
	 * 获取扩展参数
	 *
	 * @return array
	 */
	public function getOptions()
	{
		return $this->options;
	}

	/**
	 * @return string
	 */
	public function __toString()
	{
		return $this->scheme . ':' . $this->rule;
	}

}
