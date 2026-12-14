{{-- Location block variants for Step 4 (Figma workMode × role). --}}
@php
    $variant = $this->personalLocationSection();
@endphp

@if ($variant === 'service_area')
    <div class="form-group full-width">
        <h3>Service area</h3>
        <p>As a visiting groomer, tell us how far you are able to travel to see customers.</p>
        <div class="vq-field-row">
            <div>
                <label class="form-label">Base postcode</label>
                <div class="input-container">
                    <div class="input-field-wrap">
                        <input type="text" wire:model.live="freelance_base_postcode" class="form-input"
                            placeholder="e.g. WE4 7RH" autocomplete="postal-code">
                        <span class="input-valid-icon" aria-hidden="true"><svg
                                xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                                viewBox="0 0 19 19" fill="none">
                                <path
                                    d="M9.5 0C4.275 0 0 4.275 0 9.5C0 14.725 4.275 19 9.5 19C14.725 19 19 14.725 19 9.5C19 4.275 14.725 0 9.5 0ZM7.6 14.25L2.85 9.5L4.1895 8.1605L7.6 11.5615L14.8105 4.351L16.15 5.7L7.6 14.25Z"
                                    fill="#C9DDA0" />
                            </svg></span>
                    </div>
                </div>
            </div>
            <div>
                <label class="form-label" id="travel-radius-label">Travel radius for house visits</label>
                @include('livewire.auth.partials.business-verification-travel-radius-select')
            </div>
        </div>
    </div>
@elseif ($variant === 'grooming_address' || $variant === 'your_space' || $variant === 'address_and_travel')
    <div class="form-group full-width">
        @if ($variant === 'address_and_travel')
            <h3>Address &amp; travel</h3>
            <p>As you have a space and can also travel</p>
        @elseif ($variant === 'your_space')
            <h3>Your space</h3>
            <p>Tell us where your space is based for groomers &amp; customers to arrive.</p>
        @else
            <h3>Your grooming address</h3>
            <p>Where customers come to you.</p>
        @endif

        <div>
            <label class="form-label">{{ $variant === 'address_and_travel' ? 'Your grooming space address' : 'Address' }}</label>
            <div class="input-container">
                <div class="input-field-wrap">
                    <input type="text" wire:model.live="business_grooming_address" class="form-input"
                        placeholder=" " autocomplete="street-address">
                    <span class="input-valid-icon" aria-hidden="true"><svg
                            xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                            viewBox="0 0 19 19" fill="none">
                            <path
                                d="M9.5 0C4.275 0 0 4.275 0 9.5C0 14.725 4.275 19 9.5 19C14.725 19 19 14.725 19 9.5C19 4.275 14.725 0 9.5 0ZM7.6 14.25L2.85 9.5L4.1895 8.1605L7.6 11.5615L14.8105 4.351L16.15 5.7L7.6 14.25Z"
                                fill="#C9DDA0" />
                        </svg></span>
                </div>
            </div>
        </div>

        <div>
            <label class="form-label" id="space-type-label">Space type</label>
            @include('livewire.auth.partials.business-verification-space-type-select')
        </div>

        @if ($variant === 'address_and_travel')
            <div class="vq-field-row">
                <div>
                    <label class="form-label">Base postcode</label>
                    <div class="input-container">
                        <div class="input-field-wrap">
                            <input type="text" wire:model.live="freelance_base_postcode" class="form-input"
                                placeholder="e.g. WE4 7RH" autocomplete="postal-code">
                            <span class="input-valid-icon" aria-hidden="true"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                                    viewBox="0 0 19 19" fill="none">
                                    <path
                                        d="M9.5 0C4.275 0 0 4.275 0 9.5C0 14.725 4.275 19 9.5 19C14.725 19 19 14.725 19 9.5C19 4.275 14.725 0 9.5 0ZM7.6 14.25L2.85 9.5L4.1895 8.1605L7.6 11.5615L14.8105 4.351L16.15 5.7L7.6 14.25Z"
                                        fill="#C9DDA0" />
                                </svg></span>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="form-label" id="travel-radius-label">Travel radius for house visits</label>
                    @include('livewire.auth.partials.business-verification-travel-radius-select')
                </div>
            </div>
        @endif

        <div>
            <label class="form-label">Accessibility description <span>(Optional)</span></label>
            <div class="input-container">
                <div class="input-field-wrap input-field-wrap--textarea">
                    <textarea wire:model.live="business_accessibility_description"
                        class="form-input vq-textarea"
                        placeholder="Write a short description of the location and any accessibility notes for the customer."
                        rows="2"></textarea>
                </div>
            </div>
        </div>
    </div>
@endif
