# Supply Request System Data Flow Diagrams

These diagrams follow the supplied physical ERD image. The Level 1 DFD shows 15 data stores, one per table. `institutional_holidays` is not shown in that physical ERD. The Level 1 processes represent storing or retrieving account, requisition, approval, validation, fulfillment, item catalog, notification, audit, report, and archive data. People provide decisions and details; the diagram does not assign those decisions to the system.

## Context diagram

The whole system is represented by one process. Its external inputs and outputs are decomposed in the Level 1 DFD below.

```mermaid
flowchart LR
  Requestor[Requestor]
  Reviewer[Authorized Signatory / School Admin]
  SMO[SMO In-Charge / Administrator]
  Mail[Email Service]
  System([0 HTC Supply Request System])
  Supplies[(D5 Supplies / Item Catalog)]

  Requestor -->|Requestor Registration Data, Requestor Login Credentials, Requestor Profile Data, Supply Request Data, Requisition Revision or Withdrawal Data, Tracking Number, Notification Read Status| System
  System -->|Account Records and Status, Profile Records, Requisition Tracking Number, Requisition Records and Status, Decision Records, Notifications| Requestor
  Reviewer -->|Reviewer Login Credentials, Approval Decision and Remarks, Reviewer Profile Data, Notification Read Status| System
  System -->|Account and Profile Records, Pending Requisition Records, Approval Records, Notifications| Reviewer
  SMO -->|SMO Login Credentials, Validation Decision and Remarks, Fulfillment Data, Item and Variant Data, Account Data Changes, Department Data Changes, Report Criteria, SMO Profile Data, Notification Read Status| System
  System -->|Account and Profile Records, Requisition Status Records, Fulfillment Records, Item Catalog Records, Department Records, Report and Archive Data, Notifications| SMO
  System -->|Email Content| Mail
  Mail -->|Email Delivery Status| System
  System <-->|Item and variant records| Supplies
```

## Level 1 DFD

Rounded rectangles are processes, plain rectangles are external entities, and cylinder shapes are data stores. Store IDs map one-to-one to physical tables in the key below. The process labels describe storing or retrieving records. Approval decisions, validation details, and fulfillment details come from the people who provide them; the diagram does not depict the system making those decisions or carrying out those activities.

```mermaid
flowchart LR
  %% External entities
  Requestor[Requestor]
  Reviewer[Authorized Signatory / School Admin]
  SMO[SMO In-Charge / Administrator]
  Mail[Email Service]

  %% Processes
  P1([1.0 Store Requestor Registration Data])
  P2([2.0 Retrieve Account Data])
  P3([3.0 Store and Retrieve Requisition Data])
  P4([4.0 Store and Retrieve Approval Records])
  P5([5.0 Store and Retrieve Validation Records])
  P6([6.0 Store and Retrieve Fulfillment Records])
  P7([7.0 Retrieve Request Status Data])
  P8([8.0 Store and Retrieve Notification and Email Records])
  P9([9.0 Store and Retrieve Item Catalog Data])
  P10([10.0 Store and Retrieve User Account Data])
  P11([11.0 Store and Retrieve Department Data])
  P12([12.0 Store and Retrieve Notification Read Data])
  P13([13.0 Retrieve Report and Archive Data])

  %% Physical table data stores
  D1[(D1 departments)]
  D2[(D2 users)]
  D3[(D3 requisitions)]
  D4[(D4 requisition_items)]
  D5[(D5 Supplies / Item Catalog)]
  D6[(D6 supply_categories)]
  D7[(D7 supply_units)]
  D8[(D8 supply_options)]
  D9[(D9 supply_option_values)]
  D10[(D10 approval_logs)]
  D11[(D11 digital_signatures)]
  D12[(D12 notifications)]
  D13[(D13 user_activity_logs)]
  D14[(D14 email_logs)]
  D15[(D15 supply_inventory_logs)]

  %% 1.0 Requestor registration data
  Requestor -->|Registration details| P1
  P1 -->|Department lookup| D1
  D1 -->|Department details| P1
  P1 <-->|Account lookup / account record| D2
  P1 -->|Registration result| Requestor

  %% 2.0 Account data retrieval
  Requestor -->|Credentials| P2
  Reviewer -->|Credentials| P2
  SMO -->|Credentials| P2
  P2 -->|Account lookup| D2
  D2 -->|Account profile and access status| P2
  P2 -->|Authentication activity| D13
  P2 -->|Authentication result| Requestor
  P2 -->|Authentication result| Reviewer
  P2 -->|Authentication result| SMO

  %% 3.0 Requisition data storage and retrieval
  Requestor -->|Supply request details, request revision or withdrawal| P3
  P3 -->|Supply lookup| D5
  D5 -->|Supply details| P3
  P3 -->|Category lookup| D6
  D6 -->|Category details| P3
  P3 -->|Unit lookup| D7
  D7 -->|Unit details| P3
  P3 -->|Option lookup| D8
  D8 -->|Option details| P3
  P3 -->|Option value lookup| D9
  D9 -->|Option values| P3
  P3 <-->|Request details / request records and changes| D3
  P3 <-->|Requisition item details / item records and revisions| D4
  P3 -->|Submission confirmation or request change result| Requestor

  %% 4.0 Approval record storage and retrieval
  Reviewer -->|Approval decision and remarks| P4
  P4 <-->|Request details / approval status| D3
  P4 <-->|Approval history / approval decision| D10
  P4 -->|Signature record| D11
  P4 -->|Pending requests| Reviewer
  P4 -->|Request outcome| Requestor

  %% 5.0 Validation record storage and retrieval
  SMO -->|Validation decision and remarks| P5
  P5 <-->|Approved request details / validation status| D3
  P5 <-->|Validation history / validation decision| D10
  P5 -->|Requests for validation| SMO
  P5 -->|Validation outcome| Requestor

  %% 6.0 Fulfillment record storage and retrieval
  SMO -->|Fulfillment details| P6
  P6 <-->|Approved request details / fulfillment status| D3
  P6 -->|Requested item lookup| D4
  D4 -->|Requested item details| P6
  P6 <-->|Fulfillment history / transaction record| D15
  P6 -->|Fulfillment signature record| D11
  P6 -->|Fulfillment confirmation| SMO

  %% 7.0 Request status retrieval
  Requestor -->|Tracking number| P7
  P7 -->|Request status lookup| D3
  D3 -->|Current request status| P7
  P7 -->|Status update| Requestor

  %% 8.0 Notification and email record storage and retrieval
  P8 -->|Recipient account lookup| D2
  D2 -->|Recipient contact details| P8
  P8 -->|Request status and deadline lookup| D3
  D3 -->|Request status and deadline details| P8
  P8 -->|Notification record| D12
  P8 -->|Email delivery record| D14
  P8 -->|Email message| Mail
  Mail -->|Email delivery status| P8
  P8 -->|Status notifications| Requestor
  P8 -->|Review notifications| Reviewer
  P8 -->|Attention notifications| SMO

  %% 9.0 Item catalog and stock data storage and retrieval
  SMO -->|Supply item and variant details| P9
  P9 <-->|Existing item details / item records| D5
  P9 -->|Category lookup| D6
  D6 -->|Category records| P9
  P9 -->|Unit lookup| D7
  D7 -->|Unit records| P9
  P9 <-->|Option definitions| D8
  P9 <-->|Option values| D9
  P9 -->|Manual stock adjustment record| D15
  P9 -->|Catalog maintenance activity| D13
  P9 -->|Catalog save result| SMO

  %% 10.0 User account data storage and retrieval
  SMO -->|Account profile and access changes| P10
  P10 <-->|User account details and updates| D2
  P10 -->|Account administration activity| D13
  P10 -->|Account management result| SMO

  %% Other authenticated account holders may update their own profile details.
  Requestor -->|Profile details| P10
  Reviewer -->|Profile details| P10
  SMO -->|Profile details| P10
  P10 -->|Profile update result| Requestor
  P10 -->|Profile update result| Reviewer
  P10 -->|Profile update result| SMO

  %% 11.0 Department data storage and retrieval
  SMO -->|Department details and changes| P11
  P11 <-->|Department details and records| D1
  P11 -->|Assigned user lookup| D2
  D2 -->|Department assignments| P11
  P11 -->|Department administration activity| D13
  P11 -->|Department management result| SMO

  %% 12.0 Notification read data storage and retrieval
  Requestor -->|Notification list and read request| P12
  Reviewer -->|Notification list and read request| P12
  SMO -->|Notification list and read request| P12
  P12 <-->|Notification records and read status| D12
  P12 -->|Notification list and read result| Requestor
  P12 -->|Notification list and read result| Reviewer
  P12 -->|Notification list and read result| SMO

  %% 13.0 Report and archive data retrieval
  SMO -->|Report criteria and archive query| P13
  P13 -->|Request data lookup| D3
  D3 -->|Request records| P13
  P13 -->|Requested item lookup| D4
  D4 -->|Requested item records| P13
  P13 -->|Supply and stock lookup| D5
  D5 -->|Supply records| P13
  P13 -->|Approval history lookup| D10
  D10 -->|Approval records| P13
  P13 -->|Fulfillment history lookup| D15
  D15 -->|Fulfillment records| P13
  P13 -->|Report and archive output| SMO
```

## Level 1 boundary flows

The Level 1 external flows balance with the context diagram:

| External entity | Into the system | Out of the system |
| --- | --- | --- |
| Requestor | Requestor Registration Data, Requestor Login Credentials, Requestor Profile Data, Supply Request Data, Requisition Revision or Withdrawal Data, Tracking Number, Notification Read Status | Account Records and Status, Profile Records, Requisition Tracking Number, Requisition Records and Status, Decision Records, Notifications |
| Authorized Signatory / School Admin | Reviewer Login Credentials, Approval Decision and Remarks, Reviewer Profile Data, Notification Read Status | Account and Profile Records, Pending Requisition Records, Approval Records, Notifications |
| SMO In-Charge / Administrator | SMO Login Credentials, Validation Decision and Remarks, Fulfillment Data, Item and Variant Data, Account Data Changes, Department Data Changes, Report Criteria, SMO Profile Data, Notification Read Status | Account and Profile Records, Requisition Status Records, Fulfillment Records, Item Catalog Records, Department Records, Report and Archive Data, Notifications |
| Email Service | Email Delivery Status | Email Content |

## Data-store key

| Store | Physical table |
| --- | --- |
| D1 | `departments` |
| D2 | `users` |
| D3 | `requisitions` |
| D4 | `requisition_items` |
| D5 Supplies / Item Catalog | `supplies` |
| D6 | `supply_categories` |
| D7 | `supply_units` |
| D8 | `supply_options` |
| D9 | `supply_option_values` |
| D10 | `approval_logs` |
| D11 | `digital_signatures` |
| D12 | `notifications` |
| D13 | `user_activity_logs` |
| D14 | `email_logs` |
| D15 | `supply_inventory_logs` |

The physical ERD image shows 15 tables. The Level 1 DFD uses 15 stores to retain a one-to-one physical-table mapping. D5, labeled **Supplies / Item Catalog**, maps to `supplies` and stores item identity and catalog details. D8 and D9 store item option definitions and values. Process 9 stores and retrieves item, variant, option, and stock adjustment data. The Level 0 context diagram includes D5 as specifically requested; other stores appear in Level 1. The SMO and Administrator are represented as one external entity. Process 11 stores and retrieves department data. Processes 10 and 12 cover account/profile records and notification read status; Process 13 retrieves report and archive data. `institutional_holidays` is absent from the provided physical ERD and is therefore excluded.
