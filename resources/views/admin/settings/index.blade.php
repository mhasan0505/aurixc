@extends('admin.layouts.admin')

@section('title', 'Store & shurjoPay Settings')
@section('page-title', 'Store & shurjoPay Gateway Configuration')

@section('content')
    <div class="max-w-4xl space-y-8">
        <!-- Live Status Bar -->
        <div id="test-result-box" class="hidden p-4 rounded-xl text-xs font-semibold"></div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8 text-xs">
            @csrf

            <!-- shurjoPay REST API v2 Gateway Section -->
            <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('payment_logo/shurjopay.png') }}" alt="shurjoPay" class="h-8 w-auto object-contain">
                        <div>
                            <span class="text-[10px] uppercase tracking-widest text-emerald-600 font-bold block">Payment Gateway</span>
                            <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                                <span>shurjoPay Online Gateway (v2)</span>
                                <span class="text-[9px] bg-emerald-100 text-emerald-800 font-mono px-2 py-0.5 rounded font-bold">RESTful API</span>
                            </h3>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-load-live" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 font-bold rounded-lg text-xs transition cursor-pointer" title="Load live production credentials for Zahid Telecom">
                            🟢 Live Credentials
                        </button>
                        <button type="button" id="btn-load-sandbox" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 font-bold rounded-lg text-xs transition cursor-pointer" title="Load demo sandbox credentials for testing">
                            🟡 Sandbox Demo
                        </button>
                        <button type="button" id="btn-test-connection" class="px-4 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-xs transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                            <span id="test-spinner" class="hidden animate-spin text-sm">⟳</span>
                            <span>⚡ Test Gateway Connection</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Gateway Environment</label>
                        <select name="shurjopay_environment" id="shurjopay_environment"
                                class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-emerald-500 font-medium">
                            <option value="live" {{ ($settings['shurjopay_environment'] ?? 'live') === 'live' ? 'selected' : '' }}>
                                🟢 Live Production (engine.shurjopayment.com)
                            </option>
                            <option value="sandbox" {{ ($settings['shurjopay_environment'] ?? '') === 'sandbox' ? 'selected' : '' }}>
                                🟡 Sandbox Testing (sandbox.shurjopayment.com)
                            </option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Order ID Prefix</label>
                        <input type="text" name="shurjopay_prefix" id="shurjopay_prefix"
                               value="{{ $settings['shurjopay_prefix'] ?? 'ZTP' }}"
                               placeholder="E.g. ZTP"
                               class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-emerald-500">
                        <span class="text-[10px] text-slate-400">Assigned 3-5 character prefix for transactions (e.g. ZTP)</span>
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="font-semibold text-slate-700">Server Endpoint URL</label>
                        <input type="url" name="shurjopay_server_url" id="shurjopay_server_url"
                               value="{{ $settings['shurjopay_server_url'] ?? 'https://engine.shurjopayment.com/api' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-emerald-500">
                        <span class="text-[10px] text-slate-400">Endpoints: <code>https://engine.shurjopayment.com/api</code> (Live) | <code>https://sandbox.shurjopayment.com/api</code> (Sandbox)</span>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">API Merchant Username</label>
                        <input type="text" name="shurjopay_username" id="shurjopay_username"
                               value="{{ $settings['shurjopay_username'] ?? 'zahidtelecomandphotocopy' }}"
                               placeholder="zahidtelecomandphotocopy"
                               class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">API Merchant Password</label>
                        <div class="relative">
                            <input type="password" name="shurjopay_password" id="shurjopay_password"
                                   value="{{ $settings['shurjopay_password'] ?? 'BT7h2!p#r$pq' }}"
                                   class="w-full p-2.5 pr-10 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-emerald-500">
                            <button type="button" onclick="const p = document.getElementById('shurjopay_password'); p.type = p.type === 'password' ? 'text' : 'password';"
                                    class="absolute right-2.5 top-2.5 text-xs text-slate-400 hover:text-slate-700 cursor-pointer">
                                👁
                            </button>
                        </div>
                    </div>

                    <div class="sm:col-span-2 pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-slate-600 text-[11px]">
                        <div>
                            <span class="font-bold text-slate-700">Configured Return URL (Callback):</span>
                            <code class="block mt-0.5 p-1.5 bg-slate-100 rounded text-[10px] font-mono select-all">{{ route('payment.shurjopay.callback') }}</code>
                        </div>
                        <div>
                            <span class="font-bold text-slate-700">Configured Cancel URL:</span>
                            <code class="block mt-0.5 p-1.5 bg-slate-100 rounded text-[10px] font-mono select-all">{{ route('payment.shurjopay.cancel') }}</code>
                        </div>
                    </div>

                    <!-- Supported Payment Channels Preview -->
                    <div class="sm:col-span-2 pt-3 border-t border-slate-100 space-y-2">
                        <span class="font-bold text-slate-700 block text-[11px]">Active Payment Channels Supported via shurjoPay (17 Channels):</span>
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach([
                                'bkash.png' => 'bKash',
                                'nagad.png' => 'Nagad',
                                'rocket.png' => 'Rocket',
                                'upay.png' => 'Upay',
                                'CellFin.png' => 'CellFin',
                                'Tap.png' => 'Tap',
                                'Pathao_Pay.png' => 'Pathao Pay',
                                'Pocket.png' => 'Pocket',
                                'visa.png' => 'Visa',
                                'mastercard.png' => 'MasterCard',
                                'amex.png' => 'Amex',
                                'nexus_pay.png' => 'NexusPay',
                                'Union_Pay.png' => 'UnionPay',
                                'Ok_Wallet.png' => 'OK Wallet',
                                'Islamic_Wallet.png' => 'Islamic Wallet',
                                'M_Cash.png' => 'mCash',
                                'Meghna.png' => 'Meghna Pay'
                            ] as $file => $name)
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-200 flex items-center justify-center h-8 w-13" title="{{ $name }}">
                                    <img src="{{ asset('payment_logo/'.$file) }}" alt="{{ $name }}" class="max-h-5 max-w-full object-contain">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- General Store Information -->
            <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm space-y-6">
                <h3 class="font-bold text-base text-slate-900 border-b border-slate-200 pb-3">Aurixc Store Identity</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Store Name</label>
                        <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'Aurixc' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Tagline / Subtitle</label>
                        <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] ?? 'Modern Fashion, Electronics, Crockeries & Cosmetics' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Support Email</label>
                        <input type="email" name="store_email" value="{{ $settings['store_email'] ?? 'support@aurixc.com' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Hotline Phone</label>
                        <input type="text" name="store_phone" value="{{ $settings['store_phone'] ?? '+880 1700-000000' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Official Trade License Number</label>
                        <input type="text" name="trade_license_no" value="{{ $settings['trade_license_no'] ?? 'TRAD/DNCC/048291/2026' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
                        <span class="text-[10px] text-slate-400">Required for payment gateway verification</span>
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Founder &amp; Management</label>
                        <input type="text" name="managing_director_name" value="{{ $settings['managing_director_name'] ?? 'Aurixc Commerce Ltd.' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="font-semibold text-slate-700">Registered Address (Trade License Physical Address)</label>
                        <input type="text" name="store_address" value="{{ $settings['store_address'] ?? 'House 24, Road 11, Banani, Dhaka 1213, Bangladesh' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- Shipping & Fulfillment Compliance Rules -->
            <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm space-y-6">
                <h3 class="font-bold text-base text-slate-900 border-b border-slate-200 pb-3">Delivery &amp; Refund Policy Rules</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Delivery Inside Dhaka (Days)</label>
                        <input type="text" name="delivery_time_inside_dhaka" value="{{ $settings['delivery_time_inside_dhaka'] ?? '5 days' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Delivery Outside Dhaka (Days)</label>
                        <input type="text" name="delivery_time_outside_dhaka" value="{{ $settings['delivery_time_outside_dhaka'] ?? '10 days' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="font-semibold text-slate-700">Standard Refund Timeline</label>
                        <input type="text" name="refund_timeline" value="{{ $settings['refund_timeline'] ?? '7 to 10 working days' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Standard Delivery (Inside Dhaka) (৳)</label>
                        <input type="number" step="0.01" name="shipping_cost_standard" value="{{ $settings['shipping_cost_standard'] ?? '120' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1">
                        <label class="font-semibold text-slate-700">Express Delivery (Outside Dhaka) (৳)</label>
                        <input type="number" step="0.01" name="shipping_cost_outside" value="{{ $settings['shipping_cost_outside'] ?? '180' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="font-semibold text-slate-700">Complimentary Free Delivery Over (৳)</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '6000' }}"
                               class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-8 py-3.5 rounded-lg text-xs uppercase tracking-wider shadow-lg transition">
                    Save All Settings &amp; Gateway Credentials
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const envSelect = document.getElementById('shurjopay_environment');
            const urlInput = document.getElementById('shurjopay_server_url');
            const userInput = document.getElementById('shurjopay_username');
            const passInput = document.getElementById('shurjopay_password');
            const prefixInput = document.getElementById('shurjopay_prefix');
            const btnTest = document.getElementById('btn-test-connection');
            const btnLive = document.getElementById('btn-load-live');
            const btnSandbox = document.getElementById('btn-load-sandbox');
            const spinner = document.getElementById('test-spinner');
            const resultBox = document.getElementById('test-result-box');

            function applyLive() {
                if (envSelect) envSelect.value = 'live';
                if (urlInput) urlInput.value = 'https://engine.shurjopayment.com/api';
                if (userInput) userInput.value = 'zahidtelecomandphotocopy';
                if (passInput) passInput.value = 'BT7h2!p#r$pq';
                if (prefixInput) prefixInput.value = 'ZTP';
            }

            function applySandbox() {
                if (envSelect) envSelect.value = 'sandbox';
                if (urlInput) urlInput.value = 'https://sandbox.shurjopayment.com/api';
                if (userInput) userInput.value = 'sp_sandbox';
                if (passInput) passInput.value = 'pyyk97hu&6u6';
                if (prefixInput) prefixInput.value = 'SP';
            }

            if (btnLive) btnLive.addEventListener('click', applyLive);
            if (btnSandbox) btnSandbox.addEventListener('click', applySandbox);

            if (envSelect) {
                envSelect.addEventListener('change', function () {
                    if (this.value === 'live') {
                        applyLive();
                    } else if (this.value === 'sandbox') {
                        applySandbox();
                    }
                });
            }

            if (btnTest) {
                btnTest.addEventListener('click', async function () {
                    btnTest.disabled = true;
                    if (spinner) spinner.classList.remove('hidden');
                    resultBox.className = 'p-4 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300';
                    resultBox.textContent = 'Connecting to shurjoPay server and verifying credentials...';
                    resultBox.classList.remove('hidden');

                    try {
                        const token = document.querySelector('input[name="_token"]').value;
                        const response = await fetch('{{ route('admin.settings.shurjopay.test') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                shurjopay_environment: document.getElementById('shurjopay_environment').value,
                                shurjopay_server_url: document.getElementById('shurjopay_server_url').value,
                                shurjopay_username: document.getElementById('shurjopay_username').value,
                                shurjopay_password: document.getElementById('shurjopay_password').value,
                                shurjopay_prefix: document.getElementById('shurjopay_prefix').value
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            resultBox.className = 'p-4 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-900 border border-emerald-300';
                            resultBox.innerHTML = '✅ <strong>Gateway Verified:</strong> ' + data.message + ' (' + data.environment.toUpperCase() + ' - ' + data.baseUrl + ')';
                        } else {
                            resultBox.className = 'p-4 rounded-xl text-xs font-semibold bg-rose-50 text-rose-900 border border-rose-300';
                            resultBox.innerHTML = '❌ <strong>Connection Error:</strong> ' + data.message;
                        }
                    } catch (err) {
                        resultBox.className = 'p-4 rounded-xl text-xs font-semibold bg-rose-50 text-rose-900 border border-rose-300';
                        resultBox.innerHTML = '❌ <strong>Request Failed:</strong> ' + err.message;
                    } finally {
                        btnTest.disabled = false;
                        if (spinner) spinner.classList.add('hidden');
                    }
                });
            }
        });
    </script>
@endsection
