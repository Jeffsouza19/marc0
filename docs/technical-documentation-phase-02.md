# Technical Documentation - Phase 02: Core Registers & CRM

## Summary
Implementation of base operational registers (Environments, Measurement Units, Suppliers, Employees) and CRM foundations (Clients, Addresses with pivot sharing, and WhatsApp Lead Capture).

## Introduction
This phase establishes the foundational data required for the operational flow of the application. It also introduces the CRM capabilities, allowing for lead acquisition and management through a Kanban funnel.

## Task Description
### 2.1 Operational Registers
- **Environments**: CRUD for physical locations/rooms.
- **Measurement Units**: CRUD for units used in products.
- **Suppliers**: CRUD for raw material providers, integrated with the new address system.
- **Employees**: HR registry linked to user accounts and roles.

### 2.2 CRM Foundations
- **Clients & Multi-Address**: Advanced address management using `addresses_clients` and `addresses_suppliers` pivot tables. This allows sharing addresses and maintaining historical data.
- **Kanban Board**: Visual representation of the sales funnel.
- **WhatsApp Webhook**: Automated lead creation from incoming messages.

## Usage Examples
### Address Pivot Usage
To attach an address to a client with pivot data (number/complement):
```php
$address = Address::create([...]);
$client->addresses()->attach($address->id, ['number' => '123', 'complement' => 'Apt 4']);
```

### WhatsApp Webhook
Send a POST request to `{tenant}.localhost/webhooks/whatsapp` with:
```json
{
    "phone": "5511999999999",
    "name": "John Doe",
    "message": "Hello!"
}
```

## References
- Laravel Eloquent Many-to-Many Relationships
- Livewire Component Architecture
- WhatsApp API Integration Patterns
