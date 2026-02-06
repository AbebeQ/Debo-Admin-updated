<?php

namespace App\Controller;

use App\Entity\Rooms;
use App\Form\Type\RoomType;
use App\Helper\deboAdminController;
use App\Service\PushService;
use App\Service\EthiopianDateService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class CalendarController extends deboAdminController
{
    /**
     * @Route("/calendar", name="calendar")
     */
    public function index(Request $request, TranslatorInterface $translator, \App\Service\EthiopianDateService $ethiopianDateService): Response
    {
        // Get current events for the sidebar (you can replace this with actual database events)
        $currentEvents = $this->getSampleEvents();
        
        $ethiopianDate = null;
        $locale = $request->getLocale();
        if ($locale === 'am' || $locale === 'amh') {
            $ethiopianDate = $ethiopianDateService->gregorianToEthiopian(new \DateTime());
        }
        
        return $this->render('calendar/index.html.twig', [
            'title' => $translator->trans('Calendar'),
            'subtitle' => $translator->trans('Full Calendar Page'),
            'currentEvents' => $currentEvents,
            'ethiopianDate' => $ethiopianDate,
        ]);
    }

    /**
     * @Route("/calendar/event/create", name="calendar_event_create")
     */
    public function createEvent(Request $request, TranslatorInterface $translator, PushService $pushService): Response
    {
        $room = new Rooms();
        $form = $this->createForm(RoomType::class, $room, [
            'action' => $this->generateUrl('calendar_event_create')
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $room = $form->getData();
            
            // Set additional room properties
            $room->setStart(new \DateTime());
            $room->setModerator($this->getUser());
            
            $em = $this->doctrine->getManager();
            $em->persist($room);
            $em->flush();

            $pushService->createConferenceAddedNotification($this->getUser(), $room);

            $this->addFlash('success', $translator->trans('Conference created successfully'));
            
            // Return JSON response for AJAX or redirect
            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'message' => 'Conference created successfully',
                    'event' => [
                        'id' => $room->getId(),
                        'title' => $room->getName(),
                        'start' => $room->getStart()?->format('Y-m-d H:i:s'),
                        'end' => $room->getEnddate()?->format('Y-m-d H:i:s'),
                    ]
                ]);
            }

            return $this->redirectToRoute('calendar');
        }

        // Return form for modal
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'content' => $this->renderView('calendar/_create_conference_modal.html.twig', [
                    'form' => $form->createView(),
                ])
            ]);
        }

        return $this->render('calendar/_create_conference_modal.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/calendar/event/{id}/delete", name="calendar_event_delete")
     */
    public function deleteEvent(Request $request, Rooms $room, TranslatorInterface $translator, PushService $pushService): Response
    {
        if ($room->getModerator() !== $this->getUser()) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['success' => false, 'message' => 'No permission to delete this event'], 403);
            }
            $this->addFlash('danger', $translator->trans('No permission to delete this event'));
            return $this->redirectToRoute('calendar');
        }

        $em = $this->doctrine->getManager();
        $roomName = $room->getName();
        $em->remove($room);
        $em->flush();

        $pushService->createConferenceDeletedNotification($this->getUser(), $roomName);

        if ($request->isXmlHttpRequest()) {
            return $this->json(['success' => true, 'message' => 'Event deleted successfully']);
        }

        $this->addFlash('success', $translator->trans('Event deleted successfully'));
        return $this->redirectToRoute('calendar');
    }

    /**
     * @Route("/calendar/events", name="calendar_events")
     */
    public function getEvents(): Response
    {
        // Get events from database
        $events = $this->doctrine->getRepository(Rooms::class)->findBy(
            ['moderator' => $this->getUser()],
            ['start' => 'ASC']
        );

        $formattedEvents = [];
        foreach ($events as $event) {
            $formattedEvents[] = [
                'id' => $event->getId(),
                'title' => $event->getName(),
                'start' => $event->getStart()?->format('Y-m-d H:i:s'),
                'end' => $event->getEnddate()?->format('Y-m-d H:i:s'),
                'backgroundColor' => '#4cceac',
                'borderColor' => '#3db393',
            ];
        }

        return $this->json($formattedEvents);
    }

    private function getSampleEvents(): array
    {
        return [
            [
                'id' => '12315',
                'title' => 'All-day event',
                'start' => (new \DateTime('2024-09-14'))->format('Y-m-d'),
                'formatted_date' => (new \DateTime('2024-09-14'))->format('M j, Y'),
            ],
            [
                'id' => '5123',
                'title' => 'Timed event',
                'start' => (new \DateTime('2024-09-28'))->format('Y-m-d'),
                'formatted_date' => (new \DateTime('2024-09-28'))->format('M j, Y'),
            ],
        ];
    }
}