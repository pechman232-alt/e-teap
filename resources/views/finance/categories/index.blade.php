@extends('layouts.admin')
@section('title','Finance Categories')
@section('page-title','Category Management')
@section('page-subtitle','Organize income and expense categories.')
@section('content')
<div class="fc-page">
    @if(session('success'))<div class="fc-flash success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="fc-flash error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="fc-flash error">{{ $errors->first() }}</div>@endif
    <div class="fc-top"><div><h2>Your categories</h2><p>Default categories are protected. You can add your own categories.</p></div></div>
    <section class="fc-card">
        <h3>Add a category</h3>
        <form method="POST" action="{{ route('admin.finance.categories.store') }}" class="fc-form">@csrf
            <div><label>Name</label><input name="name" maxlength="100" required placeholder="e.g. Side Business"></div>
            <div><label>Type</label><select name="type" required><option value="expense">Expense</option><option value="income">Income</option></select></div>
            <div><label>Icon name</label><input name="icon" maxlength="60" placeholder="wallet, coffee, car"></div>
            <div><label>Color</label><input name="color" maxlength="30" placeholder="#16A34A"></div>
            <button class="fc-btn" type="submit">Add Category</button>
        </form>
    </section>
    <div class="fc-columns">
        @foreach(['income'=>'Income categories','expense'=>'Expense categories'] as $type=>$heading)
        <section class="fc-card"><h3>{{ $heading }}</h3>
            @forelse($categories->where('type',$type) as $category)
            <div class="fc-row">
                <div class="fc-badge {{ $type }}"><i data-lucide="{{ $category->icon ?: ($type==='income'?'wallet':'receipt') }}"></i></div>
                <div class="fc-info"><strong>{{ $category->name }}</strong><small>{{ $category->is_default ? 'Default category' : 'Custom category' }} · {{ $category->is_active ? 'Active' : 'Inactive' }}</small></div>
                @if(!$category->is_default)
                <form method="POST" action="{{ route('admin.finance.categories.toggle',$category) }}">@csrf @method('PATCH')<button class="fc-mini" type="submit">{{ $category->is_active?'Deactivate':'Activate' }}</button></form>
                <form method="POST" action="{{ route('admin.finance.categories.destroy',$category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="fc-delete" type="submit" aria-label="Delete"><i data-lucide="trash-2"></i></button></form>
                @else <span class="fc-lock">Protected</span> @endif
            </div>
            @empty<p class="fc-empty">No categories yet.</p>@endforelse
        </section>
        @endforeach
    </div>
</div>
@endsection
@push('styles')
<style>
.fc-page{max-width:1200px;margin:auto}.fc-top h2{margin:0;font-size:21px;font-weight:800;color:#172033}.fc-top p{font-size:11px;color:#94a3b8;margin:6px 0 18px}.fc-card{padding:20px;background:#fff;border:1px solid #e9edf1;border-radius:14px;margin-bottom:15px}.fc-card h3{font-size:14px;font-weight:800;margin:0 0 16px;color:#263244}.fc-form{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;align-items:end;gap:10px}.fc-form div{display:grid;gap:6px}.fc-form label{font-size:10px;color:#64748b;font-weight:700}.fc-form input,.fc-form select{height:40px;min-width:0;border:1px solid #e5e9ee;border-radius:8px;padding:0 10px;font-size:11px}.fc-btn{height:40px;border:0;border-radius:8px;padding:0 14px;background:#16a34a;color:#fff;font-size:10px;font-weight:700;white-space:nowrap}.fc-columns{display:grid;grid-template-columns:1fr 1fr;gap:15px}.fc-row{display:flex;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid #f1f5f9}.fc-row:last-child{border:0}.fc-badge{width:36px;height:36px;display:grid;place-items:center;border-radius:10px}.fc-badge svg{width:17px}.fc-badge.income{background:#dcfce7;color:#15803d}.fc-badge.expense{background:#fee2e2;color:#dc2626}.fc-info{flex:1;min-width:0}.fc-info strong,.fc-info small{display:block}.fc-info strong{font-size:11px;color:#334155}.fc-info small{font-size:9px;color:#94a3b8;margin-top:4px}.fc-mini,.fc-delete{border:1px solid #e5e9ee;border-radius:7px;background:#fff;color:#64748b;padding:7px 9px;font-size:9px;font-weight:700}.fc-delete{color:#dc2626;padding:6px}.fc-delete svg{width:13px;height:13px}.fc-lock{font-size:9px;color:#94a3b8}.fc-empty{font-size:11px;color:#94a3b8}.fc-flash{padding:11px 14px;border-radius:9px;margin-bottom:12px;font-size:11px}.fc-flash.success{background:#f0fdf4;color:#15803d}.fc-flash.error{background:#fff1f2;color:#be123c}@media(max-width:950px){.fc-form{grid-template-columns:1fr 1fr}.fc-btn{width:100%}}@media(max-width:650px){.fc-columns{grid-template-columns:1fr}.fc-form{grid-template-columns:1fr}}
</style>
@endpush
@push('scripts')
<script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)window.lucide.createIcons();});</script>
@endpush
