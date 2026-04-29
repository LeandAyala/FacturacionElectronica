<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function onAuthenticationSuccess(Request $request, TokenInterface $token): JsonResponse
    {
        /** 
         * En esta función se genera un mensaje de éxito cuando el inicio de sesión se realiza correctamente
         * -------------------------------------------------------------------------------------------------
         * @access public
        */

        $user = $token->getUser();
        return new JsonResponse(['success' => true]);
    }
}