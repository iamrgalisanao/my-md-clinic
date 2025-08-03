# Medical Clinic Management System - Project Structure

## Laravel Project Organization

### Root Directory Structure
```
my-md-clinic/
├── app/                           # Application core
├── bootstrap/                     # Framework bootstrap files
├── config/                        # Configuration files
├── database/                      # Database migrations, seeders, factories
├── docs/                          # Project documentation (BMad Method)
├── public/                        # Web server document root
├── resources/                     # Views, raw assets, language files
├── routes/                        # Route definitions
├── storage/                       # Logs, file uploads, cache
├── tests/                         # Automated tests
├── vendor/                        # Composer dependencies
├── .bmad-core/                    # BMad Method configuration and agents
├── artisan                        # Laravel command-line interface
├── composer.json                  # PHP dependencies
├── package.json                   # Node.js dependencies
└── README.md                      # Project documentation
```

### Application Directory (`app/`)

#### Domain-Driven Organization
```
app/
├── Console/                       # Artisan commands
│   ├── Commands/
│   └── Kernel.php
├── Exceptions/                    # Custom exception handlers
│   ├── HipaaViolationException.php
│   ├── PatientNotFoundException.php
│   └── Handler.php
├── Http/                          # HTTP layer (Controllers, Middleware, Requests)
│   ├── Controllers/
│   │   ├── Auth/                  # Authentication controllers
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   │   └── ForgotPasswordController.php
│   │   ├── Patient/               # Patient management controllers
│   │   │   ├── PatientController.php
│   │   │   ├── MedicalHistoryController.php
│   │   │   └── PatientSearchController.php
│   │   ├── Appointment/           # Appointment scheduling controllers
│   │   │   ├── AppointmentController.php
│   │   │   ├── ScheduleController.php
│   │   │   └── AvailabilityController.php
│   │   ├── Clinical/              # Clinical documentation controllers
│   │   │   ├── VisitController.php
│   │   │   ├── DiagnosisController.php
│   │   │   └── ClinicalNotesController.php
│   │   ├── Prescription/          # Prescription management controllers
│   │   │   ├── PrescriptionController.php
│   │   │   ├── MedicationController.php
│   │   │   └── DrugInteractionController.php
│   │   ├── Billing/               # Billing and insurance controllers
│   │   │   ├── InvoiceController.php
│   │   │   ├── PaymentController.php
│   │   │   └── InsuranceClaimController.php
│   │   ├── Portal/                # Patient portal controllers
│   │   │   ├── PatientPortalController.php
│   │   │   ├── PortalAppointmentController.php
│   │   │   └── PortalMessageController.php
│   │   ├── Reporting/             # Reports and analytics controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── OperationalReportController.php
│   │   │   └── ComplianceReportController.php
│   │   └── Controller.php         # Base controller
│   ├── Middleware/                # HTTP middleware
│   │   ├── Authenticate.php
│   │   ├── EnsureHipaaCompliance.php
│   │   ├── AuditTrail.php
│   │   ├── RoleBasedAccess.php
│   │   └── VerifyCsrfToken.php
│   ├── Requests/                  # Form request validation
│   │   ├── Auth/
│   │   ├── Patient/
│   │   │   ├── StorePatientRequest.php
│   │   │   ├── UpdatePatientRequest.php
│   │   │   └── PatientSearchRequest.php
│   │   ├── Appointment/
│   │   ├── Clinical/
│   │   ├── Prescription/
│   │   ├── Billing/
│   │   └── Portal/
│   ├── Resources/                 # API resource transformers
│   │   ├── PatientResource.php
│   │   ├── AppointmentResource.php
│   │   ├── VisitResource.php
│   │   └── PrescriptionResource.php
│   └── Kernel.php                 # HTTP kernel
├── Jobs/                          # Queue jobs
│   ├── ProcessInsuranceClaim.php
│   ├── SendAppointmentReminder.php
│   ├── GenerateComplianceReport.php
│   ├── BackupPatientData.php
│   └── UpdateMedicationInteractions.php
├── Mail/                          # Email classes
│   ├── AppointmentConfirmation.php
│   ├── AppointmentReminder.php
│   ├── PatientWelcome.php
│   └── PasswordReset.php
├── Models/                        # Eloquent models
│   ├── User.php                   # System users (staff)
│   ├── Patient.php                # Patient information
│   ├── Appointment.php            # Appointment scheduling
│   ├── Visit.php                  # Clinical visits
│   ├── Prescription.php           # Prescription management
│   ├── Invoice.php                # Billing and invoices
│   ├── AuditLog.php              # HIPAA audit trail
│   ├── MedicalHistory.php         # Patient medical history
│   ├── Diagnosis.php              # Patient diagnoses
│   ├── Medication.php             # Medication catalog
│   ├── Insurance.php              # Insurance information
│   └── Payment.php                # Payment records
├── Notifications/                 # User notifications
│   ├── AppointmentScheduled.php
│   ├── AppointmentCancelled.php
│   ├── PrescriptionReady.php
│   └── PortalAccountCreated.php
├── Policies/                      # Authorization policies
│   ├── PatientPolicy.php
│   ├── AppointmentPolicy.php
│   ├── VisitPolicy.php
│   ├── PrescriptionPolicy.php
│   └── InvoicePolicy.php
├── Providers/                     # Service providers
│   ├── AppServiceProvider.php
│   ├── AuthServiceProvider.php
│   ├── EventServiceProvider.php
│   ├── RouteServiceProvider.php
│   └── HipaaServiceProvider.php
├── Repositories/                  # Data access layer (when needed)
│   ├── PatientRepository.php
│   ├── AppointmentRepository.php
│   └── ReportRepository.php
├── Services/                      # Business logic services
│   ├── PatientService.php         # Patient management logic
│   ├── AppointmentService.php     # Appointment scheduling logic
│   ├── ClinicalService.php        # Clinical documentation logic
│   ├── PrescriptionService.php    # Prescription management logic
│   ├── BillingService.php         # Billing and insurance logic
│   ├── ComplianceService.php      # HIPAA compliance logic
│   ├── ReportingService.php       # Analytics and reporting logic
│   └── NotificationService.php    # Notification management
└── Events/                        # Domain events
    ├── PatientRegistered.php
    ├── AppointmentScheduled.php
    ├── VisitCompleted.php
    └── PrescriptionCreated.php
```

### Database Directory (`database/`)
```
database/
├── factories/                     # Model factories for testing
│   ├── UserFactory.php
│   ├── PatientFactory.php
│   ├── AppointmentFactory.php
│   ├── VisitFactory.php
│   └── PrescriptionFactory.php
├── migrations/                    # Database schema migrations
│   ├── 2014_10_12_000000_create_users_table.php
│   ├── 2024_01_01_000000_create_patients_table.php
│   ├── 2024_01_02_000000_create_appointments_table.php
│   ├── 2024_01_03_000000_create_visits_table.php
│   ├── 2024_01_04_000000_create_prescriptions_table.php
│   ├── 2024_01_05_000000_create_invoices_table.php
│   └── 2024_01_06_000000_create_audit_logs_table.php
├── seeders/                       # Database seeders
│   ├── DatabaseSeeder.php
│   ├── UserSeeder.php
│   ├── RoleSeeder.php
│   ├── PatientSeeder.php
│   └── MedicationSeeder.php
└── database.sqlite                # Local development database
```

### Documentation Directory (`docs/`)
```
docs/
├── prd.md                         # Complete Product Requirements Document
├── architecture.md                # Complete Architecture Document
├── prd/                          # Sharded PRD sections
│   ├── index.md
│   ├── goals-and-background-context.md
│   ├── requirements.md
│   ├── epic-1-foundation-authentication-infrastructure.md
│   ├── epic-2-patient-management-core.md
│   ├── epic-3-appointment-scheduling-system.md
│   ├── epic-4-clinical-documentation-emr.md
│   ├── epic-5-prescription-treatment-management.md
│   ├── epic-6-billing-insurance-processing.md
│   ├── epic-7-patient-portal-communication.md
│   ├── epic-8-reporting-analytics-dashboard.md
│   └── next-steps.md
├── architecture/                  # Sharded architecture sections
│   ├── index.md
│   ├── tech-stack.md
│   ├── coding-standards.md
│   ├── source-tree.md
│   ├── system-architecture-overview.md
│   ├── detailed-component-architecture.md
│   └── implementation-guidelines.md
└── stories/                       # Individual user story implementations
    ├── epic-1/
    ├── epic-2/
    └── ...
```

### Resources Directory (`resources/`)
```
resources/
├── css/                          # CSS source files
│   ├── app.css                   # Main application styles
│   └── components/               # Component-specific styles
├── js/                           # JavaScript source files
│   ├── app.js                    # Main application JavaScript
│   ├── components/               # Alpine.js components
│   └── utils/                    # Utility functions
├── views/                        # Blade templates
│   ├── layouts/                  # Layout templates
│   │   ├── app.blade.php         # Main application layout
│   │   ├── auth.blade.php        # Authentication layout
│   │   └── portal.blade.php      # Patient portal layout
│   ├── auth/                     # Authentication views
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   └── forgot-password.blade.php
│   ├── dashboard/                # Dashboard views
│   │   ├── index.blade.php
│   │   └── widgets/
│   ├── patients/                 # Patient management views
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── appointments/             # Appointment views
│   ├── clinical/                 # Clinical documentation views
│   ├── prescriptions/            # Prescription views
│   ├── billing/                  # Billing views
│   ├── portal/                   # Patient portal views
│   ├── reports/                  # Reporting views
│   └── components/               # Reusable Blade components
│       ├── patient-card.blade.php
│       ├── appointment-list.blade.php
│       └── nav-menu.blade.php
└── lang/                         # Language files
    └── en/
        ├── auth.php
        ├── pagination.php
        └── medical.php
```

### Testing Directory (`tests/`)
```
tests/
├── Feature/                      # Feature tests (full workflows)
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   └── RegistrationTest.php
│   ├── Patient/
│   │   ├── PatientRegistrationTest.php
│   │   ├── PatientSearchTest.php
│   │   └── MedicalHistoryTest.php
│   ├── Appointment/
│   │   ├── AppointmentBookingTest.php
│   │   └── ScheduleManagementTest.php
│   ├── Clinical/
│   │   ├── VisitDocumentationTest.php
│   │   └── DiagnosisTrackingTest.php
│   ├── Prescription/
│   │   ├── PrescriptionCreationTest.php
│   │   └── DrugInteractionTest.php
│   ├── Billing/
│   │   ├── InvoiceGenerationTest.php
│   │   └── PaymentProcessingTest.php
│   └── Portal/
│       ├── PatientPortalAccessTest.php
│       └── SelfSchedulingTest.php
├── Unit/                         # Unit tests (individual components)
│   ├── Models/
│   │   ├── PatientTest.php
│   │   ├── AppointmentTest.php
│   │   └── PrescriptionTest.php
│   ├── Services/
│   │   ├── PatientServiceTest.php
│   │   ├── AppointmentServiceTest.php
│   │   └── ComplianceServiceTest.php
│   └── Repositories/
│       ├── PatientRepositoryTest.php
│       └── ReportRepositoryTest.php
├── Browser/                      # Browser tests (Laravel Dusk)
│   ├── PatientWorkflowTest.php
│   ├── AppointmentBookingTest.php
│   └── ClinicalDocumentationTest.php
├── TestCase.php                  # Base test case
└── CreatesApplication.php        # Application creation trait
```

### BMad Core Directory (`.bmad-core/`)
```
.bmad-core/
├── agents/                       # BMad agent definitions
│   ├── pm.md
│   ├── architect.md
│   ├── dev.md
│   ├── qa.md
│   └── ...
├── tasks/                        # BMad task definitions
├── templates/                    # BMad templates
├── data/                         # BMad data files
│   ├── technical-preferences.md
│   └── bmad-kb.md
├── core-config.yaml             # BMad configuration
└── user-guide.md               # BMad usage guide
```

### Key File Naming Conventions

#### Models
- Singular, PascalCase: `Patient.php`, `Appointment.php`, `MedicalHistory.php`

#### Controllers  
- PascalCase with Controller suffix: `PatientController.php`, `AppointmentController.php`

#### Services
- PascalCase with Service suffix: `PatientService.php`, `ComplianceService.php`

#### Migrations
- Snake_case with action: `create_patients_table.php`, `add_hipaa_fields_to_users.php`

#### Tests
- PascalCase with Test suffix: `PatientRegistrationTest.php`, `AppointmentBookingTest.php`

#### Views
- Kebab-case: `patient-profile.blade.php`, `appointment-calendar.blade.php`

### Domain Boundaries

Each domain maintains clear boundaries:

1. **User Management**: Authentication, authorization, user profiles
2. **Patient Management**: Registration, demographics, search, medical history  
3. **Appointment Scheduling**: Calendar management, booking, availability
4. **Clinical Documentation**: Visit notes, diagnoses, clinical workflows
5. **Prescription Management**: E-prescribing, medication tracking, interactions
6. **Billing & Insurance**: Invoicing, claims, payments, financial reporting
7. **Patient Portal**: Self-service access, secure messaging, online scheduling
8. **Reporting & Analytics**: Dashboards, compliance reports, operational metrics

This structure ensures maintainable, scalable code organization while supporting the complex requirements of a medical clinic management system.
