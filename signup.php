<!DOCTYPE html>
<html lang="en">

<head>
    <title>HMS | Student Signup</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f9;
            /* background-image: url(web/images/cover4.jpg); */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .signup-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 0;
        }
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .form-section-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #adb5bd;
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="signup-container">
        
        <div class="text-center mb-4">
            <h1 class="h3 text-primary fw-bold">Hostel Room Allocation System</h1>
        </div>

        <div class="card p-4" style="width: 100%; max-width: 700px;">
            <div class="card-body">
                <h2 class="h4 text-center mb-4 text-secondary">Student Registration</h2>
                
                <form action="includes/signup.inc.php" method="POST">

                    <div class="form-section-title">Personal Details</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Student Roll No</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-id-badge"></i></span>
                                <input type="text" class="form-control" name="student_roll_no" placeholder="Roll No" required="required" />
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Mobile No</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-phone"></i></span>
                                <input type="text" class="form-control" name="mobile_no" placeholder="Mobile No" required="required" />
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">First Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" name="student_fname" placeholder="First Name" required="required" />
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Last Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" name="student_lname" placeholder="Last Name" required="required" />
                            </div>
                        </div>
                    </div>

                    <div class="form-section-title mt-2">Academic Details</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Department</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-graduation-cap"></i></span>
                                <input type="text" class="form-control" name="department" placeholder="Department" required="required" />
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Year of Study</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-calendar"></i></span>
                                <input type="text" class="form-control" name="year_of_study" placeholder="Year" required="required" />
                            </div>
                        </div>
                    </div>

                    <div class="form-section-title mt-2">Security</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="pwd" placeholder="Password" required="required" />
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="confirmpwd" placeholder="Confirm Password" required="required" />
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-2">
                        <button type="submit" name="signup-submit" class="btn btn-primary btn-lg">Sign Up</button>
                    </div>

                </form>

                <div class="mt-4 text-center">
                    <p class="small text-muted">
                        Already a member? <a href="index.php" class="text-decoration-none fw-semibold">Login here</a>
                    </p>
                </div>
            </div>
        </div>
        
        <footer class="mt-5 text-muted small text-center">
            &copy; 2018 DBMS Project. All Rights Reserved<br>
            Design by <a href="#" class="text-muted text-decoration-none">Bharat-Prajwal-Rakesh</a>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>