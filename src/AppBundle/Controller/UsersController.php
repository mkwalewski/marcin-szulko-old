<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Users;
use AppBundle\Entity\UsersRoles;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Acl\Exception\Exception;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

class UsersController extends Controller
{
    /**
     * @Route("/baza/users/", name="users")
     */
    public function indexAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_USERS_VIEW'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $users = $this->getDoctrine()->getRepository('AppBundle:Users')->findAll();
        return $this->render('baza/users/index.html.twig', array (
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'users' => $users
        ));
    }

    /**
     * @Route("/baza/settings", name="settings")
     */
    public function settingsAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        $id = (int) $this->getUser()->getId();
        $user = $this->getDoctrine()->getRepository('AppBundle:Users')->find($id);
        $form = $this->createFormBuilder($user)->setMethod('POST')
            ->add('password', RepeatedType::class, array (
                'required' => false,
                'invalid_message' => 'Podane hasła nie pasują do siebie !',
                'constraints' => array(
                    new Regex (array('pattern'=>'/(?=.*[0-9])(?=.*[a-zA-Z]).{6,}/','message'=>'Hasło musi zawierać co najmniej 6 znaków w tym co najmniej jedną literę oraz jedna cyfrę'))
                )))
            ->add('email')
            ->getForm();
        $form->handleRequest($request);
        $data = $form->isSubmitted() ? $request->request->get('form') : $user->toArray();
        if ($form->isSubmitted() && $form->isValid())
        {
            try
            {
                $user = $form->getData();
                if (!empty($data['password']['first']))
                {
                    $encoder = $this->get('security.encoder_factory')->getEncoder($user);
                    $password = $encoder->encodePassword($user->getPassword(),'');
                    $user->setPassword($password);
                }
                $em = $this->getDoctrine()->getManager();
                $em->persist($user);
                $em->flush();
                $this->addFlash('success','Ustawienia użytkownika zostały pomyślnie zapisane');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy zapisie ustawień użytkownika !');
            }
            return $this->redirectToRoute('baza');
        }
        $data['password'] = '';
        return $this->render('baza/users/settings.html.twig', [
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'data' => $data,
            'errors' => $form->getErrors(true),
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/baza/users/add/", name="users_add")
     */
    public function addAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_USERS_ADD'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $user = new Users();
        $form = $this->createFormBuilder($user)->setMethod('POST')
            ->add('username')
            ->add('login')
            ->add('password', RepeatedType::class, array (
                'required' => true,
                'invalid_message' => 'Podane hasła nie pasują do siebie !',
                'constraints' => array(
                    new NotBlank(array('message'=>'Hasło nie może być puste !')),
                    new Regex (array('pattern'=>'/(?=.*[0-9])(?=.*[a-zA-Z]).{6,}/','message'=>'Hasło musi zawierać co najmniej 6 znaków w tym co najmniej jedną literę oraz jedna cyfrę'))
                )))
            ->add('email', EmailType::class, array (
                'required' => true,
                'constraints' => array (
                    new NotBlank(array('message'=>'Email nie może być pusty !'))
                )
            ))
            ->add('active')
            ->getForm();
        $form->handleRequest($request);
        $data = $request->request->get('form');
        $data['active'] = isset ($data['active']) ? 1 : ($form->isSubmitted() ? 0 : 1);
        if ($form->isSubmitted() && $form->isValid())
        {
            try
            {
                $user = $form->getData();
                $encoder = $this->get('security.encoder_factory')->getEncoder($user);
                $password = $encoder->encodePassword($user->getPassword(),'');
                $user->setPassword($password);
                $user->setDateAdded(new \DateTime());
                $user->setLastLogin(new \DateTime());
                $user->setFailureLoginCount(0);
                $em = $this->getDoctrine()->getManager();
                $em->persist($user);
                $em->flush();
                $this->addFlash('success','Użytkownik został pomyślnie dodany');
                return $this->redirectToRoute('users');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy dodawaniu użytkownika !');
            }
        }
        return $this->render('baza/users/add.html.twig', array (
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'data' => $data,
            'form' => $form->createView(),
            'errors' => $form->getErrors(true)
        ));
    }

    /**
     * @Route("/baza/users/edit/{id}", name="users_edit", requirements={"id":"\d+"})
     */
    public function editAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_USERS_EDIT'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $user = $this->getDoctrine()->getRepository('AppBundle:Users')->find($id);
        if (!$user)
        {
            $this->addFlash('info','Nie ma takiego użytkownika !');
            return $this->redirectToRoute('users');
        }
        else
        {
            $form = $this->createFormBuilder($user)->setMethod('POST')
                ->add('username')
                ->add('password', RepeatedType::class, array (
                    'required' => false,
                    'invalid_message' => 'Podane hasła nie pasują do siebie !',
                    'constraints' => array(
                        new Regex (array('pattern'=>'/(?=.*[0-9])(?=.*[a-zA-Z]).{6,}/','message'=>'Hasło musi zawierać co najmniej 6 znaków w tym co najmniej jedną literę oraz jedna cyfrę'))
                    )))
                ->add('email', EmailType::class, array (
                    'required' => true,
                    'constraints' => array (
                        new NotBlank(array('message'=>'Email nie może być pusty !'))
                    )
                ))
                ->add('active')
                ->getForm();
            $form->handleRequest($request);
            $data = $form->isSubmitted() ? $request->request->get('form') : $user->toArray();
            $data['active'] = isset ($data['active']) ? (int)(bool)$data['active'] : 0;
            if ($form->isSubmitted() && $form->isValid())
            {
                try
                {
                    $user = $form->getData();
                    if (!empty($data['password']['first']))
                    {
                        $encoder = $this->get('security.encoder_factory')->getEncoder($user);
                        $password = $encoder->encodePassword($user->getPassword(),'');
                        $user->setPassword($password);
                    }
                    $em = $this->getDoctrine()->getManager();
                    $em->persist($user);
                    $em->flush();
                    $this->addFlash('success','Użytkownik został pomyślnie zedytowany');
                    return $this->redirectToRoute('users');
                }
                catch (\Exception $exception)
                {
                    $this->addFlash('error','Błąd przy edycji użytkownika !');
                }
            }
            return $this->render('baza/users/edit.html.twig', array (
                'alerts' => $request->getSession()->getFlashBag()->all(),
                'data' => $data,
                'form' => $form->createView(),
                'errors' => $form->getErrors(true)
            ));
        }
    }

    /**
     * @Route("/baza/users/roles/{id}", name="users_roles", requirements={"id":"\d+"})
     */
    public function rolesAction (Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_USERS_EDIT_ROLES'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $user = $this->getDoctrine()->getRepository('AppBundle:Users')->find($id);
        if (!$user)
        {
            $this->addFlash('info','Nie ma takiego użytkownika !');
            return $this->redirectToRoute('users');
        }
        else
        {
            $form = $this->createFormBuilder($user)->setMethod('POST')->getForm();
            $form->handleRequest($request);
            $roles = $this->getDoctrine()->getRepository('AppBundle:Roles')->findBy(array(),array('sort'=>'ASC'));
            $userRoles = array();
            $userRolesList = $this->getDoctrine()->getRepository('AppBundle:UsersRoles')->findBy(array('user_id'=>$id));
            foreach ($userRolesList as $role)
            {
                $userRoles[] = $role->getRole();
            }
            if ($form->isSubmitted() && $form->isValid())
            {
                $formData = $request->request->get('roles');
                $formRoles = array ();
                if (isset($formData))
                {
                    foreach ($formData as $role)
                    {
                        $formRoles[] = $role;
                    }
                }
                try
                {
                    $em = $this->getDoctrine()->getManager();
                    foreach ($roles as $role)
                    {
                        $value = in_array($role->getRole(), $formRoles) ? 1 : 0;
                        if ($value === 1)
                        {
                            if (!in_array($role->getRole(), $userRoles))
                            {
                                $usersRole = new UsersRoles();
                                $usersRole->setUserId($id);
                                $usersRole->setRole($role->getRole());
                                $em->persist($usersRole);
                                $em->flush();
                            }
                        }
                        else if ($value === 0)
                        {
                            if (in_array($role->getRole(), $userRoles))
                            {
                                $usersRole = $this->getDoctrine()->getRepository('AppBundle:UsersRoles')->findOneBy(array ('user_id' => $id, 'role' => $role->getRole()));
                                if ($usersRole)
                                {
                                    $em->remove($usersRole);
                                    $em->flush();
                                }
                            }
                        }
                    }
                    $this->addFlash('success', 'Prawa użytkownika zostały pomyślnie zmienione');
                }
                catch (\Exception $exception)
                {
                    $this->addFlash('error','Błąd przy zmianie praw użytkownika !');
                }
                return $this->redirectToRoute('users');
            }
            return $this->render('baza/users/roles.html.twig', array (
                'alerts' => $request->getSession()->getFlashBag()->all(),
                'roles' => $roles,
                'user_roles' => $userRoles,
                'errors' => $form->getErrors(true),
                'form' => $form->createView()
            ));
        }
    }

    /**
     * @Route("/baza/users/delete/{id}", name="users_delete", requirements={"id":"\d+"})
     */
    public function deleteAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_USERS_DELETE'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('baza');
            }
        }
        $id = (int) $id;
        $user = $this->getDoctrine()->getRepository('AppBundle:Users')->find($id);
        if (!$user)
        {
            $this->addFlash('info','Nie ma takiego użytkownika !');
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('users');
            }
        }
        else
        {
            try
            {
                $em = $this->getDoctrine()->getManager();
                $em->remove($user);
                $em->flush();
                $this->addFlash('success','Użytkownik został pomyślnie usunięty');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy usuwaniu użytkownika !');
            }
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('users');
            }
        }
    }

    /**
     * @Route("/baza/register/{secret}", name="users_register_secret", requirements={"secret":"\d+"})
     */
    public function registerAction(Request $request, $secret)
    {
        $secret = (int) $secret;
        if ($secret === 7532159)
        {
            $user = $this->getDoctrine()->getRepository('AppBundle:Users')->findOneBy(array('login'=>'admin'));
            if (!$user)
            {
                $user = new Users();
                $user->setUsername('Administrator');
                $user->setLogin('admin');
                $encoder = $this->get('security.encoder_factory')->getEncoder($user);
                $password = $encoder->encodePassword('startowehaslo123','');
                $user->setPassword($password);
                $user->setEmail('mk.walewski@gmail.com');
                $user->setDateAdded(new \DateTime());
                $user->setFailureLoginCount(0);
                $user->setActive(1);
                $em = $this->getDoctrine()->getManager();
                $em->persist($user);
                $em->flush();
                $usersRole = new UsersRoles();
                $usersRole->setUserId($user->getId());
                $usersRole->setRole('ROLE_USERS_VIEW');
                $em->persist($usersRole);
                $em->flush();
                $usersRole = new UsersRoles();
                $usersRole->setUserId($user->getId());
                $usersRole->setRole('ROLE_USERS_EDIT_ROLES');
                $em->persist($usersRole);
                $em->flush();
            }
        }
        return $this->redirectToRoute('baza');
    }
}