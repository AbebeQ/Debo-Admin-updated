<?php

namespace App\Service;

use App\Entity\Notification;
use App\Entity\Rooms;
use App\Entity\User;
use App\Service\Lobby\DirectSendService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class PushService
{
    private $em;
    private $urlGenerator;
    private $directSend;
    private $translator;

    public function __construct(EntityManagerInterface $entityManager, UrlGeneratorInterface $urlGenerator, DirectSendService $directSend, TranslatorInterface $translator)
    {
        $this->em = $entityManager;
        $this->urlGenerator = $urlGenerator;
        $this->directSend = $directSend;
        $this->translator = $translator;
    }

    public function generatePushNotification($title, $text, User $user, $url = null, $id = '0x00', $icon = null, $type = 'general', array $params = [])
    {
        $topic = 'personal/' . $user->getUid();
        $this->directSend->sendBrowserNotification($topic, $this->translator->trans($title, $params), $this->translator->trans($text, $params), $text, $id, 'info');
        $this->directSend->sendRefreshDashboard($topic);
        
        // Also create a persistent notification in database
        $this->createNotification($user, $title, $text, $url, $icon, $type, $params);
        
        return true;
    }

    public function getNotification(User $user)
    {
        $res = [];
        $notifications = $this->em->getRepository(Notification::class)->createQueryBuilder('n')
            ->where('n.user = :user')
            ->setParameter('user', $user)
            ->orderBy('n.isRead', 'ASC')
            ->addOrderBy('n.createdAt', 'DESC')
            ->setMaxResults(20)
            ->getQuery()
            ->getResult();

        foreach ($notifications as $data) {
            $params = $data->getParameters() ?? [];
            $title = $this->translator->trans($data->getTitle(), $params);
            $message = $this->translator->trans($data->getText(), $params);

            $tmp = [
                'id' => $data->getId(),
                'title' => $title,
                'message' => $message,
                'createdAt' => $data->getCreatedAt()->format('c'),
                'url' => $data->getUrl() ?: $this->urlGenerator->generate('dashboard', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'read' => $data->isRead(),
                'icon' => $data->getIcon() ?? $this->getDefaultIcon($data->getType()),
                'type' => $data->getType() ?? 'general'
            ];
            $res[] = $tmp;
        }

        return $res;
    }

    /**
     * Create a new notification in database
     */
    private function createNotification(User $user, string $title, string $text, ?string $url = null, ?string $icon = null, ?string $type = 'general', array $params = []): void
    {
        $notification = new Notification();
        $notification->setUser($user);
        $notification->setTitle($title);
        $notification->setText($text);
        $notification->setParameters($params);
        $notification->setUrl($url);
        $notification->setIcon($icon);
        $notification->setType($type);
        $notification->setCreatedAt(new \DateTime());

        $this->em->persist($notification);
        $this->em->flush();
    }

    /**
     * Get notification count without deleting them
     */
    public function getNotificationCount(User $user): int
    {
        return $this->em->getRepository(Notification::class)
            ->count(['user' => $user, 'isRead' => false]);
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead(User $user): void
    {
        $notifications = $this->em->getRepository(Notification::class)->findBy(['user' => $user, 'isRead' => false]);
        foreach ($notifications as $notification) {
            $notification->setIsRead(true);
        }
        $this->em->flush();
    }

    /**
     * Create server added notification
     */
    public function createServerAddedNotification(User $user, string $serverName, ?string $serverId = null): void
    {
        $url = $serverId ? $this->urlGenerator->generate('servers_manage') : null;
        $this->generatePushNotification(
            'New Server Added',
            'Server "{name}" has been successfully added to your account.',
            $user,
            $url,
            'server-' . ($serverId ?? uniqid()),
            'bi-hdd-stack',
            'server_added',
            ['{name}' => $serverName]
        );
    }

    /**
     * Create conference added notification
     */
    public function createConferenceAddedNotification(User $user, \App\Entity\Rooms $room): void
    {
        $isPersistent = $room->getPersistantRoom();
        $title = $isPersistent ? 'New Persistent Conference' : 'New Scheduled Conference';
        $conferenceName = $room->getName();
        $conferenceId = $room->getId();

        $url = $this->urlGenerator->generate('room_new');
        $this->generatePushNotification(
            $title,
            'Conference "{name}" has been successfully created and added to your account.',
            $user,
            $url,
            'conference-' . ($conferenceId ?? uniqid()),
            'bi-camera-video',
            'conference_added',
            ['{name}' => $conferenceName]
        );
    }

    /**
     * Create poll conference notification
     */
    public function createPollConferenceNotification(User $user, string $pollTitle, ?string $pollId = null): void
    {
        $url = $pollId ? $this->urlGenerator->generate('schedule_admin', ['id' => $pollId]) : null;
        $this->generatePushNotification(
            'New Appointment Poll',
            'Appointment poll "{name}" has been successfully created and added to your account.',
            $user,
            $url,
            'poll-' . ($pollId ?? uniqid()),
            'bi-calendar-check',
            'poll_conference',
            ['{name}' => $pollTitle]
        );
    }

    /**
     * Create meeting reminder notification
     */
    public function createMeetingReminderNotification(User $user, string $meetingName, \DateTime $startTime, ?string $meetingId = null): void
    {
        $formattedTime = $startTime->format('H:i');
        $url = $meetingId ? $this->urlGenerator->generate('room_join', ['room' => $meetingId, 't' => 'b']) : null;
        $this->generatePushNotification(
            'Meeting Reminder',
            'Meeting "{name}" starts at {time}.',
            $user,
            $url,
            'meeting-' . ($meetingId ?? uniqid()),
            'bi-alarm',
            'meeting_reminder',
            ['{name}' => $meetingName, '{time}' => $formattedTime]
        );
    }

    /**
     * Create server edited notification
     */
    public function createServerEditedNotification(User $user, string $serverName, ?string $serverId = null): void
    {
        $url = $serverId ? $this->urlGenerator->generate('servers_manage') : null;
        $this->generatePushNotification(
            'Server Updated',
            'Server "{name}" has been successfully updated.',
            $user,
            $url,
            'server-edit-' . ($serverId ?? uniqid()),
            'bi-pencil-square',
            'server_edited',
            ['{name}' => $serverName]
        );
    }

    /**
     * Create server deleted notification
     */
    public function createServerDeletedNotification(User $user, string $serverName): void
    {
        $this->generatePushNotification(
            'Server Deleted',
            'Server "{name}" has been removed.',
            $user,
            null,
            'server-delete-' . uniqid(),
            'bi-trash',
            'server_deleted',
            ['{name}' => $serverName]
        );
    }

    /**
     * Create conference edited notification
     */
    public function createConferenceEditedNotification(User $user, string $conferenceName, ?string $conferenceId = null): void
    {
        $url = $conferenceId ? $this->urlGenerator->generate('room_edit', ['id' => $conferenceId]) : null;
        $this->generatePushNotification(
            'Conference Updated',
            'Conference "{name}" has been updated successfully.',
            $user,
            $url,
            'conference-edit-' . ($conferenceId ?? uniqid()),
            'bi-pencil-square',
            'conference_edited',
            ['{name}' => $conferenceName]
        );
    }

    /**
     * Create conference deleted notification
     */
    public function createConferenceDeletedNotification(User $user, string $conferenceName): void
    {
        $this->generatePushNotification(
            'Conference Deleted',
            'Conference "{name}" has been deleted.',
            $user,
            null,
            'conference-delete-' . uniqid(),
            'bi-trash-fill',
            'conference_deleted',
            ['{name}' => $conferenceName]
        );
    }

    /**
     * Create poll edited notification
     */
    public function createPollEditedNotification(User $user, string $pollTitle, ?string $pollId = null): void
    {
        $url = $pollId ? $this->urlGenerator->generate('schedule_admin', ['id' => $pollId]) : null;
        $this->generatePushNotification(
            'Poll Updated',
            'Appointment poll "{name}" has been updated.',
            $user,
            $url,
            'poll-edit-' . ($pollId ?? uniqid()),
            'bi-pencil-square',
            'poll_edited',
            ['{name}' => $pollTitle]
        );
    }

    /**
     * Create poll transformed to meeting notification
     */
    public function createPollMeetingNotification(User $user, string $conferenceName, ?string $conferenceId = null): void
    {
        $url = $this->urlGenerator->generate('room_new');
        $this->generatePushNotification(
            'Poll Transformed to Meeting',
            'The appointment poll has been successfully transformed into the meeting "{name}" and added to your schedule.',
            $user,
            $url,
            'poll-meeting-' . ($conferenceId ?? uniqid()),
            'bi-calendar-check',
            'poll_meeting',
            ['{name}' => $conferenceName]
        );
    }

    /**
     * Create server permission added notification
     */
    public function createServerPermissionAddedNotification(User $user, string $serverName): void
    {
        $url = $this->urlGenerator->generate('servers_manage');
        $this->generatePushNotification(
            'Server Access Granted',
            'You have been granted access to the server "{name}".',
            $user,
            $url,
            'server-permission-' . uniqid(),
            'bi-shield-check',
            'server_permission',
            ['{name}' => $serverName]
        );
    }

    /**
     * Create ownership transferred notification
     */
    public function createOwnershipTransferredNotification(User $user, string $conferenceName, ?string $conferenceId = null): void
    {
        $url = $this->urlGenerator->generate('room_new');
        $this->generatePushNotification(
            'Ownership Transferred',
            'Ownership of the conference "{name}" has been transferred to you.',
            $user,
            $url,
            'ownership-' . ($conferenceId ?? uniqid()),
            'bi-person-check',
            'ownership_transferred',
            ['{name}' => $conferenceName]
        );
    }

    /**
     * Get default icon based on notification type
     */
    private function getDefaultIcon(?string $type): string
    {
        $icons = [
            'server_added' => 'bi-hdd-stack',
            'server_edited' => 'bi-pencil-square',
            'server_deleted' => 'bi-trash',
            'server_permission' => 'bi-shield-check',
            'conference_added' => 'bi-camera-video',
            'conference_edited' => 'bi-pencil-square',
            'conference_deleted' => 'bi-trash-fill',
            'ownership_transferred' => 'bi-person-check',
            'poll_conference' => 'bi-clipboard-check',
            'poll_edited' => 'bi-pencil-square',
            'poll_meeting' => 'bi-calendar-check',
            'user_joined' => 'bi-person-plus',
            'meeting_reminder' => 'bi-alarm',
            'system_alert' => 'bi-exclamation-triangle',
            'general' => 'bi-bell'
        ];

        return $icons[$type] ?? 'bi-bell';
    }
}