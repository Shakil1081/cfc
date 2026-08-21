@extends('layouts.admin')

@section('title', 'অ্যাডমিন ও রোল পারমিশন ব্যবস্থাপনা - CF Club')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">🛡️ অ্যাডমিন ও রোল পারমিশন ব্যবস্থাপনা</h1>
        <p style="color: var(--text-muted); font-size: 14px;">সুপার অ্যাডমিন ও অন্যান্য কর্মকর্তা/স্টাফদের অ্যাকাউন্ট ও এক্সেস নিয়ন্ত্রণ</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    
    <!-- Left: Existing Users List -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 16px;">👥 সকল অ্যাডমিন ও স্টাফদের তালিকা</h3>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>নাম ও ইমেইল</th>
                        <th>মোবাইল</th>
                        <th>রোল / পদবী</th>
                        <th>স্ট্যাটাস</th>
                        <th style="text-align: right;">একশন</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>
                                <strong>{{ $u->name }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $u->email }}</div>
                            </td>
                            <td>{{ $u->phone ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $u->role_badge['class'] }}">
                                    {{ $u->role_badge['label_bn'] }} ({{ $u->role_badge['label_en'] }})
                                </span>
                            </td>
                            <td>
                                @if($u->is_active)
                                    <span class="badge badge-success">সক্রিয়</span>
                                @else
                                    <span class="badge badge-danger">নিষ্ক্রিয়</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই অ্যাকাউন্টটি মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5;">🗑️ মুছুন</button>
                                    </form>
                                @else
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">(আপনার অ্যাকাউন্ট)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Add New Admin Form -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); height: fit-content;">
        <h3 style="font-size: 17px; color: var(--primary-dark); margin-bottom: 16px; border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;">
            ➕ নতুন অ্যাডমিন / স্টাফ যুক্ত করুন
        </h3>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">পুরো নাম <span class="required">*</span></label>
                <input type="text" name="name" class="input-control" placeholder="যেমন: শাকিল হোসেন" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">ইমেইল এড্রেস <span class="required">*</span></label>
                <input type="email" name="email" class="input-control" placeholder="user@cfclub.org" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">মোবাইল নম্বর</label>
                <input type="tel" name="phone" class="input-control" placeholder="01XXXXXXXXX">
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">রোল / পারমিশন <span class="required">*</span></label>
                <select name="role" class="input-control" required>
                    <option value="admin">অ্যাডমিন (Admin - সদস্য যাচাই, ফি ও কার্ড প্রদান)</option>
                    <option value="verifier">যাচাইকারী / স্টাফ (Verifier - তথ্য যাচাই ও প্রিন্ট)</option>
                    <option value="super_admin">সুপার অ্যাডমিন (Super Admin - সম্পূর্ণ নিয়ন্ত্রণ)</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 20px;">
                <label class="input-label">পাসওয়ার্ড <span class="required">*</span></label>
                <input type="password" name="password" class="input-control" placeholder="কমপক্ষে ৬ অক্ষর" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                ➕ কর্মকর্তা সংরক্ষণ করুন
            </button>
        </form>
    </div>

</div>
@endsection
