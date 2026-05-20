<?php

namespace App\Controller;

use App\Entity\Central\Compania;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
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

    #[Route('/home/frameCompaniasXUsuarios', name: 'frame_companias_x_usuarios')]
    public function frameCompaniaXUsuarios(Request $request)
    {
        /** 
         * En esta función se genera el frame que contiene la vinculación de empresas por usuarios
         * ---------------------------------------------------------------------------------------
         * @access public
        */

        $usuario = $this->getUser();
        $frameListaCompaniasXUsuario = $this->renderView('CompaniasXUsuario\frameListaCompaniasXUsuario.html.twig', ['usuario' => $usuario]);
        return $this->render('CompaniasXUsuario\frameCompaniasXUsuario.html.twig', ['usuario' => $usuario, 'frameListaCompaniasXUsuario' => $frameListaCompaniasXUsuario]);
    }
}