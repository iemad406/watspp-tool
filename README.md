# Spreadsheet Ingestion & Schema Extraction Engine

A modular, clean-architecture backend service built with PHP for uploading, validating, and dynamically extracting column schemas from spreadsheet files (`CSV`, `XLS`, `XLSX`). 

Designed with strict adherence to **SOLID principles** and separation of concerns, this project serves as the core data-ingestion engine (Phase 1 / MVP) for automated notification and messaging workflows.

---

## 🏗️ System Architecture & Design Decisions

Rather than building a tightly coupled monolithic script, the system is engineered into distinct, decoupled layers to ensure maintainability, testability, and future extensibility:

* **Controller Layer (`FileController`):** Handles incoming HTTP requests, delegates validation and parsing tasks, and standardizes API/view responses without embedding business logic.
* **Validation Layer (`FileValidator`):** Enforces strict file integrity checks (MIME types, allowed extensions, file size limits, and empty/corrupted file detection) before any processing occurs.
* **Structured Error Handling (`RequestErrors` & `ValidationErrors`):** Centralizes error collection and formatting so invalid inputs fail gracefully with clear, actionable feedback.
* **Decoupled Output Interface:** The column extraction output is structured to act as an agnostic payload, allowing downstream consumers (e.g., messaging queues, WhatsApp Business API, or email services) to plug in without modifying the ingestion engine.

---

## ✨ Current Scope (Phase 1 - MVP)

- [x] **Multi-Format File Upload:** Supports `.csv`, `.xls`, and `.xlsx` spreadsheet uploads.
- [x] **Strict Pre-Processing Validation:** Prevents malformed or unsupported files from reaching the parser.
- [x] **Dynamic Column Extraction:** Automatically parses headers/columns from uploaded sheets to map data fields dynamically.
- [x] **Modular SOLID Structure:** Built with Single Responsibility and Open/Closed principles in mind for seamless feature additions.

---

## ⚠️ Challenges, Limitations & Production Constraints

During the design and implementation of this project, several real-world architectural and third-party constraints were identified and addressed through scope scoping:

1. **External Messaging API Restrictions (WhatsApp Business API):**
   * **Constraint:** The initial vision included automated bulk messaging via the official WhatsApp Business Cloud API upon column extraction. However, Meta requires a verified registered business entity, official business documentation, dedicated phone numbers, and production webhook configurations to activate live messaging endpoints.
   * **Architectural Solution:** Instead of relying on unstable unofficial workarounds or halting development, the project scope was intentionally bounded at **Phase 1 (Data Ingestion & Schema Extraction)**. The system architecture isolates the notification layer so that a WhatsApp or SMS provider can be integrated as an independent service once business verification credentials are available.
2. **Configuration Overhead vs. Core Value:**
   * Balancing third-party service configurations against core backend engineering demonstrated the importance of delivering a reliable, well-tested ingestion core first before introducing external infrastructure dependencies.
3. **Spreadsheet Format Inconsistencies:**
   * Handling structural differences between flat text files (`CSV`) and binary/XML-based workbooks (`XLS`/`XLSX`) required isolating validation rules to ensure consistent column extraction regardless of the uploaded format.

---

## 🚀 Future Roadmap (Phase 2)

- [ ] **Notification Interface Integration:** Implement an `INotificationChannel` interface to connect the extracted column payloads with WhatsApp Business API or SMTP email providers.
- [ ] **Column Mapping UI/Endpoint:** Allow users to map extracted spreadsheet columns to dynamic message templates (e.g., `Hello {{customer_name}}, your balance is {{amount}}`).
- [ ] **Queue-Based Processing:** Introduce asynchronous background jobs for handling large spreadsheets with thousands of rows without HTTP timeout bottlenecks.

---

## 🛠️ Tech Stack & Development Approach

* **Backend:** PHP 8.x (Object-Oriented Architecture)
* **Design Principles:** SOLID, Controller-Service-Validation Separation, Clean Error Handling
* **Development Workflow:** Built using an **AI-augmented engineering workflow** to accelerate edge-case test generation and structural prototyping, followed by manual architectural refactoring to enforce strict SOLID compliance.

---

## 📂 Project Structure


├── controllers/
│   └── FileController.php       # Request orchestration & response handling
├── validators/
│   └── FileValidator.php        # File type, size, and integrity validation
├── errors/
│   ├── RequestErrors.php        # HTTP/Request-level error container
│   └── ValidationErrors.php     # Domain-specific validation error formatter
└── index.php                    # Application entry point
