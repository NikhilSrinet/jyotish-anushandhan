<svg class="wheel" viewBox="-270 -270 540 540" fill="none" stroke="currentColor" aria-hidden="true">
    <defs>
        <radialGradient id="glow">
            <stop stop-color="#ffd588" stop-opacity=".32"/>
            <stop offset="1" stop-color="#75b9a9" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="sun" x2=".8" y2="1">
            <stop stop-color="#fff0bc"/><stop offset="1" stop-color="#da923b"/>
        </linearGradient>
        <path id="spark" d="M0 -12Q1 0 9 0Q0 1 0 12Q-1 0 -9 0Q0 -1 0 -12" fill="currentColor" stroke="none"/>
    </defs>
    <circle r="265" fill="url(#glow)" stroke="none"/>
    <?php foreach ([244,226,221,208,151,146,115,60,54] as $radius): ?>
        <circle r="<?= $radius ?>" opacity="<?= $radius === 244 ? '.34' : '.82' ?>"/>
    <?php endforeach ?>
    <circle r="215" stroke-width="8" stroke-dasharray="1 4.002"/>
    <circle r="137" stroke-width="3" stroke-dasharray="2 10.3"/>
    <?php foreach (['♈','♉','♊','♋','♌','♍','♎','♏','♐','♑','♒','♓'] as $i => $symbol): ?>
        <g transform="rotate(<?= $i*30 ?>)">
            <use href="#spark" y="-244"/>
            <path transform="rotate(15)" d="M0 -151V-208M-4 -217L0 -225L4 -217L0 -209Z"/>
            <text y="-166" text-anchor="middle" font-family="Segoe UI Symbol, sans-serif" font-size="37" stroke="none" fill="currentColor"><?= $symbol ?>&#xfe0e;</text>
            <path d="M-34 -126Q0 -73 34 -126L-93 -93Z" opacity=".38"/>
            <path d="M-7 -60L0 -128L7 -60L0 -77Z" fill="url(#sun)"/>
            <path transform="rotate(15)" d="M-6 -60Q-12 -75 0 -87Q8 -96 0 -107Q18 -96 7 -80Q0 -73 6 -60" fill="url(#sun)"/>
        </g>
    <?php endforeach ?>
    <circle r="48" fill="url(#sun)"/>
    <g stroke="#684317" stroke-width="1.8" stroke-linecap="round">
        <path d="M-33 -11Q-21 -20 -7 -10M7 -10Q21 -20 33 -11M-31 -5Q-21 5 -10 -4M10 -4Q21 5 31 -5M0 -7L-4 8Q0 11 4 8M-12 18Q0 26 12 18M-4 25H4"/>
        <path d="M0 -32L3 -25L0 -18L-3 -25Z" fill="#91431e"/>
    </g>
</svg>