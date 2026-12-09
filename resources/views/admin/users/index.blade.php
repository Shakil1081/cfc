@extends('layouts.admin')

@section('title', 'অ্যাডমিন ও রোল পারমিশন ব্যবস্থাপনা - চন্দ্রিমা ফিটনেস ক্লাব')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">🛡️ অ্যাডমিন ও রোল পারমিশন ব্যবস্থাপনা</h1>
        <p style="color: var(--text-muted); font-size: 14px;">সুপার অ্যাডমিন ও অন্যান্য কর্মকর্তা/স্টাফদের অ্যাকাউন্ট, পাসওয়ার্ড ও এক্সেস নিয়ন্ত্রণ</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    
    <!-- Left: Existing Users List -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 16px;">👥 সকল অ্যাডমিন ও ব্যবহারকারীদের তালিকা</h3>

        <div class="table-responsive">
            <table class="data-table" style="width: 100%; font-size: 13.5px;">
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
                                @if($u->role === 'super_admin' && $u->id !== auth()->id())
                                    <span class="badge badge-secondary" style="font-size: 11.5px; padding: 4px 8px; color: #475569; background: #e2e8f0;" title="সুপার অ্যাডমিনের তথ্য অন্য কেউ সম্পাদনা করতে পারবেন না">
                                        🔒 সুরক্ষিত
                                    </span>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="openEditUserModal({{ json_encode($u) }})" style="margin-right: 4px;">
                                        ✏️ সম্পাদনা
                                    </button>
                                    
                                    @if(auth()->user()->isSuperAdmin() && $u->id !== auth()->id() && $u->role !== 'super_admin')
                                        @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই অ্যাকাউন্টটি মুছে ফেলতে চান?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5;" title="মুছুন">🗑️</button>
                                        </form>
                                        @endif
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $users->links() }}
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
                <input type="text" name="name" class="input-control" placeholder="যেমন: Shakil Hossain" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">বাংলায় নাম</label>
                <input type="text" name="name_bn" class="input-control" placeholder="যেমন: শাকিল হোসেন">
                <span class="input-help" style="font-size: 12px; color: var(--text-muted);">পিডিএফ ও প্রিন্টে "প্রস্তুতকারী" হিসেবে এই নাম ছাপা হবে।</span>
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
                    <option value="event_manager">ইভেন্ট ম্যানেজার (Event Manager - শুধু ইভেন্ট, অনুদান, খরচ ও স্পন্সর)</option>
                    <option value="super_admin">সুপার অ্যাডমিন (Super Admin - সম্পূর্ণ নিয়ন্ত্রণ)</option>
                    <option value="member">সাধারণ সদস্য (General Member)</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 20px;">
                <label class="input-label">পাসওয়ার্ড <span class="required">*</span></label>
                <input type="password" name="password" class="input-control" placeholder="কমপক্ষে ৬ অক্ষর" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                ➕ কর্মকর্তা সংরক্ষণ করুন
            </button>
        </form>
    </div>

</div>

<!-- EDIT USER MODAL -->
<div id="editUserModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #fff; width: 100%; max-width: 520px; border-radius: var(--radius-lg); box-shadow: var(--shadow-xl); overflow: hidden; animation: fadeIn 0.2s ease;">
        <div style="padding: 18px 24px; background: #f8fafc; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 17px; color: var(--text-dark); margin: 0;">✏️ ব্যবহারকারীর তথ্য সম্পাদনা</h3>
            <button type="button" onclick="closeEditUserModal()" style="background: none; border: none; font-size: 22px; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>

        <form id="editUserForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">পুরো নাম <span class="required">*</span></label>
                <input type="text" name="name" id="editUserName" class="input-control" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">বাংলায় নাম</label>
                <input type="text" name="name_bn" id="editUserNameBn" class="input-control" placeholder="যেমন: শাকিল হোসেন">
                <span class="input-help" style="font-size: 12px; color: var(--text-muted);">পিডিএফ ও প্রিন্টে "প্রস্তুতকারী" হিসেবে এই নাম ছাপা হবে।</span>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">ইমেইল এড্রেস <span class="required">*</span></label>
                <input type="email" name="email" id="editUserEmail" class="input-control" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">মোবাইল নম্বর</label>
                <input type="tel" name="phone" id="editUserPhone" class="input-control">
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">রোল / পারমিশন <span class="required">*</span></label>
                <select name="role" id="editUserRole" class="input-control" required>
                    <option value="super_admin">সুপার অ্যাডমিন (Super Admin - সম্পূর্ণ নিয়ন্ত্রণ)</option>
                    <option value="admin">অ্যাডমিন (Admin - সদস্য যাচাই, ফি ও কার্ড প্রদান)</option>
                    <option value="verifier">যাচাইকারী / স্টাফ (Verifier - তথ্য যাচাই ও প্রিন্ট)</option>
                    <option value="event_manager">ইভেন্ট ম্যানেজার (Event Manager - শুধু ইভেন্ট, অনুদান, খরচ ও স্পন্সর)</option>
                    <option value="member">সাধারণ সদস্য (General Member)</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">নতুন পাসওয়ার্ড রিসেট (ঐচ্ছিক)</label>
                <input type="password" name="password" class="input-control" placeholder="পরিবর্তন না করতে চাইলে খালি রাখুন" autocomplete="new-password">
                <span class="input-help">খালি রাখলে পূর্বের পাসওয়ার্ড বহাল থাকবে</span>
            </div>

            <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" id="editUserActive" value="1" style="width: 18px; height: 18px; accent-color: var(--primary);">
                <label for="editUserActive" style="font-size: 13.5px; font-weight: 600; cursor: pointer;">অ্যাকাউন্ট সক্রিয় রাখুন (Active)</label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn btn-secondary" onclick="closeEditUserModal()">বাতিল</button>
                <button type="submit" class="btn btn-primary">💾 পরিবর্তন সংরক্ষণ করুন</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openEditUserModal(user) {
    const modal = document.getElementById('editUserModal');
    const form = document.getElementById('editUserForm');
    
    form.action = `/admin/users/${user.id}`;
    document.getElementById('editUserName').value = user.name || '';
    document.getElementById('editUserNameBn').value = user.name_bn || '';
    document.getElementById('editUserEmail').value = user.email || '';
    document.getElementById('editUserPhone').value = user.phone || '';
    document.getElementById('editUserRole').value = user.role || 'admin';
    document.getElementById('editUserActive').checked = Boolean(user.is_active);
    form.querySelector('input[name="password"]').value = ''; // never keep a browser-autofilled password
    
    modal.style.display = 'flex';
}

function closeEditUserModal() {
    document.getElementById('editUserModal').style.display = 'none';
}

// Outside click does NOT close the modal (avoid losing edits); use ✕ or বাতিল.
</script>
@endsection
