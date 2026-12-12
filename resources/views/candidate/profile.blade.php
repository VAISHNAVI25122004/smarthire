@extends('layouts.candidate')

@section('title', 'Career & Profile')
@section('header', 'Career & Profile')

@section('content')
    @php
        $ringCircumference = 251.2;
        $ringOffset = $ringCircumference * (1 - $completion / 100);
        $strengthLabel = $completion >= 100 ? 'Excellent' : ($completion >= 70 ? 'Good' : 'Needs work');
        $inputClass = 'mt-1 block w-full rounded-lg border-slate-300 text-sm';
        $labelClass = 'block text-sm font-medium text-slate-700';
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Career & Profile</h2>
            <p class="text-sm text-slate-500">Keep your details current so recruiters and eligibility checks use the right information.</p>
        </div>

        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">{{ session('success') }}</div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <form method="POST" action="{{ route('candidate.profile.update') }}" class="space-y-6 lg:col-span-2">
                @csrf
                @method('PATCH')

                <section class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <h3 class="font-semibold text-slate-900">Personal details</h3>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label for="phone" class="{{ $labelClass }}">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="{{ $inputClass }}">
                            @error('phone') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="headline" class="{{ $labelClass }}">Headline</label>
                            <input id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" class="{{ $inputClass }}">
                            @error('headline') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="experience_years" class="{{ $labelClass }}">Years of experience (0 to 50)</label>
                            <input id="experience_years" name="experience_years" type="number" min="0" max="50" required
                                   value="{{ old('experience_years', $profile->experience_years) }}" class="{{ $inputClass }}">
                            @error('experience_years') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="skills" class="{{ $labelClass }}">Skills (comma separated)</label>
                        <textarea id="skills" name="skills" rows="3" class="{{ $inputClass }}"
                                  placeholder="For example: PHP, Laravel, MySQL">{{ old('skills', $profile->skills) }}</textarea>
                        @error('skills') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </section>

                <section class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <h3 class="font-semibold text-slate-900">Education</h3>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="college_name" class="{{ $labelClass }}">College name</label>
                            <input id="college_name" name="college_name" value="{{ old('college_name', $profile->college_name) }}" class="{{ $inputClass }}">
                            @error('college_name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="branch" class="{{ $labelClass }}">Branch</label>
                            <select id="branch" name="branch" class="{{ $inputClass }}">
                                <option value="">Select a branch</option>
                                @foreach (config('campus.branches', []) as $branch)
                                    <option value="{{ $branch }}" @selected(old('branch', $profile->branch) === $branch)>{{ $branch }}</option>
                                @endforeach
                            </select>
                            @error('branch') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="graduation_year" class="{{ $labelClass }}">Graduation year</label>
                            <input id="graduation_year" name="graduation_year" type="number" min="2000" max="2100" placeholder="e.g. 2027"
                                   value="{{ old('graduation_year', $profile->graduation_year) }}" class="{{ $inputClass }}">
                            @error('graduation_year') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="cgpa" class="{{ $labelClass }}">CGPA (out of 10)</label>
                            <input id="cgpa" name="cgpa" type="number" step="0.01" min="0" max="10" placeholder="e.g. 7.8"
                                   value="{{ old('cgpa', $profile->cgpa) }}" class="{{ $inputClass }}">
                            @error('cgpa') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="twelfth_percentage" class="{{ $labelClass }}">12th percentage</label>
                            <input id="twelfth_percentage" name="twelfth_percentage" type="number" step="0.01" min="0" max="100" placeholder="e.g. 85.5"
                                   value="{{ old('twelfth_percentage', $profile->twelfth_percentage) }}" class="{{ $inputClass }}">
                            @error('twelfth_percentage') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="backlogs" class="{{ $labelClass }}">Active backlogs (arrears)</label>
                            <input id="backlogs" name="backlogs" type="number" min="0" max="20" required
                                   value="{{ old('backlogs', $profile->backlogs) }}" class="{{ $inputClass }}">
                            @error('backlogs') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="academic_gap_years" class="{{ $labelClass }}">Academic gap (years)</label>
                            <input id="academic_gap_years" name="academic_gap_years" type="number" min="0" max="10" required
                                   value="{{ old('academic_gap_years', $profile->academic_gap_years) }}" class="{{ $inputClass }}">
                            @error('academic_gap_years') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <div class="flex justify-end">
                    <button class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">Save changes</button>
                </div>
            </form>

            <aside class="space-y-6">

                <section class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <h3 class="font-semibold text-slate-900">Profile photo</h3>

                    <div class="flex items-center gap-4">
                        @if ($profile->photo_path)
                            <img src="{{ route('candidate.profile.photo', ['v' => $profile->updated_at?->timestamp]) }}"
                                 alt="Your profile photo" class="h-20 w-20 rounded-full object-cover border border-slate-200">
                        @else
                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-2xl font-semibold text-slate-600" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <p class="text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB. Only you can see it.</p>
                    </div>

                    <form method="POST" action="{{ route('candidate.profile.photo.store') }}" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required
                               aria-label="Choose a profile photo" class="block w-full text-sm">
                        @error('photo') <p class="text-xs text-rose-700">{{ $message }}</p> @enderror
                        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Upload photo</button>
                    </form>

                    @if ($profile->photo_path)
                        <form method="POST" action="{{ route('candidate.profile.photo.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm underline text-rose-700">Remove photo</button>
                        </form>
                    @endif
                </section>

                
                <section class="bg-white rounded-xl border border-slate-200 p-6 text-center">
                    <p class="font-semibold text-slate-900">Profile strength</p>
                    <div class="relative mx-auto mt-4 h-28 w-28">
                        <svg viewBox="0 0 100 100" class="h-28 w-28 -rotate-90" aria-hidden="true">
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#e2e8f0" stroke-width="10"></circle>
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#2563eb" stroke-width="10" stroke-linecap="round"
                                    stroke-dasharray="{{ $ringCircumference }}" stroke-dashoffset="{{ $ringOffset }}"></circle>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-lg font-semibold text-slate-900">{{ $completion }}%</span>
                    </div>
                    <p class="mt-3 text-sm font-medium text-slate-700">{{ $strengthLabel }}</p>
                    <p class="text-xs text-slate-500">Includes your profile details and a current resume.</p>
                </section>

                <section class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
                    <h3 class="font-semibold text-slate-900">Skill gap analysis</h3>
                    <p class="text-sm text-slate-500">Skills that open jobs ask for, which aren't on your profile yet. Add the ones you have.</p>

                    <div class="flex flex-wrap gap-2 pt-1">
                        @forelse ($skillGaps as $skill => $count)
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-800">
                                {{ $skill }} <span class="text-blue-600">· {{ $count }} {{ Str::plural('job', $count) }}</span>
                            </span>
                        @empty
                            <p class="text-sm text-slate-500">No gaps right now. Your skills match the open jobs.</p>
                        @endforelse
                    </div>
                </section>

                <a href="{{ route('candidate.resumes.index') }}"
                   class="block bg-white rounded-xl border border-slate-200 p-5 text-sm font-medium text-blue-600 hover:shadow-md transition">
                    Manage resumes →
                </a>
            </aside>
        </div>
    </div>
@endsection