<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <h2 class="font-extrabold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-500 leading-tight">
                {{ __('Welcome back, ') . Auth::user()->name . '!' }}
            </h2>
            <div class="hidden sm:flex space-x-3">
                <a href="{{ route('member.facilities.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-full text-sm font-semibold shadow-sm hover:bg-indigo-100 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Book Amenity
                </a>
                <a href="{{ route('member.notices.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-full text-sm font-semibold shadow-sm hover:bg-indigo-100 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Notice Board
                </a>
                <a href="{{ route('member.polls.index') }}" class="inline-flex items-center px-4 py-2 bg-orange-50 border border-orange-100 text-orange-700 rounded-full text-sm font-semibold shadow-sm hover:bg-orange-100 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Vote Polls
                </a>
                <a href="{{ route('member.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-full text-sm font-semibold shadow-sm hover:bg-gray-50 transition-colors">
                    My Bookings
                </a>
                <a href="{{ route('member.vehicles.index') }}" class="inline-flex items-center px-4 py-2 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-full text-sm font-semibold shadow-sm hover:bg-emerald-100 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16a2 2 0 012-2h4a2 2 0 012 2v2a2 2 0 01-2 2H10a2 2 0 01-2-2v-2z"></path><path d="M16 11l-2-6H10L8 11h8z"></path></svg>
                    My Vehicles
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Outstanding -->
                <div class="relative overflow-hidden bg-white/70 backdrop-blur-lg shadow-[0_8px_30px_rgb(0,0,0,0.06)] sm:rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl border border-gray-100">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-gradient-to-br from-red-100 to-transparent rounded-bl-full opacity-60"></div>
                    <div class="p-6">
                        <div class="flex items-center text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Total Outstanding
                        </div>
                        <div class="mt-2 text-4xl font-extrabold {{ $totalOutstanding > 0 ? 'text-red-500' : 'text-emerald-500' }}">
                            ₹{{ number_format($totalOutstanding, 2) }}
                        </div>
                    </div>
                </div>

                <!-- My Flats -->
                <div class="relative overflow-hidden bg-white/70 backdrop-blur-lg shadow-[0_8px_30px_rgb(0,0,0,0.06)] sm:rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl border border-gray-100">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-gradient-to-br from-indigo-100 to-transparent rounded-bl-full opacity-60"></div>
                    <div class="p-6">
                        <div class="flex items-center text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            My Flats
                        </div>
                        <div class="mt-2 text-4xl font-extrabold text-gray-800">
                            {{ $flats->count() }}
                        </div>
                    </div>
                </div>

                <!-- Unpaid Bills -->
                <div class="relative overflow-hidden bg-white/70 backdrop-blur-lg shadow-[0_8px_30px_rgb(0,0,0,0.06)] sm:rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl border border-gray-100">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-gradient-to-br from-amber-100 to-transparent rounded-bl-full opacity-60"></div>
                    <div class="p-6">
                        <div class="flex items-center text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">
                             <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Unpaid Bills
                        </div>
                        <div class="mt-2 text-4xl font-extrabold text-gray-800">
                            {{ $currentBills->count() }}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pending Visitor Approvals -->
            @if(isset($pendingVisitors) && $pendingVisitors->isNotEmpty())
            <div class="mb-8">
                <h3 class="text-xl font-extrabold text-gray-800 tracking-tight mb-4 flex items-center">
                    <span class="relative flex h-3 w-3 mr-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    Action Required: Visitor Approvals
                </h3>
                
                <div class="grid relative grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($pendingVisitors as $visitor)
                        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-red-100 overflow-hidden relative group transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 to-amber-500"></div>
                            
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 border border-gray-100">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $visitor->name }}</h4>
                                            <p class="text-xs font-semibold text-gray-500 flex items-center mt-0.5">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                {{ $visitor->phone }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-1 rounded-md animate-pulse">Waiting</div>
                                </div>
                                
                                <div class="space-y-2 mb-6">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Purpose:</span>
                                        <span class="font-semibold text-gray-900">{{ $visitor->purpose }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Flat:</span>
                                        <span class="font-semibold text-gray-900">{{ $visitor->flat->wing->name }} - {{ $visitor->flat->flat_number }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Arrival Time:</span>
                                        <span class="font-semibold text-gray-900">{{ $visitor->in_time->format('h:i A') }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <form action="{{ route('member.visitors.status', $visitor) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-red-200 rounded-xl shadow-sm text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition-colors">
                                            Decline
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('member.visitors.status', $visitor) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 rounded-xl shadow-sm text-sm font-semibold text-white bg-gray-900 hover:bg-gray-800 transition-colors shadow">
                                            Allow Entry
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Upcoming Meetings -->
            @if(isset($upcomingMeetings) && $upcomingMeetings->isNotEmpty())
            <div class="mb-8">
                <div class="bg-indigo-600 rounded-3xl overflow-hidden shadow-lg relative border border-indigo-500">
                    <div class="absolute right-0 top-0 w-64 h-64 bg-white opacity-5 rounded-bl-full pointer-events-none"></div>
                    <div class="absolute left-1/4 bottom-0 w-32 h-32 bg-white opacity-10 rounded-t-full pointer-events-none"></div>
                    
                    <div class="px-8 py-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md text-white shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-extrabold text-white tracking-tight">Upcoming Meetings</h3>
                                <p class="text-indigo-200 mt-1 text-sm font-medium">Stay updated with the latest society discussions.</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 flex-1 md:justify-end">
                            @foreach($upcomingMeetings as $meeting)
                                <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20 hover:bg-white/20 transition-all duration-300 w-full md:w-auto shadow-sm">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-bold text-indigo-200 uppercase tracking-wide">{{ $meeting->meeting_date->format('M d') }}</span>
                                        <span class="text-xs font-semibold px-2 py-0.5 bg-indigo-500/50 text-white rounded-md">{{ $meeting->meeting_date->format('h:i A') }}</span>
                                    </div>
                                    <h4 class="text-white font-semibold text-sm line-clamp-1" title="{{ $meeting->title }}">{{ $meeting->title }}</h4>
                                    @if($meeting->meeting_link)
                                        <a href="{{ $meeting->meeting_link }}" target="_blank" class="mt-2 inline-flex items-center text-xs font-semibold text-indigo-200 hover:text-white transition-colors">
                                            Join Meeting <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Current Bills -->
                <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-50 flex flex-col h-full">
                    <div class="p-8 border-b border-gray-100">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-extrabold text-gray-800 tracking-tight">Pending Bills</h3>
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">{{ $currentBills->count() }} Pending</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Review your latest maintenance charges.</p>
                    </div>
                    
                    <div class="p-8 flex-1">
                        @if($currentBills->isEmpty())
                            <div class="h-full flex flex-col items-center justify-center text-center p-6 bg-gradient-to-b from-emerald-50 to-transparent rounded-2xl border border-emerald-100">
                                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-4 shadow-sm">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-1">You're all set!</h4>
                                <p class="text-sm text-emerald-700">You have no pending bills. Great job staying on top of things!</p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($currentBills as $bill)
                                    <div class="group relative bg-white border border-gray-100 rounded-2xl p-5 shadow-sm transition-all duration-300 hover:shadow-md hover:border-indigo-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 flex-shrink-0 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-900 text-lg group-hover:text-indigo-600 transition-colors">{{ $bill->billing_month->format('F Y') }}</div>
                                                <div class="text-sm font-medium text-gray-500 mb-1">Flat: {{ $bill->flat->wing->name }} - {{ $bill->flat->flat_number }}</div>
                                                <div class="inline-flex items-center text-xs font-semibold px-2 py-0.5 rounded-md bg-red-50 text-red-600">
                                                    Due: {{ $bill->due_date->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-left sm:text-right w-full sm:w-auto">
                                            <div class="font-bold text-2xl text-gray-900 mb-3 sm:mb-2">₹{{ number_format($bill->total_amount, 2) }}</div>
                                            <a href="{{ route('member.bills.show', $bill) }}" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-xl font-semibold text-sm transition-all duration-200 shadow-sm hover:shadow active:scale-95">
                                                View / Pay →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Payments -->
                <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-gray-50 flex flex-col h-full">
                    <div class="p-8 border-b border-gray-100">
                        <div class="flex justify-between items-center">
                             <h3 class="text-xl font-extrabold text-gray-800 tracking-tight">Recent Payments</h3>
                             <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">View All</a>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Your latest transaction history.</p>
                    </div>

                    <div class="p-8 flex-1 flex flex-col">
                        @if($recentPayments->isEmpty())
                            <div class="h-full flex flex-col items-center justify-center text-center py-12 px-6">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                     <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-gray-500 font-medium italic">No recent payments found.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto -mx-8 px-8">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr>
                                            <th class="py-3 font-semibold text-sm text-gray-400 uppercase tracking-wider border-b border-gray-100">Date</th>
                                            <th class="py-3 font-semibold text-sm text-gray-400 uppercase tracking-wider border-b border-gray-100">Amount</th>
                                            <th class="py-3 font-semibold text-sm text-gray-400 uppercase tracking-wider border-b border-gray-100">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($recentPayments as $payment)
                                            <tr class="hover:bg-gray-50/50 transition-colors duration-150 group">
                                                <td class="py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $payment->created_at->format('d M, Y') }}
                                                    <div class="text-xs text-gray-400 font-normal mt-0.5">{{ $payment->created_at->format('h:i A') }}</div>
                                                </td>
                                                <td class="py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                                    ₹{{ number_format($payment->amount, 2) }}
                                                </td>
                                                <td class="py-4 whitespace-nowrap">
                                                    @if($payment->status == 'Completed')
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 shadow-sm">
                                                            <span class="w-1 h-1 rounded-full bg-emerald-600 mr-1.5 animate-pulse"></span>
                                                            {{ $payment->status }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 shadow-sm">
                                                           <span class="w-1 h-1 rounded-full bg-amber-600 mr-1.5"></span>
                                                           {{ $payment->status }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Emergency SOS FAB -->
    <div class="fixed bottom-6 right-6 z-50">
        <button id="sosBtn" class="bg-red-600 hover:bg-red-700 text-white p-4 rounded-full shadow-lg transform transition hover:scale-110 focus:outline-none focus:ring-4 focus:ring-red-400 flex items-center justify-center animate-pulse" title="Trigger Emergency">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </button>
    </div>

    <!-- SOS Confirmation Modal -->
    <div id="sosModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-75 z-[60] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-6 transform transition-all text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4 animate-bounce">
                <svg class="h-10 w-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-2">Emergency Alert</h3>
            <p class="text-sm text-gray-500 mb-6 font-medium">
              Are you sure you want to trigger the Society Emergency Protocol? This will immediately notify Gatekeepers and Admins.
            </p>
            <div class="flex space-x-3">
                <button type="button" id="cancelSosBtn" class="flex-1 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm transition-colors">
                  Cancel
                </button>
                <button type="button" id="confirmSosBtn" class="flex-1 w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm transition-colors">
                  Yes, Trigger SOS
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sosBtn = document.getElementById('sosBtn');
            const sosModal = document.getElementById('sosModal');
            const cancelBtn = document.getElementById('cancelSosBtn');
            const confirmBtn = document.getElementById('confirmSosBtn');

            // Open Modal
            sosBtn.addEventListener('click', () => {
                sosModal.classList.remove('hidden');
            });

            // Close Modal
            cancelBtn.addEventListener('click', () => {
                sosModal.classList.add('hidden');
            });

            // Confirm SOS Action
            confirmBtn.addEventListener('click', async () => {
                // UI feedback
                confirmBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline w-5 h-5 center mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...';
                confirmBtn.disabled = true;

                try {
                    const response = await fetch('/api/emergency/trigger', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                    });

                    const result = await response.json();

                    if(response.ok) {
                        sosModal.classList.add('hidden');
                        alert(result.message);
                        
                        // If there are whatsapp links generated, try to open the first one
                        if(result.alerts && result.alerts.length > 0) {
                            window.open(result.alerts[0].link, '_blank');
                        }

                    } else {
                        alert('Error: ' + (result.message || 'Could not trigger SOS. Call security directly.'));
                    }
                } catch (error) {
                    console.error('SOS Error:', error);
                    alert('Network error. Call security directly.');
                } finally {
                    confirmBtn.innerHTML = 'Yes, Trigger SOS';
                    confirmBtn.disabled = false;
                    sosModal.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>
