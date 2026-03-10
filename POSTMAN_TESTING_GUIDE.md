# API Testing Guide

## Setup for Postman Testing

### 1. Import the Collection
- Open Postman
- Click **File** → **Import**
- Select `Campus-API.postman_collection.json`
- The collection will be imported with all endpoints pre-configured

### 2. Test Flow: Register → Login → Me → Dashboard → Logout

#### Step 1: Register a New User
1. In Postman, send **1. Register**
2. Modify the request body if needed:
   ```json
   {
     "name": "Your Name",
     "email": "your-email@example.com",
     "password": "password123",
     "password_confirmation": "password123",
     "role": "user",
     "status": "active"
   }
   ```
3. Expected Response: `201 Created`
   ```json
   {
     "user": {
       "id": 1,
       "name": "Your Name",
       "email": "your-email@example.com",
       "role": "user",
       "status": "active",
       ...
     },
     "token": "your_auth_token_here"
   }
   ```
4. **Copy the `token` value** and set it as a Postman variable:
   - In the response, right-click the token value and select "Set as variable" → create new variable `auth_token`
   - Or manually paste it in **Variables** tab: `auth_token` = `your_token`

#### Step 2: Login
1. Send **2. Login**
2. Request body:
   ```json
   {
     "email": "your-email@example.com",
     "password": "password123"
   }
   ```
3. Expected Response: `200 OK`
4. Save the returned token to `{{auth_token}}` variable

#### Step 3: Get Authenticated User
1. Send **3. Get Me (Authenticated)**
2. This automatically uses the `{{auth_token}}` variable in the Authorization header
3. Expected Response: `200 OK`
   ```json
   {
     "id": 1,
     "name": "Your Name",
     "email": "your-email@example.com",
     "role": "user",
     "status": "active"
   }
   ```

#### Step 4: Access Protected Dashboard
1. Send **4. Get Dashboard (Authenticated)**
2. Expected Response: `200 OK`
   ```json
   {
     "user": { ... },
     "dashboard": {
       "message": "Welcome to your dashboard",
       "stats": { ... }
     }
   }
   ```

#### Step 5: Logout
1. Send **5. Logout**
2. Expected Response: `200 OK`
   ```json
   {
     "message": "Logged out successfully"
   }
   ```

---

## Error Response Testing

### Validation Errors (422)

#### Register - Invalid Email
- Send: **Register - Invalid Email (422)**
- Expected: `422 Unprocessable Entity`
- Response includes validation errors

#### Register - Duplicate Email
- Send: **Register - Duplicate Email (422)**
- Expected: `422 Unprocessable Entity`
- This email was used in the first registration

#### Login - Wrong Password
- Send: **Login - Wrong Password (422)**
- Expected: `422 Unprocessable Entity`

### Authentication Errors (401)

#### Get Me - No Token
- Send: **Get Me - No Token (401)**
- Expected: `401 Unauthenticated`
- No Authorization header provided

#### Dashboard - No Token
- Send: **Dashboard - No Token (401)**
- Expected: `401 Unauthenticated`
- Protected route requires valid token

#### Dashboard - Invalid Token
- Send: **Dashboard - Invalid Token (401)**
- Expected: `401 Unauthenticated`
- Token is invalid/expired

---

## Variable Usage

The collection uses Postman variables:
- **`{{base_url}}`**: Default is `http://127.0.0.1:8000` (update if your server is on different port)
- **`{{auth_token}}`**: Automatically populated after register/login, used for authenticated requests

### To Update Base URL:
1. In Postman, click the variable icon (eye icon)
2. Find **base_url** in the list
3. Update the value if your server runs on a different address

---

## Running the API Server

Before testing, start the Laravel development server:
```bash
php artisan serve
```

Server will run at: `http://127.0.0.1:8000`

---

## Tips for Testing

1. **Always follow the order**: Register → Login → Me → Dashboard → Logout
2. **Save tokens**: After each login/register, save the token to the variable
3. **Check status codes**: Verify responses match expected status codes (201, 200, 422, 401)
4. **Read error messages**: Validation errors show which fields failed validation
5. **Test error cases**: Run the ERROR TESTS section to verify proper error handling

---

## Expected Success Flow

```
✅ Register (201) → Save Token
  ↓
✅ Login (200) → Save Token
  ↓
✅ Get Me (200) → See user details
  ↓
✅ Dashboard (200) → See dashboard data
  ↓
✅ Logout (200) → Token revoked
  ↓
❌ Get Me (401) → Fails because token is revoked
```
