<div id="user-info" class="content-section hidden">
    <h2 class="text-2xl font-extrabold text-gray-900 mb-8">اطلاعات کاربری</h2>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 max-w-2xl">
        <form action="{{ route('admin.update_user_info') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">نام</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control w-full" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">نام خانوادگی</label>
                    <input type="text" name="lastname" value="{{ Auth::user()->lastname }}" class="form-control w-full" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">ایمیل</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-control w-full" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">شماره تلفن</label>
                    <input type="text" name="phone" value="{{ Auth::user()->phone }}" pattern="[0-9]{11}" maxlength="11" class="form-control w-full" required>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">رمز عبور جدید (اختیاری)</label>
                    <input type="password" name="password" class="form-control w-full" placeholder="رمز عبور جدید">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تکرار رمز عبور</label>
                    <input type="password" name="password_confirmation" class="form-control w-full" placeholder="تکرار رمز عبور">
                </div>
            </div>
            <div class="flex gap-4 mt-6">
                <button type="submit" class="btn btn-primary flex-1">ذخیره تغییرات</button>
                <a href="/dash" class="btn btn-outline-secondary flex-1 text-center">انصراف</a>
            </div>
        </form>
    </div>
</div>
