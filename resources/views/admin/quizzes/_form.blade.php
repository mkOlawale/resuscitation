@php $q = $quiz ?? null; @endphp
@if($errors->any())
    <x-alert type="error" class="mb-4"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
@endif
<x-card>
    <div class="space-y-4">
        <x-input name="title" label="Title" :value="$q->title ?? ''" required />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Instructions</label>
            <textarea name="instructions" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('instructions', $q->instructions ?? '') }}</textarea>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-navy-800 mb-1.5">Module (optional)</label>
                <select name="course_module_id" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                    <option value="">— None —</option>
                    @foreach($modules as $m)
                        <option value="{{ $m->id }}" @selected(old('course_module_id', $q->course_module_id ?? '') == $m->id)>{{ $m->title }}</option>
                    @endforeach
                </select>
            </div>
            <x-input name="pass_percentage" type="number" label="Pass %" :value="$q->pass_percentage ?? 70" required />
            <x-input name="time_limit_minutes" type="number" label="Time Limit (min, blank = none)" :value="$q->time_limit_minutes ?? ''" />
        </div>
        <x-input name="max_attempts" type="number" label="Max Attempts (blank = unlimited)" :value="$q->max_attempts ?? ''" />
        <div class="grid md:grid-cols-2 gap-3">
            @foreach([
                'randomize_questions' => 'Randomize questions',
                'randomize_options' => 'Randomize options',
                'show_results_immediately' => 'Show results immediately',
                'show_explanations' => 'Show explanations after submit',
                'is_published' => 'Published',
                'is_mandatory' => 'Mandatory',
                'is_final_exam' => 'Final Exam',
            ] as $field => $label)
                <label class="flex items-center gap-2 text-sm text-navy-800">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $q->$field ?? ($field === 'show_results_immediately'))) class="rounded">
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </div>
</x-card>