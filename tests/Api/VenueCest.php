<?php

declare(strict_types=1);

namespace Tests\Api;

use Tests\Support\ApiTester;

class VenueCest
{
    private int $id;

    public function _before(ApiTester $I): void
    {
        $I->haveHttpHeader('Accept', 'application/json');
        $I->haveHttpHeader('Content-Type', 'application/json');
    }

    public function tryCreateEndpoint(ApiTester $I): void
    {
        $I->sendPost('/api/venues', [
            'name' => 'test_69481f54788662.62030374',
            'description' => 'test_69481f547887d4.96243323',
            'createdBy' => 79,
        ]);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(201);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('post', '/venues', $body, 201);
        $this->id = $I->grabDataFromResponseByJsonPath('$.id')[0];
    }

    public function tryIndexEndpoint(ApiTester $I): void
    {
        $I->sendGet('/api/venues');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('get', 'venues', $body);
    }

    public function tryViewEndpoint(ApiTester $I): void
    {
        $I->sendGet('/api/venues/' . $this->id);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('get', '/venues/{id}', $body);
    }

    public function tryUpdateEndpoint(ApiTester $I): void
    {
        $I->sendPatch('/api/venues/' . $this->id, [
            'name' => 'test_69481f54788f22.05833438',
            'description' => 'test_69481f54788f68.99952299',
            'createdBy' => 89,
        ]);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('patch', '/venues/{id}', $body);
    }

    public function tryDeleteEndpoint(ApiTester $I): void
    {
        $I->sendDelete('/api/venues/' . $this->id);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseCodeIs(204);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('delete', '/venues/{id}', $body, 204);
    }
}
