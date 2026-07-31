<?php

namespace App\Repository\Central;

use App\Entity\Central\Usuarios;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

/**
 * @extends ServiceEntityRepository<Usuarios>
 */
class UsuariosRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Usuarios::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Usuarios) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function findCorreosSuperUsuarios()
    {
        /** 
         * En esta función se obtienen los correos de los super usuarios
         * -------------------------------------------------------------
         * @access public
        */

        $listCorreos = ['leandroayala883@gmail.com'];
        $correos = $this->createQueryBuilder('u')
            ->select('u.email')
            ->where('u.superAdministrador = true')
            ->getQuery()->getResult()
        ;
        foreach($correos as $correo)
        {
            $listCorreos[] = $correo['email'];
        }
        return $listCorreos;
    }

    public function findUsuarios($estado, $rol)
    {
        /** 
         * En esta función se obtienen los usuarios que correspondan
         * a los filtros de búsqueda seleccionados.
         * ---------------------------------------------------------
         * @access public
        */

        $andRol = ($rol > 0)?"and u.rol = $rol":'';
        $andEstado = ($estado > 0)?"and u.estado = $estado":'';
        return $this->createQueryBuilder('u')
            ->where("u.id > 0 $andEstado $andRol")
            ->orderBy('u.id', 'asc')
            ->getQuery()->getResult()
        ;
    }
}
