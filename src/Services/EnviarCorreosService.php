<?php

namespace App\Services;

use App\Entity\Central\Usuarios;
use Symfony\Component\Mime\Email;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Central\SolicitudVinculacionEmpresa;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class EnviarCorreosService extends AbstractController
{
    private $em;
    private $mailer;
    public function __construct(EntityManagerInterface $em, MailerInterface $mailer)
    {
        $this->em = $em;
        $this->mailer = $mailer;
    }

    public function enviarCorreo($data)
    {
        /** 
         * En esta función se realiza el envío de correos
         * ----------------------------------------------
         * @access public
        */

        $message = '';
        $bd = $this->em;
        $mailer = $this->mailer;
        try
        {
            $email = (new Email())
                ->from('ingenieria@compuconta.com')
                ->to(...$data['correos'])
                ->subject($data['asunto'])
                ->html($this->renderView('Formatos\plantillaCorreo.html.twig', ['titulo' => $data['titulo'], 'html' => $data['html']]))
            ;
            $mailer->send($email);
        }
        catch(\Exception $e)
        {
            $message = $e->getMessage();
        }
        return $message;
    }
}