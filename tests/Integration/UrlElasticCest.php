<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Integration;

use Blackcube\Bleet\Tests\Support\DatabaseCestTrait;
use Blackcube\Bleet\Tests\Support\IntegrationTester;
use Blackcube\Bleet\Tests\Support\Url;
use Blackcube\ActiveRecord\Elastic\ElasticSchema;
use Blackcube\ActiveRecord\Elastic\Validator\ElasticRulesManager;
use Yiisoft\Validator\Validator;

/**
 * Integration tests of the Url model with an elastic schema: insertion, validation rules from the schema
 * and queries on virtual columns.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class UrlElasticCest
{
    use DatabaseCestTrait;

    private int $schemaId = 0;

    private static bool $dataSeeded = false;

    private function ensureTestData(): void
    {
        if (self::$dataSeeded) {
            return;
        }

        $schema = new ElasticSchema();
        $schema->setName('UrlSchema');
        $schema->setSchema(json_encode([
            'type' => 'object',
            'properties' => [
                'url' => [
                    'title' => 'Url externe',
                    'type' => 'string',
                    'pattern' => '^https',
                    'minLength' => 8,
                    'description' => 'Url au format https://xxx.yyy.com',
                ],
            ],
            'required' => ['url'],
        ]));
        $schema->save();
        $this->schemaId = $schema->getId();

        self::$dataSeeded = true;
    }

    public function testTablesAndSchemaCreated(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify tables are created and schema is inserted');

        $schema = ElasticSchema::query()->andWhere(['id' => $this->schemaId])->one();

        $I->assertNotNull($schema);
        $I->assertEquals('UrlSchema', $schema->getName());

        $decoded = json_decode($schema->getSchema(), true);
        $I->assertArrayHasKey('properties', $decoded);
        $I->assertArrayHasKey('url', $decoded['properties']);
        $I->assertEquals('string', $decoded['properties']['url']['type']);
        $I->assertEquals('^https', $decoded['properties']['url']['pattern']);
        $I->assertEquals(8, $decoded['properties']['url']['minLength']);
        $I->assertContains('url', $decoded['required']);
    }

    public function testInsertUrlsWithElasticProperties(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('insert several urls with elastic properties');

        $url1 = new Url();
        $url1->setName('Google');
        $url1->elasticSchemaId = $this->schemaId;
        $url1->url = 'https://www.google.com';
        $url1->insert();

        $url2 = new Url();
        $url2->setName('GitHub');
        $url2->elasticSchemaId = $this->schemaId;
        $url2->url = 'https://github.com';
        $url2->insert();

        $url3 = new Url();
        $url3->setName('Blackcube');
        $url3->elasticSchemaId = $this->schemaId;
        $url3->url = 'https://www.blackcube.io';
        $url3->insert();

        $url4 = new Url();
        $url4->setName('Urltest Site');
        $url4->elasticSchemaId = $this->schemaId;
        $url4->url = 'https://urltest.example.com';
        $url4->insert();

        $urlCount = Url::query()->count();
        $I->assertEquals(4, $urlCount);

        $loaded = Url::query()->andWhere(['id' => $url1->getId()])->one();
        $I->assertNotNull($loaded);
        $I->assertEquals('Google', $loaded->getName());
        $I->assertEquals('https://www.google.com', $loaded->url);

        $loaded4 = Url::query()->andWhere(['id' => $url4->getId()])->one();
        $I->assertEquals('https://urltest.example.com', $loaded4->url);
    }

    public function testValidationPassesWithValidHttpsUrl(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify validation passes with valid https url');

        $url = new Url();
        $url->setName('Valid Site');
        $url->elasticSchemaId = $this->schemaId;
        $url->url = 'https://valid.example.com';

        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($url);

        $validator = new Validator();
        $result = $validator->validate($url->getElasticValues(), $rules);

        $I->assertTrue($result->isValid());
    }

    public function testValidationFailsWithHttpUrl(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify validation fails with http url (not https)');

        $url = new Url();
        $url->setName('Invalid Site');
        $url->elasticSchemaId = $this->schemaId;
        $url->url = 'http://invalid.example.com';

        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($url);

        $validator = new Validator();
        $result = $validator->validate($url->getElasticValues(), $rules);

        $I->assertFalse($result->isValid());
        $I->assertNotEmpty($result->getErrors());
    }

    public function testValidationFailsWithUrlTooShort(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify validation fails with url too short (minLength: 8)');

        $url = new Url();
        $url->setName('Short');
        $url->elasticSchemaId = $this->schemaId;
        $url->url = 'https:/';

        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($url);

        $validator = new Validator();
        $result = $validator->validate($url->getElasticValues(), $rules);

        $I->assertFalse($result->isValid());
    }

    public function testValidationFailsWithEmptyUrl(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify validation fails with empty url (required)');

        $url = new Url();
        $url->setName('Empty');
        $url->elasticSchemaId = $this->schemaId;

        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($url);

        $validator = new Validator();
        $result = $validator->validate($url->getElasticValues(), $rules);

        $I->assertFalse($result->isValid());
    }

    public function testSaveOnlyIfValid(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify model is saved only if validation passes');

        $validUrl = new Url();
        $validUrl->setName('Valid');
        $validUrl->elasticSchemaId = $this->schemaId;
        $validUrl->url = 'https://valid.test.com';

        $rulesManager = new ElasticRulesManager();
        $rules = $rulesManager->getRules($validUrl);
        $validator = new Validator();
        $result = $validator->validate($validUrl->getElasticValues(), $rules);

        if ($result->isValid()) {
            $validUrl->insert();
        }

        $saved = Url::query()->andWhere(['name' => 'Valid'])->one();
        $I->assertNotNull($saved);
        $I->assertEquals('https://valid.test.com', $saved->url);

        $invalidUrl = new Url();
        $invalidUrl->setName('Invalid');
        $invalidUrl->elasticSchemaId = $this->schemaId;
        $invalidUrl->url = 'http://invalid.test.com';

        $rules = $rulesManager->getRules($invalidUrl);
        $result = $validator->validate($invalidUrl->getElasticValues(), $rules);

        if ($result->isValid()) {
            $invalidUrl->insert();
        }

        $notSaved = Url::query()->andWhere(['name' => 'Invalid'])->one();
        $I->assertNull($notSaved);
    }

    public function testElasticQueryWithLikeOnVirtualColumn(IntegrationTester $I): void
    {
        $this->ensureTestData();
        $I->wantTo('verify elastic query works with LIKE on virtual url column');

        $url1 = new Url();
        $url1->setName('First');
        $url1->elasticSchemaId = $this->schemaId;
        $url1->url = 'https://www.google.com';
        $url1->insert();

        $url2 = new Url();
        $url2->setName('Second');
        $url2->elasticSchemaId = $this->schemaId;
        $url2->url = 'https://urltest.example.com';
        $url2->insert();

        $url3 = new Url();
        $url3->setName('Third');
        $url3->elasticSchemaId = $this->schemaId;
        $url3->url = 'https://another-urltest-site.com';
        $url3->insert();

        $ids = [
            $url1->getId(),
            $url2->getId(),
            $url3->getId(),
        ];
        $query = Url::query()
            ->andWhere(['id' => $ids])
            ->andWhere([
                'like',
                'url',
                'urltest',
            ]);

        $I->assertEquals(2, $query->count());

        $names = [];
        /** @var Url $url */
        foreach ($query->each() as $url) {
            $names[] = $url->getName();
        }
        $I->assertContains('Second', $names);
        $I->assertContains('Third', $names);
        $I->assertNotContains('First', $names);
    }
}
