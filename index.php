<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centralized Terminal Ticketing System for Danao City</title>
    <style>
        /* Modern UI Styles with Red and Blue Theme */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f2f5;
            position: relative;
            overflow: hidden;
        }

        /* Background Image with Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('/img/492330730_122153733902562794_8973452132736149002_n.jpg'); /* Replace with your image */
            background-size: cover;
            background-position: center;
            filter: brightness(0.7);
            z-index: -2;
        }

        /* Red and Blue Gradient Overlay */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.4), rgba(37, 99, 235, 0.4));
            z-index: -1;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
            padding: 20px;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            position: relative;
        }

        /* Design Elements */
        .circle {
            position: absolute;
            background: linear-gradient(135deg, #dc2626, #2563eb);
            border-radius: 50%;
            opacity: 0.15;
        }

        .circle-1 {
            width: 200px;
            height: 200px;
            top: -50px;
            right: -50px;
        }

        .circle-2 {
            width: 150px;
            height: 150px;
            bottom: -30px;
            left: -30px;
        }

        header {
            padding: 30px 0;
            text-align: center;
            position: relative;
        }

        header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(90deg, #ff416c, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        p {
            font-size: 1.5rem;
            padding: 10px;
            text-align: center;
        }

        .content h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #f1f5f9;
            text-align: center;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #ff416c, #2563eb);
            z-index: -1;
            transition: all 0.5s ease;
        }

        .btn:first-child::before {
            background: linear-gradient(45deg, #2563eb, #3b82f6);
        }

        .btn:last-child::before {
            background: linear-gradient(45deg, #dc2626, #ef4444);
        }

        .btn {
            color: white;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Logo */
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ff416c, #2563eb);
            border-radius: 16px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .logo span {
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 15px;
            }

            header h1 {
                font-size: 1.8rem;
            }

            .content h2 {
                font-size: 1.5rem;
            }

            .btn {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.5rem;
            }

            .buttons {
                flex-direction: column;
                gap: 15px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Decorative elements -->
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        
        <header>
            <div class="logo">
                <span>CT</span>
            </div>
            <h1>Centralized Terminal Ticketing System</h1>
            <p>Danao City</p>
        </header>
        
        <div class="content">
            <h2>Welcome to the Ticketing Portal</h2>

            <div class="buttons">
                <a href="login.php" class="btn">Login to Account</a>
                <a href="signup.php" class="btn">Create Account</a>
            </div>
        </div>
    </div>

    <script>
        // Add subtle animation for the background
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            
            // Add subtle hover effect
            container.addEventListener('mousemove', function(e) {
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                container.style.boxShadow = `0 25px 45px rgba(0, 0, 0, 0.2), 
                                           ${x * 20 - 10}px ${y * 20 - 10}px 30px rgba(37, 99, 235, 0.1), 
                                           ${-x * 20 + 10}px ${-y * 20 + 10}px 30px rgba(220, 38, 38, 0.1)`;
            });
        });
    </script>
</body>
</html>