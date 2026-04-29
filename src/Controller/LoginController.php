<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class LoginController extends AbstractController
{
    private $em;
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/', name: 'login')]
    public function login(Request $request)
    {
        /** 
         * En esta función se genera la vista que contiene el formulario de inicio de sesión
         * ---------------------------------------------------------------------------------
         * @access public
        */

        return $this->render('login.html.twig');
    }

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function loginCheck()
    {
        /** En esta función se valida y efectúa el inicio de sesión */
        /** ------------------------------------------------------- */
        
        return new Response();
    }

    #[Route('/logout', name: 'logout')]
    public function logout()
    {
        /** En esta función se realiza el cierre de la sesión */
        /** ------------------------------------------------- */
        
        return new Response();
    }
}