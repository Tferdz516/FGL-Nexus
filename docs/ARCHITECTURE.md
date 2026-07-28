# FGL Nexus Architecture

## Design Principles

The project follows a layered enterprise architecture.

Presentation Layer

Blade Components

↓

Controllers

↓

Actions

↓

Services

↓

DTOs

↓

Models

↓

Database

---

## Responsibilities

### Controllers

Receive requests.

Return responses.

No business logic.

---

### Actions

One action = one use case.

Examples:

LoginAction

CreateClientAction

AssignBerthAction

GenerateInvoiceAction

---

### Services

Contains business rules.

Reusable across modules.

---

### DTOs

Immutable data objects.

No logic.

Used to move validated data.

---

### Models

Database access only.

Relationships.

Scopes.

No business logic.

---

### Blade Components

Reusable UI only.

No business logic.

---

## Dependency Rule

Controllers

↓

Actions

↓

Services

↓

Models

Never reverse this flow.