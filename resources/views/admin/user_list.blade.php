<div id="user-list" class="content-section hidden">
    <div class="flex flex-wrap items-center justify-between mb-8">
        <h2 class="text-2xl font-extrabold text-gray-900">User Management</h2>
        <input type="text" id="searchInput" class="form-control w-64 text-sm" placeholder="Search..." oninput="filterTable()">
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">#</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">Name</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">Email</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">Role</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-600">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-100">
                    @foreach($users as $index => $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $users->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $user->name }} {{ $user->lastname }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            @php
                                $primaryRole = $user->roles->first();
                                $roleSlug = $primaryRole ? $primaryRole->slug : 'member';
                                $roleName = $primaryRole ? $primaryRole->name : 'Member';
                                $badgeClass = match($roleSlug) {
                                    'super-admin' => 'bg-purple-100 text-purple-700',
                                    'admin' => 'bg-blue-100 text-blue-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                {{ $roleName }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->status === 'blocked')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Blocked</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Active</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ url('dash/edit_user', $user->id) }}" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm font-bold hover:bg-blue-100 transition">Edit</a>
                                <form action="{{ url('dash/delete_user', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-bold hover:bg-red-100 transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if(count($users) == 0)
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">No users found</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const rows = document.getElementById('tableBody').getElementsByTagName('tr');
    for (let row of rows) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
    }
}
</script>
