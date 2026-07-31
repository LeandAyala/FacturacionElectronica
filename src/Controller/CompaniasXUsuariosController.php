<?php

namespace App\Controller;

use App\Entity\Central\Anexo;
use App\Entity\Central\Compania;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Central\CompaniasXUsuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class CompaniasXUsuariosController extends AbstractController
{
    private $em;
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/home/buscarEmpresa', name: 'buscar_empresa')]
    public function buscarEmpresa(Request $request)
    {
        /** 
         * En esta función se realiza la búsqueda de una empresa y retorna la información respectiva
         * -----------------------------------------------------------------------------------------
         * @access public
        */

        $bd = $this->em;
        $success = true;
        $nitEmpresa = $request->request->get('nitEmpresa');
        $idEmpresasAsociadas = $this->getUser()->obtenerEmpresaAsociadas($nitEmpresa);
        $compania = $bd->getRepository(Compania::class)->findEmpresa($nitEmpresa, $idEmpresasAsociadas[0]);
        if(empty($compania))
        {
            $compania = [];
            $success = false; 
        }
        $data = array_merge(['success' => $success, 'existeEmpresa' => $idEmpresasAsociadas[1], 'nit' => $nitEmpresa], $compania);
        return new JsonResponse($data);
    }

    #[Route('/home/vincularEmpresa', name: 'vincular_empresa')]
    public function vincularEmpresa(Request $request)
    {
        /** 
         * En esta función se vincula al usuario de la sesión una empresa específica
         * -------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $message = '';
        $success = true;
        $bd = $this->em;
        $anexo = new Anexo();
        $user = $this->getUser();
        $id = $request->request->get('id');
        $companiaXUsuario = new CompaniasXUsuario();
        $archivo = base64_encode(file_get_contents($request->files->get('rut')));
        $compania = $bd->getRepository(Compania::class)->findOneBy(['id' => $id]);

        /** Se valida si la empresa existe */
        /** ------------------------------ */

        if(!empty($compania))
        {
            /** Se valida si la empresa ya se encuentra vinculada al usuario */
            /** ------------------------------------------------------------ */

            $companiaXUsuarioFound = $bd->getRepository(CompaniasXUsuario::class)->findOneBy(['compania' => $id, 'usuario' => $user->getId()]);
            if(empty($companiaXUsuarioFound))
            {
                /** Se guarda el RUT en la tabla de anexos */
                /** -------------------------------------- */

                $anexo->setBase64($archivo);
                $anexo->setExtension('pdf');
                $anexo->setNombre('RUT empresa');

                /** Se guarda la información de la compañíaxusuario */
                /** ----------------------------------------------- */

                $companiaXUsuario->setCompania($compania);
                $companiaXUsuario->setUsuario($user);
                $companiaXUsuario->setAnexo($anexo);
                $bd->persist($companiaXUsuario);
                $bd->persist($anexo);
                $bd->flush();
            }
            else
            {
                $success = false;
                $message = "¡Esta empresa ya se encuentra asociada al usuario {$user->getReponseGoogle()['name']}!";
            }
        }
        else
        {
            $success = false;
            $message = '¡La empresa que intenta asociar no se encuentra disponible!';
        }
        return new JsonResponse(['success' => $success, 'message' => $message]);
    }

    #[Route('/home/eliminarVinculacion', name: 'eliminar_vinculacion')]
    public function eliminarVinculacion(Request $request)
    {
        /** 
         * En esta función se elimina la vinculación a una empresa específica
         * ------------------------------------------------------------------
         * @access public
        */

        $bd = $this->em;
        $success = true;
        $id = $request->request->get('id');
        $companiaXUsuario = $bd->getRepository(CompaniasXUsuario::class)->findOneBy(['id' => $id]);
        if(!empty($companiaXUsuario))
        {
            $bd->remove($companiaXUsuario);
            $bd->flush();
        }
        return new JsonResponse(['success' => $success]);
    }

    #[Route('/home/frameListaCompaniasXUsuario', name: 'frame_lista_companias_x_usuario')]
    public function frameListaCompaniasXUsuario(Request $request)
    {
        /** 
         * En esta función se actualiza la lista de compañías vinculadas a un usuario específico
         * -------------------------------------------------------------------------------------
         * @access public
        */

        $usuario = $this->getUser();
        return $this->render('CompaniasXUsuario\frameListaCompaniasXUsuario.html.twig', ['usuario' => $usuario]);
    }

    #[Route('/home/obtenerRUT', name: 'obtener_rut')]
    public function obtenerRUT(Request $request)
    {
        /** 
         * En esta función se obtiene el RUT en base64 asociado a una empresa específica
         * ------------------------------------------------------------------------------
         * @access public
        */

        /** Definición de variables */
        /** ----------------------- */

        $rut = '';
        $message = '';
        $bd = $this->em;
        $success = true;
        $companiaXUsuario = $bd->getRepository(CompaniasXUsuario::class)->findOneBy(['id' => $request->request->get('id')]);

        /** Se valida si la compañía se encuentra vinculada al usuario */
        /** ---------------------------------------------------------- */
        
        if(!empty($companiaXUsuario))
        {
            $rut = $companiaXUsuario->getAnexo()->getBase64();
        }
        else
        {
            $success = false;
            $message = '¡Esta empresa ya no se encuentra disponible!';
        }
        return new JsonResponse(
        [
            'rut' => $rut, 
            'success' => $success, 
            'message' => $message,
        ]);
    }
}