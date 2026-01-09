@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Complete Payment</h1>
            <p class="text-gray-600">Order #{{ $order->id }} - ₦{{ number_format($order->total, 2) }}</p>
        </div>

        <!-- Payment Form -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <form id="paymentForm">
                <input type="hidden" id="email" name="email" value="{{ Auth::user()->email }}">
                <input type="hidden" id="amount" name="amount" value="{{ (int)($order->total * 100) }}">
                <input type="hidden" id="reference" name="reference" value="{{ $reference }}">
                <input type="hidden" id="orderId" name="order_id" value="{{ $order->id }}">
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-blue-900">Secure Payment</h3>
                            <p class="text-sm text-blue-700 mt-1">Your payment information is encrypted and secure. You will be redirected to Paystack to complete your payment.</p>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="mb-8 p-6 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-900 mb-4">Order Details</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span>₦{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping:</span>
                            <span>₦{{ number_format($order->shipping, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax:</span>
                            <span>₦{{ number_format($order->tax, 2) }}</span>
                        </div>
                        <hr>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total Amount:</span>
                            <span class="text-green-600">₦{{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Button -->
                <button type="button" onclick="payWithPaystack()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                    Pay ₦{{ number_format($order->total, 2) }} with Paystack
                </button>

                <!-- Back Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('payment.index', $order) }}" class="text-gray-600 hover:text-gray-900 font-semibold">← Select Different Payment Method</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Paystack Script -->
<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
function payWithPaystack() {
    console.log('=== PAYSTACK PAYMENT START ===');
    const form = document.getElementById('paymentForm');
    const email = document.getElementById('email').value;
    const amount = document.getElementById('amount').value;
    const reference = document.getElementById('reference').value;
    const orderId = document.getElementById('orderId').value;
    
    console.log('Form data:', {email, amount, reference, orderId});
    
    let handler = PaystackPop.setup({
        key: '{{ $publicKey }}',
        email: email,
        amount: amount,
        ref: reference,
        currency: 'NGN',
        onClose: function() {
            console.log('=== PAYSTACK POPUP CLOSED ===');
        },
        onSuccess: function(response) {
            console.log('=== PAYSTACK SUCCESS CALLBACK TRIGGERED ===');
            console.log('Response:', response);
        }
    });
    console.log('Opening Paystack iframe...');
    handler.openIframe();
    
    // Fallback: Start polling payment status immediately
    console.log('Starting payment status polling...');
    let pollCount = 0;
    const maxPolls = 60;
    let paymentVerified = false; // Flag to prevent multiple verifications
    
    const pollInterval = setInterval(() => {
        pollCount++;
        console.log(`Poll attempt ${pollCount}...`);
        
        fetch('/payment/check-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                reference: reference,
                order_id: orderId
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(`Poll ${pollCount} result:`, data);
            
            // Only process successful payment once
            if (data.success && !paymentVerified) {
                paymentVerified = true;
                console.log('Payment detected! Stopping polling and verifying...');
                clearInterval(pollInterval); // Stop polling
                verifyPayment(reference, orderId);
            }
        })
        .catch(error => {
            console.log(`Poll ${pollCount} error (expected):`, error.message);
        });
        
        // Stop polling after max attempts
        if (pollCount >= maxPolls) {
            console.log('Polling timeout reached, stopping...');
            clearInterval(pollInterval);
        }
    }, 1000);
}

function checkPaymentStatus(reference, orderId) {
    console.log('=== CHECKING PAYMENT STATUS ===');
    console.log('Reference:', reference, 'Order ID:', orderId);
    
    // Show loading state
    const btn = document.querySelector('button[onclick="payWithPaystack()"]');
    const originalText = btn.textContent;
    
    console.log('Checking if payment was completed...');
    
    // Check payment status via AJAX
    fetch('/payment/check-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            reference: reference,
            order_id: orderId
        })
    })
    .then(response => {
        console.log('Status check response:', response.status);
        if (!response.ok) {
            console.log('Status check failed, checking verification instead...');
            return null;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            console.log('Payment confirmed via status check');
            verifyPayment(reference, orderId);
        } else {
            console.log('Payment not confirmed, user may have cancelled');
        }
    })
    .catch(error => {
        console.error('Status check error:', error);
        // Silently fail, user can retry
    });
}

function verifyPayment(reference, orderId) {
    console.log('=== VERIFY PAYMENT START ===');
    console.log('Reference:', reference, 'Order ID:', orderId);
    
    // Show loading state
    const btn = document.querySelector('button[onclick="payWithPaystack()"]');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Verifying payment...';
    
    console.log('Sending verification request to /payment/verify');
    
    // Verify payment via AJAX
    fetch('/payment/verify', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            reference: reference,
            order_id: orderId
        })
    })
    .then(response => {
        console.log('Response received, status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            return response.text().then(text => {
                console.error('Response error text:', text);
                throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('=== VERIFICATION RESPONSE ===');
        console.log('Full response:', data);
        console.log('Success:', data.success);
        console.log('Message:', data.message);
        console.log('Redirect URL:', data.redirect);
        
        if (data.success) {
            // Redirect to success page
            console.log('Payment verified! Redirecting to:', data.redirect);
            showMessage('Payment verified successfully! Redirecting...', 'success');
            setTimeout(() => {
                console.log('Performing redirect...');
                window.location.href = data.redirect;
            }, 1500);
        } else {
            console.error('Verification failed:', data.message);
            btn.disabled = false;
            btn.textContent = originalText;
            showMessage(data.message || 'Payment verification failed', 'error');
        }
    })
    .catch(error => {
        console.error('=== FETCH ERROR ===');
        console.error('Full error:', error);
        console.error('Error message:', error.message);
        console.error('Error stack:', error.stack);
        btn.disabled = false;
        btn.textContent = originalText;
        showMessage('Error verifying payment: ' + error.message, 'error');
    });
}

function showMessage(message, type) {
    console.log('Show message:', type, message);
    const alertClass = type === 'error' ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700';
    const alert = document.createElement('div');
    alert.className = `border px-4 py-3 rounded ${alertClass}`;
    alert.innerText = message;
    document.body.prepend(alert);
    setTimeout(() => alert.remove(), 5000);
}

console.log('Paystack script loaded');
</script>
@endsection
