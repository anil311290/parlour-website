<?php

declare(strict_types=1);

namespace Auth\Adapter;

use Auth\Repository\UserRepository;
use Laminas\Authentication\Adapter\AdapterInterface;
use Laminas\Authentication\Result;

/**
 * Authentication Adapter for database-based authentication
 */
class AuthAdapter implements AdapterInterface
{
    private UserRepository $userRepository;
    private string $identity = '';
    private string $credential = '';

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function setIdentity(string $identity): self
    {
        $this->identity = $identity;
        return $this;
    }

    public function setCredential(string $credential): self
    {
        $this->credential = $credential;
        return $this;
    }

    public function authenticate(): Result
    {
        $user = $this->userRepository->findByUsernameOrEmail($this->identity);

        if (!$user) {
            return new Result(
                Result::FAILURE_IDENTITY_NOT_FOUND,
                null,
                ['Invalid username or email']
            );
        }

        if (!$user->isActive()) {
            return new Result(
                Result::FAILURE,
                null,
                ['Your account has been deactivated']
            );
        }

        if (!password_verify($this->credential, $user->getPassword())) {
            return new Result(
                Result::FAILURE_CREDENTIAL_INVALID,
                null,
                ['Invalid password']
            );
        }

        // Update last login time
        $this->userRepository->updateLastLogin($user->getId());

        return new Result(
            Result::SUCCESS,
            $user->getArrayCopy(),
            ['Authentication successful']
        );
    }
}
