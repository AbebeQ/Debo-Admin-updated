<?php

namespace App\Tests\Indexer;

use App\Repository\UserRepository;
use App\Service\IndexUser;
use App\Service\IndexUserService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class IndexerServiceTest extends KernelTestCase
{
    public function testIndexer(): void
    {
        $kernel = self::bootKernel();

        $this->assertSame('test', $kernel->getEnvironment());
        $indexer = self::getContainer()->get(IndexUserService::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['username' => 'debo@local.com']);
        $index = $indexer->indexUser($user);
        self::assertEquals($user->getIndexer(), $index);
        self::assertNull($indexer->indexUser(null));
        $user->setSpezialProperties(null);
        $index = $indexer->indexUser($user);
        self::assertEquals('debo@local.com debo@local.com test user', $index);
        self::assertNull($indexer->indexUser(null));
    }
    public function testIndexerMobile(): void
    {
        $kernel = self::bootKernel();

        $this->assertSame('test', $kernel->getEnvironment());
        $indexer = self::getContainer()->get(IndexUserService::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['username' => 'debo@local.com']);
        $index = $indexer->indexUser($user);
        self::assertEquals($user->getIndexer(), $index);
        self::assertNull($indexer->indexUser(null));
        $user->setSpezialProperties(['mobile'=>'+49 (012) 0123456','email1'=>'email1@test.com']);
        $index = $indexer->indexUser($user);
        self::assertEquals('debo@local.com debo@local.com test user 490120123456 email1@test.com', $index);
        self::assertNull($indexer->indexUser(null));
    }
}
