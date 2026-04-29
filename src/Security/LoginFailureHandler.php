<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

class LoginFailureHandler implements AuthenticationFailureHandlerInterface
{
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): JsonResponse
    {
        /** 
         * En esta función se genera un mensaje de error cuando se presenta algún error en el inicio de sesión
         * ---------------------------------------------------------------------------------------------------
         * @access public
        */

        return new JsonResponse(
        [
            'success' => false,
            'message' => 'Los datos de acceso son incorrectos. Por favor, intente nuevamente'
        ], 401);
    }
}