<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login — Dakki-Order-Management-System</title>
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    background: radial-gradient(circle at top right, #1e1b6e 0%, #16134a 55%, #0f0d36 100%);
    color: #0f172a;
    padding: 20px;
  }
  .login-card {
    background: #ffffff;
    width: 100%;
    max-width: 400px;
    border-radius: 14px;
    padding: 28px 26px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
    border-top: 5px solid #29abe2;
  }
  .brand-head { text-align: center; margin-bottom: 22px; }
  .wordmark {
    font-size: 36px;
    font-weight: 900;
    letter-spacing: -1px;
    color: #16134a;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: #e11d48; display: inline-block;
  }
  .tagline {
    display: inline-block;
    margin-top: 6px;
    background: #29abe2;
    color: #082f49;
    font-weight: 800;
    font-size: 10.5px;
    letter-spacing: 0.7px;
    padding: 4px 10px;
    border-radius: 6px;
    text-transform: uppercase;
  }
  .sub { display: block; color: #64748b; font-size: 12.5px; margin-top: 10px; font-weight: 600; }
  label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
  input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 14px;
    font-family: inherit;
  }
  input:focus { outline: 2px solid rgba(41, 171, 226, 0.35); border-color: #29abe2; }
  .btn-login {
    width: 100%;
    border: none;
    background: #16134a;
    color: #fff;
    padding: 11px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    margin-top: 4px;
  }
  .btn-login:hover { background: #231f6b; }
  .err {
    background: #ffe4e6;
    color: #be123c;
    border: 1px solid #fda4af;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 14px;
    font-weight: 600;
  }
</style>
</head>
<body>
  <div class="login-card">
    <div class="brand-head">
      <div class="wordmark">dakki <span class="dot"></span></div><br/>
      <span class="tagline">Comfort Made For You!</span>
      <span class="sub">Davao Branch (Code 18) • Order Management System</span>
    </div>

    @if($errors->any())
      <div class="err">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <label for="username">Branch Username</label>
      <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter username" autofocus required />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter password" required />

      <button type="submit" class="btn-login">Sign In</button>
    </form>
  </div>
</body>
</html>