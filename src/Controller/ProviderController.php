<?php

namespace App\Controller;

use App\Entity\Provider;
use App\Form\ProviderType;
use App\Repository\ProviderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * ProviderController
 *
 * Controlador responsable de las operaciones CRUD básicas para la entidad Provider.
 * Rutas:
 *  - index: listado de proveedores
 *  - new: crear proveedor
 *  - edit: editar proveedor existente
 *  - delete: eliminar proveedor
 *
 * Usa EntityManager para persistencia y ProviderType para gestionar los formularios.
 */
#[Route('/provider')]
class ProviderController extends AbstractController
{
    /**
     * index
     *
     * Muestra la lista de proveedores.
     * - Inyecta ProviderRepository para obtener todos los registros.
     * - Renderiza la vista 'provider/index.html.twig' con la colección.
     */
    #[Route('/', name: 'app_provider_index', methods: ['GET'])]
    public function index(ProviderRepository $providerRepository): Response
    {
        return $this->render('provider/index.html.twig', [
            'providers' => $providerRepository->findAll(),
        ]);
    }

    /**
     * new
     *
     * Crea un nuevo proveedor:
     * - Construye el formulario a partir de ProviderType y la entidad nueva.
     * - Gestiona la petición y si es válido persiste la entidad y redirige al listado.
     *
     * @param Request $request objeto con los datos HTTP
     * @param EntityManagerInterface $entityManager para persistir la entidad
     */
    #[Route('/new', name: 'app_provider_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $provider = new Provider();
        $form = $this->createForm(ProviderType::class, $provider);
        $form->handleRequest($request);

        // Si se ha enviado el formulario y es valido, persistir y redirigir
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($provider);
            $entityManager->flush();

            return $this->redirectToRoute('app_provider_index', [], Response::HTTP_SEE_OTHER);
        }

        // Mostrar formulario GET o formulario invalido con errores POST
        return $this->render('provider/new.html.twig', [
            'provider' => $provider,
            'form' => $form,
        ]);
    }

    /**
     * edit
     *
     * Edita un proveedor existente:
     * - La entidad Provider se inyecta automáticamente mediante param converter usando {id}.
     * - Si el formulario es válido se hace flush para guardar cambios.
     */
    #[Route('/{id}/edit', name: 'app_provider_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Provider $provider, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProviderType::class, $provider);
        $form->handleRequest($request);

        // Guardar cambios si se envia y es valido
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_provider_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('provider/edit.html.twig', [
            'provider' => $provider,
            'form' => $form,
        ]);
    }

    /**
     * delete
     *
     * Elimina un proveedor:
     * - Valida el token CSRF antes de eliminar.
     * - Realiza remove + flush y redirige al listado.
     */
    #[Route('/{id}', name: 'app_provider_delete', methods: ['POST'])]
    public function delete(Request $request, Provider $provider, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$provider->getId(), $request->request->get('_token'))) {
            $entityManager->remove($provider);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_provider_index', [], Response::HTTP_SEE_OTHER);
    }
}
