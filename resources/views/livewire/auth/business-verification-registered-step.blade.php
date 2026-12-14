@if ($showRegisteredBusiness)
    <div class="verification-card vq-verify-card" wire:key="business-verification-registered">
        <div class="vq-verify-header">
            <div class="vq-wizard__progress" aria-hidden="true">
                <span class="vq-wizard__dot is-done"></span>
                <span class="vq-wizard__dot is-done"></span>
                <span class="vq-wizard__dot is-done"></span>
                <span class="vq-wizard__dot is-current"></span>
            </div>
            <p class="vq-wizard__eyebrow">Step 4 of 4 · Verification</p>
            <h2 class="vq-wizard__title">{{ $this->personalVerifyTitle() }}</h2>
            <p class="vq-wizard__subtitle">We verify every provider so customers can book with confidence. This is kept
                private.</p>
        </div>

        @if ($verification_review_mode)
            <div class="verification-review-banner" role="status">
                Please review your submission. Fields that still need attention are highlighted below.
            </div>
        @endif

        <form wire:submit="submitPersonalInfo" novalidate wire:init="initBusinessVerificationDocUploads">
            <div class="form-grid">
                <div class="form-group full-width">
                    <h3>Your identity</h3>
                    <div>
                        <label class="form-label">Full Name <span>(must match ID)</span></label>
                        <div class="input-container">
                            <div class="input-field-wrap">
                                <input type="text" wire:model.live="full_name" class="form-input"
                                    placeholder="John Smith" required>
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
                    @error('full_name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    <div class="vq-field-row">
                        <div>
                            <label class="form-label">Email</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="email" wire:model.live="business_email" class="form-input"
                                        placeholder="john@example.com" required>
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
                            <label class="form-label">Phone</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="tel" wire:model.live="business_phone" class="form-input"
                                        placeholder="+44 7700 900 000" required>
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
                    </div>
                    <div>
                        <label class="form-label">Government ID</label>
                        @php
                            $__boSavedFileEntries = $this->savedDocUploadEntriesForPaths(is_array($business_owner_id_paths ?? null) ? $business_owner_id_paths : [], is_array($business_owner_id_file_names ?? null) ? $business_owner_id_file_names : [], 'groomer-spacer.business-owner-id-file');
                            $__boSavedKey = md5(implode("\0", array_column($__boSavedFileEntries, 'path')));
                        @endphp
                        <input type="hidden" id="business-owner-saved-urls-json-registered"
                            value="{{ htmlspecialchars(json_encode($__boSavedFileEntries), ENT_QUOTES, 'UTF-8') }}"
                            wire:key="business-owner-saved-urls-json-registered">
                        <script>
                            window.__boSavedFileEntriesRegistered = @json($__boSavedFileEntries);
                        </script>
                        <x-common.doc-upload class="vq-doc-upload--dashed" upload-id="business-owner-id"
                            wire-model="business_owner_id_images" :saved-entries="$__boSavedFileEntries"
                            :saved-entries-key="$__boSavedKey" saved-json-id="business-owner-saved-urls-json-registered"
                            saved-window-key="__boSavedFileEntriesRegistered"
                            remove-stored-fn="removeBusinessOwnerStoredFile"
                            empty-title="Upload a form of ID e.g. passport or driving licence"
                            hint="JPEG, PNG, and PDF formats, up to 50 MB." browse-label="Browse File"
                            header-label="" />
                        @error('business_owner_id_images')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group full-width">
                    <h3>Business registration</h3>
                    <p>Because you operate as a registered business.</p>
                    <div class="vq-field-row">
                        <div>
                            <label class="form-label">Registered company name</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="text" wire:model.live="business_name" class="form-input"
                                        placeholder=" " required>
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
                            <label class="form-label">Company registration no.</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="text" wire:model.live="business_registration_number"
                                        class="form-input" placeholder=" " required>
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
                    </div>
                </div>

                @include('livewire.auth.partials.business-verification-location-section')

                <div class="form-group full-width">
                    <h3>Insurance <span class="vq-optional">(Optional)</span></h3>
                    <p>Public liability insurance keeps you and customers covered.</p>
                    @php
                        $__insSavedFileEntries = $this->savedDocUploadEntriesForPaths(is_array($insurance_certificate_paths ?? null) ? $insurance_certificate_paths : [], is_array($insurance_certificate_file_names ?? null) ? $insurance_certificate_file_names : [], 'groomer-spacer.insurance-certificate-file');
                        $__insSavedKey = md5(implode("\0", array_column($__insSavedFileEntries, 'path')));
                    @endphp
                    <input type="hidden" id="insurance-saved-urls-json"
                        value="{{ htmlspecialchars(json_encode($__insSavedFileEntries), ENT_QUOTES, 'UTF-8') }}"
                        wire:key="insurance-saved-urls-json-registered">
                    <script>
                        window.__insSavedFileEntries = @json($__insSavedFileEntries);
                    </script>
                    <x-common.doc-upload class="vq-doc-upload--dashed" upload-id="insurance"
                        wire-model="insurance_certificate_upload" :saved-entries="$__insSavedFileEntries"
                        :saved-entries-key="$__insSavedKey" saved-json-id="insurance-saved-urls-json"
                        saved-window-key="__insSavedFileEntries" remove-stored-fn="removeInsuranceStoredFile"
                        empty-title="Upload your insurance certificate" hint="JPEG, PNG, and PDF formats, up to 50 MB."
                        browse-label="Browse File" header-label="" />
                    @error('insurance_certificate_upload')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    @if ($errors->has('insurance_certificate_upload.*'))
                        <span class="error-text">{{ $errors->first('insurance_certificate_upload.*') }}</span>
                    @endif
                </div>

                <div class="form-group full-width">
                    <h3>Payout details</h3>
                    <p>Where your earnings are sent. Kept secure.</p>
                    <div>
                        <label class="form-label">Account holder name</label>
                        <div class="input-container">
                            <div class="input-field-wrap">
                                <input type="text" wire:model.live="account_holder_name" class="form-input"
                                    placeholder=" " required>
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
                    <div class="vq-field-row">
                        <div>
                            <label class="form-label">Sort code</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="text" wire:model.live="sort_code" class="form-input"
                                        placeholder="00-00-00" required>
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
                            <label class="form-label">Account number</label>
                            <div class="input-container">
                                <div class="input-field-wrap">
                                    <input type="text" wire:model.live="account_number" class="form-input"
                                        placeholder="000000000" required>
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
                    </div>
                    <div>
                        <label class="form-label">IBAN <span>(Optional)</span></label>
                        <div class="input-container">
                            <div class="input-field-wrap">
                                <input type="text" wire:model.live="iban" class="form-input" placeholder=" ">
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
                </div>
            </div>

            <p class="vq-privacy-note" role="note">
                <span class="vq-privacy-note__icon" aria-hidden="true">
                    {!! file_get_contents(public_path('images/business-verification/icon-privacy-shield.svg')) !!}
                </span>
                <span>
                    Your ID and documents are checked by our <strong>verification partner</strong> and held securely. Only
                    your verified <strong>badges</strong> appear on your profile.
                </span>
            </p>

            <div class="form-buttons verification-form-actions vq-wizard__actions">
                <x-common.button type="button" label="Back" arrow="left" width="auto" bg-color="#FFFFFF"
                    text-color="#3B3731" border="1px solid rgba(59, 55, 49, 0.10)" :shadow="false"
                    style="min-width: 95px;" wire:click="goBack" />
                <x-common.button type="submit" label="Continue" arrow="right" width="auto"
                    bg-color="{{ $this->isPersonalInfoFormValid() ? '#FFC97A' : '#F7F4EC' }}"
                    text-color="{{ $this->isPersonalInfoFormValid() ? '#FFFFFF' : '#9D9B98' }}"
                    style="min-width: 125px;"
                    loading-target="submitPersonalInfo,business_owner_id_images,insurance_certificate_upload"
                    :disabled="!$this->isPersonalInfoFormValid()" />
            </div>
        </form>
    </div>
@endif
