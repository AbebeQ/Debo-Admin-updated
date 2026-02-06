<?php



namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Form\FormFactoryInterface;

class CronService
{
    private $em;
    private $logger;

    public function __construct(EntityManagerInterface $entityManager, FormFactoryInterface $formBuilder, LoggerInterface $logger)
    {
        $this->em = $entityManager;
        $this->logger = $logger;
    }

    function check($request)
    {
        $message = false;

        if ($request->get('token') !== $this->getParameter('cronToken')) {
            $message = ['error' => true, 'notice' => 'Token Errorhaft', 'token' => $request->get('token'), 'ip' => $request->getClientIp()];
            $this->logger->error($message['notice'], $message);
        }

        if ($this->getParameter('cronIPAdress') !== $request->getClientIp()) {
            $message = ['error' => true, 'notice' => 'IP address not permitted for cron jobs', 'ip' => $request->getClientIp()];
            $this->logger->error($message['notice'], $message);
        }

        return $message;
    }
}
