<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OLMS Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">
    <aside class="bg-dark text-white p-4 min-vh-100" style="width:250px;">
        <h4>OLMS</h4>
        <hr>
        <a href="/dashboard" class="d-block text-white text-decoration-none mb-3">Dashboard</a>
        <a href="#" class="d-block text-white text-decoration-none mb-3">Students</a>
        <a href="#" class="d-block text-white text-decoration-none mb-3">Teachers</a>
        <a href="#" class="d-block text-white text-decoration-none mb-3">Courses</a>
        <a href="#" class="d-block text-white text-decoration-none mb-3">Assignments</a>
    </aside>

    <main class="container-fluid p-4">
        <h2>Online Learning Management System</h2>
        <p class="text-muted">Welcome to your dashboard!</p>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>Total Students</h5>
                    <h2>0</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>Total Teachers</h5>
                    <h2>0</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>Total Courses</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <div class="card p-4 mt-4 shadow-sm">
            <h4>Welcome to OLMS</h4>
            <p>Manage students, teachers, courses, and learning activities in one system.</p>
        </div>
    </main>
</div>

</body>
</html>