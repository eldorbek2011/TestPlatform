# Online Test Platform API Usage Guide

## Overview
This guide explains how to use the Online Test Platform API to create tests, manage questions, and track student results.

## Roles and Permissions

### Admin
Admins have full access to create and manage tests, sections, questions, and view results.

### Student
Students can access tests via unique links, take tests, and view their results.

## Workflow

### 1. Admin Setup

1. **Create a Test**
   - Use `POST /api/admin/tests` to create a new test
   - Set status to "published" when ready for students

2. **Create Sections**
   - Use `POST /api/admin/sections` to create sections within a test
   - Example sections: "Logical Reasoning", "Frontend", "Backend", "Project Management"

3. **Create Questions**
   - Use `POST /api/admin/questions` to add questions to sections
   - For each question, create multiple options using the same endpoint
   - Mark the correct option

### 2. Student Access

1. **Access Test**
   - Students receive a unique URL with an access token
   - The URL format is: `/api/tests/access/{token}`
   - This endpoint returns the test with 10 random questions from each section

2. **Register and Start Test**
   - Students provide their name and surname via `POST /api/student/tests/{test}/start`
   - This creates a student record and result record with start time

3. **Answer Questions**
   - Students answer questions in the frontend application
   - Answers are collected in a JSON object

4. **Submit Test**
   - Students submit their answers via `POST /api/student/tests/{test}/submit`
   - This updates the result record with submission time and answers

### 3. Admin Results Management

1. **View All Results**
   - Use `GET /api/admin/results` to see all test results
   - Results are ordered by submission time (newest first)

2. **Filter Results**
   - Use `GET /api/admin/results/filter` with query parameters:
     - `date_from` and `date_to` to filter by date range
     - `test_id` to filter by specific test

3. **View Detailed Results**
   - Use `GET /api/student/results/{id}` to see detailed results for a specific attempt

## API Endpoints Summary

### Authentication
- `POST /api/register` - Register new admin
- `POST /api/login` - Admin login

### Test Management (Admin)
- `POST /api/admin/tests` - Create test
- `GET /api/admin/tests` - List all tests
- `GET /api/admin/tests/{id}` - Get specific test
- `PUT /api/admin/tests/{id}` - Update test
- `DELETE /api/admin/tests/{id}` - Delete test

### Section Management (Admin)
- `POST /api/admin/sections` - Create section
- `GET /api/admin/sections` - List all sections
- `GET /api/admin/sections/{id}` - Get specific section
- `PUT /api/admin/sections/{id}` - Update section
- `DELETE /api/admin/sections/{id}` - Delete section

### Question Management (Admin)
- `POST /api/admin/questions` - Create question
- `GET /api/admin/questions` - List all questions
- `GET /api/admin/questions/{id}` - Get specific question
- `PUT /api/admin/questions/{id}` - Update question
- `DELETE /api/admin/questions/{id}` - Delete question

### Student Access
- `GET /api/tests/access/{token}` - Access test with token
- `POST /api/student/tests/{test}/start` - Start test (register student)
- `POST /api/student/tests/{test}/submit` - Submit test answers

### Results Management (Admin)
- `GET /api/admin/results` - List all results
- `GET /api/admin/results/filter` - Filter results
- `GET /api/student/results/{id}` - Get specific result

## Implementation Notes

### Random Question Selection
When a student accesses a test, the system automatically selects 10 random questions from each section. This ensures that each student gets a unique set of questions while maintaining fairness.

### Result Calculation
The system calculates results by:
1. Counting correct answers in each section
2. Converting to percentages (10 questions = 100%)
3. Providing detailed feedback with strengths and weaknesses

### Real-time Notifications
The system is designed to integrate with Redis and WebSocket for real-time notifications to admins when students submit tests.

### Background Processing
Test result processing is designed to work with RabbitMQ for background processing, ensuring the API remains responsive even during high load.

## Example Usage

### Creating a Test
1. POST to `/api/admin/tests` with:
```json
{
  "title": "Developer Skills Assessment",
  "description": "Test for evaluating developer skills",
  "duration": 60,
  "status": "draft"
}
```

2. Note the generated `access_token` for student access

3. Update the test status to "published" when ready

### Adding Sections
POST to `/api/admin/sections` for each section:
```json
{
  "test_id": 1,
  "name": "Frontend Development",
  "description": "Questions about HTML, CSS, JavaScript, and frontend frameworks"
}
```

### Adding Questions
For each question, first create the question:
POST to `/api/admin/questions`:
```json
{
  "section_id": 1,
  "text": "What is the correct way to declare a variable in JavaScript?",
  "correct_option_id": null
}
```

Then create options for the question:
POST to `/api/admin/questions`:
```json
{
  "section_id": 1,
  "text": "A) var myVar;",
  "is_correct": false
}
```

Repeat for each option, then update the question with the correct option ID.

### Student Taking a Test
1. Student visits: `/api/tests/access/abc123token`
2. Student registers: POST to `/api/student/tests/1/start`
3. Student answers questions in frontend
4. Student submits: POST to `/api/student/tests/1/submit`

### Admin Viewing Results
1. GET `/api/admin/results` to see all results
2. GET `/api/admin/results/filter?date_from=2025-01-01&date_to=2025-12-31` to filter by date
3. GET `/api/student/results/1` to see detailed result