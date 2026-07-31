<?php

namespace App\Controller;

use App\Entity\Central\Usuarios;
use App\Entity\Central\Compania;
use App\Services\EnviarCorreosService;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Central\CompaniasXUsuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Central\SolicitudVinculacionEmpresa;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SolicitudesVinculacionEmpresasController extends AbstractController
{
    private $em;
    private $correoService;
    public function __construct(EntityManagerInterface $em, EnviarCorreosService $correoService)
    {
        $this->em = $em;
        $this->correoService = $correoService;
    }

    #[Route('/home/guardarSolicitudVinculacionEmpresas', name: 'guardar_solicitud_vinculacion_empresas')]
    public function guardarSolicitudVinculacionEmpresas(Request $request)
    {
        /** 
         * En esta función se crea una solicitud de vinculación de empresas la cual será reportada 
         * mediante correo electrónico a todos los super usuarios para su respectiva revisión.
         * ---------------------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $message = '';
        $success = true;
        $bd = $this->em;
        $idEmpresas = [];
        $user = $this->getUser();
        $empresasSinAutorizar = '';
        $nombreUsuario = $user->nombreCompleto();
        $listEmpresasSinAutorizar = $user->obtenerEmpresasSinAutorizar();
        $solicitudVinculacionEmpresas = new SolicitudVinculacionEmpresa();
        $fecha = new \DateTime('now', new \DateTimeZone('America/Bogota'));
        $url = $request->getScheme().'://'.$request->server->get('HTTP_HOST').'/home';
        $correosSuperUsuarios = $bd->getRepository(Usuarios::class)->findCorreosSuperUsuarios();
        $consecutivo = $bd->getRepository(SolicitudVinculacionEmpresa::class)->generarConsecutivo();
        if(empty($listEmpresasSinAutorizar)){$success = false; $message = "¡No existen empresas pendientes por autorizar para el usuario {$nombreUsuario}!";}
        if($user->validarSolicitudesVinculacionSinAprobar()){$success = false; $message = "¡El usuario {$nombreUsuario} tiene una solicitud de vinculación de empresas pendiente por aprobar!";}
        
        /** Se valida si existen empresas vinculadas pendientes por autorizar */
        /** ----------------------------------------------------------------- */

        if($success)
        {
            foreach($listEmpresasSinAutorizar as $index => $empresa)
            {
                $idEmpresas[] = $empresa['id'];
                $paddingBottom = ($index === count($listEmpresasSinAutorizar) - 1)?'':'padding-bottom:15px;';
                $paddingdTop = ($index > 0)?'padding-top:15px; border:1px solid gray; border-style:dashed; border-left:none; border-right:none; border-bottom:none;':'';
                $empresasSinAutorizar .=
                <<<TWIG
                <tr>
                    <td style="width:30px; $paddingdTop $paddingBottom">
                        <img src="https://ezplhqy.stripocdn.email/content/guids/CABINET_c0814ce7d9f91de072f7f11d92723748b58662a27e549304248415d6208dd3dd/images/building256.png" style="filter:contrast(0.6); width:20px; margin-top:5px"> 
                    </td>
                    <td style="$paddingdTop $paddingBottom">
                        <p style="margin:0px; font-size:10px"><b>{$empresa['nombre']}</b></p>
                        <p style="margin:0px; font-size:10px">{$empresa['direccion']}</p>
                    </td>
                </tr>
                TWIG;
            }
            $html = 
            <<<TWIG
            <table border="0" cellspacing="0" cellpadding="0" style="border-collapse:separate; border-spacing:0px; width:100%; font-family:'Roboto';">
                <tr>
                    <td>
                        <p>Cordial saludo,</p>
                        <p>Se ha registrado una nueva solicitud de vinculación de empresas por parte del usuario <b>$nombreUsuario</b>. A continuación, encontrará los detalles de la solicitud:</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:30px">
                        <table border="0" cellspacing="0" cellpadding="0" style="border-collapse:separate; border-spacing:0px; width:100%; font-family:'Roboto';">
                            <tr>
                                <th style="border-radius:5px 0px 0px 0px; border:1px solid #D1D1D1; border-right:none; height:32px; padding-left:12px; width:55px; font-size:11px; vertical-align:middle">
                                    Número:
                                </th>
                                <td style="border-radius:0px 5px 0px 0px; border:1px solid #D1D1D1; height:30px; border-left:none; font-size:11px">
                                    $consecutivo
                                </td>
                            </tr>
                            <tr>
                                <th style="border:1px solid #D1D1D1; border-right:none; border-top:none; height:32px; padding-left:12px; font-size:11px; vertical-align:middle">
                                    Estado:
                                </th>
                                <td style="border:1px solid #D1D1D1; height:30px; border-left:none; border-top:none">
                                    <div style="text-align:center; background:#FFC107; border-radius:15px; font-size:10px; padding:3px 10px; color:white; width:60px">
                                        Sin aprobar
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th style="border:1px solid #D1D1D1; border-right:none; border-top:none; height:32px; padding-left:12px; font-size:11px; vertical-align:middle">
                                    Fecha:
                                </th>
                                <td style="border:1px solid #D1D1D1; height:30px; border-left:none; border-top:none; font-size:11px; vertical-align:middle">
                                    {$fecha->format('Y-m-d')}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="padding:6px 10px 5px 12px; border:1px solid #D1D1D1; border-top:none; border-radius:0px 0px 5px 5px">
                                    <p style="margin:0px; margin-bottom:5px"><b style="font-size:11px">Empresas:</b></p>
                                    <div style="padding:10px">
                                        <table cellpadding="0" cellspacing="0" style="width:100%">
                                            $empresasSinAutorizar
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding-top:40px">
                        <a style="margin-top:30px; font-weight: bold; text-decoration: none; border: 0;padding: 13px 20px; color:white; border-radius: 50px; background: linear-gradient(-4deg, #007BFF, #133A4D); text-align: center;" href="$url">Revisar solicitud</a>
                    </td>
                </tr>
            </table>
            TWIG;

            /** Se crea la solicitud de vinculación de empresas */
            /** ----------------------------------------------- */

            $solicitudVinculacionEmpresas->setEmpresas($idEmpresas);
            $solicitudVinculacionEmpresas->setNumero($consecutivo);
            $solicitudVinculacionEmpresas->setFechaCrea($fecha);
            $solicitudVinculacionEmpresas->setUsuCrea($user);
            $solicitudVinculacionEmpresas->setEstado(1);
            $bd->persist($solicitudVinculacionEmpresas);
            $bd->flush();

            /** Se asocia la solicitud de vinculacion a las compañías del usuario */
            /** ----------------------------------------------------------------- */

            $bd->getRepository(CompaniasXUsuario::class)->asociarSolicitudVinculacion($user->getId(), $solicitudVinculacionEmpresas->getId());
    
            /** Se realiza el envío del correo */
            /** ------------------------------ */
    
            $data = 
            [
                'html' => $html,
                'correos' => $correosSuperUsuarios,
                'asunto' => 'SOLICITUD VINCULACIÓN DE EMPRESAS',
                'titulo' => 'Solicitud de vinculación de empresas'
            ];
            $message = $this->correoService->enviarCorreo($data);
        }
        return new JsonResponse(['success' => $success, 'message' => $message]);
    }

    #[Route('/home/frameListaSolicitudesVinculacionEmpresas', name: 'frame_lista_solicitudes_vinculacion_empresas')]
    public function frameListaSolicitudesVinculacionEmpresas(Request $request)
    {
        /** 
         * En esta función se genera la lista de solicitudes de vinculación de empresas
         * de acuerdo a los parámetros de búsqueda seleccionados.
         * ----------------------------------------------------------------------------
         * @access public
        */

        $bd = $this->em;
        $form = $request->request->all()['filtros_busqueda_solicitud_vinculacion_empresas'];
        $listSolicitudesVinculacionEmpresas = $bd->getRepository(SolicitudVinculacionEmpresa::class)->findSolicitudesVinculacionEmpresas($form['desde'], $form['hasta'], $form['estado']);
        $plantilla = $this->renderView('SolicitudVinculacionEmpresa/frameListaSolicitudesVinculacionEmpresas.html.twig', ['listSolicitudesVinculacionEmpresas' => $listSolicitudesVinculacionEmpresas]);
        return new JsonResponse(['success' => true, 'plantilla' => $plantilla, 'totalRegistros' => count($listSolicitudesVinculacionEmpresas)]);
    }

    #[Route('/home/aprobarSolicitudVinculacionEmpresa', name: 'aprobar_solicitud_vinculacion_empresas')]
    public function aprobarSolicitudVinculacionEmpresa(Request $request)
    {
        /** 
         * En esta función se aprueba/rechaza una solicitud de vinculación de empresa. Además, se notifica al usuario solicitante
         * el resultado de esta operación.
         * ----------------------------------------------------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $asunto = '';
        $message = '';
        $tipoError = 1;
        $bd = $this->em;
        $success = true;
        $user = $this->getUser();
        $form = $request->request;
        $opc = intval($form->get('opc'));
        $estado = ($opc === 1)?'Aprobado':'Rechazado';
        $accion = ($opc === 1)?'aprobada':'rechazada';
        $colorEstado = ($opc === 1)?'#28A745':'#DC3545';
        $justificacion = strip_tags($form->get('justificacion'));
        $fecha = new \DateTime('now', new \DateTimeZone('America/Bogota'));
        $asunto = ($opc === 1)?'APROBACIÓN SOLICITUD VINCULACIÓN DE EMPRESAS':'RECHAZO SOLICITUD VINCULACIÓN DE EMPRESAS';
        $solicitudVinculacionEmpresas = $bd->getRepository(SolicitudVinculacionEmpresa::class)->findOneBy(['id' => $form->get('id')]);

        /** Se realiza el control de errores */
        /** -------------------------------- */

        if($opc === 2 && empty($justificacion)){$success = false; $message = '¡Ingrese una justificación antes de continuar!'; $tipoError = 2;}
        if(empty($solicitudVinculacionEmpresas) || $solicitudVinculacionEmpresas->getEstado() !== 1){$success = false; $message = '¡Esta solicitud de vinculación de empresas ya no se encuentra disponible!';}

        /** Se aprueba rechaza la solicitud */
        /** ------------------------------- */

        if($success)
        {
            if($opc === 1)
            {
                $trJustificacion = '';
            }
            else
            {
                $trJustificacion = <<<TWIG
                <tr>
                    <td colspan="2" style="padding:6px 10px 5px 12px; border:1px solid #D1D1D1; border-top:none; border-radius:0px 0px 5px 5px">
                        <p style="margin:0px; margin-bottom:5px"><b style="font-size:11px">Justificación:</b></p>
                        <div style="padding:10px 5px; font-size:11px">
                            $justificacion
                        </div>
                    </td>
                </tr>
                TWIG;
            }

            $html = 
            <<<TWIG
            <table border="0" cellspacing="0" cellpadding="0" style="border-collapse:separate; border-spacing:0px; width:100%; font-family:'Roboto';">
                <tr>
                    <td>
                        <p>Cordial saludo,</p>
                        <p>Su solicitud de vinculación de empresas ha sido <b>$accion</b> por el usuario <b>{$user->nombreCompleto()}</b>. A continuación, encontrará los detalles de la solicitud:</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top:30px">
                        <table border="0" cellspacing="0" cellpadding="0" style="border-collapse:separate; border-spacing:0px; width:100%; font-family:'Roboto';">
                            <tr>
                                <th style="border-radius:5px 0px 0px 0px; border:1px solid #D1D1D1; border-right:none; height:32px; padding-left:12px; width:55px; font-size:11px; vertical-align:middle">
                                    Número:
                                </th>
                                <td style="border-radius:0px 5px 0px 0px; border:1px solid #D1D1D1; height:30px; border-left:none; font-size:11px">
                                    {$solicitudVinculacionEmpresas->getNumero()}
                                </td>
                            </tr>
                            <tr>
                                <th style="border:1px solid #D1D1D1; border-right:none; border-top:none; height:32px; padding-left:12px; font-size:11px; vertical-align:middle">
                                    Estado:
                                </th>
                                <td style="border:1px solid #D1D1D1; height:30px; border-left:none; border-top:none">
                                    <div style="text-align:center; background:$colorEstado; border-radius:15px; font-size:10px; padding:3px 10px; color:white; width:60px">
                                        $estado
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th style="border:1px solid #D1D1D1; border-right:none; border-top:none; height:32px; padding-left:12px; font-size:11px; vertical-align:middle">
                                    Fecha:
                                </th>
                                <td style="border:1px solid #D1D1D1; height:30px; border-left:none; border-top:none; font-size:11px; vertical-align:middle">
                                    {$fecha->format('Y-m-d')}
                                </td>
                            </tr>
                            $trJustificacion
                        </table>
                    </td>
                </tr>
            </table>
            TWIG;

            /** Se actualiza la información de la solicitud */
            /** ------------------------------------------- */

            if($opc === 1)
            {
                $solicitudVinculacionEmpresas->setEstado(3);
                $solicitudVinculacionEmpresas->setUsuAprueba($user);
                $solicitudVinculacionEmpresas->setFechaAprueba($fecha);
            }
            else
            {
                $solicitudVinculacionEmpresas->setEstado(2);
                $solicitudVinculacionEmpresas->setUsuRechaza($user);
                $solicitudVinculacionEmpresas->setFechaRechaza($fecha);
                $solicitudVinculacionEmpresas->setJustificacionRechaza($justificacion);

                /** Se desvinculan todas las compañias por usuarios asociadas a la solicitud rechazada */
                /** ---------------------------------------------------------------------------------- */

                $bd->getRepository(CompaniasXUsuario::class)->desasociarSolicitudVinculacion($solicitudVinculacionEmpresas->getId());
            }
            $bd->persist($solicitudVinculacionEmpresas);
            $bd->flush();

            /** Se realiza el envío del correo */
            /** ------------------------------ */
    
            $data = 
            [
                'html' => $html,
                'asunto' => $asunto,
                'titulo' => 'Solicitud de vinculación de empresas',
                'correos' => [$solicitudVinculacionEmpresas->getUsuCrea()->getEmail()]
            ];
            $message = $this->correoService->enviarCorreo($data);
        }
        return new JsonResponse(['success' => $success, 'message' => $message, 'tipoError' => $tipoError]);
    }
}