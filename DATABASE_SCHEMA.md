# Online Test Platform Database Schema

## Overview
This document describes the database schema for the Online Test Platform. The schema includes tables for tests, sections, questions, options, students, and results.

## Tables

### tests
Stores information about tests created by admins.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| title | varchar(255) | Not null | Test title |
| description | text | Nullable | Test description |
| duration | integer | Nullable | Test duration in minutes |
| access_token | varchar(255) | Unique, not null | Unique token for student access |
| status | enum | Not null, default 'draft' | Test status (draft, published, closed) |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

### sections
Stores information about test sections (categories).

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| test_id | bigint | FK to tests.id, not null | Reference to parent test |
| name | varchar(255) | Not null | Section name |
| description | text | Nullable | Section description |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

### questions
Stores test questions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| section_id | bigint | FK to sections.id, not null | Reference to parent section |
| text | text | Not null | Question text |
| correct_option_id | bigint | FK to options.id, nullable | Reference to correct option |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

### options
Stores answer options for questions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| question_id | bigint | FK to questions.id, not null | Reference to parent question |
| text | text | Not null | Option text |
| is_correct | boolean | Not null, default false | Whether this is the correct answer |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

### students
Stores information about students taking tests.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| name | varchar(255) | Not null | Student first name |
| surname | varchar(255) | Not null | Student last name |
| test_id | bigint | FK to tests.id, not null | Reference to test being taken |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

### results
Stores test results and student answers.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PK, auto-increment | Unique identifier |
| student_id | bigint | FK to students.id, not null | Reference to student |
| test_id | bigint | FK to tests.id, not null | Reference to test |
| started_at | timestamp | Nullable | When student started the test |
| submitted_at | timestamp | Nullable | When student submitted the test |
| answers | json | Nullable | Student's answers in JSON format |
| score_details | json | Nullable | Detailed scoring information |
| feedback | json | Nullable | Feedback for the student |
| created_at | timestamp | Nullable | Creation timestamp |
| updated_at | timestamp | Nullable | Last update timestamp |

## Relationships

1. **tests** ← one-to-many → **sections**
   - One test can have multiple sections
   - Each section belongs to one test

2. **sections** ← one-to-many → **questions**
   - One section can have multiple questions
   - Each question belongs to one section

3. **questions** ← one-to-many → **options**
   - One question can have multiple options
   - Each option belongs to one question

4. **tests** ← one-to-many → **students**
   - One test can be taken by multiple students
   - Each student takes one test

5. **students** ← one-to-many → **results**
   - One student can have multiple results (if retaking tests)
   - Each result belongs to one student

6. **tests** ← one-to-many → **results**
   - One test can have multiple results
   - Each result belongs to one test

## Indexes

1. **tests.access_token** - Unique index for fast lookup by access token
2. **sections.test_id** - Index for efficient querying of sections by test
3. **questions.section_id** - Index for efficient querying of questions by section
4. **options.question_id** - Index for efficient querying of options by question
5. **students.test_id** - Index for efficient querying of students by test
6. **results.student_id** - Index for efficient querying of results by student
7. **results.test_id** - Index for efficient querying of results by test