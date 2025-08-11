<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login - Breastmilk Donation System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #ffd6e1 0%, #ffb6ce 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    body::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
      background-size: 50px 50px;
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }
    .login-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.2);
      padding: 35px 40px;
      width: 450px;
      max-width: 90vw;
      text-align: center;
      position: relative;
      z-index: 1;
      border: 1px solid rgba(255, 182, 206, 0.3);
    }

    .logo-container {
      margin-bottom: 25px;
    }

    .logo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #fff 0%, #ffeef2 100%);
      border: 3px solid rgba(255, 105, 180, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px auto;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(255, 105, 180, 0.2);
      transition: transform 0.3s ease;
    }

    .logo:hover {
      transform: scale(1.05);
    }

    .logo img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 50%;
    }
    .user-title {
      font-size: 26px;
      font-weight: 700;
      background: linear-gradient(135deg, #ff69b4, #d63384);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 25px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .form-group {
      margin-bottom: 18px;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-weight: 500;
      font-size: 16px;
    }

    .form-control {
      width: 100%;
      padding: 16px 20px;
      border: 2px solid rgba(255, 105, 180, 0.2);
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
    }

    .form-control:focus {
      outline: none;
      border-color: #ff69b4;
      box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.15), 0 8px 25px rgba(255, 105, 180, 0.2);
      background: rgba(255, 255, 255, 0.95);
      transform: translateY(-2px);
    }
    .login-btn {
      width: 100%;
      padding: 14px 24px;
      background: linear-gradient(135deg, #ff69b4, #d63384);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 15px;
      box-shadow: 0 8px 25px rgba(255, 105, 180, 0.3);
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(255, 105, 180, 0.4);
    }

    .login-btn:active {
      transform: translateY(0);
    }
    .forgot-link {
      color: #ff69b4;
      text-decoration: none;
      font-size: 14px;
      margin: 10px 0;
      display: inline-block;
      cursor: pointer;
      transition: all 0.3s ease;
      padding: 6px 12px;
      border-radius: 8px;
    }

    .forgot-link:hover {
      color: #d63384;
      background: rgba(255, 105, 180, 0.1);
    }

    .create-btn {
      width: 100%;
      padding: 14px 24px;
      background: linear-gradient(135deg, #28a745, #20c997);
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      margin-top: 15px;
      transition: all 0.3s ease;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    .create-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
    }

    .create-btn:active {
      transform: translateY(0);
    }

    .floating-admin-btn {
      position: fixed;
      bottom: 25px;
      right: 25px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #ff69b4, #d63384);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: white;
      font-size: 20px;
      box-shadow: 0 8px 25px rgba(255, 105, 180, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .floating-admin-btn:hover {
      transform: translateY(-3px) scale(1.1);
      box-shadow: 0 12px 35px rgba(255, 105, 180, 0.5);
      color: white;
    }

    .floating-admin-btn:active {
      transform: translateY(-1px) scale(1.05);
    }
    .error-message {
      background-color: #f8d7da;
      color: #721c24;
      padding: 10px 15px;
      border-radius: 4px;
      margin-bottom: 15px;
      border: 1px solid #f5c6cb;
      font-size: 14px;
      width: 100%;
      max-width: 400px;
    }

    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 10px 15px;
      border-radius: 4px;
      margin-bottom: 15px;
      border: 1px solid #c3e6cb;
      font-size: 14px;
      width: 100%;
      max-width: 400px;
    }

    .error-text {
      color: #dc3545;
      font-size: 12px;
      margin-top: 5px;
      display: block;
    }

    @media (max-width: 480px) {
      .container {
        padding: 20px;
      }

      .logo {
        width: 120px;
        height: 120px;
      }

      .input-field {
        padding: 12px 15px;
        font-size: 14px;
      }

      .login-btn {
        width: 180px;
        padding: 10px 15px;
        font-size: 14px;
      }

      .create-btn {
        width: 250px;
        padding: 12px 15px;
        font-size: 14px;
      }
    }

  </style>
</head>
<body>
  <div class="login-container">
    <div class="logo-container">
      <div class="logo">
        <img src="{{ asset('logo.png') }}" alt="Cagayan de Oro City Human Milk Bank Logo">
      </div>
      <div class="user-title">Welcome</div>
    </div>

    @if(session('success'))
      <div class="success-message">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="error-message">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.authenticate') }}">
      @csrf
      <div class="form-group">
        <label for="contact_number">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number" class="form-control"
               value="{{ old('contact_number') }}" placeholder="Enter your contact number" required>
        @error('contact_number')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Enter your password" required>
        @error('password')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="login-btn">Login</button>
    </form>

    <a href="#" class="forgot-link" onclick="alert('Contact system administrator for password reset.')">
      Forgot password?
    </a>

    <button class="create-btn" onclick="window.location.href='{{ route('create-account') }}'">
      Create Account
    </button>
  </div>

  <!-- Floating Admin Button -->
  <a href="{{ route('admin.pin') }}" class="floating-admin-btn" title="Admin Login">
    🔐
  </a>

</body>
</html>
