<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\CategoryService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class CategoryController extends AbstractActionController
{
    private AuthService $authService;
    private CategoryService $categoryService;

    public function __construct(
        AuthService $authService,
        CategoryService $categoryService
    ) {
        $this->authService = $authService;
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

        $viewModel = new ViewModel([
            'categories' => $this->categoryService->getAllCategoriesAdmin(),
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
                $this->categoryService->createCategory($data);
                $this->flashMessenger()->addSuccessMessage('Category created successfully!');
                return $this->redirect()->toRoute('admin/categories');
            } catch (\Exception $e) {
                $error = 'Failed to create category: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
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
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return $this->redirect()->toRoute('admin/categories');
        }

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            
            try {
                $this->categoryService->updateCategory($id, $data);
                $this->flashMessenger()->addSuccessMessage('Category updated successfully!');
                return $this->redirect()->toRoute('admin/categories');
            } catch (\Exception $e) {
                $error = 'Failed to update category: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'category' => $category,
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

        if ($this->categoryService->deleteCategory($id)) {
            $this->flashMessenger()->addSuccessMessage('Category deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete category.');
        }

        return $this->redirect()->toRoute('admin/categories');
    }
}
