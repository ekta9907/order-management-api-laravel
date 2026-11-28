# Design Decisions and Implementation Notes

## Design Choices

I used Laravel 11 with MySQL to develop the Order Management API.

I separated responsibilities using Form Request classes for input validation, Service classes for business logic, API Resources for consistent response formatting, and Policies for authorization.

Laravel Sanctum handles API authentication using bearer tokens, with separate admin and customer roles.

For order creation, I used database transactions and `lockForUpdate()` to prevent overselling when multiple customers attempt to purchase the same product simultaneously. Product prices are stored as snapshots in order items so historical orders remain accurate even if product prices change later.

Payment webhook requests are verified using HMAC-SHA256 signatures. Queued jobs handle order confirmation emails, while scheduled tasks handle cancellation of old pending orders.

## Improvements With More Time

With additional time, I would improve automated test coverage, add more detailed API documentation, implement structured logging and monitoring, and improve payment webhook failure handling.

I would also consider caching frequently accessed product listings and introducing more comprehensive integration tests for concurrent order processing.

## AI Tools Used

I used ChatGPT as a development assistant for understanding Laravel concepts, reviewing implementation approaches, troubleshooting errors, generating initial code examples, and preparing test scenarios.

I reviewed and adapted the generated code and worked through the implementation to understand the underlying logic. I can explain the design decisions and code used in the project.
