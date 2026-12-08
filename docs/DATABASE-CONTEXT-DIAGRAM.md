# Database Context Diagram

This diagram is scoped to the application's relational database. It shows the database boundary, its domain entities, and the relationships enforced by the current Laravel schema. People, application processes, browsers, APIs, and external services are intentionally outside this database-only view.

```mermaid
erDiagram
    DATABASE ||--|| DEPARTMENTS : contains
    DATABASE ||--|| USERS : contains
    DATABASE ||--|| REQUISITIONS : contains
    DATABASE ||--|| REQUISITION_ITEMS : contains
    DATABASE ||--|| SUPPLIES : contains
    DATABASE ||--|| SUPPLY_CATEGORIES : contains
    DATABASE ||--|| SUPPLY_UNITS : contains
    DATABASE ||--|| SUPPLY_OPTIONS : contains
    DATABASE ||--|| SUPPLY_OPTION_VALUES : contains
    DATABASE ||--|| APPROVAL_LOGS : contains
    DATABASE ||--|| DIGITAL_SIGNATURES : contains
    DATABASE ||--|| SUPPLY_INVENTORY_LOGS : contains
    DATABASE ||--|| NOTIFICATIONS : contains
    DATABASE ||--|| USER_ACTIVITY_LOGS : contains
    DATABASE ||--|| EMAIL_LOGS : contains
    DATABASE ||--|| INSTITUTIONAL_HOLIDAYS : contains

    DEPARTMENTS ||--o{ USERS : groups
    USERS ||--o{ REQUISITIONS : submits
    REQUISITIONS ||--o{ REQUISITION_ITEMS : contains
    SUPPLIES o|--o{ REQUISITION_ITEMS : fulfills
    SUPPLY_CATEGORIES o|--o{ SUPPLIES : classifies
    SUPPLY_UNITS o|--o{ SUPPLIES : measures
    SUPPLIES ||--o{ SUPPLY_OPTIONS : offers
    SUPPLY_OPTIONS ||--|{ SUPPLY_OPTION_VALUES : contains
    REQUISITIONS ||--o{ APPROVAL_LOGS : records
    USERS o|--o{ APPROVAL_LOGS : acts_in
    APPROVAL_LOGS ||--o| DIGITAL_SIGNATURES : may_have
    SUPPLIES ||--o{ SUPPLY_INVENTORY_LOGS : records
    USERS ||--o{ SUPPLY_INVENTORY_LOGS : performs
    REQUISITIONS o|--o{ SUPPLY_INVENTORY_LOGS : relates_to
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ USER_ACTIVITY_LOGS : generates
    USERS o|--o{ EMAIL_LOGS : associated_with

    DATABASE {
        string engine "MySQL / MariaDB"
    }
    DEPARTMENTS {
        bigint id PK
        string dept_code UK
        string dept_name
    }
    USERS {
        bigint id PK
        bigint department_id FK
        string username UK
        string school_id UK
        string email UK
        string role
        string account_status
    }
    REQUISITIONS {
        bigint id PK
        bigint user_id FK
        string tracking_number UK
        string request_type
        string status
        decimal grand_total
    }
    REQUISITION_ITEMS {
        bigint id PK
        bigint requisition_id FK
        bigint supply_id FK
        string item_name
        integer quantity
        decimal unit_price
        decimal subtotal
    }
    SUPPLIES {
        bigint id PK
        bigint supply_category_id FK
        bigint supply_unit_id FK
        string item_name UK
        integer quantity
        decimal unit_price
    }
    SUPPLY_CATEGORIES {
        bigint id PK
        string category_name UK
    }
    SUPPLY_UNITS {
        bigint id PK
        string unit_name UK
        string abbreviation
    }
    SUPPLY_OPTIONS {
        bigint id PK
        bigint supply_id FK
        string name
    }
    SUPPLY_OPTION_VALUES {
        bigint id PK
        bigint supply_option_id FK
        string value
    }
    APPROVAL_LOGS {
        bigint id PK
        bigint requisition_id FK
        bigint acted_by_user_id FK
        string action
        string role
    }
    DIGITAL_SIGNATURES {
        bigint id PK
        bigint approval_log_id FK_UK
        string signature_token UK
        string signer_name
    }
    SUPPLY_INVENTORY_LOGS {
        bigint id PK
        bigint supply_id FK
        bigint user_id FK
        bigint requisition_id FK
        string transaction_type
        integer quantity_change
    }
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        string event_type
        string action_type
        unsigned_bigint action_id
        boolean is_read
    }
    USER_ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string ip_address
    }
    EMAIL_LOGS {
        bigint id PK
        bigint user_id FK
        string recipient_email
        string status
    }
```

The database and entity inventory is reverse-engineered from the migrations and models, not introspected from a live server. The entity list follows the domain ERD in [database/ERD.md](../database/ERD.md); Laravel infrastructure tables such as cache, jobs, sessions, and personal access tokens are excluded. `NOTIFICATIONS.action_type` plus `action_id` is a polymorphic application reference rather than an enforced foreign key.
