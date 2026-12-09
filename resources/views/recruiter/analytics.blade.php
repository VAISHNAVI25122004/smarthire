@extends('layouts.recruiter')

@section('title', 'Analytics')
@section('header', 'Recruitment analytics')

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Recruitment analytics</h2>
            <p class="text-sm text-slate-500">Track performance and placement insights across your jobs.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5">
                <p class="text-sm text-slate-600">Total applicants</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $total }}</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5">
                <p class="text-sm text-slate-600">Hired</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $hired }}</p>
            </div>
            <div class="rounded-xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5">
                <p class="text-sm text-slate-600">Avg time to hire</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $avgDays !== null ? $avgDays.' days' : '—' }}</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5">
                <p class="text-sm text-slate-600">Placement rate</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $placementRate }}%</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">Application funnel</h3>
                <p class="text-sm text-slate-500 mb-4">Applicants at each stage right now</p>
                <div class="h-72">
                    <canvas id="funnelChart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">Applicants by branch</h3>
                <p class="text-sm text-slate-500 mb-4">Top branches</p>
                <div class="h-72">
                    <canvas id="branchChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">Hiring trend</h3>
                <p class="text-sm text-slate-500 mb-4">Applications and hires, last 6 months</p>
                <div class="h-72">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">Top skills in demand</h3>
                <p class="text-sm text-slate-500 mb-4">Most requested in your jobs</p>
                @php $maxSkill = max(1, $skills->max() ?? 1); @endphp
                @forelse ($skills as $skill => $count)
                    <div class="mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-slate-800">{{ $skill }}</span>
                            <span class="text-slate-500">{{ $count }}</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-violet-500"
                                 style="width: {{ round($count / $maxSkill * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Add required skills to your jobs to see demand here.</p>
                @endforelse
            </div>
        </div>
    </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    @php
        $funnelValues = [$byStatus['applied'], $byStatus['shortlisted'], $byStatus['interview'], $byStatus['selected'] + $byStatus['offered'] + $byStatus['accepted']];
        $branchLabels = $branchCounts->keys()->values()->all();
        $branchValues = $branchCounts->values()->all();
    @endphp
    <script>
        (function () {
            new Chart(document.getElementById('funnelChart'), {
                type: 'bar',
                data: {
                    labels: ['Applied', 'Shortlisted', 'Interview', 'Selected'],
                    datasets: [{
                        data: {!! json_encode($funnelValues) !!},
                        backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981'],
                        borderRadius: 8,
                    }],
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            });

            new Chart(document.getElementById('branchChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($branchLabels) !!},
                    datasets: [{
                        data: {!! json_encode($branchValues) !!},
                        backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#ec4899', '#06b6d4'],
                    }],
                },
                options: { plugins: { legend: { position: 'bottom' } } },
            });

            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($monthLabels) !!},
                    datasets: [
                        {
                            label: 'Applications',
                            data: {!! json_encode($applicationsPerMonth) !!},
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.15)',
                            fill: true,
                            tension: 0.35,
                        },
                        {
                            label: 'Hires',
                            data: {!! json_encode($hiresPerMonth) !!},
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.15)',
                            fill: true,
                            tension: 0.35,
                        },
                    ],
                },
                options: {
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            });
        })();
    </script>
@endsection