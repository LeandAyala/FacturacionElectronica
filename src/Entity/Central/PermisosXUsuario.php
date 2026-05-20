<?php

namespace App\Entity\Central;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\Central\PermisosXUsuarioRepository;

#[ORM\Table(name: 'permisosxusuarios', schema: "central")]
#[ORM\Entity(repositoryClass: PermisosXUsuarioRepository::class)]
class PermisosXUsuario
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.permisosxusuarios_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'permisosXUsuarios')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuarios $usuario = null;

    #[ORM\ManyToOne(inversedBy: 'permisosXUsuarios')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Permiso $permiso = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): ?Usuarios
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuarios $usuario)
    {
        $this->usuario = $usuario;

        return $this;
    }

    public function getPermiso(): ?Permiso
    {
        return $this->permiso;
    }

    public function setPermiso(?Permiso $permiso)
    {
        $this->permiso = $permiso;

        return $this;
    }
}
