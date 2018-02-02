<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Table(name="ms_patients")
 * @ORM\Entity(repositoryClass="PatientsRepo")
 */
class Patients
{
    /**
     * @ORM\Column(type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @ORM\Column(type="integer", nullable=false)
     */
    private $user_id;
    /**
     * @Assert\NotBlank(message="Pole płeć nie może być puste !")
     * @ORM\Column(type="string", length=1, nullable=true)
     */
    private $gender;
    /**
     * @Assert\NotBlank(message="Pole imię nie może być puste !")
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $first_name;
    /**
     * @Assert\NotBlank(message="Pole nazwisko nie może być puste !")
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $last_name;
    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $date_of_birth;
    /**
     * @ORM\Column(type="string", length=100, nullable=true)
     */
    private $address_country;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $address_postal_code;
    /**
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $address_city;
    /**
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $address_street;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $address_house_number;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $address_apartment_number;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $phone;
    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $email;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $status;
    /**
     * @ORM\Column(type="string", length=5000, nullable=true)
     */
    private $notes;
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
    public function setUserId($userId)
    {
        $this->user_id = $userId;
    }
    public function getUserId()
    {
        return $this->user_id;
    }
    public function setGender($gender)
    {
        $this->gender = $gender;
    }
    public function getGender()
    {
        return $this->gender;
    }
    public function setFirstName($firstName)
    {
        $this->first_name = $firstName;
    }
    public function getFirstName()
    {
        return $this->first_name;
    }
    public function setLastName($lastName)
    {
        $this->last_name = $lastName;
    }
    public function getLastName()
    {
        return $this->last_name;
    }
    public function setDateOfBirth($dateOfBirth)
    {
        $this->date_of_birth = $dateOfBirth;
    }
    public function getDateOfBirth()
    {
        return $this->date_of_birth;
    }
    public function setAddressCountry($addressCountry)
    {
        $this->address_country = $addressCountry;
    }
    public function getAddressCountry()
    {
        return $this->address_country;
    }
    public function setAddressPostalCode($addressPostalCode)
    {
        $this->address_postal_code = $addressPostalCode;
    }
    public function getAddressPostalCode()
    {
        return $this->address_postal_code;
    }
    public function setAddressCity($addressCity)
    {
        $this->address_city = $addressCity;
    }
    public function getAddressCity()
    {
        return $this->address_city;
    }
    public function setAddressStreet($addressStreet)
    {
        $this->address_street = $addressStreet;
    }
    public function getAddressStreet()
    {
        return $this->address_street;
    }
    public function setAddressHouseNumber($addressHouseNumber)
    {
        $this->address_house_number = $addressHouseNumber;
    }
    public function getAddressHouseNumber()
    {
        return $this->address_house_number;
    }
    public function setAddressApartmentNumber($addressApartmentNumber)
    {
        $this->address_apartment_number = $addressApartmentNumber;
    }
    public function getAddressApartmentNumber()
    {
        return $this->address_apartment_number;
    }
    public function setPhone($phone)
    {
        $this->phone = $phone;
    }
    public function getPhone()
    {
        return $this->phone;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function setStatus($status)
    {
        $this->status = $status;
    }
    public function getStatus()
    {
        return $this->status;
    }
    public function setNotes($notes)
    {
        $this->notes = $notes;
    }
    public function getNotes()
    {
        return $this->notes;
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
     * Konwersja obiektu do tablicy
     */
    public function toArray()
    {
        return get_object_vars($this);
    }
}