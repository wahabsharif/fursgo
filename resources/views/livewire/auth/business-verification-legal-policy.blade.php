@php
    $legalStep = max(1, min(5, (int) $legal_policy_step));
    $meta = $this->legalPolicyStepMeta($legalStep);
    $isFinal = $legalStep === 5;
    $lorem = 'Se consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?';
@endphp
<div class="legal-policy-wrap" wire:key="business-verification-legal-policy-{{ $legalStep }}"
    data-figma-node="{{ $isFinal ? ($legal_terms_accepted ? '658:1995' : '658:2118') : '658:1267' }}">
    <div class="bp-header legal-policy-header">
        <div class="bp-progress" aria-hidden="true">
            @for ($i = 1; $i <= 5; $i++)
                <span @class([
                    'bp-progress__bar',
                    'bp-progress__bar--done' => $i < $legalStep,
                    'bp-progress__bar--current' => $i === $legalStep,
                ])></span>
            @endfor
        </div>
        <p class="bp-progress__label">Step {{ $legalStep }} of 5 · Legal &amp; Policy Agreements</p>
        <h1 class="bp-title">{{ $meta['title'] }}</h1>
        <p class="bp-subtitle">Please take your time to read through FursGo's Legal &amp; Policy Agreements to proceed.</p>
    </div>

    <form wire:submit.prevent="advanceLegalPolicyStep" class="legal-policy-form">
        <div @class([
            'legal-agreements-content-card',
            'legal-agreements-content-card--final' => $isFinal,
        ])>
            <div class="legal-agreements-card-head">
                <div class="legal-agreements-card-head__row">
                    <h2 class="legal-agreements-card-title">{{ $meta['bodies'][0]['heading'] ?? $meta['title'] }}</h2>
                    <a href="{{ $this->legalAgreementsPdfUrl() }}" class="legal-agreements-download-link"
                        data-download-legal-pdf @click.stop>
                        {{ $meta['download_label'] }}
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="21" viewBox="0 0 18 21" fill="none"
                            aria-hidden="true">
                            <path
                                d="M0.75 16.584V18.1673C0.75 18.5872 0.90165 18.99 1.17159 19.2869C1.44153 19.5838 1.80764 19.7507 2.18939 19.7507H15.1439C15.5257 19.7507 15.8918 19.5838 16.1617 19.2869C16.4317 18.99 16.5833 18.5872 16.5833 18.1673V16.584"
                                stroke="#FFA727" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8.66663 0.750651V13.8132M12.9848 9.45898L8.66663 14.209L4.34845 9.45898"
                                stroke="#FFA727" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="legal-agreements-viewport" x-ref="viewport" role="region"
                aria-label="{{ $meta['title'] }} policy text">
                <div class="legal-agreements-container">
                    @foreach ($meta['bodies'] as $index => $body)
                        <div class="legal-agreements-body" @class(['legal-agreements-body--first' => $index === 0])>
                            @if ($index > 0)
                                <h3 class="legal-agreements-section-title">{{ $body['heading'] }}</h3>
                            @endif
                            <p class="legal-agreements-summary">{{ $body['summary'] }}</p>
                            <p class="legal-agreements-spacer" aria-hidden="true">&nbsp;</p>
                            <p>{{ $lorem }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="legal-agreements-fade" aria-hidden="true"></div>
        </div>

        @if ($isFinal)
            <div class="legal-policy-checkbox-list">
                <label class="legal-policy-checkbox-item">
                    <input type="checkbox" wire:model.live="legal_terms_accepted"
                        @checked($legal_terms_accepted)>
                    <span class="legal-policy-checkbox-box" aria-hidden="true"></span>
                    <span class="legal-policy-checkbox-label">I have read and agree my business complies with all
                        applicable laws, regulations and standards.</span>
                </label>
                @error('legal_terms_accepted')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="legal-policy-actions">
            <x-common.button type="button" label="← Back" width="95px" bg-color="#FFFFFF" text-color="#3B3731"
                border="1px solid rgba(59, 55, 49, 0.10)" :shadow="false" wire:click="goBack" />
            @if ($isFinal)
                <button type="submit"
                    class="legal-policy-btn legal-policy-btn--finish {{ $legal_terms_accepted ? 'legal-policy-btn--finish-active' : 'legal-policy-btn--finish-muted' }}"
                    @disabled(!$legal_terms_accepted) wire:loading.attr="disabled" wire:target="advanceLegalPolicyStep">
                    <span wire:loading.remove wire:target="advanceLegalPolicyStep">Finish →</span>
                    <span class="legal-policy-btn__spinner" wire:loading wire:target="advanceLegalPolicyStep"
                        aria-hidden="true"></span>
                </button>
            @else
                <button type="submit" class="legal-policy-btn legal-policy-btn--continue legal-policy-btn--continue-active"
                    wire:loading.attr="disabled" wire:target="advanceLegalPolicyStep">
                    <span wire:loading.remove wire:target="advanceLegalPolicyStep">Continue →</span>
                    <span class="legal-policy-btn__spinner" wire:loading wire:target="advanceLegalPolicyStep"
                        aria-hidden="true"></span>
                </button>
            @endif
        </div>
    </form>
</div>

<style>
    .legal-policy-wrap {
        margin: 0 auto;
        width: 100%;
        max-width: 825px;
    }

    .legal-policy-wrap>form {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .legal-policy-header {
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .legal-agreements-content-card {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 825px;
        /* Figma cards: 436–1109; cap + scroll so viewport stays usable */
        height: auto;
        min-height: 436px;
        max-height: min(692px, calc(100vh - 260px));
        border-radius: 10px;
        border: 1px solid #D4D4D4;
        background: #fff;
        overflow: hidden;
        box-sizing: border-box;
    }

    /* Figma 658:1995 / 658:2118 — Marketing step card is fixed 436px */
    .legal-agreements-content-card--final {
        height: 436px;
        min-height: 436px;
        max-height: 436px;
    }

    .legal-agreements-card-head {
        flex-shrink: 0;
        padding: 20px 20px 0;
        background: #fff;
    }

    .legal-agreements-card-head__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 12px;
        border-bottom: 1px solid #E2E2E2;
    }

    .legal-agreements-card-title {
        margin: 0;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .legal-agreements-download-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
        color: #FFA727;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        text-decoration: none;
    }

    .legal-agreements-download-link:hover {
        color: #e8940f;
    }

    .legal-agreements-download-link svg {
        flex-shrink: 0;
    }

    .legal-agreements-viewport {
        position: relative;
        z-index: 0;
        flex: 1 1 auto;
        min-height: 0;
        box-sizing: border-box;
        overflow-y: auto;
        background: #fff;
        padding: 0 8px 8px 0;
        scrollbar-width: thin;
        scrollbar-color: #ffc97a transparent;
    }

    .legal-agreements-container {
        padding: 20px 20px 32px;
        background: #fff;
    }

    .legal-agreements-body--first .legal-agreements-summary {
        margin-top: 0;
    }

    .legal-agreements-viewport::-webkit-scrollbar {
        width: 4px;
    }

    .legal-agreements-viewport::-webkit-scrollbar-track {
        background: transparent;
    }

    .legal-agreements-viewport::-webkit-scrollbar-thumb {
        background: #ffc97a;
        border-radius: 100px;
        min-height: 37px;
    }

    .legal-agreements-fade {
        position: absolute;
        left: 20px;
        right: 20px;
        bottom: 0;
        height: 48px;
        pointer-events: none;
        z-index: 2;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, #ffffff 100%);
    }

    .legal-agreements-section-title {
        margin: 0 0 20px;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        padding-bottom: 12px;
        border-bottom: 1px solid #E2E2E2;
    }

    .legal-agreements-body {
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        line-height: normal;
    }

    .legal-agreements-body+.legal-agreements-body {
        margin-top: 40px;
    }

    .legal-agreements-body--first {
        margin-top: 0;
    }

    .legal-agreements-body p {
        margin: 0 0 1rem;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
    }

    .legal-agreements-body p:last-child {
        margin-bottom: 0;
    }

    .legal-agreements-summary {
        margin-bottom: 0 !important;
        font-weight: 400 !important;
    }

    .legal-agreements-spacer {
        margin: 0 0 1rem !important;
        line-height: 1 !important;
        min-height: 1em;
    }

    .legal-policy-checkbox-list {
        width: 100%;
        max-width: 825px;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }

    /* Figma 658:1995 checked = #F6F9F0 / #E8F0D8; 658:2118 unchecked = white / #D4D4D4 */
    .legal-policy-checkbox-item {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        text-align: left;
        gap: 16px;
        margin: 0;
        height: 64px;
        min-height: 64px;
        padding: 0 20px;
        border-radius: 10px;
        border: 1px solid #D4D4D4;
        background: #fff;
        cursor: pointer;
        user-select: none;
        -webkit-user-select: none;
        box-sizing: border-box;
    }

    .legal-policy-checkbox-item:has(input:checked) {
        border-color: #E8F0D8;
        background: #F6F9F0;
    }

    .legal-policy-checkbox-item input[type="checkbox"] {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
        opacity: 0;
    }

    .legal-policy-checkbox-box {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        border-radius: 100px;
        border: 1px solid #D4D4D4;
        background: #fff;
        position: relative;
        transition: border-color 0.15s ease;
        box-sizing: border-box;
    }

    .legal-policy-checkbox-item:has(input:checked) .legal-policy-checkbox-box,
    .legal-policy-checkbox-item input:checked+.legal-policy-checkbox-box {
        border-color: #FFD88C;
    }

    .legal-policy-checkbox-item:has(input:checked) .legal-policy-checkbox-box::after,
    .legal-policy-checkbox-item input:checked+.legal-policy-checkbox-box::after {
        content: "";
        position: absolute;
        top: 2.5px;
        left: 2.5px;
        width: 13.333px;
        height: 13.333px;
        border-radius: 100px;
        background: #FFD88C;
    }

    .legal-policy-checkbox-label {
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
    }

    .legal-policy-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        width: 100%;
        max-width: 825px;
        margin-top: 0;
    }

    .legal-policy-btn--finish {
        min-width: 102px;
    }

    .legal-policy-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 102px;
        height: 48px;
        padding: 0 20px;
        border: none;
        border-radius: 96px;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .legal-policy-btn--continue-active {
        min-width: 125px;
        background: #FFC97A;
        color: #fff;
        box-shadow: 0 5px 8px 0 rgba(0, 0, 0, 0.10);
    }

    .legal-policy-btn--finish-active {
        background: #C9DDA0;
        color: #fff;
        box-shadow: none;
    }

    .legal-policy-btn--finish-muted {
        background: #D4D4D4;
        color: #fff;
        cursor: not-allowed;
        box-shadow: none;
    }

    .legal-policy-btn:disabled {
        cursor: not-allowed;
    }

    .legal-policy-btn__spinner {
        width: 18px;
        height: 18px;
        border: 2px solid rgba(255, 255, 255, 0.35);
        border-top-color: #fff;
        border-radius: 50%;
        animation: legal-policy-spin 0.8s linear infinite;
    }

    @keyframes legal-policy-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .legal-policy-wrap .error-text {
        color: #c45c5c;
        font-family: Lato, sans-serif;
        font-size: 14px;
    }

    @media (max-width: 700px) {

        .legal-agreements-card-head,
        .legal-agreements-container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .legal-policy-actions {
            flex-wrap: wrap;
        }
    }
</style>
