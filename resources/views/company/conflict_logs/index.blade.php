<x-app-layout>
    @push('style')
    <style>
        .btn{
            margin-bottom: 0  !important;
        }
        .success-message {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .message-content {
            background-color: #38a169;
            color: white;
            padding: 20px 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        .message-icon svg {
            width: 40px;
            height: 40px;
            margin-right: 15px;
        }

        .message-text {
            font-size: 16px;
        }

        .message-heading {
            font-size: 18px;
            font-weight: bold;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-content {
            padding: 0;
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        }

        /* Modal title and icon */
        .modal-title i {
            color: #5d78ff;
        }

        /* Option buttons style */
        #case-options .btn-option {
            flex: 1 1 calc(50% - 10px);
            background-color: #f9fafc;
            border: 1px solid #dce1e8;
            border-radius: 0.75rem;
            padding: 12px;
            text-align: center;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        #case-options .btn-option:hover {
            background-color: #e8ebf0;
            border-color: #c5ccd6;
            color: #212529;
        }

        /* Responsive modal width */
        @media (min-width: 576px) {
            .modal-sm {
                max-width: 500px;
            }
        }

        /* Success overlay */
        .success-message {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1055;
        }

        .message-content {
            background-color: #38a169;
            color: white;
            padding: 20px 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: fadeIn 0.4s ease-in-out;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .message-content .message-icon svg {
            width: 40px;
            height: 40px;
        }

        .message-heading {
            font-size: 18px;
            font-weight: 600;
        }

        .message-text {
            font-size: 15px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Mobile Responsive Styles */
        @media (max-width: 767.98px) {
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }

            .card-body {
                padding: 15px;
            }

            .d-flex.justify-content-between.align-items-start {
                flex-direction: column;
            }

            .text-end.small.text-muted {
                text-align: left !important;
                margin-top: 10px;
                width: 100%;
            }

            .d-flex.justify-content-end.gap-2.mt-3 {
                flex-direction: column;
                gap: 10px !important;
            }

            .btn {
                width: 100%;
            }

            .nav-pills {
                flex-wrap: nowrap;
                overflow-x: auto;
                white-space: nowrap;
                padding-bottom: 5px;
            }

            .nav-item {
                display: inline-block;
                float: none;
            }

            .modal-dialog {
                margin: 10px;
            }

            .modal-content {
                border-radius: 0.5rem;
            }

            .modal-header,
            .modal-footer {
                padding: 1rem;
            }

            .modal-body {
                padding: 1rem;
            }

            #case-options {
                flex-direction: column;
                gap: 10px;
            }

            #case-options .btn-option {
                flex: 1 1 100%;
            }

            .message-content {
                padding: 15px 25px;
                flex-direction: column;
                text-align: center;
            }

            .message-icon svg {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 575.98px) {
            h4.fw-bold {
                font-size: 1.25rem;
            }

            .card-body p {
                font-size: 0.6rem;
            }

            .small {
                font-size: 0.6rem !important;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.6rem;
            }
        }

        /* Custom Tab Styles */
        .custom-tabs-container {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .custom-tabs {
            display: flex;
            position: relative;
            border-bottom: 1px solid #e2e8f0;
        }

        .custom-tab {
            padding: 0.75rem 1.25rem;
            cursor: pointer;
            font-weight: 500;
            color: #64748b;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            white-space: nowrap;
            position: relative;
            margin-right: 0.5rem;
        }

        .custom-tab:last-child {
            margin-right: 0;
        }

        .custom-tab.active {
            color: #012568;
            border-bottom-color: #012568;
        }

        .custom-tab:hover:not(.active) {
            color: #334155;
            border-bottom-color: #cbd5e1;
        }

        .custom-tab-indicator {
            position: absolute;
            bottom: -1px;
            left: 0;
            height: 3px;
            background-color: #012568;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .custom-tab-content {
            display: none;
        }

        .custom-tab-content.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 767.98px) {
            .custom-tabs-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                -ms-overflow-style: none;
                scrollbar-width: none;
                padding-bottom: 4px;
            }

            .custom-tabs-container::-webkit-scrollbar {
                display: none;
            }

            .custom-tabs {
                width: max-content;
                min-width: 100%;
            }

            .custom-tab {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
    @endpush

    <x-navbar />

    <div id="success-message" class="success-message d-none">
        <div class="message-content">
            <div class="message-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="message-text">
                <p class="message-heading">Success!</p>
                <p>Conflict Letter Sent Successfully</p>
            </div>
        </div>
    </div>

    <div class="container-fluid px-3 px-md-4">
        <h4 class="fw-bold mb-4 mt-2">Conflict Logs</h4>

        @if (session('success'))
        <div id="successAlert" class="alert alert-success alert-dismissible fade show text-white" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Custom Tabs -->
        <div class="custom-tabs-container">
            <div class="custom-tabs" id="customConflictTabs">
                <div class="custom-tab active" data-tab="upcoming">Upcoming</div>
                <div class="custom-tab" data-tab="history">History</div>
                <div class="custom-tab-indicator"></div>
            </div>
        </div>

        <!-- Tab Contents -->
        <div class="custom-tab-content active" id="upcomingTab">
            @if($upcomingLogs->isEmpty())
            <div class="text-center text-muted my-4">
                <p>No Conflict Logs!</p>
            </div>
            @else
            @foreach($upcomingLogs as $log)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <!-- <p class="mb-1">Conflict letter will be sent to:
                                <strong>{{ $log->recipient_name }}, CN:{{ $log->recipient_case_number }}</strong>
                            </p> -->
                            <p class="mb-1 text-muted small">Conflict Between:
                                <strong>CN: {{ $log->conflict_case_number_1 }}</strong> &nbsp;
                                <strong>CN: {{ $log->conflict_case_number_2 }}</strong>
                            </p>
                            <p class="mb-0 text-muted small">Conflict Date & Time:
                                <strong>{{ $log->formatted_conflict_date_time }}</strong>
                            </p>
                        </div>
                        <div class="text-end small text-muted">
                            <p class="mb-1">Record Generated on: {{ $log->formatted_created_at }}</p>
                            <p class="mb-0">Conflict letter scheduled to send on:
                                {{ $log->formatted_scheduled_send_date }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('company.resolve_logs.edit', $log->id) }}"
                            class="btn btn-outline-secondary btn-sm">
                            Change Case Details
                        </a>
                        <button class="btn btn-primary bg-dark-blue btn-sm"
                            onclick="openCaseSelectionModal('{{ $log->id }}', '{{ $log->conflict_case_number_1 }}', '{{ $log->conflict_case_number_2 }}')">
                            Send Now
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
        <div class="custom-tab-content" id="historyTab">
            @if($historyLogs->isEmpty())
            <div class="text-center text-muted my-4">
                <p>No Conflict Logs!</p>
            </div>
            @else
            @foreach($historyLogs as $log)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <p class="mb-1">Conflict letter was sent to:
                                <strong>{{ $log->recipient_name }}, CN:{{ $log->recipient_case_number }}</strong>
                            </p>
                            <p class="mb-1 text-muted small">Conflict Between:
                                <strong>CN: {{ $log->conflict_case_number_1 }}</strong> &nbsp;
                                <strong>CN: {{ $log->conflict_case_number_2 }}</strong>
                            </p>
                            <p class="mb-0 text-muted small">Conflict Date & Time:
                                <strong>{{ $log->formatted_conflict_date_time }}</strong>
                            </p>
                        </div>
                        <div class="text-end small text-muted">
                            <p class="mb-1">Sent on : {{ $log->formatted_sent_date_time }}</p>                          
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>

    <!-- Modal for Selecting Case -->
    <div class="modal fade" id="selectCaseModal" tabindex="-1" aria-labelledby="selectCaseModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content shadow-sm border-0 rounded-4">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold text-primary-emphasis" id="selectCaseModalLabel">
                        <i class="bi bi-folder2-open me-2"></i>Select Case to Send Letter
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4" style="max-height: 60vh; overflow-y: auto;">
                    <p class="mb-3 text-muted">
                        Please select which case you want to send the conflict letter for:
                    </p>
                    <div id="case-options" class="d-flex flex-wrap gap-2">
                        <!-- Dynamic case buttons will be injected here -->
                    </div>
                </div>
                <div class="modal-footer border-top px-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <form id="conflict-letter-form" method="POST" action="{{ route('company.conflictletter.send') }}"
        style="display: none;">
        @csrf
        @method('GET')
        <input type="hidden" name="log_id" id="conflict-log-id">
        <input type="hidden" name="case_number" id="conflict-case-number">
    </form>

    @push('script')
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.custom-tab');
            const tabContents = document.querySelectorAll('.custom-tab-content');
            const indicator = document.querySelector('.custom-tab-indicator');

            const activeTab = document.querySelector('.custom-tab.active');
            if (activeTab) {
                updateIndicator(activeTab);
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    updateIndicator(this);
                    tabContents.forEach(content => {
                        content.classList.remove('active');
                        if (content.id === `${tabName}Tab`) {
                            content.classList.add('active');
                        }
                    });
                });
            });

            function updateIndicator(tab) {
                indicator.style.width = `${tab.offsetWidth}px`;
                indicator.style.left = `${tab.offsetLeft}px`;
            }
            window.addEventListener('resize', function() {
                const activeTab = document.querySelector('.custom-tab.active');
                if (activeTab) {
                    updateIndicator(activeTab);
                }
            });
        });

        function openCaseSelectionModal(logId, case1, case2) {
            const optionsContainer = document.getElementById('case-options');
            optionsContainer.innerHTML = `
                <button class="btn btn-option" onclick="sendConflictLetter('${logId}', '${case1}')">Case Number: ${case1}</button>
                <button class="btn btn-option" onclick="sendConflictLetter('${logId}', '${case2}')">Case Number: ${case2}</button>
            `;
            const modal = new bootstrap.Modal(document.getElementById('selectCaseModal'));
            modal.show();
        }

        function sendConflictLetter(logId, caseNumber) {
            document.getElementById('conflict-log-id').value = logId;
            document.getElementById('conflict-case-number').value = caseNumber;
            document.getElementById('conflict-letter-form').submit();
        }

        setTimeout(function() {
            var alert = document.getElementById('successAlert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }
        }, 2000);
    </script>
    @endpush

</x-app-layout>