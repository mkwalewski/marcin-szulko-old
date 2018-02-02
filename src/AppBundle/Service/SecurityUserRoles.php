<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Service;

use AppBundle\Entity\UsersRoles;
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Klasa do sprawdzania uprawnien
 * Class SecurityUserRoles
 * @package AppBundle\Service
 */
class SecurityUserRoles
{
    /**
     * @var array|mixed
     */
    private $roles = array ();
    /**
     * @var bool
     */
    private $checkFromDatabase;

    /**
     * SecurityUserRoles constructor.
     * @param $em
     * @param $token
     * @param $checkFromDatabase
     */
    public function __construct ($em, $token, $checkFromDatabase)
    {
        #pobierz z configa services czy sprawdzac uprawnienia z bazy czy z sesji
        $this->checkFromDatabase = (bool) $checkFromDatabase;
        #inicjalizacja danych dla odczytu z bazy
        if ($this->checkFromDatabase)
        {
            $this->em = $em;
            $this->userId = (is_object($token->getToken()) AND is_object($token->getToken()->getUser()))? $token->getToken()->getUser()->getId() : 0;
        }
        #inicjalizacja danych dla odczytu z sesji
        else
        {
            $session = new Session();
            $this->roles = unserialize($session->get('user_roles'));
        }
    }

    /**
     * Funckcja do sprawdzania uprawnien
     * @param $role
     * @return bool
     */
    public function isGranted ($role)
    {
        #odczyt uprawnien z bazy
        if ($this->checkFromDatabase)
        {
            $list = array();
            $roles = $this->em->getRepository('AppBundle:UsersRoles')->findBy(array('user_id'=>$this->userId));
            foreach ($roles as $userRole)
            {
                $list[] = $userRole->getRole();
            }
            return in_array ($role, $list) ? true : false;
        }
        #odczyt uprawnien z sesji
        else
        {
            return in_array ($role, $this->roles) ? true : false;
        }
    }
}