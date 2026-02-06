<?php



namespace App\Service;

use App\Entity\Rooms;
use App\Entity\Server;
use App\Entity\User;
use App\Service\Jigasi\JigasiService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class NotificationService
{
    private $mailer;
    private $parameterBag;
    private $ics;
    private $twig;
    private $translator;
    private $jigasiService;
    public function __construct(MailerService $mailerService, ParameterBagInterface $parameterBag, IcsService $icsService, Environment $environment, TranslatorInterface $translator, JigasiService $jigasiService)
    {
        $this->mailer = $mailerService;
        $this->parameterBag = $parameterBag;
        $this->twig = $environment;
        $this->translator = $translator;
        $this->jigasiService = $jigasiService;
    }

    function createIcs(Rooms $rooms, User $user, $url, $method = 'REQUEST')
    {
        $this->ics = new IcsService();
        $this->ics->setMethod($method);
        if ($rooms->getModerator() !== $user) {
            $organizer = $rooms->getModerator()->getEmail();
        } else {
            $organizer = 'moderator' . '@' . 'debo-admin' . '.de';
            $this->ics->setIsModerator(true);
        }
        $this->ics->setTimezoneStart(clone($rooms->getStart()));
        if ($user->getTimeZone()) {
            $this->ics->setTimezoneId($user->getTimeZone());
        }
        $description = $this->translator->trans('You have been added to a videoconference.', ['{server}' => $rooms->getServer()->getServerName()]) .
            '\n\n' .
            $this->translator->trans('Please join the videoconference via attached link.\nName: {name} \nModerator: {moderator} ', ['{name}' => $rooms->getName(), '{moderator}' => $rooms->getModerator()->getFirstName() . ' ' . $rooms->getModerator()->getLastName()])
            . ($rooms->getAgenda() ? '\n\n' . $this->translator->trans('Agenda') . ':\n' . implode('\n', explode("\r\n", $rooms->getAgenda())) . '\n\n' : '\n\n') .
            $this->translator->trans('You will need this information to join the conference:\nConference Id: {id} \nYour email address: {email}', ['{id}' => $rooms->getUid(), '{email}' => $user->getEmail()])
            . '\n\n' .
            $url .
            '\n\n' .
            $this->translator->trans('You are receiving this email because you have been invited to a video conference.');


        if ($this->jigasiService->getRoomPin($rooms) && $this->jigasiService->getNumber($rooms)) {
            $description = $description . '\n\n\n' . $this->translator->trans('email.sip.text') . '\n';

            foreach ($this->jigasiService->getNumber($rooms) as $key => $value) {
                foreach ($value as $data) {
                    $description = $description
                        . sprintf('(%s) %s %s: %s# (%s,,%s#) \n', $key, $data, $this->translator->trans('email.sip.pin'), $this->jigasiService->getRoomPin($rooms), $data, $this->jigasiService->getRoomPin($rooms));
                }
            }
        }

        $this->ics->add(
            [
                'uid' => md5($rooms->getUid()),
                'location' => $this->translator->trans('debo conference'),
                'description' => $description,
                'dtstart' => $rooms->getStartwithTimeZone($user)->format('Ymd') . "T" . $rooms->getStartwithTimeZone($user)->format("His"),
                'dtend' => $rooms->getEndwithTimeZone($user)->format('Ymd') . "T" . $rooms->getEndwithTimeZone($user)->format("His"),
                'summary' => $rooms->getName(),
                'sequence' => $rooms->getSequence(),
                'organizer' => 'MAILTO:' . $organizer,
                'attendee' => $user->getEmail(),
                'transport' => 'opaque',
                'class' => 'public'
            ]
        );

        return $this->ics->toString();
    }

    function sendNotification($content, $subject, User $user, Server $server, Rooms $rooms = null, $attachement = []): bool
    {
        return $this->mailer->sendEmail(
            $user,
            $subject,
            $content,
            $server,
            $rooms ? $rooms->getModerator()->getEmail() : null,
            $rooms,
            $attachement
        );
    }


    function sendCron($content, $subject, User $user, Server $server, Rooms $rooms): bool
    {
        return $this->mailer->sendEmail(
            $user,
            $subject,
            $content,
            $server,
            $rooms->getModerator()->getEmail(),
            $rooms
        );
    }
}
