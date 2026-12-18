# Campus Connect - REST API Notice Board

A small campus notice-board application demonstrating REST API principles, HTTP methods, JSON data exchange, PHP, MySQL, JavaScript and a Git workflow.

## 1. Requirements
- XAMPP (Apache, PHP and MySQL)
- Web browser
- Git (optional, for version-control practice)

## 2. Run the project in VS Code using XAMPP
1. Extract the ZIP file.
2. Copy the `Campus_Connect_REST_API` folder into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose this project's `database.sql`, and click **Import** (or paste and run its SQL).
6. Open `config.php`. The default XAMPP values are host `localhost`, database `campus_connect`, username `root`, and blank password. Change them if your MySQL setup is different.
7. In VS Code, open the extracted project folder.
8. Visit `http://localhost/Campus_Connect_REST_API/` in your browser.

**Important:** Do not double-click `index.html` or use VS Code's Live Server for PHP. PHP must run through Apache, so use the `http://localhost/...` address.

## 3. Resources and REST endpoints

The main resource is **Notice**. Each notice has an `id`, `title`, `message`, `posted_by` and `created_at`.

| HTTP method | Endpoint | Purpose | Success status |
|---|---|---|---|
| GET | `/api/notices.php` | Read all notices | 200 OK |
| POST | `/api/notices.php` | Create a notice | 201 Created |
| PUT | `/api/notices.php?id=1` | Update notice 1 | 200 OK |
| DELETE | `/api/notices.php?id=1` | Delete notice 1 | 200 OK |

The browser page uses GET, POST and DELETE. PUT is available as an API endpoint and can be tested using Postman or another API client.

## 4. JSON request and response examples

### POST request
URL: `http://localhost/Campus_Connect_REST_API/api/notices.php`

Header: `Content-Type: application/json`

```json
{
  "title": "Annual Sports Day",
  "message": "Sports Day will be held on the college ground on Friday.",
  "posted_by": "Sports Committee"
}
```

### Successful POST response (201)
```json
{
  "success": true,
  "message": "Notice created.",
  "data": {
    "id": 1,
    "title": "Annual Sports Day",
    "message": "Sports Day will be held on the college ground on Friday.",
    "posted_by": "Sports Committee"
  }
}
```

### GET response (200)
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Annual Sports Day",
      "message": "Sports Day will be held on the college ground on Friday.",
      "posted_by": "Sports Committee",
      "created_at": "2026-12-18 09:00:00"
    }
  ]
}
```

### Error response (example: missing fields, 422)
```json
{
  "success": false,
  "message": "title, message and posted_by are required."
}
```

## 5. Git version-control workflow

Run these commands in the VS Code terminal from the project folder:

```bash
git init
git add .
git commit -m "Initial campus notice board project"
git branch -M main
```

Create a remote repository on GitHub, then connect and push (replace the URL with your own repository URL):

```bash
git remote add origin https://github.com/YOUR-USERNAME/campus-connect.git
git push -u origin main
```

For each new feature or bug fix:

```bash
git checkout -b feature/update-notices
# Make and test your changes
git add .
git commit -m "Add notice update feature"
git checkout main
git merge feature/update-notices
git push origin main
```

Git tracks changes, records project history, supports branches for separate features and helps team members collaborate and recover earlier working versions.

## 6. Basic deployment plan

1. Test the application locally using XAMPP.
2. Create a production MySQL database and import `database.sql`.
3. Upload the project files to a PHP-supported web host (or deploy through the host's Git integration).
4. Update database credentials in `config.php`; do not publish production passwords in a public repository.
5. Enable HTTPS and configure the web server to serve the project.
6. Test GET, POST, PUT and DELETE endpoints, database connectivity and error responses after deployment.
7. Keep a backup of the database and use Git commits/tags to track releases.

For a classroom demonstration, local XAMPP deployment is sufficient. Public deployment requires a PHP/MySQL hosting service.

## 7. How these practices support modern development

- **REST principles:** Resources and standard HTTP methods make the service predictable and easier for different clients to use.
- **JSON:** A lightweight, language-independent format allows browser applications and servers to exchange structured data.
- **Validation and status codes:** Clear error messages and HTTP status codes help clients understand failed or successful requests.
- **Git:** Commits provide history; branches isolate work; merging supports collaboration and controlled changes.
- **Deployment plan:** Testing, configuration, HTTPS, backups and release tracking make delivery more systematic and reliable.

## 8. Suggested practical demonstration
1. Open the Campus Connect page.
2. Add a notice and show that it appears in the list.
3. Refresh the page to show that the notice remains saved in MySQL.
4. Delete a notice.
5. Open `http://localhost/Campus_Connect_REST_API/api/notices.php` to show the JSON response.
6. Explain the PUT endpoint, Git workflow and deployment steps using this README.
