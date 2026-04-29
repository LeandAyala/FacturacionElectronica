<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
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

        return $this->render('home.html.twig');
    }
}