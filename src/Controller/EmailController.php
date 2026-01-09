<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

final class EmailController extends AbstractController {
    
    #[Route('/email', name: 'app_email')]
    public function index(MailerInterface $mailer): Response {

        $email = new Email();
        $email
            ->subject('Ceci est un test')
            ->from('emmanuel.macron@elysee.gouv.fr')
            ->to('toto@example.fr')
            ->text('Tu veux être le prochain Premier Ministre ?');

        $mailer->send($email);

        return new Response('<body></body>');
    }

    #[Route('/contact', name: 'app_contact', methods: ['POST'])]
    public function contact(Request $request, MailerInterface $mailer): Response {
        

        $nom = $request->request->get('nom');
        $email_client = $request->request->get('email');
        $message = $request->request->get('message');
        $service = $request->request->get('service', '');

      
        if (empty($nom) || empty($email_client) || empty($message)) {
            $this->addFlash('error', 'Tous les champs obligatoires doivent être remplis.');
            return $this->redirectToRoute('app_home');
        }

        if (!filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
            $this->addFlash('error', 'Veuillez saisir un email valide.');
            return $this->redirectToRoute('app_home');
        }

       
        $email = new Email();
        $email
            ->from('noreply@barbershop.com')
            ->to('layseflo@gmail.com') 
            ->replyTo($email_client)
            ->subject('Nouveau contact: ' . $nom)
            ->html("
                <h2>Nouveau message de contact</h2>
                <p><strong>Nom:</strong> {$nom}</p>
                <p><strong>Email:</strong> {$email_client}</p>
                <p><strong>Service:</strong> {$service}</p>
                <p><strong>Message:</strong></p>
                <p>" . nl2br(htmlspecialchars($message)) . "</p>
            ");

        try {
            $mailer->send($email);
            $this->addFlash('success', 'Votre message a été envoyé avec succès !');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'envoi du message.');
        }

        return $this->redirectToRoute('app_home');
    }
}
