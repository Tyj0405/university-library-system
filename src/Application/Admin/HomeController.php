<?php

declare(strict_types=1);

namespace App\Application\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class HomeController extends AbstractController
{
    #[Route('', name: 'app_admin_home')]
    public function home(): Response
    {
        return $this->render('admin/home.html.twig');
    }
}
