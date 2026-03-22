<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\TestimonialService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class TestimonialController extends AbstractActionController
{
    private AuthService $authService;
    private TestimonialService $testimonialService;

    public function __construct(
        AuthService $authService,
        TestimonialService $testimonialService
    ) {
        $this->authService = $authService;
        $this->testimonialService = $testimonialService;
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
            'status' => $this->params()->fromQuery('status', ''),
            'rating' => $this->params()->fromQuery('rating', ''),
            'search' => $this->params()->fromQuery('search', ''),
        ], fn($v) => $v !== '');

        $viewModel = new ViewModel([
            'testimonials' => $this->testimonialService->getAllTestimonialsAdmin($filters),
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
                $this->testimonialService->createTestimonial($data);
                $this->flashMessenger()->addSuccessMessage('Testimonial created successfully!');
                return $this->redirect()->toRoute('admin/testimonials');
            } catch (\Exception $e) {
                $error = 'Failed to create testimonial: ' . $e->getMessage();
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
        $testimonial = $this->testimonialService->getTestimonialById($id);

        if (!$testimonial) {
            return $this->redirect()->toRoute('admin/testimonials');
        }

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->testimonialService->updateTestimonial($id, $data);
                $this->flashMessenger()->addSuccessMessage('Testimonial updated successfully!');
                return $this->redirect()->toRoute('admin/testimonials');
            } catch (\Exception $e) {
                $error = 'Failed to update testimonial: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'testimonial' => $testimonial,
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

        if ($this->testimonialService->deleteTestimonial($id)) {
            $this->flashMessenger()->addSuccessMessage('Testimonial deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete testimonial.');
        }

        return $this->redirect()->toRoute('admin/testimonials');
    }

    public function approveAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        if ($this->testimonialService->approveTestimonial($id)) {
            $this->flashMessenger()->addSuccessMessage('Testimonial approved successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to approve testimonial.');
        }

        return $this->redirect()->toRoute('admin/testimonials');
    }
}
