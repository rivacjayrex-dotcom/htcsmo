# Context Diagram (DFD Level 0)

The diagram treats the complete HTC Supply Request System as one process, numbered 0. It shows the external entities, their information exchanges, and the requested Supplies / Item Catalog data store. Other internal processes and data stores are omitted. These same entities and boundary flows are decomposed in the [Level 1 DFD](PHYSICAL-DATABASE-DFD.md#level-1-dfd).

```mermaid
flowchart LR
  Requestor[Requestor]
  Reviewer[Authorized Signatory / School Admin]
  SMO[SMO In-Charge / Administrator]
  Email[Email Service]

  System([0 HTC Supply Request System])
  Supplies[(D5 Supplies / Item Catalog)]

  Requestor -->|Requestor Registration Data, Requestor Login Credentials, Requestor Profile Data, Supply Request Data, Requisition Revision or Withdrawal Data, Tracking Number, Notification Read Status| System
  System -->|Account Records and Status, Profile Records, Requisition Tracking Number, Requisition Records and Status, Decision Records, Notifications| Requestor

  Reviewer -->|Reviewer Login Credentials, Approval Decision and Remarks, Reviewer Profile Data, Notification Read Status| System
  System -->|Account and Profile Records, Pending Requisition Records, Approval Records, Notifications| Reviewer

  SMO -->|SMO Login Credentials, Validation Decision and Remarks, Fulfillment Data, Item and Variant Data, Account Data Changes, Department Data Changes, Report Criteria, SMO Profile Data, Notification Read Status| System
  System -->|Account and Profile Records, Requisition Status Records, Fulfillment Records, Item Catalog Records, Department Records, Report and Archive Data, Notifications| SMO

  System -->|Email Content| Email
  Email -->|Email Delivery Status| System
  System <-->|Item and variant records| Supplies

```

The SMO and Administrator are shown as one external entity because they are the same people in this system. **D5 Supplies / Item Catalog** is an internal data store, not an external entity; it maps to the physical `supplies` table and holds item and variant records. It is included in this context diagram at the user's request. All item information flows pass through the single system process.
