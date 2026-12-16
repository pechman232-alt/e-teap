<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Guest | Wedding Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#f8f7f4; color:#29251f; font-family:'Plus Jakarta Sans','Battambang',sans-serif; }
        .container { max-width:950px; margin:auto; padding:35px; }
        .heading { margin-bottom:25px; }
        h1 { font-size:25px; margin:0; }
        .subtitle { color:#888; font-size:13px; margin-top:7px; }
        .panel { background:white; border:1px solid #eee9e1; border-radius:14px; padding:28px; }
        .panel h3 { margin:0 0 25px; font-size:16px; }
        .btn { padding:12px 19px; border:0; border-radius:9px; text-decoration:none; cursor:pointer; font:700 13px inherit; font-family:inherit; }
        .btn-gold { background:#b7791f; color:white; }
        .btn-light { background:#f5e2c5; color:#80551b; }
        .alert { padding:14px; background:#ffeded; color:#c0392b; border-radius:9px; margin-bottom:18px; font-size:13px; }
        @media(max-width:650px) { .container { padding:18px; } .panel { padding:18px; } }
    </style>
</head>
<body>
<div class="container">
    <div class="heading">
        <h1>Add New Guest</h1>
        <div class="subtitle">បន្ថែមព័ត៌មានភ្ញៀវថ្មី</div>
    </div>

    @if($errors->any())
        <div class="alert">
            Please check the form:
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <h3>Guest Information / ព័ត៌មានភ្ញៀវ</h3>

        <form action="{{ route('admin.guests.store') }}" method="POST">
            @csrf
            @include('admin.guests._form', [
                'submitLabel' => 'Save Guest'
            ])
        </form>
    </div>
</div>
</body>
</html>
