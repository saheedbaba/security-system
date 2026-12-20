# State-Based Filtering Architecture - Implementation Guide

## Overview
This document outlines the state-based filtering architecture implemented to segregate data by state. Users can only see information within their assigned state, while super admins have access to all states.

## Database Changes

### New Foreign Keys Added
All tables now have a `state_id` foreign key (nullable):
- `users` → `states`
- `guards` → `states`
- `clients` → `states`
- `client_sites` → `states` (existing)
- `guard_deployments` → `states`
- `guard_vettings` → `states`
- `surveys` → `states`
- `contracts` → `states`

### Migration Files
1. `2026_07_14_000001_add_state_id_to_users_table.php`
2. `2026_07_14_000002_add_state_id_to_guards_table.php`
3. `2026_07_14_000003_add_state_id_to_clients_table.php`
4. `2026_07_14_000004_add_state_id_to_guard_deployments_table.php`
5. `2026_07_14_000005_add_state_id_to_guard_vettings_table.php`
6. `2026_07_14_000006_add_state_id_to_surveys_table.php`
7. `2026_07_14_000007_add_state_id_to_contracts_table.php`
8. `2026_07_14_000008_populate_existing_state_ids.php` - Populates existing records with default state

## Model Changes

### New Trait: `ApplyStateFilter`
Location: `app/Traits/ApplyStateFilter.php`

**Methods:**
- `applyStateFilter($query, $stateIdParameter = null)` - Applies state filtering to queries
- `getFilterableStates()` - Returns states user can access
- `canAccessState($stateId)` - Checks if user can access a state

### Updated Models
All models now include:
- `state()` relationship
- `scopeByUserState()` scope for filtering
- Updated `$fillable` array with `state_id`

**Models Updated:**
- `User`
- `Guard`
- `Client`
- `GuardDeployment`
- `GuardVetting`
- `Survey`
- `Contract`
- `State` - Added reverse relationships

## Authorization Rules

### Non-Super-Admin Users
- Can only see data for their assigned state
- Cannot view or create data for other states
- `state_id` is automatically set to their own state when creating records

### Super Admin Users
- Can see all data across all states
- Can filter by state via query parameter `state_filter`
- Can assign other users to states

## Usage in Controllers

### Step 1: Import the Trait
```php
use App\Traits\ApplyStateFilter;

class YourController extends Controller
{
    use ApplyStateFilter;
}
```

### Step 2: Apply Filtering in Methods
```php
public function index(Request $request)
{
    $query = YourModel::query();
    
    // Apply state filter
    $query = $this->applyStateFilter($query, 'state_filter');
    
    $records = $query->paginate();
    $states = $this->getFilterableStates();
    $selectedState = request()->get('state_filter', auth()->user()->state_id);
    
    return view('your-view', compact('records', 'states', 'selectedState'));
}
```

### Step 3: Pass Filtering Data to Views
Views should receive:
- `$states` - Available states for dropdown
- `$selectedState` - Currently selected state

## View Changes Needed

### Add State Filter Dropdown for Super Admins
```blade
@if(auth()->user()->hasRole('super_admin'))
    <form method="GET" class="inline">
        <select name="state_filter" onchange="this.form.submit()" class="px-4 py-2 border rounded">
            <option value="">All States</option>
            @foreach($states as $state)
                <option value="{{ $state->id }}" {{ request('state_filter') == $state->id ? 'selected' : '' }}>
                    {{ $state->name }}
                </option>
            @endforeach
        </select>
    </form>
@endif
```

## Controllers Updated

### GuardController
- `index()` - Filters guards by state
- `deployments()` - Filters deployments by state
- `showBulkAssignmentForm()` - Shows only guards and clients from user's state
- `storeBulkAssignment()` - Validates state access before deployment

### ClientController
- `index()` - Filters clients by state
- `store()` - Automatically assigns state to new clients

## Security Considerations

1. **State Validation**: Always validate that the user has access to the state they're trying to modify
2. **Relationships**: Use eager loading to avoid N+1 queries when filtering
3. **Authorization**: Use the `canAccessState()` method before showing edit/delete forms
4. **Audit**: Log state-based access for compliance

## Usage Examples

### Example 1: List All Guards for User's State
```php
$guards = Guard::where('state_id', auth()->user()->state_id)->get();
```

### Example 2: Super Admin Filters by State
```php
$query = Guard::query();
if (request()->filled('state_filter')) {
    $query->where('state_id', request('state_filter'));
}
$guards = $query->get();
```

### Example 3: Create Record with State
```php
$user = auth()->user();
Client::create([
    'name' => 'Client Name',
    'state_id' => $user->state_id,
]);
```

## Migration Instructions

1. Run migrations:
```bash
php artisan migrate
```

2. Existing records will be assigned to the default state (Lagos - state_id 1)
3. Manually verify and adjust state assignments as needed
4. Update user state assignments in the users table

## Future Enhancements

1. Add state selector to User creation form
2. Create Dashboard state summary view
3. Add state-based permissions/policies
4. Create audit logs for cross-state access
5. Add state-based search/filtering UI to all list views

## Troubleshooting

### Issue: Users can't see any data
**Solution**: Check that `state_id` is populated in users table

### Issue: Super admin can't see all data
**Solution**: Ensure user has `super_admin` role. Check role assignment.

### Issue: State filter not working
**Solution**: Ensure `state_filter` query parameter is being passed correctly

## Next Steps

1. ✅ Run migrations
2. ⏳ Update all remaining controllers (SurveyController, VettingController, etc.)
3. ⏳ Add state filter UI to list views
4. ⏳ Test all filtering workflows
5. ⏳ Update user assignment forms to include state selector
6. ⏳ Create state-based dashboard views
