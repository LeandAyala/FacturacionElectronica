<?php

namespace App\Entity\Central;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use App\Repository\Central\CompaniaRepository;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Table(name: 'companias', schema: "central")]
#[ORM\Entity(repositoryClass: CompaniaRepository::class)]
class Compania
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.companias_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nombre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nit = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $digitoVerificacion = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $direccion = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $telefono = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $rut = null;

    /**
     * @var Collection<int, CompaniasXUsuario>
     */
    #[ORM\OneToMany(targetEntity: CompaniasXUsuario::class, mappedBy: 'compania')]
    private Collection $companiasXUsuarios;

    public function __construct()
    {
        $this->companiasXUsuarios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getNit(): ?string
    {
        return $this->nit;
    }

    public function setNit(string $nit)
    {
        $this->nit = $nit;

        return $this;
    }

    public function getDigitoVerificacion(): ?string
    {
        return $this->digitoVerificacion;
    }

    public function setDigitoVerificacion(string $digitoVerificacion)
    {
        $this->digitoVerificacion = $digitoVerificacion;

        return $this;
    }

    public function getDireccion(): ?string
    {
        return $this->direccion;
    }

    public function setDireccion(string $direccion)
    {
        $this->direccion = $direccion;

        return $this;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono)
    {
        $this->telefono = $telefono;

        return $this;
    }

    public function getRut(): ?string
    {
        return $this->rut;
    }

    public function setRut(?string $rut)
    {
        $this->rut = $rut;

        return $this;
    }

    /**
     * @return Collection<int, CompaniasXUsuario>
     */
    public function getCompaniasXUsuarios(): Collection
    {
        return $this->companiasXUsuarios;
    }

    public function addCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario)
    {
        if (!$this->companiasXUsuarios->contains($companiasXUsuario)) {
            $this->companiasXUsuarios->add($companiasXUsuario);
            $companiasXUsuario->setCompania($this);
        }

        return $this;
    }

    public function removeCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario)
    {
        if ($this->companiasXUsuarios->removeElement($companiasXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($companiasXUsuario->getCompania() === $this) {
                $companiasXUsuario->setCompania(null);
            }
        }

        return $this;
    }
}
