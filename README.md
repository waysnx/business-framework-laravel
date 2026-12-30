# WaysNX Business Framework — Laravel Implementation

**Security Notice — Published Version 0.1.0**

The published version of this package has incomplete authorization and validation enforcement. Do not rely on it to protect business operations or validate security-sensitive input. Applications currently using this version must implement their own authorization and validation safeguards. A corrected release is being prepared. Follow this repository for remediation updates.

Official Laravel 13 implementation of the WaysNX Business Framework (WBF).

> **Unreleased changes on this branch (Phase 0.1, 2026-11-01).** Breaking: `Registry\WorkflowStep` requires a `sequence` (no default of `0`). Additive: `BusinessFunctionRuntime::run()` returns an `ExecutionResult` with six statuses, and categorized exceptions control classification. See [Execution results and error categories](#execution-results-and-error-categories-phase-01).

## What is WBF?

WBF is an enterprise-grade architecture framework for building business applications with structured design patterns, governance, and standardized practices. It enables teams to:

- **Align code with business structure** — Organize applications into business domains using modules
- **Model business concepts** — Define entities, operations, and rules as first-class framework objects
- **Define business rules** — Model and register business validations consistently across operations and processes
- **Orchestrate operations** — Coordinate multi-step business processes using workflows
- **Automate workflows** — Execute defined business processes with lifecycle management and event handling

## Why WBF?

Traditional applications often scatter business logic across controllers, services, and validation layers, making business intent difficult to extract and maintain. WBF inverts this approach: **business structure comes first**.

With WBF you define:
- **Modules** — business domains that organize related capabilities
- **Entities** — business objects with identity and structure
- **Business Functions** — discrete operations the business performs
- **Validations** — business rules that protect data and operations
- **Workflows** — multi-step processes that coordinate operations and manage state

Then you write the implementation code. WBF provides registries, lifecycle management, and orchestration infrastructure that your application can use to register and execute its business artifacts.

## What This Package Provides

This Laravel package provides:

- **Business Framework foundation** — Structured architecture for enterprise applications built on verified design patterns
- **Core concepts implemented** — Module, Entity, Business Function, Validation, and Workflow with registries and execution engines
- **Service container integration** — Auto-discovery with Laravel's service provider pattern
- **CLI commands** — Commands for managing, verifying, and generating business framework artifacts
- **Registry system** — Central registries for workflows, business functions, validations, modules, and entities
- **Workflow engine** — Execute defined business workflows with lifecycle management and state tracking
- **Validation framework** — Declarative validation definitions, registration, and validation issue structures for application-level rule evaluation
- **Lifecycle management** — Hooks for before/after execution, custom logic injection, and error handling
- **UUID support** — Built-in UUID generation for all entities

## Requirements

- **PHP:** ^8.3
- **Laravel:** ^13.0

## Installation

Install the package through Composer:

```bash
composer require waysnx/business-framework
```

The package uses Laravel's auto-discovery. No manual service provider registration is required.

## Verify Installation

After installation, verify that WBF is correctly installed and all components are available:

```bash
php artisan wbf:doctor
```

This command checks system health and component availability.

## Core Concepts

WBF defines five core concepts that work together to structure business applications:

### Module

A **Module** is a logical business area that groups related capabilities, entities, operations, and rules.

- **For business:** A business domain that reflects organizational structure (e.g., Human Resources, Finance, Audit)
- **For developers:** A container with namespace, versioning, and dependencies that organizes entities, business functions, validations, and workflows
- **For automation:** A grouping construct with metadata enabling programmatic inspection and orchestration

### Entity

An **Entity** is a business object with identity that the application manages.

- **For business:** A concrete business concept with stable identity (e.g., Employee, Invoice, Audit, Product)
- **For developers:** A domain object or model representing a business concept. Entities may be backed by database tables, Eloquent models, or other persistence mechanisms depending on your application design
- **For automation:** A defined structure with properties enabling validation, operation, and workflow participation

### Business Function

A **Business Function** is a discrete business operation that performs or initiates a meaningful business action.

- **For business:** A capability the business performs (e.g., ApplyLeave, CreateInvoice, RecordFinding)
- **For developers:** An invokable operation with defined inputs, outputs, business logic, and permission requirements
- **For automation:** An executable unit that can be orchestrated and coordinated across workflows

### Validation

A **Validation** is a business rule or condition that determines whether data, an operation, or a situation satisfies a requirement.

- **For business:** A rule that protects data integrity and enforces business policies (e.g., "Critical findings must have evidence")
- **For developers:** A declarative specification of rules evaluated separately from business logic
- **For automation:** A set of conditions that gates operations and workflow transitions

### Workflow

A **Workflow** is a defined business process that coordinates activities, decisions, states, and transitions.

- **For business:** A multi-step process that manages complex business outcomes (e.g., Employee Onboarding, Audit Review)
- **For developers:** An orchestration specification that sequences business functions, manages state, and invokes lifecycle hooks
- **For automation:** A process definition enabling programmatic execution and monitoring

## How They Work Together

Concepts are organized in layers within a module:

```
Module (Container Layer)
├── Entities (Data Layer)          — Business objects managed
├── Business Functions (Operation Layer) — Discrete operations
├── Validations (Rule Layer)       — Business rule enforcement
└── Workflows (Orchestration Layer)  — Multi-step processes
```

Entities are operated on by business functions. Validation definitions provide business rules that applications can evaluate against entities and operations. Workflows orchestrate business functions and manage entity state throughout execution. Registered validation definitions can be used by applications to evaluate business rules at appropriate points.

For example, in an Employee Onboarding workflow:
- **Module:** HumanResources
- **Entities:** Employee, Manager, Department
- **Business Functions:** CreateEmployee, AssignDepartment, SendWelcome
- **Validations:** ManagerMustExist, EmailMustBeValid, DepartmentMustHaveCapacity
- **Workflow:** OnboardingProcess (orchestrates functions → applications can evaluate registered validations at appropriate points → manages employee state)

## Illustrative Example

Consider an audit management system (this is an illustrative example of how WBF concepts work together):

**Module:** AuditManagement
- Organizes audit-related business logic

**Entities:** Audit, Finding, Evidence, Auditor, Department
- Represent concrete business objects managed during audits

**Business Functions:** CreateAudit, StartAudit, RecordFinding, AttachEvidence, ReviewFinding, ResolveFinding, CloseAudit
- Each performs a discrete auditing operation

**Validations:** AuditMustHaveAssignedAuditor, FindingMustHaveSeverity, CriticalFindingRequiresEvidence, AuditCannotBeClosedWithUnresolvedCritical
- Each enforces business rules protecting audit integrity

**Workflow:** AuditReview
- Orchestrates the complete audit process: CreateAudit → StartAudit → ConductAudit → ReviewFindings → ResolveFindings → CloseAudit
- Uses registered validation definitions at appropriate points in the audit process
- Manages audit state through transitions

> **Note:** This is an illustrative example showing how WBF concepts work together. It is not a claim that WaysNX Business Framework contains audit-specific functionality. Developers implement their own domain-specific modules and entities.

## Quick Start

### List Available Resources

```bash
php artisan wbf:list
```

Lists all available resource types. Use a specific resource type to see registered instances:

```bash
php artisan wbf:list workflows
php artisan wbf:list business-functions
php artisan wbf:list validations
php artisan wbf:list modules
php artisan wbf:list entities
```

## CLI Commands

The WBF Laravel package provides Artisan commands for managing, verifying, and generating business framework artifacts.

### wbf:doctor — Verify System Health

Check WBF system health and component availability.

```bash
php artisan wbf:doctor               # Show health summary
php artisan wbf:doctor --detail      # Show detailed diagnostics
php artisan wbf:doctor --json        # Output as JSON
php artisan wbf:doctor --component WorkflowEngine   # Check specific component
```

### wbf:list — List Resources

List registered WBF resources (modules, entities, business functions, validations, workflows).

```bash
php artisan wbf:list                          # List available resource types
php artisan wbf:list modules                  # List all modules
php artisan wbf:list entities                 # List all entities
php artisan wbf:list business-functions       # List all business functions
php artisan wbf:list validations              # List all validations
php artisan wbf:list workflows                # List all workflows

# Options:
php artisan wbf:list workflows --detailed     # Show detailed information
php artisan wbf:list workflows --filter=hr    # Filter by name
php artisan wbf:list workflows --module=hr    # Filter by module
php artisan wbf:list workflows --json         # Output as JSON
```

### wbf:show — Show Resource Details

Display detailed information about a specific resource.

```bash
php artisan wbf:show module HumanResources
php artisan wbf:show entity Employee
php artisan wbf:show business-function ApplyLeave
php artisan wbf:show validation CheckEligibility
php artisan wbf:show workflow OnboardingWorkflow

# Options:
php artisan wbf:show workflow OnboardingWorkflow --json   # Output as JSON
```

### wbf:make — Generate Artifacts

Create new WBF artifacts with scaffolded code ready for implementation.

```bash
php artisan wbf:make module HumanResources
php artisan wbf:make entity Employee
php artisan wbf:make business-function ApplyLeave
php artisan wbf:make validation CheckEligibility
php artisan wbf:make workflow OnboardingWorkflow

# Options:
php artisan wbf:make business-function ApplyLeave --module=hr
php artisan wbf:make business-function ApplyLeave --namespace="App\\Hr\\Functions"
php artisan wbf:make business-function ApplyLeave --description="Process leave requests"
php artisan wbf:make business-function ApplyLeave --force   # Overwrite if exists
php artisan wbf:make business-function ApplyLeave --json    # Output as JSON
```

### wbf:register — Verify Registration

Verify that a resource is registered and discoverable by the framework.

```bash
php artisan wbf:register module HumanResources
php artisan wbf:register entity Employee
php artisan wbf:register business-function ApplyLeave
php artisan wbf:register validation CheckEligibility
php artisan wbf:register workflow OnboardingWorkflow

# Options:
php artisan wbf:register workflow OnboardingWorkflow --fail-if-not-found  # Exit with error if not found
php artisan wbf:register workflow OnboardingWorkflow --json               # Output as JSON
```

### wbf:createdemo — End-to-End WBF Demonstration

Run a complete working demonstration of WBF concepts in action using a Hospital Audit Management domain.

```bash
php artisan wbf:createdemo               # Run demo with human-readable output
php artisan wbf:createdemo --json        # Run demo with machine-readable JSON output
```

The CREATEDemo command demonstrates:

- **Business-first modeling** — All artifacts defined in business terms
- **Module definition** — Organizing audit-related capabilities
- **Entity definition** — Hospital audit record structure
- **Business Function definitions** — Validate Audit, Record Finding, Complete Audit
- **Validation definition and registration** — Business rules for audit domain (definitions registered for validation framework)
- **Workflow definition** — Multi-step orchestration with defined steps
- **Registry registration and discovery** — All artifacts registered and discoverable by ID
- **Sequential workflow orchestration** — Steps executed in sequence by WorkflowEngine
- **WorkflowEngine execution** — Complete workflow runs with lifecycle event dispatch
- **WorkflowResult tracking** — Execution outcomes captured with complete tracking
- **Lifecycle management participation** — Events dispatched before/after workflow and steps
- **Framework-neutral architecture** — Pure business concepts independent of HTTP/ORM

#### Demo Flow

```
Hospital Audit Management (Module)
         ↓
    Audit (Entity)
         ↓
   Business Functions
    ├─ Validate Audit
    ├─ Record Finding
    └─ Complete Audit
         ↓
  Validation Definition
    ├─ Audit Data Validation
    ├─ Registered in ValidationRegistry
    └─ Available for evaluation
         ↓
   Audit Review (Workflow)
    ├─ validate-step
    ├─ record-step
    └─ complete-step
         ↓
    WorkflowEngine
    ├─ Execute steps in sequence
    ├─ Dispatch lifecycle events
    └─ Collect outcomes
         ↓
   WorkflowResult
    ├─ Execution Status
    ├─ Completed Steps
    ├─ Duration
    └─ Metadata
```

#### Why CREATEDemo Exists

CREATEDemo provides:

- **First-run verification** — Confirm WBF is properly installed and all components work together
- **Concrete WBF example** — See how all five concepts (Module, Entity, Business Function, Validation, Workflow) work together
- **Reference implementation** — Study how to structure your own domain modules and workflows
- **Simple demonstration** — Understand WBF concepts without requiring a large application

CREATEDemo is **not** a production business application. It is an educational demonstration designed to:
- Verify framework installation
- Illustrate WBF architecture
- Serve as a reference for your own implementations

#### Example Output

Human-readable output:
```
╔════════════════════════════════════════════════════════════════╗
║  WaysNX Business Framework - Complete Demonstration            ║
║  Hospital Audit Management Example                            ║
╚════════════════════════════════════════════════════════════════╝

📋 PHASE 1: DEFINING WBF ARTIFACTS
═══════════════════════════════════

✓ Module: "Hospital Audit Management"
✓ Entity: "Audit"
✓ Business Function: "Validate Audit"
✓ Business Function: "Record Finding"
✓ Business Function: "Complete Audit"
✓ Validation: "Audit Data Validation"
✓ Workflow: "Audit Review" (3 steps)

[... continues with registration, discovery, and execution ...]

✨ WBF DEMONSTRATION SUMMARY
═════════════════════════════

✓ Module: Hospital Audit Management
✓ Entity: Audit record
✓ Business Functions: 3 (Validate, Record, Complete)
✓ Validations: Business rules defined and registered
✓ Workflow: Multi-step orchestration
✓ Execution: Successful completion
✓ Lifecycle: Event dispatch
✓ Result: Immutable outcome tracking
```

Machine-readable output (with `--json`):

The following is illustrative output; execution IDs, durations, and other runtime values vary between runs.

```json
{
  "success": true,
  "demo": {
    "name": "Hospital Audit Management",
    "domain": "Audit"
  },
  "artifacts": {
    "module": {
      "id": "AUDIT",
      "displayName": "Hospital Audit Management"
    },
    "entities": [...],
    "businessFunctions": [...],
    "validations": [...],
    "workflow": {...}
  },
  "execution": {
    "executionId": "exec-1234567890",
    "status": "completed",
    "completedSteps": [...],
    "duration": 45
  }
}
```

The JSON output is suitable for automation, tooling, and AI-oriented inspection of WBF behavior.

## Generated Artifacts

When you run `wbf:make`, the command generates scaffolded code for the specified artifact type. Output paths and namespaces are configurable via command options but default to Laravel application structure.

### Generated Module

**Files generated:** 1 file
- **Path:** `app/Modules/{ModuleName}Definition.php`
- **Namespace:** `App\Modules` (configurable via `--namespace`)

Factory class with static `create()` method returns immutable `ModuleDefinition`.

### Generated Entity

**Files generated:** 1 file
- **Path:** `app/Models/{EntityName}Definition.php`
- **Namespace:** `App\Models` (configurable via `--namespace`)

Factory class with static `create()` method returns immutable `EntityDefinition`.

### Generated Business Function

**Files generated:** 1 file
- **Path:** `app/Business/Functions/{FunctionName}.php`
- **Namespace:** `App\Business\Functions` (configurable via `--namespace`)

Concrete class extending `WaysNX\BusinessFramework\Models\BusinessFunction` with `executeBusiness()` method for developer implementation.

### Generated Validation

**Files generated:** 1 file
- **Path:** `app/Business/Validations/{ValidationName}Definition.php`
- **Namespace:** `App\Business\Validations` (configurable via `--namespace`)

Factory class with static `create()` method returns immutable `ValidationDefinition`.

### Generated Workflow

**Files generated:** 2 files (atomic generation — either both created or neither)

**File 1 — Technical Specification:**
- **Path:** `app/Business/Workflows/{WorkflowName}Definition.php`
- **Namespace:** `App\Business\Workflows` (configurable via `--namespace`)
- **Content:** Factory class with static `create()` method returning immutable `WorkflowDefinition`
- **Purpose:** Technical execution specification for workflow engine

**File 2 — Governance Model:**
- **Path:** `app/Business/Workflows/Workflow{WorkflowName}.php`
- **Namespace:** `App\Business\Workflows` (configurable via `--namespace`)
- **Content:** Concrete class extending `WaysNX\BusinessFramework\Models\Workflow`
- **Purpose:** Business ownership and lifecycle management

Both files coexist to separate technical execution concerns from business governance.

### Manual Registration Required

Generated artifacts are **not automatically registered** to the registries. Application must manually register during bootstrap in a service provider:

```php
// In a service provider's boot() method:
$workflowRegistry = app(WorkflowRegistry::class);
$workflowRegistry->register(OnboardingDefinition::create());

$entityRegistry = app(EntityRegistry::class);
$entityRegistry->register(EmployeeDefinition::create());
```

## Registry System

The WBF framework uses registries to discover and lookup business framework artifacts at runtime:

- **ModuleRegistry** — Manages module definitions and lookup
- **EntityRegistry** — Manages entity definitions and lookup
- **BusinessFunctionRegistry** — Manages business function definitions and lookup
- **ValidationRegistry** — Manages validation definitions and lookup
- **WorkflowRegistry** — Manages workflow definitions and lookup

### How Registration Works

**Artifact generation (wbf:make) does NOT automatically register artifacts.**

1. **Generation:** `wbf:make` generates PHP factory classes (Definition classes) in application directories
2. **Definition:** Each generated artifact has a Definition class with a static `create()` method that returns an immutable definition object
3. **Registration:** Application code must manually register definitions during bootstrap:

```php
// In a service provider's boot() method:
$workflowRegistry = app(WorkflowRegistry::class);
$workflowRegistry->register(OnboardingDefinition::create());
```

4. **Discovery:** Once registered, the registry provides lookup methods (`findById()`, `findByName()`, `findByModule()`, etc.)
5. **Execution:** The WorkflowEngine uses registered workflow definitions for execution, while applications can use the ValidationRegistry to discover registered validation definitions.

Use `wbf:list` to view all currently registered resources in a running application.

## Workflow Execution

The **WorkflowEngine** executes workflow definitions by coordinating business functions:

```php
$engine = new WorkflowEngine($workflowRegistry, $lifecycleManager);
$context = new WorkflowContext(
    workflowId: 'employee-onboarding',
    executionId: 'exec-123',
    entity: $employee,
    moduleId: 'hr',
    inputData: ['department' => 'engineering']
);
$result = $engine->execute('employee-onboarding', $context);
```

### WorkflowContext

Immutable value object carrying execution context:
- **workflowId** — Workflow identifier
- **executionId** — Unique execution instance
- **entity** — Business object being processed (e.g., Employee instance)
- **moduleId** — Module context
- **inputData** — Input parameters for workflow
- **correlationId** — Tracing/correlation ID
- **metadata** — Additional contextual data

### Workflow Execution Lifecycle

1. **Setup** — WorkflowContext carries execution parameters. The host-supplied caller identity goes in `metadata['caller']`
2. **Definition check** — Duplicate step IDs or duplicate/negative `sequence` values fail the run before any step executes
3. **Step Execution** — Steps execute in ascending `sequence` order. Declaration (array) order is irrelevant
4. **Step Function Invocation** — The default `executeBusinessFunction()` runs the Business Function registered with `WorkflowEngine::registerBusinessFunction()` through `BusinessFunctionRuntime` (validation → authorization → rules → execution → events). A step whose function is not registered **fails**. It no longer silently succeeds
5. **Business Logic** — Business functions (developer-implemented) perform domain operations
6. **State Management** — Business functions handle entity state changes (not automatic)
7. **Step Completion** — Engine tracks completed/failed steps. With default transitions, a run that skipped any defined step is reported as failed
8. **Completion** — WorkflowResult reports outcome and timing

```php
$engine = app(WorkflowEngine::class);
$engine->registerBusinessFunction($applyLeave);   // BusinessFunctionInterface instance with an authorizer
$result = $engine->execute('leave-approval', new WorkflowContext(
    workflowId: 'leave-approval',
    executionId: (string) Str::uuid(),
    inputData: $request,
    metadata: ['caller' => $user->id],
));
```

### WorkflowResult

Contains execution outcome:
- **status** — 'completed' or 'failed'
- **completedSteps** — Array of successful step IDs
- **failedSteps** — Array of failed step IDs
- **errors** — Error messages if any
- **warnings** — Warnings if any
- **duration** — Execution time in milliseconds
- **metadata** — Execution metadata (workflow name, step counts, etc.)

Methods available:
- `succeeded()` — True if no failed steps
- `failed()` — True if any steps failed
- `errorCount()` — Number of errors
- `summary()` — Human-readable summary

### Extension Points

Subclass WorkflowEngine to customize behavior:

- `beforeExecute()` — Called before workflow starts
- `beforeStep()` — Called before each step
- `afterStep()` — Called after each step
- `beforeComplete()` / `afterComplete()` — Called around result creation
- `executeBusinessFunction()` — Override to customize how a step's function is invoked (e.g. request mapping). The default runs the registered function through `BusinessFunctionRuntime`
- `determineNextStep()` — Override for custom transitions. The default picks the smallest `sequence` greater than the current step. With an override, the "all steps executed" completeness check no longer applies

(There is no `afterExecute()` hook; earlier versions of this README listed one in error.)

## Validation Framework

The **ValidationFramework** provides the structures and registration mechanisms used to define and manage validation rules. Applications are responsible for evaluating registered validation definitions.

1. **Rule Evaluation** — Rules are evaluated against entities or operations
2. **Issue Reporting** — Violations produce validation issues
3. **Severity Classification** — Issues are classified as errors or warnings
4. **Scope Application** — Validations apply to specific entity types or operation scopes
5. **Declarative Specification** — Validation rules are defined separate from business logic

**Current implementation (fails closed since Phase 0):**

- **Built-in rule type `required`.** It fails when the target field (dot notation, resolved from `ValidationContext::$inputData`) is missing, `null`, an empty or whitespace-only string, or an empty array. `0` and `false` count as present. The default issue code is `WBF.VALIDATION.REQUIRED`.
- **Every other rule type fails closed**, including the default `ruleType: 'custom'`. It produces an error issue `WBF.VALIDATION.UNKNOWN_RULE` unless your application implements it. Unknown rules are always errors, even when declared as warnings. A `required` rule without a target produces `WBF.VALIDATION.INVALID_RULE`.
- **Warnings never block.** `ValidationResult::$passed` is true exactly when there are no error-severity issues. All failing rules are reported.
- **Custom rules.** Subclass `ValidationFramework` and override `evaluateRule()`. Delegate types you do not handle to `parent::evaluateRule()`:

```php
class AppValidation extends ValidationFramework
{
    protected function evaluateRule(ValidationRuleDefinition $rule, ValidationContext $context): bool
    {
        return match ($rule->ruleType) {
            'adult' => ($context->inputData[$rule->target] ?? 0) >= 18,
            default => parent::evaluateRule($rule, $context),
        };
    }
}
```

Integration with Laravel's `Validator` is planned (ADR-0007, milestone M4) and is not part of this release.

## Authorization (fails closed since Phase 0)

Every Business Function execution requires an **explicit** authorization decision. Without one, `execute()` throws `WaysNX\BusinessFramework\Exceptions\AuthorizationException` (a `\RuntimeException`) before any business rule or business logic runs. A caller value is identity input, never proof of authorization.

Provide a decision in one of two ways:

```php
use WaysNX\BusinessFramework\Authorization\AuthorizationDecision;
use WaysNX\BusinessFramework\Contracts\AuthorizerInterface;
use WaysNX\BusinessFramework\Types\BusinessFunctionInterface;

// 1) A host-supplied authorizer (e.g. delegating to Laravel Gate/Policies)
class GateAuthorizer implements AuthorizerInterface
{
    public function authorize(BusinessFunctionInterface $function, array $request, mixed $caller)
    {
        return Gate::forUser($caller)->allows($function->getFunctionId(), [$request])
            ? AuthorizationDecision::allow()
            : AuthorizationDecision::deny('Policy denied');
    }
}
$bf->setAuthorizer(new GateAuthorizer());

// 2) Or override checkAuthorization() in the Business Function and deny explicitly:
//    throw new \WaysNX\BusinessFramework\Exceptions\AuthorizationException('Not your request');
//    Any other exception thrown while authorizing is treated as unexpected
//    (run() reports execution_failure, not authorization_failure).
```

Return values other than an `AuthorizationDecision` are treated as invalid and denied. `AuthorizationException::getReasonCode()` returns `no_authorizer`, `invalid_decision` or `denied`. The API names are final (ADR-0010, approved 2026-11-01). Generated functions (`wbf:make`) must be given an authorizer before they can execute.

## Execution results and error categories (Phase 0.1)

`execute()` still throws on failure. `BusinessFunctionRuntime::run()` returns a structured `ExecutionResult` instead, with one of six statuses (Core WBF-SPEC-0006, decision D1):

```php
use WaysNX\BusinessFramework\Runtime\BusinessFunctionRuntime;
use WaysNX\BusinessFramework\Runtime\ExecutionStatus;

$result = (new BusinessFunctionRuntime())->run($applyLeave, $request, $caller);

match ($result->status) {
    ExecutionStatus::SUCCESS               => $result->response,
    ExecutionStatus::VALIDATION_FAILURE    => /* 422 */ null,
    ExecutionStatus::AUTHORIZATION_FAILURE => /* 403, $result->errorCode = no_authorizer|invalid_decision|denied */ null,
    ExecutionStatus::NOT_FOUND             => /* 404 */ null,
    ExecutionStatus::BUSINESS_RULE_FAILURE => /* 409/422 */ null,
    ExecutionStatus::EXECUTION_FAILURE     => /* 500 */ null,
};
```

`run()` never throws for a failed execution. An unexpected error becomes `execution_failure`.

Public messages do not leak internals (BF-ERR-03, ADR-0009 amendment A1):

- An `execution_failure` always has `errorMessage` = `An internal error occurred while executing the business function. Reference: <executionId>` and `errorReference` = the execution ID. The raw exception message is never in the result, in `toArray()` or in the JSON.
- The full exception (message and stack) is sent to the runtime's error reporter with the same reference. The default reporter writes it with `error_log()`. Route it to your log channel by passing any PSR-3-style `error(string $message, array $context)` callable: `new BusinessFunctionRuntime([Log::channel('stack'), 'error'])` or `setErrorReporter(...)`. `$context['exception']` is the original `Throwable`.
- `getException()` keeps the original exception for in-process diagnostics.
- Validation, authorization, not-found and business-rule failures keep the message you wrote for callers and are not reported as errors.

Throw the categorized exceptions from your hooks to control the status. They extend the SPL types `execute()` already documented, so existing `catch` blocks keep working:

| Exception | Extends | Status |
|---|---|---|
| `Exceptions\ValidationFailedException` | `\InvalidArgumentException` | `validation_failure` |
| `Exceptions\AuthorizationException` | `\RuntimeException` | `authorization_failure` |
| `Exceptions\ResourceNotFoundException('Order', 'O-1')` | `\RuntimeException` | `not_found` |
| `Exceptions\BusinessRuleViolationException` | `\RuntimeException` | `business_rule_failure` |

Uncategorized exceptions fall back by pipeline phase in two controlled cases only: thrown from `evaluateBusinessRules()` → `business_rule_failure`; an `\InvalidArgumentException` from `validateRequest()` → `validation_failure`. Categorized exceptions always take precedence. There is **no** authorization fallback: a plain exception from `checkAuthorization()` or an authorizer is `execution_failure`; deny with `AuthorizationException`. Anything else → `execution_failure`. `not_found` is only for missing business resources; a framework lookup failure is `execution_failure`. `BusinessFunctionAbstract::getFailedPhase()` reports the phase of the last failure.

### Migration: workflow step sequence is required (breaking, decision D8)

`Registry\WorkflowStep` no longer defaults `sequence` to `0`. A step without a sequence previously ran first without warning. Now:

```php
new WorkflowStep('s1', 'HR.LEAVE.APPLY');      // throws WorkflowDefinitionException (missing_sequence)
new WorkflowStep('s1', 'HR.LEAVE.APPLY', 0);   // OK: 0 is valid
```

- Missing, non-integer or negative sequences are rejected when the step is constructed.
- Duplicate sequences are rejected when the `WorkflowDefinition` is constructed.
- `WorkflowDefinitionException` extends `\InvalidArgumentException`; `getReasonCode()` returns `missing_sequence`, `invalid_sequence`, `negative_sequence` or `duplicate_sequence`.
- `WorkflowEngine` keeps its own duplicate/negative check for definitions built by other means.

## Current Implementation Scope

The WaysNX Business Framework Laravel package focuses on:

- ✓ Business-first architecture and modeling patterns
- ✓ Foundation concepts (Module, Entity, Business Function, Validation, Workflow)
- ✓ Registry-based artifact discovery and lookup
- ✓ Sequential workflow orchestration and execution
- ✓ Lifecycle management and event dispatch
- ✓ Developer experience (CLI, code generation, auto-discovery)
- ✓ Framework-neutral business concepts
- ✓ Inspectable metadata for tooling and automation

Not currently included (planned for future phases):

- Workflow persistence and resumption
- Retry and compensation logic
- Parallel workflow execution
- Workflow scheduling and delayed execution
- Human task workflows and approvals
- Data quality protocol (DQP)
- WBF Studio (graphical modeling tool)
- Advanced enterprise features

Also not included: entity persistence. `Repositories\BaseRepository` does not persist data and its `transaction()` is a no-op (ADR-0006, milestone M5). Tenant context and tenant isolation are not implemented.

## WBF Compatibility Status

| | |
|---|---|
| WBF specification targeted | WBF-SPEC-0000…0007 (Draft, Core tag `v1.0.0-preview`; 0006/0007 not yet tagged) |
| Package status | Early implementation, tag `v0.1.0` |
| Own test suite | Passing (`vendor/bin/phpunit`) |
| Shared conformance suite | v0.1.0 (Core `tests/conformance/fixtures`, untagged): **33 of 33 fixtures pass**, plus the suite-integrity check. No known differences (`tests/Conformance/conformance-known-differences.json` is empty). Covers narrow slices of validation, workflow sequencing, Business Function results, authorization and lifecycle enablement only |
| Conformance CI | Prepared (`.github/workflows/conformance.yml`, manual trigger, pinned to `conformance-v0.1.0`). **Not active** until the Core tag exists |
| Parity with the Node.js runtime | **Not claimed.** Both runtimes produce identical normalized outcomes for the 33 fixtures. Areas without fixtures (entities, events, serialization, error codes, execution context, tenancy) are unverified. See Core `docs/architecture/IMPLEMENTATION_CAPABILITY_MATRIX.md` |

Status vocabulary: Specified (Core spec exists) → Implemented → Tested (this repo) → Conformance verified (shared fixtures) → Released (tagged). See `docs/CONFORMANCE_TESTING.md`.

## Laravel Integration

The WBF Laravel package integrates seamlessly with Laravel's service container and auto-discovery:

- **Auto-discovery:** The `LaravelServiceProvider` is automatically discovered and registered by Laravel during bootstrap
- **Service container:** All WBF components (registries, workflow engine, validation framework, lifecycle manager) are bound to Laravel's container as singletons and injectable into your classes
- **Configuration:** Configuration is published to `config/business-framework.php` and managed through Laravel's config system
- **Artisan commands:** All WBF CLI commands are available through `php artisan`

### Using Components in Your Code

Inject WBF components into your classes via constructor injection:

```php
use WaysNX\BusinessFramework\Registry\WorkflowRegistry;
use WaysNX\BusinessFramework\Workflow\WorkflowEngine;
use WaysNX\BusinessFramework\Workflow\WorkflowContext;

class AuditController {
    public function __construct(
        private WorkflowRegistry $workflows,
        private WorkflowEngine $engine
    ) {}
    
    public function startAudit() {
        // Retrieve workflow definition from registry
        $workflow = $this->workflows->findById('audit-review');
        
        // Create execution context
        $context = new WorkflowContext(
            workflowId: 'audit-review',
            executionId: 'audit-' . uniqid(),
            entity: $audit,
            inputData: ['department' => $audit->department]
        );
        
        // Execute workflow
        $result = $this->engine->execute('audit-review', $context);
        
        if ($result->succeeded()) {
            // Handle success
        } else {
            // Handle failure
            foreach ($result->errors as $error) {
                logger()->error($error);
            }
        }
    }
}
```

### Service Provider Binding

The auto-discovered `ServiceProvider\LaravelServiceProvider` registers the WBF components. `BusinessFrameworkServiceProvider` is documentation of the bindings only, not a Laravel service provider:

```php
// All components are bound as singletons:
$this->app->singleton(WorkflowRegistry::class, ...);
$this->app->singleton(WorkflowEngine::class, ...);
$this->app->singleton(ValidationFramework::class, ...);
// ... and others
```

This means:
- All components are available via Laravel's container
- You can inject them into controllers, models, jobs, listeners, etc.
- They are singleton instances (one per request lifecycle)

## Technology-Neutral Design

WBF is designed so its core business concepts can be implemented across different technology stacks. The fundamental concepts (Module, Entity, Business Function, Validation, Workflow) are technology-agnostic.

Implementations:

- **Laravel**: this package (PHP 8.3+, Laravel 13+)
- **Node.js / TypeScript**: [github.com/waysnx/business-framework-node](https://github.com/waysnx/business-framework-node)

Both aim to produce equivalent business behavior. Equivalence is established only where both pass the shared conformance fixtures (see "WBF Compatibility Status"). It is not assumed elsewhere.

## For AI Agents and Automation

WBF is designed to enable machine readability and programmatic inspection of business structure. The explicit, unambiguous concepts make it suitable for tooling and automation:

### Definition vs Runtime Distinction

WBF clearly separates metadata from execution:

- **Definition classes** (metadata): `ModuleDefinition`, `EntityDefinition`, `BusinessFunctionDefinition`, `ValidationDefinition`, `WorkflowDefinition`
  - Immutable value objects containing specification and metadata
  - Registered in discoverable registries
  - Suitable for inspection and analysis
  
- **Runtime/Execution classes** (behavior): `WorkflowEngine`, `BusinessFunctionRuntime`
  - Execute business process definitions
  - Manage execution state and lifecycle
  - Invoke business logic

- **Validation infrastructure:** `ValidationFramework`
  - Provides validation structures and registration mechanisms
  - Applications evaluate registered validation definitions
  - Organizes validation issues and results where applicable

This separation enables:
- Schema extraction and analysis
- Automated workflow generation (future capability)
- AI-driven development assistance (future capability)
- Business process visualization (future capability)
- Enterprise governance tools (future capability)

### Inspectable Metadata

Each concept provides machine-readable metadata:

- **Module:** id, name, displayName, namespace, version, dependencies, enabled, tags
- **Entity:** id, name, displayName, className, namespace, version, tags
- **Business Function:** id, name, displayName, moduleId, category, version, inputDefinitions, outputDefinitions, supportedEntityTypes
- **Validation:** id, name, displayName, moduleId, scope, severity, rules
- **Workflow:** id, name, displayName, moduleId, steps, entryFunction, exitFunction, triggerType, triggerEvent

Applications can query registries to discover structure:

```php
$allWorkflows = $registry->all();
$hrWorkflows = $registry->findByModule('hr');
$eventTriggeredWorkflows = $registry->findByTrigger('event');
```

This enables automated analysis, documentation generation, and future AI capabilities.

## System Requirements

- **PHP 8.3 or higher** — For syntax features (attributes, typed properties, etc.)
- **Laravel 13** — For service provider, auto-discovery, and Artisan integration
- **Ramsey UUID** — For built-in UUID generation

## File Structure

The WBF Laravel package structure:

```
.
├── src/
│   ├── Registry/              # Central registries for artifact lookup
│   ├── Workflow/              # Workflow engine and execution
│   ├── Validation/            # Validation framework
│   ├── Runtime/               # Runtime execution components
│   ├── Console/               # Artisan CLI commands and generators
│   ├── ServiceProvider/       # LaravelServiceProvider (auto-discovered) + binding documentation
│   ├── Authorization/         # AuthorizationDecision (fail-closed authorization)
│   ├── Models/                # Meta-model artifact classes (BaseModel is not an entity base)
│   ├── Core/, Types/          # Framework-independent abstracts and interfaces
│   ├── Lifecycle/             # Lifecycle event management
│   ├── Contracts/             # Interfaces and contracts
│   ├── Exceptions/            # Exception types
│   └── ...
├── config/
│   └── business-framework.php # Package configuration
├── tests/
│   └── ...                    # Test suite
├── composer.json              # Package metadata
├── composer.lock              # Dependency lock file
├── phpunit.xml                # Test configuration
├── README.md                  # This file
├── LICENSE                    # Apache 2.0 license
├── NOTICE                     # Attribution notice
└── .gitignore                 # Git ignore rules
```

## Documentation

For comprehensive documentation on the WaysNX Business Framework architecture, design patterns, specifications, and multi-technology implementation guidance, visit the main repository:

**[WaysNX Business Framework](https://github.com/waysnx/waysnx-business-framework)**

That repository contains:
- Full architecture documentation
- Framework specifications and design documents
- Architectural Decision Records (ADRs)
- Multi-technology implementation guidance
- Broader ecosystem information
- Contributing guidelines

## Contributing

Contributions are welcome. Please refer to the contribution guidelines in the main WaysNX Business Framework repository:

**[WaysNX Business Framework - Contributing](https://github.com/waysnx/waysnx-business-framework/blob/main/CONTRIBUTING.md)**

## License

Apache License 2.0

See the `LICENSE` file for full license text.

---

**Built with WaysNX Business Framework** — Enterprise Architecture for Modern Applications
