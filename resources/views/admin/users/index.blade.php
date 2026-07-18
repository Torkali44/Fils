@extends('layouts.admin') @section('title','المستخدمون')
@section('content')
<div class="mb-4"><a href="{{ route('admin.users.create') }}" class="btn-primary">+ إضافة مستخدم</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث بالاسم أو الهاتف أو المتجر...', 'selects' => [
    ['name'=>'role', 'label'=>'الدور', 'options'=>$roles->pluck('label_ar','name')->all()],
]])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white">
            <tr><th class="p-3 text-right">الاسم</th><th>الهاتف</th><th>المتجر</th><th>الأدوار</th><th>الحالة</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-semibold">{{ $it->name }}</td>
                <td dir="ltr">{{ $it->country_code }} {{ $it->phone }}</td>
                <td>{{ $it->shop_name ?? '—' }}</td>
                <td>
                    @foreach($it->roles as $role)<span class="chip">{{ $role->label_ar }}</span>@endforeach
                </td>
                <td>{!! $it->is_active ? '<span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">مفعّل</span>' : '<span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">موقوف</span>' !!}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.users.edit',$it) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.users.destroy',$it) }}" onsubmit="return confirm('حذف هذا المستخدم؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-8 text-center text-fils-ink/50">لا يوجد مستخدمون.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
