<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <!-- Overview Section  -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#56ccf280]">
                <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/stethoscope.svg') }}" loading="lazy" alt="stethoscope icon" />
                </div>
                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                    {{ $totalDoctors }}
                </div>
                <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                    Total Doctor
                </p>
            </div>
            <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#ffe37e80]">
                <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/Sleep.svg') }}" loading="lazy" alt="sleep icon" />
                </div>
                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                    {{ $totalPatients }}
                </div>
                <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                    Total Patients
                </p>
            </div>
            <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#f256594d]">
                <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/calender.svg') }}" loading="lazy" alt="calendar icon" />
                </div>
                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                    {{ $totalAppointments }}
                </div>
                <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                    Appointment
                </p>
            </div>
            <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#6fcf9780]">
                <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/paid.svg') }}" loading="lazy" alt="paid icon" />
                </div>
                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                    <span class="font-medium lg:font-semibold">$</span> {{ number_format($totalBalance, 2) }}
                </div>
                <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                    Total Balance
                </p>
            </div>
        </section>
        <!-- Appointment Status Section  -->
        <section class="py-4 px-3 md:p-5 lg:p-6 rounded-lg md:rounded-xl bg-[white] mt-6">
            <div class="flex justify-between items-center flex-wrap gap-3">
                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                    Appointment Status
                </p>

                <select wire:model.live="selectedYear" class="select w-auto min-w-20 h-auto text-sm border-none font-semibold text-[#52525B] cursor-pointer focus:outline-none">
                    <option disabled>Year</option>
                    @foreach ($availableYears as $year)
                        <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="border border-[#E2E8F0] rounded-md md:rounded-lg py-4 px-3 md:p-5 lg:p-6 mt-4">
                <div class="w-full" id="dashboard-appointmentChart" wire:ignore></div>
            </div>
        </section>
        <!-- Chart and Most Clinic Section  -->
        <section class="chart-section grid md:grid-cols-2 lg:max-xl:[:not(body.sidebar-active_.chart-section)]:grid-cols-1 gap-3 mt-6">
            <div class="py-4 px-3 md:p-5 lg:p-6 rounded-lg md:rounded-xl bg-[white]">
                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                    Time vs Appointment
                </p>
                <div id="dashboard-timeAppointmentChart" wire:ignore></div>
            </div>
            <div class="py-4 px-3 md:p-5 lg:p-6 rounded-lg md:rounded-xl bg-[white]">
                <div class="grid grid-cols-[1fr_auto] items-start gap-2">
                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                        Top 5 Most Visited Clinical Areas
                    </p>
                    {{-- <a href="#" class="flex items-center flex-wrap gap-1 rounded-md transition-all hover:opacity-80">
                        <span class="text-sm font-semibold text-[#52525B]">View Details</span>
                        <i data-lucide="chevron-right" class="max-w-5"></i>
                    </a> --}}
                </div>
                <div class="max-h-[350px] overflow-y-auto">
                    @php
                        $colors = ['#B3E5BE', '#C2EBF9', '#FBD9D9', '#FEEDCD', '#C6FEA8'];
                        $maxCount = $mostVisitedAreas->isNotEmpty() ? $mostVisitedAreas->max('count') : 1;
                    @endphp
                    @forelse ($mostVisitedAreas as $index => $area)
                        @php
                            $percentage = $maxCount > 0 ? ($area['count'] / $maxCount) * 100 : 0;
                            $color = $colors[$index % count($colors)] ?? '#B3E5BE';
                        @endphp
                        <div class="grid grid-cols-[auto_1fr] md:grid-cols-[auto_1fr_0.5fr] items-center gap-3 mt-3">
                            <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-[#F8FAFC]">
                                <img src="{{ asset($area['icon']) }}" loading="lazy" alt="{{ $area['name'] }} icon" />
                            </div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#52525B] line-clamp-2">
                                {{ $area['name'] }}
                            </p>
                            <div class="text-xs md:text-sm font-medium lg:font-bold text-[#030712] py-2 md:py-3 px-3 md:px-4 rounded-md md:rounded-lg max-md:col-span-2" style="background-color: {{ $color }}; width: {{ max(45, $percentage) }}%;">
                                {{ number_format($area['count']) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-sm text-[#52525B]">
                            No clinical area data available
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
</div>

@push('scripts')
    <script>
        (function() {
            // Chart instances
            let appointmentChart = null;
            let timeAppointmentChart = null;

            // Chart colors
            const monthColors = [
                "#22C55E", "#E91E63", "#56cbf2d7", "#9C27B0", "#F44336",
                "#1D6886", "#9C27B0", "#F44336", "#1229a7fd", "#6fcf97e8",
                "#22C55E", "#E91E63"
            ];

            // Initialize appointment status chart
            function initAppointmentChart(data) {
                const chartEl = document.querySelector("#dashboard-appointmentChart");
                if (!chartEl) return;

                // Clear the container first
                chartEl.innerHTML = '';

                // Destroy existing chart if it exists
                if (appointmentChart) {
                    try {
                        appointmentChart.destroy();
                    } catch (e) {
                        console.error('Error destroying chart:', e);
                    }
                    appointmentChart = null;
                }

                if (!data || data.length === 0) {
                    chartEl.innerHTML = '<div class="text-center py-8 text-gray-500">No appointment data available</div>';
                    return;
                }

                // Prepare series data for grouped bar chart
                const seriesData = [{
                        name: 'Pending',
                        data: data.map(item => item.pending || 0)
                    },
                    {
                        name: 'Approved',
                        data: data.map(item => item.approved || 0)
                    },
                    {
                        name: 'Completed',
                        data: data.map(item => item.completed || 0)
                    },
                    {
                        name: 'Canceled',
                        data: data.map(item => item.canceled || 0)
                    }
                ];

                const barChartOptions = {
                    series: seriesData,
                    chart: {
                        height: 350,
                        type: "bar",
                        width: "100%",
                        toolbar: {
                            show: false
                        }
                    },
                    colors: ["#F59E0B", "#22C55E", "#3B82F6", "#EF4444"],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: "55%",
                            borderRadius: 8,
                            dataLabels: {
                                position: "top"
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    legend: {
                        show: true,
                        position: "top",
                        horizontalAlign: "right",
                        fontSize: "14px",
                        markers: {
                            width: 12,
                            height: 12,
                            radius: 6
                        }
                    },
                    xaxis: {
                        categories: data.map(item => item.month.toUpperCase()),
                        labels: {
                            style: {
                                colors: monthColors,
                                fontSize: "12px",
                                fontWeight: 600,
                            },
                        },
                    },
                    yaxis: {
                        title: {
                            text: "Number of Appointments"
                        },
                        labels: {
                            style: {
                                fontSize: "12px"
                            }
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + " appointments"
                            }
                        }
                    }
                };

                appointmentChart = new ApexCharts(chartEl, barChartOptions);
                appointmentChart.render();
            }

            // Initialize time vs appointment chart
            function initTimeAppointmentChart(data) {
                const chartEl = document.querySelector("#dashboard-timeAppointmentChart");
                if (!chartEl) return;

                // Clear the container first
                chartEl.innerHTML = '';

                // Destroy existing chart if it exists
                if (timeAppointmentChart) {
                    try {
                        timeAppointmentChart.destroy();
                    } catch (e) {
                        console.error('Error destroying chart:', e);
                    }
                    timeAppointmentChart = null;
                }

                if (!data || data.length === 0) {
                    chartEl.innerHTML = '<div class="text-center py-8 text-gray-500">No time data available</div>';
                    return;
                }

                // Use fixed color ranges like the original
                const colorRanges = [{
                        from: 0,
                        to: 5,
                        name: "Low",
                        color: "#FF9800",
                    },
                    {
                        from: 6,
                        to: 20,
                        name: "Medium",
                        color: "#1D6886",
                    },
                    {
                        from: 21,
                        to: 45,
                        name: "High",
                        color: "#9C27B0",
                    },
                    {
                        from: 46,
                        to: 100,
                        name: "Extreme",
                        color: "#22C55E",
                    },
                ];

                const heatMapOptions = {
                    series: data,
                    chart: {
                        height: 350,
                        type: "heatmap",
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        heatmap: {
                            shadeIntensity: 0.5,
                            radius: 4,
                            useFillColorAsStroke: false,
                            colorScale: {
                                ranges: colorRanges,
                            },
                        },
                    },
                    xaxis: {
                        categories: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
                        labels: {
                            style: {
                                fontSize: "13px",
                                fontWeight: 600,
                                colors: "#52525B",
                            },
                        },
                    },
                    yaxis: {
                        labels: {
                            style: {
                                fontSize: "12px",
                                fontWeight: 500,
                                colors: "#52525B",
                            },
                        },
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: "11px",
                            fontWeight: 600,
                            colors: ["#000"]
                        }
                    },
                    stroke: {
                        width: 1,
                        colors: ["#fff"]
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + " appointments"
                            }
                        }
                    }
                };

                timeAppointmentChart = new ApexCharts(chartEl, heatMapOptions);
                timeAppointmentChart.render();
            }

            // Function to update charts with new data
            function updateCharts() {
                const appointmentStatusEl = document.querySelector('[data-appointment-status]');
                const timeAppointmentEl = document.querySelector('[data-time-appointment]');

                if (appointmentStatusEl) {
                    try {
                        const data = JSON.parse(appointmentStatusEl.textContent);
                        initAppointmentChart(data);
                    } catch (e) {
                        console.error('Error parsing appointment status data:', e);
                    }
                }

                if (timeAppointmentEl) {
                    try {
                        const data = JSON.parse(timeAppointmentEl.textContent);
                        initTimeAppointmentChart(data);
                    } catch (e) {
                        console.error('Error parsing time appointment data:', e);
                    }
                }
            }

            // Wait for ApexCharts to be available
            function waitForApexCharts(callback) {
                if (typeof ApexCharts !== 'undefined') {
                    callback();
                } else {
                    setTimeout(() => waitForApexCharts(callback), 100);
                }
            }

            // Initialize charts
            function initializeCharts() {
                waitForApexCharts(() => {
                    updateCharts();
                });
            }

            // Initialize on page load
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeCharts);
            } else {
                // DOM already loaded
                setTimeout(initializeCharts, 300);
            }

            // Update when Livewire updates
            document.addEventListener('livewire:init', function() {
                Livewire.hook('morph.updated', () => {
                    setTimeout(() => {
                        waitForApexCharts(() => {
                            updateCharts();
                        });
                    }, 200);
                });
            });

            // Handle if Livewire is already initialized
            if (typeof Livewire !== 'undefined') {
                if (Livewire.hook) {
                    Livewire.hook('morph.updated', () => {
                        setTimeout(() => {
                            waitForApexCharts(() => {
                                updateCharts();
                            });
                        }, 200);
                    });
                }
            }
        })();
    </script>
    <!-- Hidden elements to store data for JavaScript access -->
    <script type="application/json" data-appointment-status style="display: none;">@json($appointmentStatusData)</script>
    <script type="application/json" data-time-appointment style="display: none;">@json($timeAppointmentData)</script>
@endpush
