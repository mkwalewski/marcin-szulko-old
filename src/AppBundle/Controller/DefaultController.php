<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Users;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class DefaultController extends Controller
{
    /**
     * @Route("/", name="home")
     */
    public function indexAction(Request $request)
    {
        //var_dump($_COOKIE);
        return $this->render('front/index.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
        ));
    }

    /**
     * @Route("/oferta/", name="oferta")
     */
    public function ofertaAction(Request $request)
    {
        return $this->render('front/oferta.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
        ));
    }

    /**
     * @Route("/omnie/", name="omnie")
     */
    public function omnieAction(Request $request)
    {
        return $this->render('front/omnie.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
        ));
    }

    /**
     * @Route("/opinie/", name="opinie")
     */
    public function opinieAction(Request $request)
    {
        return $this->render('front/opinie.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
        ));
    }

    /**
     * @Route("/kontakt/", name="kontakt")
     */
    public function kontaktAction(Request $request)
    {
        $form = $this->createFormBuilder()->setMethod('POST')
            ->add('fname')
            ->add('lname')
            ->add('email')
            ->add('subject')
            ->add('message')
            ->getForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid())
        {
            $data = $form->getData();
            try
            {
                $error = false;
                $name = trim($data['fname'].' '.$data['lname']);
                $email = $data['email'];
                $subject = $data['subject'];
                $message = $data['message'];
                if (empty($subject))
                {
                    $error = true;
                    $this->addFlash('danger', "Temat nie może być pusty !");
                }
                if (empty($message))
                {
                    $error = true;
                    $this->addFlash('danger', "Wiadomość nie może być pusta !");
                }
                if(!$error)
                {
                    $swift = \Swift_Message::newInstance()
                        ->setSubject($subject)
                        ->setFrom($this->container->getParameter('mail_from'))
                        ->setTo($this->container->getParameter('mail_to'))
                        ->setBody(
                            $this->renderView('mails/kontakt.html.twig',
                                array(
                                    'name' => $name,
                                    'email' => $email,
                                    'message' => $message
                                )
                            ),'text/html'
                        );
                    $this->get('mailer')->send($swift);
                    $this->addFlash('success','Email został wysłany pomyślnie.');
                }
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error', "Błąd przy wysyłaniu emaila !");
            }
        }
        return $this->render('front/kontakt.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'errors' => $form->getErrors(true),
            'form' => $form->createView()
        ));
    }

    /**
     * @Route("/baza/", name="baza")
     */
    public function bazaAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        $countPatients = $this->getDoctrine()->getRepository('AppBundle:Patients')->countPatients();
        $countVisits = $this->getDoctrine()->getRepository('AppBundle:Visits')->countVisits();
        return $this->render('baza/index.html.twig', [
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'count_patients' => $countPatients['c'],
            'count_visits' => $countVisits['c']
        ]);
    }

    /**
     * @Route("/baza/login", name="login")
     */
    public function loginAction(Request $request)
    {
        $authenticationUtils = $this->get('security.authentication_utils');
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('baza/login.html.twig', array(
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'error' => $error,
            'last_username' => $lastUsername
        ));
    }
}
