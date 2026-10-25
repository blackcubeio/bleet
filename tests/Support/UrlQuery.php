<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Support;

use Blackcube\ActiveRecord\Elastic\BaseElasticQueryTrait;
use Blackcube\ActiveRecord\Elastic\ElasticQueryInterface;
use Blackcube\ActiveRecord\QualifyColumnTrait;
use Blackcube\ActiveRecord\BuildFormulaeTrait;
use Blackcube\ActiveRecord\Elastic\BuildElasticFormulaeTrait;
use Blackcube\ActiveRecord\FormulaeExpressionInterface;
use Yiisoft\ActiveRecord\ActiveQuery;

/**
 * Active query of the test Url model: column qualification and formulae.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class BaseUrlQuery extends ActiveQuery
{
    use QualifyColumnTrait;
    use BuildFormulaeTrait;
}

/**
 * Elastic active query of the test Url model: elastic columns in conditions and formulae.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class UrlQuery extends BaseUrlQuery implements ElasticQueryInterface, FormulaeExpressionInterface
{
    use BaseElasticQueryTrait;
    use BuildElasticFormulaeTrait;
}
