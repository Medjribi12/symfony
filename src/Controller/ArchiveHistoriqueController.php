<?php

namespace App\Controller;

use App\Entity\ArchiveHistorique;
use App\Form\ArchiveHistoriqueType;
use App\Repository\ArchiveHistoriqueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/archive-historique')]
final class ArchiveHistoriqueController extends AbstractController
{
    #[Route(name: 'app_archive_historique_index', methods: ['GET'])]
    public function index(ArchiveHistoriqueRepository $archiveHistoriqueRepository): Response
    {
        return $this->render('archive_historique/index.html.twig', [
            'archive_historiques' => $archiveHistoriqueRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_archive_historique_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $archiveHistorique = new ArchiveHistorique();
        $form = $this->createForm(ArchiveHistoriqueType::class, $archiveHistorique);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($archiveHistorique);
            $entityManager->flush();

            return $this->redirectToRoute('app_archive_historique_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('archive_historique/new.html.twig', [
            'archive_historique' => $archiveHistorique,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_archive_historique_show', methods: ['GET'])]
    public function show(ArchiveHistorique $archiveHistorique): Response
    {
        return $this->render('archive_historique/show.html.twig', [
            'archive_historique' => $archiveHistorique,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_archive_historique_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ArchiveHistorique $archiveHistorique, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ArchiveHistoriqueType::class, $archiveHistorique);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_archive_historique_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('archive_historique/edit.html.twig', [
            'archive_historique' => $archiveHistorique,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_archive_historique_delete', methods: ['POST'])]
    public function delete(Request $request, ArchiveHistorique $archiveHistorique, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$archiveHistorique->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($archiveHistorique);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_archive_historique_index', [], Response::HTTP_SEE_OTHER);
    }
}
