# Patient Management REST API (Core PHP + MySQL)

A RESTful API for managing patient records using Core PHP, MySQL, Apache `.htaccess` rewrite rules, and JSON response handling.

---

## 📁 Project Structure

```
patient-api/
│
├── api/
│   ├── index.php          (Main router)
│   ├── config/
│   │   └── database.php   (MySQL connection)
│   ├── controllers/
│   │   └── PatientController.php (Request handler)
│   ├── models/
│   │   └── Patient.php    (Database queries)
│   ├── middlewares/
│   │   └── JsonMiddleware.php (JSON & CORS headers)
│   └── helpers/
│       └── Response.php   (JSON response formatter)
│
├── .htaccess              (URL rewrite rules)
└── README.md
```

---

## 🗄️ Database Design

**Database Name:** `hospital_db`  
**Table:** `patients`

```sql
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    gender VARCHAR(10),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🔄 API Endpoints

| Method | Endpoint | Description | Status Code |
| :--- | :--- | :--- | :--- |
| **GET** | `/api/patients` | Fetch all patients | `200 OK` |
| **GET** | `/api/patients/{id}` | Fetch single patient by ID | `200 OK` / `404 Not Found` |
| **POST** | `/api/patients` | Create a new patient | `201 Created` / `400 Bad Request` |
| **PUT** | `/api/patients/{id}` | Update existing patient | `200 OK` / `400 Bad Request` / `404 Not Found` |
| **DELETE** | `/api/patients/{id}` | Delete patient by ID | `200 OK` / `404 Not Found` |

---

## 🧪 Request & Response Examples

### 1. Create Patient (POST `/api/patients`)
**Body (JSON):**
```json
{
  "name": "Arun Kumar",
  "age": 35,
  "gender": "Male",
  "phone": "9876543210"
}
```

**Response (`201 Created`):**
```json
{
  "status": true,
  "message": "Patient created successfully",
  "data": {
    "id": 1,
    "name": "Arun Kumar",
    "age": 35,
    "gender": "Male",
    "phone": "9876543210",
    "created_at": "2026-08-20 20:11:06"
  }
}
```

---

### 2. Fetch All Patients (GET `/api/patients`)
**Response (`200 OK`):**
```json
{
  "status": true,
  "message": "Patients fetched successfully",
  "data": [
    {
      "id": 1,
      "name": "Arun Kumar",
      "age": 35,
      "gender": "Male",
      "phone": "9876543210",
      "created_at": "2026-08-20 20:11:06"
    }
  ]
}
```
