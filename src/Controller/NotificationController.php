<?php

namespace App\Controller;

use App\Helper\deboAdminController;
use App\Service\PushService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NotificationController extends deboAdminController
{
    /**
     * @Route("/room/notification", name="notification")
     */
    public function index(PushService $pushService): Response
    {
        return new JsonResponse(['notifications' => $pushService->getNotification($this->getUser())]);
    }
    
    /**
     * @Route("/room/notification/mark-as-read", name="notification_mark_as_read")
     */
    public function markAsRead(Request $request, EntityManagerInterface $entityManager, PushService $pushService): Response
    {
        $notificationId = $request->request->get('id');
        $user = $this->getUser();
        
        if ($notificationId) {
            $notification = $entityManager->getRepository(\App\Entity\Notification::class)->find($notificationId);
            
            if ($notification && $notification->getUser() === $user) {
                $notification->setIsRead(true);
                $entityManager->flush();
                return new JsonResponse(['success' => true]);
            }
        }
        
        return new JsonResponse(['success' => false, 'error' => 'Notification not found'], 400);
    }
    
    /**
     * @Route("/room/notification/mark-all-read", name="notification_mark_all_as_read")
     */
    public function markAllAsRead(PushService $pushService): Response
    {
        $pushService->markAllAsRead($this->getUser());
        return new JsonResponse(['success' => true]);
    }

    /**
     * @Route("/room/notification/count", name="notification_count")
     */
    public function getNotificationCount(PushService $pushService): Response
    {
        $count = $pushService->getNotificationCount($this->getUser());
        return new JsonResponse(['count' => $count]);
    }
}