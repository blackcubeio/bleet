<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Support;

use Blackcube\ActiveRecord\Elastic\ElasticTrait;
use Blackcube\ActiveRecord\Elastic\Validator\ElasticRulesManager;
use Yiisoft\ActiveRecord\ActiveQueryInterface;
use Yiisoft\ActiveRecord\ActiveRecord;
use Yiisoft\ActiveRecord\ActiveRecordInterface;
use Yiisoft\Validator\Result;
use Yiisoft\Validator\Validator;

/**
 * Url model using ElasticTrait with inline JSON Schema.
 * Schema is defined directly in the class via $defaultJsonSchema override.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class UrlWithAttribute extends ActiveRecord
{
    use ElasticTrait;

    protected int $id;
    protected string $name = '';

    private const URL_SCHEMA = <<<'JSON'
{
    "type": "object",
    "properties": {
        "url": {
            "title": "Url externe",
            "type": "string",
            "pattern": "^https",
            "minLength": 8,
            "description": "Url au format https://xxx.yyy.com"
        }
    },
    "required": ["url"]
}
JSON;

    public function __construct()
    {
        $this->defaultJsonSchema = self::URL_SCHEMA;
    }

    public static function query(ActiveRecordInterface|string|null $modelClass = null): ActiveQueryInterface
    {
        return new UrlQuery($modelClass ?? static::class);
    }

    /**
     * Validate the model's elastic properties.
     */
    public function validate(): Result
    {
        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($this);
        $validator = new Validator();
        return $validator->validate($this->getElasticValues(), $rules);
    }

    public function tableName(): string
    {
        return '{{%urlsWithAttribute}}';
    }

    public function getId(): ?int
    {
        return $this->id ?? null;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }
}
