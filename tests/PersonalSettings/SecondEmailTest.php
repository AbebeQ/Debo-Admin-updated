<?php

namespace App\Tests\PersonalSettings;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockFileSessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class SecondEmailTest extends WebTestCase
{
    public function testSucess(): void
    {

        $client = static::createClient();
        $urlGen = self::getContainer()->get(UrlGeneratorInterface::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $translator = self::getContainer()->get(TranslatorInterface::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $client->loginUser($user);

        $crawler = $client->request('GET', '/room/secondEmail/change');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.modal-header', 'Personal Settings');
        $buttonCrawlerNode = $crawler->selectButton('Save');
        $form = $buttonCrawlerNode->form();
        $form['second_email[secondEmail]'] = 'testcc@test.com, test@cc.de';

        $client->submit($form);
        $this->assertResponseRedirects($urlGen->generate('dashboard'));
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);

        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $flashMessage = $crawler->filter('.snackbar')->text();
        self::assertEquals($flashMessage, $translator->trans('Personal settings changed successfully'));


        self::assertEquals('testcc@test.com, test@cc.de', $user->getSecondEmail());
    }
    public function testInvalidEmail(): void
    {

        $client = static::createClient();

        $urlGen = self::getContainer()->get(UrlGeneratorInterface::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $translator = self::getContainer()->get(TranslatorInterface::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $client->loginUser($user);

        $crawler = $client->request('GET', '/room/secondEmail/change');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.modal-header', 'Personal Settings');
        $buttonCrawlerNode = $crawler->selectButton('Save');
        $form = $buttonCrawlerNode->form();
        $form['second_email[secondEmail]'] = 'testcc@test, test@cc.de';

        $client->submit($form);
        $this->assertResponseRedirects($urlGen->generate('dashboard'));
        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $flashMessage = $crawler->filter('.snackbar')->text();
        self::assertEquals($flashMessage, 'Invalid email. Please check your email address.');

        self::assertEquals(null, $user->getSecondEmail());
    }
    public function testCombined(): void
    {

        $client = static::createClient();
        $urlGen = self::getContainer()->get(UrlGeneratorInterface::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $translator = self::getContainer()->get(TranslatorInterface::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $client->loginUser($user);
        $crawler = $client->request('GET', '/room/secondEmail/change');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.modal-header', 'Personal Settings');
        $buttonCrawlerNode = $crawler->selectButton('Save');
        $form = $buttonCrawlerNode->form();
        $form['second_email[secondEmail]'] = 'testcc@test.com, test@cc.de';

        $client->submit($form);
        $this->assertResponseRedirects($urlGen->generate('dashboard'));
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);

        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $flashMessage = $crawler->filter('.snackbar .bg-success')->text();
        self::assertEquals($flashMessage, 'Personal settings changed successfully.');


        self::assertEquals('testcc@test.com, test@cc.de', $user->getSecondEmail());

        $crawler = $client->request('GET', '/room/secondEmail/change');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.modal-header', 'Personal Settings');
        $buttonCrawlerNode = $crawler->selectButton('Save');
        $form = $buttonCrawlerNode->form();
        $form['second_email[secondEmail]'] = 'testcc@test, test@cc.de';

        $client->submit($form);
        $this->assertResponseRedirects($urlGen->generate('dashboard'));

        $crawler = $client->request('GET', '/room/dashboard');
        self::assertResponseIsSuccessful();
        $flashMessage = $crawler->filter('.snackbar .bg-danger')->text();
        self::assertEquals($flashMessage, 'Invalid email. Please check your email address.');

        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        self::assertEquals('testcc@test.com, test@cc.de', $user->getSecondEmail());
    }
}
