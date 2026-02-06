<?php

namespace App\Tests\Addressbook;

use App\Repository\AddressGroupRepository;
use App\Repository\UserRepository;
use App\Service\ParticipantSearchService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class AdressbookTest extends KernelTestCase
{
    public const SEARCHUSERPOSITIVE = [
        'test@local2.de',
        'local2.de',
        'test',
        'Test2',
        'User2',
        '1234',
        'Test2'
    ];

    public function testfindUserandGroups(): void
    {
        $kernel = self::bootKernel();

        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userfind = $userRepo->findOneBy(['email' => 'test@local2.de']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $groupFind = $groupRepo->findOneBy(['name' => 'testgroup']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        foreach (self::SEARCHUSERPOSITIVE as $data) {
            self::assertEquals($userfind, $userRepo->findMyUserByIndex($data, $user)[0]);
        }
        self::assertEquals(0, sizeof($userRepo->findMyUserByIndex('User12', $user)));
        self::assertEquals($userfind, $userRepo->findMyUserByIndex('Test2', $user)[0]);
        self::assertEquals($groupFind, $groupRepo->findMyAddressBookGroupsByName('Testgr', $user)[0]);
        self::assertEquals($groupFind, $groupRepo->findMyAddressBookGroupsByName('Test', $user)[0]);
        self::assertEquals(0, sizeof($groupRepo->findMyAddressBookGroupsByName('Testwe', $user)));
    }
    public function testgenerateUSer(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userfind = $userRepo->findOneBy(['email' => 'test@local2.de']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $groupFind = $groupRepo->findOneBy(['name' => 'testgroup']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'test';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithEmptyUser($userArr, $string);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'id' => "debo2@local.com", 'roles' => ['participant', 'moderator']],
                ['name' => 'debo@local3.com', 'nameNoIcon' => 'debo@local3.com', 'id' => "debo@local3.com", 'uid' => 'opqrstuvw', 'roles' => ['participant', 'moderator']]
            ],
            $res
        );
        $string = '1234';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithEmptyUser($userArr, $string);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'id' => "debo2@local.com", 'roles' => ['participant', 'moderator']],
            ],
            $res
        );
        $string = 'asdf';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithEmptyUser($userArr, $string);
        $this->assertEquals(
            [
                ['name' => "asdf", 'id' => "asdf", 'nameNoIcon' => 'asdf', 'roles' => ['participant', 'moderator']],
            ],
            $res
        );
        $string = 'TEst2';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithEmptyUser($userArr, $string);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'id' => "debo2@local.com", 'roles' => ['participant', 'moderator']],
            ],
            $res
        );
    }
    public function testNoUserFoundandGenerate(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userfind = $userRepo->findOneBy(['email' => 'test@local2.de']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $groupFind = $groupRepo->findOneBy(['name' => 'testgroup']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'asdf';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithEmptyUser($userArr, $string);
        $this->assertEquals(
            [
                ['name' => $string, 'id' => $string, 'nameNoIcon' => $string, 'roles' => ['participant', 'moderator']]
            ],
            $res
        );
    }
    public function testUserFoundandGenerate(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'test';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'id' => "debo2@local.com", 'roles' => ['participant', 'moderator']],
                ['name' => 'debo@local3.com', 'nameNoIcon' => 'debo@local3.com', 'id' => "debo@local3.com", 'uid' => 'opqrstuvw', 'roles' => ['participant', 'moderator']]
            ],
            $res
        );
        $string = '1234';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'id' => "debo2@local.com", 'roles' => ['participant', 'moderator']],
            ],
            $res
        );
    }
    public function testnoUSerfoundNoGenerate(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'asdf';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr, $string);
        $this->assertEquals(
            [
            ],
            $res
        );
    }
    public function testUserFoundNoModerator(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userLdap = $userRepo->findOneBy(['email' => 'ldapUser@local.de']);
        $user->addAddressbook($userLdap);
        $manager = self::getContainer()->get(EntityManagerInterface::class);
        $manager->persist($user);
        $manager->flush();
        $userRepo->findMyUserByIndex('ldapUser', $user);
        $string = 'ldapUser';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="987654321012" data-toggle="tooltip"></i> AA, 45689, Ldap, LdapUSer',
                    'nameNoIcon' => 'AA, 45689, Ldap, LdapUSer',
                    'id' => 'ldapUser@local.de',
                    'uid' => 'zabcdefghijklmnopqrstuvwxyzabcdefghijklmn',
                    'roles' => ['participant']]
            ],
            $res
        );
    }
    public function testUserFoundNoGenerate(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $userfind = $userRepo->findOneBy(['email' => 'test@local2.de']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $groupFind = $groupRepo->findOneBy(['name' => 'testgroup']);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'test';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'id' => "debo2@local.com", 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'roles' => ['participant', 'moderator']],
                ['name' => 'debo@local3.com', 'id' => "debo@local3.com", 'nameNoIcon' => 'debo@local3.com', 'uid' => 'opqrstuvw', 'roles' => ['participant', 'moderator']]
            ],
            $res
        );
        $string = '1234';
        $userArr = $userRepo->findMyUserByIndex($string, $user);
        $res = $searchService->generateUserwithoutEmptyUser($userArr);
        $this->assertEquals(
            [
                ['name' => '<i class="fa fa-phone" title="9876543210" data-toggle="tooltip"></i> Test2, 1234, User2, Test2', 'nameNoIcon' => 'Test2, 1234, User2, Test2', 'id' => "debo2@local.com", 'uid' => 'mnopqrstuvwxyzabcdefghijklmnop', 'roles' => ['participant', 'moderator']],
            ],
            $res
        );
    }

    public function testgroupFound(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'test';
        $userGroup = $groupRepo->findMyAddressBookGroupsByName($string, $user);
        $res = $searchService->generateGroup($userGroup);
        $this->assertEquals(
            [
                ['name' => "testgroup", 'user' => "debo2@local.com\ndebo@local3.com"],
            ],
            $res
        );
        $string = 'testgroup';
        $userGroup = $groupRepo->findMyAddressBookGroupsByName($string, $user);
        $res = $searchService->generateGroup($userGroup);
        $this->assertEquals(
            [
                ['name' => "testgroup", 'user' => "debo2@local.com\ndebo@local3.com"],
            ],
            $res
        );
        $string = 'testio';
        $userGroup = $groupRepo->findMyAddressBookGroupsByName($string, $user);
        $res = $searchService->generateGroup($userGroup);
        $this->assertEquals([], $res);
    }

    public function testNogroupFound(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $this->assertSame('test', $kernel->getEnvironment());
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $groupRepo = $this->getContainer()->get(AddressGroupRepository::class);
        $userRepo->findMyUserByIndex('test@local2.de', $user);
        $string = 'test';
        $userGroup = $groupRepo->findMyAddressBookGroupsByName($string, $user);
        $res = $searchService->generateGroup($userGroup);
        $string = 'testio';
        $userGroup = $groupRepo->findMyAddressBookGroupsByName($string, $user);
        $res = $searchService->generateGroup($userGroup);
        $this->assertEquals(
            [
            ],
            $res
        );
    }
    public function testgenerateName(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $res = $searchService->buildShowInFrontendString($user);
        self::assertEquals('<i class="fa fa-phone" title="0123456789" data-toggle="tooltip"></i> Test1, 1234, User, Test', $res);
    }

    public function testgenerateNameNoIcon(): void
    {
        $kernel = self::bootKernel();
        $searchService = $this->getContainer()->get(ParticipantSearchService::class);
        $userRepo = self::getContainer()->get(UserRepository::class);
        $user = $userRepo->findOneBy(['email' => 'debo@local.com']);
        $res = $searchService->buildShowInFrontendStringNoString($user);
        self::assertEquals('Test1, 1234, User, Test', $res);
    }
}
