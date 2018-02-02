<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Patients;
use AppBundle\Entity\Visits;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\BrowserKit\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Form\Extension\Core\Type\DateType;

class PatientsController extends Controller
{
    /**
     * @Route("/baza/patients/", name="patients")
     */
    public function indexAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_PATIENTS_VIEW'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $patietns = $this->getDoctrine()->getRepository('AppBundle:Patients')->findAll();
        return $this->render('baza/patients/index.html.twig', [
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'patients' => $patietns
        ]);
    }


    /**
     * @Route("/baza/patients/show/{id}", name="patients_show", requirements={"id":"\d+"})
     */
    public function showAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_PATIENTS_SHOW'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $patient = $this->getDoctrine()->getRepository('AppBundle:Patients')->find($id);
        if (!$patient)
        {
            $this->addFlash('info','Nie ma takiego pacjenta !');
            return $this->redirectToRoute('patients');
        }
        else
        {
            $visits = $this->getDoctrine()->getRepository('AppBundle:Visits')->getVisitsByPatientId($id);
            return $this->render('baza/patients/show.html.twig', [
                'alerts' => $request->getSession()->getFlashBag()->all(),
                'patient' => $patient,
                'visits' => $visits
            ]);
        }
    }

    /**
     * @Route("/baza/patients/add/", name="patients_add")
     */
    public function addAction(Request $request)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_PATIENTS_ADD'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $patient = new Patients();
        $form = $this->createFormBuilder($patient)->setMethod('POST')
            ->add('gender')
            ->add('first_name')
            ->add('last_name')
            ->add('date_of_birth', DateType::class, array(
                'widget' => 'single_text',
                'format' => 'dd/MM/yyyy',
                'placeholder' => '99/99/9999'
            ))
            ->add('address_country')
            ->add('address_postal_code')
            ->add('address_city')
            ->add('address_street')
            ->add('address_house_number')
            ->add('address_apartment_number')
            ->add('phone')
            ->add('email')
            ->add('status')
            ->add('notes')
            ->getForm();
        $form->handleRequest($request);
        $data = $request->request->get('form');
        if ($form->isSubmitted() && $form->isValid())
        {
            try
            {
                $patient = $form->getData();
                $patient->setUserId($this->getUser()->getId());
                $patient->setActive(1);
                $em = $this->getDoctrine()->getManager();
                $em->persist($patient);
                $em->flush();
                $this->addFlash('success','Pacjent został pomyślnie dodany');
                return $this->redirectToRoute('patients');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy dodawaniu pacjenta !');
            }
        }
        return $this->render('baza/patients/add.html.twig', array (
            'alerts' => $request->getSession()->getFlashBag()->all(),
            'data' => $data,
            'form' => $form->createView(),
            'errors' => $form->getErrors(true)
        ));
    }

    /**
     * @Route("/baza/patients/edit/{id}", name="patients_edit", requirements={"id":"\d+"})
     */
    public function editAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_PATIENTS_EDIT'))
        {
            $this->addFlash('error','Nie masz uprawnień dla tej akcji !');
            return $this->redirectToRoute('baza');
        }
        $id = (int) $id;
        $patient = $this->getDoctrine()->getRepository('AppBundle:Patients')->find($id);
        if (!$patient)
        {
            $this->addFlash('info','Nie ma takiego pacjenta !');
            return $this->redirectToRoute('patients');
        }
        else
        {
            $form = $this->createFormBuilder($patient)->setMethod('POST')
                ->add('gender')
                ->add('first_name')
                ->add('last_name')
                ->add('date_of_birth', DateType::class, array(
                    'widget' => 'single_text',
                    'format' => 'dd/MM/yyyy',
                    'placeholder' => '99/99/9999'
                ))
                ->add('address_country')
                ->add('address_postal_code')
                ->add('address_city')
                ->add('address_street')
                ->add('address_house_number')
                ->add('address_apartment_number')
                ->add('phone')
                ->add('email')
                ->add('status')
                ->add('notes')
                ->getForm();
            $form->handleRequest($request);
            $data = $form->isSubmitted() ? $request->request->get('form') : $patient->toArray();
            if ($form->isSubmitted() && $form->isValid())
            {
                try
                {
                    $patient = $form->getData();
                    $em = $this->getDoctrine()->getManager();
                    $em->persist($patient);
                    $em->flush();
                    $this->addFlash('success','Pacjent został pomyślnie zeedytowany');
                    return $this->redirectToRoute('patients');
                }
                catch (\Exception $exception)
                {
                    $this->addFlash('error','Błąd przy edycji pacjenta !');
                }
            }
            return $this->render('baza/patients/edit.html.twig', array (
                'alerts' => $request->getSession()->getFlashBag()->all(),
                'data' => $data,
                'form' => $form->createView(),
                'errors' => $form->getErrors(true)
            ));
        }
    }

    /**
     * @Route("/baza/patients/delete/{id}", name="patients_delete", requirements={"id":"\d+"})
     */
    public function deleteAction(Request $request, $id)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        if (!$this->container->get('app.security_user_roles')->isGranted('ROLE_PATIENTS_DELETE'))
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
        $patient = $this->getDoctrine()->getRepository('AppBundle:Patients')->find($id);
        if (!$patient)
        {
            $this->addFlash('info','Nie ma takiego pacjenta !');
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('patients');
            }
        }
        else
        {
            try
            {
                $em = $this->getDoctrine()->getManager();
                $visits = $this->getDoctrine()->getRepository('AppBundle:Visits')->findBy(array('patient_id'=>$id));
                foreach ($visits as $visit)
                {
                    $images = $this->getDoctrine()->getRepository('AppBundle:VisitsImages')->findBy(array('visit_id'=>$visit->getId()));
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
                }
                $em->remove($patient);
                $em->flush();
                $this->addFlash('success','Pacjent został pomyślnie usunięty');
            }
            catch (\Exception $exception)
            {
                $this->addFlash('error','Błąd przy usuwaniu pacjenta !');
            }
            if ($request->isXmlHttpRequest())
            {
                return new JsonResponse(array('alerts' => $request->getSession()->getFlashBag()->all()));
            }
            else
            {
                return $this->redirectToRoute('patients');
            }
        }
    }

    /**
     * @Route("/baza/fill/{secret}", name="fill", requirements={"secret":"\d+"})
     */
    public function fillAction(Request $request, $secret)
    {
        if (!$this->get('security.authorization_checker')->isGranted('IS_AUTHENTICATED_FULLY'))
        {
            throw $this->createAccessDeniedException();
        }
        $secret = (int) $secret;
        if ($secret === 7532159)
        {
            for ($i=0; $i<50; $i++)
            {
                $imionaK = array ('Asia', 'Kasia', 'Ola', 'Justyna', 'Basia', 'Monika', 'Marta', 'Alicja', 'Magda', 'Natalia');
                $imionaM = array ('Michał', 'Kamil', 'Piotr', 'Maciek', 'Paweł', 'Grzegorz', 'Jan', 'Mateusz', 'Andrzej', 'Tomasz');
                $nazwiskaK = array ('Nowak', 'Kowalska', 'Walewska', 'Ząb', 'Kot', 'Las');
                $nazwiskaM = array ('Nowak', 'Kowalski', 'Walewski', 'Dąb', 'Pies', 'Las');
                $miasta = array ('Jelenia', 'Zielona', 'Wieś', 'Miasto', 'Metropolia', 'Stolica', 'Mieścina', 'Wioska');
                $ulice = array ('Plac Wiejski', 'Miejska', 'Dziwna', 'Zbożowa', 'Młynowa', 'Wolności', 'Cynizmu');
                $statusy = array ('nowy', 'w trakcie', 'zakończony');
                $opisy = array ('Wybielanie zębów', 'Piaskowanie zębów', 'Usunięcie zęba', 'Leczenie', 'Opracowanie ubytku i wypełnienie');
                $plec = mt_rand(0,1);
                if ($plec == 0)
                {
                    $plec = 'k';
                    $imie = $imionaK[array_rand($imionaK)];
                    $nazwisko = $nazwiskaK[array_rand($nazwiskaK)];
                }
                else
                {
                    $plec = 'm';
                    $imie = $imionaM[array_rand($imionaM)];
                    $nazwisko = $nazwiskaM[array_rand($nazwiskaM)];
                }
                $dataUrodzenia = mt_rand(1950,2000);
                $dataUrodzenia .= '-'.str_pad(mt_rand(1,12),2,'0',STR_PAD_LEFT);
                $dataUrodzenia .= '-'.str_pad(mt_rand(1,25),2,'0',STR_PAD_LEFT);
                $kod = mt_rand(11,99).'-'.mt_rand(111,999);
                $miasto = $miasta[array_rand($miasta)];
                $nrD = mt_rand(1,999);
                $nrM = mt_rand(1,10);
                $ulica = $ulice[array_rand($ulice)];
                $telefon = mt_rand(111,999).'-'.mt_rand(111,999).'-'.mt_rand(111,999);
                $email = mb_strtolower($imie).'.'.mb_strtolower($nazwisko).'@gmail.com';
                $status = $statusy[array_rand($statusy)];
                $patient = new Patients();
                $patient->setUserId($this->getUser()->getId());
                $patient->setGender($plec);
                $patient->setFirstName($imie);
                $patient->setLastName($nazwisko);
                $patient->setDateOfBirth(new \DateTime($dataUrodzenia));
                $patient->setAddressCountry('Polska');
                $patient->setAddressPostalCode($kod);
                $patient->setAddressCity($miasto);
                $patient->setAddressStreet($ulica);
                $patient->setAddressHouseNumber($nrD);
                $patient->setAddressApartmentNumber($nrM);
                $patient->setEmail($email);
                $patient->setPhone($telefon);
                $patient->setStatus($status);
                $patient->setActive(1);
                $em = $this->getDoctrine()->getManager();
                $em->persist($patient);
                $em->flush();
                #wizyty
                $iloscWizyt = mt_rand(2,6);
                $dataWizyty = '2017';
                $dataWizyty .= '-'.str_pad(mt_rand(1,6),2,'0',STR_PAD_LEFT);
                $dataWizyty .= '-'.str_pad(mt_rand(1,25),2,'0',STR_PAD_LEFT);
                for ($j=0; $j<$iloscWizyt; $j++)
                {
                    $status = $statusy[array_rand($statusy)];
                    $opis = $opisy[array_rand($opisy)];
                    $visit = new Visits();
                    $visit->setPatientId($patient->getId());
                    if ($j == 0)
                        $visit->setDateVisit(new \DateTime($dataWizyty));
                    else
                    {
                        $day = ($j+1) * $iloscWizyt;
                        $data = new \DateTime(date('d-m-Y h:i:s',strtotime('+'.$day.' day',strtotime($dataWizyty))));
                        $visit->setDateVisit($data);
                    }
                    $visit->setStatus($status);
                    $visit->setDescription($opis);
                    $em->persist($visit);
                    $em->flush();
                }
            }
        }
        return $this->redirectToRoute('baza');
    }
}
