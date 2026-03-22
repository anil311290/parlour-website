<?php

declare(strict_types=1);

namespace Auth\Service;

use Auth\Adapter\AuthAdapter;
use Auth\Entity\User;
use Auth\Repository\UserRepository;
use Laminas\Authentication\AuthenticationService;
use Laminas\Session\Container as SessionContainer;

/**
 * Authentication Service
 */
class AuthService
{
    private AuthenticationService $authService;
    private AuthAdapter $authAdapter;
    private UserRepository $userRepository;
    private SessionContainer $session;

    public function __construct(
        AuthenticationService $authService,
        AuthAdapter $authAdapter,
        UserRepository $userRepository
    ) {
        $this->authService = $authService;
        $this->authAdapter = $authAdapter;
        $this->userRepository = $userRepository;
        $this->session = new SessionContainer('user');
    }

    /**
     * Authenticate user with credentials
     */
    public function authenticate(string $identity, string $password): array
    {
        $this->authAdapter
            ->setIdentity($identity)
            ->setCredential($password);

        $result = $this->authService->authenticate($this->authAdapter);

        if ($result->isValid()) {
            $identity = $result->getIdentity();
            $this->session->user = $identity;
            $this->session->isLoggedIn = true;
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => $identity,
            ];
        }

        return [
            'success' => false,
            'message' => implode(', ', $result->getMessages()),
        ];
    }

    /**
     * Register a new user
     */
    public function register(array $data): array
    {
        // Check if username exists
        if ($this->userRepository->findByUsername($data['username'])) {
            return [
                'success' => false,
                'message' => 'Username already exists',
            ];
        }

        // Check if email exists
        if ($this->userRepository->findByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'Email already exists',
            ];
        }

        // Create new user
        $user = new User();
        $user->setUsername($data['username']);
        $user->setEmail($data['email']);
        $user->setPassword(password_hash($data['password'], PASSWORD_DEFAULT));
        $user->setFullName($data['full_name'] ?? '');
        $user->setPhone($data['phone'] ?? null);
        $user->setRole('user');
        $user->setStatus(1);

        try {
            $id = $this->userRepository->save($user);
            return [
                'success' => true,
                'message' => 'Registration successful',
                'user_id' => $id,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        $this->session->getManager()->destroy();
        $this->authService->clearIdentity();
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn(): bool
    {
        return $this->authService->hasIdentity() || 
               ($this->session->isLoggedIn ?? false);
    }

    /**
     * Get current user
     */
    public function getCurrentUser(): ?array
    {
        if ($this->isLoggedIn()) {
            return $this->session->user ?? $this->authService->getIdentity();
        }
        return null;
    }

    /**
     * Check if current user has a specific role
     */
    public function hasRole(string $role): bool
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return false;
        }
        
        $userRole = $user['role'] ?? 'user';
        
        if ($role === 'admin') {
            return $userRole === 'admin';
        }
        
        if ($role === 'staff') {
            return in_array($userRole, ['admin', 'staff']);
        }
        
        return true;
    }

    /**
     * Update user password
     */
    public function updatePassword(int $userId, string $newPassword): bool
    {
        $user = $this->userRepository->findById($userId);
        if (!$user) {
            return false;
        }

        $user->setPassword(password_hash($newPassword, PASSWORD_DEFAULT));
        $this->userRepository->save($user);
        return true;
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }
}
