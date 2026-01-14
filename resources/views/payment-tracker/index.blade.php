@extends('layouts.accapp')

@section('title', 'Payment Tracker')

@push('styles')
<style>
    /* Copy all your CSS styles from the original HTML here */
    .payment-row { animation: fadeIn 0.3s ease-in; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .or-badge { background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; font-family: monospace; }
    /* ... copy all other CSS styles ... */
</style>
@endpush

@section('content')
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Payment Tracker</h1>
    <p class="text-gray-600">Upload multiple Excel files with payment information</p>
    
    <!-- Upload Form -->
    <form action="{{ route('payment-tracker.upload') }}" method="POST" enctype="multipart/form-data" class="mt-6 p-4 border-2 border-dashed border-gray-300 rounded-lg">
        @csrf
        <div class="flex flex-col items-center">
            <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
            <p class="mb-2 text-sm text-gray-500">Upload your Excel files (.xlsx or .xls)</p>
            <input type="file" id="fileInput" name="files[]" accept=".xlsx, .xls" multiple class="hidden">
            <button type="button" onclick="document.getElementById('fileInput').click()"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Choose Files
            </button>
            <p id="fileName" class="mt-2 text-sm text-gray-500"></p>
        </div>
        <button type="submit"
                class="mt-4 w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
            Load Selected Files (Append to Existing)
        </button>
    </form>
</div>

<!-- Summary Cards -->
<div class="summary-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="text-sm text-gray-500">Total Files</div>
        <div id="totalFiles" class="text-2xl font-bold text-gray-800">{{ $summary['total_files'] }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="text-sm text-gray-500">Total Students</div>
        <div id="totalStudents" class="text-2xl font-bold text-gray-800">{{ $summary['total_students'] }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="text-sm text-gray-500">Total Payments</div>
        <div id="totalPayments" class="text-2xl font-bold text-blue-600">₱{{ number_format($summary['total_payments'], 2) }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="text-sm text-gray-500">Payment Records</div>
        <div id="totalRecords" class="text-2xl font-bold text-green-600">{{ $summary['total_records'] }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="text-sm text-gray-500">Misc Fees</div>
        <div id="totalMiscFees" class="text-2xl font-bold text-yellow-600">₱{{ number_format($summary['total_misc_fees'], 2) }}</div>
    </div>
</div>

<!-- Batch Filter -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <div class="flex flex-wrap gap-4 items-end batch-buttons">
        <div class="flex-grow">
            <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Batch</label>
            <div class="flex flex-wrap gap-2" id="batchButtons">
                <button type="button" data-batch="all" 
                        class="px-3 py-1 rounded-full text-sm font-medium bg-blue-600 text-white">
                    All ({{ $batches->count() }})
                </button>
                @foreach($batches as $batch)
                <button type="button" data-batch="{{ $batch->batch }}" 
                        class="px-3 py-1 rounded-full text-sm font-medium bg-gray-200 text-gray-700 hover:bg-gray-300">
                    {{ $batch->batch }} ({{ $batch->student_count }})
                </button>
                @endforeach
            </div>
        </div>
        <button onclick="showAllBatches()"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Show All
        </button>
    </div>
</div>

<!-- Search and Filters -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <div class="flex controls-flex flex-wrap gap-4 items-end">
        <!-- Search -->
        <div class="flex-grow">
            <label class="block text-sm font-medium text-gray-700 mb-1">Search (Name, OR#, VC, Payment Date)</label>
            <div class="flex">
                <input type="text" id="searchInput" placeholder="Search by name, OR#, VC info, or payment date..."
                       class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button onclick="searchData()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700">
                    Search
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Data Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
    <div class="p-4 border-b bg-gray-50">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Student Payment Summary</h2>
            <div id="tableStats" class="text-sm text-gray-600">
                Showing {{ $students->total() }} students
            </div>
        </div>
    </div>
    <div class="table-container overflow-x-auto">
        <table class="payment-summary-table min-w-full w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left text-sm font-semibold text-gray-700">Student Name & Batch</th>
                    <th class="p-3 text-left text-sm font-semibold text-gray-700">VC Info</th>
                    @foreach($paymentTypes->where('is_misc_fee', false)->where('is_custom', false) as $type)
                    <th class="p-3 text-left text-sm font-semibold text-gray-700">{{ explode('(', $type->label)[0] }}</th>
                    @endforeach
                    <th class="p-3 text-left text-sm font-semibold text-gray-700 misc-fee-text">Misc Fee</th>
                    @foreach($paymentTypes->where('is_custom', true) as $type)
                    <th class="p-3 text-left text-sm font-semibold text-gray-700">{{ explode('(', $type->label)[0] }}</th>
                    @endforeach
                    <th class="p-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @include('payment-tracker.partials.table')
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    {{ $students->links() }}
</div>

<!-- Settings Panel -->
<div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
    <div class="p-4 border-b bg-gray-50 cursor-pointer" onclick="toggleSettings()">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Settings</h2>
            <svg id="settingsToggleIcon" class="w-5 h-5 text-gray-500 toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </div>
    </div>
    <div id="settingsCollapsible" class="settings-collapsible">
        <div class="p-4">
            <!-- Loaded Files Section -->
            <div class="settings-section mb-6">
                <div class="p-4 border-b bg-gray-50">
                    <h3 class="font-medium text-gray-700">Loaded Files</h3>
                </div>
                <div id="loadedFiles" class="p-4">
                    @if($files->count() > 0)
                    <div id="filesList" class="space-y-2 max-h-60 overflow-y-auto">
                        @foreach($files as $file)
                        <div class="flex items-center justify-between p-2 bg-green-50 rounded border border-green-200">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <div>
                                    <span class="text-sm text-gray-700 font-medium">{{ $file->original_name }}</span>
                                    <span class="text-xs text-gray-500 ml-2">({{ $file->student_count }} students)</span>
                                </div>
                            </div>
                            <form action="{{ route('payment-tracker.delete-file', $file->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div id="noFilesMessage" class="text-center text-gray-500 py-4">
                        No files loaded yet
                    </div>
                    @endif
                </div>
                <div class="p-4 border-t bg-gray-50 flex justify-end gap-2">
                    <form action="{{ route('payment-tracker.clear-all') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear all data?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                            Clear All Files & Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include all your modals from original HTML -->
@include('payment-tracker.modals.student-details')
@include('payment-tracker.modals.edit-payment')
@include('payment-tracker.modals.add-installment')
@include('payment-tracker.modals.confirm')
@endsection

@push('scripts')
<script>
    // Copy all your JavaScript code here, but replace AJAX calls with Laravel routes
    // Example:
    function searchData() {
        const searchTerm = document.getElementById('searchInput').value;
        const batch = document.querySelector('#batchButtons .bg-blue-600')?.dataset.batch || 'all';
        
        fetch(`{{ route('payment-tracker.filter') }}?search=${encodeURIComponent(searchTerm)}&batch=${batch}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('tableBody').innerHTML = data.html;
            });
    }
    
    // Initialize other functions...
</script>
@endpush