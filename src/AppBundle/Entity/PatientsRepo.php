<?php

namespace AppBundle\Entity;

use Doctrine\ORM\EntityRepository;

class PatientsRepo extends EntityRepository
{
    public function countPatients()
    {
        return $this->createQueryBuilder('p')
            ->select(array(
                'count(p.id) as c'
            ))
            ->getQuery()
            ->getSingleScalarResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }

    public function getPatientsList ()
    {
        return $this->createQueryBuilder('p')
            ->select(array(
                'p.id',
                'p.first_name',
                'p.last_name',
                'p.date_of_birth'
            ))
            ->orderBy('p.first_name','ASC')
            ->addOrderBy('p.last_name','ASC')
            ->getQuery()
            ->getResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }
}