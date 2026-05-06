# Payment Gateways Test Task

> Unified Laravel payment integration module for multiple payment providers.

Laravel API module for working with multiple payment providers through a unified backend interface.

## Supported Providers

- **PayGateA**
- **PayGateB**

---

## Requirements

- **PHP 8.2+**
- **Composer**
- **SQLite**

---

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

In `.env` set:

```env
DB_CONNECTION=sqlite
```

---

## Run Project

```bash
php artisan serve
```

API will be available at:

```text
http://127.0.0.1:8000
```

---

## Create Payment

### PayGateA

```bash
curl -X POST http://127.0.0.1:8000/api/payments \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "paygate_a",
    "amount": "100.00",
    "currency": "USD",
    "order_id": "ORD-10001",
    "description": "Test payment"
  }'
```

Example response:

```json
{
  "data": {
    "id": 1,
    "provider": "paygate_a",
    "external_id": "a-123456",
    "status": "pending",
    "payment_url": "https://paygate-a.test/pay/a-123456"
  }
}
```

### PayGateB

```bash
curl -X POST http://127.0.0.1:8000/api/payments \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "paygate_b",
    "amount": "100.00",
    "currency": "USD",
    "order_id": "ORD-10002",
    "description": "Test payment B"
  }'
```

Example response:

```json
{
  "data": {
    "id": 2,
    "provider": "paygate_b",
    "external_id": "b-123456",
    "status": "pending",
    "payment_url": "https://paygate-b.test/checkout/b-123456"
  }
}
```

---

## Callback Examples

### PayGateA Callback

```bash
curl -X POST http://127.0.0.1:8000/api/callbacks/paygate-a \
  -H "Content-Type: application/json" \
  -d '{
    "payment_id": "a-123456",
    "merchant_order_id": "ORD-10001",
    "status": "paid"
  }'
```

### PayGateB Callback

```bash
curl -X POST http://127.0.0.1:8000/api/callbacks/paygate-b \
  -H "Content-Type: application/json" \
  -d '{
    "id": "b-123456",
    "order": "ORD-10002",
    "state": "success"
  }'
```

---

## Architecture

The payment module is located in:

```text
app/Payments
```

Main structure:

```text
app/Payments/
├── Contracts/
├── DTO/
├── Enums/
├── Mappers/
├── Providers/
├── Registry/
└── Services/
```

---

## Main Components

### PaymentProviderInterface

All payment providers implement the same contract:

```php
interface PaymentProviderInterface
{
    public function createPayment(CreatePaymentData $data): CreatedPaymentData;

    public function handleCallback(array $payload): PaymentCallbackData;
}
```

This allows the application to work with different payment providers through one common interface.

---

### Providers

Each provider is isolated in its own class:

- `PayGateAProvider`
- `PayGateBProvider`

Provider-specific logic, such as request payload format, response format and callback format, is kept inside provider classes.

---

### Mappers

External provider statuses are mapped to internal application statuses.

Internal statuses:

- `pending`
- `success`
- `failed`

PayGateA mapping:

| External Status | Internal Status |
|---|---|
| `new` | `pending` |
| `paid` | `success` |
| `rejected` | `failed` |

PayGateB mapping:

| External Status | Internal Status |
|---|---|
| `created` | `pending` |
| `success` | `success` |
| `error` | `failed` |

---

### DTOs

DTOs are used to transfer typed data between layers instead of passing raw arrays everywhere.

This improves:

- readability
- type safety
- IDE autocompletion
- maintainability

---

### Registry

`PaymentProviderRegistry` resolves the correct provider by provider name.

This keeps provider selection logic outside controllers and services.

---

## How to Add a New Provider

To add a new provider:

1. Create a new provider class implementing `PaymentProviderInterface`.
2. Create a status mapper if provider statuses differ from internal statuses.
3. Register the provider in `PaymentServiceProvider`.
4. Add request validation rules if callback payload has a custom format.

Example registration:

```php
'paygate_c' => $app->make(PayGateCProvider::class),
```

No changes are required in the main payment creation flow.

---

## Design Decisions

### Strategy Pattern

Each payment provider is implemented as a separate strategy behind `PaymentProviderInterface`.

This makes the module extendable and keeps provider-specific code isolated.

---

### Adapter Pattern

Each provider adapts its own external request and response formats to internal normalized DTOs.

The rest of the application does not need to know about provider-specific field names.

---

### Registry Pattern

The registry stores available providers and resolves them by provider key.

This avoids `if/else` or `match` logic in controllers.

---

### API Resources

API responses are returned through Laravel Resources.

This keeps response formatting outside controllers and prevents exposing unnecessary model fields.

---

### Enum for Payment Statuses

Payment statuses are implemented as PHP enums.

This avoids magic strings and makes the status flow type-safe.

---

## Notes

The external payment systems are mocked inside provider classes.

In a real production integration, fake provider methods could be replaced with HTTP clients without changing the rest of the application flow.
