# DocuFlow Quick Start Guide

Get DocuFlow up and running in minutes!

## Prerequisites Checklist

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] Node.js 18+ installed (or Bun)
- [ ] Google Cloud Project created
- [ ] Document AI API enabled
- [ ] Service account key downloaded

## Step-by-Step Setup

### 1. Backend Setup (5 minutes)

```bash
# Navigate to backend
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate
```

**Edit `.env` file:**
```env
GOOGLE_CLOUD_PROJECT_ID=your-project-id-here
GOOGLE_APPLICATION_CREDENTIALS=/absolute/path/to/your-service-account-key.json
GOOGLE_DOCUMENT_AI_LOCATION=us
GOOGLE_DOCUMENT_AI_PROCESSOR_ID=your-processor-id-here
```

### 2. Frontend Setup (2 minutes)

```bash
# Navigate to frontend (from project root)
cd frontend

# Install dependencies
bun install
# or: npm install

# Create .env file
echo "NUXT_PUBLIC_API_BASE=http://localhost:8000/api" > .env
```

### 3. Start the Application

**Terminal 1 - Backend Server:**
```bash
cd backend
php artisan serve
```

**Terminal 2 - Queue Worker:**
```bash
cd backend
php artisan queue:work
```

**Terminal 3 - Frontend Server:**
```bash
cd frontend
bun run dev
# or: npm run dev
```

### 4. Test It Out

1. Open http://localhost:3000
2. Upload a paystub (PDF or image)
3. Watch the magic happen! ✨

## Troubleshooting

### "Class 'Google\Cloud\DocumentAI\...' not found"
- Make sure you ran `composer install` in the backend directory
- Check that the Google Cloud library was installed

### Queue jobs not processing
- Ensure `php artisan queue:work` is running in a separate terminal
- Check `storage/logs/laravel.log` for errors

### Frontend can't connect to backend
- Verify backend is running on http://localhost:8000
- Check `.env` file in frontend has correct API URL
- Look for CORS errors in browser console

### Document AI errors
- Verify your service account key path is correct
- Check the processor ID matches your Google Cloud processor
- Ensure the Document AI API is enabled in your project

### SQLite database locked
- Stop any other Laravel processes
- Delete `database/database.sqlite` and run `php artisan migrate` again

## Next Steps

- Read the full [README.md](README.md) for detailed documentation
- Check the API endpoints documentation
- Review the architecture diagram
- Explore future enhancement ideas

## Sample Paystub for Testing

If you don't have a paystub handy, you can create a simple test document:

1. Create a PDF with basic paystub information:
   - Employee name
   - Employer name
   - Pay period
   - Gross pay, deductions, net pay

2. Use any online paystub generator for testing

## Production Deployment Checklist

When you're ready to deploy:

- [ ] Switch to PostgreSQL database
- [ ] Configure Redis for caching and queues
- [ ] Set up file storage (S3/GCS)
- [ ] Add authentication
- [ ] Configure CORS properly
- [ ] Set up monitoring
- [ ] Enable SSL/TLS
- [ ] Configure rate limiting
- [ ] Set up backups
- [ ] Add error tracking (Sentry)

## Support

Need help? Check:
- Full documentation in [README.md](README.md)
- Laravel documentation: https://laravel.com/docs
- Nuxt documentation: https://nuxt.com/docs
- Google Cloud Document AI docs: https://cloud.google.com/document-ai/docs

Happy coding! 🚀
