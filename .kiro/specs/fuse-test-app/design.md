# Design Document

## Overview

The Fuse Test Application will be a comprehensive testing suite for the Fuse static analysis package. It consists of multiple Livewire components designed to test all 8 validation checks that Fuse performs. The application will include both correctly implemented components (control group) and intentionally flawed components (test cases) to validate Fuse's detection capabilities.

The application will be built using Laravel Livewire Volt (functional components) to match the existing application structure, and will include a simple Todo application as a realistic testing scenario.

## Architecture

### Component Structure

The test application will be organized into the following component categories:

1. **Control Components** - Correctly implemented components that should pass all Fuse checks
2. **Error Components** - Components with intentional errors to test Fuse detection
3. **Todo Application** - A realistic multi-component application for comprehensive testing

### Directory Structure

```
resources/views/livewire/
├── fuse-tests/
│   ├── control/
│   │   ├── simple-form.blade.php          # Basic wire:model and wire:click
│   │   ├── event-dispatcher.blade.php     # Correct event dispatching
│   │   └── alpine-integration.blade.php   # Proper $wire usage
│   ├── errors/
│   │   ├── broken-bindings.blade.php      # Invalid wire:model/wire:click
│   │   ├── bad-events.blade.php           # Event/listener mismatches
│   │   ├── method-issues.blade.php        # Visibility and signature problems
│   │   └── dead-code.blade.php            # Unused properties/methods
│   └── todo/
│       ├── todo-list.blade.php            # Main todo component
│       ├── todo-item.blade.php            # Individual todo item
│       └── todo-form.blade.php            # Add/edit todo form
```

## Components and Interfaces

### Control Components

#### 1. Simple Form Component (`simple-form.blade.php`)
- **Purpose**: Demonstrate correct wire:model and wire:click usage
- **Properties**: `$name`, `$email`, `$message`
- **Methods**: `submit()`, `clear()`, `validateInput()`
- **Features**: Basic form with validation, proper property bindings

#### 2. Event Dispatcher Component (`event-dispatcher.blade.php`)
- **Purpose**: Show correct event dispatching and listening
- **Properties**: `$status`, `$data`
- **Methods**: `sendNotification()`, `handleResponse()`
- **Events**: Dispatches `notification-sent` with proper parameters
- **Listeners**: Listens for `external-update` event

#### 3. Alpine Integration Component (`alpine-integration.blade.php`)
- **Purpose**: Demonstrate proper $wire usage in Alpine.js
- **Properties**: `$count`, `$items`, `$isVisible`
- **Methods**: `increment()`, `toggle()`, `addItem()`
- **Features**: Alpine.js interactions with $wire calls

### Error Components

#### 1. Broken Bindings Component (`broken-bindings.blade.php`)
- **Intentional Errors**:
  - `wire:model="nonExistentProperty"`
  - `wire:click="missingMethod"`
  - `$wire.undefinedProperty` in Alpine
  - `wire:model="user.invalidNested"`

#### 2. Bad Events Component (`bad-events.blade.php`)
- **Intentional Errors**:
  - Dispatch event with typo: `dispatch('userRegistred')` vs listener `userRegistered`
  - Parameter count mismatch: dispatch 3 params, listener expects 2
  - Alpine event mismatch: `$dispatch('wrong-event')`

#### 3. Method Issues Component (`method-issues.blade.php`)
- **Intentional Errors**:
  - `wire:click="privateMethod"` (calling private method)
  - Method requiring parameters without providing them
  - Computed property referenced as `$wire.getFooProperty` instead of `$wire.foo`
  - Misspelled lifecycle hook: `updatedFoo` vs `updatingFoo`

#### 4. Dead Code Component (`dead-code.blade.php`)
- **Intentional Issues**:
  - Public properties never used in template
  - Public methods never called via wire
  - Template references to non-existent properties

### Todo Application Components

#### 1. Todo List Component (`todo-list.blade.php`)
- **Properties**: `$todos`, `$filter`, `$showCompleted`
- **Methods**: `addTodo()`, `toggleFilter()`, `clearCompleted()`
- **Events**: Listens for `todo-updated`, `todo-deleted`
- **Features**: List management, filtering, bulk operations

#### 2. Todo Item Component (`todo-item.blade.php`)
- **Properties**: `$todo`, `$isEditing`
- **Methods**: `toggle()`, `startEdit()`, `save()`, `delete()`
- **Events**: Dispatches `todo-updated`, `todo-deleted`
- **Features**: Individual item management, inline editing

#### 3. Todo Form Component (`todo-form.blade.php`)
- **Properties**: `$title`, `$description`, `$priority`
- **Methods**: `submit()`, `reset()`, `validateForm()`
- **Events**: Dispatches `todo-created`
- **Features**: Form validation, priority selection

## Data Models

### Todo Model Structure
```php
// For component properties
$todo = [
    'id' => int,
    'title' => string,
    'description' => string,
    'completed' => bool,
    'priority' => string, // 'low', 'medium', 'high'
    'created_at' => string,
    'updated_at' => string
];
```

### Component State Models
```php
// Form states
$formData = [
    'name' => string,
    'email' => string,
    'message' => string,
    'errors' => array
];

// Event data structures
$eventPayload = [
    'type' => string,
    'data' => mixed,
    'timestamp' => string
];
```

## Error Handling

### Validation Strategy
- Use Livewire's built-in validation attributes (`#[Validate]`)
- Implement custom validation methods for complex rules
- Provide clear error messages for user feedback
- Handle edge cases gracefully

### Error Scenarios for Testing
1. **Binding Errors**: Non-existent properties, incorrect nesting
2. **Method Errors**: Visibility issues, parameter mismatches
3. **Event Errors**: Name typos, parameter count mismatches
4. **Alpine Errors**: Incorrect $wire references, event misalignment

## Testing Strategy

### Fuse Validation Testing
1. **Positive Tests**: Run Fuse on control components, expect zero errors
2. **Negative Tests**: Run Fuse on error components, verify specific errors are caught
3. **Integration Tests**: Run Fuse on complete todo application
4. **Regression Tests**: Ensure Fuse doesn't produce false positives

### Test Execution Plan
1. Create all components with proper documentation
2. Run `php artisan fuse:check` on individual components
3. Verify expected errors are detected in error components
4. Confirm no false positives in control components
5. Test complete application analysis

### Expected Fuse Outputs
- Control components: Clean analysis with no errors
- Error components: Specific, documented errors for each intentional issue
- Todo application: Mixed results showing both correct and problematic patterns

## Implementation Considerations

### Livewire Volt Usage
- All components will use functional Volt syntax
- Maintain consistency with existing application structure
- Leverage Volt's attribute-based validation
- Use proper layout inheritance

### Alpine.js Integration
- Include realistic $wire usage patterns
- Test both correct and incorrect Alpine implementations
- Demonstrate event handling between Alpine and Livewire
- Show proper reactive data binding

### Route Integration
- Create routes for accessing test components
- Implement navigation between different test scenarios
- Provide a dashboard for running different tests
- Include links to view Fuse analysis results

### Documentation
- Each component will include inline comments explaining its purpose
- Error components will document expected Fuse findings
- Provide README with testing instructions
- Include examples of running Fuse commands