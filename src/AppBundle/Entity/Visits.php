<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Table(name="ms_visits")
 * @ORM\Entity(repositoryClass="VisitsRepo")
 */
class Visits
{
    /**
     * @ORM\Column(type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @Assert\NotBlank(message="Pole pacjent nie może być puste !")
     * @ORM\Column(type="integer", nullable=false)
     */
    private $patient_id;
    /**
     * @Assert\NotBlank(message="Pole data wizyty nie może być puste !")
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $date_visit;
    /**
     * @ORM\Column(type="string", length=3000, nullable=true)
     */
    private $description;
    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $status;


    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setPatientId($patientId)
    {
        $this->patient_id = $patientId;
    }
    public function getPatientId()
    {
        return $this->patient_id;
    }
    public function setDateVisit($dateVisit)
    {
        $this->date_visit = $dateVisit;
    }
    public function getDateVisit()
    {
        return $this->date_visit;
    }
    public function setDescription($description)
    {
        $this->description = $description;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function setStatus($status)
    {
        $this->status = $status;
    }
    public function getStatus()
    {
        return $this->status;
    }
    /**
     * Konwersja obiektu do tablicy
     */
    public function toArray()
    {
        return get_object_vars($this);
    }
}
