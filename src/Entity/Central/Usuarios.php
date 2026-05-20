<?php

namespace App\Entity\Central;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Central\UsuariosRepository;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Table(name: 'usuarios', schema: "central")]
#[ORM\Entity(repositoryClass: UsuariosRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_USERNAME', fields: ['username'])]
class Usuarios implements UserInterface
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.usuarios_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $username = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(nullable: true)]
    private ?array $responseGoogle = null;

    /**
     * @var Collection<int, PermisosXUsuario>
     */
    #[ORM\OneToMany(targetEntity: PermisosXUsuario::class, mappedBy: 'usuario')]
    private Collection $permisosXUsuarios;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $fechaUltimoIngreso = null;

    #[ORM\Column(nullable: true)]
    private ?int $estado = null;

    #[ORM\ManyToOne(inversedBy: 'usuarios')]
    private ?Rol $rol = null;

    #[ORM\Column(nullable: true)]
    private ?bool $superAdministrador = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $foto = null;

    /**
     * @var Collection<int, CompaniasXUsuario>
     */
    #[ORM\OneToMany(targetEntity: CompaniasXUsuario::class, mappedBy: 'usuario')]
    private Collection $companiasXUsuarios;

    public function __construct()
    {
        $this->permisosXUsuarios = new ArrayCollection();
        $this->companiasXUsuarios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username)
    {
        $this->username = $username;

        return $this;
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email)
    {
        $this->email = $email;

        return $this;
    }

    public function getResponseGoogle(): ?array
    {
        return $this->responseGoogle;
    }

    public function setResponseGoogle(?array $responseGoogle)
    {
        $this->responseGoogle = $responseGoogle;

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
            $permisosXUsuario->setUsuario($this);
        }

        return $this;
    }

    public function removePermisosXUsuario(PermisosXUsuario $permisosXUsuario)
    {
        if ($this->permisosXUsuarios->removeElement($permisosXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($permisosXUsuario->getUsuario() === $this) {
                $permisosXUsuario->setUsuario(null);
            }
        }

        return $this;
    }

    public function getFechaUltimoIngreso(): ?\DateTime
    {
        return $this->fechaUltimoIngreso;
    }

    public function setFechaUltimoIngreso(?\DateTime $fechaUltimoIngreso)
    {
        $this->fechaUltimoIngreso = $fechaUltimoIngreso;

        return $this;
    }

    public function getEstado(): ?int
    {
        return $this->estado;
    }

    public function setEstado(?int $estado)
    {
        $this->estado = $estado;

        return $this;
    }

    public function getRol(): ?Rol
    {
        return $this->rol;
    }

    public function setRol(?Rol $rol)
    {
        $this->rol = $rol;

        return $this;
    }

    public function isSuperAdministrador(): ?bool
    {
        return $this->superAdministrador;
    }

    public function setSuperAdministrador(?bool $superAdministrador)
    {
        $this->superAdministrador = $superAdministrador;

        return $this;
    }

    public function getFoto(): ?string
    {
        return $this->foto;
    }

    public function setFoto(?string $foto)
    {
        $this->foto = $foto;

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
            $companiasXUsuario->setUsuario($this);
        }

        return $this;
    }

    public function removeCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario)
    {
        if ($this->companiasXUsuarios->removeElement($companiasXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($companiasXUsuario->getUsuario() === $this) {
                $companiasXUsuario->setUsuario(null);
            }
        }

        return $this;
    }

    public function obtenerEmpresaAsociadas($nitEmpresa)
    {
        /** 
         * En esta función se obtiene el id de todas las empresas asociadas a un usuario
         * -----------------------------------------------------------------------------
         * @access public
        */

        $existeEmpresa = false;
        $idEmpresasAsociadas = [];
        foreach($this->getCompaniasXUsuarios() as $compania)
        {
            $idEmpresasAsociadas[] = $compania->getCompania()->getId();
            if($compania->getCompania()->getNit() === $nitEmpresa){$existeEmpresa = true;}
        }
        return [$idEmpresasAsociadas, $existeEmpresa];
    }
}
