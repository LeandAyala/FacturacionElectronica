<?php

namespace App\Controller;

use App\Entity\Central\Rol;
use App\Entity\Central\Permiso;
use App\Entity\Central\Usuarios;
use App\Entity\Central\Compania;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\FiltrosBusquedaUsuariosType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Central\SolicitudVinculacionEmpresa;
use App\Form\FiltrosBusquedaSolicitudVinculacionEmpresasType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class HomeController extends AbstractController
{
    private $em;
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/home', name: 'home')]
    public function home(Request $request)
    {
        /** 
         * En esta función se genera la vista que contiene el formulario de inicio de sesión
         * ---------------------------------------------------------------------------------
         * @access public
        */

        return $this->render('home.html.twig', ['usuario' => $this->getUser()]);
    }

    #[Route('/home/frameVincularEmpresas', name: 'frame_vincular_empresas')]
    public function frameVincularEmpresas(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene la vista para vinculación de empresas por usuarios
         * --------------------------------------------------------------------------------------------------
         * @access public
        */

        $usuario = $this->getUser();
        $frameListaCompaniasXUsuario = $this->renderView('CompaniasXUsuario\frameListaCompaniasXUsuario.html.twig', ['usuario' => $usuario]);
        return $this->render('CompaniasXUsuario\frameCompaniasXUsuario.html.twig', ['usuario' => $usuario, 'frameListaCompaniasXUsuario' => $frameListaCompaniasXUsuario]);
    }

    #[Route('/home/validarRuta', name: 'validar_ruta')]
    public function validarRuta(Request $request)
    {
        /** 
         * En esta función se valida si una ruta es válida. Si es así, se retorna el path correspondiente
         * ----------------------------------------------------------------------------------------------
         * @access public
        */

        $path = '';
        $message = '';
        $success = true;
        $ruta = $request->request->get('ruta');
        try
        {
            $path = $this->generateUrl($ruta);
        }
        catch(\Exception $e)
        {   
            $success = false;
            $message = '¡No se ha configurado una ruta válida para la opción seleccionada!';
        }
        return new JsonResponse(['success' => $success, 'message' => $message, 'path' => $path]);
    }

    #[Route('/home/frameAutorizarEmpresas', name: 'frame_autorizar_empresas')]
    public function frameAutorizarEmpresas(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene la vista para autorización de empresas
         * --------------------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $bd = $this->em;
        $usuario = $this->getUser();
        $hasta = new \DateTime('now', new \DateTimeZone('America/Bogota'));
        $desde = new \DateTime(date('Y-m-01'), new \DateTimeZone('America/Bogota'));
        $formFiltros = $this->createForm(FiltrosBusquedaSolicitudVinculacionEmpresasType::class, null, ['desde' => $desde, 'hasta' => $hasta]);
        $listSolicitudesVinculacionEmpresas = $bd->getRepository(SolicitudVinculacionEmpresa::class)->findSolicitudesVinculacionEmpresas($desde->format('Y-m-d'), $hasta->format('Y-m-d'), 1);

        /** Se genera el frame con el listado de solicitudes de vinculación de empresas */
        /** --------------------------------------------------------------------------- */

        $frameListaSolicitudesVinculacionEmpresas = $this->renderView('SolicitudVinculacionEmpresa\frameListaSolicitudesVinculacionEmpresas.html.twig', 
        [
            'listSolicitudesVinculacionEmpresas' => $listSolicitudesVinculacionEmpresas
        ]);
        return $this->render('SolicitudVinculacionEmpresa\frameSolicitudesVinculacionEmpresas.html.twig', 
        [
            'formFiltros' => $formFiltros->createView(),
            'frameListaSolicitudesVinculacionEmpresas' => $frameListaSolicitudesVinculacionEmpresas
        ]);
    }

    #[Route('/home/frameUsuarios', name: 'frame_usuarios')]
    public function frameUsuarios(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene los usuarios registrados en el sistema
         * --------------------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $bd = $this->em;
        $list = $this->getUser();
        $listUsuarios = $bd->getRepository(Usuarios::class)->findUsuarios(0, 0);
        $formFiltros = $this->createForm(FiltrosBusquedaUsuariosType::class, null);
        $frameListaUsuarios = $this->renderView('Usuario/frameListaUsuarios.html.twig', ['listUsuarios' => $listUsuarios]);
        return $this->render('Usuario\frameUsuarios.html.twig', 
        [
            'formFiltros' => $formFiltros->createView(),
            'frameListaUsuarios' => $frameListaUsuarios
        ]);
    }
}