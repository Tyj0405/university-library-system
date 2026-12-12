<?php

declare(strict_types=1);

namespace App\Application\Admin\FacilityType;

use App\Entity\FacilityType;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Omines\DataTablesBundle\DataTableFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/facilityType', requirements: ['id' => '\d+'])]
#[IsGranted('ROLE_ADMIN')]
class FacilityTypeController extends AbstractController
{
    #[Route('', name: 'app_admin_facilityType_index', methods: ['GET'])]
    public function index(Request $request, DataTableFactory $dataTableFactory): Response
    {
        $isDataRequest = $request->isXmlHttpRequest();
        if (!$isDataRequest && $request->headers->get('Turbo-Frame') !== 'facility-types-frame') {
            return $this->redirectToRoute('app_admin_facility');
        }

        $table = $dataTableFactory->createFromType(FacilityTypeTableType::class)
            ->setPersistState('session')
            ->handleRequest($request);

        if ($isDataRequest && $table->isCallback()) {
            return $table->getResponse();
        }

        return $this->render('admin/facility/types.html.twig', ['datatable' => $table]);
    }

    #[Route('/creates', name: 'app_admin_facilityType_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $facilityType = new FacilityType();
        $form = $this->createForm(FacilityTypeFormType::class, $facilityType, [
             'action' => $this->generateUrl('app_admin_facilityType_create'),
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($facilityType);
            $em->flush();
            $this->addFlash('facility_type_success', 'Facility type created.');

            return $this->redirectToRoute('app_admin_facilityType_index', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/facility/type_form.html.twig', [
            'form' => $form,
            'editing' => false,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_facilityType_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $facilityType = $this->findType($em, $id);
        $form = $this->createForm(FacilityTypeFormType::class, $facilityType, [
            'action' => $this->generateUrl('app_admin_facilityType_edit', ['id' => $id]),
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('facility_type_success', 'Facility type updated.');

            return $this->redirectToRoute('app_admin_facilityType_index', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/facility/type_form.html.twig', [
            'form' => $form,
            'editing' => true,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_facilityType_delete', methods: ['GET', 'POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $facilityType = $this->findType($em, $id);
        $form = $this->createFormBuilder(null, [
            'action' => $this->generateUrl('app_admin_facilityType_delete', ['id' => $id]),
            'csrf_token_id' => 'delete_facility_type_'.$id,
        ])->getForm();
        $form->handleRequest($request);

        // Check all foreign-key references, including facilities that were soft-deleted.
        $inUse = $em->getConnection()->createQueryBuilder()
            ->select('1')
            ->from('facility')
            ->where('type_id = :type')
            ->setParameter('type', $id)
            ->setMaxResults(1)
            ->fetchOne() !== false;

        if ($form->isSubmitted() && $form->isValid()) {
            if ($inUse) {
                $form->addError(new FormError('A facility still uses this type.'));
            } else {
                try {
                    $em->remove($facilityType);
                    $em->flush();
                    $this->addFlash('facility_type_success', 'Facility type deleted.');

                    return $this->redirectToRoute('app_admin_facilityType_index', status: Response::HTTP_SEE_OTHER);
                } catch (ForeignKeyConstraintViolationException) {
                    $inUse = true;
                    $form->addError(new FormError('A facility still uses this type.'));
                }
            }
        }

        return $this->render('admin/facility/type_delete.html.twig', [
            'form' => $form,
            'facilityType' => $facilityType,
            'inUse' => $inUse,
        ]);
    }

    private function findType(EntityManagerInterface $em, int $id): FacilityType
    {
        return $em->find(FacilityType::class, $id) ?? throw $this->createNotFoundException('Facility type not found.');
    }
}
