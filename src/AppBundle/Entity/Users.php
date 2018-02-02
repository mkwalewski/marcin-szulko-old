<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Table(name="ms_users")
 * @ORM\Entity
 * @UniqueEntity("login",message="Podany login jest juz zajęty !")
 */
class Users implements UserInterface, \Serializable
{
    /**
     * @ORM\Column(type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @Assert\NotBlank(message="Pole Nazwa nie może być puste !")
     * @ORM\Column(type="string", length=100, nullable=false)
     */
    private $username;
    /**
     * @Assert\NotBlank(message="Pole Login nie może być puste !")
     * @ORM\Column(type="string", length=50, nullable=false)
     */
    private $login;
    /**
     * @ORM\Column(type="string", length=100, nullable=false)
     */
    private $password;
    /**
     * @ORM\Column(type="string", length=255, nullable=false)
     */
    private $email;
    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $date_added;
    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $last_login;
    /**
     * @ORM\Column(type="smallint", nullable=false)
     */
    private $failure_login_count;
    /**
     * @ORM\Column(type="boolean", options={"default":1}, nullable=false)
     */
    private $active;

    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setUsername($username)
    {
        $this->username = $username;
    }
    public function getUsername()
    {
        return $this->username;
    }
    public function setLogin($login)
    {
        $this->login = $login;
    }
    public function getLogin()
    {
        return $this->login;
    }
    public function setPassword($password)
    {
        if ($password !== NULL)
        {
            $this->password = $password;
            return true;
        }
        return false;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function setDateAdded($dateAdded)
    {
        $this->date_added = $dateAdded;
    }
    public function getDateAdded()
    {
        return $this->date_added;
    }
    public function setLastLogin($lastLogin)
    {
        $this->last_login = $lastLogin;
    }
    public function getLastLogin()
    {
        return $this->last_login;
    }
    public function setFailureLoginCount($failureLoginCount)
    {
        $this->failure_login_count = $failureLoginCount;
    }
    public function getFailureLoginCount()
    {
        return $this->failure_login_count;
    }
    public function setActive($active)
    {
        $this->active = $active;
    }
    public function getActive()
    {
        return $this->active;
    }
    /**
     * UserInterface
     */
    public function getRoles()
    {
        return array('ROLE_USER');
    }
    public function getSalt()
    {
        return null;
    }
    public function eraseCredentials()
    {

    }
    /**
     * Serializable
     */
    public function serialize()
    {
        return serialize(array(
            $this->id,
            $this->username
        ));
    }
    public function unserialize($serialized)
    {
        list (
            $this->id,
            $this->username
            ) = unserialize($serialized);
    }
    /**
     * Konwersja obiektu do tablicy
     */
    public function toArray()
    {
        return get_object_vars($this);
    }
}
