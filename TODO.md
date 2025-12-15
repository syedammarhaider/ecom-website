# Task: Unify Vendor Registration in RoleAuthController

## Plan

### 1. Update RoleAuthController registration method
- Extend validation for vendor fields:
  - full_name, phone, address, id_number, business_name, business_type, gst_number, business_category, bank_account_no, payment_method, image (if applicable)
- When role is 'vendor', create a record in Vendor model instead of User model.
- For user/admin, keep current User model creation unchanged.
- Login vendor with appropriate guard if needed.
- Redirect accordingly after registration.

### 2. Update vendor registration form (resources/views/auth/register-vendor.blade.php)
- Ensure form posts to RoleAuthController register route (/register/vendor POST).
- Add input fields for all required vendor fields.
- Display validation errors and session messages.

### 3. Refactor VendorController
- Remove or disable register method to avoid conflicting vendor registration logic.
- Keep other vendor functions (login, profile, orders) unchanged.

### 4. Verify config/auth.php
- Check vendor guard/provider is configured properly for authentication.
- Ensure login mechanisms remain unaffected.

### 5. Testing
- Test vendor registration end-to-end.
- Verify user and admin registration/login still work without issues.

## Next steps
- Implement each step.
- Confirm and test after implementation.
- Ready to proceed with code changes as per plan.
