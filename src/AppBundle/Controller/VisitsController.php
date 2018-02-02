<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Patients;
use AppBundle\Entity\Visits;
use AppBundle\Entity\VisitsImages;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class VisitsController extends Controller
{
    /**
     * @Route("/baza/visits/", name="visits")
     */
    public function indexAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_VIEW'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $patients = $this->getDoctrine()->getRepository('AppBundle:Patients')->getPatientsList();
        $visits = $this->getDoctrine()->getRepository('AppBundle:Visits')->getVisitsWithPatient();
        return $this->render('baza/visits/index.html.twig', array (
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'visits' => $visits,
            'patients' => $patients
        ));
    }

    /**
     * @Route("/baza/visits/add/{id}", name="visits_add", requirements={"id":"\d+"})
     */
    public function addAction(Request $request, $id = 0)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_ADD'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $visit = new Visits();
        $form = $this->createFormBuilder($visit)->setMethod('POST')
            ->add('patient_id')
            ->add('date_visit', DateTimeType::class, array(
                'date_widget' => 'single_text',
                'time_widget' => 'single_text',
                'date_format' => 'dd/MM/yyyy'
            ))
            ->add('description')
            ->add('status')
            ->add('attachment', FileType::class, array('mapped' => false))
            ->getForm();
        $form->handleRequest($request);
        $data = $request->request->get('form');
        if ($id > 0)
        {
            $data['patient_id'] = $id;
        }
        if ($form->isSubmitted() && $form->isValid())
        {
            try
            {
                $visit = $form->getData();
                $em = $this->getDoctrine()->getManager();
                $em->persist($visit);
                $em->flush();
                if ($form['attachment']->getData())
                {
                    foreach ($form['attachment']->getData() as $attachment)
                    {
                        if ($attachment && $attachment->isValid() && stripos($attachment->getMimeType(),'image/') !== false)
                        {
                            $visitsImages = new VisitsImages();
                            $folder = $this->get('kernel')->getRootDir().$this->container->getParameter('images_folder');
                            $fileName = md5(uniqid()).'.'.$attachment->guessExtension();
                            $attachment->move($folder,$fileName);
                            $visitsImages->setVisitId($visit->getId());
                            $visitsImages->setFilename($fileName);
                            $em = $this->getDoctrine()->getManager();
                            $em->persist($visitsImages);
                            $em->flush();
                        }
                    }
                }
                $this->addFlash('success','Wizyta pacjenta została pomyślnie dodana');
                return $this->redirectToRoute($id > 0 ? 'patients' : 'visits');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy dodawaniu wizyty pacjenta !');
            }
        }
        $patients = $this->getDoctrine()->getRepository('AppBundle:Patients')->getPatientsList();
        return $this->render('baza/visits/add.html.twig', array (
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'id' => $id,
            'data' => $data,
            'patients' => $patients,
            'form' => $form->createView(),
            'errors' => $form->getErrors(true)
        ));
    }

    /**
     * @Route("/baza/visits/edit/{id}", name="visits_edit", requirements={"id":"\d+"})
     */
    public function editAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_EDIT'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $visit = $this->getDoctrine()->getRepository('AppBundle:Visits')->find($id);
        if (!$visit)
        {
            $this->addFlash('info','Nie ma takiej wizyty pacjenta !');
            return $this->redirectToRoute('visits');
        }
        else
        {
            $form = $this->createFormBuilder($visit)->setMethod('POST')
                ->add('patient_id')
                ->add('date_visit', DateTimeType::class, array(
                    'date_widget' => 'single_text',
                    'time_widget' => 'single_text',
                    'date_format' => 'dd/MM/yyyy'
                ))
                ->add('description')
                ->add('status')
                ->add('attachment', FileType::class, array('mapped' => false))
                ->getForm();
            $form->handleRequest($request);
            $data = $form->isSubmitted() ? $request->request->get('form') : $visit->toArray();
            $dateTime = $data['date_visit'];
            if (is_object($dateTime))
            {
                $data['date_visit'] = array (
                    'date' => $dateTime->format('d/m/Y'),
                    'time' => $dateTime->format('H:i')
                );
            }
            if ($form->isSubmitted() && $form->isValid())
            {
                try
                {
                    $visit = $form->getData();
                    $em = $this->getDoctrine()->getManager();
                    $em->persist($visit);
                    $em->flush();
                    if ($form['attachment']->getData())
                    {
                        foreach ($form['attachment']->getData() as $attachment)
                        {
                            if ($attachment && $attachment->isValid() && stripos($attachment->getMimeType(),'image/') !== false)
                            {
                                $visitsImages = new VisitsImages();
                                $folder = $this->get('kernel')->getRootDir().$this->container->getParameter('images_folder');
                                $fileName = md5(uniqid()).'.'.$attachment->guessExtension();
                                $attachment->move($folder,$fileName);
                                $visitsImages->setVisitId($visit->getId());
                                $visitsImages->setFilename($fileName);
                                $em = $this->getDoctrine()->getManager();
                                $em->persist($visitsImages);
                                $em->flush();
                            }
                        }
                    }
                    $this->addFlash('success','Wizyta pacjenta została pomyślnie zapisana');
                    return $this->redirectToRoute('visits');
                }
                catch (\Exception $exception)
                {
                    $this->addFlash('error','Błąd przy edycji wizyty pacjenta !');
                }
            }
            $patients = $this->getDoctrine()->getRepository('AppBundle:Patients')->getPatientsList();
            $images = $this->getDoctrine()->getRepository('AppBundle:VisitsImages')->findBy(array('visit_id'=>$id));
            return $this->render('baza/visits/edit.html.twig', array (
                'alerts' => $request->getSession()->getFlashBag()->all(),
                'data' => $data,
                'patients' => $patients,
                'images' => $images,
                'form' => $form->createView(),
                'errors' => $form->getErrors(true)
            ));
        }
    }

    /**
     * @Route("/baza/visits/delete/{id}", name="visits_delete", requirements={"id":"\d+"})
     */
    public function deleteAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_DELETE'))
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
        $visit = $this->getDoctrine()->getRepository('AppBundle:Visits')->find($id);
        if (!$visit)
        {
            $this->addFlash('info','Nie ma takiej wizyty pacjenta !');
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('visits');
            }
        }
        else
        {
            try
            {
                $em = $this->getDoctrine()->getManager();
                $images = $this->getDoctrine()->getRepository('AppBundle:VisitsImages')->findBy(array('visit_id'=>$id));
                foreach ($images as $image)
                {
                    $folder = $this->get('kernel')->getRootDir().$this->container->getParameter('images_folder');
                    $fileName = $image->getFilename();
                    $file = $folder.$fileName;
                    if (file_exists($file))
                    {
                        unlink($file);
                        $em->remove($image);
                        $em->flush();
                    }
                }
                $em->remove($visit);
                $em->flush();
                $this->addFlash('success','Wizyta pacjenta została pomyślnie usunięta');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy usuwaniu wizyty pacjenta !');
            }
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('visits');
            }
        }
    }

    /**
     * @Route("/baza/visits/img/{filename}", name="visits_img", requirements={"filename":"[0-9A-Za-z.]+"})
     */
    public function imgAction(Request $request, $filename)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_IMG'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $folder = $this->get('kernel')->getRootDir().$this->container->getParameter('images_folder');
        $file = $folder.$filename;
        if (file_exists($file))
        {
            $response =  new BinaryFileResponse($file);
            $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE,$filename);
            return $response;
        }
    }

    /**
     * @Route("/baza/remove/attachment/{id}", name="remove_attachment", requirements={"id":"\d+"})
     */
    public function removeAttachmentAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_VISITS_DELETE_IMG'))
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
        $image = $this->getDoctrine()->getRepository('AppBundle:VisitsImages')->find($id);
        if (!$image)
        {
            $this->addFlash('info','Nie ma takiego zdjęcia !');
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('visits');
            }
        }
        else
        {
            $folder = $this->get('kernel')->getRootDir().$this->container->getParameter('images_folder');
            $fileName = $image->getFilename();
            $file = $folder.$fileName;
            if (file_exists($file))
            {
                try
                {
                    unlink($file);
                    $em = $this->getDoctrine()->getManager();
                    $em->remove($image);
                    $em->flush();
                    $this->addFlash('success','Zdjęcie zostało pomyślnie usunięte');
                }
                catch (\Exception $exception)
                {
                    $this->addFlash('error','Błąd przy usuwaniu zdjęcia !');
                }
            }
            else
            {
                $this->addFlash('error','Zdjęcie nie istnieje !');
            }
        }
        if ($request->isXmlHttpRequest())
        {
            return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
        }
        else
        {
            return $this->redirectToRoute('visits');
        }
    }
}