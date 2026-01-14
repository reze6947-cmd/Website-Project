@foreach($students as $student)
<tr class="border-t hover:bg-gray-50 payment-row">
    <td class="p-3">
        <div class="font-medium text-gray-900">{{ $student->name }}</div>
        <div class="text-sm text-gray-500 mt-1">Batch: {{ preg_replace('/\s*[-–—]\s*.*$/', '', $student->batch) }}</div>
        <!-- Removed ID display as requested -->
    </td>
    <td class="p-3">
        <div class="text-sm">{{ $student->vc_info ?: '' }}</div>
    </td>
    
    @php
        $paymentSummary = $student->payment_summary ?? [];
        $paymentTypes = app(App\Models\AccPaymentType::class)->orderBy('sort_order')->get();
    @endphp
    
    @foreach($paymentTypes->where('is_misc_fee', false)->where('is_custom', false) as $type)
    <td class="p-3">
        @php
            $summary = $paymentSummary[$type->key] ?? ['amount' => 0, 'count' => 0, 'or_numbers' => []];
            $hasPayment = $summary['amount'] > 0;
        @endphp
        
        @if($hasPayment)
            <div class="font-medium {{ $type->key === 'downpayment' ? 'text-blue-600' : 'text-green-600' }}">
                ₱{{ number_format($summary['amount'], 2) }}
            </div>
            @if($summary['count'] > 0)
                <div class="text-xs text-gray-500 mt-1">
                    {{ $summary['count'] }} payment{{ $summary['count'] !== 1 ? 's' : '' }}
                </div>
            @endif
            @if(!empty($summary['or_numbers']))
                <div class="mt-1">
                    @foreach($summary['or_numbers'] as $or)
                        <span class="or-badge inline-block mr-1 mb-1">{{ $or }}</span>
                    @endforeach
                </div>
            @endif
        @else
            <div class="text-gray-400 italic text-sm">No payment</div>
            <div class="text-xs text-gray-400">Due: {{ $type->due_date }}</div>
        @endif
    </td>
    @endforeach
    
    <!-- Misc Fee Column -->
    <td class="p-3">
        @php
            $miscSummary = $paymentSummary['misc_fee'] ?? ['amount' => 0, 'count' => 0, 'or_numbers' => []];
            $hasMiscPayment = $miscSummary['amount'] > 0;
        @endphp
        
        @if($hasMiscPayment)
            <div class="font-medium misc-fee-text">
                ₱{{ number_format($miscSummary['amount'], 2) }}
            </div>
            @if($miscSummary['count'] > 0)
                <div class="text-xs text-gray-500 mt-1">
                    {{ $miscSummary['count'] }} payment{{ $miscSummary['count'] !== 1 ? 's' : '' }}
                </div>
            @endif
            @if(!empty($miscSummary['or_numbers']))
                <div class="mt-1">
                    @foreach($miscSummary['or_numbers'] as $or)
                        <span class="or-badge inline-block mr-1 mb-1">{{ $or }}</span>
                    @endforeach
                </div>
            @endif
        @else
            <div class="text-gray-400 italic text-sm">No fee</div>
        @endif
    </td>
    
    @foreach($paymentTypes->where('is_custom', true) as $type)
    <td class="p-3">
        @php
            $summary = $paymentSummary[$type->key] ?? ['amount' => 0, 'count' => 0, 'or_numbers' => []];
            $hasPayment = $summary['amount'] > 0;
        @endphp
        
        @if($hasPayment)
            <div class="font-medium text-green-600">
                ₱{{ number_format($summary['amount'], 2) }}
            </div>
            @if($summary['count'] > 0)
                <div class="text-xs text-gray-500 mt-1">
                    {{ $summary['count'] }} payment{{ $summary['count'] !== 1 ? 's' : '' }}
                </div>
            @endif
            @if(!empty($summary['or_numbers']))
                <div class="mt-1">
                    @foreach($summary['or_numbers'] as $or)
                        <span class="or-badge inline-block mr-1 mb-1">{{ $or }}</span>
                    @endforeach
                </div>
            @endif
        @else
            <div class="text-gray-400 italic text-sm">No payment</div>
            <div class="text-xs text-gray-400">Due: {{ $type->due_date }}</div>
        @endif
    </td>
    @endforeach
    
    <td class="p-3">
        <button onclick="viewStudentDetails({{ $student->id }})"
                class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 text-sm transition-colors">
            View Details
        </button>
    </td>
</tr>
@endforeach

@if($students->count() === 0)
<tr>
    <td colspan="{{ $paymentTypes->count() + 1 }}" class="p-8 text-center text-gray-500">
        No students found matching your search criteria.
    </td>
</tr>
@endif