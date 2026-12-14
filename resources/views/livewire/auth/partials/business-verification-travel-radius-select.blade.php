@php
    $travelRadiusOptions = ['Up to 5 miles', 'Up to 10 miles', 'Up to 15 miles', 'Up to 20 miles', 'Up to 30 miles', 'Up to 50 miles'];
@endphp
<div class="vq-select-wrap"
    x-data="{
        open: false,
        value: @entangle('freelance_travel_radius').live,
        options: @js($travelRadiusOptions),
        toggle() { this.open = !this.open; },
        choose(option) {
            this.value = option;
            this.open = false;
        },
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false">
    <button type="button" class="vq-select" :class="{ 'is-open': open }"
        @click="toggle()"
        aria-haspopup="listbox"
        :aria-expanded="open.toString()"
        aria-labelledby="travel-radius-label">
        <span class="vq-select__value" x-text="value"></span>
        <span class="vq-select__chevron" aria-hidden="true">
            {!! file_get_contents(public_path('images/business-verification/icon-select-chevron.svg')) !!}
        </span>
    </button>
    <ul class="vq-select__menu" x-show="open" x-cloak role="listbox"
        aria-labelledby="travel-radius-label"
        x-transition:enter="vq-select-menu-enter"
        x-transition:enter-start="vq-select-menu-enter-from"
        x-transition:enter-end="vq-select-menu-enter-to"
        x-transition:leave="vq-select-menu-leave"
        x-transition:leave-start="vq-select-menu-leave-from"
        x-transition:leave-end="vq-select-menu-leave-to">
        <template x-for="option in options" :key="option">
            <li role="option"
                class="vq-select__option"
                :class="{ 'is-selected': value === option }"
                :aria-selected="(value === option).toString()"
                @click="choose(option)"
                x-text="option"></li>
        </template>
    </ul>
</div>
