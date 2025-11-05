<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Access Denied</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #0d6efd, #0c3b6b);
      background-attachment: fixed;
      color: #1e293b;
      margin: 0;
    }
    .card {
      text-align: center;
      background: white;
      padding: 50px;
      border-radius: 16px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .logo {
      width: 100px;
      height: auto;
      margin-bottom: 20px;
    }
    h1 {
      font-size: 2.5em;
      margin-bottom: 10px;
      animation: fadeIn 2s ease-in-out;
    }
    .sorry {
      font-size: 1.5em;
      color: #0d6efd;
      animation: bounce 1s infinite;
    }
    p {
      font-size: 1.1em;
      margin-bottom: 20px;
      color: #475569;
    }
    a {
      text-decoration: none;
      background: #0d6efd;
      color: white;
      padding: 12px 24px;
      border-radius: 8px;
      transition: background 0.2s ease;
    }
    a:hover {
      background: #0b5ed7;
    }
    .emoji {
      font-size: 3em;
      margin-bottom: 10px;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-10px); }
      60% { transform: translateY(-5px); }
    }
  </style>
</head>
<body>
  <div class="card">
    <img src="{{ asset('images/pc-b.png') }}" alt="PatientCare Logo" class="logo">
    {{-- <div class="emoji">🚫</div> --}}
    <h1><span class="sorry">Sorry</span> — You’re Not Allowed Here</h1>
    <p>Looks like your account doesn’t have permission to access this page.<br>
    If you think this is an error, contact your system administrator.</p>
    {{-- <a href="{{ url()->previous() }}">Go Back</a> --}}
  </div>
</body>
</html>
