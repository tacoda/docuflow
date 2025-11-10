# DocuFlow Architecture

## System Overview

DocuFlow is a modern full-stack application that processes documents using AI. The system is split into two main components: a Laravel API backend and a Nuxt/Vue frontend.

```
┌─────────────┐         ┌──────────────┐         ┌─────────────────┐
│   Browser   │────────▶│   Nuxt 3     │────────▶│   Laravel API   │
│  (Vue SPA)  │◀────────│   Frontend   │◀────────│    Backend      │
└─────────────┘         └──────────────┘         └────────┬────────┘
                                                           │
                                                           ▼
                                                  ┌────────────────┐
                                                  │  Queue Worker  │
                                                  └────────┬───────┘
                                                           │
                                                           ▼
                                                  ┌────────────────┐
                                                  │ Google Cloud   │
                                                  │ Document AI    │
                                                  └────────────────┘
```

## Technology Stack

### Backend (Laravel)
- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: SQLite (dev) / PostgreSQL (prod)
- **Queue**: Laravel Queue (Database driver)
- **AI Integration**: Google Cloud Document AI PHP SDK

### Frontend (Nuxt + Vue)
- **Framework**: Nuxt 3
- **UI Framework**: Nuxt UI
- **Language**: TypeScript
- **State Management**: Pinia
- **HTTP Client**: Built-in $fetch
- **Build Tool**: Vite

## Project Structure

### Backend Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── UploadController.php      # API endpoints
│   │   └── Requests/
│   │       └── UploadFileRequest.php         # Validation rules
│   ├── Jobs/
│   │   └── ProcessDocumentAI.php             # Async AI processing
│   ├── Models/
│   │   └── Upload.php                        # Upload data model
│   └── Services/
│       └── DocumentAIService.php             # Google AI integration
├── config/
│   └── services.php                          # Service configuration
├── database/
│   └── migrations/
│       └── *_create_uploads_table.php        # Database schema
├── routes/
│   └── api.php                               # API routes
└── storage/
    └── app/
        └── uploads/                          # File storage
```

### Frontend Structure

```
frontend/
├── components/
│   └── upload/
│       ├── StepFileSelect.vue                # Step 1: File selection
│       ├── StepUpload.vue                    # Step 2: Upload progress
│       ├── StepProcessing.vue                # Step 3: AI processing
│       └── StepReview.vue                    # Step 4: Review & approve
├── pages/
│   └── index.vue                             # Main wizard page
├── stores/
│   └── upload.ts                             # Pinia store
└── nuxt.config.ts                            # Nuxt configuration
```

## Data Flow

### 1. File Upload Flow

```
User selects file
    │
    ▼
Client-side validation
    │
    ▼
Upload to Laravel API (with progress tracking)
    │
    ▼
Store file & create Upload record
    │
    ▼
Dispatch ProcessDocumentAI job
    │
    ▼
Return upload ID to frontend
```

### 2. Processing Flow

```
Queue worker picks up job
    │
    ▼
Read file from storage
    │
    ▼
Send to Google Document AI
    │
    ▼
Extract structured data
    │
    ▼
Generate summary
    │
    ▼
Update Upload record (status: completed)
```

### 3. Real-time Updates

```
Frontend polls upload status (every 2s)
    │
    ▼
GET /api/uploads/{id}
    │
    ▼
Check status field
    │
    ├─▶ processing: continue polling
    ├─▶ completed: show results
    └─▶ failed: show error
```

## Database Schema

### uploads Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| filename | string | Stored filename (UUID) |
| original_filename | string | Original upload name |
| file_path | string | Storage path |
| mime_type | string | File MIME type |
| file_size | bigint | Size in bytes |
| status | enum | uploaded, processing, completed, failed |
| extracted_data | json | AI extracted data |
| summary | text | Human-readable summary |
| approved | boolean | User approval status |
| processed_at | timestamp | Processing completion time |
| approved_at | timestamp | Approval time |
| created_at | timestamp | Upload time |
| updated_at | timestamp | Last update time |

**Indexes:**
- Primary key on `id`
- Index on `status` for filtering

## API Endpoints

### Upload Management

#### POST /api/uploads
Upload a new file

**Request:**
```
Content-Type: multipart/form-data

file: <binary>
```

**Response:**
```json
{
  "message": "File uploaded successfully",
  "upload": {
    "id": 1,
    "filename": "uuid.pdf",
    "original_filename": "paystub.pdf",
    "status": "uploaded",
    ...
  }
}
```

#### GET /api/uploads/{id}
Get upload status and results

**Response:**
```json
{
  "upload": {
    "id": 1,
    "status": "completed",
    "extracted_data": {...},
    "summary": "Employee: John Doe\n...",
    ...
  }
}
```

#### POST /api/uploads/{id}/approve
Approve an upload

**Response:**
```json
{
  "message": "Upload approved successfully",
  "upload": {
    "id": 1,
    "approved": true,
    "approved_at": "2025-11-08T12:00:00Z",
    ...
  }
}
```

#### DELETE /api/uploads/{id}
Delete an upload

**Response:**
```json
{
  "message": "Upload deleted successfully"
}
```

## State Management (Pinia)

### Upload Store

**State:**
- `currentUpload`: Current upload object
- `selectedFile`: File selected by user
- `uploadProgress`: Upload percentage (0-100)
- `currentStep`: Current wizard step (1-4)
- `error`: Error message if any
- `isUploading`: Upload in progress flag

**Actions:**
- `setSelectedFile()`: Set selected file
- `validateFile()`: Client-side validation
- `uploadFile()`: Upload to API
- `fetchUploadStatus()`: Poll status
- `approveUpload()`: Submit approval
- `reset()`: Reset to initial state

## Component Hierarchy

```
index.vue (Main Page)
├── Progress Stepper (built-in)
└── UCard
    ├── StepFileSelect (step === 1)
    │   ├── UAlert (errors)
    │   ├── UCard (file input area)
    │   └── UButton (continue)
    ├── StepUpload (step === 2)
    │   ├── UAlert (errors)
    │   ├── UCard
    │   │   ├── File info display
    │   │   └── UProgress (upload bar)
    │   └── UButton (back)
    ├── StepProcessing (step === 3)
    │   ├── UAlert (errors)
    │   ├── UCard
    │   │   ├── Spinner animation
    │   │   └── Status badge
    │   └── UButton (retry if failed)
    └── StepReview (step === 4)
        ├── UAlert (approval status)
        ├── Multiple UCards
        │   ├── Summary
        │   ├── Employee info
        │   ├── Employer info
        │   └── Payment totals
        └── UButtons (approve/start over)
```

## Security Considerations

### Current Implementation
- File type validation (client & server)
- File size limits (10MB)
- UUID filenames prevent enumeration
- Request validation via FormRequest
- CSRF protection (Laravel default)

### Production Requirements
1. **Authentication**: Add Laravel Sanctum
2. **Authorization**: Implement policies
3. **Rate Limiting**: Throttle API requests
4. **File Encryption**: Encrypt at rest
5. **CORS**: Configure properly
6. **HTTPS**: Enforce SSL/TLS
7. **Input Sanitization**: Validate all inputs
8. **Secrets Management**: Use environment variables

## Performance Optimizations

### Implemented
- Async processing with queues
- Upload progress tracking
- Client-side validation
- Polling with intervals

### Future Optimizations
1. **Caching**: Redis for status lookups
2. **WebSockets**: Real-time updates (replace polling)
3. **CDN**: Serve static assets
4. **Database**: Add indexes, use read replicas
5. **File Storage**: Use cloud storage (S3/GCS)
6. **API**: Response caching, pagination
7. **Frontend**: Code splitting, lazy loading

## Error Handling

### Backend
- Try-catch blocks in controllers and services
- Job failure handling with `failed()` method
- Structured logging with context
- HTTP status codes

### Frontend
- Component-level error boundaries
- Store error state
- User-friendly error messages
- Retry mechanisms

## Testing Strategy

### Backend Testing
- **Unit Tests**: Models, Services
- **Feature Tests**: API endpoints
- **Integration Tests**: Document AI mocking

### Frontend Testing
- **Unit Tests**: Store actions, utilities
- **Component Tests**: Vue Test Utils
- **E2E Tests**: Playwright for full workflow

## Monitoring & Observability

### Metrics to Track
- Upload success/failure rate
- Processing time (P50, P95, P99)
- Queue depth and age
- Document AI API calls/costs
- Error rates by type

### Recommended Tools
- **APM**: New Relic, DataDog
- **Errors**: Sentry, Bugsnag
- **Logs**: CloudWatch, Stackdriver
- **Queue**: Laravel Horizon

## Deployment Architecture

### Development
```
localhost:3000 ────▶ localhost:8000
  (Nuxt Dev)         (PHP artisan serve)
                           │
                           ▼
                     Queue Worker
                           │
                           ▼
                     Google Cloud
```

### Production (Recommended)
```
Cloudflare/CDN
     │
     ▼
Vercel (Nuxt)
     │
     ▼
Load Balancer
     │
     ├─▶ Laravel App Server 1
     ├─▶ Laravel App Server 2
     └─▶ Laravel App Server N
           │
           ├─▶ PostgreSQL (RDS/Cloud SQL)
           ├─▶ Redis (ElastiCache/MemoryStore)
           ├─▶ S3/GCS (File Storage)
           └─▶ SQS/Cloud Tasks (Queue)
```

## Scalability Patterns

### Horizontal Scaling
- Multiple Laravel app servers
- Load balancer distribution
- Stateless application design
- Shared cache and sessions

### Vertical Scaling
- Increase server resources
- Database connection pooling
- PHP-FPM worker optimization

### Queue Scaling
- Multiple queue workers
- Priority queues
- Job batching
- Auto-scaling based on depth

## Compliance & Data Privacy

For production use with sensitive documents:

1. **Data Retention**: Implement deletion policies
2. **Encryption**: End-to-end encryption
3. **Audit Logs**: Track all access
4. **GDPR**: Right to deletion, data portability
5. **HIPAA**: If processing health data
6. **SOC 2**: Security controls

## Cost Estimation

### Google Cloud Document AI
- $1.50 per 1,000 pages (Form Parser)
- First 1,000 pages/month free

### Infrastructure (AWS example)
- EC2 (t3.medium): ~$30/month
- RDS PostgreSQL (db.t3.micro): ~$15/month
- S3 Storage: $0.023/GB/month
- Data Transfer: Variable

**Estimated monthly cost for 10,000 documents:**
- Document AI: ~$15
- Infrastructure: ~$100-200
- **Total: ~$115-215/month**

## Further Reading

- [Laravel Documentation](https://laravel.com/docs)
- [Nuxt Documentation](https://nuxt.com)
- [Google Document AI Docs](https://cloud.google.com/document-ai/docs)
- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- [Pinia Documentation](https://pinia.vuejs.org)
