<?php

namespace App\Tests\deboEvents\controller;

use App\Tests\deboEvents\service\deboEventsServiceTest;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class deboWebhookControllerTest extends WebTestCase
{
    public function testAuthenticationSuccess(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer 123456']);
        $crawler = $client->request('POST', '/debo/events/room/created',);

        $this->assertResponseIsSuccessful();
    }
    public function testAuthenticationFailure(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer abcdef']);
        $crawler = $client->request('POST', '/debo/events/room/created',);

        $this->assertEquals(401, $client->getResponse()->getStatusCode());
    }
    public function testCreateRoom(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer 123456']);
        $crawler = $client->jsonRequest('POST', '/debo/events/room/created',deboEventsServiceTest::$roomCreatedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());
    }
    public function testDestroyRoom(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer 123456']);
        $crawler = $client->jsonRequest('POST', '/debo/events/room/created',deboEventsServiceTest::$roomCreatedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());
        $crawler = $client->jsonRequest('POST', '/debo/events/room/destroyed',deboEventsServiceTest::$roomDestroyedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());
    }
    public function testJoinRoom(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer 123456']);
        $crawler = $client->jsonRequest('POST', '/debo/events/room/created',deboEventsServiceTest::$roomCreatedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/occupant/joined',deboEventsServiceTest::$participantJoinedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/occupant/left',deboEventsServiceTest::$participantLeftD);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/room/destroyed',deboEventsServiceTest::$roomDestroyedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"success":true}', $client->getResponse()->getContent());
    }
    public function testErrorRoom(): void
    {
        $client = static::createClient([],['HTTP_AUTHORIZATION' => 'Bearer 123456']);
        $crawler = $client->jsonRequest('POST', '/debo/events/room/created',deboEventsServiceTest::$roomDestroyedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"succes":false,"error":"Room debo ID not found"}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/occupant/joined',deboEventsServiceTest::$participantLeftD);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"succes":false,"error":"Wrong occupant ID. The occupant is not in the database"}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/occupant/left',deboEventsServiceTest::$participantJoinedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"succes":false,"error":"Room debo ID not found"}', $client->getResponse()->getContent());

        $crawler = $client->jsonRequest('POST', '/debo/events/room/destroyed',deboEventsServiceTest::$participantJoinedData);
        $this->assertResponseIsSuccessful();
        $this->assertTrue($client->getResponse()->headers->contains('Content-Type', 'application/json'), 'Invalid JSON response');
        $this->assertJsonStringEqualsJsonString('{"succes":false,"error":"Room debo ID not found"}', $client->getResponse()->getContent());
    }
}
