<?php

namespace App\Controller;

use App\Entity\Rooms;
use App\UtilsHelper;
use App\Repository\RoomsRepository;

use App\Service\ServerUserManagment;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @Route("/room/report")
 */
class ReportController extends AbstractController
{
    private TranslatorInterface $translator;
    private RoomsRepository $roomsRepository;
    private $roomStatusRepository;
    private ServerUserManagment $serverUserManagment;
    public function __construct(
        TranslatorInterface $translator,
        RoomsRepository $roomsRepository,
        \App\Repository\RoomStatusRepository $roomStatusRepository,
        ServerUserManagment $serverUserManagment
    ) {
        $this->translator = $translator;
        $this->roomsRepository = $roomsRepository;
        $this->roomStatusRepository = $roomStatusRepository;
        $this->serverUserManagment = $serverUserManagment;
    }

    /**
     * @Route("/", name="app_report")
     */
    public function index(): Response
    {
        $user = $this->getUser();
        $runningRooms = $this->roomsRepository->findRuningRooms($user);
        $todayRooms = $this->roomsRepository->findTodayRooms($user);
        
        $roomsFutureList = $this->roomsRepository->findRoomsInFuture($user);
        $future = [];
        foreach ($roomsFutureList as $data) {
            $future[$data->getStartwithTimeZone($user)->format('Ymd')][] = $data;
        }
        
        $persistantRooms = $this->roomsRepository->getMyPersistantRooms($user, 0);
        $roomsPast = $this->roomsRepository->findRoomsInPast($user, 0);
        $favorites = $this->roomsRepository->findFavoriteRooms($user);
        $servers = $this->serverUserManagment->getServersFromUser($user);
        
        $today = (new \DateTime('now'))->setTimezone(new \DateTimeZone($user->getTimeZone()));
        $tomorrow = (clone $today)->modify('+1day');
        
        // Prepare Chart Data
        $dailyStats = [];
        $allRoomsForStats = array_merge($roomsPast, $todayRooms, $roomsFutureList);
        
        foreach ($allRoomsForStats as $room) {
            $date = $room->getStartwithTimeZone($user)->format('Y-m-d');
            if (!isset($dailyStats[$date])) {
                $dailyStats[$date] = 0;
            }
            $dailyStats[$date]++;
        }
        
        // Sort by date key
        ksort($dailyStats);
        
        // Calculate Stats
        $totalServers = count($servers);
        $totalPast = $this->roomsRepository->countPastRooms($user);
        $totalFuture = count($roomsFutureList);
        $totalPersistent = count($persistantRooms);
        $totalConferences = $totalPast + $totalFuture + $totalPersistent;
        
        $allConferences = array_merge($persistantRooms, $roomsFutureList, $roomsPast);
        
        // Use the new repository method for accurate total participants count
        $totalParticipants = $this->roomsRepository->countTotalParticipants($user);
        if ($totalParticipants === null) $totalParticipants = 0;
        
        // Fetch specific participant list
        $participantList = $this->roomsRepository->findUniqueParticipants($user);

        return $this->render('report/overview.html.twig', [
            'title' => $this->translator->trans('report.title'),
            'runningRooms' => $runningRooms,
            'todayRooms' => $todayRooms,
            'futureRooms' => $roomsFutureList, // Raw list for stats
            'roomsFuture' => $future, // Grouped for tabs
            'persistantRooms' => $persistantRooms,
            'roomsPast' => $roomsPast,
            'favorite' => $favorites, // Note: singular 'favorite' as in snippet
            'servers' => $servers,
            'today' => $today,
            'tomorrow' => $tomorrow,
            'chartData' => $dailyStats,
            'totalServers' => $totalServers,
            'totalConferences' => $totalConferences,
            'totalParticipants' => $totalParticipants,
            'allConferences' => $allConferences,
            'participantList' => $participantList,
        ]);
    }

    /**
     * @Route("/global/pdf", name="app_report_global_pdf")
     */
    public function downloadGlobalPdf(): Response
    {
        $user = $this->getUser();
        $runningRooms = $this->roomsRepository->findRuningRooms($user);
        $todayRooms = $this->roomsRepository->findTodayRooms($user);
        $futureRooms = $this->roomsRepository->findRoomsInFuture($user);
        $persistantRooms = $this->roomsRepository->getMyPersistantRooms($user, 0);
        $pastRooms = $this->roomsRepository->findRoomsInPast($user, 0);
        $servers = $this->serverUserManagment->getServersFromUser($user);
        $participantList = $this->roomsRepository->findUniqueParticipants($user);
        
        $timeZone = $user->getTimeZone() ? $user->getTimeZone() : (new \DateTime())->getTimezone()->getName();
        $projectDir = $this->getParameter('kernel.project_dir');
        
        // Base64 encode images for Dompdf
        $logoPath = $projectDir . '/public/favicon-large.ico';
        if (!file_exists($logoPath)) $logoPath = $projectDir . '/public/logo.png';
        
        $faviconPath = $projectDir . '/public/favicon-large.ico';
        if (!file_exists($faviconPath)) $faviconPath = $projectDir . '/public/favicon.png';
        
        $logoData = null;
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoData = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $faviconData = null;
        if (file_exists($faviconPath)) {
            $type = pathinfo($faviconPath, PATHINFO_EXTENSION);
            $data = file_get_contents($faviconPath);
            $faviconData = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // Font injection for Amharic support
        $fontPath = $projectDir . '/public/fonts/AbyssinicaSIL-Regular.ttf';

        $generatedAt = new \DateTime();

        $html = $this->renderView('report/manager_pdf.html.twig', [
            'title' => $this->translator->trans('Debo Admin Report'),
            'user' => $user,
            'timezone' => $timeZone,
            'logoData' => $logoData,
            'faviconData' => $faviconData,
            'fontData' => $fontPath,
            'runningRooms' => $runningRooms,
            'todayRooms' => $todayRooms,
            'futureRooms' => $futureRooms,
            'persistantRooms' => $persistantRooms,
            'pastRooms' => $pastRooms,
            'totalConferences' => count($futureRooms) + count($persistantRooms) + count($pastRooms) + count($runningRooms),
            'totalParticipants' => $this->roomsRepository->countTotalParticipants($user),
            'participantList' => $participantList,
            'servers' => $servers,
            'generatedAt' => $generatedAt,
        ]);
        
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', $this->getParameter('kernel.project_dir'));
        
        // Use a writable directory for fonts
        $fontDir = $this->getParameter('kernel.project_dir') . '/var/dompdf';
        $options->set('fontDir', $fontDir);
        $options->set('fontCache', $fontDir);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response(
            $dompdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="manager-report-' . $generatedAt->format('Y-m-d') . '.pdf"',
            ]
        );
    }

    /**
     * @Route("/{id}", name="app_report_create")
     */
    public function create(
        #[MapEntity(mapping: ['id' => 'id'])]
        ?Rooms $room
    ): Response
    {
        if (!UtilsHelper::isAllowedToOrganizeRoom($this->getUser(), $room)) {
            throw  new NotFoundHttpException('Room not Found');
        }
        $timeZone = $this->getUser()->getTimeZone() ? $this->getUser()->getTimeZone() : (new \DateTime())->getTimezone()->getName();
        return $this->render(
            'report/index.html.twig',
            [
                'timezone' => $timeZone,
                'title' => $this->translator->trans('report.title'),
                'room' => $room
            ]
        );
    }

    /**
     * @Route("/{id}/pdf", name="app_report_pdf")
     */
    public function downloadPdf(
        #[MapEntity(mapping: ['id' => 'id'])]
        ?Rooms $room
    ): Response
    {
        if (!UtilsHelper::isAllowedToOrganizeRoom($this->getUser(), $room)) {
            throw  new NotFoundHttpException('Room not Found');
        }

        $timeZone = $this->getUser()->getTimeZone() ? $this->getUser()->getTimeZone() : (new \DateTime())->getTimezone()->getName();
        
        // Font injection for Amharic support
        $projectDir = $this->getParameter('kernel.project_dir');
        $fontPath = $projectDir . '/public/fonts/AbyssinicaSIL-Regular.ttf';

        $generatedAt = new \DateTime();

        $html = $this->renderView('report/pdf.html.twig', [
            'timezone' => $timeZone,
            'fontData' => $fontPath,
            'title' => $this->translator->trans('report.title'),
            'room' => $room,
            'generatedAt' => $generatedAt,
        ]);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', $this->getParameter('kernel.project_dir'));

        // Use a writable directory for fonts
        $fontDir = $this->getParameter('kernel.project_dir') . '/var/dompdf';
        $options->set('fontDir', $fontDir);
        $options->set('fontCache', $fontDir);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response(
            $dompdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="room-report-' . $room->getName() . '-' . $generatedAt->format('Y-m-d') . '.pdf"',
            ]
        );
    }
}
