<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ms_visits_images")
 * @ORM\Entity
 */
class VisitsImages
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
    private $visit_id;
    /**
     * @ORM\Column(type="string", length=100, nullable=true)
     */
    private $filename;

    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setVisitId($visitId)
    {
        $this->visit_id = $visitId;
    }
    public function getVisitId()
    {
        return $this->visit_id;
    }
    public function setFilename($filename)
    {
        $this->filename = $filename;
    }
    public function getFilename()
    {
        return $this->filename;
    }
}