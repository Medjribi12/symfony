<?php

namespace App\Controller;

use App\Entity\Constat;
use App\Entity\Voiture;
use App\Entity\Utilisateur;
use App\Form\ConstatType;
use App\Repository\ConstatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Role\RoleHierarchyResolverInterface;

#[Route('/constat')]
final class ConstatController extends AbstractController
{
    #[Route(name: 'app_constat_index', methods: ['GET'])]
    public function index(ConstatRepository $constatRepository): Response
    {
        return $this->render('constat/index.html.twig', [
            'constats' => $constatRepository->findAll(),
        ]);
    }

    #[Route('/add', name: 'app_constat_add', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $constat = new Constat();
        $constat->setStatus(\App\Enum\StatusType::EN_COURS); // Set default status
        
        // Fetch existing drivers and vehicles
        $drivers = $entityManager->getRepository(Utilisateur::class)->findAll();
        $vehicles = $entityManager->getRepository(Voiture::class)->findAll();
        
        return $this->render('constat/add.html.twig', [
            'constat' => $constat,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
        ]);
    }

    #[Route('/new', name: 'app_constat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $constat = new Constat();
        $form = $this->createForm(ConstatType::class, $constat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($constat);
            $entityManager->flush();

            return $this->redirectToRoute('app_constat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('constat/new.html.twig', [
            'constat' => $constat,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_constat_show', methods: ['GET'])]
    public function show(Constat $constat): Response
    {
        return $this->render('constat/show.html.twig', [
            'constat' => $constat,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_constat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Constat $constat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ConstatType::class, $constat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_constat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('constat/edit.html.twig', [
            'constat' => $constat,
            'form' => $form,
        ]);
    }

    #[Route('/submit', name: 'app_constat_submit', methods: ['POST'])]
    public function submit(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        try {
            // Get form data
            $driver1Data = $request->request->all('driver1') ?? [];
            $driver1VehicleData = $request->request->all('driver1_vehicle') ?? [];
            $driver2Data = $request->request->all('driver2') ?? [];
            $driver2VehicleData = $request->request->all('driver2_vehicle') ?? [];
            $accidentData = $request->request->all('accident') ?? [];
            $driver1Known = !empty($driver1Data['nom']);
            $driver2Known = !empty($driver2Data['nom']);

            // Create Constat first
            $constat = new Constat();
            
            // Accident Info (always required)
            $constat->setDateAccident($accidentData['date'] ?? '');
            $constat->setLieuAccident($accidentData['location'] ?? '');
            $constat->setDescription($accidentData['description'] ?? '');
            $constat->setTemoins($accidentData['witnesses'] ?? '');
            $constat->setRapport($accidentData['report'] ?? '');
            $constat->setStatus(\App\Enum\StatusType::EN_COURS);
            $constat->setPathAccident($accidentData['location'] ?? '');

            // Handle Driver 1 - OPTIONAL
            $driver1 = null;
            $vehicle1 = null;
            if ($driver1Known) {
                // Check if user already exists by email
                $driver1 = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $driver1Data['email'] ?? '']);
                
                if (!$driver1) {
                    // User doesn't exist, create new one
                    $driver1 = new Utilisateur();
                    $driver1->setNom($driver1Data['nom'] ?? 'Unknown');
                    $driver1->setPrenom($driver1Data['prenom'] ?? 'Driver');
                    $driver1->setEmail($driver1Data['email'] ?? 'unknown.driver1@unknown.com');
                    $driver1->setCin($driver1Data['cin'] ?? 'UNKNOWN-1');
                    $driver1->setRegion('Reported Location');
                    $driver1->setImage('');
                    $driver1->setRoles(['ROLE_USER']);
                    $driver1->setConstatDriver(true);
                    $hashedPassword = $passwordHasher->hashPassword($driver1, 'tempPassword123');
                    $driver1->setPassword($hashedPassword);
                    $entityManager->persist($driver1);
                }

                // Driver 1 Info on Constat
                $constat->setNom($driver1Data['nom'] ?? '');
                $constat->setPrenom($driver1Data['prenom'] ?? '');
                $constat->setCin1($driver1Data['cin'] ?? '');
                $constat->setEmail1($driver1Data['email'] ?? '');
                $constat->setAssurance1($driver1Data['assurance'] ?? '');
                if (!empty($driver1Data['visitAssuranceStart'])) {
                    $constat->setVisitAssurance1Start(new \DateTime($driver1Data['visitAssuranceStart']));
                }
                if (!empty($driver1Data['visitAssuranceEnd'])) {
                    $constat->setVisitAssurance1End(new \DateTime($driver1Data['visitAssuranceEnd']));
                }

                // Create Vehicle 1
                if (!empty($driver1VehicleData['marque']) || !empty($driver1VehicleData['modele'])) {
                    $vehicle1 = new Voiture();
                    $vehicle1->setMarque($driver1VehicleData['marque'] ?? '');
                    $vehicle1->setModele($driver1VehicleData['modele'] ?? '');
                    $vehicle1->setCouleur($driver1VehicleData['couleur'] ?? '');
                    $vehicle1->setImmatriculation($driver1VehicleData['immatriculation'] ?? '');
                    $vehicle1->setNumeroMoteur($driver1VehicleData['numeroMoteur'] ?? null);
                    $vehicle1->setNumeroChassis($driver1VehicleData['numeroChassis'] ?? null);
                    $vehicle1->setVehicleAssurerName($driver1VehicleData['vehicleAssurerName'] ?? null);
                    $vehicle1->setPolicyNumber($driver1VehicleData['policyNumber'] ?? null);
                    $vehicle1->setInsuranceAgency($driver1VehicleData['insuranceAgency'] ?? null);
                    if (!empty($driver1VehicleData['attestationValidDate'])) {
                        $vehicle1->setAttestationValidDate(new \DateTime($driver1VehicleData['attestationValidDate']));
                    }
                    $vehicle1->setVehicleType($driver1VehicleData['vehicleType'] ?? null);
                    $vehicle1->setNumberOfSeats(!empty($driver1VehicleData['numberOfSeats']) ? (int)$driver1VehicleData['numberOfSeats'] : null);
                    $vehicle1->setTotalMass($driver1VehicleData['totalMass'] ?? null);
                    $vehicle1->setMaxMass($driver1VehicleData['maxMass'] ?? null);
                    $vehicle1->setEnginePower($driver1VehicleData['enginePower'] ?? null);
                    if (!empty($driver1VehicleData['registrationDate'])) {
                        $vehicle1->setRegistrationDate(new \DateTime($driver1VehicleData['registrationDate']));
                    }
                    if (!empty($driver1VehicleData['technicalCheckDate'])) {
                        $vehicle1->setTechnicalCheckDate(new \DateTime($driver1VehicleData['technicalCheckDate']));
                    }
                    $entityManager->persist($vehicle1);
                    $constat->setVoiture1($vehicle1);
                }

                $constat->addUtilisateur($driver1);
            } else {
                // Unknown Driver 1
                $constat->setNom('Unknown');
                $constat->setPrenom('Driver 1');
                $constat->setCin1('UNKNOWN');
                $constat->setEmail1('unknown@unknown.com');
                $constat->setAssurance1('Unknown');
            }

            // Handle Driver 2 - OPTIONAL
            $driver2 = null;
            $vehicle2 = null;
            if ($driver2Known) {
                // Check if user already exists by email
                $driver2 = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $driver2Data['email'] ?? '']);
                
                if (!$driver2) {
                    // User doesn't exist, create new one
                    $driver2 = new Utilisateur();
                    $driver2->setNom($driver2Data['nom'] ?? 'Unknown');
                    $driver2->setPrenom($driver2Data['prenom'] ?? 'Driver');
                    $driver2->setEmail($driver2Data['email'] ?? 'unknown.driver2@unknown.com');
                    $driver2->setCin($driver2Data['cin'] ?? 'UNKNOWN-2');
                    $driver2->setRegion('Reported Location');
                    $driver2->setImage('');
                    $driver2->setRoles(['ROLE_USER']);
                    $driver2->setConstatDriver(true);
                    $hashedPassword = $passwordHasher->hashPassword($driver2, 'tempPassword123');
                    $driver2->setPassword($hashedPassword);
                    $entityManager->persist($driver2);
                }

                // Driver 2 Info on Constat
                $constat->setNom2($driver2Data['nom'] ?? '');
                $constat->setPrenom2($driver2Data['prenom'] ?? '');
                $constat->setCin2($driver2Data['cin'] ?? '');
                $constat->setEmail2($driver2Data['email'] ?? '');
                $constat->setAssurance2($driver2Data['assurance'] ?? '');
                if (!empty($driver2Data['visitAssuranceStart'])) {
                    $constat->setVisitAssurance2Start(new \DateTime($driver2Data['visitAssuranceStart']));
                }
                if (!empty($driver2Data['visitAssuranceEnd'])) {
                    $constat->setVisitAssurance2End(new \DateTime($driver2Data['visitAssuranceEnd']));
                }

                // Create Vehicle 2
                if (!empty($driver2VehicleData['marque']) || !empty($driver2VehicleData['modele'])) {
                    $vehicle2 = new Voiture();
                    $vehicle2->setMarque($driver2VehicleData['marque'] ?? '');
                    $vehicle2->setModele($driver2VehicleData['modele'] ?? '');
                    $vehicle2->setCouleur($driver2VehicleData['couleur'] ?? '');
                    $vehicle2->setImmatriculation($driver2VehicleData['immatriculation'] ?? '');
                    $vehicle2->setNumeroMoteur($driver2VehicleData['numeroMoteur'] ?? null);
                    $vehicle2->setNumeroChassis($driver2VehicleData['numeroChassis'] ?? null);
                    
                    // Vehicle 2 Insurance Information
                    $vehicle2->setVehicleAssurerName($driver2VehicleData['vehicleAssurerName'] ?? '');
                    $vehicle2->setPolicyNumber($driver2VehicleData['policyNumber'] ?? '');
                    $vehicle2->setInsuranceAgency($driver2VehicleData['insuranceAgency'] ?? '');
                    if (!empty($driver2VehicleData['attestationValidDate'])) {
                        $vehicle2->setAttestationValidDate(new \DateTime($driver2VehicleData['attestationValidDate']));
                    }
                    
                    // Vehicle 2 Technical Information
                    $vehicle2->setVehicleType($driver2VehicleData['vehicleType'] ?? '');
                    if (!empty($driver2VehicleData['numberOfSeats'])) {
                        $vehicle2->setNumberOfSeats((int) $driver2VehicleData['numberOfSeats']);
                    }
                    $vehicle2->setTotalMass($driver2VehicleData['totalMass'] ?? '');
                    $vehicle2->setMaxMass($driver2VehicleData['maxMass'] ?? '');
                    $vehicle2->setEnginePower($driver2VehicleData['enginePower'] ?? '');
                    if (!empty($driver2VehicleData['registrationDate'])) {
                        $vehicle2->setRegistrationDate(new \DateTime($driver2VehicleData['registrationDate']));
                    }
                    if (!empty($driver2VehicleData['technicalCheckDate'])) {
                        $vehicle2->setTechnicalCheckDate(new \DateTime($driver2VehicleData['technicalCheckDate']));
                    }
                    
                    $entityManager->persist($vehicle2);
                    $constat->setVoiture2($vehicle2);
                }

                $constat->addUtilisateur($driver2);
            } else {
                // Unknown Driver 2
                $constat->setNom2('Unknown');
                $constat->setPrenom2('Driver 2');
                $constat->setCin2('UNKNOWN');
                $constat->setEmail2('unknown@unknown.com');
                $constat->setAssurance2('Unknown');
            }

            // Handle multiple image uploads
            $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/constat_images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $uploadedFiles = $request->files->get('accident')['images'] ?? [];
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [];
            }

            foreach ($uploadedFiles as $file) {
                if ($file && $file->isValid()) {
                    // Generate unique filename
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $newName = time() . '_' . uniqid() . '.' . $file->guessExtension();
                    
                    // Move file
                    $file->move($uploadDir, $newName);
                    
                    // Create ConstatImage entity
                    $constatImage = new \App\Entity\ConstatImage();
                    $constatImage->setConstat($constat);
                    $constatImage->setImagePath('/uploads/constat_images/' . $newName);
                    $constatImage->setImageDescription($originalName);
                    
                    $entityManager->persist($constatImage);
                }
            }

            // Persist all
            $entityManager->persist($constat);
            $entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'id' => $constat->getId(),
                'message' => 'Accident report submitted successfully'
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    #[Route('/{id}', name: 'app_constat_delete', methods: ['POST'])]
    public function delete(Request $request, Constat $constat, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$constat->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($constat);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_constat_index', [], Response::HTTP_SEE_OTHER);
    }
}
