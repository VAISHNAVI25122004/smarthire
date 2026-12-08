@php($skills = app(\App\Services\ResumeSkillService::class)->effectiveSkills($resume))
@php($isRecruiter = auth()->user()->isRecruiter())

@if ($resume->analysed_at === null)
    <span class="text-gray-500">Not analysed yet</span>
@else
    @if ($skills->isEmpty())
        <p class="text-gray-500 text-sm">No listed skills found in resume text.</p>
    @else
        <ul class="space-y-2 text-sm">
            @foreach ($skills as $item)
                <li class="flex flex-wrap items-center gap-2">
                    <span class="font-medium {{ $item['status'] === 'removed' ? 'line-through text-gray-400' : '' }}">{{ $item['skill'] }}</span>

                    @if ($item['set_by'])
                        <span class="text-xs text-gray-500">
                            {{ $item['status'] === 'removed' ? 'removed' : 'changed' }} by {{ $item['set_by'] }}@if ($item['reason']): {{ $item['reason'] }}@endif
                        </span>
                    @endif

                    <form method="POST" action="{{ $storeRoute }}" class="inline-flex items-center gap-1">
                        @csrf
                        <input type="hidden" name="skill" value="{{ $item['skill'] }}">
                        <input type="hidden" name="action" value="{{ $item['status'] === 'removed' ? 'keep' : 'remove' }}">
                        @if ($isRecruiter)
                            <input type="text" name="reason" required maxlength="500" placeholder="Reason"
                                   aria-label="Reason for changing {{ $item['skill'] }}"
                                   class="border-gray-300 rounded-md text-xs">
                        @endif
                        <button class="text-xs underline">{{ $item['status'] === 'removed' ? 'Restore' : 'Remove' }}</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $storeRoute }}" class="mt-3 flex flex-wrap items-center gap-2 text-xs">
        @csrf
        <input type="hidden" name="action" value="add">
        <label for="add-skill-{{ $resume->id }}" class="sr-only">Add a skill</label>
        <input id="add-skill-{{ $resume->id }}" type="text" name="skill" required maxlength="100" placeholder="Add a skill"
               class="border-gray-300 rounded-md text-xs">
        @if ($isRecruiter)
            <label for="add-reason-{{ $resume->id }}" class="sr-only">Reason for adding</label>
            <input id="add-reason-{{ $resume->id }}" type="text" name="reason" required maxlength="500" placeholder="Reason"
                   class="border-gray-300 rounded-md text-xs">
        @endif
        <button class="underline">Add</button>
    </form>
@endif