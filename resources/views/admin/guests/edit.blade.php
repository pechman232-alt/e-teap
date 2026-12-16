@extends('layouts.admin')

@section('title', 'Edit Guest | Wedding Admin')

@push('styles')
<style>

        * { box-sizing:border-box; }
        body {
            margin:0;
            background:#f8f7f4;
            color:#29251f;
            font-family:'Plus Jakarta Sans','Battambang',sans-serif;
        }
        .container { width:100%; max-width:none; margin:0; padding:0; }
        h1 { font-size:25px; margin:0; }
        .subtitle { color:#888; font-size:13px; margin:7px 0 25px; }
        .panel {
            background:white;
            border:1px solid #eee9e1;
            border-radius:14px;
            padding:28px;
        }
        .panel h3 { margin:0 0 25px; font-size:16px; }
        .btn {
            display:inline-block;
            padding:12px 19px;
            border:0;
            border-radius:9px;
            text-decoration:none;
            cursor:pointer;
            font-size:13px;
            font-weight:700;
            font-family:inherit;
        }
        .btn-gold { background:#b7791f; color:white; }
        .btn-light { background:#f5e2c5; color:#80551b; }
        .code {
            background:#faf8f4;
            padding:12px 15px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:13px;
        }
        @media(max-width:650px) {
            .container { padding:18px; }
            .panel { padding:18px; }
        }
    
.main > .container { padding: 0 !important; }
</style>
@endpush

@section('content')
<div class="container">
    <h1>Edit Guest</h1>
    <div class="subtitle">កែប្រែព័ត៌មានភ្ញៀវ</div>

    <div class="panel">
        <h3>Guest Information / ព័ត៌មានភ្ញៀវ</h3>

        <div class="code">
            Invitation Code:
            <strong>{{ $guest->invitation_code ?? 'Not assigned' }}</strong>
        </div>

        <form action="{{ route('admin.guests.update', $guest) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.guests._form', [
                'submitLabel' => 'Update Guest'
            ])
        </form>
    </div>
</div>
@endsection
