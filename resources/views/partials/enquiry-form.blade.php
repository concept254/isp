{{-- vars: $type (service|product|price), $service?, $product?, $heading, $placeholder --}}
@php $u = auth()->user(); @endphp
<form method="post" action="{{ route('inquiry.store') }}" class="space-y-3">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    @if(isset($service))<input type="hidden" name="service_id" value="{{ $service->id }}">@endif
    @if(isset($product))<input type="hidden" name="product_id" value="{{ $product->id }}">@endif
    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
    <div class="grid gap-3 sm:grid-cols-2">
        <div>
            <label class="label" for="enq-name">Name *</label>
            <input id="enq-name" name="name" required class="input" value="{{ old('name', $u?->name) }}">
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="enq-email">Email *</label>
            <input id="enq-email" type="email" name="email" required class="input" value="{{ old('email', $u?->email) }}">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="enq-phone">Phone / WhatsApp</label>
            <input id="enq-phone" name="phone" class="input" value="{{ old('phone', $u?->phone) }}">
        </div>
        <div>
            <label class="label" for="enq-company">Company</label>
            <input id="enq-company" name="company" class="input" value="{{ old('company', $u?->company) }}">
        </div>
    </div>
    <div>
        <label class="label" for="enq-msg">Message *</label>
        <textarea id="enq-msg" name="message" required class="input" placeholder="{{ $placeholder ?? 'Tell us what you need, including quantities and location.' }}">{{ old('message') }}</textarea>
        @error('message')<p class="error">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="btn btn-gold btn-block"><i class="fa-solid fa-paper-plane"></i> {{ $button ?? 'Send enquiry' }}</button>
    <p class="text-center text-[11px] text-ink-400">A copy is emailed to you. We usually reply within one business day.</p>
</form>
