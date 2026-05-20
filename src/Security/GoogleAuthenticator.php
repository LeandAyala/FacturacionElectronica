<?php

namespace App\Security;

use App\Entity\Central\Usuarios;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use KnpU\OAuth2ClientBundle\Security\Authenticator\OAuth2Authenticator;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use KnpU\OAuth2ClientBundle\Security\Authenticator\OAuth2AuthenticatorTrait;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

class GoogleAuthenticator extends OAuth2Authenticator
{
    private $router;
    private $entityManager;
    private $clientRegistry;
    public function __construct(ClientRegistry $clientRegistry, EntityManagerInterface $entityManager, RouterInterface $router) 
    {
        $this->router = $router;
        $this->entityManager = $entityManager;
        $this->clientRegistry = $clientRegistry;
    }

    public function supports(Request $request): ?bool
    {
        return $request->attributes->get('_route') === 'connect_google_check';
    }

    public function authenticate(Request $request): SelfValidatingPassport
    {
        /** 
         * En esta función se valida el acceso mediante Google. Si este proceso es exitoso,
         * se autoriza el acceso a la plataforma de documentos electrónicos.
         * --------------------------------------------------------------------------------
         * @access public
        */

        /** Definción de variables */
        /** ---------------------- */

        $client = $this->clientRegistry->getClient('google');
        $accessToken = $this->fetchAccessToken($client);
        return new SelfValidatingPassport(
            new UserBadge($accessToken->getToken(), function () use ($client, $accessToken) 
            {
                $fecha = new \DateTime('now', new \DateTimeZone('America/Bogota'));
                $googleUser = $client->fetchUserFromToken($accessToken);
                $email = $googleUser->getEmail();
                $user = $this->entityManager->getRepository(Usuarios::class)->findOneBy(['email' => $email]);
                if(empty($user))
                {
                    $user = new Usuarios();
                    $user->setEstado(1);
                    $user->setEmail($email);
                    $user->setUsername($email);
                    $user->setSuperAdministrador(false);
                    $user->setFechaUltimoIngreso($fecha);
                    $this->entityManager->persist($user);
                }
                $user->setResponseGoogle($googleUser->toArray());
                $user->setFoto(base64_encode(file_get_contents($googleUser->toArray()['picture'])));
                $this->entityManager->flush();
                return $user;
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response 
    {
        /** 
         * En esta función se redirige a la vista de home si la autenticación exitosa
         * --------------------------------------------------------------------------
         * @access public
        */

        return new RedirectResponse($this->router->generate('home'));
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response 
    {
        /** 
         * En esta función se reciben los errores si ocurren problemas en la autenticación con Google
         * ------------------------------------------------------------------------------------------
         * @access public
        */
        
        return new Response('Error de autenticación', Response::HTTP_FORBIDDEN);
    }
}