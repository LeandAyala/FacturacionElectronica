<?php

namespace App\Repository\Central;

use App\Entity\Central\Compania;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Central\SolicitudVinculacionEmpresa;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<SolicitudVinculacionEmpresa>
 */
class SolicitudVinculacionEmpresaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SolicitudVinculacionEmpresa::class);
    }

    public function generarConsecutivo()
    {
        /** 
         * En esta función se genera el consecutivo de una solicitud de vinculación de empresas
         * ------------------------------------------------------------------------------------
         * @access public
        */

        $bd = $this->getEntityManager();
        $conexion = $bd->getConnection();
        $sql = "SELECT (COUNT(*) + 1) AS consecutivo FROM central.solicitudes_vinculacion_empresas";
        $consecutivo = $conexion->prepare($sql)->executeQuery()->fetchAllAssociative()[0]['consecutivo'];
        return $consecutivo;
    }

    public function findSolicitudesVinculacionEmpresas($desde, $hasta, $estado)
    {
        /** 
         * En esta función se obtienen las solicitudes de vinculación de empresas
         * de acuerdo a los parámetros de búsqueda seleccionados.
         * ----------------------------------------------------------------------
         * @access public
        */

        $desde = $desde.' 00:00:00';
        $hasta = $hasta.' 23:59:59';
        $bd = $this->getEntityManager();
        $solicitudesVinculacionEmpresas = $this->createQueryBuilder('s')
            ->where('s.fechaCrea between :desde and :hasta')
            ->andWhere('s.estado = :estado')
            ->setParameter('desde', $desde)
            ->setParameter('hasta', $hasta)
            ->setParameter('estado', $estado)
            ->getQuery()->getResult()
        ;

        /** Se obtienen las empresas asociadas a la tabla central.companiasxusuarios; de lo contrario, se obtienen los registros de la tabla central.companias */
        /** -------------------------------------------------------------------------------------------------------------------------------------------------- */

        foreach($solicitudesVinculacionEmpresas as $index => $solicitud)
        {
            if(count($solicitud->getCompaniasXUsuarios()) === 0)
            {
                $empresas = $bd->getRepository(Compania::class)->findBy(['id' => $solicitud->getEmpresas()]);
                $solicitud->setEmpresasUsuario($empresas);
                $solicitudesVinculacionEmpresas[$index] = $solicitud;
            }
        }
        return $solicitudesVinculacionEmpresas;
    }
}
