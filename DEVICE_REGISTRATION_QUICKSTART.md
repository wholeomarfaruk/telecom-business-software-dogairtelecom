# Device Registration System - Quick Start Guide

## 🚀 Quick Setup (5 minutes)

### 1. Run Migration
```bash
php artisan migrate
```

### 2. Create Permission
```bash
php artisan tinker
Spatie\Permission\Models\Permission::create(['name' => 'approve-devices']);
$role = Spatie\Permission\Models\Role::findByName('admin');
$role->givePermissionTo('approve-devices');
exit
```

### 3. Access Admin Panel
- Go to `/admin/devices`
- View pending device requests
- Click "View" to approve/reject/block

---

## 📱 API Quick Reference

### Android: Register Device
```bash
POST /api/device/register-request
{
  "device_name": "My Phone",
  "device_uid": "unique-id-123",
  "device_model": "Pixel 6",
  "device_brand": "Google",
  "os_version": "12.0",
  "app_version": "1.0.0"
}
```

### Android: Poll Status (every 5-10 sec)
```bash
GET /api/device/status?device_uid=unique-id-123
```

Response when approved:
```json
{
  "status": "active",
  "token": "your-api-token-here",
  "secret_key": "your-secret-key-here",
  "device_id": 1
}
```

### Admin: Approve Device
```bash
POST /api/admin/device/approve/{device_id}
Header: Authorization: Bearer {admin-token}
```

---

## 📊 Database Fields

| Field | Type | Note |
|-------|------|------|
| device_uid | String, Unique | Android app identifier |
| status | Enum | pending, active, rejected, blocked |
| api_token | String | Generated on approval |
| secret_key | String | Generated on approval |
| is_online | Boolean | Track online status |
| last_ip | String | For audit trail |

---

## 🔐 Security

- Tokens are 64-char hex (256-bit)
- Generated dynamically on approval
- Use HTTPS in production
- Admin actions require permission & authentication
- All actions logged to `storage/logs/audit-*.log`

---

## 📁 Files Modified/Created

✅ Migration: `database/migrations/2026_02_16_090000_create_devices_table.php`
✅ Model: `app/Models/Device.php`
✅ Controllers: `app/Http/Controllers/Api/DeviceRegistrationController.php`
✅ Controllers: `app/Http/Controllers/Api/DeviceStatusController.php`
✅ Controllers: `app/Http/Controllers/Api/Admin/DeviceApprovalController.php`
✅ Component: `app/Livewire/Admin/Devices/Devices.php`
✅ View: `resources/views/livewire/admin/devices/devices.blade.php`
✅ Actions: `app/Actions/Device/ApproveDeviceAction.php`
✅ Actions: `app/Actions/Device/RejectDeviceAction.php`
✅ Actions: `app/Actions/Device/BlockDeviceAction.php`
✅ Routes: Updated `routes/api.php`
✅ Routes: Updated `routes/admin.php`

---

## 🎯 User Flow

```
1. Android App: POST /api/device/register-request
   ↓
2. Server: Save device with status=pending
   ↓
3. Admin Panel: See device in /admin/devices
   ↓
4. Admin: Click "View" → "Approve" button
   ↓
5. Server: Generate token & secret_key, status=active
   ↓
6. Android App: GET /api/device/status (next poll)
   ↓
7. Android App: Receive token, ready for WebSocket
```

---

## 🧪 Test It Now

```bash
# 1. Register device
curl -X POST http://localhost/api/device/register-request \
  -H "Content-Type: application/json" \
  -d '{
    "device_name":"Test","device_uid":"test-123",
    "device_model":"S21","device_brand":"Samsung",
    "os_version":"12","app_version":"1.0"}'

# 2. Check status (should be pending)
curl http://localhost/api/device/status?device_uid=test-123

# 3. Go to /admin/devices and approve it

# 4. Check status again (should now have token!)
curl http://localhost/api/device/status?device_uid=test-123
```

---

## 📝 Status Badges

- 🟡 Pending (yellow)
- 🟢 Active (green)
- 🔴 Rejected (red)
- ⚫ Blocked (dark)

---

## 🐛 Common Issues

| Issue | Solution |
|-------|----------|
| Migration fails | Run `php artisan migrate:refresh` |
| Permission error | Add `approve-devices` permission to admin role |
| Admin UI shows nothing | Check if logged in as admin with permission |
| Token not returned | Device must be approved first |

---

## 📚 Full Documentation

For complete details, see: `DEVICE_REGISTRATION_DOCS.md`

---

## 🔄 What's Next?

1. Implement WebSocket authentication using token + secret_key
2. Add device fingerprinting for security
3. Implement batch operations in admin UI
4. Add push notifications on approval
5. Create device monitoring dashboard
