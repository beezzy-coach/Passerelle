<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccessibilityController extends AbstractController
{
    #[Route('/accessibilite', name: 'app_accessibility')]
    public function statement(): Response
    {
        // TODO: À implémenter par le développeur (PAS-011) — générer la déclaration d'accessibilité RGAA
        // (état de conformité, taux, non-conformités, contact, voies de recours) à partir d'un fichier d'audit.
        return $this->render('accessibility/statement.html.twig');
    }
}
