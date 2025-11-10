# DocuFlow

AI-Powered Paystub Document Processing with Laravel, Vue, and Google Cloud Document AI

## Overview

DocuFlow is a full-stack application that demonstrates a multi-step file upload workflow for processing sensitive documents like paystubs. The application uses Google Cloud's Document AI service to extract structured data from uploaded documents and presents it in a user-friendly interface.

### Technologies

- **Backend**: Laravel 12 (PHP Framework)
- **Frontend**: Nuxt 3 + Vue 3 (JavaScript Framework)
- **UI Library**: Nuxt UI (Vue UI Components)
- **Cloud AI**: Google Cloud Document AI
- **State Management**: Pinia
- **Database**: SQLite (development) / PostgreSQL (production recommended)
- **Queue**: Laravel Queue (Database driver)

## Features

### Multi-Step Upload Experience

1. **Step 1: File Selection & Validation**
   - Client-side file validation (PDF, JPG, JPEG, PNG)
   - File size limit (10MB)
   - Drag-and-drop support
   - Clear visual feedback

2. **Step 2: File Upload & Progress Tracking**
   - Real-time upload progress bar
   - Smooth upload experience
   - Error handling

3. **Step 3: Document AI Processing**
   - Async processing with Laravel Queue
   - Real-time status polling
   - Google Cloud Document AI integration
   - Extract paystub information

4. **Step 4: Summary & Approval**
   - Display extracted data
   - Human-readable summary
   - User approval workflow
   - Option to upload another document

## Architecture

```
docuflow/
├── backend/          # Laravel API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/
│   │   │   └── Requests/
│   │   ├── Jobs/
│   │   ├── Models/
│   │   └── Services/
│   └── routes/
│       └── api.php
│
└── frontend/         # Nuxt 3 Application
    ├── components/
    │   └── upload/
    ├── pages/
    └── stores/
```

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ (Bun is used but npm/pnpm work too)
- SQLite (or PostgreSQL for production)
- Google Cloud Project with Document AI enabled

### Backend Setup

1. Navigate to backend directory:
   ```bash
   cd backend
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Configure environment variables:
   ```env
   APP_NAME=DocuFlow
   APP_URL=http://localhost:8000
   
   DB_CONNECTION=sqlite
   
   QUEUE_CONNECTION=database
   
   # Google Cloud Document AI
   GOOGLE_CLOUD_PROJECT_ID=your-project-id
   GOOGLE_APPLICATION_CREDENTIALS=/path/to/service-account-key.json
   GOOGLE_DOCUMENT_AI_LOCATION=us
   GOOGLE_DOCUMENT_AI_PROCESSOR_ID=your-processor-id
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Start the development server:
   ```bash
   php artisan serve
   ```

8. Start the queue worker (in a separate terminal):
   ```bash
   php artisan queue:work
   ```

### Frontend Setup

1. Navigate to frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   bun install
   # or
   npm install
   ```

3. Create `.env` file:
   ```env
   NUXT_PUBLIC_API_BASE=http://localhost:8000/api
   ```

4. Start the development server:
   ```bash
   bun run dev
   # or
   npm run dev
   ```

5. Open your browser to `http://localhost:3000`

## Google Cloud Document AI Setup

### 1. Create a Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable billing for the project

### 2. Enable Document AI API

1. Navigate to **APIs & Services** > **Library**
2. Search for "Cloud Document AI API"
3. Click **Enable**

### 3. Create a Document Processor

1. Go to **Document AI** in the console
2. Click **Create Processor**
3. Select **Form Parser** processor type
4. Choose your region (e.g., `us`)
5. Copy the **Processor ID** from the processor details

### 4. Create Service Account

1. Go to **IAM & Admin** > **Service Accounts**
2. Click **Create Service Account**
3. Name it (e.g., `docuflow-processor`)
4. Grant role: **Document AI API User**
5. Click **Done**
6. Click on the service account
7. Go to **Keys** tab > **Add Key** > **Create New Key**
8. Choose **JSON** format
9. Download and save the key file securely
10. Update `GOOGLE_APPLICATION_CREDENTIALS` in `.env` with the file path

## API Endpoints

### Upload Management

- `POST /api/uploads` - Upload a file
- `GET /api/uploads` - List all uploads (paginated)
- `GET /api/uploads/{id}` - Get upload details and status
- `POST /api/uploads/{id}/approve` - Approve an upload
- `DELETE /api/uploads/{id}` - Delete an upload

## Development Workflow

### Testing File Uploads

1. Start both backend and frontend servers
2. Start the queue worker
3. Navigate to `http://localhost:3000`
4. Upload a paystub document
5. Watch the multi-step process

### Queue Processing

The application uses Laravel's queue system for async Document AI processing:

```bash
# Start queue worker
php artisan queue:work

# Monitor failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

## Future Enhancements

### Planned Features

1. **Batch Uploads**
   - Allow multiple file uploads simultaneously
   - Parallel processing with job batching
   - Bulk approval interface

2. **Version Control**
   - Track document versions
   - Diff view for changes
   - Audit trail

3. **User Notifications**
   - Email notifications on processing completion
   - In-app notification system
   - Webhook support for external integrations

4. **Advanced Analytics**
   - Trend analysis across multiple paystubs
   - Data visualization dashboards
   - Export to CSV/Excel

5. **GenAI Integration**
   - Integrate OpenAI/Gemini for advanced summarization
   - Natural language queries
   - Anomaly detection

6. **HRIS Integration**
   - Connect with payroll systems
   - Automated data sync
   - API webhooks

### Scalability Considerations

1. **Database**
   - Migrate to PostgreSQL for production
   - Add database indexes for performance
   - Implement database connection pooling

2. **Queue Management**
   - Switch to Redis for better queue performance
   - Implement Laravel Horizon for monitoring
   - Add job retry strategies with exponential backoff

3. **File Storage**
   - Migrate to S3/Google Cloud Storage
   - Implement CDN for file delivery
   - Add file encryption at rest

4. **Caching**
   - Redis for caching upload status
   - Reduce database queries
   - Cache extracted data

5. **Security**
   - Add authentication (Laravel Sanctum)
   - Implement role-based access control
   - Encrypt sensitive fields in database
   - Add rate limiting
   - Implement CORS properly for production

6. **Monitoring**
   - Application performance monitoring (APM)
   - Error tracking (Sentry/Bugsnag)
   - Queue monitoring
   - Cost tracking for Document AI usage

## Production Deployment

### Backend (Laravel)

1. Set up production environment variables
2. Run migrations: `php artisan migrate --force`
3. Optimize: `php artisan optimize`
4. Configure queue worker as systemd service
5. Set up supervisor for queue management
6. Configure web server (Nginx/Apache)

### Frontend (Nuxt)

1. Build for production: `bun run build`
2. Preview: `bun run preview`
3. Deploy to Vercel/Netlify/your hosting provider
4. Configure environment variables on hosting platform

### Recommended Stack

- **Backend**: Laravel Forge, AWS EC2, or Google Cloud Run
- **Frontend**: Vercel, Netlify, or Cloudflare Pages
- **Database**: AWS RDS PostgreSQL or Google Cloud SQL
- **Queue**: AWS SQS, Redis, or Google Cloud Tasks
- **Storage**: AWS S3 or Google Cloud Storage

## License

This project is created for demonstration purposes.

## Support

For questions or issues, please check the documentation or create an issue in the repository.
