# ProjectMilestone

## Project Report

**Project title:** ProjectMilestone  
**Project type:** Web-based project and milestone management system  
**Academic year:** 2026–27  
**Institution:** [Institution name]  
**Department:** [Department name]  
**Submitted by:** [Student name]  
**Enrollment / roll number:** [Enrollment number]  
**Project guide:** [Guide name]

> Replace the bracketed fields with the student's and institution's details before submission.

## Abstract

ProjectMilestone is a web application for recording projects and tracking their milestones. It provides forms to create and update projects and milestones, lists the stored records, and offers a dashboard for reviewing milestone status, progress, and approaching or overdue due dates. The application is built with Laravel 12 and PHP 8.2 or later. Its database schema uses a one-to-many relationship: each project can contain multiple milestones, and deleting a project deletes its milestones.

This report describes the implemented application, its data model, user workflows, setup process, and the tests currently present in the source tree. It does not claim features that are not implemented, such as user sign-in, role management, notifications, or reports export.

## Table of Contents

1. [Introduction](#1-introduction)
2. [Objectives and Scope](#2-objectives-and-scope)
3. [System Requirements and Technology](#3-system-requirements-and-technology)
4. [System Design](#4-system-design)
5. [Database Design](#5-database-design)
6. [Application Modules](#6-application-modules)
7. [User Guide](#7-user-guide)
8. [Installation and Operation](#8-installation-and-operation)
9. [Testing](#9-testing)
10. [Limitations and Future Enhancements](#10-limitations-and-future-enhancements)
11. [Conclusion](#11-conclusion)
12. [References](#12-references)

## 1. Introduction

### 1.1 Background

Projects are commonly divided into smaller deliverables with their own dates and completion states. ProjectMilestone provides a browser-based place to maintain project details and their associated milestones, so a user can review progress and identify deadlines needing attention.

### 1.2 Problem Statement

When project information and target dates are recorded separately, it can be difficult to see which milestones belong to a project, what work is complete, and which deadlines are approaching. The application addresses this by keeping project and milestone records together and presenting milestone status and deadline risk on a dashboard.

### 1.3 Proposed Solution

The application uses a Laravel MVC structure. Browser requests are routed to project or milestone controllers, which validate input and use Eloquent models to read or write database records. Blade templates render the lists, forms, and dashboard.

## 2. Objectives and Scope

### 2.1 Objectives

- Create, view, update, and delete project records.
- Create, view, update, and delete milestones associated with projects.
- Record dates, status, descriptions, and percentage progress.
- Show milestone counts by status on the dashboard.
- Search milestones by title and filter them by status.
- Highlight milestones that are overdue or due within three days.

### 2.2 Scope

The current application covers basic project and milestone tracking in a single web interface. Project and milestone data is persisted in the configured database. The default configuration uses SQLite.

The current routes do not implement authentication or authorization. The app is therefore documented as a basic local or controlled-environment application, not as a multi-user system with account-level access control.

## 3. System Requirements and Technology

### 3.1 Software Requirements

| Component | Requirement / implementation |
|---|---|
| Server-side language | PHP 8.2 or later |
| Framework | Laravel 12 |
| Database | SQLite by default; MySQL, MariaDB, PostgreSQL, and SQL Server connections are configured in Laravel |
| Browser UI | Laravel Blade templates and Bootstrap 5.3.3 loaded from jsDelivr |
| Front-end tooling | Vite 6, Laravel Vite plugin, Tailwind CSS Vite plugin |
| Dependency managers | Composer and npm |
| Local development server | Laravel Artisan development server |

### 3.2 Main User Roles

The current application has no configured login or role system. Any user who can reach the application can use the available project and milestone pages. "User" in this report refers to an operator of the application, not an authenticated account.

## 4. System Design

### 4.1 Architecture

```text
Browser
  |
  | HTTP request
  v
Laravel web routes (routes/web.php)
  |
  +--> ProjectController / MilestoneController
  |       |
  |       +--> Request validation
  |       +--> Project / Milestone Eloquent models
  |                    |
  |                    v
  |                Database
  |
  +--> Blade views (resources/views)
          |
          v
      HTML response
```

### 4.2 Request Flow

1. The browser requests the dashboard, project pages, or milestone pages.
2. `routes/web.php` maps the request to a controller action. Laravel resource routes provide the standard create, read, update, and delete endpoints for projects and milestones.
3. The controller reads or updates records through Eloquent. Create and update actions validate submitted fields.
4. The controller returns a Blade view or redirects to the appropriate list page with a success message.
5. The shared layout renders success and validation messages.

### 4.3 Route Summary

| Route pattern | Purpose |
|---|---|
| `GET /` | Dashboard and milestone list |
| `/projects` | Project list and resource operations |
| `/milestones` | Milestone list and resource operations |

Laravel's resource declarations register the standard index, create, store, show, edit, update, and destroy URLs. The project and milestone controllers implement index, create, store, edit, update, and destroy, but do not implement `show`; the generated show URLs are therefore not usable. The dashboard is the milestone index and accepts optional `search` and `status` query parameters.

## 5. Database Design

### 5.1 Entity Relationship

```mermaid
erDiagram
    PROJECTS ||--o{ MILESTONES : contains
    PROJECTS {
        bigint id PK
        string name
        text description
        date start_date
        date end_date
        string status
        timestamp created_at
        timestamp updated_at
    }
    MILESTONES {
        bigint id PK
        bigint project_id FK
        string title
        text description
        date start_date
        date due_date
        string status
        integer progress
        timestamp created_at
        timestamp updated_at
    }
```

### 5.2 Tables

**projects**

| Field | Type / rule | Description |
|---|---|---|
| `id` | Auto-increment primary key | Project identifier |
| `name` | String, required, maximum 255 characters at validation | Project name |
| `description` | Nullable text | Optional project details |
| `start_date` | Date, required | Planned start date |
| `end_date` | Nullable date | Optional planned end date; cannot be before the start date on create/update |
| `status` | String, required by controller; defaults to `Active` in the schema | Project status; the form offers Active, Completed, and On Hold |
| `created_at`, `updated_at` | Timestamps | Laravel record timestamps |

**milestones**

| Field | Type / rule | Description |
|---|---|---|
| `id` | Auto-increment primary key | Milestone identifier |
| `project_id` | Foreign key to `projects.id`, required | Parent project; deleting the project cascades to its milestones |
| `title` | String, required, maximum 255 characters at validation | Milestone title |
| `description` | Nullable text | Optional milestone details |
| `start_date` | Date, required | Milestone start date |
| `due_date` | Date, required; must be on or after `start_date` | Target completion date |
| `status` | String, required by controller; defaults to `Pending` in the schema | Milestone status; form options are Pending, In Progress, and Completed |
| `progress` | Integer, required, from 0 to 100 | Completion percentage |
| `created_at`, `updated_at` | Timestamps | Laravel record timestamps |

### 5.3 Relationships

- A project has many milestones (`Project::milestones()`).
- A milestone belongs to one project (`Milestone::project()`).
- The milestone list eagerly loads its project relation so the dashboard can display the parent project name.

## 6. Application Modules

### 6.1 Dashboard and Milestone List

The dashboard is served at `/` and displays milestone totals for all records, Completed, In Progress, and Pending. It lists milestones with the associated project name, title, due date, status, progress, and actions.

Users can search milestone titles using a text query and filter by status. The Reset link returns to the unfiltered list. The list is ordered newest first.

Deadline labels are calculated when the page is rendered:

- Completed milestones are labelled Completed.
- A non-completed milestone with a due date before today is labelled Overdue.
- A non-completed milestone due today or within the following three days is labelled At Risk.
- Other non-completed milestones are labelled On Track.

### 6.2 Project Management

The Projects page lists projects newest-created first using Laravel's `latest()` query. Project forms capture name, optional description, start date, optional end date, and status. The controller checks that the end date is not before the start date.

The project list provides Edit and Delete actions. Deleting a project also deletes its milestones because of the database foreign-key cascade rule.

### 6.3 Milestone Management

Milestone forms associate each milestone with an existing project. They capture title, optional description, start date, due date, status, and progress. Validation requires a valid project, dates in the correct order, and progress from 0 through 100.

The milestone list provides Edit and Delete actions. Successful create, update, and delete operations redirect to the relevant list with a confirmation message.

### 6.4 User Interface

The shared Blade layout provides navigation to Dashboard, Projects, and Milestones. It also displays success messages and submitted-input validation errors. The interface uses Bootstrap styling and a sidebar layout.

## 7. User Guide

### 7.1 Create a Project

1. Open **Projects** from the navigation.
2. Select **Add Project**.
3. Enter a name and start date. Add a description and end date if needed, and choose a status.
4. Select **Save Project**.

### 7.2 Create a Milestone

1. Open **Milestones** or select **Add Milestone** from the dashboard.
2. Select the parent project.
3. Enter a title, start date, due date, status, and progress percentage. Add an optional description.
4. Select **Save Milestone**.

### 7.3 Find and Update Records

- On the dashboard, enter part of a milestone title, choose a status, then select **Filter**. Select **Reset** to clear the filters.
- Use **Edit** beside a project or milestone to update it.
- Use **Delete** to remove a record. The interface asks for confirmation before submitting a delete request.

## 8. Installation and Operation

### 8.1 Prerequisites

- PHP 8.2 or later with the required Laravel PHP extensions.
- Composer.
- Node.js and npm for compiling front-end assets.
- A database connection. SQLite is the default in the example environment.

### 8.2 Setup

Run these commands from the project directory. Create `.env` from `.env.example` only if `.env` does not already exist:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Open the local URL printed by `php artisan serve` in a browser. Configure the database in `.env` before running migrations if using a database other than the default SQLite configuration.

### 8.3 Optional Database Seeding

The current `DatabaseSeeder` creates a sample user record. It does not create sample projects or milestones. Run `php artisan db:seed` only if that sample user record is wanted.

### 8.4 Development Mode

Use `npm run dev` in a separate terminal when actively changing front-end assets. The Composer `dev` script also defines a combined development command for the web server, queue listener, log viewer, and Vite.

## 9. Testing

The project includes PHPUnit configuration and example unit and feature tests. The feature example checks that a request to `/` returns a successful response. The unit test is the Laravel example test.

Run the existing test suite with:

```powershell
php artisan test
```

These are starter/example tests, not comprehensive verification of project and milestone workflows. Dedicated tests for validation, CRUD operations, filtering, cascade deletion, and deadline labels should be added before treating those behaviours as fully regression-tested.

## 10. Limitations and Future Enhancements

### 10.1 Current Limitations

- No authentication, authorization, or user-to-project ownership is implemented.
- Project and milestone status fields are validated as required strings but are not restricted to an allowed set by the controllers or database.
- The lists load all matching records without pagination.
- Resource routes expose show URLs, but the project and milestone controllers do not implement show actions.
- The Vite build is configured, but the shared Blade layout does not currently include the Vite-generated assets.
- There are no automated feature tests for project or milestone CRUD, filtering, progress validation, or deadline-risk labels.
- There are no notifications, file attachments, export functions, or audit history.
- The default UI includes Bootstrap from a public CDN, so that stylesheet requires network access unless served locally.

### 10.2 Suggested Enhancements

- Add login and role-based permissions before deploying for multiple users.
- Restrict status values using explicit validation rules or database constraints.
- Add pagination and more filters for large datasets.
- Add feature tests for CRUD, validation, filtering, and cascade behaviour.
- Provide charts, downloadable reports, reminders, and activity history if required by the intended users.
- Bundle the UI dependencies locally if offline or restricted-network use is required.

## 11. Conclusion

ProjectMilestone provides a straightforward foundation for managing projects and their milestones. Its core functions include project and milestone CRUD, progress tracking, status filtering, and deadline-risk labels. The Laravel MVC structure and relational schema make the application easy to extend. Before broader or multi-user deployment, authentication, tighter status validation, and workflow-focused automated tests are recommended.

## 12. References

1. Laravel Documentation, https://laravel.com/docs (accessed 30 November 2026).
2. Bootstrap Documentation, https://getbootstrap.com/docs/5.3/ (accessed 30 November 2026).
3. Project source code: `routes/web.php`, `app/Http/Controllers/`, `app/Models/`, `database/migrations/`, and `resources/views/`.
