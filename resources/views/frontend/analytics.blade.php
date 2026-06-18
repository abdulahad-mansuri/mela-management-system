@extends('layouts.frontend')

@section('content')
    <!-- Header area with premium neon title -->
    <div class="max-w-7xl mx-auto px-6 pt-24 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-6 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Real-time Operations Telemetry
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white mb-6 font-display">
            Live Cloud <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Analytics Dashboard</span>
        </h1>
        <p class="max-w-2xl mx-auto text-sm sm:text-base text-slate-400 mb-12 leading-relaxed">
            Monitor real-time gate transaction velocity, crowd occupancy, peak times forecast, and ride diagnostic data monitored under MelaFest ERP.
        </p>
    </div>

    <!-- Live Cloud Analytics -->
    <section id="analytics-section" class="max-w-7xl mx-auto px-6 pb-24 border-t border-white/5 bg-slate-950/10">
        <div class="text-center max-w-2xl mx-auto mb-16 pt-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Live Cloud Monitoring</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-display mb-4">MelaFest ERP Live Analytics</h2>
            <p class="text-slate-400 font-medium">Verify real-time revenue velocity, visitor statistics, crowd density graphs, and peak hour predictions.</p>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Left Chart -->
            <div class="lg:col-span-8 glass-card p-6 sm:p-8 rounded-3xl text-left">
                <div class="flex items-center justify-between pb-4 border-b border-white/5 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-white font-display"><i class="fa-solid fa-chart-area text-purple-400 mr-2"></i>Ticketing Revenue trends</h3>
                        <p class="text-xs text-slate-400">Sales aggregated in real-time across POS entry gates and ride kiosks</p>
                    </div>
                    <span class="text-xs bg-purple-500/10 text-purple-400 font-bold px-2.5 py-1 rounded-full border border-purple-500/20">Live Sync</span>
                </div>
                <!-- ApexChart Container -->
                <div id="apexRevenueChart" class="w-full"></div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-6">
                <!-- Radial Bar Chart for Crowd Occupancy -->
                <div class="glass-card p-6 rounded-3xl text-left flex-1">
                    <h3 class="text-base font-bold text-white mb-4 font-display"><i class="fa-solid fa-users-rays text-cyan-400 mr-2"></i>Live Crowd Density</h3>
                    <div id="apexCrowdRadialChart" class="w-full"></div>
                </div>

                <!-- KPI checklist -->
                <div class="glass-card p-6 rounded-3xl text-left space-y-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-hourglass-half text-purple-400 mr-1.5"></i>Avg Ride Queue</span>
                        <span class="font-bold text-white">12 Mins</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-clock text-cyan-400 mr-1.5"></i>Peak Hours Prediction</span>
                        <span class="font-bold text-white">06:00 PM - 10:00 PM</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-cash-register text-pink-400 mr-1.5"></i>POS Active Node Ticker</span>
                        <span class="font-bold text-emerald-400">98% Active</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <!-- ApexCharts Live Configurations -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const themeColors = ['#8B5CF6', '#06B6D4', '#ec4899', '#3b82f6'];

            // 1. Apex Ticketing Revenue Trend Area Chart
            const revenueOptions = {
                chart: {
                    type: 'area',
                    height: 300,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    background: 'transparent'
                },
                colors: [themeColors[0], themeColors[1]],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.25,
                        opacityTo: 0.02,
                        stops: [0, 90, 100]
                    }
                },
                series: [{
                    name: 'Entrance Tickets (₹)',
                    data: [12000, 19000, 15000, 25000, 32000, 58000, 64000]
                }, {
                    name: 'Ride Kiosk Bookings (₹)',
                    data: [8000, 14000, 11000, 18000, 24000, 42000, 49000]
                }],
                grid: {
                    borderColor: 'rgba(255, 255, 255, 0.03)',
                    xaxis: { lines: { show: true } },
                    yaxis: { lines: { show: true } }
                },
                xaxis: {
                    categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    labels: { style: { colors: '#94a3b8' } }
                },
                yaxis: {
                    labels: { style: { colors: '#94a3b8' } }
                },
                tooltip: {
                    theme: 'dark'
                },
                legend: {
                    labels: { colors: '#94a3b8' }
                }
            };
            const revenueChart = new ApexCharts(document.querySelector("#apexRevenueChart"), revenueOptions);
            revenueChart.render();

            // 2. Apex Live Crowd Density Radial Bar Chart
            const radialOptions = {
                chart: {
                    type: 'radialBar',
                    height: 200,
                    fontFamily: 'Inter, sans-serif',
                },
                colors: [themeColors[0], themeColors[1]],
                series: [85, 95], // Rides area, Food court
                plotOptions: {
                    radialBar: {
                        dataLabels: {
                            name: {
                                fontSize: '14px',
                                color: '#94a3b8'
                            },
                            value: {
                                fontSize: '16px',
                                color: '#fff',
                                formatter: function (val) {
                                    return val + "%"
                                }
                            },
                            total: {
                                show: true,
                                label: 'Density',
                                color: '#94a3b8',
                                formatter: function (w) {
                                    return '85%'
                                }
                            }
                        },
                        track: {
                            background: 'rgba(255, 255, 255, 0.02)'
                        }
                    }
                },
                labels: ['Rides Area', 'Food Court'],
                stroke: { lineCap: 'round' }
            };
            const crowdChart = new ApexCharts(document.querySelector("#apexCrowdRadialChart"), radialOptions);
            crowdChart.render();
        });
    </script>
@endpush
