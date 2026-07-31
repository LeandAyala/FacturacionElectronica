<?php

namespace App\Entity\Central;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Central\CompaniasXUsuarioRepository;

#[ORM\Table(name: 'companiasxusuarios', schema: "central")]
#[ORM\Entity(repositoryClass: CompaniasXUsuarioRepository::class)]
class CompaniasXUsuario
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.companiasxusuarios_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'companiasXUsuarios')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuarios $usuario = null;

    #[ORM\ManyToOne(inversedBy: 'companiasXUsuarios')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Compania $compania = null;

    #[ORM\ManyToOne(inversedBy: 'companiasXUsuarios')]
    private ?SolicitudVinculacionEmpresa $solicitudVinculacion = null;

    #[ORM\ManyToOne(inversedBy: 'companiasXUsuarios')]
    private ?Anexo $anexo = null;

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

    public function getCompania(): ?Compania
    {
        return $this->compania;
    }

    public function setCompania(?Compania $compania)
    {
        $this->compania = $compania;

        return $this;
    }

    public function getSolicitudVinculacion(): ?SolicitudVinculacionEmpresa
    {
        return $this->solicitudVinculacion;
    }

    public function setSolicitudVinculacion(?SolicitudVinculacionEmpresa $solicitudVinculacion)
    {
        $this->solicitudVinculacion = $solicitudVinculacion;

        return $this;
    }

    public function getAnexo(): ?Anexo
    {
        return $this->anexo;
    }

    public function setAnexo(?Anexo $anexo): static
    {
        $this->anexo = $anexo;

        return $this;
    }
}
