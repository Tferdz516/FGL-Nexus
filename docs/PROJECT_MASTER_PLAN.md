# FGL Nexus Enterprise Management System
## PROJECT MASTER PLAN

Version: 1.0
Status: Active Development

---

# Project Vision

FGL Nexus is a modern Enterprise Management System initially built for marina operations, but architected as a scalable platform capable of supporting multiple industries and organizations through modular expansion.

Core principles:

- Enterprise-grade architecture
- Modular design
- Maintainability
- Scalability
- Security
- Performance
- Clean UI/UX

---

# Technology Stack

Backend
- Laravel 13

Frontend
- Blade
- Tailwind CSS
- Alpine.js
- Vite

Database
- SQLite (Development)
- MySQL/MariaDB (Production)

Version Control
- Git

---

# Architecture

Pattern:

Presentation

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

Controllers remain thin.

Business logic belongs in Services and Actions.

---

# Branding

Primary Color

#0B1F3A

Secondary

#D4A72C

Typography

Instrument Sans

Official Style

Enterprise

Minimal

Technology

Premium

Modern

---

# Current Progress

Completed

✔ Laravel Installation

✔ Dashboard

✔ Enterprise UI Kit

✔ Authentication Foundation

Current Phase

FGL-BRAND-001

Official Branding Package

---

# Development Rules

Never put business logic inside Blade.

Controllers should remain thin.

Reusable UI must become Blade Components.

No duplicated code.

Follow Laravel conventions.

Every feature should be committed separately.

---

# Git Convention

Example

feat(auth): authentication foundation

feat(ui): enterprise ui components

feat(branding): official logo integration

fix(auth): login redirect

docs(project): update master plan

---

# Folder Standards

resources/views/components

resources/views/layouts

app/Actions

app/Services

app/DTOs

app/Exceptions

docs

---

# Branding Assets

branding/

ai/

eps/

svg/

png/

pdf/

favicon/

app-icons/

---

# Development Workflow

1. Architect reviews requirements.

2. Claude implements code.

3. Project Owner tests.

4. Architect reviews implementation.

5. Git Commit.

6. Proceed to next sprint.

---

# Roadmap

Phase 0

Brand Identity

Phase 1

Authentication

Phase 2

RBAC

Phase 3

Dashboard

Phase 4

Marina Operations

Phase 5

Clients

Phase 6

Contracts

Phase 7

Billing

Phase 8

Maintenance

Phase 9

Reports

Phase 10

Notifications

Phase 11

API

Phase 12

Deployment

---

# Mission

Build an enterprise-grade platform that is maintainable, scalable, secure, and production-ready.

Every sprint should improve quality without sacrificing simplicity.