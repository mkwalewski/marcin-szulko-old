<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Handler;

use AppBundle\Entity\Users;
use Doctrine\ORM\EntityManager;
use Symfony\Component\PropertyAccess\Exception\AccessException;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Util\TargetPathTrait;
use Symfony\Component\Security\Http\HttpUtils;
use Symfony\Component\Security\Http\ParameterBagUtils;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\Security\Http\Authentication\DefaultAuthenticationSuccessHandler;

/**
 * Wlasny handler autoryzacji
 * Class AuthenticationSuccessHandler
 * @package AppBundle\Handler
 */
class AuthenticationSuccessHandler extends DefaultAuthenticationSuccessHandler
{
    /**
     * @var EntityManager
     */
    private $em;

    /**
     * AuthenticationSuccessHandler constructor.
     * @param EntityManager $entityManager
     * @param HttpUtils $httpUtils
     * @param array $options
     */
    public function __construct(EntityManager $entityManager, HttpUtils $httpUtils, array $options)
    {
        #zapisanie wartosci z konstruktora do klasy
        $this->em = $entityManager;
        $this->httpUtils = $httpUtils;
        $this->setOptions($options);
    }

    /**
     * Akcja gdy autoryzacja bedzie pomyslna
     * @param Request $request
     * @param TokenInterface $token
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function onAuthenticationSuccess (Request $request, TokenInterface $token)
    {
        $session = new Session();
        #pobranie uprawnien z bazy i zapis do sesji
        $roles = array();
        $userRoles = $this->em->getRepository('AppBundle:UsersRoles')->findBy(array('user_id'=>$token->getUser()->getId()));
        if ($userRoles)
        {
            foreach ($userRoles as $role)
            {
                $roles[] = $role->getRole();
            }
        }
        $session->set('user_roles', serialize($roles));
        #odwolanie to metody onAuthenticationSuccess w DefaultAuthenticationSuccessHandler
        return parent::onAuthenticationSuccess ($request, $token);
    }
}