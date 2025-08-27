# 📋 **API Documentation - Bahan Chemical Backend**

Base URL: `http://127.0.0.1:8000/api`

## 🔐 **Authentication**

### Login
**POST** `/login`

**Request:**
```json
{
    "username": "admin",
    "password": "admin123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "name": "Administrator",
            "username": "admin",
            "email": "admin@bahanchemical.com",
            "role": "admin",
            "is_active": true
        },
        "token": "1|58BY7zgmC88sF5LT54ZzJJpIocPWpl4jFgMxhsw64c265b54",
        "token_type": "Bearer"
    }
}
```

### Logout
**POST** `/logout`
- Headers: `Authorization: Bearer {token}`

### Get User Info
**GET** `/user`
- Headers: `Authorization: Bearer {token}`

---

## 🧪 **Materials Management**

All material endpoints require authentication header: `Authorization: Bearer {token}`

### Get All Materials
**GET** `/materials`

**Query Parameters:**
- `search` - Search in material_code, description, storage_bin, user_name, dept
- `dept` - Filter by department
- `expiry_status` - Filter by: `expired`, `expires_soon`, `valid`
- `per_page` - Items per page (default: 15)
- `page` - Page number

### Create Material
**POST** `/materials`

**Request:**
```json
{
    "material_code": "CHM001",
    "description": "Asam Sulfat H2SO4",
    "tanggal_masuk": "2024-01-15",
    "tanggal_keluar": null,
    "qty_fisik": 100,
    "qty_sap": 95,
    "uom": "Liter",
    "expired": "2024-12-31",
    "storage_bin": "A-001",
    "user_name": "Administrator",
    "dept": "Produksi"
}
```

### Get Material Detail
**GET** `/materials/{id}`

### Update Material
**PUT** `/materials/{id}`
- User can only edit their own materials
- Admin can edit all materials

### Delete Material
**DELETE** `/materials/{id}`
- User can only delete their own materials
- Admin can delete all materials

### Generate QR Code
**GET** `/materials/{id}/qr`

### Get Materials Statistics
**GET** `/materials-statistics`

### Long Polling (Real-time Updates)
**GET** `/materials/poll`

**Query Parameters:**
- `last_update` - ISO timestamp of last update

**Response:**
```json
{
    "success": true,
    "data": [
        // Updated materials since last_update
    ],
    "last_update": "2025-08-26T12:58:48.000Z"
}
```

---

## 👨‍💼 **Admin Only Endpoints**

Requires admin role. Headers: `Authorization: Bearer {admin_token}`

### User Management

#### Get All Users
**GET** `/admin/users`

**Query Parameters:**
- `search` - Search in name, username, email
- `role` - Filter by role: `admin`, `user`
- `per_page` - Items per page

#### Get User Detail
**GET** `/admin/users/{id}`

#### Update User
**PUT** `/admin/users/{id}`

**Request:**
```json
{
    "name": "User Name",
    "username": "username",
    "email": "user@example.com",
    "role": "user",
    "is_active": true,
    "password": "newpassword"  // Optional
}
```

#### Delete User
**DELETE** `/admin/users/{id}`

#### Create New User
**POST** `/register`

**Request:**
```json
{
    "name": "New User",
    "username": "newuser",
    "email": "newuser@example.com",
    "password": "password123",
    "role": "user"
}
```

### Material Management

#### Override Material (Admin can edit any material)
**PUT** `/admin/materials/{id}/override`

### Dashboard Analytics

#### Get Dashboard Statistics
**GET** `/admin/dashboard/stats`

**Response:**
```json
{
    "success": true,
    "data": {
        "users": {
            "total": 2,
            "active": 2,
            "admins": 1,
            "regular_users": 1
        },
        "materials": {
            "total": 1,
            "expired": 1,
            "expires_soon": 0,
            "added_today": 1,
            "by_department": [
                {"dept": "Produksi", "total": 1}
            ]
        },
        "activity": {
            "recent_materials": [...],
            "recent_users": [...]
        }
    }
}
```

---

## 🔑 **Default Credentials**

### Admin User
- Username: `admin`
- Password: `admin123`
- Role: `admin`

### Demo User
- Username: `demo_user`  
- Password: `user123`
- Role: `user`

---

## 🚦 **Response Codes**

- `200` - Success
- `201` - Created
- `401` - Unauthorized
- `403` - Forbidden (Admin access required)
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

## 📱 **Long Polling Usage (Flutter)**

```dart
void startPolling() async {
  String lastUpdate = DateTime.now().toIso8601String();
  
  while (mounted) {
    try {
      final response = await dio.get(
        '/api/materials/poll',
        queryParameters: {'last_update': lastUpdate}
      );
      
      if (response.data['data'].isNotEmpty) {
        // Update UI with new data
        updateMaterials(response.data['data']);
        lastUpdate = response.data['last_update'];
      }
    } catch (e) {
      await Future.delayed(Duration(seconds: 5));
    }
  }
}
```

---

## 🎯 **Permission System**

### Admin Role
- Full access to all endpoints
- Can manage users (CRUD)
- Can override any material
- Access to dashboard analytics

### User Role
- Can login/logout
- Can CRUD materials (own materials only)
- Can view all materials
- No user management access
- No admin dashboard access

---

**🚀 Server Status:** `http://127.0.0.1:8000` - Ready for development!