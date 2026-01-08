<?php
@session_start();
require_once("settings.php");
require_once($_SESSION['library_path']."classes/unrestricted.php");
ob_end_clean();
if(!empty($_SESSION['addressbookid']))
{
?>
    <script type="text/javascript">
		window.location.href =	"<?php echo $_SESSION['system_url']?>signout.php";
    </script>
<?php
} 

// $AccessDB = new AccessDB();
// $Login = new Login($AccessDB);
$systemsettings = $AccessDB->getRecords("system_setting","*","pksettingid=:pksettingid", array(":pksettingid"=>1));
if(!empty($systemsettings))
{
	$systemsetting = $systemsettings[0];
	$loginlogo = $systemsetting['loginlogo'];
	if(empty($loginlogo))
	{
		$loginlogo = $systemsetting['system_logo'];	
	}
}
$loginlogo = "logo.png";	

if(!empty($_POST))
{
	$email = $_POST['email'];
	$pass = $_POST['pass'];
	$fkgroupid = isset($_POST['fkgroupid']) ?? "";
	$companyname = isset($_POST['companyname']) ?? "";
	
	$result = $Login->loginprocess($email,filter($pass),1,$fkgroupid,$companyname);
	if($result['msgtype'] == 1)
	{
		?>
			<script type="text/javascript">
                window.location.href = "<?php echo $_SESSION['system_url']?>index.php";
            </script>
        <?php
		$errors = json_encode($result);	
	}
	else
	{
		$errors = json_encode($result);
	}
}

require_once($_SESSION['framework_path']."head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Industrial Login | HyTechnInd</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1a3a5f;
            --secondary-color: #0d6efd;
            --accent-color: #ff6b35;
            --border-radius: 6px;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: #212529;
        }
        
        .login-container {
            max-width: 1000px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .login-left {
            background: linear-gradient(135deg, rgba(26, 58, 95, 0.9) 0%, rgba(13, 110, 253, 0.85) 100%), 
                        url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80') center/cover no-repeat;
            color: white;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .brand-section {
            text-align: center;
        }
        
        .brand-logo {
            width: 180px;
            height: auto;
            margin-bottom: 1rem;
        }
        
        .brand-name {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        
        .contact-info {
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        
        .login-right {
            background-color: white;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.6rem;
            margin-bottom: 0.5rem;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }
        
        .form-control {
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
            border-radius: var(--border-radius);
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
        }
        
        .btn-login {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 0.7rem;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: var(--border-radius);
            transition: all 0.2s;
            width: 100%;
        }
        
        .btn-login:hover {
            background-color: #0d2847;
        }
        
        .form-text {
            font-size: 0.8rem;
        }
        
        .form-check-label {
            font-size: 0.9rem;
        }
        
        .login-footer {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .login-left, .login-right {
                padding: 1.5rem;
            }
            
            .brand-logo {
                width: 140px;
            }
            
            .brand-name {
                font-size: 1.5rem;
            }
            
            .login-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-xl-8 col-lg-10 col-md-10">
                <div class="login-container">
                    <div class="row g-0">
                        <!-- Left Side: Brand -->
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="login-left h-100">
                                <div class="brand-section">
                                    <img src="<?php echo $_SESSION['upload_url'].'logo.png';?>" alt="HyTechnInd" class="brand-logo">
                                    <p style="font-size:14px; margin-bottom:2px;">Where Technology Meets Industry</p>
                                    <p style="font-size:14px;">Smart Solutions for Industrial Growth</p>

                                    
                                    <div class="contact-info">
                                        <p class="mb-2">
                                            <i class="fas fa-phone me-2"></i> +1 (800) 123-4567
                                        </p>
                                        <p class="mb-3">
                                            <i class="fas fa-envelope me-2"></i> support@hytechnind.com
                                        </p>
                                    </div>
                                    
                                    <div class="login-footer mt-3">
                                        <p class="mb-1 text-white-50">&copy; <?php echo date('Y'); ?> HyTechnInd</p>
                                        <p class="small text-white-50">Industrial Management System</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Side: Login Form -->
                        <div class="col-lg-6">
                            <div class="login-right h-100">
                                <!-- Mobile Brand -->
                                <div class="d-block d-lg-none text-center mb-3">
                                    <img src="<?php echo $_SESSION['upload_url'].'logo.png';?>" alt="HyTechnInd" class="brand-logo mb-2" style="width: 120px;">
                                    <h3 class="brand-name" style="font-size: 1.4rem;">HyTechnInd</h3>
                                    <p class="text-muted small">Industrial Solutions Provider</p>
                                </div>
                                
                                <div class="login-header text-center mb-4">
                                    <h2 class="login-title">Admin Login</h2>
                                    <p class="text-muted small">Access your industrial dashboard</p>
                                </div>
                                
                                <!-- Error Alert -->
                                <div class="alert alert-danger alert-custom d-none mb-3" id="errorAlert" role="alert"></div>
                                
                                <!-- Login Form -->
                                <form action="login.php" id="loginForm" method="post">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="email" name="email" id="email" class="form-control" placeholder="admin@hytechnind.com" required autofocus>
                                        </div>
                                        <div class="form-text">Enter your registered email</div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" name="pass" id="password" class="form-control" placeholder="Enter password" required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">Keep password secure</div>
                                    </div>
                                    
                                    <div class="mb-4 form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">Remember me</label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-login mb-3">
                                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                    </button>
                                </form>
                                
                                <!-- Mobile Footer -->
                                <div class="d-block d-lg-none login-footer text-center mt-4">
                                    <p class="mb-1">&copy; <?php echo date('Y'); ?> HyTechnInd</p>
                                    <p class="small text-muted">Industrial Management System</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php
    require_once($_SESSION['system_path']."jsinclude.php");
    if(!empty($errors) > 0)
    {
    ?>
    <script type="text/javascript">
        msg('<?php echo $errors;?>');
    </script>
    <?php
    }
    ?>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorAlert = document.getElementById('errorAlert');
            
            if (!email || !password) {
                e.preventDefault();
                errorAlert.textContent = 'Please fill in all required fields.';
                errorAlert.classList.remove('d-none');
                return;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                errorAlert.textContent = 'Please enter a valid email address.';
                errorAlert.classList.remove('d-none');
                return;
            }
            
            errorAlert.classList.add('d-none');
        });
        
        // Auto-focus on email field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });
    </script>
</body>
</html>
<?php
//ob_end_flush();
?>