<?php
session_start();
require_once("../config/database.php");

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $error = "";

    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "All fields are required";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify password
            if (password_verify($password, $user["password"])) {
                // Store user information in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];
                $_SESSION["email"] = $user["email"];
                
                // Redirect to dashboard
                header("Location: ../dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University File System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100 min-h-screen flex justify-center items-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-blue-600 text-white p-6 text-center">
                <h1 class="text-2xl font-bold">Southern University Bangladesh</h1>
                <p class="text-blue-100">Login or create an account to access university files</p>
            </div>
            
            <div class="p-6">
                <div class="mb-6">
                    <div class="flex border-b">
                        <button id="login-tab" class="w-1/2 py-2 text-center border-b-2 border-blue-600 font-medium" onclick="switchTab('login')">Login</button>
                        <button id="signup-tab" class="w-1/2 py-2 text-center text-gray-500" onclick="switchTab('signup')">Sign Up</button>
                    </div>
                </div>
                
                <?php if(isset($error) && !empty($error)): ?>
                <div class="text-red-500 mb-4 text-sm font-medium"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <!-- Login Form -->
                <div id="login-form" class="space-y-4">
                    <form method="POST" action="login.php">
                        <div class="space-y-4">
                            <div>
                                <input type="email" name="email" placeholder="Email" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            <div>
                                <input type="password" name="password" placeholder="Password" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                                Login
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Signup Form -->
                <div id="signup-form" class="space-y-4 hidden">
                    <form method="POST" action="register.php">
                        <div class="space-y-4">
                            <div>
                                <input type="text" name="username" placeholder="Username" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <input type="email" name="email" placeholder="Email" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <input type="password" name="password" placeholder="Password" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                                Create Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="p-6 bg-gray-50 border-t">
                 <div class="text-sm text-gray-500 text-center">
                    © 2003–2025, <a href="https://www.southern.ac.bd" class="underline hover:text-gray-700">Southern.ac.bd</a>
                </div>

            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tab) {
            if (tab === 'login') {
                document.getElementById('login-tab').classList.add('border-b-2', 'border-blue-600', 'font-medium');
                document.getElementById('login-tab').classList.remove('text-gray-500');
                document.getElementById('signup-tab').classList.remove('border-b-2', 'border-blue-600', 'font-medium');
                document.getElementById('signup-tab').classList.add('text-gray-500');
                document.getElementById('login-form').classList.remove('hidden');
                document.getElementById('signup-form').classList.add('hidden');
            } else {
                document.getElementById('signup-tab').classList.add('border-b-2', 'border-blue-600', 'font-medium');
                document.getElementById('signup-tab').classList.remove('text-gray-500');
                document.getElementById('login-tab').classList.remove('border-b-2', 'border-blue-600', 'font-medium');
                document.getElementById('login-tab').classList.add('text-gray-500');
                document.getElementById('signup-form').classList.remove('hidden');
                document.getElementById('login-form').classList.add('hidden');
            }
        }
    </script>
</body>
</html>