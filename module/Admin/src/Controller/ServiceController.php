<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class ServiceController extends AbstractActionController
{
    private AuthService $authService;
    private ServiceService $serviceService;
    private CategoryService $categoryService;

    public function __construct(
        AuthService $authService,
        ServiceService $serviceService,
        CategoryService $categoryService
    ) {
        $this->authService = $authService;
        $this->serviceService = $serviceService;
        $this->categoryService = $categoryService;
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
        ], fn($v) => $v !== '');

        $viewModel = new ViewModel([
            'services' => $this->serviceService->getAllServicesAdmin($filters),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function addAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $categories = $this->categoryService->getAllCategories();
        $error = null;
        $success = false;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->serviceService->createService($data);
                $this->flashMessenger()->addSuccessMessage('Service created successfully!');
                return $this->redirect()->toRoute('admin/services');
            } catch (\Exception $e) {
                $error = 'Failed to create service: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'categories' => $categories,
            'error' => $error,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function editAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);
        $service = $this->serviceService->getServiceById($id);

        if (!$service) {
            return $this->redirect()->toRoute('admin/services');
        }

        $categories = $this->categoryService->getAllCategories();
        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->serviceService->updateService($id, $data);
                $this->flashMessenger()->addSuccessMessage('Service updated successfully!');
                return $this->redirect()->toRoute('admin/services');
            } catch (\Exception $e) {
                $error = 'Failed to update service: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'service' => $service,
            'categories' => $categories,
            'error' => $error,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function deleteAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        if ($this->serviceService->deleteService($id)) {
            $this->flashMessenger()->addSuccessMessage('Service deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete service.');
        }

        return $this->redirect()->toRoute('admin/services');
    }
}
