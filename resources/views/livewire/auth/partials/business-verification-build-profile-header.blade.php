@php
    $bpStep = (int) ($step ?? 1);
    $bpTotal = (int) ($total ?? 6);
    $bpStep = max(1, min($bpTotal, $bpStep));
    $bpLabel = (string) ($label ?? 'Profile');
@endphp
<div class="bp-header">
    <div class="bp-progress" aria-hidden="true">
        @for ($i = 1; $i <= $bpTotal; $i++)
            <span @class([
                'bp-progress__bar',
                'bp-progress__bar--done' => $i < $bpStep,
                'bp-progress__bar--current' => $i === $bpStep,
            ])></span>
        @endfor
    </div>
    <p class="bp-progress__label">Step {{ $bpStep }} of {{ $bpTotal }} · {{ $bpLabel }}</p>
    <h1 class="bp-title">Create your public profile</h1>
    <p class="bp-subtitle">Fill in the following details to build your customer-facing profile.</p>
</div>
