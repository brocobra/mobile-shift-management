# Design Document

## Overview

The Mobile Shift Management System is a Flask-based web application designed with a mobile-first approach. The system provides an intuitive interface for staff members to manage their work shifts through a responsive web application that works seamlessly on smartphones, tablets, and desktop devices. The architecture emphasizes simplicity, security, and ease of deployment.

## Architecture

The application follows a traditional MVC (Model-View-Controller) pattern adapted for Flask:

- **Model Layer**: SQLite database with simple schema for shift storage
- **Controller Layer**: Flask routes handling HTTP requests and business logic
- **View Layer**: Jinja2 templates with Bootstrap 5 for responsive UI

### System Components

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Mobile Client │    │   Flask App     │    │   SQLite DB     │
│   (Browser)     │◄──►│   (app.py)      │◄──►│   (shifts.db)   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                              │
                              ▼
                       ┌─────────────────┐
                       │   Templates     │
                       │   (HTML/CSS)    │
                       └─────────────────┘
```

## Components and Interfaces

### Core Components

1. **Flask Application (app.py)**
   - Route handlers for shift operations
   - Request validation and error handling
   - Template rendering with context data

2. **Database Module (database.py)**
   - SQLite connection management
   - CRUD operations for shift data
   - Database initialization and schema creation

3. **Frontend Template (templates/index.html)**
   - Single-page application with shift input form
   - Dynamic shift list display
   - Mobile-optimized Bootstrap 5 layout

### API Endpoints

- `GET /` - Main page with shift form and list
- `POST /add_shift` - Add new shift entry
- `POST /delete_shift/<id>` - Delete specific shift
- `GET /api/shifts` - JSON endpoint for shift data (optional for AJAX)

## Data Models

### Shift Entity

```python
class Shift:
    id: int (Primary Key, Auto-increment)
    staff_name: str (Max 100 characters, Not Null)
    shift_date: date (Not Null)
    time_slot: str (Enum: "早番 9-14", "中番 12-17", "遅番 17-22")
    created_at: datetime (Auto-generated timestamp)
```

### Database Schema

```sql
CREATE TABLE shifts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    staff_name TEXT NOT NULL CHECK(length(staff_name) <= 100),
    shift_date DATE NOT NULL,
    time_slot TEXT NOT NULL CHECK(time_slot IN ('早番 9-14', '中番 12-17', '遅番 17-22')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property Reflection

After reviewing the prework analysis, I identified several properties that can be consolidated:

- Properties 1.5 and 4.2 both test data persistence and can be combined into a comprehensive "shift persistence" property
- Properties 2.1 and 2.3 both test display functionality and can be combined into a "shift display completeness" property
- Properties 3.1 and 3.2 both test delete functionality and can be combined into a "delete operation" property

### Correctness Properties

Property 1: Name input validation
*For any* string input as staff name, the system should accept strings with length ≤ 100 characters and reject strings with length > 100 characters
**Validates: Requirements 1.2**

Property 2: Shift persistence and retrieval
*For any* valid shift data (name ≤ 100 chars, valid date, valid time slot), when stored in the database, the same data should be retrievable with all fields intact
**Validates: Requirements 1.5, 4.2**

Property 3: Shift display completeness and ordering
*For any* set of shifts in the database, the display function should return all shifts sorted by date in ascending order, with each shift showing staff name, date, and time slot
**Validates: Requirements 2.1, 2.3**

Property 4: Delete operation consistency
*For any* shift in the database, when a delete operation is performed, the shift should no longer exist in the database and should not appear in subsequent queries
**Validates: Requirements 3.1, 3.2**

Property 5: Input validation completeness
*For any* input data, the system should reject entries with invalid time slots (not one of the three predefined options), empty names, or invalid dates
**Validates: Requirements 4.4**

## Error Handling

### Input Validation Errors
- **Invalid Name**: Names exceeding 100 characters or empty strings
- **Invalid Date**: Future dates beyond reasonable scheduling window or malformed date strings
- **Invalid Time Slot**: Values not matching the three predefined options
- **Missing Fields**: Any required field left empty

### Database Errors
- **Connection Failures**: Handle SQLite connection issues gracefully
- **Constraint Violations**: Manage database constraint errors with user-friendly messages
- **Disk Space**: Handle insufficient storage space for database operations

### HTTP Errors
- **404 Errors**: Redirect to main page for invalid routes
- **500 Errors**: Log server errors and display generic error message to users
- **CSRF Protection**: Implement basic form protection against cross-site request forgery

## Testing Strategy

### Dual Testing Approach

The system will use both unit testing and property-based testing to ensure comprehensive coverage:

**Unit Testing**:
- Test specific examples of valid and invalid inputs
- Test database initialization and schema creation
- Test individual route handlers with known data
- Test error conditions and edge cases

**Property-Based Testing**:
- Use Hypothesis library for Python property-based testing
- Configure each property test to run minimum 100 iterations
- Test universal properties across randomly generated inputs
- Each property test will be tagged with format: '**Feature: mobile-shift-management, Property {number}: {property_text}**'

**Testing Framework**: pytest with Hypothesis for property-based testing

### Test Coverage Areas

1. **Input Validation Testing**
   - Property tests for name length validation
   - Unit tests for specific edge cases (empty strings, special characters)

2. **Database Operations Testing**
   - Property tests for data persistence and retrieval
   - Unit tests for database initialization and error handling

3. **Display Logic Testing**
   - Property tests for sorting and completeness
   - Unit tests for empty database scenarios

4. **Delete Operations Testing**
   - Property tests for delete consistency
   - Unit tests for deleting non-existent records

5. **Integration Testing**
   - End-to-end workflow tests
   - Mobile interface compatibility tests