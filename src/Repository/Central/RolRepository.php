<?php

namespace App\Repository\Central;

use App\Entity\Central\Rol;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Rol>
 */
class RolRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Rol::class);
    }

    public function findRoles($opc = 1)
    {
        /** 
         * En esta función se obtienen todos los roles registrados
         * -------------------------------------------------------
         * @access public
        */

        $listRoles = [];
        $roles = $this->createQueryBuilder('r')->getQuery()->getResult();
        foreach($roles as $rol)
        {
            $listRoles[$rol->getId()] = $rol->getNombre();
        }
        if($opc === 1)
        {
            $listRoles = array_merge(array_flip($listRoles), ['Todo' => 0]);
        }
        return $listRoles;
    }
}
