<!DOCTYPE html>
<html lang="en">

<head>
    <title>HMS | Student Login</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f9; /* Admin dashboard neutral background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body>
    <div class="login-container">
        
        <div class="text-center mb-4">
            <h1 class="h3 text-primary fw-bold">Hostel Room Allocation System</h1>
        </div>

        <div class="card p-4" style="width: 100%; max-width: 400px;">
            <div class="card-body">
                <h2 class="h4 text-center mb-4 text-secondary">Student Login</h2>
                
                <form action="includes/login.inc.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label text-muted small">Student Roll No</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" name="student_roll_no" placeholder="Enter Roll No" required="required" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary"><i class="fas fa-unlock"></i></span>
                            <input type="password" class="form-control" name="pwd" placeholder="Enter Password" required="required" />
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="login-submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <p class="small text-muted mb-1">
                        Login as <a href="login-hostel_manager.php" class="text-decoration-none fw-semibold">Hostel-Manager/Admin</a>
                    </p>
                    <p class="small text-muted">
                        Don't have an account? <a href="signup.php" class="text-decoration-none fw-semibold">Sign up</a>
                    </p>
                </div>

            </div>
        </div>
        
        <footer class="mt-5 text-muted small">
             &copy; Hostel Management System
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>