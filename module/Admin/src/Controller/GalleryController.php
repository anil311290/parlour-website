<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\GalleryService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class GalleryController extends AbstractActionController
{
    private AuthService $authService;
    private GalleryService $galleryService;

    public function __construct(
        AuthService $authService,
        GalleryService $galleryService
    ) {
        $this->authService = $authService;
        $this->galleryService = $galleryService;
    }

    private function checkAuth()
    {
        if (!$this->authService->isLoggedIn() || !$this->authService->hasRole('staff')) {
            return $this->redirect()->toRoute('login');
        }
        return null;
    }

    public function indexAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $filters = array_filter([
            'category' => $this->params()->fromQuery('category', ''),
            'status'   => $this->params()->fromQuery('status', ''),
            'search'   => $this->params()->fromQuery('search', ''),
        ], fn($v) => $v !== '');

        $viewModel = new ViewModel([
            'galleryItems' => $this->galleryService->getAllGalleryItemsAdmin($filters),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function addAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->galleryService->createGalleryItem($data);
                $this->flashMessenger()->addSuccessMessage('Gallery item created successfully!');
                return $this->redirect()->toRoute('admin/gallery');
            } catch (\Exception $e) {
                $error = 'Failed to create gallery item: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'error' => $error,
            'categories' => $this->galleryService->getCategories(),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function editAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);
        $item = $this->galleryService->getGalleryItemById($id);

        if (!$item) {
            return $this->redirect()->toRoute('admin/gallery');
        }

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->galleryService->updateGalleryItem($id, $data);
                $this->flashMessenger()->addSuccessMessage('Gallery item updated successfully!');
                return $this->redirect()->toRoute('admin/gallery');
            } catch (\Exception $e) {
                $error = 'Failed to update gallery item: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'item' => $item,
            'error' => $error,
            'categories' => $this->galleryService->getCategories(),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function deleteAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        if ($this->galleryService->deleteGalleryItem($id)) {
            $this->flashMessenger()->addSuccessMessage('Gallery item deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete gallery item.');
        }

        return $this->redirect()->toRoute('admin/gallery');
    }
}
