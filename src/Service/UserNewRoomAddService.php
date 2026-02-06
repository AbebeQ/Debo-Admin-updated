<?php



namespace App\Service;

use App\Entity\Rooms;
use App\Entity\User;
use App\UtilsHelper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class UserNewRoomAddService
{
    public function __construct(
        private JoinUrlGeneratorService $urlGenerator,
        private PushService             $pushService,
        private EntityManagerInterface  $entityManager,
        private TranslatorInterface     $translator,
        private Environment             $twig,
        private NotificationService     $notificationService,
        private UrlGeneratorInterface   $url,
        private ParameterBagInterface   $parameterBag
    )
    {
    }


    /**
     * we have a not sheduled meeting. So the participabts are getting invited directly
     * @param User $user
     * @param Rooms $room
     * @return bool
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    function addUserToRoom(User $user, Rooms $room)
    {
        $url = $this->urlGenerator->generateUrl($room, $user);
        $content = $this->twig->render('email/addUser.html.twig', ['user' => $user, 'room' => $room, 'url' => $url]);
        $subject = $this->translator->trans('[VideoConference] New Invitation to video conference {name}', ['{name}' => $room->getName()]);
        $ics = $this->notificationService->createIcs($room, $user, $url, 'REQUEST');
        $attachement[] = ['type' => 'text/calendar', 'filename' => substr(UtilsHelper::slugify($room->getName()), 0, 10) . '.ics', 'body' => $ics];
        $this->notificationService->sendNotification($content, $subject, $user, $room->getServer(), $room, $attachement);
        if ($room->getModerator() !== $user) {
            $this->pushService->generatePushNotification(
                $subject,
                $this->translator->trans(
                    'You have been invited to the videoconference {name} by {organizer}.',
                    ['{organizer}' => $room->getModerator()->getFormatedName($this->parameterBag->get('laf_showName')),
                        '{name}' => $room->getName()]
                ),
                $user,
                $this->url->generate('dashboard', [], UrlGeneratorInterface::ABSOLUTE_URL),
                $room->getUid()
            );
        }
        return true;
    }

    /**
     * we have a persistant Room. So the participabts are getting invited directly
     * @param User $user
     * @param Rooms $room
     * @return bool
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    function addUserToPersistantRoom(User $user, Rooms $room)
    {
        $url = $this->urlGenerator->generateUrl($room, $user);
        $content = $this->twig->render('email/addUser.html.twig', ['user' => $user, 'room' => $room, 'url' => $url]);
        $subject = $this->translator->trans('[VideoConference] New Invitation to video conference {name}', ['{name}' => $room->getName()]);
        $this->notificationService->sendNotification($content, $subject, $user, $room->getServer(), $room);
        if ($room->getModerator() !== $user) {
            $this->pushService->generatePushNotification(
                $subject,
                $this->translator->trans(
                    'You have been invited to the videoconference {name} by {organizer}.',
                    ['{organizer}' => $room->getModerator()->getFormatedName($this->parameterBag->get('laf_showName')),
                        '{name}' => $room->getName()]
                ),
                $user,
                $this->url->generate('dashboard', [], UrlGeneratorInterface::ABSOLUTE_URL)
            );
        }

        return true;
    }

    /**
     * we have a shedule Meting. the participants only got a link to shedule their appointments
     * @param User $user
     * @param Rooms $room
     * @return bool
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    function addUserSchedule(User $user, Rooms $room)
    {

        $content = $this->twig->render('email/scheduleMeeting.html.twig', ['user' => $user, 'room' => $room,]);
        $subject = $this->translator->trans('[Click here to go to the poll] There is a new invitation to Click here to go to the poll {name}', ['{name}' => $room->getName()]);
        $this->notificationService->sendNotification($content, $subject, $user, $room->getServer(), $room);
        if ($room->getModerator() !== $user) {
            $this->pushService->generatePushNotification(
                $subject,
                $this->translator->trans(
                    'You have been invited to find a date {name} by {organizer}.',
                    ['{organizer}' => $room->getModerator()->getFormatedName($this->parameterBag->get('laf_showName')),
                        '{name}' => $room->getName()]
                ),
                $user,
                $this->url->generate('schedule_public_main', ['scheduleId' => $room->getUid(), 'userId' => $user->getUid()], UrlGeneratorInterface::ABSOLUTE_URL)
            );
        }
        return true;
    }

    /**
     * we have a not sheduled meeting. So the participabts are getting invited directly
     * @param User $user
     * @param Rooms $room
     * @return bool
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    function addWaitinglist(User $user, Rooms $room)
    {
        $content = $this->twig->render('email/waitingList.html.twig', ['user' => $user, 'room' => $room]);
        $subject = $this->translator->trans('[VideoConference] Added to the waiting list');
        $this->notificationService->sendNotification($content, $subject, $user, $room->getServer(), $room);
        if ($room->getModerator() !== $user) {
            $this->pushService->generatePushNotification(
                $subject,
                $this->translator->trans(
                    'You have been added to the waiting list for: {name} ',
                    ['{name}' => $room->getName()]
                ),
                $user,
                $this->url->generate('dashboard', [], UrlGeneratorInterface::ABSOLUTE_URL)
            );
        }
        return true;
    }
}
