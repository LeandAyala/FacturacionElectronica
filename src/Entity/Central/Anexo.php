<?php

namespace App\Entity\Central;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Central\AnexoRepository;

#[ORM\Table(name: 'anexos', schema: "central")]
#[ORM\Entity(repositoryClass: AnexoRepository::class)]
class Anexo
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.anexos_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $nombre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $base64 = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $extension = null;

    /**
     * @var Collection<int, Usuarios>
     */
    #[ORM\OneToMany(targetEntity: Usuarios::class, mappedBy: 'anexo')]
    private Collection $usuarios;

    /**
     * @var Collection<int, CompaniasXUsuario>
     */
    #[ORM\OneToMany(targetEntity: CompaniasXUsuario::class, mappedBy: 'anexo')]
    private Collection $companiasXUsuarios;

    public function __construct()
    {
        $this->usuarios = new ArrayCollection();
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

    public function setNombre(?string $nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getBase64(): ?string
    {
        return $this->base64;
    }

    public function setBase64(string $base64)
    {
        $this->base64 = $base64;

        return $this;
    }

    public function getExtension(): ?string
    {
        return $this->extension;
    }

    public function setExtension(string $extension)
    {
        $this->extension = $extension;

        return $this;
    }

    /**
     * @return Collection<int, Usuarios>
     */
    public function getUsuarios(): Collection
    {
        return $this->usuarios;
    }

    public function addUsuario(Usuarios $usuario): static
    {
        if (!$this->usuarios->contains($usuario)) {
            $this->usuarios->add($usuario);
            $usuario->setAnexo($this);
        }

        return $this;
    }

    public function removeUsuario(Usuarios $usuario): static
    {
        if ($this->usuarios->removeElement($usuario)) {
            // set the owning side to null (unless already changed)
            if ($usuario->getAnexo() === $this) {
                $usuario->setAnexo(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CompaniasXUsuario>
     */
    public function getCompaniasXUsuarios(): Collection
    {
        return $this->companiasXUsuarios;
    }

    public function addCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario): static
    {
        if (!$this->companiasXUsuarios->contains($companiasXUsuario)) {
            $this->companiasXUsuarios->add($companiasXUsuario);
            $companiasXUsuario->setAnexo($this);
        }

        return $this;
    }

    public function removeCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario): static
    {
        if ($this->companiasXUsuarios->removeElement($companiasXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($companiasXUsuario->getAnexo() === $this) {
                $companiasXUsuario->setAnexo(null);
            }
        }

        return $this;
    }
}
