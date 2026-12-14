<div class="business-basics-wrap" wire:key="business-verification-groomer-business-profile-{{ $build_profile_focus }}"
    x-data="groomerBusinessProfile(@js($this->groomerBusinessProfileClientState()))">
    @include('livewire.auth.partials.business-verification-build-profile-header', [
        'step' => $this->currentBuildProfileStepNumber(),
        'total' => 6,
        'label' => 'Profile',
    ])

    @php
        $bpFocus = $this->normalizeBuildProfileFocus();
        $showPetsServices = $bpFocus !== 'addons_rules';
        $showAddonsRules = $bpFocus === 'addons_rules';
    @endphp
    <form @submit.prevent="submitForm()" class="business-basics-form">
        @if ($showPetsServices)
            @include('livewire.auth.partials.business-verification-pet-preferences')
        @endif
        @if ($showPetsServices)
            <div class="basics-card bp-figma-card" data-figma-node="655:182">
                <h2 class="basics-section-title bp-figma-card__title">Services</h2>
                <p class="basics-section-muted bp-figma-card__muted">Choose from FursGo’s common services or build your own.</p>
                <div class="basics-field bp-figma-card__field">
                    <label class="form-label">Add a custom service</label>
                    <div class="addon-picker-input-wrap">
                        <input type="text" class="form-input" placeholder="e.g. Paw Trim" x-model="serviceInput"
                            @keydown.enter.stop.prevent="addCustomService()">
                        <button type="button" class="addon-picker-plus" aria-label="Add service"
                            :disabled="serviceAddPending" @click="addCustomService()">
                            <span class="addon-picker-plus-icon" x-show="!serviceAddPending" x-cloak>
                                <x-business-verification.plus-icon />
                            </span>
                            <span class="addon-picker-plus-spinner" x-show="serviceAddPending" x-cloak aria-hidden="true">
                                <span class="groomer-plus-spinner"></span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="bp-scroll">
                    <div class="bp-scroll__viewport bp-offer-list" role="list"
                        x-ref="servicesScroll"
                        @scroll="updateBpScroll('services')">
                        <template x-for="service in visibleServices()" :key="'service-offer-' + serviceKey(service)">
                            <div class="bp-offer-row"
                                :class="{
                                    'is-selected': isServiceSelected(service),
                                    'is-expanded': expandedService === service
                                }"
                                role="listitem">
                                <button type="button" class="bp-offer-row__main" @click="expandService(service)">
                                    <span class="bp-offer-row__radio" @click.stop="toggleService(service)"
                                        :aria-pressed="isServiceSelected(service).toString()"></span>
                                    <div class="bp-offer-row__copy">
                                        <p class="bp-offer-row__title" x-text="service"></p>
                                        <p class="bp-offer-row__meta"
                                            x-show="isServiceSelected(service) && expandedService !== service && offerMetaLine(service, 'service')"
                                            x-text="offerMetaLine(service, 'service')"></p>
                                    </div>
                                    <span class="bp-offer-row__price"
                                        x-show="expandedService !== service"
                                        x-text="servicePriceLabel(service)"></span>
                                    <span class="bp-offer-row__chevron" x-show="expandedService === service" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="8" viewBox="0 0 13 8" fill="none">
                                            <path d="M12.01 6.56L6.45 0.5L0.89 6.45" stroke="#3B3731" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                                <div class="bp-offer-row__collapse"
                                    :class="{ 'is-open': expandedService === service }"
                                    :aria-hidden="expandedService === service ? 'false' : 'true'">
                                    <div class="bp-offer-row__collapse-inner">
                                        <div class="bp-offer-row__body">
                                            <div class="bp-offer-row__fields">
                                                <div class="bp-offer-field bp-offer-field--price">
                                                    <label class="form-label">Price</label>
                                                    <div class="bp-price-control">
                                                        <span class="bp-price-control__currency" aria-hidden="true">£</span>
                                                        <input type="text" inputmode="decimal" class="bp-price-control__input"
                                                            x-model="servicesPricing[serviceKey(service)].price"
                                                            @input="setPriceInput(serviceKey(service), $event.target.value, 'service')"
                                                            @blur="normalizePriceInput(serviceKey(service), 'service')"
                                                            placeholder="0.00" aria-label="Price">
                                                        <div class="bp-price-control__steppers">
                                                            <img class="bp-price-control__steppers-icon"
                                                                src="{{ asset('images/business-verification/icon-price-stepper.svg') }}"
                                                                width="11" height="27" alt="" aria-hidden="true">
                                                            <button type="button" class="bp-price-control__step bp-price-control__step--up"
                                                                @click="stepPrice(serviceKey(service), 1, 'service')"
                                                                aria-label="Increase price"></button>
                                                            <button type="button" class="bp-price-control__step bp-price-control__step--down"
                                                                @click="stepPrice(serviceKey(service), -1, 'service')"
                                                                aria-label="Decrease price"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bp-offer-field bp-offer-field--duration">
                                                    <label class="form-label">Duration</label>
                                                    <select class="form-input bp-duration-select" x-model="servicesPricing[serviceKey(service)].duration">
                                                        <option value="">Select duration</option>
                                                        <template x-for="opt in durationOptions" :key="'svc-dur-' + serviceKey(service) + '-' + opt">
                                                            <option :value="opt" x-text="opt"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="bp-offer-field">
                                                <label class="form-label">Description <span class="basics-optional">(Optional)</span></label>
                                                <textarea class="form-input basics-textarea" rows="2"
                                                    placeholder="Write a short description of the service."
                                                    x-model="servicesPricing[serviceKey(service)].description"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="bp-scroll__rail" x-show="bpScrolls.services.overflow" x-cloak aria-hidden="true">
                        <div class="bp-scroll__thumb"
                            :style="bpScrolls.services.thumbStyle"
                            @mousedown.prevent="startBpScrollDrag($event, 'services')"></div>
                    </div>
                </div>
                <div class="bp-figma-card__fade" x-show="bpScrolls.services.showFade" x-cloak aria-hidden="true"></div>
            </div>
        @endif
        @if ($showAddonsRules)
            <div class="basics-card bp-figma-card bp-figma-card--addons" data-figma-node="648:2650">
                <h2 class="basics-section-title bp-figma-card__title">Add-ons</h2>
                <p class="basics-section-muted bp-figma-card__muted">Choose from FursGo’s common add-ons or build your own.</p>
                <div class="basics-field bp-figma-card__field">
                    <label class="form-label">Add a custom add-on</label>
                    <div class="addon-picker-input-wrap">
                        <input type="text" class="form-input" placeholder="Colourful shampoo" x-model="addonInput"
                            @keydown.enter.stop.prevent="addCustomAddon()">
                        <button type="button" class="addon-picker-plus" aria-label="Add add-on" :disabled="addonAddPending"
                            @click="addCustomAddon()">
                            <span class="addon-picker-plus-icon" x-show="!addonAddPending" x-cloak>
                                <x-business-verification.plus-icon />
                            </span>
                            <span class="addon-picker-plus-spinner" x-show="addonAddPending" x-cloak aria-hidden="true">
                                <span class="groomer-plus-spinner"></span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="bp-scroll">
                    <div class="bp-scroll__viewport bp-offer-list" role="list"
                        x-ref="addonsScroll"
                        @scroll="updateBpScroll('addons')">
                        <template x-for="addon in visibleAddons()" :key="'addon-offer-' + addonKey(addon)">
                            <div class="bp-offer-row"
                                :class="{
                                    'is-selected': isAddonSelected(addon),
                                    'is-expanded': expandedAddon === addon
                                }"
                                role="listitem">
                                <button type="button" class="bp-offer-row__main" @click="expandAddon(addon)">
                                    <span class="bp-offer-row__radio" @click.stop="toggleAddon(addon)"
                                        :aria-pressed="isAddonSelected(addon).toString()"></span>
                                    <div class="bp-offer-row__copy">
                                        <p class="bp-offer-row__title" x-text="addon"></p>
                                        <p class="bp-offer-row__meta"
                                            x-show="isAddonSelected(addon) && expandedAddon !== addon && offerMetaLine(addon, 'addon')"
                                            x-text="offerMetaLine(addon, 'addon')"></p>
                                    </div>
                                    <span class="bp-offer-row__price"
                                        x-show="expandedAddon !== addon"
                                        x-text="addonPriceLabel(addon)"></span>
                                    <span class="bp-offer-row__chevron" x-show="expandedAddon === addon" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="8" viewBox="0 0 13 8" fill="none">
                                            <path d="M12.01 6.56L6.45 0.5L0.89 6.45" stroke="#3B3731" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                                <div class="bp-offer-row__collapse"
                                    :class="{ 'is-open': expandedAddon === addon }"
                                    :aria-hidden="expandedAddon === addon ? 'false' : 'true'">
                                    <div class="bp-offer-row__collapse-inner">
                                        <div class="bp-offer-row__body">
                                            <div class="bp-offer-row__fields">
                                                <div class="bp-offer-field bp-offer-field--price">
                                                    <label class="form-label">Price</label>
                                                    <div class="bp-price-control">
                                                        <span class="bp-price-control__currency" aria-hidden="true">£</span>
                                                        <input type="text" inputmode="decimal" class="bp-price-control__input"
                                                            x-model="addonPricing[addonKey(addon)].price"
                                                            @input="setPriceInput(addonKey(addon), $event.target.value, 'addon')"
                                                            @blur="normalizePriceInput(addonKey(addon), 'addon')"
                                                            placeholder="0.00" aria-label="Price">
                                                        <div class="bp-price-control__steppers">
                                                            <img class="bp-price-control__steppers-icon"
                                                                src="{{ asset('images/business-verification/icon-price-stepper.svg') }}"
                                                                width="11" height="27" alt="" aria-hidden="true">
                                                            <button type="button" class="bp-price-control__step bp-price-control__step--up"
                                                                @click="stepPrice(addonKey(addon), 1, 'addon')"
                                                                aria-label="Increase price"></button>
                                                            <button type="button" class="bp-price-control__step bp-price-control__step--down"
                                                                @click="stepPrice(addonKey(addon), -1, 'addon')"
                                                                aria-label="Decrease price"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bp-offer-field bp-offer-field--duration">
                                                    <label class="form-label">Duration</label>
                                                    <select class="form-input bp-duration-select" x-model="addonPricing[addonKey(addon)].duration">
                                                        <option value="">Select duration</option>
                                                        <template x-for="opt in durationOptions" :key="'addon-dur-' + addonKey(addon) + '-' + opt">
                                                            <option :value="opt" x-text="opt"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="bp-offer-field">
                                                <label class="form-label">Description <span class="basics-optional">(Optional)</span></label>
                                                <textarea class="form-input basics-textarea" rows="2"
                                                    placeholder="Write a short description of the add-on."
                                                    x-model="addonPricing[addonKey(addon)].description"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="bp-scroll__rail" x-show="bpScrolls.addons.overflow" x-cloak aria-hidden="true">
                        <div class="bp-scroll__thumb"
                            :style="bpScrolls.addons.thumbStyle"
                            @mousedown.prevent="startBpScrollDrag($event, 'addons')"></div>
                    </div>
                </div>
                <div class="bp-figma-card__fade" x-show="bpScrolls.addons.showFade" x-cloak aria-hidden="true"></div>
            </div>
        @endif
        @if ($showAddonsRules)
            <div class="basics-card bp-figma-card bp-figma-card--rules" data-figma-node="655:490">
                <h2 class="basics-section-title bp-figma-card__title">Rules &amp; Restrictions</h2>
                <p class="basics-section-muted bp-figma-card__muted">Set expectations for groomers and customers using your space.</p>
                <div class="basics-field bp-figma-card__field">
                    <label class="form-label">Your rules <span class="basics-optional">(Optional)</span></label>
                    <div class="addon-picker-input-wrap">
                        <input type="text" class="form-input"
                            placeholder="For each one, choose whether it's something you can do (✓) or can't take on (✗)."
                            x-model="ruleInput" @keydown.enter.stop.prevent="addCustomRule()">
                        <button type="button" class="addon-picker-plus" aria-label="Add rule" :disabled="ruleAddPending"
                            @click="addCustomRule()">
                            <span class="addon-picker-plus-icon" x-show="!ruleAddPending" x-cloak>
                                <x-business-verification.plus-icon />
                            </span>
                            <span class="addon-picker-plus-spinner" x-show="ruleAddPending" x-cloak aria-hidden="true">
                                <span class="groomer-plus-spinner"></span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="bp-scroll">
                    <div class="bp-scroll__viewport bp-rule-list" role="list"
                        x-ref="rulesScroll"
                        @scroll="updateBpScroll('rules')">
                        <template x-for="rule in visibleRules()" :key="'rule-row-' + rule">
                            <div class="bp-rule-row" role="listitem"
                                :class="{
                                    'is-can': ruleMode(rule) === 'can',
                                    'is-cant': ruleMode(rule) === 'cant'
                                }">
                                <div class="bp-rule-row__modes">
                                    <div class="bp-rule-toggle" role="group" aria-label="Can or cannot">
                                        <img class="bp-rule-toggle__icon"
                                            x-show="ruleMode(rule) === 'can'"
                                            src="{{ asset('images/business-verification/icon-rule-can.svg') }}"
                                            width="59" height="30" alt="" aria-hidden="true">
                                        <img class="bp-rule-toggle__icon"
                                            x-show="ruleMode(rule) === 'cant'"
                                            src="{{ asset('images/business-verification/icon-rule-cant.svg') }}"
                                            width="59" height="30" alt="" aria-hidden="true">
                                        <button type="button" class="bp-rule-toggle__hit bp-rule-toggle__hit--cant"
                                            @click="setRuleMode(rule, 'cant')" aria-label="Mark as cannot"
                                            :aria-pressed="(ruleMode(rule) === 'cant').toString()"></button>
                                        <button type="button" class="bp-rule-toggle__hit bp-rule-toggle__hit--can"
                                            @click="setRuleMode(rule, 'can')" aria-label="Mark as can"
                                            :aria-pressed="(ruleMode(rule) === 'can').toString()"></button>
                                    </div>
                                </div>
                                <p class="bp-rule-row__label" x-text="rule"></p>
                                <button type="button" class="bp-rule-row__remove"
                                    @click="removeRule(rule)" aria-label="Remove rule">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                        <path d="M1 1L9 9M9 1L1 9" stroke="#3B3731" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                    <div class="bp-scroll__rail" x-show="bpScrolls.rules.overflow" x-cloak aria-hidden="true">
                        <div class="bp-scroll__thumb"
                            :style="bpScrolls.rules.thumbStyle"
                            @mousedown.prevent="startBpScrollDrag($event, 'rules')"></div>
                    </div>
                </div>
                <div class="bp-figma-card__fade" x-show="bpScrolls.rules.showFade" x-cloak aria-hidden="true"></div>
            </div>
        @endif

        <div class="form-buttons basics-actions">
            <x-common.button type="button" label="← Back" width="105px" bg-color="#FFFFFF" text-color="#3B3731"
                border="1px solid rgba(59, 55, 49, 0.10)" :shadow="false" wire:click="goBack" />
            <x-common.button type="button" label="Continue →" width="125px" bg-color="#FFC97A" text-color="#FFFFFF"
                loading-target="submitGroomerBusinessProfile" x-bind:disabled="!canContinue || submitting"
                x-bind:class="{ 'common-btn--disabled': !canContinue || submitting }" x-bind:style="{
                    width: '125px',
                    height: '48px',
                    border: 'none',
                    borderRadius: '96px',
                    backgroundColor: (canContinue && !submitting) ? '#FFC97A' : '#e5e7eb',
                    color: (canContinue && !submitting) ? '#FFFFFF' : '#9ca3af',
                    boxShadow: (canContinue && !submitting) ? '0 5px 8px 0 rgba(0, 0, 0, 0.10)' : 'none',
                }" @click="submitForm()" />
        </div>
    </form>
</div>
<style>
    .services-card>.services-header {
        border-radius: 10px 10px 0 0;
        border: 1px solid #E2E2E2;
        background: #F8F8F8;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .services-header>p {
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .services-header>span {
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .services-header>span>span {
        color: #9D9B98;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .services-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 25px;
        border: 1px solid #E2E2E2;
    }

    .services-list:last-child {
        border-radius: 0 0 10px 10px;
        border: 1px solid #E2E2E2;
        background: #FFF;
    }

    .service-item {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: stretch;
        position: relative;
        padding: 20px 0;
        gap: 0;
    }

    .service-item-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        gap: 1rem;
    }

    .service-item-name {
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        margin: 0;
    }

    .service-price-control {
        width: 85px;
        height: 48px;
        border-radius: 10px;
        border: 1px solid #D4D4D4;
        background: #FFF;
        position: relative;
        padding: 0;
        box-sizing: border-box;
        transition: border-color 0.15s ease;
        flex-shrink: 0;
    }

    .service-price-currency {
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
    }

    .service-price-input {
        width: 2.25rem;
        border: none;
        outline: none;
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        position: absolute;
        left: 28px;
        top: 50%;
        transform: translateY(-50%);
        padding: 0;
        background: transparent;
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .service-price-input::-webkit-outer-spin-button,
    .service-price-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .service-price-steppers {
        width: 11px;
        height: 27px;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }

    .service-price-steppers__icon {
        display: block;
        width: 11px;
        height: 27px;
        pointer-events: none;
    }

    .service-stepper-btn {
        position: absolute;
        left: 0;
        width: 11px;
        height: 13px;
        border: none;
        background: transparent;
        padding: 0;
        margin: 0;
        cursor: pointer;
    }

    .service-stepper-btn--up {
        top: 0;
    }

    .service-stepper-btn--down {
        bottom: 0;
    }

    .service-item-description {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: stretch;
        width: 100%;
    }

    .service-item-description>p {
        margin: 10px 0 10px;
        color: #9D9B98;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .service-item-description-input-wrap {
        position: relative;
        display: block;
        width: 100%;
        max-width: none;
    }

    .service-item-description-input-wrap>input {
        padding: 0 3.25rem 0 10px;
        width: 100%;
        max-width: none;
        height: 48px;
        border-radius: 10px;
        border: 1px solid #D4D4D4;
        background: #FFF;
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-weight: 400;
        transition: border-color 0.15s ease;
        box-sizing: border-box;
    }

    .service-item-description-input-wrap>input::placeholder {
        color: #9D9B98;
    }

    .business-basics-wrap .service-item-description-input-wrap>input:focus {
        outline: none;
        border-color: #D4D4D4;
    }

    .business-basics-wrap .service-price-control:focus-within {
        border-color: #D4D4D4;
    }

    .service-description-plus {
        position: absolute;
        top: 60%;
        right: 2px;
        transform: translateY(-50%);
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: transparent;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        padding: 0;
        z-index: 1;
    }

    .service-description-plus .groomer-plus-icon-svg,
    .service-description-plus img {
        width: 44px;
        height: 44px;
        display: block;
    }

    .service-item-description-text {
        color: #9D9B98;
        font-family: Lato;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        max-width: 360px;
        text-align: left;
        margin: 0;
        flex: 1;
        min-width: 0;
    }

    .service-item-saved {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        width: 100%;
        gap: 1rem;
        margin-top: 4px;
    }

    .service-item-saved .service-item-edit-btn {
        flex-shrink: 0;
        width: 85px;
        text-align: center;
        margin-top: 10px;
    }

    .business-basics-wrap .addon-picker-card .basics-pet-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin: 0.75rem 0 1rem;
    }

    .basics-pet-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-height: 48px;
        padding: 0 1rem;
        border: 1px solid #F0F0F0;
        border-radius: 10px;
        background: #fff;
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-weight: 400;
    }

    .basics-pet-tag__remove {
        border: none;
        background: transparent;
        color: #9D9B98;
        cursor: pointer;
        line-height: 0;
        padding: 0;
    }

    .addon-picker-card {
        padding-top: 1.25rem;
        padding-bottom: 1.25rem;
    }

    .addon-picker-card .addon-pricing-card {
        margin-top: 1.25rem;
    }

    .addon-picker-card>.basics-field>.form-label>span {
        line-height: 20px;
    }

    .addon-picker-input-wrap {
        position: relative;
        display: block;
    }

    .addon-picker-input-wrap .form-input,
    .business-basics-wrap .addon-picker-input-wrap .form-input {
        width: 100%;
        padding-right: 3.25rem;
    }

    .groomer-other-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin: 0.75rem 0 0.25rem;
    }

    .groomer-other-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #9D9B98;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
    }

    .groomer-other-tag__label {
        max-width: 12rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .groomer-other-tag__remove {
        border: none;
        background: transparent;
        color: #9D9B98;
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        padding: 0;
    }

    .groomer-other-tag__remove:hover {
        color: #3B3731;
    }

    .groomer-other-input-block {
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        overflow: hidden;
    }

    .groomer-other-input-block[x-cloak] {
        display: none !important;
    }

    .groomer-other-anim {
        transition:
            opacity 0.3s ease,
            transform 0.3s ease,
            max-height 0.3s ease,
            margin 0.3s ease;
        will-change: opacity, transform, max-height;
    }

    .groomer-other-anim-start {
        opacity: 0;
        transform: translateY(-0.4rem);
        max-height: 0;
        margin-top: 0;
        margin-bottom: 0;
    }

    .groomer-other-anim-end {
        opacity: 1;
        transform: translateY(0);
        max-height: 10rem;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }

    .groomer-other-input-wrap {
        position: relative;
        display: block;
        gap: 0;
    }

    .groomer-other-input-wrap .form-input {
        width: 100%;
        padding-right: 3.25rem;
        margin-top: 0.9rem;
    }

    .addon-picker-plus {
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: transparent;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        padding: 0;
        position: absolute;
        top: 60%;
        right: 0.15rem;
        transform: translateY(-50%);
        z-index: 1;
    }

    .addon-picker-plus.groomer-other-plus {
        position: absolute;
        top: 50%;
        right: 0.35rem;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        margin: 0;
        z-index: 1;
        margin-top: 10px
    }

    .addon-picker-plus.groomer-other-plus svg,
    .addon-picker-plus.groomer-other-plus img {
        width: 44px;
        height: 44px;
        display: block;
    }

    .addon-picker-plus:disabled {
        cursor: not-allowed;
    }

    .addon-picker-plus-icon,
    .addon-picker-plus-spinner {
        position: absolute;
        inset: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
    }

    .addon-picker-plus-icon .groomer-plus-icon-svg,
    .addon-picker-plus-icon svg,
    .addon-picker-plus-icon img {
        width: 44px;
        height: 44px;
        display: block;
    }

    .addon-picker-plus-spinner {
        border-radius: 50%;
    }

    .groomer-plus-spinner {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #C9DDA0;
        box-shadow: 0 5px 8px rgba(0, 0, 0, 0.1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .groomer-plus-spinner::after {
        content: "";
        width: 12px;
        height: 12px;
        border: 2px solid rgba(255, 255, 255, 0.45);
        border-top-color: #fff;
        border-radius: 50%;
        animation: groomer-plus-spin 0.8s linear infinite;
    }

    .addon-picker-plus .hidden {
        display: none !important;
    }

    .addon-picker-plus-icon[x-cloak],
    .addon-picker-plus-spinner[x-cloak] {
        display: none !important;
    }

    @keyframes groomer-plus-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .addon-picker-label {
        margin: 1rem 0 0.8rem;
        color: #3B3731;
        font-family: Lato;
        font-size: 16px;
        font-weight: 600;
    }

    .addon-checkbox-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .addon-checkbox-list-custom {
        margin-top: 0.9rem;
    }

    .addon-checkbox-item {
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        color: #9D9B98;
        font-family: Lato;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
        cursor: pointer;
        user-select: none;
        -webkit-user-select: none;
    }

    .addon-checkbox-item input[type="checkbox"] {
        appearance: none;
        width: 26px;
        height: 26px;
        margin: 0;
        border-radius: 999px;
        border: 1px solid #D4D4D4;
        background: #FFF;
        position: relative;
    }

    .addon-checkbox-item.is-selected input[type="checkbox"] {
        border-color: #FFD88C;
    }

    .addon-checkbox-item.is-selected input[type="checkbox"]::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 16px;
        height: 16px;
        border-radius: 999px;
        transform: translate(-50%, -50%);
        background: #FFD88C;
    }

    .addon-checkbox-item span {
        color: inherit;
        font-size: 16px;
        line-height: normal;
    }

    .groomer-chip-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.9rem;
    }

    .groomer-chip-list-fursgo {
        margin-top: 0;
    }

    .groomer-service-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 96px;
        border: 1px solid #E2E2E2;
        background: #FFF;
        min-height: 48px;
        padding: 0.45rem 1.1rem;
        cursor: pointer;
        user-select: none;
    }

    .groomer-service-chip input {
        display: none;
    }

    .groomer-service-chip span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #D4D4D4;
        text-align: center;
        font-family: Lato;
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        white-space: nowrap;
    }

    .groomer-service-chip.is-selected {
        background: #FFC97A;
        border-color: #FFC97A;
    }

    .groomer-service-chip.is-selected span {
        color: #FDFCF8;
    }

    .groomer-service-chip.is-selected span::before {
        content: "";
        display: inline-block;
        width: 14px;
        height: 10px;
        background-color: #FDFCF8;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='10' viewBox='0 0 14 10' fill='none'%3E%3Cpath d='M13.6793 0.289386C13.5867 0.197689 13.4765 0.124907 13.3551 0.0752394C13.2337 0.0255714 13.1035 0 12.972 0C12.8405 0 12.7103 0.0255714 12.5889 0.0752394C12.4675 0.124907 12.3574 0.197689 12.2647 0.289386L4.84329 7.58766L1.72529 4.51573C1.62913 4.42451 1.51563 4.35279 1.39125 4.30465C1.26688 4.25652 1.13406 4.23291 1.0004 4.23518C0.86673 4.23745 0.734828 4.26555 0.612221 4.31789C0.489614 4.37022 0.378704 4.44576 0.285823 4.54019C0.192942 4.63462 0.119909 4.74609 0.0708932 4.86824C0.0218778 4.99039 -0.00216024 5.12082 0.000152332 5.25209C0.0024649 5.38336 0.0310826 5.5129 0.0843711 5.63331C0.13766 5.75372 0.214575 5.86265 0.310727 5.95386L4.13601 9.71062C4.22862 9.80231 4.3388 9.87509 4.46019 9.92476C4.58158 9.97443 4.71179 10 4.84329 10C4.9748 10 5.105 9.97443 5.22639 9.92476C5.34779 9.87509 5.45796 9.80231 5.55057 9.71062L13.6793 1.72752C13.7804 1.63591 13.8611 1.52472 13.9163 1.40096C13.9715 1.2772 14 1.14356 14 1.00845C14 0.873344 13.9715 0.7397 13.9163 0.615943C13.8611 0.492186 13.7804 0.380998 13.6793 0.289386Z' fill='black'/%3E%3C/svg%3E");
        mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='10' viewBox='0 0 14 10' fill='none'%3E%3Cpath d='M13.6793 0.289386C13.5867 0.197689 13.4765 0.124907 13.3551 0.0752394C13.2337 0.0255714 13.1035 0 12.972 0C12.8405 0 12.7103 0.0255714 12.5889 0.0752394C12.4675 0.124907 12.3574 0.197689 12.2647 0.289386L4.84329 7.58766L1.72529 4.51573C1.62913 4.42451 1.51563 4.35279 1.39125 4.30465C1.26688 4.25652 1.13406 4.23291 1.0004 4.23518C0.86673 4.23745 0.734828 4.26555 0.612221 4.31789C0.489614 4.37022 0.378704 4.44576 0.285823 4.54019C0.192942 4.63462 0.119909 4.74609 0.0708932 4.86824C0.0218778 4.99039 -0.00216024 5.12082 0.000152332 5.25209C0.0024649 5.38336 0.0310826 5.5129 0.0843711 5.63331C0.13766 5.75372 0.214575 5.86265 0.310727 5.95386L4.13601 9.71062C4.22862 9.80231 4.3388 9.87509 4.46019 9.92476C4.58158 9.97443 4.71179 10 4.84329 10C4.9748 10 5.105 9.97443 5.22639 9.92476C5.34779 9.87509 5.45796 9.80231 5.55057 9.71062L13.6793 1.72752C13.7804 1.63591 13.8611 1.52472 13.9163 1.40096C13.9715 1.2772 14 1.14356 14 1.00845C14 0.873344 13.9715 0.7397 13.9163 0.615943C13.8611 0.492186 13.7804 0.380998 13.6793 0.289386Z' fill='black'/%3E%3C/svg%3E");
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-size: 14px 10px;
        mask-size: 14px 10px;
        -webkit-mask-position: center;
        mask-position: center;
    }

    .services-list--single {
        gap: 0;
        border-radius: 0 0 10px 10px;
        background: #FFF;
    }

    .services-list--single .service-item {
        width: 100%;
        align-items: stretch;
        position: relative;
    }

    .services-list--single .service-item:not(:last-child) {
        padding-bottom: 20px;
        margin-bottom: 0;
    }

    .services-list--single .service-item:not(:last-child)::after {
        content: "";
        position: absolute;
        left: -25px;
        right: -25px;
        bottom: 0;
        border-bottom: 1px solid #E2E2E2;
    }

    .service-item-edit-btn {
        border: none;
        background: transparent;
        padding: 0;
        margin: 0;
        cursor: pointer;
        color: #9D9B98;
        font-family: Lato;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        text-decoration-line: underline;
        text-decoration-style: solid;
        text-decoration-skip-ink: auto;
        text-decoration-thickness: auto;
        text-underline-offset: auto;
        text-underline-position: from-font;
    }

    /* Figma 655:182 Services 825×780 · 648:2650 Add-ons 825×707 · 655:490 Rules 825×396 */
    .bp-figma-card {
        position: relative;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        width: 100%;
        height: min(780px, calc(100vh - 200px));
        max-height: min(780px, calc(100vh - 200px));
        padding: 20px;
        overflow: hidden;
        border: 1px solid #d4d4d4;
        border-radius: 10px;
        background: #fff;
    }

    .bp-figma-card--addons {
        height: min(707px, calc(100vh - 180px));
        max-height: min(707px, calc(100vh - 180px));
    }

    .bp-figma-card--rules {
        height: min(396px, calc(50vh - 40px));
        max-height: min(396px, calc(50vh - 40px));
    }

    .bp-figma-card--compact {
        height: min(396px, calc(50vh - 40px));
        max-height: min(396px, calc(50vh - 40px));
    }

    .bp-figma-card__title {
        flex: 0 0 auto;
        margin: 0;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 18px;
        font-weight: 600;
        line-height: normal;
    }

    .bp-figma-card__muted {
        flex: 0 0 auto;
        margin: 0;
        color: #9D9B98;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: 21px;
    }

    .bp-figma-card__field,
    .bp-figma-card>.basics-field {
        flex: 0 0 auto;
        margin-top: 20px;
    }

    .bp-figma-card__fade {
        position: absolute;
        left: 20px;
        right: 28px;
        bottom: 0;
        height: 33px;
        pointer-events: none;
        z-index: 3;
        border-radius: 0 0 10px 10px;
        background: linear-gradient(to bottom,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.72) 40%,
                #ffffff 100%);
    }

    .bp-scroll {
        position: relative;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        margin-top: 20px;
    }

    .bp-scroll__viewport.bp-offer-list,
    .bp-scroll__viewport.bp-rule-list,
    .bp-offer-list,
    .bp-rule-list {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        flex: 1 1 auto;
        align-self: stretch;
        min-height: 0;
        height: 100%;
        max-height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        margin-top: 0;
        padding: 0 12px 8px 0;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .bp-scroll__viewport.bp-offer-list::-webkit-scrollbar,
    .bp-scroll__viewport.bp-rule-list::-webkit-scrollbar,
    .bp-offer-list::-webkit-scrollbar,
    .bp-rule-list::-webkit-scrollbar {
        width: 0;
        height: 0;
        display: none;
    }

    .bp-scroll__rail {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 4px;
        pointer-events: none;
        z-index: 4;
    }

    .bp-scroll__thumb {
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        min-height: 37px;
        border-radius: 100px;
        background: #ffc97a;
        pointer-events: auto;
        cursor: grab;
        touch-action: none;
    }

    .bp-scroll__thumb:active {
        cursor: grabbing;
    }

    .bp-duration-select {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='8' viewBox='0 0 13 8' fill='none'%3E%3Cpath d='M0.89 1.44L6.45 7.5L12.01 1.55' stroke='%233B3731' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 13px 8px;
        padding-right: 40px !important;
    }

    .bp-offer-row {
        flex: 0 0 auto;
        flex-shrink: 0;
        width: 100%;
        border: 1px solid #eae8e5;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
        box-sizing: border-box;
    }

    .bp-offer-row.is-selected {
        border-color: #ffc97a;
        background: #f8f8f8;
    }

    .bp-offer-row.is-selected.is-expanded {
        border-color: #ffc97a;
        background: #f8f8f8;
    }

    .bp-offer-row__main {
        display: flex;
        align-items: center;
        gap: 20px;
        width: 100%;
        min-height: 64px;
        padding: 12px 20px;
        border: 0;
        background: transparent;
        text-align: left;
        cursor: pointer;
    }

    .bp-offer-row.is-selected:not(.is-expanded) .bp-offer-row__main {
        min-height: 70px;
        padding-top: 16px;
        padding-bottom: 16px;
    }

    .bp-offer-row.is-expanded .bp-offer-row__main {
        min-height: 24px;
        padding: 20px 20px 0;
    }

    .bp-offer-row__radio {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        border-radius: 100px;
        border: 1px solid #eae8e5;
        background: #fff;
        box-sizing: border-box;
        position: relative;
    }

    .bp-offer-row.is-selected .bp-offer-row__radio {
        border-color: #ffd88c;
    }

    .bp-offer-row.is-selected .bp-offer-row__radio::after {
        content: "";
        position: absolute;
        inset: 4px;
        border-radius: 100px;
        background: #ffd88c;
    }

    .bp-offer-row__copy {
        min-width: 0;
        flex: 1;
    }

    .bp-offer-row__title,
    .bp-offer-row__meta {
        margin: 0;
        font-family: Lato, sans-serif;
        line-height: normal;
        overflow-wrap: normal;
        word-break: normal;
    }

    .bp-offer-row__title {
        color: #3B3731;
        font-size: 16px;
        font-weight: 600;
    }

    .bp-offer-row:not(.is-selected) .bp-offer-row__title {
        font-weight: 400;
    }

    .bp-offer-row__meta {
        color: #9D9B98;
        font-size: 16px;
        font-weight: 400;
    }

    .bp-offer-row__price {
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 18px;
        font-weight: 600;
        flex-shrink: 0;
        min-width: 2ch;
        text-align: right;
    }

    .bp-offer-row.is-expanded .bp-offer-row__price {
        display: none;
    }

    .bp-offer-row__chevron {
        display: inline-flex;
        line-height: 0;
        flex-shrink: 0;
    }

    .bp-offer-row__collapse {
        display: grid;
        grid-template-rows: 0fr;
        opacity: 0;
        transition: grid-template-rows 280ms ease, opacity 200ms ease;
    }

    .bp-offer-row__collapse.is-open {
        grid-template-rows: 1fr;
        opacity: 1;
    }

    .bp-offer-row__collapse-inner {
        overflow: hidden;
        min-height: 0;
        visibility: hidden;
        pointer-events: none;
        transition: visibility 0ms linear 200ms;
    }

    .bp-offer-row__collapse.is-open .bp-offer-row__collapse-inner {
        visibility: visible;
        pointer-events: auto;
        transition-delay: 0ms;
    }

    .bp-offer-row__body {
        padding: 20px 20px 20px 64px;
        box-sizing: border-box;
    }

    .bp-offer-row__fields {
        display: grid;
        grid-template-columns: 174px 295px;
        gap: 20px;
        margin-bottom: 20px;
        align-items: start;
    }

    .bp-offer-field--price {
        max-width: 174px;
    }

    .bp-offer-field--duration {
        max-width: 295px;
    }

    .bp-price-control {
        position: relative;
        width: 174px;
        max-width: 100%;
        height: 48px;
        border: 1px solid #d4d4d4;
        border-radius: 10px;
        background: #fff;
        box-sizing: border-box;
    }

    .bp-price-control__currency {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
        pointer-events: none;
    }

    .bp-price-control__input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: none;
        background: transparent;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
        padding: 0 36px 0 28px;
        box-sizing: border-box;
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .bp-price-control__input::-webkit-outer-spin-button,
    .bp-price-control__input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .bp-price-control__steppers {
        position: absolute;
        top: 50%;
        right: 12px;
        width: 13px;
        height: 27px;
        transform: translateY(-50%);
        z-index: 2;
    }

    .bp-price-control__steppers-icon {
        display: block;
        width: 11px;
        height: 27px;
        pointer-events: none;
    }

    .bp-price-control__step {
        position: absolute;
        left: -4px;
        width: 21px;
        height: 13px;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .bp-price-control__step--up {
        top: 0;
    }

    .bp-price-control__step--down {
        bottom: 0;
    }

    .business-basics-form .bp-offer-field textarea.form-input.basics-textarea,
    .business-basics-form .bp-offer-row__body textarea.form-input {
        min-height: 68px;
        height: 68px;
        max-height: 68px;
        padding: 15px;
        resize: none;
        overflow: hidden;
        box-sizing: border-box;
    }

    .bp-offer-row.is-expanded .bp-offer-row__title {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (max-width: 700px) {
        .bp-offer-row__fields {
            grid-template-columns: 1fr;
        }

        .bp-offer-row__body {
            padding-left: 16px;
        }

        .bp-price-control {
            width: 100%;
        }

        .bp-figma-card {
            height: min(640px, calc(100vh - 160px));
            max-height: min(640px, calc(100vh - 160px));
            padding: 16px;
        }

        .bp-figma-card--addons {
            height: min(580px, calc(100vh - 140px));
            max-height: min(580px, calc(100vh - 140px));
        }

        .bp-figma-card--rules,
        .bp-figma-card--compact {
            height: min(340px, calc(50vh - 40px));
            max-height: min(340px, calc(50vh - 40px));
        }

        .bp-figma-card__fade {
            left: 16px;
            right: 24px;
        }
    }

    .bp-offer-field .form-label {
        display: block;
        margin: 0 0 10px;
        height: 12px;
        overflow: hidden;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 600;
        line-height: 12px;
        white-space: nowrap;
    }

    .bp-offer-field .form-label .basics-optional {
        color: #9D9B98;
        font-weight: 400;
    }

    .bp-rule-row {
        display: flex;
        align-items: center;
        gap: 20px;
        flex: 0 0 auto;
        flex-shrink: 0;
        width: 100%;
        min-height: 64px;
        height: 64px;
        padding: 0 16px;
        border-radius: 10px;
        border: 1px solid #EAE8E5;
        background: #fff;
        box-sizing: border-box;
    }

    .bp-rule-row.is-can {
        border-color: #E8F0D8;
        background: #F6F9F0;
    }

    .bp-rule-row.is-cant {
        border-color: #FDD5D5;
        background: #FDEFEF;
    }

    .bp-rule-row__modes {
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
    }

    .bp-rule-toggle {
        position: relative;
        width: 59px;
        height: 30px;
        flex-shrink: 0;
    }

    .bp-rule-toggle__icon {
        display: block;
        width: 59px;
        height: 30px;
        pointer-events: none;
    }

    .bp-rule-toggle__hit {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 50%;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .bp-rule-toggle__hit--cant {
        left: 0;
    }

    .bp-rule-toggle__hit--can {
        right: 0;
    }

    .bp-rule-row__select {
        display: inline-flex;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .bp-rule-row__label {
        margin: 0;
        flex: 1;
        min-width: 0;
        color: #3B3731;
        font-family: Lato, sans-serif;
        font-size: 16px;
        font-weight: 400;
        line-height: normal;
        overflow-wrap: normal;
        word-break: normal;
    }

    .bp-rule-row__remove {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }
</style>
