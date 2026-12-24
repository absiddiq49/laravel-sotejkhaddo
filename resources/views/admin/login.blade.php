<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন লগইন — সতেজ খাদ্য</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background: #F6FAF4; color: #1A2B16; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px; }
        .login-card { width: 100%; max-width: 400px; background: #fff; border: 1px solid #E2EBDD; border-radius: 16px; padding: 34px; box-shadow: 0 18px 45px rgba(26,43,22,0.08); }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input[type=email], input[type=password] { width: 100%; height: 42px; padding: 0 14px; border: 1px solid #CBD9C4; border-radius: 10px; font-size: 14px; margin-bottom: 14px; box-sizing: border-box; font-family: inherit; outline: none; }
        input:focus { border-color: #2F9E12; box-shadow: 0 0 0 3px rgba(47,158,18,0.12); }
        button { width: 100%; height: 44px; background: linear-gradient(135deg, #278C0E, #47B818); color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: inherit; }
        .err { background: #FEE2E2; color: #991B1B; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="text-align:center;margin-bottom:22px;">
            <img src="{{ asset('images/sotejkhaddo-logo.png') }}" alt="Sotej Khaddo" style="height:46px;width:auto;object-fit:contain;margin-bottom:6px;">
            <div style="font-size:13px;color:#755C4C;">বিজনেস অ্যাডমিন লগইন</div>
        </div>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <label>ইমেইল</label>
            <input type="email" name="email" value="{{ old('email', 'admin@sotejkhaddo.com') }}" required>

            <label>পাসওয়ার্ড</label>
            <input type="password" name="password" placeholder="পাসওয়ার্ড দিন" required>

            <button type="submit">লগইন করুন</button>
        </form>

        <div style="margin-top:16px;text-align:center;font-size:12px;color:#9B8577;">
            Default: <code>admin@sotejkhaddo.com</code> / <code>password</code>
            <div style="margin-top:8px;"><a href="{{ route('home') }}" style="color:#3D1F0D;text-decoration:underline;">← স্টোরফ্রন্টে ফিরে যান</a></div>
        </div>
    </div>
</body>
</html>
