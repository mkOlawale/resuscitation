@php $l = $lesson ?? null; @endphp

@if($errors->any())
    <x-alert type="error" class="mb-4">
        <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </x-alert>
@endif

<div class="space-y-4">
    <x-input name="title" label="Title" :value="$l->title ?? ''" required />
    <x-input name="slug" label="Slug" :value="$l->slug ?? ''" required />

    <div>
        <label class="block text-sm font-medium text-navy-800 mb-1.5">Type</label>
        <select name="type" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
            @foreach(['theory' => 'Theory', 'video' => 'Video', 'pdf' => 'PDF / Document', 'quiz' => 'Quiz'] as $val => $label)
                <option value="{{ $val }}" @selected(old('type', $l->type ?? 'theory') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-navy-800 mb-1.5">Content (HTML allowed)</label>
        <textarea name="content" rows="10" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm font-mono">{{ old('content', $l->content ?? '') }}</textarea>
        <p class="text-xs text-navy-500 mt-1">Use HTML for rich formatting: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;, etc.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <x-input name="video_url" label="Video URL (embed URL)" :value="$l->video_url ?? ''" />
        <div>
            <label class="block text-sm font-medium text-navy-800 mb-1.5">Video Provider</label>
            <select name="video_provider" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                <option value="">—</option>
                <option value="youtube" @selected(old('video_provider', $l->video_provider ?? '') === 'youtube')>YouTube</option>
                <option value="vimeo" @selected(old('video_provider', $l->video_provider ?? '') === 'vimeo')>Vimeo</option>
            </select>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <x-input name="duration_minutes" type="number" label="Duration (min)" :value="$l->duration_minutes ?? 0" />
        <x-input name="sort_order" type="number" label="Sort Order" :value="$l->sort_order ?? 0" />
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <label class="flex items-center gap-2 text-sm text-navy-800">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $l->is_published ?? true)) class="rounded">
            Published
        </label>
        <label class="flex items-center gap-2 text-sm text-navy-800">
            <input type="hidden" name="is_free_preview" value="0">
            <input type="checkbox" name="is_free_preview" value="1" @checked(old('is_free_preview', $l->is_free_preview ?? false)) class="rounded">
            Free Preview
        </label>
        <label class="flex items-center gap-2 text-sm text-navy-800">
            <input type="hidden" name="is_mandatory" value="0">
            <input type="checkbox" name="is_mandatory" value="1" @checked(old('is_mandatory', $l->is_mandatory ?? true)) class="rounded">
            Mandatory
        </label>
    </div>
</div>