@php $c = $course ?? null; @endphp

@if($errors->any())
    <x-alert type="error" class="mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </x-alert>
@endif

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">Basic Information</h3>
            <div class="space-y-4">
                <x-input name="title" label="Title" :value="$c->title ?? ''" required />
                <x-input name="slug" label="Slug" :value="$c->slug ?? ''" required />
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-navy-800 mb-1.5">Category</label>
                        <select name="category_id" required class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $c->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-800 mb-1.5">Instructor</label>
                        <select name="instructor_id" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                            <option value="">— None —</option>
                            @foreach($instructors as $ins)
                                <option value="{{ $ins->id }}" @selected(old('instructor_id', $c->instructor_id ?? '') == $ins->id)>{{ $ins->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Short Description</label>
                    <textarea name="short_description" rows="2" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('short_description', $c->short_description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Full Description</label>
                    <textarea name="description" rows="5" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('description', $c->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Overview</label>
                    <textarea name="overview" rows="4" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('overview', $c->overview ?? '') }}</textarea>
                </div>
            </div>
        </x-card>

        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">Curriculum Details (one per line)</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Learning Objectives</label>
                    <textarea name="learning_objectives" rows="4" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('learning_objectives', is_array($c->learning_objectives ?? null) ? implode("\n", $c->learning_objectives) : '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Requirements</label>
                    <textarea name="requirements" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('requirements', is_array($c->requirements ?? null) ? implode("\n", $c->requirements) : '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Target Audience</label>
                    <textarea name="target_audience" rows="3" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('target_audience', is_array($c->target_audience ?? null) ? implode("\n", $c->target_audience) : '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">What Students Will Learn</label>
                    <textarea name="what_you_learn" rows="4" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('what_you_learn', is_array($c->what_you_learn ?? null) ? implode("\n", $c->what_you_learn) : '') }}</textarea>
                </div>
            </div>
        </x-card>

        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">SEO</h3>
            <div class="space-y-4">
                <x-input name="seo_title" label="SEO Title" :value="$c->seo_title ?? ''" />
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">SEO Description</label>
                    <textarea name="seo_description" rows="2" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">{{ old('seo_description', $c->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </x-card>
    </div>

    <div class="space-y-4">
        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">Pricing & Settings</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_free" value="0">
                    <input type="checkbox" name="is_free" value="1" id="is_free" @checked(old('is_free', $c->is_free ?? false)) class="rounded">
                    <label for="is_free" class="text-sm text-navy-800">Free course</label>
                </div>
                <x-input name="price" type="number" step="0.01" label="Price" :value="$c->price ?? 0" required />
                <x-input name="discount_price" type="number" step="0.01" label="Discount Price (optional)" :value="$c->discount_price ?? ''" />
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-navy-800 mb-1.5">Level</label>
                        <select name="level" class="w-full rounded-lg border border-navy-200 px-3 py-2.5 text-sm">
                            @foreach(['beginner', 'intermediate', 'advanced'] as $lvl)
                                <option value="{{ $lvl }}" @selected(old('level', $c->level ?? 'beginner') === $lvl)>{{ ucfirst($lvl) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-input name="language" label="Language" :value="$c->language ?? 'en'" required />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <x-input name="duration_minutes" type="number" label="Duration (min)" :value="$c->duration_minutes ?? 0" />
                    <x-input name="access_duration_days" type="number" label="Access Days (blank = lifetime)" :value="$c->access_duration_days ?? ''" />
                </div>
            </div>
        </x-card>

        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">Images</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Thumbnail</label>
                    @if($c && $c->thumbnail)
                        <img src="{{ Storage::url($c->thumbnail) }}" class="w-full h-32 object-cover rounded-lg mb-2">
                    @endif
                    <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-navy-800 mb-1.5">Banner</label>
                    @if($c && $c->banner)
                        <img src="{{ Storage::url($c->banner) }}" class="w-full h-32 object-cover rounded-lg mb-2">
                    @endif
                    <input type="file" name="banner" accept="image/*" class="w-full text-sm">
                </div>
            </div>
        </x-card>

        <x-card>
            <h3 class="font-semibold text-navy-900 mb-4">Visibility</h3>
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $c->is_published ?? false)) class="rounded">
                    <label for="is_published" class="text-sm text-navy-800">Published</label>
                </div>
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $c->is_featured ?? false)) class="rounded">
                    <label for="is_featured" class="text-sm text-navy-800">Featured</label>
                </div>
            </div>
        </x-card>
    </div>
</div>