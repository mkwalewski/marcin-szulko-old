<?php

namespace AppBundle\Entity;

use Doctrine\ORM\EntityRepository;

class VisitsRepo extends EntityRepository
{
    public function countVisits()
    {
        return $this->createQueryBuilder('v')
            ->select(array(
                'count(v.id) as c'
            ))
            ->getQuery()
            ->getSingleScalarResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }

    public function getVisitsWithPatient ()
    {
        return $this->createQueryBuilder('v')
            ->select(array(
                'v.id',
                'v.date_visit',
                'v.description',
                'v.status',
                'p.first_name',
                'p.last_name',
                'p.date_of_birth',
                'GROUP_CONCAT(i.filename SEPARATOR \'|\') as images'
            ))
            ->leftJoin('AppBundle:Patients', 'p', 'WITH', 'p.id = v.patient_id')
            ->leftJoin('AppBundle:VisitsImages', 'i', 'WITH', 'v.id = i.visit_id')
            ->groupBy('v.id')
            ->getQuery()
            ->getResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }

    public function getVisitsByPatientId ($patientId)
    {
        $patientId = (int) $patientId;
        return $this->createQueryBuilder('v')
            ->select(array(
                'v.id',
                'v.date_visit',
                'v.description',
                'v.status',
                'GROUP_CONCAT(i.filename SEPARATOR \'|\') as images'
            ))
            ->leftJoin('AppBundle:VisitsImages', 'i', 'WITH', 'v.id = i.visit_id')
            ->where('v.patient_id = :patient_id')
            ->groupBy('v.id')
            ->orderBy('v.date_visit','DESC')
            ->setParameter('patient_id', $patientId)
            ->getQuery()
            ->getResult(\Doctrine\ORM\Query::HYDRATE_ARRAY);
    }
}