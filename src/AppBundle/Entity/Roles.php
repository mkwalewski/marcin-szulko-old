<?php

/**
 * @author Michał Walewski
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="ms_roles")
 * @ORM\Entity
 */
class Roles
{
    /**
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @ORM\Column(type="string", length=50, nullable=false)
     */
    private $type;
    /**
     * @ORM\Column(type="string", length=100, nullable=false)
     */
    private $module;
    /**
     * @ORM\Column(type="string", length=100, nullable=false)
     */
    private $option;
    /**
     * @ORM\Column(type="string", length=100, nullable=false)
     */
    private $role;
    /**
     * @ORM\Column(type="integer")
     */
    private $sort;

    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setType($type)
    {
        $this->type = $type;
    }
    public function getType()
    {
        return $this->type;
    }
    public function setModule($module)
    {
        $this->module = $module;
    }
    public function getModule()
    {
        return $this->module;
    }
    public function setOption($option)
    {
        $this->option = $option;
    }
    public function getOption()
    {
        return $this->option;
    }
    public function setRole($role)
    {
        $this->role = $role;
    }
    public function getRole()
    {
        return $this->role;
    }
    public function setSort($sort)
    {
        $this->sort = $sort;
    }
    public function getSort()
    {
        return $this->sort;
    }
}
