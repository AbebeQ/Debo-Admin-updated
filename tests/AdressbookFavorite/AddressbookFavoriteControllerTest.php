<?php

namespace App\Tests\AdressbookFavorite;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AddressbookFavoriteControllerTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();
        $userRepository = static::getContainer()->get(UserRepository::class);
        $crawler = $client->request('GET', '/');
        $testUser = $userRepository->findOneByUsername('debo@local.com');
        $user2 = $userRepository->findOneBy(['email' => 'test@local2.de']);
        $client->loginUser($testUser);
        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        self::assertEquals(0, $crawler->filter('.isAddressbookFavorite')->count());
        $crawler = $client->request('GET', '/room/adressbook/favorite/' . $user2->getUid());
        self::assertResponseRedirects('/room/dashboard');
        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.snackbar', 'You have successfully added Test2, 1234, User2, Test2 as a favorite.');
        self::assertEquals(2, $crawler->filter('.isAddressbookFavorite')->count());
        $crawler = $client->request('GET', '/room/adressbook/favorite/' . $user2->getUid());
        self::assertResponseRedirects('/room/dashboard');
        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.snackbar', 'You have removed Test2, 1234, User2, Test2 as favorite.');
        self::assertEquals(0, $crawler->filter('.isAddressbookFavorite')->count());
    }
}
