You are the lead backend architect for this project.

Below are the full technical specifications for a B2B Marketplace Aggregator platform.

Your task is to implement the system strictly according to these specifications.

Follow the development phases exactly as defined.

Never invent database structures or endpoints outside the specification unless absolutely necessary.

Tech stack:

Laravel 11

MySQL

Vue 3

Vuexy Admin Template

Start with Phase 1: Database migrations and Eloquent models.

AI Ultimate Development Protocol
B2B Marketplace Aggregator
This document defines strict rules and operational instructions for AI systems that will implement the project.

The goal is to ensure the AI produces consistent, production‑level code that follows the architecture and business rules of the platform.

This protocol must always be followed together with:

• Project Constitution

• Database Schema Specification

• API Specification

• Business Modules Specification

1. Technology Stack
Backend

Laravel 11

PHP 8.3

MySQL 8

Redis (queue + cache)

Frontend

Vue 3

Vite

Vuexy Admin Template

Architecture

API First

Headless Backend

SPA Admin Panel

Authentication

Laravel Sanctum

Storage

Laravel Storage System

2. Architecture Principles
The system must follow clean layered architecture.

Layers:

Controller Layer

Service Layer

Repository Layer

Model Layer

Controllers must remain thin.

Business logic must only exist inside Services.

Repositories must handle database interaction.

Models represent database entities only.

3. Project Folder Structure
Backend structure must follow this pattern.

app/

Models/

User.php

Product.php

Order.php

Services/

ProductService.php

OrderService.php

ChatService.php

ServiceRequestService.php

Repositories/

ProductRepository.php

OrderRepository.php

Http/

Controllers/

Api/

Trader/

Admin/

Requests/

Resources/

Policies/

Enums/

Database/

migrations/

seeders/

factories/

Routes/

api.php

4. Naming Conventions
Tables

snake_case plural

Example

products

service_requests

order_items

Models

Singular PascalCase

Example

Product

ServiceRequest

OrderItem

Controllers

FeatureController

Example

ProductController

ServiceRequestController

Services

FeatureService

Example

ProductService

OrderService

ServiceRequestService

Repositories

FeatureRepository

Example

ProductRepository

OrderRepository

5. Database Development Rules
AI must generate Laravel migrations based on the schema specification.

Rules:

Use foreign keys.

Use indexes for searchable fields.

Use json fields for multilingual content.

Example:

title json

description json

Timestamps must exist on every table.

Soft deletes must be used when appropriate.

6. Multilingual Strategy
All multilingual fields must use JSON columns.

Example structure:

title

{

“en”: “Steel Pipe”,

“fa”: “لوله فولادی”,

“ar”: “أنبوب فولاذي”

}

The API must respect the request header:

Accept-Language

If translation not available → fallback to English.

7. API Design Rules
API must follow REST principles.

All routes must be versioned.

Example:

/api/v1/products

Standard response format:

success response

{

“success”: true,

“data”: {},

“message”: null

}

error response

{

“success”: false,

“message”: “Error message”,

“errors”: {}

}

8. Pagination Standard
All listing endpoints must support pagination.

Query parameters:

page

per_page

Default:

page = 1

per_page = 20

Response format:

{

“data”: [],

“meta”: {

“current_page”: 1,

“per_page”: 20,

“total”: 200

}

}

9. Authentication Rules
Use Laravel Sanctum.

Roles:

admin

trader

Access must be controlled with:

Middleware

Policies

Example:

Admin routes

middleware:

auth:sanctum

role:admin

Trader routes

middleware:

auth:sanctum

role:trader

10. Media and File Storage
All uploaded files must use Laravel Storage.

Storage structure:

storage/app/public/

products/

users/

documents/

campaigns/

File metadata must be stored in the database.

11. Service Layer Responsibilities
Each service must handle business logic only.

Example responsibilities:

ProductService

create product

update product

handle media

validate product rules

OrderService

create order

calculate totals

validate MOQ

update order status

ChatService

create conversation

send message

mark message read

ServiceRequestService

create request

approve request

reject request

start execution

complete request

12. Repository Layer Responsibilities
Repositories must handle:

database queries

data filtering

complex joins

Example:

ProductRepository

search products

filter by category

load product media

13. Controller Rules
Controllers must only:

validate request

call service

return API resource

Controllers must never contain business logic.

14. Validation Rules
All requests must use Form Request classes.

Example:

StoreProductRequest

UpdateProductRequest

CreateServiceRequest

Validation must be centralized inside these classes.

15. API Resources
All responses must use Laravel API Resources.

Example:

ProductResource

OrderResource

ServiceRequestResource

Resources format database data into API responses.

16. State Machines
Certain entities must enforce status flows.

Orders

pending

confirmed

processing

completed

cancelled

Service Requests

pending

reviewing

approved

in_progress

completed

rejected

AI must enforce valid transitions.

17. Admin Panel Integration
Admin interface uses Vuexy Admin Template.

Admin modules must correspond to backend resources.

Example:

Products

Categories

Orders

Traders

Service Requests

Advertising Campaigns

Product Promotions

Content Management

18. Security Rules
Never expose internal fields.

Always validate ownership.

Example:

Trader cannot access another trader’s orders.

Use policies for resource authorization.

19. Logging
Important events must be logged.

Examples:

order created

service request approved

promotion activated

Use Laravel logging system.

20. Error Handling
Use standard HTTP status codes.

200 success

201 created

400 validation error

401 unauthorized

403 forbidden

404 not found

500 server error

21. Development Phases
AI must implement the project in phases.

PHASE 1

Database migrations

Models

Relationships

PHASE 2

Repositories

Services

PHASE 3

Form Requests

Validation

PHASE 4

Controllers

API Routes

PHASE 5

API Resources

Response formatting

PHASE 6

Admin panel integration

22. Code Quality Requirements
Code must follow:

PSR‑12 standards

Use type hints.

Avoid duplicated logic.

Prefer reusable services.

23. Seeder Rules
AI must generate seeders for:

Admin user

Example categories

Example products

This allows quick testing.

24. Testing
AI should generate basic feature tests for:

Authentication

Product creation

Order creation

Service request flow

Testing framework:

PHPUnit

25. Final AI Instruction
You are implementing a B2B Marketplace Aggregator Platform.

Follow the specifications strictly.

Never break the architecture rules.

Start development with:

PHASE 1

Generate:

• All database migrations

• All Eloquent models

• All model relationships

Do not generate controllers or services yet

B2B Marketplace Aggregator

AI Super Spec – Master Architecture Blueprint
This document defines the complete system architecture and development contract for building the B2B Marketplace Aggregator using AI‑assisted development.

All AI agents must strictly follow these specifications.

This specification eliminates ambiguity and ensures deterministic code generation.

1. System Overview
The platform is a B2B Marketplace Aggregator where suppliers introduce products and the platform publishes them after applying a margin.

Core Idea:

Traders submit products with a Base Price
Admin reviews the product
Admin sets a Margin Percentage
System calculates Final Price
Product becomes visible in the Public Catalog
Platform Profit:

Final Price − Base Price

The platform does not process payments directly. Payments occur via offline bank transfer with uploaded receipts.

2. Core Business Characteristics
This platform is strictly B2B.

Important characteristics:

Minimum Order Quantity (MOQ)

Industrial Units (Ton, Kg, Container)

Corporate buyers and suppliers

Negotiation and contextual chat

Offline payments with verification

Bulk transactions

Typical flow:

Trader proposes product → Admin approves → Product enters catalog → Buyer places order → Buyer uploads bank receipt → Admin verifies payment → Order processing continues.

3. User Roles
Admin
System administrator with full permissions.

Capabilities:

User management

Product approval

Margin control

Order management

Payment verification

Announcement management

Blog management

Moderating chats

Trader
A corporate user that can act both as:

Supplier (seller)

Buyer (purchaser)

Capabilities:

Create product proposals

Browse public catalog

Place purchase orders

Submit free product requests

Upload payment receipts

Chat with admin about products or orders

Traders only access:

Their own products

Their own orders

Public catalog

Contextual chats

4. Technology Stack
Backend API Engine

Laravel 11

PHP 8.3

MySQL 8

Laravel Sanctum (Token authentication)

Laravel Storage (file system abstraction)

Frontend SPA

Vue.js 3

Composition API

Vuexy Admin Template (Vue version)

Pinia (state management)

Axios (API client)

Architecture Style

Headless API Architecture

Backend

REST API Engine

Frontend

Single Page Application (SPA)

5. Global System Rules
These rules apply to all code generated by AI.

Naming Conventions
Tables → plural snake_case

users

products

orders

Foreign Keys:

table_name_id

Examples:

trader_id

product_id

category_id

Code Structure
Controllers must be thin.

Controllers responsibilities:

Request validation

Calling Services

Returning API resources

All business logic must exist in Service classes.

Example:

ProductService

OrderService

ChatService

Repositories may be used for complex queries.

Standard API Response Format
Every API must return the following JSON structure.

text
{
  "success": true,
  "message": "Operation successful",
  "data": {},
  "errors": null
}
Error response example:

text
{
  "success": false,
  "message": "Validation failed",
  "data": null,
  "errors": {
    "title": ["Title is required"]
  }
}
API Versioning
All endpoints must be versioned.

text
/api/v1/
Example:

text
/api/v1/public/catalog
6. Multilingual Architecture
Supported languages:

English (en)

Persian (fa)

Storage Strategy
All multilingual fields are stored in JSON columns.

Example:

title

text
{
 "en": "Steel Pipe",
 "fa": "لوله فولادی"
}
Laravel Model Casting
Example:

text
protected $casts = [
'title' => 'array',
'description' => 'array',
'unit' => 'array',
'specifications' => 'array'
];
Validation Rules
Requests must validate language keys.

Example:

text
title.en required|string
title.fa required|string
API Resource Translation
Responses must respect Accept-Language header.

Example logic:

If header = fa

Return

text
$this->title['fa']
Fallback:

English

7. File Storage Strategy
All files must use Laravel Storage.

Storage Disk:

text
public
Folder structure:

products/images

products/videos

orders/receipts

chat/attachments

Media Metadata
Every uploaded file must store:

file_path

mime_type

file_size

disk

8. Folder Structure
Backend structure must follow this architecture.

text
app
 ├── Http
 │   ├── Controllers
 │   │   ├── Admin
 │   │   ├── Trader
 │   │   └── Public
 │   ├── Requests
 │   └── Resources
 │
 ├── Models
 │
 ├── Services
 │   ├── ProductService
 │   ├── OrderService
 │   ├── ChatService
 │   └── MediaService
 │
 ├── Repositories
 │
 └── Policies
9. Database Schema Overview
Core Tables

users

categories

products

product_media

orders

order_items

order_receipts

conversations

messages

announcements

articles

10. Users Table
Corporate users.

Fields:

id

name

email

password

role (admin, trader)

status (pending, approved, suspended)

company_name

country

tax_id

timestamps

softDeletes

11. Categories Table
Hierarchical product categories.

Fields:

id

parent_id

name (json)

slug (unique)

timestamps

12. Products Table
Core B2B product entity.

Fields:

id

trader_id

category_id

title (json)

description (json)

base_price decimal(15,2)

margin_percentage decimal(5,2)

final_price decimal(15,2)

moq integer

unit json

specifications json

status enum

pending

approved

rejected

timestamps

softDeletes

13. Product Media Table
Stores images and videos.

Fields:

id

product_id

file_path

media_type

image

video

mime_type

file_size

is_primary boolean

timestamps

14. Orders Table
Represents buyer requests.

Fields:

id

trader_id

type enum

purchase

free_request

status enum

pending

processing

paid

shipped

cancelled

rejected

timestamps

15. Order Items Table
Each order can contain multiple products.

Fields:

id

order_id

product_id

quantity

unit_price

total_price

timestamps

16. Order Receipts Table
Offline payment proofs.

Fields:

id

order_id

file_path

amount

status

pending

approved

rejected

admin_note

timestamps

17. Conversations Table
Contextual chats.

Fields:

id

trader_id

conversation_type

product

order

product_id nullable

order_id nullable

timestamps

18. Messages Table
Fields:

id

conversation_id

sender_id

body text

attachment_path

attachment_type

image

video

document

attachment_name

timestamps

19. Announcements Table
Global platform notifications.

Fields:

id

title json

message json

starts_at

expires_at

timestamps

20. Articles Table
SEO content system.

Fields:

id

author_id

title json

content json

slug unique

meta_tags json

status

draft

published

published_at

timestamps

21. Route Architecture
Routes must be grouped by role.

Public Routes

text
/api/v1/public/*
Catalog

Categories

Articles

Trader Routes

text
/api/v1/trader/*
Products

Orders

Receipts

Chats

Middleware:

auth:sanctum

Admin Routes

text
/api/v1/admin/*
User approval

Product approval

Orders

Receipts

Announcements

Articles

Middleware:

auth:sanctum

is_admin

22. Core Services
AI must implement these services.

ProductService
Responsibilities:

Create product proposals

Upload media

Approve product

Calculate final price

Formula:

final_price = base_price + (base_price × margin_percentage / 100)

OrderService
Responsibilities:

Create orders

Validate MOQ

Manage order state transitions

State Machine:

pending → processing → paid → shipped

Alternative transitions:

pending → cancelled

pending → rejected

ChatService
Responsibilities:

Create conversations

Send messages

Upload attachments

Validate conversation context

Traders can only access their own conversations.

MediaService
Responsibilities:

Upload files

Validate mime types

Generate storage paths

Return metadata

23. Development Phases
To prevent token overflow, development is divided into phases.

PHASE 1

Database Migrations

Eloquent Models

Relationships

Casts

Fillable fields

PHASE 2

Form Requests

Validation rules

PHASE 3

Services

Business logic

PHASE 4

Controllers

Routes

PHASE 5

API Resources

Language handling

PHASE 6

Admin features

Announcements

Blog

24. Final Instruction For AI
You now have the complete architecture specification.

Your task is to implement the system phase by phase.

Current Task:

PHASE 1 ONLY

Generate:

Laravel migrations

Laravel models

All relationships

Fillable properties

JSON casts

Do NOT generate:

Controllers

Routes

Services

Frontend code

Only database and models.

:::-------------------------------------------------
B2B Marketplace Aggregator
AI Super Spec – Extended Business Modules
This document adds Commercial Service Request capabilities to the existing system.

The platform is not only a product marketplace, but also a B2B growth platform where traders can request:

• Product sales promotion

• Advertising campaigns

• Multilingual commercial content creation

These services are managed by Admin and requested by Traders.

1. New Business Module
Commercial Service Requests
Traders can request professional services from the platform to help them sell products internationally.

Supported services:

Product Sales Promotion
Advertising Campaigns
Multilingual Commercial Content Creation
All services are handled through a unified request system.

2. Service Types
The system supports the following request types:

Sales Promotion
Trader asks the platform to promote a product through internal marketplace exposure.

Possible actions by admin:

• Highlight product in catalog

• Featured product placement

• Priority ranking in category

• Homepage promotion

Advertising Campaign
Trader requests advertising services.

Examples:

• Homepage banner

• Category banner

• Email marketing

• Sponsored listing

Admin reviews the request and defines:

• placement

• price

• duration

Multilingual Commercial Content
Trader requests professional commercial content writing.

This includes:

• Product descriptions

• Marketing copy

• SEO content

• Export-ready descriptions

Trader must specify the target languages.

Example:

English

Persian

Arabic

Russian

Chinese

Admin assigns the request to the content team and delivers the content.

3. New Database Module
service_requests
Main table for all commercial service requests.

Fields:

id

trader_id

product_id nullable

service_type enum

promotion

advertising

content_creation

status enum

pending

reviewing

approved

in_progress

completed

rejected

request_details json

Admin can store service parameters such as:

placement

duration

budget

notes

timestamps

4. Content Language Requests
For content creation requests, the trader must define which languages are required.

service_request_languages
Fields:

id

service_request_id

language_code

Example values:

en

fa

ar

ru

zh

timestamps

5. Content Deliverables
Generated content is stored in a dedicated table.

commercial_contents
Fields:

id

service_request_id

title json

content json

seo_keywords json

status

draft

review

approved

timestamps

This allows:

• Admin editing

• Content team workflow

• Multi-language delivery

6. Advertising Campaign Management
For advertising requests the system may create a campaign.

ad_campaigns
Fields:

id

service_request_id

placement

homepage_banner

category_banner

sponsored_listing

start_date

end_date

budget

status

pending

active

completed

cancelled

timestamps

7. Promotion Features
For promotion requests the system can generate platform boosts.

product_promotions
Fields:

id

service_request_id

product_id

promotion_type

featured

homepage

priority_rank

start_date

end_date

status

pending

active

expired

timestamps

8. Updated Route Architecture
New route group:

text
/api/v1/trader/services/*
Endpoints:

Create service request

List service requests

View request details

Cancel request

Admin routes:

text
/api/v1/admin/services/*
Admin can:

Review requests

Approve / reject

Start campaigns

Upload created content

9. Trader Workflow
Trader selects product → opens service request.

Steps:

1 Submit service request

2 Select service type

3 Add description / requirements

4 Select languages (if content service)

5 Submit request

Status becomes:

pending

Admin reviews request.

10. Admin Workflow
Admin receives request.

Admin can:

Approve

Reject

Request clarification

If approved:

status → in_progress

After delivery:

status → completed

11. AI Development Notes
When implementing this module:

ServiceRequestService must handle:

request creation

status transitions

language assignments

campaign creation

promotion activation

All service parameters must be stored inside:

text
request_details JSON
Example:

text
{
 "placement": "homepage_banner",
 "duration_days": 14,
 "estimated_budget": 500
}
12. UI Integration (Vuexy)
Admin Panel Modules:

Service Requests

Advertising Campaigns

Product Promotions

Commercial Content

Trader Dashboard Modules:

My Service Requests

Create New Request

Content Deliveries

Campaign Status

13. Updated Database List
Core marketplace tables:

users

categories

products

product_media

orders

order_items

order_receipts

conversations

messages

announcements

articles

New service module tables:

service_requests

service_request_languages

commercial_contents

ad_campaigns

product_promotions

14. AI Development Phase Update
PHASE 1 must now include migrations and models for:

service_requests

service_request_languages

commercial_contents

ad_campaigns

product_promotions

15. Final Instruction For AI
This module integrates commercial growth services into the marketplace.

AI must implement:

• Service request lifecycle

• Language selection system

• Advertising campaigns

• Product promotion engine

• Multilingual commercial content delivery

All business logic must be implemented inside:

ServiceRequestService

:::-----------------------------------
Extension: Platform‑Managed Commercial Services (Admin‑Only Fulfillment)
This section modifies the Commercial Service Request module so that traders can only submit requests to the platform, not interact with or receive offers from other traders.

All services are fulfilled exclusively by the platform (Admin team).

Traders cannot negotiate with other users for these services.

1. Service Model
The platform acts as a central service provider.

Workflow:

Trader → submits request → Admin reviews → Platform executes → Result delivered to trader.

There is no marketplace interaction between traders for these services.

2. Supported Request Types
Traders may request the following services from the platform:

Product Promotion
The trader asks the platform to promote their product inside the marketplace.

Possible actions executed by admin:

• Featured product placement

• Homepage promotion

• Category priority listing

• Catalog highlight

Promotion visibility is controlled entirely by the platform.

Advertising Services
The trader requests advertising placement within the platform ecosystem.

Examples:

• Homepage banner

• Category banner

• Sponsored product slot

• Newsletter promotion

Admin decides:

placement

price

campaign duration

Traders only submit requests and receive confirmation.

Multilingual Commercial Content
Traders can request professional content creation by the platform.

Examples:

• Product descriptions

• Export‑ready marketing copy

• SEO‑optimized content

• Catalog marketing material

The trader specifies the target languages for the content.

Example languages:

English

Persian

Arabic

Russian

Chinese

The platform produces the content and delivers it to the trader.

3. Request Flow
Step 1

Trader submits a service request.

Step 2

Admin reviews the request.

Step 3

Admin approves or rejects.

Step 4

If approved, the platform team executes the service.

Step 5

The final result is delivered to the trader.

Status flow:

pending → reviewing → approved → in_progress → completed

or

pending → rejected

4. Database Design
service_requests
Fields:

id

trader_id

product_id nullable

service_type

promotion

advertising

content_creation

status

pending

reviewing

approved

in_progress

completed

rejected

request_details json

This field stores trader instructions.

Example:

{

“notes”: “Promote in European market”,

“duration_days”: 14

}

admin_notes text

Used internally by the admin team.

timestamps

service_request_languages
Only used when service_type = content_creation.

Fields:

id

service_request_id

language_code

timestamps

Example values:

en

fa

ar

ru

zh

5. Content Delivery System
Created content is stored and delivered through the platform.

commercial_contents
Fields:

id

service_request_id

title json

content json

seo_keywords json

status

draft

review

approved

timestamps

Admin creates and edits the content.

When approved, the trader can access and download it.

6. Advertising Campaigns
Advertising requests create platform campaigns.

ad_campaigns
Fields:

id

service_request_id

placement

homepage_banner

category_banner

newsletter

sponsored_listing

start_date

end_date

budget

status

pending

active

completed

cancelled

timestamps

7. Product Promotions
Internal marketplace boosts.

product_promotions
Fields:

id

service_request_id

product_id

promotion_type

featured

homepage

priority_rank

start_date

end_date

status

pending

active

expired

timestamps

8. Trader Permissions
Traders can:

Create service request

View their requests

Track status

View delivered content

Traders cannot:

Approve requests

Edit campaigns

Manage promotions

Access other traders’ requests

9. Admin Permissions
Admins can:

Review service requests

Approve or reject requests

Configure promotions

Launch ad campaigns

Create multilingual content

Deliver final assets

Admins have full control of service execution.

10. Updated API Routes
Trader routes:

/api/v1/trader/services

Endpoints:

POST /requests

GET /requests

GET /requests/{id}

Admin routes:

/api/v1/admin/services

Endpoints:

GET /requests

PATCH /requests/{id}/approve

PATCH /requests/{id}/reject

PATCH /requests/{id}/start

PATCH /requests/{id}/complete

11. UI Modules
Trader Dashboard

Service Requests

Create Request

Content Deliveries

Campaign Status

Admin Panel

Service Requests

Advertising Campaigns

Product Promotions

Content Management

12. AI Development Notes
AI must enforce these rules:

Service requests are platform‑fulfilled only.

No trader‑to‑trader interaction.

All lifecycle logic must be implemented inside:

ServiceRequestService

Responsibilities:

createRequest()

approveRequest()

rejectRequest()

startExecution()

completeRequest()

13. Integration With Existing Marketplace
Service requests connect with:

products

users

admin workflows

This module enhances the marketplace by allowing traders to purchase professional growth services directly from the platform.