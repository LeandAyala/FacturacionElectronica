<?php

namespace App\Repository\Central;

use App\Entity\Central\CompaniasXUsuario;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<CompaniasXUsuario>
 */
class CompaniasXUsuarioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CompaniasXUsuario::class);
    }

    public function asociarSolicitudVinculacion($usuario, $solicitudVinculacion)
    {
        /** 
         * En esta función se asocia una solicitud de vinculación de empresas a todas las compañías 
         * de un usuario específico cuyo campo solicitud_vinculacion_id se encuentre en null.
         * ----------------------------------------------------------------------------------------
         * @access public
        */

        $this->createQueryBuilder('cu')
            ->update()
            ->set('cu.solicitudVinculacion', $solicitudVinculacion)
            ->where('cu.solicitudVinculacion is null')
            ->andWhere('cu.usuario = :usuario')
            ->setParameter('usuario', $usuario)
            ->getQuery()->execute()
        ;
    }

    public function desasociarSolicitudVinculacion($solicitudVinculacion)
    {
        /** 
         * En esta función se desasocia una solicitud de vinculación de empresas específica 
         * de todas las compañías por usuario donde se encuentre relacionada.
         * --------------------------------------------------------------------------------
         * @access public
        */

        $this->createQueryBuilder('cu')
            ->update()
            ->set('cu.solicitudVinculacion', ':nulo')
            ->where('cu.solicitudVinculacion = :solicitud')
            ->setParameter('nulo', null, \Doctrine\DBAL\ParameterType::NULL)
            ->setParameter('solicitud', $solicitudVinculacion)
            ->getQuery()->execute()
        ;
    }
}
