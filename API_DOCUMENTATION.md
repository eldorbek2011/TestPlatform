# Online Test Platform API Documentation

## Overview
This API provides endpoints for managing online tests, including test creation, student access, and result tracking. The API is organized into admin and student endpoints.

## Authentication
Admin users need to authenticate using Laravel Sanctum tokens for administrative endpoints.

### Register (Admin)
```
POST /api/register
```
Registers a new admin user.

**Request Body:**
```json
{
  "name": "Admin User",
  "email": "admin@example.com",
  "password": "password123"
}
```

### Login (Admin)
```
POST /api/login
```
Authenticates an admin user.

**Request Body:**
```json
{
  "email": "admin@example.com",
  "password": "password123"
}
```

## Test Management (Admin)

### Create Test
```
POST /api/admin/tests
```
Creates a new test.

**Request Body:**
```json
{
  "title": "Entrance Exam",
  "description": "Entrance exam for new students",
  "duration": 60,
  "status": "draft"
}
```

### Get All Tests
```
GET /api/admin/tests
```
Retrieves all tests.

### Get Test
```
GET /api/admin/tests/{id}
```
Retrieves a specific test.

### Update Test
```
PUT /api/admin/tests/{id}
```
Updates a specific test.

### Delete Test
```
DELETE /api/admin/tests/{id}
```
Deletes a specific test.

### Create Section
```
POST /api/admin/sections
```
Creates a new section for a test.

**Request Body:**
```json
{
  "test_id": 1,
  "name": "Logical Reasoning",
  "description": "Questions to test logical thinking"
}
```

### Create Question
```
POST /api/admin/questions
```
Creates a new question for a section.

**Request Body:**
```json
{
  "section_id": 1,
  "text": "What comes next in the sequence: 2, 4, 8, 16, ?",
  "correct_option_id": 1
}
```

## Student Access

### Access Test
```
GET /api/tests/access/{token}
```
Access a test using the unique token.

### Start Test
```
POST /api/student/tests/{test}/start
```
Register as a student and start taking a test.

**Request Body:**
```json
{
  "name": "John",
  "surname": "Doe"
}
```

### Submit Test
```
POST /api/student/tests/{test}/submit
```
Submit test answers.

**Request Body:**
```json
{
  "student_id": 1,
  "answers": {
    "question_1": "option_2",
    "question_2": "option_4"
  }
}
```

## Results Management (Admin)

### Get All Results
```
GET /api/admin/results
```
Retrieves all test results.

### Filter Results
```
GET /api/admin/results/filter?date_from=2025-01-01&date_to=2025-12-31&test_id=1
```
Filters results by date range and test.

### Get Result Details
```
GET /api/student/results/{id}
```
Retrieves detailed results for a specific test attempt.

## Technologies Used
- Laravel (PHP Framework)
- MySQL Database
- Laravel Sanctum for Authentication
- RESTful API Design