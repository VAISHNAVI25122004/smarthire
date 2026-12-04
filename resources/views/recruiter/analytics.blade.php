<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Analytics</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-4">Applications by status</h3>

                @php $max = max(1, $byStatus->max()); @endphp

                @foreach ($byStatus as $status => $total)
                    <div class="flex items-center gap-3 mb-2 text-sm">
                        <span class="w-24 capitalize">{{ $status }}</span>
                        <div class="flex-1 bg-gray-100 rounded h-4">
                            <div class="bg-gray-800 h-4 rounded" style="width: {{ round($total / $max * 100) }}%"></div>
                        </div>
                        <span class="w-8 text-right">{{ $total }}</span>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
                <h3 class="font-semibold mb-4">Applicants per drive</h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Drive</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Applicants</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($drives as $drive)
                            <tr class="border-t">
                                <td class="p-3">{{ $drive->title }}</td>
                                <td class="p-3 capitalize">{{ $drive->status }}</td>
                                <td class="p-3">{{ $drive->applications_count }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="3">No drives yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>