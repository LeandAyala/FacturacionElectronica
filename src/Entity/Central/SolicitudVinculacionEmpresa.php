<?php

namespace App\Entity\Central;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Repository\Central\SolicitudVinculacionEmpresaRepository;

#[ORM\Table(name: 'solicitudes_vinculacion_empresas', schema: "central")]
#[ORM\Entity(repositoryClass: SolicitudVinculacionEmpresaRepository::class)]
class SolicitudVinculacionEmpresa
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    #[ORM\SequenceGenerator(sequenceName: 'central.solicitudes_vinculacion_empresas_id_seq', allocationSize: 1)]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'solicitudVinculacionEmpresas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuarios $usuCrea = null;

    #[ORM\Column]
    private ?\DateTime $fechaCrea = null;

    #[ORM\Column]
    private ?int $estado = null;

    #[ORM\Column(nullable: true)]
    private ?array $empresas = null;

    #[ORM\ManyToOne(inversedBy: 'solicitudVinculacionEmpresasUA')]
    private ?Usuarios $usuAprueba = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $fechaAprueba = null;

    #[ORM\ManyToOne(inversedBy: 'solicitudVinculacionEmpresasUR')]
    private ?Usuarios $usuRechaza = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $fechaRechaza = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $justificacionRechaza = null;

    /**
     * @var Collection<int, CompaniasXUsuario>
     */
    #[ORM\OneToMany(targetEntity: CompaniasXUsuario::class, mappedBy: 'solicitudVinculacion')]
    private Collection $companiasXUsuarios;

    #[ORM\Column]
    private ?int $numero = null;

    /** 
     * En esta variable se guarda un arreglo de objetos de tipo Compania
     * -----------------------------------------------------------------
    */
    private $listaEmpresas;

    public function __construct()
    {
        $this->companiasXUsuarios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuCrea(): ?Usuarios
    {
        return $this->usuCrea;
    }

    public function setUsuCrea(?Usuarios $usuCrea)
    {
        $this->usuCrea = $usuCrea;

        return $this;
    }

    public function getFechaCrea(): ?\DateTime
    {
        return $this->fechaCrea;
    }

    public function setFechaCrea(\DateTime $fechaCrea)
    {
        $this->fechaCrea = $fechaCrea;

        return $this;
    }

    public function getEstado(): ?int
    {
        return $this->estado;
    }

    public function setEstado(int $estado)
    {
        $this->estado = $estado;

        return $this;
    }

    public function getEmpresas(): ?array
    {
        return $this->empresas;
    }

    public function setEmpresas(?array $empresas)
    {
        $this->empresas = $empresas;

        return $this;
    }

    public function getUsuAprueba(): ?Usuarios
    {
        return $this->usuAprueba;
    }

    public function setUsuAprueba(?Usuarios $usuAprueba)
    {
        $this->usuAprueba = $usuAprueba;

        return $this;
    }

    public function getFechaAprueba(): ?\DateTime
    {
        return $this->fechaAprueba;
    }

    public function setFechaAprueba(?\DateTime $fechaAprueba)
    {
        $this->fechaAprueba = $fechaAprueba;

        return $this;
    }

    public function getUsuRechaza(): ?Usuarios
    {
        return $this->usuRechaza;
    }

    public function setUsuRechaza(?Usuarios $usuRechaza)
    {
        $this->usuRechaza = $usuRechaza;

        return $this;
    }

    public function getFechaRechaza(): ?\DateTime
    {
        return $this->fechaRechaza;
    }

    public function setFechaRechaza(?\DateTime $fechaRechaza)
    {
        $this->fechaRechaza = $fechaRechaza;

        return $this;
    }

    public function getJustificacionRechaza(): ?string
    {
        return $this->justificacionRechaza;
    }

    public function setJustificacionRechaza(?string $justificacionRechaza)
    {
        $this->justificacionRechaza = $justificacionRechaza;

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
            $companiasXUsuario->setSolicitudVinculacion($this);
        }

        return $this;
    }

    public function removeCompaniasXUsuario(CompaniasXUsuario $companiasXUsuario)
    {
        if ($this->companiasXUsuarios->removeElement($companiasXUsuario)) {
            // set the owning side to null (unless already changed)
            if ($companiasXUsuario->getSolicitudVinculacion() === $this) {
                $companiasXUsuario->setSolicitudVinculacion(null);
            }
        }

        return $this;
    }

    public function getNumero(): ?int
    {
        return $this->numero;
    }

    public function setNumero(int $numero)
    {
        $this->numero = $numero;

        return $this;
    }

    public function getEmpresasUsuario()
    {
        return $this->listaEmpresas;
    }

    public function setEmpresasUsuario($empresas)
    {
        $this->listaEmpresas = $empresas;
        return $this;
    }
}
