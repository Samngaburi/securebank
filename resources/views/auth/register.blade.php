@extends('layouts.frontend')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css">

<div class="min-h-screen flex flex-col justify-center items-center bg-slate-50" x-data="registrationHandler()">
    <div class="w-full max-w-2xl p-10 bg-white shadow-2xl rounded-3xl border border-slate-100 my-10">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Create your Account</h1>
            <p class="text-slate-500 mt-2">Join our digital banking platform today.</p>
        </div>

        <form id="registrationForm" enctype="multipart/form-data">
            @csrf
            {{-- CRITICAL FIX: Ensure names match RegisteredUserController validation rules --}}
            <input type="hidden" name="has_existing_account" :value="accountOption">
            <input type="hidden" name="selfie_data" x-model="selfieBase64">

            <div class="space-y-6">
                {{-- Account Toggle --}}
                <div class="mb-8 p-1.5 bg-slate-100 rounded-2xl flex gap-2">
                    <button type="button" @click="accountOption = 'no'" :class="accountOption === 'no' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500' " class="flex-1 py-3 rounded-xl font-bold transition-all text-sm">New Customer</button>
                    <button type="button" @click="accountOption = 'yes'" :class="accountOption === 'yes' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500' " class="flex-1 py-3 rounded-xl font-bold transition-all text-sm">Existing Customer</button>
                </div>

                {{-- Personal Info --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                        <input type="text" name="name" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="John Doe" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="john@example.com" required>
                    </div>
                </div>

                {{-- Account Type & Phone --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Account Type</label>
                        <select name="account_type" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 font-medium text-slate-700" required>
                            <option value="checking">Checking Account</option>
                            <option value="savings">Savings (4.5% APY)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone_number" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="+1 (555) 000-0000" required>
                    </div>
                </div>

                {{-- Password Section --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" x-model="password" @input="checkStrength()" 
                               class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" 
                               placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Confirm Password</label>
                        {{-- FIX: Name must be password_confirmation for Laravel's 'confirmed' rule --}}
                        <input type="password" name="password_confirmation" x-model="password_confirm" 
                               class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" 
                               :class="password_confirm && (password === password_confirm ? 'ring-2 ring-emerald-500' : 'ring-2 ring-rose-500')"
                               placeholder="••••••••" required>
                    </div>
                </div>

                {{-- Transaction PIN Section --}}
                <div x-show="accountOption === 'no'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Create Transaction PIN</label>
                        <input type="password" name="transaction_pin" x-model="pin" maxlength="4" pattern="\d{4}"
                               class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" 
                               placeholder="1234" :required="accountOption === 'no'">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Confirm Transaction PIN</label>
                        {{-- FIX: Added confirmation name for consistency --}}
                        <input type="password" name="transaction_pin_confirmation" x-model="pin_confirm" maxlength="4"
                               class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" 
                               :class="pin_confirm && (pin === pin_confirm ? 'ring-2 ring-emerald-500' : 'ring-2 ring-rose-500')"
                               placeholder="1234" :required="accountOption === 'no'">
                    </div>
                </div>

                {{-- Identity Verification --}}
                <div class="p-6 bg-indigo-50 rounded-3xl border border-indigo-100">
                    <h3 class="text-indigo-900 font-bold mb-4">Identity Verification</h3>
                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-xs font-bold text-indigo-700 uppercase tracking-tighter">National ID / Passport Scan</span>
                            <input type="file" name="national_id" class="mt-1 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white" required>
                        </label>

                        <div @click="startCamera()" class="cursor-pointer border-2 border-dashed border-indigo-300 rounded-2xl p-8 text-center bg-white/50 relative overflow-hidden min-h-[160px] flex items-center justify-center">
                            <template x-if="!verified">
                                <p class="text-indigo-600 font-bold">Click to capture identity selfie</p>
                            </template>
                            <template x-if="verified">
                                <div class="relative w-full">
                                    <img :src="selfieBase64" class="w-full h-48 object-cover rounded-xl shadow-inner border-4 border-white">
                                    <div class="absolute -top-2 -right-2 bg-emerald-500 text-white rounded-full p-1 w-6 h-6 flex items-center justify-center font-bold">✔</div>
                                </div>
                            </template>
                            <video x-ref="video" x-show="cameraActive" autoplay playsinline class="w-full h-48 mt-2 rounded-xl bg-black"></video>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg transition-all active:scale-[0.98]">
                    Submit Application
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function registrationHandler() {
    return {
        accountOption: 'no',
        cameraActive: false,
        verified: false,
        selfieBase64: '',
        password: '',
        password_confirm: '',
        pin: '',
        pin_confirm: '',
        async startCamera() {
            this.cameraActive = true;
            try {
                const s = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                this.$refs.video.srcObject = s;
                setTimeout(() => {
                    const c = document.createElement('canvas');
                    c.width = 640; c.height = 480;
                    c.getContext('2d').drawImage(this.$refs.video, 0, 0);
                    this.selfieBase64 = c.toDataURL('image/jpeg');
                    this.verified = true;
                    this.cameraActive = false;
                    s.getTracks().forEach(t => t.stop());
                }, 3000);
            } catch (e) { alert("Camera error: " + e); }
        }
    }
}

document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // FIX: Access the field by name properly
    const formData = new FormData(this);
    
    if (!formData.get('selfie_data')) {
        Swal.fire('Error', 'Please capture your identity selfie.', 'error');
        return;
    }
    
    if (formData.get('password') !== formData.get('password_confirmation')) {
        Swal.fire('Error', 'Passwords do not match!', 'error');
        return;
    }

    if (formData.get('has_existing_account') === 'no') {
        if (formData.get('transaction_pin') !== formData.get('transaction_pin_confirmation')) {
            Swal.fire('Error', 'Transaction PINs do not match!', 'error');
            return;
        }
    }

    Swal.fire({ title: 'Processing...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

    fetch("{{ route('register') }}", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(async res => {
        const d = await res.json();
        if (res.ok) {
            Swal.fire('Success', d.message, 'success').then(() => window.location.href="/");
        } else {
            // Display specific validation errors from Laravel
            let errorMsg = d.message || 'Validation failed';
            if (d.errors) {
                errorMsg = Object.values(d.errors).flat().join('<br>');
            }
            Swal.fire({ icon: 'error', title: 'Registration Failed', html: errorMsg });
        }
    })
    .catch(err => {
        Swal.fire('Error', 'A system error occurred. Please try again.', 'error');
    });
});
</script>
@endsection