<?php

namespace App\Tests\ConferenceMapper;

use App\Entity\Rooms;
use App\Entity\RoomStatus;
use App\Entity\Server;
use App\Repository\CallerRoomRepository;
use App\Service\api\ConferenceMapperService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class ConferenceMapperCallerExternalStatus extends KernelTestCase
{
    public function testFindRoomStatusFromOtherServer()
    {
        // Mock for the HttpClient
        $httpClientMock = $this->createMock(HttpClientInterface::class);

        // Example Room and Token
        $room = new Rooms();
        $room->setServer(new Server());
        $room->getServer()->setdeboEventSyncUrl('http://example.com');
        $room->setUid('example_uid');
        $token = 'example_token';

        // Example response
        $responseMock = $this->createMock(ResponseInterface::class);
        $responseMock->method('toArray')->willReturn(['status' => 'ROOM_STARTED']);

        // Configure the HttpClientMock to return the response
        $httpClientMock->method('request')->willReturn($responseMock);

        // Create the service object with the HttpClientMock
        $conferenceMapperService = self::getContainer()->get(ConferenceMapperService::class);
        $conferenceMapperService->setHttpClient($httpClientMock);

        // Call the function
        $result = $conferenceMapperService->findRoomStatusFromOtherServer($room, $token);

        // Expectation: The status is 'ROOM_STARTED', so the result should be true
        $this->assertTrue($result);
    }



    public function testFindRoomStatusFromOtherServerCLosed()
    {
        // Mock for the HttpClient
        $httpClientMock = $this->createMock(HttpClientInterface::class);

        // Example Room and Token
        $room = new Rooms();
        $room->setServer(new Server());
        $room->getServer()->setdeboEventSyncUrl('http://example.com');
        $room->setUid('example_uid');
        $token = 'example_token';

        // Example response
        $responseMock = $this->createMock(ResponseInterface::class);
        $responseMock->method('toArray')->willReturn(['status' => 'ROOM_CLOSED']);

        // Configure the HttpClientMock to return the response
        $httpClientMock->method('request')->willReturn($responseMock);

        // Create the service object with the HttpClientMock
        $conferenceMapperService = self::getContainer()->get(ConferenceMapperService::class);
        $conferenceMapperService->setHttpClient($httpClientMock);

        // Call the function
        $result = $conferenceMapperService->findRoomStatusFromOtherServer($room, $token);

        $this->assertFalse($result);
    }




}
