# Medical Clinic Management System - Coding Standards

## Laravel Conventions & Standards

### PSR Standards
- **PSR-12**: Extended Coding Style Guide (strict adherence)
- **PSR-4**: Autoloading Standard for namespacing
- **PSR-1**: Basic Coding Standard for PHP tags and class naming

### Laravel Framework Standards

#### Naming Conventions
- **Models**: Singular PascalCase (`Patient`, `Appointment`, `User`)
- **Controllers**: PascalCase with `Controller` suffix (`PatientController`, `AppointmentController`)
- **Services**: PascalCase with `Service` suffix (`PatientService`, `ComplianceService`)
- **Policies**: PascalCase with `Policy` suffix (`PatientPolicy`, `AppointmentPolicy`)
- **Migrations**: Snake_case with descriptive action (`create_patients_table`, `add_hipaa_fields_to_users`)
- **Routes**: Kebab-case for URLs (`/api/patients`, `/admin/user-management`)

#### File Organization
```
app/
├── Http/Controllers/     # RESTful controllers by domain
├── Models/              # Eloquent models with relationships
├── Services/            # Business logic and domain services  
├── Policies/            # Authorization policies
├── Repositories/        # Data access layer (when needed)
├── Jobs/                # Queue jobs for background processing
├── Mail/                # Email templates and classes
├── Notifications/       # User notifications
└── Events/              # Domain events
```

### Medical Domain Specific Standards

#### HIPAA Compliance Code Standards
1. **Sensitive Data Handling**
   ```php
   // Always encrypt sensitive medical data
   'ssn_encrypted' => encrypt($data->ssn),
   'medical_notes_encrypted' => encrypt($data->notes),
   
   // Use accessor/mutator patterns for encryption
   protected function ssnEncrypted(): Attribute
   {
       return Attribute::make(
           get: fn($value) => decrypt($value),
           set: fn($value) => encrypt($value),
       );
   }
   ```

2. **Audit Trail Requirements**
   ```php
   // Every patient data access must be logged
   ComplianceService::logPatientAccess(
       auth()->user(),
       $patient,
       'view' // action: create, read, update, delete
   );
   ```

3. **Authorization Checks**
   ```php
   // Always authorize before patient data access
   $this->authorize('view', $patient);
   // or
   Gate::authorize('view-patient', $patient);
   ```

#### Medical Record Number (MRN) Standards
```php
// MRN Format: CLI-YYYYMMDD-XXXX (CLI + Date + Sequential)
// Example: CLI-20250803-0001
private function generateMRN(): string
{
    $prefix = 'CLI';
    $date = now()->format('Ymd');
    $sequence = str_pad($this->getNextSequence($date), 4, '0', STR_PAD_LEFT);
    return "{$prefix}-{$date}-{$sequence}";
}
```

### Code Quality Standards

#### Method Standards
- **Maximum method length**: 20 lines (excluding comments/whitespace)
- **Maximum cyclomatic complexity**: 4
- **Single Responsibility**: One method = one clear purpose
- **Return types**: Always declare return types for public methods

#### Database Standards
```php
// Migration naming and structure
class CreatePatientsTable extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('mrn')->unique()->index(); // Medical Record Number
            $table->string('first_name');
            $table->string('last_name');
            $table->date('dob'); // Date of Birth
            $table->text('ssn_encrypted'); // Always encrypted
            $table->timestamps();
            $table->softDeletes(); // Required for HIPAA compliance
            
            // Indexes for common queries
            $table->index(['last_name', 'first_name']);
            $table->index('dob');
        });
    }
}
```

#### API Response Standards
```php
// Consistent API response structure
return response()->json([
    'success' => true,
    'data' => $data,
    'message' => 'Patient created successfully',
    'meta' => [
        'timestamp' => now()->toISOString(),
        'request_id' => request()->header('X-Request-ID')
    ]
], 201);

// Error responses
return response()->json([
    'success' => false,
    'error' => [
        'code' => 'PATIENT_NOT_FOUND',
        'message' => 'Patient with the specified ID was not found',
        'details' => []
    ],
    'meta' => [
        'timestamp' => now()->toISOString(),
        'request_id' => request()->header('X-Request-ID')
    ]
], 404);
```

### Testing Standards

#### Test Organization
```php
// Feature tests for complete workflows
class PatientRegistrationTest extends TestCase
{
    use RefreshDatabase;
    
    /** @test */
    public function authorized_user_can_register_new_patient(): void
    {
        // Arrange
        $user = User::factory()->doctor()->create();
        $patientData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'dob' => '1990-01-15',
            'ssn' => '123-45-6789'
        ];
        
        // Act
        $response = $this->actingAs($user)
            ->postJson('/api/patients', $patientData);
        
        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('patients', [
            'first_name' => 'John',
            'last_name' => 'Doe'
        ]);
    }
}
```

#### Unit Test Standards
- **Test method naming**: `test_method_name_scenario_expected_outcome()`
- **Arrange-Act-Assert pattern**: Clear separation of test phases
- **Factory usage**: Use factories for test data creation
- **Database transactions**: Use `RefreshDatabase` for data isolation

### Security Standards

#### Input Validation
```php
// Always use Form Requests for validation
class StorePatientRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date|before:today',
            'ssn' => 'required|string|regex:/^\d{3}-\d{2}-\d{4}$/',
            'email' => 'nullable|email|unique:patients,email',
            'phone' => 'required|string|regex:/^\(\d{3}\) \d{3}-\d{4}$/'
        ];
    }
}
```

#### Authentication & Authorization
```php
// Controller constructor for authentication
public function __construct()
{
    $this->middleware('auth:sanctum');
    $this->middleware('verified');
    $this->middleware('hipaa.compliance');
}

// Policy-based authorization
class PatientPolicy
{
    public function view(User $user, Patient $patient): bool
    {
        return $user->hasRole(['doctor', 'nurse']) || 
               $user->id === $patient->user_id;
    }
}
```

### Performance Standards

#### Database Query Optimization
```php
// Eager loading to prevent N+1 queries
$patients = Patient::with(['appointments', 'visits', 'prescriptions'])
    ->where('active', true)
    ->get();

// Use pagination for large datasets
$patients = Patient::paginate(25);

// Cache expensive operations
$drugInteractions = Cache::remember(
    "drug_interactions_{$medicationId}",
    now()->addHours(24),
    fn() => DrugInteraction::getByMedication($medicationId)
);
```

#### Background Job Standards
```php
// Use jobs for time-consuming operations
class ProcessInsuranceClaim implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public $timeout = 300; // 5 minutes
    public $tries = 3;
    
    public function handle(): void
    {
        // Process insurance claim logic
    }
    
    public function failed(Throwable $exception): void
    {
        // Handle failed job - notify administrators
        Log::error('Insurance claim processing failed', [
            'exception' => $exception,
            'claim_id' => $this->claimId
        ]);
    }
}
```

### Documentation Standards

#### Code Comments
```php
/**
 * Register a new patient in the clinic system.
 * 
 * This method handles patient registration including HIPAA compliance
 * validation, MRN generation, and audit trail creation.
 * 
 * @param PatientRegistrationData $data Validated patient data
 * @return Patient The created patient model
 * @throws ValidationException When patient data is invalid
 * @throws DuplicatePatientException When patient already exists
 */
public function registerPatient(PatientRegistrationData $data): Patient
{
    // Implementation...
}
```

#### README Standards
- **Clear setup instructions** for development environment
- **API documentation** with example requests/responses  
- **HIPAA compliance notes** for developers
- **Testing instructions** for running the test suite

This coding standards document ensures consistent, secure, and maintainable code throughout the medical clinic management system development.
