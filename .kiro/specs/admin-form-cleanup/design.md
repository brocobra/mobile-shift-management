# Design Document

## Overview

This design outlines the modifications needed to clean up the car listing plugin's admin interface by removing unnecessary fields and improving Japanese localization. The changes will be made to the meta field definitions in the Admin class and will affect the display of meta boxes in the WordPress admin interface.

## Architecture

The plugin uses a centralized meta field configuration system through the `get_car_meta_fields()` method in the Admin class. This method returns an array of field definitions that are used by the meta box templates to render form fields. The changes will be made to this configuration array.

## Components and Interfaces

### Meta Field Configuration System
- **Location**: `car-listing-plugin/admin/class-admin.php`
- **Method**: `get_car_meta_fields()`
- **Purpose**: Defines all meta fields, their types, labels, and sections

### Meta Box Templates
- **Vehicle Info**: `car-listing-plugin/admin/partials/car-vehicle-info-meta-box.php`
- **Body Info**: `car-listing-plugin/admin/partials/car-body-info-meta-box.php`
- **Warranty Info**: `car-listing-plugin/admin/partials/car-warranty-info-meta-box.php`

## Data Models

### Current Field Structure
```php
'field_key' => array(
    'label' => 'Field Label',
    'type' => 'field_type',
    'options' => array(), // for select fields
    'section' => 'section_name'
)
```

### Fields to be Modified

#### Vehicle Information Section
- **Remove**: `_car_class` field (車両クラス with options: 軽自動車, コンパクトカー, etc.)
- **Reason**: Not relevant for truck-focused application

#### Body Information Section  
- **Remove**: 4 specific dimensional fields that need to be identified
- **Current body fields**:
  - `_car_body_shape` (ボディ形状)
  - `_car_body_manufacturer` (ボディメーカー)
  - `_car_body_specification` (ボディ仕様)
  - `_car_body_dimensions` (ボディ内寸)

#### Warranty Information Section
- **Modify**: `_car_warranty_period` field label from English to Japanese
- **Current**: `'label' => __( 'Warranty Period', 'car-listing-plugin' )`
- **New**: `'label' => '保証期間'`

## Error Handling

### Backward Compatibility
- Existing data for removed fields will remain in the database
- Frontend display logic already handles missing fields gracefully
- No data migration is required

### Field Removal Safety
- Meta box templates use `array_filter()` to only display fields that exist in the configuration
- Removing fields from configuration will automatically hide them from the admin interface
- Save functionality will continue to work for remaining fields

## Testing Strategy

### Manual Testing
1. **Admin Interface Testing**
   - Verify removed fields no longer appear in meta boxes
   - Confirm remaining fields display correctly
   - Test form submission with modified fields

2. **Data Integrity Testing**
   - Verify existing vehicle data still displays correctly
   - Confirm new vehicles can be saved without removed fields
   - Test that warranty period displays in Japanese

3. **Frontend Compatibility Testing**
   - Ensure frontend display still works with existing data
   - Verify new vehicles display correctly on frontend
   - Test that removed fields don't cause display issues

### Regression Testing
- Test all meta boxes still function correctly
- Verify image gallery functionality remains intact
- Confirm truck-specific fields continue to work

## Implementation Plan

### Phase 1: Remove Vehicle Class Field
1. Remove `_car_class` entry from `get_car_meta_fields()` array
2. Test admin interface to confirm field is hidden
3. Verify existing vehicles still display correctly

### Phase 2: Remove Body Information Fields
1. Identify the 4 specific body fields to remove
2. Remove entries from `get_car_meta_fields()` array
3. Test body information meta box functionality

### Phase 3: Update Warranty Period Label
1. Change `_car_warranty_period` label to Japanese
2. Test warranty information meta box display
3. Verify form submission works correctly

### Phase 4: Testing and Validation
1. Comprehensive testing of all meta boxes
2. Frontend display verification
3. Data integrity confirmation