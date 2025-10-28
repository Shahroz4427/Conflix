<x-app-layout>

    <x-navbar />

    <div id="loading-spinner" class="fixed inset-0 flex items-center justify-center bg-white bg-opacity-75 z-50 hidden">
        <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-gray-900"></div>
    </div>

    <div class="mx-auto mt-3 px-2" style="max-width: 1200px;">
        <div class="overflow-x-auto">
            <div id="calendar" class="w-full min-h-[600px]"></div>
        </div>
    </div>

    @push('script')

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>

    <style>
        .text-desktop {
            font-size: 0.66rem;
        }

        /* Event Appearance */
        .fc-h-event {
            background-color: #012568 !important;
            border: 1px solid #012568 !important;
            color: white !important;
            border-radius: 0.375rem !important;
            padding: 2px 4px !important;
            font-size: 0.85rem !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Tailwind-like button styling */
        .fc .fc-button {
            background-color: #f3f4f6 !important;
            /* Tailwind gray-100 */
            color: #1f2937 !important;
            /* Tailwind gray-800 */
            border: 1px solid #d1d5db !important;
            /* Tailwind gray-300 */
            font-weight: 500 !important;
            padding: 0.4rem 0.75rem !important;
            font-size: 0.85rem !important;
            border-radius: 0.375rem !important;
            /* rounded-md */
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.2s ease-in-out;
            margin-left: 0.25rem;
            /* 👈 Add left margin */
        }

        .fc .fc-button:first-child {
            margin-left: 0 !important;
            /* Prevent margin on first button */
        }

        .fc .fc-button-group {
            gap: 0.25rem;
            /* Optional for modern spacing if group used */
        }

        .fc .fc-button:hover {
            background-color: #dbeafe !important;
            /* blue-100 */
            color: #1e40af !important;
            /* blue-800 */
        }

        /* Active tab styling */
        .fc .fc-button.active-tab {
            background-color: #1e3a8a !important;
            /* your custom blue */
            color: white !important;
        }

        /* Event class overrides */
        .case-event {
            background-color: #1e3a8a !important;
            color: white !important;
            padding: 4px 6px !important;
            border-radius: 0.375rem !important;
            font-size: 0.8rem !important;
        }

        .default-event {
            background-color: #6b7280 !important;
            color: white !important;
        }

        /* Calendar cell hover */
        .fc .fc-daygrid-day:hover {
            background-color: #f9fafb !important;
        }

 



        /* Responsive adjustments */
        @media (max-width: 767px) {
            .fc-toolbar-title {
                font-size: 1rem !important;
            }

            .text-mobile {
                font-size: 0.5rem;
            }

            .fc .fc-button {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.65rem !important;
            }

            .fc .fc-daygrid-day-number {
                font-size: 0.7rem !important;
                padding: 4px !important;
            }

            .fc .fc-event {
                font-size: 0.6rem !important;
                line-height: 0.9rem !important;
                padding: 2px 3px !important;
                white-space: normal !important;
                word-break: break-word !important;
            }

            .fc .fc-daygrid-day-frame {
                padding: 4px !important;
            }

            .fc .fc-daygrid-day {
                min-height: 80px !important;
            }

            .fc .fc-col-header-cell-cushion {
                font-size: 10px !important;
            }
        }
    </style>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const loadingSpinner = document.getElementById('loading-spinner');

            // Mapping view types to button classes
            function setActiveButton(viewType) {
                const buttonClassMap = {
                    dayGridMonth: 'fc-dayGridMonth-button',
                    dayGridWeek: 'fc-dayGridWeek-button',
                    dayGridDay: 'fc-customToday-button',
                };

                // Remove active-tab from all buttons
                document.querySelectorAll('.fc-button').forEach(btn => {
                    btn.classList.remove('active-tab');
                });

                // Add active-tab to the current view's button
                const activeClass = buttonClassMap[viewType];
                const activeBtn = document.querySelector(`.${activeClass}`);
                if (activeBtn) {
                    activeBtn.classList.add('active-tab');
                }
            }

            function createCalendar() {
                return new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next',
                        center: 'title',
                        right: 'customToday,dayGridMonth,dayGridWeek'
                    },
                    customButtons: {
                        customToday: {
                            text: 'Today',
                            click: function() {
                                calendar.gotoDate(new Date());
                                calendar.changeView('dayGridDay');
                                setActiveButton('dayGridDay');
                            }
                        }
                    },
                    height: 'auto',
                    contentHeight: 'auto',
                    events: @json($hearings),
                    eventContent: function(info) {
                        const isMobile = window.innerWidth <= 767;
                        if (isMobile) {
                            return {
                                html: `<div class="text-mobile"><strong>Case:</strong> ${info.event.extendedProps.case_number || 'Unknown'}</div>`
                            };
                        } else {
                            return {
                                html: `
                                <div class="text-desktop leading-tight">
                                    <strong>Case:</strong> ${info.event.extendedProps.case_number || 'Unknown'}<br>
                                    <strong>Client:</strong> ${info.event.extendedProps.client_name || 'Unknown'}<br>
                                    <strong>Time:</strong> ${info.event.extendedProps.hearing_time || 'N/A'}
                                </div>`
                            };
                        }
                    },
                    eventClassNames: function(info) {
                        return info.event.extendedProps.case_number ? 'case-event' : 'default-event';
                    },
                    eventClick: function(info) {
                        if (info.event.url) {
                            window.location.href = info.event.url;
                            return false;
                        }
                    },
                    datesSet: function(arg) {
                        // Called every time view changes (including "Today" button)
                        setTimeout(() => {
                            setActiveButton(arg.view.type);
                        }, 10);
                    }
                });
            }

            let calendar = createCalendar();
            calendar.render();

            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                loadingSpinner.classList.remove('hidden');
                resizeTimeout = setTimeout(function() {
                    calendar.destroy();
                    calendar = createCalendar();
                    calendar.render();
                    loadingSpinner.classList.add('hidden');
                }, 300);
            });
        });
    </script>


    @endpush

</x-app-layout>