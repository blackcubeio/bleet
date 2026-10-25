<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Support;

use Blackcube\BridgeFormModel\BridgeFormModel;
use Yiisoft\Validator\Rule\BooleanValue;
use Yiisoft\Validator\Rule\Email;
use Yiisoft\Validator\Rule\Required;

/**
 * Form model of the hydration tests: an administrator with its scenarios and rules.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Administrator extends BridgeFormModel
{
    private string $email = '';
    private string $password = '';
    private bool $rememberMe = false;

    public function scenarios(): array
    {
        return [
            self::SCENARIO_DEFAULT => [
                'email',
                'password',
                'rememberMe',
            ],
        ];
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function isRememberMe(): bool
    {
        return $this->rememberMe;
    }

    public function rules(): array
    {
        return [
            'email' => [
                new Required(),
                new Email(),
            ],
            'password' => [new Required()],
            'rememberMe' => [new BooleanValue()],
        ];
    }

    public function getPropertyLabels(): array
    {
        return [
            'email' => 'Email address',
            'password' => 'Password',
            'rememberMe' => 'Remember me',
        ];
    }

    public function getPropertyHints(): array
    {
        return [
            'email' => 'Use your work email',
            'password' => 'At least 8 characters',
        ];
    }

    public function getPropertyPlaceholders(): array
    {
        return [
            'email' => 'admin@example.com',
            'password' => '********',
        ];
    }
}
