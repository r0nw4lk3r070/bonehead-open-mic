<?php

declare(strict_types=1);

namespace Tests\Api;

use Tests\Support\ApiTester;

class OpenMicCest
{
    private int $id;

    public function _before(ApiTester $I): void
    {
        $I->haveHttpHeader('Accept', 'application/json');
        $I->haveHttpHeader('Content-Type', 'application/json');
    }

    public function tryCreateEndpoint(ApiTester $I): void
    {
        $I->sendPost('/api/open-mics', [
            'name' => 'test_69486aaf8e2881.07400567',
            'description' => 'test_69486aaf8e28f7.20276700',
        ]);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(201);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('post', '/open-mics', $body, 201);
        $this->id = $I->grabDataFromResponseByJsonPath('$.id')[0];
    }

    public function tryIndexEndpoint(ApiTester $I): void
    {
        $I->sendGet('/api/open-mics');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('get', 'open-mics', $body);
    }

    public function tryViewEndpoint(ApiTester $I): void
    {
        $I->sendGet('/api/open-mics/' . $this->id);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('get', '/open-mics/{id}', $body);
    }

    public function tryUpdateEndpoint(ApiTester $I): void
    {
        $I->sendPatch('/api/open-mics/' . $this->id, [
            'name' => 'test_69486aaf8e2ef8.12701196',
            'description' => 'test_69486aaf8e2f29.46235590',
        ]);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('patch', '/open-mics/{id}', $body);
    }

    public function tryDeleteEndpoint(ApiTester $I): void
    {
        $I->sendDelete('/api/open-mics/' . $this->id);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseCodeIs(204);
        $body = $I->grabResponse();
        $I->canSeeValidApiSpec('delete', '/open-mics/{id}', $body, 204);
    }
}
