<?php

namespace App\Repository\Central;

use App\Entity\Central\PermisosXUsuario;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PermisosXUsuario>
 */
class PermisosXUsuarioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PermisosXUsuario::class);
    }

    public function eliminarPermisos($usuario)
    {
        /** 
         * En esta función se eliminan los permisos asociados a un usuario específico
         * --------------------------------------------------------------------------
         * @access public
        */

        $this->createQueryBuilder('p')
            ->delete()
            ->where('p.usuario = :usuario')
            ->setParameter('usuario', $usuario)
            ->getQuery()->execute()
        ;
    }
}
