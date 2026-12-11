<?php

declare(strict_types=1);

namespace App\Application\Admin\Edition;

use Omines\DataTablesBundle\DataTableFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/edition')]
final class EditionController  extends AbstractController
{
    #[Route('', name: 'app_admin_editions')]
    public function index(Request $request, DataTableFactory $dataTableFactory): Response
    {
        $table = $dataTableFactory->createFromType(EditionTableType::class)
            ->handleRequest($request);

        if ($table->isCallback()) {
            return $table->getResponse();
        }

        return $this->render('admin/editions.html.twig', ['datatable' => $table]);
    }

    #[Route('/{id}', name: 'app_admin_edition')]
    public function details(): Response
    {
        return $this->render('admin/edition.html.twig');
    }
}
