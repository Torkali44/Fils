@extends('layouts.admin') @section('title','الدول')
@section('content')
<div class="mb-4"><a href="{{ route('admin.countries.create') }}" class="btn-primary">+ دولة جديدة</a></div>
@include('admin.partials.filter', ['placeholder' => 'ابحث باسم الدولة...'])
<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-fils-green text-white"><tr><th class="p-3 text-right">الاسم</th><th>العلم</th><th>ISO2</th><th>المعرّف</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $it)
            <tr class="border-t text-center">
                <td class="p-3 text-right font-semibold">{{ $it->name_ar }}</td>
                <td class="text-2xl">{{ $it->flag }}</td>
                <td>{{ $it->iso2 }}</td>
                <td class="font-mono text-xs">{{ $it->slug }}</td>
                <td class="py-2">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('admin.countries.edit',$it) }}" class="text-fils-gold font-semibold">تعديل</a>
                        <form method="POST" action="{{ route('admin.countries.destroy',$it) }}" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE')<button class="text-red-600">حذف</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-8 text-center text-fils-ink/50">لا توجد دول.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
