# Architecture Notes

## Why services and repositories
- Controllers stay thin and delegate business logic to services.
- Repositories isolate Eloquent queries and make logic testable.
- The service layer centralizes ticket creation, status updates, and statistics.

## Role management
- spatie/laravel-permission is used for role checks and middleware.
- `manager` role gates access to the admin panel via `role` middleware.

## Validation
- All input is validated in FormRequest classes.
- Ticket creation includes E.164 phone validation and daily rate limit check.

## Ticket flow
- `TicketService` creates or updates the customer, creates the ticket, and stores attachments.
- Attachments are stored on the `public` disk and linked to tickets.

## Statistics
- Ticket counts use Eloquent scopes (`createdToday`, `createdThisWeek`, `createdThisMonth`).
- `TicketStatisticsService` aggregates counts for the API.

## UI choices
- The widget is a standalone Blade page designed for iframe embedding.
- Admin UI is Blade-only, with lightweight custom styles and no JS build step.
