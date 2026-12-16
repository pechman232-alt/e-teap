<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Wedding</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Plus Jakarta Sans', 'Battambang', sans-serif;
            background: linear-gradient(135deg, #f8f1e8, #f5e2c5);
            color: #292524;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 42px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(75, 55, 30, .10);
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            background: #f5e2c5;
            font-size: 30px;
        }

        h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #78716c;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            transition: .2s;
        }

        input:focus {
            border-color: #c28b3c;
            box-shadow: 0 0 0 3px rgba(194, 139, 60, .12);
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            font-size: 13px;
            color: #57534e;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #b7791f;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #b7791f;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #986017;
        }

        .footer {
            margin-top: 28px;
            text-align: center;
            color: #a8a29e;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>
    <main class="login-card">
        <div class="brand">
            <div class="brand-icon">💍</div>
            <h1>Wedding Admin</h1>
            <p class="subtitle">ប្រព័ន្ធគ្រប់គ្រងកម្មវិធីអាពាហ៍ពិពាហ៍</p>
            <p class="subtitle">Sign in to manage your wedding</p>
        </div>

        <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="email">Email Address / អ៊ីមែល</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo e(old('email')); ?>"
                    placeholder="admin@example.com"
                    autocomplete="username"
                    required
                    autofocus
                >
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="password">Password / ពាក្យសម្ងាត់</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="error"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Remember me / ចងចាំខ្ញុំ
            </label>

            <button type="submit">Sign In / ចូលប្រើប្រាស់</button>
        </form>

        <div class="footer">
            © <?php echo e(date('Y')); ?> Wedding Management System
        </div>
    </main>
</body>
</html>
<?php /**PATH /Users/Pech/Documents/Pech/wedding-mini-app/resources/views/admin/auth/login.blade.php ENDPATH**/ ?>