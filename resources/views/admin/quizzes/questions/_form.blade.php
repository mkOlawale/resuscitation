@php $question = $question ?? null; @endphp
@if($errors->any())
    <x-alert type="error" class="mb-4"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert>
@endif

<div class="space-y-4" x-data="questionForm()">
    <div>
        <label class="block text-sm font-medium text-navy-800 mb-1.5">Type</label>
        <select name="type" x-model="type" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
            <option value="multiple_choice">Multiple Choice (single answer)</option>
            <option value="multiple_select">Multiple Select (multiple answers)</option>
            <option value="true_false">True / False</option>
            <option value="short_answer">Short Answer (manual grading)</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-navy-800 mb-1.5">Question</label>
        <textarea name="question" rows="3" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('question', $question->question ?? '') }}</textarea>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <x-input name="marks" type="number" label="Marks" :value="$question->marks ?? 1" required />
        <x-input name="sort_order" type="number" label="Sort Order" :value="$question->sort_order ?? 0" />
    </div>

    <div>
        <label class="block text-sm font-medium text-navy-800 mb-1.5">Explanation (optional)</label>
        <textarea name="explanation" rows="2" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('explanation', $question->explanation ?? '') }}</textarea>
    </div>

    {{-- Options for choice types --}}
    <div x-show="type === 'multiple_choice' || type === 'multiple_select' || type === 'true_false'">
        <label class="block text-sm font-medium text-navy-800 mb-2">Options <span class="text-xs text-navy-500">— tick correct answer(s)</span></label>
        <div class="space-y-2">
            @php
                $existing = old('options', $question?->options?->map(fn($o) => ['text' => $o->option_text, 'is_correct' => $o->is_correct])->toArray() ?? []);
                if (empty($existing)) {
                    $existing = $question && in_array($question->type, ['multiple_choice', 'multiple_select', 'true_false'])
                        ? []
                        : [['text' => '', 'is_correct' => false]];
                }
            @endphp
            <template x-for="(opt, i) in options" :key="i">
                <div class="flex items-center gap-2">
                    <input type="text" :name="`options[${i}][text]`" x-model="opt.text" placeholder="Option text" class="flex-1 rounded-lg border border-navy-200 px-3 py-2 text-sm">
                    <input type="checkbox" :name="`options[${i}][is_correct]`" value="1" x-model="opt.is_correct" class="rounded">
                    <button type="button" @click="options.splice(i, 1)" class="text-xs text-red-600 hover:underline">✕</button>
                </div>
            </template>
            <button type="button" @click="options.push({ text: '', is_correct: false })" class="text-sm text-teal-600 hover:underline">+ Add option</button>
        </div>
    </div>

    <div x-show="type === 'short_answer'" x-cloak class="text-sm text-navy-600 bg-navy-50 p-3 rounded-lg">
        Short answer questions require manual grading after submission. Students will type their answer in a text box.
    </div>
</div>

<script>
function questionForm() {
    return {
        type: '{{ old('type', $question->type ?? 'multiple_choice') }}',
        options: @json($existing),
    }
}
</script>