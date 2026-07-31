<?php

namespace App\Controller;

use App\Entity\Central\Rol;
use App\Entity\Central\Permiso;
use App\Entity\Central\Usuarios;
use App\Entity\Central\Compania;
use App\Services\EnviarCorreosService;
use App\Entity\Central\PermisosXUsuario;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Central\CompaniasXUsuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Central\SolicitudVinculacionEmpresa;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UsuariosController extends AbstractController
{
    private $em;
    private $correoService;
    public function __construct(EntityManagerInterface $em, EnviarCorreosService $correoService)
    {
        $this->em = $em;
        $this->correoService = $correoService;
    }

    #[Route('/home/frameConfiguracionesUsuario', name: 'frame_configuraciones_usuario')]
    public function frameConfiguracionesUsuario(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene las configuraciones de un usuario específico
         * --------------------------------------------------------------------------------------------
         * @access public
        */

        $bd = $this->em;
        $roles = $bd->getRepository(Rol::class)->findRoles(2);
        $permisos = $bd->getRepository(Permiso::class)->findPermisos();
        $usuario = $bd->getRepository(Usuarios::class)->findOneBy(['id' => $request->request->get('id')]);
        return $this->render('Usuario\frameConfiguracionesUsuario.html.twig', 
        [
            'roles' => $roles, 
            'usuario' => $usuario, 
            'permisos' => $permisos 
        ]);
    }

    #[Route('/home/frameListaUsuarios', name: 'frame_lista_usuarios')]
    public function frameListaUsuarios(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene la lista de usuarios
         * que corresponden a los filtros de búsqueda seleccionados.
         * -------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $bd = $this->em;
        $form = $request->request->all()['filtros_busqueda_usuarios'];
        $listUsuarios = $bd->getRepository(Usuarios::class)->findUsuarios($form['estado'], $form['rol']);
        $plantilla = $this->renderView('Usuario\frameListaUsuarios.html.twig', ['listUsuarios' => $listUsuarios]);
        return new JsonResponse(
        [
            'success' => true, 
            'plantilla' => $plantilla, 
            'totalRegistros' => count($listUsuarios)
        ]);
    }

    #[Route('/home/guardarConfiguracionesUsuario', name: 'guardar_configuraciones_usuario')]
    public function guardarConfiguraciones(Request $request)
    {
        /** 
         * En esta función se actualizan las configuraciones de un usuario
         * ---------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $bd = $this->em;
        $form = $request->request->all();
        $permisos = json_decode($form['permisos']);
        $rol = $bd->getRepository(Rol::class)->findOneBy(['id' => $form['rol']]);
        $usuario = $bd->getRepository(Usuarios::class)->findOneBy(['id' => $form['usuario']]);

        /** Se eliminan los permisos asociados a un usuario específico */
        /** ---------------------------------------------------------- */

        $bd->getRepository(PermisosXUsuario::class)->eliminarPermisos($usuario->getId());

        /** Se actualizan las configuraciones del usuario */
        /** --------------------------------------------- */

        $usuario->setRol($rol);
        $usuario->setEstado($form['estado']);
        $usuario->setSuperAdministrador($form['super']);
        $bd->persist($usuario);

        /** Se asocian los nuevos permisos */
        /** ------------------------------ */

        foreach($permisos as $permiso)
        {
            $permiso = $bd->getRepository(Permiso::class)->findOneBy(['id' => $permiso]);
            $permisoUsuario = new PermisosXUsuario();
            $permisoUsuario->setPermiso($permiso);
            $permisoUsuario->setUsuario($usuario);
            $bd->persist($permisoUsuario);
        }
        $bd->flush();
        return new JsonResponse(['success' => true]);
    }
}