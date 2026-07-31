<?php

namespace App\Entity\Central;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use App\Repository\Central\PermisoRepository;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Table(name: 'permisos', schema: "central")]
#[ORM\Entity(repositoryClass: PermisoRepository::class)]
class Permiso
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.permisos_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $nombre = null;

    /**
     * @var Collection<int, PermisosXUsuario>
     */
    #[ORM\OneToMany(targetEntity: PermisosXUsuario::class, mappedBy: 'permiso')]
    private Collection $permisosXUsuarios;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $ruta = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $icono = null;

    #[ORM\Column(nullable: true)]
    private ?int $tipo = null;

    public function __construct()
    {
        $this->permisosXUsuarios = new ArrayCollection();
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

    /**
     * @return Collection<int, PermisosXUsuario>
     */
    public function getPermisosXUsuarios(): Collection
    {
        return $this->permisosXUsuarios;
    }

    public function addPermisosXUsuario(PermisosXUsuario $permisosXUsuario)
    {
        if (!$this->permisosXUsuarios->contains($permisosXUsuario)) {
            $this->permisosXUsuarios->add($permisosXUsuario);
            $permisosXUsuario->setPermiso($this);
        }

        return $this;
    }

    public function removePermisosXUsuario(PermisosXUsuario $permisosXUsuario)
    {
        if ($this->permisosXUsuarios->removeElement($permisosXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($permisosXUsuario->getPermiso() === $this) {
                $permisosXUsuario->setPermiso(null);
            }
        }

        return $this;
    }

    public function getRuta(): ?string
    {
        return $this->ruta;
    }

    public function setRuta(?string $ruta)
    {
        $this->ruta = $ruta;

        return $this;
    }

    public function getIcono(): ?string
    {
        return $this->icono;
    }

    public function setIcono(?string $icono): static
    {
        $this->icono = $icono;

        return $this;
    }

    public function getTipo(): ?int
    {
        return $this->tipo;
    }

    public function setTipo(?int $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }
}
