<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Support;

use Blackcube\BridgeFormModel\BridgeFormModel;

/**
 * BridgeFormModel without rules() override - tests default empty rules behavior.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class EmptyRulesBleetModel extends BridgeFormModel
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

}
