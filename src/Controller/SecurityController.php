<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SecurityController extends AbstractController
{
    #[Route('/connect/google', name: 'connect_google')]
    public function connect(ClientRegistry $clientRegistry): Response
    {
        /** 
         * En esta función se establece la conexión con Google para gestionar el inicio de sesión
         * --------------------------------------------------------------------------------------
         * @access public
        */

        return $clientRegistry->getClient('google')->redirect(['email', 'profile']);
    }

    #[Route('/connect/google/check', name: 'connect_google_check')]
    public function connectCheck(): Response
    {
        /** 
         * Esta función es empleada por Google para efectuar la redirección cuando la autenticación es correcta
         * ----------------------------------------------------------------------------------------------------
         * @access public
        */
        
        throw new \Exception('Será interceptado por GoogleAuthenticator');
    }
}