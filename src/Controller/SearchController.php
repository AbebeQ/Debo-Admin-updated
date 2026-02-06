<?php

namespace App\Controller;

use App\Entity\Rooms;
use App\Entity\User;
use App\Helper\deboAdminController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SearchController extends deboAdminController
{
    /**
     * @Route("/api/search", name="api_search")
     */
    public function search(Request $request): Response
    {
        try {
            $query = trim($request->query->get('q', ''));
            
            if (strlen($query) < 2) {
                return new JsonResponse([
                    'results' => [],
                    'message' => 'Query too short'
                ]);
            }
            
            if (strlen($query) > 100) {
                return new JsonResponse([
                    'results' => [],
                    'message' => 'Query too long'
                ], 400);
            }

            $em = $this->getDoctrine()->getManager();
            $user = $this->getUser();
            $searchPattern = '%' . $query . '%';
            $allResults = [];

            // 1. Search Navigation Items (Reports, Calendar, Servers, Dashboard)
            $navItems = [
                ['name' => 'Dashboard', 'route' => 'dashboard2', 'icon' => 'bi-house', 'type' => 'navigation'],
                ['name' => 'Calendar', 'route' => 'calendar', 'icon' => 'bi-calendar', 'type' => 'navigation'],
                ['name' => 'Reports', 'route' => 'app_report', 'icon' => 'bi-bar-chart', 'type' => 'navigation'],
                ['name' => 'Servers', 'route' => 'servers_manage', 'icon' => 'bi-hdd-stack', 'type' => 'navigation'],
                ['name' => 'Address Book', 'route' => 'dashboard', 'icon' => 'bi-people', 'type' => 'navigation'],
            ];
            
            foreach ($navItems as $item) {
                if (stripos($item['name'], $query) !== false) {
                    $allResults[] = [
                        'id' => 'nav_' . $item['route'],
                        'name' => $item['name'],
                        'type' => $item['type'],
                        'url' => $this->generateUrl($item['route']),
                        'icon' => $item['icon']
                    ];
                }
            }

            // 2. Search Conferences/Rooms
            try {
                $rooms = $em->getRepository(Rooms::class)->createQueryBuilder('r')
                    ->where('LOWER(r.name) LIKE LOWER(:query)')
                    ->setParameter('query', $searchPattern)
                    ->setMaxResults(5)
                    ->orderBy('r.name', 'ASC')
                    ->getQuery()
                    ->getResult();

                foreach ($rooms as $room) {
                    $allResults[] = [
                        'id' => $room->getId(),
                        'name' => $room->getName(),
                        'type' => 'conference',
                        'url' => $this->generateUrl('dashboard'),
                        'icon' => $room->getPersistantRoom() ? 'bi-camera-video' : 'bi-calendar-event'
                    ];
                }
            } catch (\Exception $e) {
                // Continue if room search fails
            }

            // 3. Search Users
            try {
                $users = $em->getRepository(User::class)->createQueryBuilder('u')
                    ->where('LOWER(u.firstName) LIKE LOWER(:query)')
                    ->orWhere('LOWER(u.lastName) LIKE LOWER(:query)')
                    ->orWhere('LOWER(u.email) LIKE LOWER(:query)')
                    ->setParameter('query', $searchPattern)
                    ->setMaxResults(5)
                    ->orderBy('u.firstName', 'ASC')
                    ->getQuery()
                    ->getResult();

                foreach ($users as $u) {
                    if ($user && $u === $user) {
                        continue;
                    }
                    
                    $allResults[] = [
                        'id' => $u->getId(),
                        'name' => trim($u->getFirstName() . ' ' . $u->getLastName()),
                        'email' => $u->getEmail(),
                        'type' => 'user',
                        'url' => 'javascript:void(0)',
                        'userId' => $u->getId(),
                        'icon' => 'bi-person'
                    ];
                }
            } catch (\Exception $e) {
                // Continue if user search fails
            }

            // 4. Search Servers
            try {
                $servers = $em->getRepository(\App\Entity\Server::class)->createQueryBuilder('s')
                    ->where('LOWER(s.serverName) LIKE LOWER(:query) OR LOWER(s.url) LIKE LOWER(:query)')
                    ->setParameter('query', $searchPattern)
                    ->setMaxResults(3)
                    ->orderBy('s.serverName', 'ASC')
                    ->getQuery()
                    ->getResult();

                foreach ($servers as $server) {
                    $allResults[] = [
                        'id' => $server->getId(),
                        'name' => $server->getServerName(),
                        'type' => 'server',
                        'url' => $this->generateUrl('servers_manage'),
                        'icon' => 'bi-server'
                    ];
                }
            } catch (\Exception $e) {
                // Continue if server search fails
            }
            
            return new JsonResponse([
                'results' => $allResults,
                'count' => count($allResults),
                'query' => $query
            ]);
            
        } catch (\Exception $e) {
            return new JsonResponse([
                'results' => [],
                'error' => 'An error occurred while searching.',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
