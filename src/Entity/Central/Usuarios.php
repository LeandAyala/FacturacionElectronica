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

    /**
     * @var Collection<int, CompaniasXUsuario>
     */
    #[ORM\OneToMany(targetEntity: CompaniasXUsuario::class, mappedBy: 'usuario')]
    private Collection $companiasXUsuarios;

    /**
     * @var Collection<int, SolicitudVinculacionEmpresa>
     */
    #[ORM\OneToMany(targetEntity: SolicitudVinculacionEmpresa::class, mappedBy: 'usuCrea')]
    private Collection $solicitudVinculacionEmpresas;

    /**
     * @var Collection<int, SolicitudVinculacionEmpresa>
     */
    #[ORM\OneToMany(targetEntity: SolicitudVinculacionEmpresa::class, mappedBy: 'usuAprueba')]
    private Collection $solicitudVinculacionEmpresasUA;

    /**
     * @var Collection<int, SolicitudVinculacionEmpresa>
     */
    #[ORM\OneToMany(targetEntity: SolicitudVinculacionEmpresa::class, mappedBy: 'usuRechaza')]
    private Collection $solicitudVinculacionEmpresasUR;

    #[ORM\ManyToOne(inversedBy: 'usuarios')]
    private ?Anexo $anexo = null;

    public function __construct()
    {
        $this->permisosXUsuarios = new ArrayCollection();
        $this->companiasXUsuarios = new ArrayCollection();
        $this->solicitudVinculacionEmpresas = new ArrayCollection();
        $this->solicitudVinculacionEmpresasUA = new ArrayCollection();
        $this->solicitudVinculacionEmpresasUR = new ArrayCollection();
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

    /**
     * @return Collection<int, SolicitudVinculacionEmpresa>
     */
    public function getSolicitudVinculacionEmpresas(): Collection
    {
        return $this->solicitudVinculacionEmpresas;
    }

    public function addSolicitudVinculacionEmpresa(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresa)
    {
        if (!$this->solicitudVinculacionEmpresas->contains($solicitudVinculacionEmpresa)) {
            $this->solicitudVinculacionEmpresas->add($solicitudVinculacionEmpresa);
            $solicitudVinculacionEmpresa->setUsuCrea($this);
        }

        return $this;
    }

    public function removeSolicitudVinculacionEmpresa(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresa)
    {
        if ($this->solicitudVinculacionEmpresas->removeElement($solicitudVinculacionEmpresa)) {
            // set the owning side to null (unless already changed)
            if ($solicitudVinculacionEmpresa->getUsuCrea() === $this) {
                $solicitudVinculacionEmpresa->setUsuCrea(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SolicitudVinculacionEmpresa>
     */
    public function getSolicitudVinculacionEmpresasUA(): Collection
    {
        return $this->solicitudVinculacionEmpresasUA;
    }

    public function addSolicitudVinculacionEmpresasUA(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresasUA)
    {
        if (!$this->solicitudVinculacionEmpresasUA->contains($solicitudVinculacionEmpresasUA)) {
            $this->solicitudVinculacionEmpresasUA->add($solicitudVinculacionEmpresasUA);
            $solicitudVinculacionEmpresasUA->setUsuAprueba($this);
        }

        return $this;
    }

    public function removeSolicitudVinculacionEmpresasUA(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresasUA)
    {
        if ($this->solicitudVinculacionEmpresasUA->removeElement($solicitudVinculacionEmpresasUA)) {
            // set the owning side to null (unless already changed)
            if ($solicitudVinculacionEmpresasUA->getUsuAprueba() === $this) {
                $solicitudVinculacionEmpresasUA->setUsuAprueba(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SolicitudVinculacionEmpresa>
     */
    public function getSolicitudVinculacionEmpresasUR(): Collection
    {
        return $this->solicitudVinculacionEmpresasUR;
    }

    public function addSolicitudVinculacionEmpresasUR(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresasUR)
    {
        if (!$this->solicitudVinculacionEmpresasUR->contains($solicitudVinculacionEmpresasUR)) {
            $this->solicitudVinculacionEmpresasUR->add($solicitudVinculacionEmpresasUR);
            $solicitudVinculacionEmpresasUR->setUsuRechaza($this);
        }

        return $this;
    }

    public function removeSolicitudVinculacionEmpresasUR(SolicitudVinculacionEmpresa $solicitudVinculacionEmpresasUR)
    {
        if ($this->solicitudVinculacionEmpresasUR->removeElement($solicitudVinculacionEmpresasUR)) {
            // set the owning side to null (unless already changed)
            if ($solicitudVinculacionEmpresasUR->getUsuRechaza() === $this) {
                $solicitudVinculacionEmpresasUR->setUsuRechaza(null);
            }
        }

        return $this;
    }

    public function obtenerEmpresasSinAutorizar()
    {
        /** 
         * En esta función obtienen las empresas vinculadas a un usuario que se encuentran sin autorización
         * ----------------------- ------------------------------------------------------------------------
         * @access public
        */

        $listEmpresasSinAutorizar = [];
        foreach($this->getCompaniasXUsuarios() as $compania)
        {
            if(empty($compania->getSolicitudVinculacion()))
            {
                $compania = $compania->getCompania();
                $listEmpresasSinAutorizar[] = 
                [
                    'id' => $compania->getId(),
                    'nombre' => $compania->getNit().' - '.$compania->getNombre(),
                    'direccion' => $compania->getDireccion().' - '.$compania->getTelefono()
                ];
            }
        }
        return $listEmpresasSinAutorizar;
    }

    public function nombreCompleto()
    {
        /** 
         * En esta función se retorna el nombre del usuario registrado en Google
         * ---------------------------------------------------------------------
         * @access public
        */

        $nombreUsuario = '';
        $responseGoogle = $this->getResponseGoogle();
        if(!empty($responseGoogle) && array_key_exists('name', $responseGoogle))
        {
            $nombreUsuario = implode(' ', array_map(fn($item) => ucfirst(strtolower($item)), explode(' ', $responseGoogle['name'])));
        }
        return $nombreUsuario;
    }

    public function validarSolicitudesVinculacionSinAprobar()
    {
        /** 
         * En esta función se valida si un usuario se encuentra asociado a
         * solicitudes de vinculación de empresas pendientes de aprobación
         * ---------------------------------------------------------------
         * @access public
        */

        $existenSolicitudesSinAprobar = false;
        foreach($this->getSolicitudVinculacionEmpresas() as $solicitud)
        {
            if($solicitud->getEstado() === 1){$existenSolicitudesSinAprobar = true; break;}
        }
        return $existenSolicitudesSinAprobar;
    }

    public function getAnexo(): ?Anexo
    {
        return $this->anexo;
    }

    public function setAnexo(?Anexo $anexo)
    {
        $this->anexo = $anexo;

        return $this;
    }

    public function obtenerPermisosOrdenados()
    {
        /** 
         * En esta función se obtienen los permisos asociados a un usuario
         * y para ello se ordenan según su tipo.
         * --------------------------------------------------------------- 
         * @access public
        */

        $listPermisos = [];
        foreach($this->getPermisosXUsuarios() as $permiso)
        {
            $tipo = ($permiso->getPermiso()->getTipo() === 1)?'Configuraciones':'Documentos';
            $listPermisos[$tipo][] = $permiso;
        }
        return $listPermisos;
    }
}
