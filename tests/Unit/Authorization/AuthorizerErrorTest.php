<?php

declare(strict_types=1);

namespace WaysNX\BusinessFramework\Tests\Unit\Authorization;

use PHPUnit\Framework\TestCase;
use WaysNX\BusinessFramework\Contracts\AuthorizerInterface;
use WaysNX\BusinessFramework\Models\BusinessFunction;
use WaysNX\BusinessFramework\Runtime\BusinessFunctionRuntime;
use WaysNX\BusinessFramework\Runtime\ExecutionStatus;
use WaysNX\BusinessFramework\Types\BusinessFunctionInterface;

/**
 * An authorizer that throws must never permit protected execution (WBF-12B,
 * D6 / ADR-0010). Only an explicit allow decision lets business logic run.
 */
final class AuthorizerErrorTest extends TestCase
{
    /** Minimal BF that records whether its business logic ran. */
    private function makeFunction(): BusinessFunction
    {
        return new class extends BusinessFunction {
            public bool $executed = false;

            public function __construct()
            {
                $this->functionId = 'T.AUTH.CHECK.RUN';
                $this->functionName = 'Run';
                $this->functionVersion = '1.0.0';
                $this->module = 'T';
                $this->domain = 'AUTH';
                $this->capability = 'CHECK';
                $this->lifecycleStatus = 'Draft';
                $this->description = 'Authorizer error test double';
                $this->businessOwner = 'QA';
                $this->technicalOwner = 'QA';
                $this->tags = [];
                $this->classification = 'Core';
                $this->visibility = 'Internal';
                $this->dependencies = [];
                $this->eventsPublished = [];
                $this->eventsConsumed = [];
                $this->keywords = [];
                $this->requestContract = ['fields' => []];
                $this->responseContract = ['fields' => ['ok' => ['type' => 'boolean']]];
                $this->errorCategories = [];
                $this->validationRules = [];
                $this->authorizationRequirements = ['permissions' => ['check:run']];
                $this->businessRules = [];
                $this->observabilityRequirements = [];
                $this->auditRequirements = [];
                $this->initializeBusinessFunction();
            }

            protected function executeBusiness(array $request): array
            {
                $this->executed = true;

                return ['ok' => true];
            }
        };
    }

    private function throwingAuthorizer(\Throwable $error): AuthorizerInterface
    {
        return new class ($error) implements AuthorizerInterface {
            public function __construct(private \Throwable $error)
            {
            }

            public function authorize(BusinessFunctionInterface $function, array $request, mixed $caller)
            {
                throw $this->error;
            }
        };
    }

    private function runWith(AuthorizerInterface $authorizer, BusinessFunction $bf): \WaysNX\BusinessFramework\Runtime\ExecutionResult
    {
        $bf->setAuthorizer($authorizer);
        $runtime = new BusinessFunctionRuntime(static function (string $message, array $context): void {
        });

        return $runtime->run($bf, [], 'user-1');
    }

    public function testAuthorizerExceptionDoesNotPermitExecution(): void
    {
        $bf = $this->makeFunction();

        $result = $this->runWith($this->throwingAuthorizer(new \RuntimeException('policy service unavailable')), $bf);

        $this->assertNotSame(ExecutionStatus::SUCCESS, $result->status);
        $this->assertFalse($bf->executed, 'business logic must not run when the authorizer throws');
    }

    public function testAuthorizerErrorIsNotReportedAsAuthorizationDenial(): void
    {
        $bf = $this->makeFunction();

        $result = $this->runWith($this->throwingAuthorizer(new \LogicException('unexpected')), $bf);

        $this->assertSame(ExecutionStatus::EXECUTION_FAILURE, $result->status);
        $this->assertFalse($bf->executed);
    }
}
