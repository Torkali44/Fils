{{-- Reusable admin filter bar. Params: $placeholder (string), $selects (array of ['name','label','options'=>[val=>label]]) --}}
@php($selects = $selects ?? [])
<form method="GET" class="card p-4 mb-5 flex flex-wrap items-end gap-3">
    <div class="flex-1 min-w-[200px]">
        <label class="label">بحث</label>
        <input name="q" value="{{ request('q') }}" class="input" placeholder="{{ $placeholder ?? 'ابحث...' }}">
    </div>
    @foreach($selects as $sel)
        <div class="min-w-[150px]">
            <label class="label">{{ $sel['label'] }}</label>
            <select name="{{ $sel['name'] }}" class="input">
                <option value="">الكل</option>
                @foreach($sel['options'] as $val => $lbl)
                    <option value="{{ $val }}" @selected((string) request($sel['name']) === (string) $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
    <div class="flex gap-2">
        <button class="btn-primary">تصفية</button>
        <a href="{{ url()->current() }}" class="btn-ghost">إعادة تعيين</a>
    </div>
</form>
