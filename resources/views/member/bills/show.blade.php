<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bill Details') }} #{{ $bill->id }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex flex-col md:flex-row justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $bill->flat->wing->society->name ?? 'Society' }}</h3>
                        <p class="text-gray-600">Wing {{ $bill->flat->wing->name }}, Flat {{ $bill->flat->flat_number }}</p>
                        <p class="text-gray-600 mt-2"><strong>Billing Month:</strong> {{ $bill->billing_month->format('F Y') }}</p>
                        <p class="text-gray-600"><strong>Due Date:</strong> <span class="text-red-600 font-semibold">{{ $bill->due_date->format('d M Y') }}</span></p>
                    </div>
                    <div class="mt-4 md:mt-0 text-left md:text-right">
                        <div class="mb-2">
                            <span class="text-gray-600 mr-2">Status:</span>
                            @if($bill->status == 'Paid')
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                            @elseif($bill->status == 'Partially Paid')
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Partially Paid</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">Unpaid</span>
                            @endif
                        </div>
                        <a href="{{ route('member.bills.pdf', $bill) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Download PDF
                        </a>
                        @if($bill->document_path)
                        <a href="{{ $bill->document_url }}" target="_blank" class="mt-2 text-indigo-600 hover:text-indigo-900 text-sm block">
                            <i class="bi bi-paperclip"></i> View Attached Document
                        </a>
                        @endif
                    </div>
                </div>

                <div class="border rounded-lg overflow-hidden mb-8">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Description</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($bill->billItems as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->item_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($item->amount, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">Total Amount</td>
                                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-gray-900 text-right">₹{{ number_format($bill->total_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($bill->status != 'Paid')
                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-6 text-center">
                        <h4 class="text-lg font-semibold text-indigo-900 mb-2">Pay Your Bill Online</h4>
                        <p class="text-indigo-700 mb-4">You can securely pay your maintenance bill of ₹{{ number_format($bill->total_amount, 2) }} using Razorpay.</p>
                        
                        <form action="{{ route('member.payment.callback', $bill) }}" method="POST" id="razorpay-form">
                            @csrf
                            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                            <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                            <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        </form>

                        <button id="pay-button" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow transition ease-in-out duration-150 text-lg">
                            Pay ₹{{ number_format($bill->total_amount, 2) }} Now
                        </button>
                    </div>

                    <!-- Razorpay Integration Script -->
                    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                    <script>
                        document.getElementById('pay-button').onclick = function(e) {
                            e.preventDefault();
                            
                            // Prevent double clicks
                            this.disabled = true;
                            this.innerText = 'Processing...';

                            // Call backend to create Razorpay Order
                            fetch("{{ route('member.payment.initiate', $bill) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if(data.error) {
                                    alert(data.error);
                                    document.getElementById('pay-button').disabled = false;
                                    document.getElementById('pay-button').innerText = 'Pay ₹{{ number_format($bill->total_amount, 2) }} Now';
                                    return;
                                }

                                var options = {
                                    "key": data.key,
                                    "amount": data.amount,
                                    "currency": "INR",
                                    "name": data.name,
                                    "description": data.description,
                                    "order_id": data.order_id,
                                    "handler": function (response){
                                        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                                        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                                        document.getElementById('razorpay_signature').value = response.razorpay_signature;
                                        document.getElementById('razorpay-form').submit();
                                    },
                                    "prefill": {
                                        "name": "{{ Auth::user()->name }}",
                                        "email": "{{ Auth::user()->email }}"
                                    },
                                    "theme": {
                                        "color": "#4f46e5"
                                    },
                                    "modal": {
                                        "ondismiss": function(){
                                            document.getElementById('pay-button').disabled = false;
                                            document.getElementById('pay-button').innerText = 'Pay ₹{{ number_format($bill->total_amount, 2) }} Now';
                                        }
                                    }
                                };
                                var rzp1 = new Razorpay(options);
                                rzp1.open();
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Something went wrong. Please try again.');
                                document.getElementById('pay-button').disabled = false;
                                document.getElementById('pay-button').innerText = 'Pay ₹{{ number_format($bill->total_amount, 2) }} Now';
                            });
                        }
                    </script>
                @endif
                
                @if($bill->payments->count() > 0)
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold mb-4 text-gray-800">Payment History</h4>
                        <div class="bg-white shadow overflow-hidden sm:rounded-md">
                            <ul class="divide-y divide-gray-200">
                                @foreach($bill->payments as $payment)
                                    <li>
                                        <div class="px-4 py-4 sm:px-6">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-medium text-indigo-600 truncate">
                                                    {{ $payment->payment_method }}
                                                </p>
                                                <div class="ml-2 flex-shrink-0 flex">
                                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        {{ $payment->status }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="mt-2 sm:flex sm:justify-between">
                                                <div class="sm:flex">
                                                    <p class="flex items-center text-sm text-gray-500">
                                                        Txn ID: {{ $payment->transaction_id }}
                                                    </p>
                                                </div>
                                                <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                                    Amount: ₹{{ number_format($payment->amount, 2) }} on {{ $payment->created_at->format('d M Y H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
</x-app-layout>
