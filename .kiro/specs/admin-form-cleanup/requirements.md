# Requirements Document

## Introduction

This feature involves cleaning up and improving the car listing plugin's admin interface for adding new vehicles. The goal is to remove unnecessary fields and improve the Japanese localization to make the form more user-friendly and relevant for the target use case.

## Requirements

### Requirement 1

**User Story:** As an admin user, I want a cleaner vehicle information form without irrelevant fields, so that I can focus on the essential vehicle data entry.

#### Acceptance Criteria

1. WHEN viewing the Vehicle Information meta box THEN the car class field SHALL be removed
2. WHEN saving vehicle data THEN the system SHALL continue to function without the car class field
3. WHEN displaying existing vehicles THEN vehicles with existing car class data SHALL still display correctly

### Requirement 2

**User Story:** As an admin user, I want a simplified body information section without unnecessary dimensional fields, so that data entry is faster and more focused.

#### Acceptance Criteria

1. WHEN viewing the Body Information meta box THEN 4 specific dimensional fields SHALL be removed
2. WHEN saving body information THEN the system SHALL continue to function without the removed fields
3. WHEN displaying existing vehicles THEN vehicles with existing dimensional data SHALL still display correctly

### Requirement 3

**User Story:** As a Japanese admin user, I want warranty period labels in Japanese, so that the interface is fully localized and easier to understand.

#### Acceptance Criteria

1. WHEN viewing the Warranty Information meta box THEN warranty period labels SHALL be displayed in Japanese
2. WHEN saving warranty information THEN the Japanese labels SHALL be properly associated with the correct fields
3. WHEN displaying warranty information on the frontend THEN the data SHALL be displayed correctly regardless of the label language used during entry