
@php
 $user = auth()->user();
 $branches = $user->isOwner()
 ? \App\Models\Branch::where('is_active', true)->orderBy('name')->get()
 : $user->branches()->where('branches.is_active', true)->orderBy('name')->get();
 $activeId = session('active_branch_id');
@endphp
@if($branches->count() > 1)
 <form method="POST" action="{{ route('branch.switch') }}" class="inline">
 @csrf
 <select name="branch_id" onchange="this.form.submit()"
 class="text-sm border-gray-300 rounded-md shadow-sm">
 @foreach($branches as $branch)
 <option value="{{ $branch->id }}" @selected($branch->id == $activeId)>
 {{ $branch->name }}
 </option>
 @endforeach
 </select>
 </form>
@elseif($branches->count() === 1)
 <span class="text-sm font-medium text-gray-800">{{ $branches->first()->name
}}</span>
@else
 <span class="text-sm text-red-600">Tidak ada cabang</span>
 @endif
