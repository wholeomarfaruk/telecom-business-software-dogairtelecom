# Device Registration Approval System Documentation

## Overview

This is a real-time Device Registration Approval System for a telecom automation platform. It allows Android devices to request registration, displays them in an admin panel for approval, and securely returns authentication data for future WebSocket communication.

**Key Features:**
- Real-time device registration requests
- Admin approval/rejection/blocking with Livewire UI
- Secure token and secret key generation on approval
- Device status polling for Android apps
- Full audit logging
- Badge system for online/offline and approval status

---

## System Architecture

### Flow Diagram

```
Android App                 Server                    Admin Panel
   |                            |                           |
   ├─ POST /register-request → [Save Device]               |
   |  (device_uid, name, etc)   [status=pending]           |
   |                            |                           |
   |                            ├─ Real-time update → [Livewire Component]
   |                            |                      [List showing pending]
   |                            |                           |
   |  Poll GET /status    ←─────┤                      (Admin clicks Approve)
   |  every 5-10 sec      │     │                           │
   |  while status=pending│     │                      [Generate tokens]
   |                      └─────┤─ POST /admin/device/approve/{id}
   |                            │  [status=active]         |
   |  ←─ next poll returns token│  [api_token, secret_key]|
   |  ←─ status=active         |                           |
   |                            |                           |
   └─ Ready for WebSocket ←─────┘
      (use token + secret_key)
```

---

## Database Schema

### Devices Table

```sql
CREATE TABLE devices (
  id BIGINT PRIMARY KEY,
  device_name VARCHAR(255) NOT NULL,
  device_uid VARCHAR(255) UNIQUE NOT NULL,
  device_model VARCHAR(255) NOT NULL,
  device_brand VARCHAR(255) NOT NULL,
  os_version VARCHAR(255) NOT NULL,
  app_version VARCHAR(255) NOT NULL,
  status ENUM('pending', 'active', 'rejected', 'blocked') DEFAULT 'pending',
  is_online BOOLEAN DEFAULT TRUE,
  last_ip VARCHAR(45),
  last_seen_at TIMESTAMP NULL,
  api_token VARCHAR(64) UNIQUE NULL,
  secret_key VARCHAR(64) NULL,
  approved_at TIMESTAMP NULL,
  rejected_at TIMESTAMP NULL,
  blocked_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  deleted_at TIMESTAMP NULL
);
```

**Fields:**
- `device_name`: Human-readable device name
- `device_uid`: Unique identifier (must be globally unique)
- `device_model`, `device_brand`: Device specifications
- `os_version`, `app_version`: OS and app versions
- `status`: Current approval status
- `is_online`: Track if device is currently online
- `last_ip`: Client IP from last request
- `last_seen_at`: Last activity timestamp
- `api_token`: Generated on approval (64-char hex)
- `secret_key`: Additional security layer (64-char hex)
- `approved_at`, `rejected_at`, `blocked_at`: Audit timestamps

---

## API Endpoints

### 1. Device Registration Request (Public)

**Endpoint:** `POST /api/device/register-request`

**No authentication required**

**Request Body:**
```json
{
  "device_name": "John's Android Phone",
  "device_uid": "unique-device-id-12345",
  "device_model": "Pixel 6",
  "device_brand": "Google",
  "os_version": "12.0",
  "app_version": "1.0.0"
}
```

**Success Response (202 Accepted):**
```json
{
  "status": "waiting_for_approval",
  "message": "Device registration request received. Waiting for admin approval.",
  "device_id": 1
}
```

**Error Response (422 Validation Failed):**
```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "device_uid": ["The device_uid has already been taken."]
  }
}
```

**cURL Example:**
```bash
curl -X POST http://localhost/api/device/register-request \
  -H "Content-Type: application/json" \
  -d '{
    "device_name": "Test Phone",
    "device_uid": "device-uid-001",
    "device_model": "Pixel 6",
    "device_brand": "Google",
    "os_version": "12.0",
    "app_version": "1.0.0"
  }'
```

---

### 2. Check Device Status (Public - Polling)

**Endpoint:** `GET /api/device/status`

**Query Parameters:**
- `device_uid` (required): The unique device identifier

**No authentication required**

**Pending Response (202 Accepted):**
```json
{
  "status": "pending",
  "message": "Waiting for admin approval",
  "is_online": true
}
```

**Approved Response (200 OK):**
```json
{
  "status": "active",
  "message": "Registration approved. Ready for WebSocket connection.",
  "is_online": true,
  "device_id": 1,
  "token": "a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6",
  "secret_key": "z9y8x7w6v5u4t3s2r1q0p9o8n7m6l5k4j3i2h1g0f9e8d7c6b5a4"
}
```

**Rejected Response (403 Forbidden):**
```json
{
  "status": "rejected",
  "message": "Registration was rejected",
  "is_online": true
}
```

**Blocked Response (403 Forbidden):**
```json
{
  "status": "blocked",
  "message": "Device is blocked",
  "is_online": false
}
```

**Not Found Response (404):**
```json
{
  "status": "error",
  "message": "Device not found"
}
```

**cURL Examples:**
```bash
# Check status (pending)
curl -X GET "http://localhost/api/device/status?device_uid=device-uid-001"

# Check status (approved - with auth for WebSocket)
curl -X GET "http://localhost/api/device/status?device_uid=device-uid-001" \
  -H "Authorization: Bearer token-from-response"
```

**Android Implementation (Polling):**
```kotlin
// Poll every 5-10 seconds while status is pending
val pollingJob = scope.launch {
    while (isActive) {
        val response = api.getDeviceStatus(deviceUid)
        
        when (response.status) {
            "active" -> {
                // Device approved! Store tokens
                prefs.storeToken(response.token)
                prefs.storeSecretKey(response.secret_key)
                prefs.storeDeviceId(response.device_id)
                break // Stop polling
            }
            "rejected", "blocked" -> {
                showError("Registration ${response.status}")
                break
            }
            "pending" -> {
                showStatus("Waiting for admin approval...")
                delay(5000) // Wait 5 seconds before next poll
            }
        }
    }
}
```

---

### 3. Admin - Approve Device

**Endpoint:** `POST /api/admin/device/approve/{id}`

**Authentication:** `Bearer {admin-token}`

**Route Name:** `api.admin.device.approve`

**Required Permission:** `approve-devices`

**URL Parameter:**
- `id`: Device ID

**Success Response (200 OK):**
```json
{
  "status": "approved",
  "message": "Device approved successfully",
  "device": {
    "id": 1,
    "device_name": "John's Android Phone",
    "device_uid": "device-uid-001",
    "status": "active"
  }
}
```

**Error Response (400):**
```json
{
  "status": "error",
  "message": "Device is not in pending status"
}
```

**Unauthorized Response (403):**
```json
{
  "status": "error",
  "message": "Unauthorized"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost/api/admin/device/approve/1 \
  -H "Authorization: Bearer admin-user-token" \
  -H "Content-Type: application/json"
```

---

### 4. Admin - Reject Device

**Endpoint:** `POST /api/admin/device/reject/{id}`

**Authentication:** `Bearer {admin-token}`

**Route Name:** `api.admin.device.reject`

**Required Permission:** `approve-devices`

**Success Response (200 OK):**
```json
{
  "status": "rejected",
  "message": "Device rejected"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost/api/admin/device/reject/1 \
  -H "Authorization: Bearer admin-user-token" \
  -H "Content-Type: application/json"
```

---

### 5. Admin - Block Device

**Endpoint:** `POST /api/admin/device/block/{id}`

**Authentication:** `Bearer {admin-token}`

**Route Name:** `api.admin.device.block`

**Required Permission:** `approve-devices`

**Success Response (200 OK):**
```json
{
  "status": "blocked",
  "message": "Device blocked"
}
```

**cURL Example:**
```bash
curl -X POST http://localhost/api/admin/device/block/1 \
  -H "Authorization: Bearer admin-user-token" \
  -H "Content-Type: application/json"
```

---

## Admin Panel Usage

### Access Device Management

1. Navigate to: `/admin/devices`
2. You'll see a table with all devices and their status

### Features

**Search:**
- Search by device name
- Search by device UID
- Search by IP address
- Search is live-updated (debounced)

**Device List Columns:**
- Device Name
- Device UID
- Model/Brand
- OS & App Version
- IP Address
- Status Badge (Pending/Active/Rejected/Blocked)
- Online Status (Green dot = Online, Red dot = Offline)
- Last Seen Timestamp
- View Button

**Device Details Modal:**

Click "View" on any device to open a detailed modal showing:
- Full device information
- Status badge
- All timestamps (created, approved, rejected, blocked)
- Action buttons based on current status

**Admin Actions:**

- **For Pending Devices:** ✅ Approve | ❌ Reject buttons
- **For Active Devices:** 🚫 Block button
- **For Rejected/Blocked Devices:** View only

**UX Features:**
- Loading spinner with "Approving..." text during API call
- Toast notifications for success/error
- Real-time list refresh after action
- Auto-close modal after approval/rejection

---

## Setup Instructions

### 1. Run Migration

```bash
# Create the devices table
php artisan migrate

# To rollback:
php artisan migrate:rollback
```

### 2. Set Up Permissions (if using Spatie/Permission)

```bash
php artisan tinker

# In tinker:
$permission = \Spatie\Permission\Models\Permission::create(['name' => 'approve-devices']);
$adminRole = \Spatie\Permission\Models\Role::findByName('admin');
$adminRole->givePermissionTo($permission);
```

Or create a Seeder:

```php
// database/seeders/DevicePermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DevicePermissionSeeder extends Seeder
{
    public function run()
    {
        Permission::create(['name' => 'approve-devices']);
        
        $adminRole = Role::findByName('admin');
        if ($adminRole) {
            $adminRole->givePermissionTo('approve-devices');
        }
    }
}

// Run: php artisan db:seed --class=DevicePermissionSeeder
```

### 3. Set Up Audit Logging

Create a new channel in `config/logging.php`:

```php
'audit' => [
    'driver' => 'single',
    'path' => storage_path('logs/audit-' . date('Y-m-d') . '.log'),
    'level' => 'info',
],
```

---

## Testing Workflows

### Workflow 1: Complete Registration Flow

#### Step 1: Android sends registration request

```bash
curl -X POST http://localhost/api/device/register-request \
  -H "Content-Type: application/json" \
  -d '{
    "device_name": "Test Device 001",
    "device_uid": "test-device-001-unique",
    "device_model": "Samsung Galaxy S21",
    "device_brand": "Samsung",
    "os_version": "12.0",
    "app_version": "1.5.0"
  }'
```

Response:
```json
{
  "status": "waiting_for_approval",
  "message": "Device registration request received. Waiting for admin approval.",
  "device_id": 1
}
```

#### Step 2: Android polls status (shouldn't get token yet)

```bash
curl -X GET "http://localhost/api/device/status?device_uid=test-device-001-unique"
```

Response:
```json
{
  "status": "pending",
  "message": "Waiting for admin approval",
  "is_online": true
}
```

#### Step 3: Admin approves via Livewire UI

1. Login to `/admin/devices`
2. Click "View" on the pending device
3. Click "✅ Approve" button
4. See success toast notification
5. Device list refreshes, showing status as "active"

Or via API (if admin has token):
```bash
curl -X POST http://localhost/api/admin/device/approve/1 \
  -H "Authorization: Bearer your-admin-token" \
  -H "Content-Type: application/json"
```

#### Step 4: Android polls again (gets tokens)

```bash
curl -X GET "http://localhost/api/device/status?device_uid=test-device-001-unique"
```

Response:
```json
{
  "status": "active",
  "message": "Registration approved. Ready for WebSocket connection.",
  "is_online": true,
  "device_id": 1,
  "token": "a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6",
  "secret_key": "z9y8x7w6v5u4t3s2r1q0p9o8n7m6l5k4j3i2h1g0f9e8d7c6b5a4"
}
```

#### Step 5: Android stores tokens and connects to WebSocket

App now has:
- `device_id`: 1
- `token`: a1b2c3d4e5f6...
- `secret_key`: z9y8x7w6v5u4t3...

Ready for WebSocket connection with these credentials.

---

### Workflow 2: Rejection Flow

```bash
# 1. Device requests
curl -X POST http://localhost/api/device/register-request \
  -H "Content-Type: application/json" \
  -d '{
    "device_name": "Malicious Device",
    "device_uid": "malicious-001",
    "device_model": "Unknown",
    "device_brand": "Unknown",
    "os_version": "11.0",
    "app_version": "0.0.1"
  }'

# 2. Device polls (pending)
curl -X GET "http://localhost/api/device/status?device_uid=malicious-001"

# 3. Admin rejects via UI or API
curl -X POST http://localhost/api/admin/device/reject/2 \
  -H "Authorization: Bearer your-admin-token"

# 4. Device polls again (gets rejection)
curl -X GET "http://localhost/api/device/status?device_uid=malicious-001"

# Response:
{
  "status": "rejected",
  "message": "Registration was rejected",
  "is_online": true
}
```

---

### Workflow 3: Blocking Active Device

```bash
# Device gets approved first (as in Workflow 1)

# Later, if device is compromised:
curl -X POST http://localhost/api/admin/device/block/1 \
  -H "Authorization: Bearer your-admin-token"

# Next time device polls:
curl -X GET "http://localhost/api/device/status?device_uid=test-device-001-unique"

# Response:
{
  "status": "blocked",
  "message": "Device is blocked",
  "is_online": false
}
```

---

## Code Examples

### Device Model Methods

```php
$device = Device::find(1);

// Check status
$device->isPending();    // bool
$device->isActive();     // bool
$device->isRejected();   // bool
$device->isBlocked();    // bool
$device->isOnline();     // bool

// Perform actions
$device->approve();      // Generates tokens, sets status to 'active'
$device->reject();       // Sets status to 'rejected'
$device->block();        // Sets status to 'blocked'

// Update tracking
$device->updateLastSeen('192.168.1.100');  // Update IP and timestamp
$device->setOnline();    // Mark as online
$device->setOffline();   // Mark as offline

// Get badge classes
$device->status_badge;   // 'success', 'warning', 'danger', etc.
$device->online_badge;   // 'success' or 'secondary'
```

### Using Action Classes

```php
use App\Actions\Device\ApproveDeviceAction;
use App\Actions\Device\RejectDeviceAction;
use App\Actions\Device\BlockDeviceAction;

$device = Device::find(1);
$admin = Auth::user();

// Approve
$action = new ApproveDeviceAction();
$action->execute($device, $admin);

// Reject
$action = new RejectDeviceAction();
$action->execute($device, $admin);

// Block
$action = new BlockDeviceAction();
$action->execute($device, $admin);
```

### Livewire Component Methods

```php
// In the Devices Livewire component:

// Search and load
$this->loadDevices();
$this->updatedSearch();

// View details
$this->viewDevice($deviceId);
$this->closeDetailModal();

// Actions
$this->approveDevice($deviceId);
$this->rejectDevice($deviceId);
$this->blockDevice($deviceId);

// Badge classes
$this->getStatusBadgeClass($status);
$this->getOnlineBadgeClass($isOnline);
```

---

## Security Considerations

### Token Generation

- **API Token**: 64-character hex string (256 bits)
- **Secret Key**: 64-character hex string (256 bits)
- Generated using `random_bytes()` on approval
- Stored in database for later retrieval
- Should be transmitted over HTTPS only

### Authentication

- Admin approval requires Sanctum authentication
- Use `auth:sanctum` middleware on admin endpoints
- Verify user has `approve-devices` permission
- All admin actions logged for audit trail

### IP Tracking

- Last IP is tracked and updated on polling
- Can be used to detect suspicious activity
- Consider implementing IP validation

### Recommendations

1. **Always use HTTPS** in production
2. **Implement rate limiting** on registration endpoint
3. **Use database encryption** for sensitive fields in production
4. **Implement device verification** (e.g., device fingerprinting)
5. **Add 2FA** for admin approvals on high-security systems
6. **Regularly audit logs** for suspicious patterns
7. **Set token expiry** if needed (implement token refresh)
8. **Validate IP addresses** against known ranges

---

## Troubleshooting

### Device stays "pending" forever
- Check if migration ran: `php artisan migrate:status`
- Verify admin user has `approve-devices` permission
- Check audit logs: `storage/logs/audit-*.log`

### Getting "Unauthorized" on admin endpoints
- Ensure user has `approve-devices` permission
- Check token is valid (Sanctum token)
- Verify `auth:sanctum` middleware is applied

### Device not showing in list
- Check device table exists: `php artisan tinker` → `Device::all()`
- Verify search query (case-sensitive except device_name)
- Check soft deletes: `Device::withTrashed()->all()`

### Tokens not generating on approval
- Check Device model `approve()` method
- Verify `random_bytes()` is available (PHP 7+)
- Check database for null values in `api_token` field

### Toast notifications not showing
- Ensure Livewire is properly configured
- Check browser console for errors
- Verify toast component exists in your layout

---

## Files Created

```
app/
  Models/Device.php                          - Device model with all logic
  Http/Controllers/Api/
    DeviceRegistrationController.php         - Registration endpoint
    DeviceStatusController.php               - Status polling endpoint
    Admin/DeviceApprovalController.php       - Admin approval endpoints
  Livewire/Admin/Devices/Devices.php         - Admin UI component
  Actions/Device/
    ApproveDeviceAction.php                  - Approve logic
    RejectDeviceAction.php                   - Reject logic
    BlockDeviceAction.php                    - Block logic

database/
  migrations/
    2026_02_16_090000_create_devices_table.php

resources/views/livewire/admin/devices/devices.blade.php

routes/
  api.php                                    - API routes
  admin.php                                  - Admin routes
```

---

## Next Steps

1. **WebSocket Integration**: Use the token and secret_key to establish secure WebSocket connections
2. **Device Fingerprinting**: Add hardware identifiers for additional security
3. **Geolocation Tracking**: Track device location and detect suspicious changes
4. **Batch Operations**: Add bulk approve/reject in admin UI
5. **Device Groups**: Organize devices by type/location
6. **Push Notifications**: Notify devices of approval status immediately
7. **Token Rotation**: Implement periodic token refresh
8. **Rate Limiting**: Prevent registration spam

---

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review audit logs in `storage/logs/`
3. Check Laravel error logs in `storage/logs/laravel.log`
4. Verify all migrations have run
