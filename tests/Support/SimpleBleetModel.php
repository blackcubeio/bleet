<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Support;

use Blackcube\BridgeFormModel\BridgeFormModel;
use Yiisoft\Validator\Rule\Email;
use Yiisoft\Validator\Rule\Length;
use Yiisoft\Validator\Rule\Required;

/**
 * Simple BridgeFormModel for testing (without #[Elastic]).
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class SimpleBleetModel extends BridgeFormModel
{
    public string $name = '';
    public string $email = '';

    public function scenarios(): array
    {
        return [
            self::SCENARIO_DEFAULT => [
                'name',
                'email',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'name' => [
                new Required(),
                new Length(min: 2, max: 100),
            ],
            'email' => [
                new Required(),
                new Email(),
            ],
        ];
    }

    public function getPropertyLabels(): array
    {
        return [
            'name' => 'Full name',
            'email' => 'Email address',
        ];
    }

    public function getPropertyHints(): array
    {
        return [
            'name' => 'Your first and last name',
            'email' => 'A valid email is required',
        ];
    }

    public function getPropertyPlaceholders(): array
    {
        return [
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
        ];
    }
}
