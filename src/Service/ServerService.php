<?php



namespace App\Service;

use App\Entity\Rooms;
use App\Entity\Server;
use App\Entity\User;
use App\Service\PushService;
use App\UtilsHelper;
use Doctrine\ORM\EntityManagerInterface;
use Firebase\JWT\JWT;
use Psr\Log\LoggerInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class ServerService
{
    private $em;
    private $logger;
    private $notification;
    private $twig;
    private $translator;

    public function __construct(TranslatorInterface $translator, EntityManagerInterface $entityManager, Environment $environment, LoggerInterface $logger, NotificationService $notificationService, private PushService $pushService)
    {
        $this->em = $entityManager;
        $this->logger = $logger;
        $this->notification = $notificationService;
        $this->twig = $environment;
        $this->translator = $translator;
    }

    function addPermission(Server $server, User $user)
    {
        $content = $this->twig->render('email/serverPermission.html.twig', ['user' => $user, 'server' => $server]);
        $subject = $this->translator->trans('[Serverorganization] Your name was added to a meet-debo server');
        $this->notification->sendNotification($content, $subject, $user, $server);
        $this->pushService->createServerPermissionAddedNotification($user, $server->getServerName());

        return true;
    }
    function makeSlug($urlString)
    {
        $counter = 0;
        $slug = UtilsHelper::slugify($urlString);
        $slug = preg_replace('/[^\w\-\ ]/', '', $slug);
        $tmp = $slug;
        while (true) {
            $server = $this->em->getRepository(Server::class)->findOneBy(['slug' => $tmp]);
            if (!$server) {
                return $tmp;
            } else {
                $counter++;
                $tmp = $slug . '-' . $counter;
            }
        }
    }
}
