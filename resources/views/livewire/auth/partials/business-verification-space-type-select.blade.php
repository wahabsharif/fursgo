@php
    $spaceTypeOptions = ['Private Rooms', 'Salon', 'Mobile Station', 'Garden / Shed', 'Other'];
@endphp
<div class="vq-select-wrap"
    x-data="{
        open: false,
        selected: @entangle('business_space_types').live,
        options: @js($spaceTypeOptions),
        toggle() { this.open = !this.open; },
        isSelected(option) {
            return Array.isArray(this.selected) && this.selected.includes(option);
        },
        summary() {
            if (!Array.isArray(this.selected) || this.selected.length === 0) {
                return 'Select space types';
            }
            return this.selected.join(', ');
        },
        choose(option) {
            const current = Array.isArray(this.selected) ? [...this.selected] : [];
            const index = current.indexOf(option);
            if (index >= 0) {
                current.splice(index, 1);
            } else {
                current.push(option);
            }
            this.selected = this.options.filter((item) => current.includes(item));
        },
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false">
    <button type="button" class="vq-select vq-select--multi" :class="{ 'is-open': open }"
        @click="toggle()" aria-haspopup="listbox" :aria-expanded="open.toString()"
        aria-labelledby="space-type-label">
        <span class="vq-select__value" x-text="summary()"
            :class="{ 'is-placeholder': !Array.isArray(selected) || selected.length === 0 }"></span>
        <span class="vq-select__chevron" aria-hidden="true">
            {!! file_get_contents(public_path('images/business-verification/icon-select-chevron.svg')) !!}
        </span>
    </button>
    <ul class="vq-select__menu vq-select__menu--checks" x-show="open" x-cloak role="listbox"
        aria-labelledby="space-type-label" aria-multiselectable="true"
        x-transition:enter="vq-select-menu-enter"
        x-transition:enter-start="vq-select-menu-enter-from"
        x-transition:enter-end="vq-select-menu-enter-to"
        x-transition:leave="vq-select-menu-leave"
        x-transition:leave-start="vq-select-menu-leave-from"
        x-transition:leave-end="vq-select-menu-leave-to">
        <template x-for="option in options" :key="option">
            <li role="option" class="vq-select__option vq-select__option--check"
                :class="{ 'is-selected': isSelected(option) }"
                :aria-selected="isSelected(option).toString()" @click.stop="choose(option)">
                <span class="vq-select__check" aria-hidden="true"></span>
                <span x-text="option"></span>
            </li>
        </template>
    </ul>
</div>
