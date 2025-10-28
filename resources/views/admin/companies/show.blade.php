<x-app-layout>
    <x-navbar />
    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4 text-black">{{ $company->user->name }}</h4>

        <!-- Company Info Card -->
        <div class="border rounded-3 p-4 mb-4 shadow-sm bg-white text-black">
            <p class="text-muted mb-2"><strong>ID# {{ str_pad($company->id, 2, '0', STR_PAD_LEFT) }}</strong></p>
            <p class="mb-2"><strong>Email:</strong> <a href="mailto:{{ $company->user->email }}">{{ $company->user->email }}</a></p>
            <p class="mb-2"><strong>Created on:</strong> {{ $company->created_at->format('d M Y') }}</p>
            <p class="mb-2"><strong>Status:</strong> {{ ucfirst($company->status) }}</p>
            <p class="mb-2"><strong>Conflicts Sent:</strong> {{ str_pad($company->total_conflict_sent, 2, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Subscription Details Card -->
        <div class="border rounded-3 p-4 shadow-sm bg-white text-black mb-4">
            <h5 class="fw-bold mb-3">Subscription Details</h5>
            <div class="row fw-semibold border-bottom pb-2 mb-2">
                <div class="col-3"><strong>Plan</strong></div>
                <div class="col-3"><strong>Charges</strong></div>
                <div class="col-3"><strong>Purchase On</strong></div>
                <div class="col-3"><strong>Recurring Date</strong></div>
            </div>
            <div class="row">
                <div class="col-3">{{ $company->subscriptionPlan->plan ?? '-' }}</div>
                <div class="col-3">${{ $company->subscriptionPlan->charges ?? '0' }}</div>
                <div class="col-3">{{ $company->subscriptionPlan->created_at->format('d M Y') ?? '-' }}</div>
                <div class="col-3">{{ $company->subscriptionPlan->created_at->addYear()->subDay()->format('d M Y') ?? '-' }}</div>
            </div>
        </div>

        <!-- Clients Table Card -->
        <div class="border rounded-3 p-4 shadow-sm bg-white text-black mb-4">
            <h5 class="fw-bold mb-3">Clients</h5>
            @if($company->clients->count())
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Age</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($company->clients as $client)
                                <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->email ?? 'N/A' }}</td>
                                    <td>{{ $client->phone_number ?? 'N/A' }}</td>
                                    <td>{{ $client->age ?? 'N/A' }}</td>
                                    <td>{{ $client->address ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No clients found.</p>
            @endif
        </div>

        <!-- Lawyers Table Card -->
        <div class="border rounded-3 p-4 shadow-sm bg-white text-black mb-4">
            <h5 class="fw-bold mb-3">Lawyers</h5>
            @if($company->lawyers->count())
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($company->lawyers as $lawyer)
                                <tr>
                                    <td>{{ $lawyer->name }}</td>
                                    <td>{{ $lawyer->email ?? 'N/A' }}</td>
                                    <td>{{ $lawyer->phone_number ?? 'N/A' }}</td>
                                    <td>{{ $lawyer->address ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No lawyers found.</p>
            @endif
        </div>
    </div>
</x-app-layout>
