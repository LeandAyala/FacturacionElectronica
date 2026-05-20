<?php

namespace App\Repository\Central;

use App\Entity\Central\Compania;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Compania>
 */
class CompaniaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Compania::class);
    }

    public function findEmpresa($nit, $idEmpresasAsociadas)
    {
        /**  
         * En esta función se obtiene la información de la empresa que corresponda con el NIT ingresado
         * --------------------------------------------------------------------------------------------
         * @access public
        */

        $idEmpresasAsociadas = !empty($idEmpresasAsociadas)?$idEmpresasAsociadas:[0];
        return $this->createQueryBuilder('c')
            ->select("c.id, concat(c.nit,'-',c.digitoVerificacion,' | ', c.nombre) as nombre, concat(c.direccion,' - ',c.telefono) as direccion")
            ->where('c.nit = :nit')
            ->andWhere('c.id not in (:idEmpresasAsociadas)')
            ->setParameter('nit', $nit)
            ->setParameter('idEmpresasAsociadas', $idEmpresasAsociadas)
            ->getQuery()->setMaxResults(1)->getOneOrNullResult()
        ;   
    }
}
