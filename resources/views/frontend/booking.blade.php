@extends('layouts.frontend')

@section('content')
    <!-- Query Fallback / displayMelas assignment -->
    @php
        $displayMelas = $activeMelas;
    @endphp

    <!-- Header area with premium neon title -->
    <div class="max-w-7xl mx-auto px-6 pt-24 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-6 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Instant QR Ticketing Node
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white mb-6 font-display">
            Smart Ticket <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Booking Terminal</span>
        </h1>
        <p class="max-w-2xl mx-auto text-sm sm:text-base text-slate-400 mb-12 leading-relaxed">
            Purchase entry tickets and choose attractions. Complete payments via secure UPI verification. Verify booking status dynamically using your ID.
        </p>
    </div>

    <!-- Smart Ticket Booking Terminal -->
    <section id="booking-terminal" class="max-w-7xl mx-auto px-6 pb-24 border-t border-white/5 bg-slate-950/20">
        <div class="max-w-4xl mx-auto glass-card rounded-3xl p-6 sm:p-10 relative overflow-hidden mt-16" x-data="ticketBooking">
            <div class="absolute -right-32 -bottom-32 w-64 h-64 bg-purple-600/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="grid md:grid-cols-12 gap-8 text-left">
                <!-- Left: Forms (Step 1) -->
                <div class="md:col-span-7 space-y-6" x-show="step === 1">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">1. Select Carnival Fairground</label>
                        <select x-model="bookingMelaId" @change="selectedRides = []" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                            @foreach($displayMelas as $mela)
                                <option value="{{ $mela->id }}">{{ $mela->mela_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">2. Booking Date</label>
                            <input type="date" x-model="bookingDate" :min="selectedMelaStartDate" :max="selectedMelaEndDate" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">3. Mobile Number</label>
                            <input type="tel" x-model="visitorMobile" placeholder="e.g. 9876543210" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">4. Full Name of Visitor</label>
                            <input type="text" x-model="visitorName" placeholder="Rajesh Kumar" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Visitors Count</label>
                            <input type="number" x-model.number="visitorCount" min="1" max="10" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">5. Customize Ride Tickets (Optional)</label>
                        <div class="space-y-2 max-h-[160px] overflow-y-auto pr-2">
                            <template x-if="melaRides.length === 0">
                                <p class="text-xs text-slate-500 italic py-2">No special ride tickets registered for this carnival.</p>
                            </template>
                            
                            <template x-for="ride in melaRides" :key="ride.id">
                                <label class="flex items-center justify-between p-3 rounded-xl bg-[#050816] border border-white/5 hover:border-purple-500/20 cursor-pointer transition-colors">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" :value="ride.id" x-model="selectedRides" class="h-4.5 w-4.5 rounded border-white/10 text-purple-600 focus:ring-purple-500/20 focus:ring-offset-[#050816] bg-[#050816]">
                                        <div class="flex flex-col text-left">
                                            <span class="text-sm font-bold text-white" x-text="ride.ride_name"></span>
                                            <span class="text-[10px] text-slate-400 font-semibold" x-text="ride.mela_name"></span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold text-cyan-400">₹<span x-text="parseFloat(ride.ticket_price).toFixed(2)"></span></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Left: UPI Payment Verification (Step 2) -->
                <div class="md:col-span-7 space-y-6" x-show="step === 2" x-cloak>
                    <div class="pb-3 border-b border-white/10">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-qrcode text-purple-400"></i> UPI Payment Verification
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">Please scan the QR code to make payment, then upload your transaction receipt details.</p>
                    </div>

                    <!-- UPI QR Card -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 p-5 rounded-2xl bg-slate-950 border border-white/5">
                        <div class="p-2.5 bg-white rounded-xl shadow-md border border-white/10">
                            <!-- Dynamic QR Code pointing to UPI payment link -->
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent('upi://pay?pa=' + adminUpiId + '&pn=MelaFest%20ERP&am=' + calculatedTotal + '&cu=INR')" class="w-32 h-32" alt="UPI QR Code">
                        </div>
                        <div class="space-y-2 text-left flex-1">
                            <p class="text-xs font-bold text-white uppercase tracking-widest">Payable Total: <span class="text-emerald-400 text-sm font-extrabold" x-text="'₹' + parseFloat(calculatedTotal).toFixed(2)"></span></p>
                            <p class="text-xs text-slate-300">Scan using GPay, PhonePe, Paytm or any UPI application.</p>
                            <div class="pt-2">
                                <span class="text-[10px] text-slate-500 uppercase font-semibold block">Merchant UPI ID</span>
                                <span class="text-xs font-mono text-purple-300 font-bold" x-text="adminUpiId"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment inputs -->
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5 text-left">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Transaction UTR / ID</label>
                            <input type="text" x-model="transactionId" placeholder="12-digit UTR ID e.g. 6172..." class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div class="space-y-1.5 text-left">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Screenshot Proof</label>
                            <input type="file" id="payment_screenshot_input" @change="handleFileChange" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-purple-400 hover:file:bg-slate-700 cursor-pointer">
                        </div>
                    </div>

                    <!-- Screenshot Preview -->
                    <template x-if="paymentScreenshotPreview">
                        <div class="p-3 rounded-2xl bg-slate-950 border border-white/5 flex items-center gap-4 text-left">
                            <div class="h-16 w-24 overflow-hidden rounded-lg border border-white/10 bg-slate-900">
                                <img :src="paymentScreenshotPreview" class="h-full w-full object-cover">
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-bold text-white">Receipt Preview</p>
                                <p class="text-[10px] text-slate-500 mt-0.5" x-text="paymentScreenshot ? paymentScreenshot.name : ''"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Right: Billing & Submission -->
                <div class="md:col-span-5 flex flex-col justify-between bg-slate-900/40 border border-white/5 rounded-2xl p-6">
                    <div>
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-white/5">
                            <i class="fa-solid fa-receipt text-purple-400"></i>
                            <h3 class="text-xs font-bold text-white uppercase tracking-widest">Pricing Summary</h3>
                        </div>

                        <div class="space-y-3 text-xs text-slate-300">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Entry Ticket (x<span x-text="visitorCount"></span>)</span>
                                <span class="font-bold text-white">₹<span x-text="parseFloat(basePrice * visitorCount).toFixed(2)"></span></span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-slate-400">Ride Addon Tickets</span>
                                <span class="font-bold text-cyan-400">+₹<span x-text="parseFloat(calculatedTotal - (basePrice * visitorCount)).toFixed(2)"></span></span>
                            </div>

                            <div class="border-t border-white/5 my-2"></div>
                            
                            <div class="flex justify-between text-base font-extrabold text-white">
                                <span>Total Billing</span>
                                <span class="text-emerald-400">₹<span x-text="parseFloat(calculatedTotal).toFixed(2)"></span></span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <!-- Step 1 Button: Proceed to Payment -->
                        <button x-show="step === 1" @click="goToPayment" class="w-full py-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 shadow-lg shadow-purple-600/10 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-credit-card text-base"></i>
                            <span>Proceed to Payment</span>
                        </button>

                        <!-- Step 2 Buttons: Submit / Go Back -->
                        <div x-show="step === 2" class="space-y-3" x-cloak>
                            <button @click="submitBooking" :disabled="submitLoading" class="w-full py-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/10 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                                <template x-if="submitLoading">
                                    <i class="fa-solid fa-circle-notch animate-spin text-base"></i>
                                </template>
                                <template x-if="!submitLoading">
                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                </template>
                                <span x-text="submitLoading ? 'Submitting payment proof...' : 'Confirm Payment & Book'"></span>
                            </button>
                            
                            <button @click="goBack" class="w-full py-3 rounded-xl text-xs font-bold text-slate-400 hover:text-white bg-slate-950 border border-white/5 hover:border-white/10 transition-colors">
                                <i class="fa-solid fa-arrow-left mr-1.5"></i> Edit Booking Details
                            </button>
                        </div>

                        <p class="text-[10px] text-slate-500 text-center">Standard T&C apply. Digital tickets feature custom encrypted QR barcodes verification at gates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <!-- Alpine.js Ticket Booking Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('ticketBooking', () => ({
                step: 1,
                bookingMelaId: '{{ request()->query('mela_id') ?? ($displayMelas->first()->id ?? '') }}',
                bookingDate: '{{ date('Y-m-d') }}',
                visitorName: '',
                visitorMobile: '',
                visitorCount: 1,
                selectedRides: [],
                basePrice: {{ $ticketBasePrice }},
                submitLoading: false,
                transactionId: '',
                paymentScreenshot: null,
                paymentScreenshotPreview: null,
                adminUpiId: '{{ $adminUpiId }}',

                init() {
                    this.$watch('bookingMelaId', (val) => {
                        this.selectedRides = [];
                        const start = this.selectedMelaStartDate;
                        const end = this.selectedMelaEndDate;
                        if (this.bookingDate < start) {
                            this.bookingDate = start;
                        } else if (end && this.bookingDate > end) {
                            this.bookingDate = end;
                        }
                    });
                    const start = this.selectedMelaStartDate;
                    if (this.bookingDate < start) {
                        this.bookingDate = start;
                    }
                },

                get selectedMela() {
                    const melaList = @json($displayMelas);
                    return melaList.find(m => m.id == this.bookingMelaId) || null;
                },

                get selectedMelaStartDate() {
                    const mela = this.selectedMela;
                    if (!mela) return '{{ date('Y-m-d') }}';
                    const todayStr = '{{ date('Y-m-d') }}';
                    return mela.start_date > todayStr ? mela.start_date : todayStr;
                },

                get selectedMelaEndDate() {
                    const mela = this.selectedMela;
                    return mela ? mela.end_date : '';
                },

                get melaRides() {
                    const melaList = @json($displayMelas);
                    let allAttractions = [];
                    melaList.forEach(m => {
                        if (m.chakdoles) {
                            m.chakdoles.forEach(r => {
                                if (!allAttractions.some(existing => existing.id == r.id)) {
                                    r.mela_name = m.mela_name;
                                    allAttractions.push(r);
                                }
                            });
                        }
                    });
                    return allAttractions;
                },

                get calculatedTotal() {
                    let total = this.basePrice * this.visitorCount;
                    this.selectedRides.forEach(rideId => {
                        const rideObj = this.melaRides.find(r => r.id == rideId);
                        if (rideObj) {
                            total += parseFloat(rideObj.ticket_price);
                        }
                    });
                    return total;
                },

                goToPayment() {
                    if (!this.bookingMelaId) {
                        Swal.fire('Error', 'Please select a mela!', 'error');
                        return;
                    }
                    if (!this.visitorName.trim()) {
                        Swal.fire('Error', 'Please enter visitor name!', 'error');
                        return;
                    }
                    if (!this.visitorMobile.trim()) {
                        Swal.fire('Error', 'Please enter mobile number!', 'error');
                        return;
                    }
                    if (this.visitorCount < 1) {
                        Swal.fire('Error', 'Visitor count must be at least 1!', 'error');
                        return;
                    }
                    this.step = 2;
                },

                goBack() {
                    this.step = 1;
                },

                handleFileChange(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.paymentScreenshot = file;
                        const reader = new FileReader();
                        reader.onload = (event) => {
                            this.paymentScreenshotPreview = event.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },

                resetForm() {
                    this.visitorName = '';
                    this.visitorMobile = '';
                    this.visitorCount = 1;
                    this.selectedRides = [];
                    this.transactionId = '';
                    this.paymentScreenshot = null;
                    this.paymentScreenshotPreview = null;
                    this.step = 1;
                    const fileInput = document.getElementById('payment_screenshot_input');
                    if (fileInput) fileInput.value = '';
                },

                submitBooking() {
                    if (!this.transactionId.trim()) {
                        Swal.fire('Error', 'Please enter UPI Transaction ID (UTR)!', 'error');
                        return;
                    }
                    if (!this.paymentScreenshot) {
                        Swal.fire('Error', 'Please upload a payment proof screenshot!', 'error');
                        return;
                    }

                    this.submitLoading = true;
                    
                    const formData = new FormData();
                    formData.append('mela_id', this.bookingMelaId);
                    formData.append('visitor_name', this.visitorName);
                    formData.append('mobile', this.visitorMobile);
                    formData.append('date', this.bookingDate);
                    formData.append('visitor_count', this.visitorCount);
                    formData.append('transaction_id', this.transactionId);
                    formData.append('payment_screenshot', this.paymentScreenshot);
                    
                    this.selectedRides.forEach((id, index) => {
                        formData.append(`ride_ids[${index}]`, id);
                    });

                    fetch('{{ route('public.book-ticket') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                        },
                        body: formData
                    })
                    .then(res => {
                        if (!res.ok) {
                            return res.json().then(err => { throw err; });
                        }
                        return res.json();
                    })
                    .then(data => {
                        this.submitLoading = false;
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Booking Submitted!',
                                html: `
                                    <div class='text-left p-1 space-y-3 text-sm'>
                                        <p class='text-slate-300'>Your payment proof has been successfully uploaded and is under verification.</p>
                                        <div class='bg-slate-950 p-4 rounded-xl border border-white/10 text-center font-mono'>
                                            <p class='text-xs text-slate-500 uppercase tracking-wider'>Your Booking ID</p>
                                            <p class='text-xl font-bold text-cyan-400 mt-1'>${data.booking_id}</p>
                                        </div>
                                        <p class='text-xs text-slate-400 leading-relaxed'><i class='fa-solid fa-circle-info text-purple-400 mr-1'></i> Keep this Booking ID safe. You can check the approval status anytime using the <strong>Track Ticket</strong> tool in the navigation menu. Once approved, you can print/download your digital ticket.</p>
                                    </div>
                                `,
                                showConfirmButton: true,
                                confirmButtonText: 'Done',
                                confirmButtonColor: '#8B5CF6',
                                background: '#050816',
                                color: '#f8fafc',
                                padding: '1.25rem',
                                border: '1px solid rgba(255,255,255,0.08)'
                             });
                            this.resetForm();
                        } else {
                            Swal.fire('Booking Failed', 'There was a validation or server error.', 'error');
                        }
                    })
                    .catch(err => {
                        this.submitLoading = false;
                        console.error(err);
                        let msg = 'An error occurred while booking. Please try again.';
                        if (err.errors) {
                            msg = Object.values(err.errors).flat().join('\n');
                        } else if (err.message) {
                            msg = err.message;
                        }
                        Swal.fire('Booking Error', msg, 'error');
                    });
                }
            }));
        });
    </script>
@endpush
