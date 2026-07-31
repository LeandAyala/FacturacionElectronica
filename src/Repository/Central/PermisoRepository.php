<?php

namespace App\Repository\Central;

use App\Entity\Central\Permiso;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Permiso>
 */
class PermisoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Permiso::class);
    }

    public function findPermisos()
    {
        /** 
         * En esta función se obtienen todos los permisos registrados 
         * en la tabla central.permisos ordenados alfabéticamente.
         * ----------------------------------------------------------
         * @access public
        */

        $listPermisos = [];
        $listPermisosOrdenados = [];
        $permisos = $this->createQueryBuilder('p')
            ->orderBy('p.tipo', 'asc')
            ->getQuery()->getResult()
        ;
        foreach($permisos as $permiso)
        {
            $tipo = ($permiso->getTipo() === 1)?'Configuraciones':'Documentos';
            $listPermisos[$tipo][] = $permiso;
        }

        /** Se ordenan alfabeticamente los permisos de cada tipo */
        /** ---------------------------------------------------- */

        foreach($listPermisos as $key => $permisos)
        {
            foreach($permisos as $permiso)
            {
                $listPermisosOrdenados[$permiso->getNombre()] = $permiso;
            }
            ksort($listPermisosOrdenados);
            $listPermisos[$key] = $listPermisosOrdenados;
            $listPermisosOrdenados = [];
        }
        return $listPermisos;
    }
}
