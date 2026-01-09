<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmailController extends AbstractController
{
    #[Route('/email', name: 'app_email')]
    public function index(MailerInterface $mailer): Response
    {
        $email = new Email();
        $email
        ->subject('Ceci est un test')
        ->from('example@gmail.com')
        ->to('toto@gmail.com')
        ->text('Ceci est un email de test');

        $mailer->send($email);

        return new Response('<body></body>');
    }
}
