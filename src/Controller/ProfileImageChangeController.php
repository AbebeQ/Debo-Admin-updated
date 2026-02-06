<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\Type\ProfileImageType;
use App\Form\Type\SecondEmailType;
use App\Form\Type\TimeZoneType;
use App\Helper\deboAdminController;
use App\Service\ThemeService;
use Doctrine\Persistence\ManagerRegistry;
use http\Exception\InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ProfileImageChangeController extends deboAdminController
{
    private TokenStorageInterface $tokenStorage;

    public function __construct(
        ManagerRegistry $managerRegistry,
        TranslatorInterface $translator,
        LoggerInterface $logger,
        ParameterBagInterface $parameterBag,
        TokenStorageInterface $tokenStorage,
    private ThemeService $themeService,
    )
    {
        parent::__construct($managerRegistry, $translator, $logger, $parameterBag);
        $this->tokenStorage = $tokenStorage;
    }

    /**
     * @Route("/room/profileImage/change", name="profile_image_change")
     */
    public function index(Request $request, TranslatorInterface $translator): Response
    {
        if ($this->themeService->getApplicationProperties('LAF_HIDE_ProfilePICTURE') === 1){
            throw new NotFoundHttpException('This function is not allowed here');
        }
        $user = $this->getUser();
        $form = $this->createForm(ProfileImageType::class, $user, ['action' => $this->generateUrl('profile_image_save')]);
        return $this->render(
            'time_zone/index.html.twig',
            [
                'form' => $form->createView(),
                'title' => $translator->trans('second.email.title')
            ]
        );
    }

    /**
     * @Route("/room/profileImage/save", name="profile_image_save")
     */
    public function new(Request $request, TranslatorInterface $translator, LoggerInterface $logger, ValidatorInterface $validator): Response
    {
        $user = $this->getUser();

        $form = $this->createForm(ProfileImageType::class, $user, ['action' => $this->generateUrl('profile_image_save')]);
        try {
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $user = $form->getData();
                $error = $validator->validate($user->getProfilePicture());
                if (sizeof($error)) {
                    foreach ($error as $data) {
                        $this->addFlash('danger', $data->getMessage());
                    }

                    return $this->redirectToRoute('dashboard');
                }

                if ($user->getSecondEmail()) {
                    foreach (explode(',', $user->getSecondEmail()) as $data) {
                        if (!filter_var(trim($data), FILTER_VALIDATE_EMAIL)) {
                            throw new \InvalidArgumentException('Invalid Email: ' . $data);
                        }
                    }
                }

                $user->getProfilePicture()->setUpdatedAt(new \DateTime());
                $user->setUpdatedAt(new \DateTime());
                $em = $this->doctrine->getManager();
                $em->persist($user);
                $em->flush();
                // refresh security token so app.user reflects the updated profile picture
                $refreshed = $this->doctrine->getRepository(User::class)->find($user->getId());
                if ($refreshed) {
                    $token = new UsernamePasswordToken($refreshed, null, 'main', $refreshed->getRoles());
                    $this->tokenStorage->setToken($token);
                }
                if ($user->getProfilePicture() && !$user->getProfilePicture()->getDocumentFileName()) {
                    $user->setProfilePicture(null);
                    $em->persist($user);
                    $em->flush();
                }
            }
        } catch (\InvalidArgumentException $exception) {
            $logger->error($exception->getMessage());
            $this->addFlash('danger', $translator->trans('Invalid email. Please check your email address.'));
            return $this->redirectToRoute('dashboard');
        } catch (\Exception $exception) {
            $logger->error($exception->getMessage());
            $this->addFlash('danger', $translator->trans('Error'));
            return $this->redirectToRoute('dashboard');
        }
        $this->addFlash('success', $translator->trans('Personal settings changed successfully', ['{secondEmails}' => $user->getSecondEmail()]));
        return $this->redirectToRoute('dashboard');
    }
}
