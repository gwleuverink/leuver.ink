<!-- __COMPONENT__ callouts.grand-crank-auto-banner -->

<div
    x-transition
    x-data="{ shown: false }"
    x-intersect.once="shown = true"
    :class="shown ? 'opacity-100' : 'opacity-0'"
    role="banner"
    {{ $attributes->class('
        transition-opacity duration-200 ease-in delay-100
        p-6 my-10 space-y-4 select-none rounded-2xl bg-black dark:ring-1 dark:ring-white/10
    ') }}
>
    {{--
        The Playdate launcher card, shown at twice its size
        so every pixel of the 1-bit art lands on the grid.
        Smaller screens scale it without smoothing.
    --}}
    <img
        class="block w-[700px] max-w-full rounded-md [image-rendering:pixelated]"
        src="/assets/images/grand-crank-auto-card.png"
        alt="The Grand Crank Auto launcher card: a stag by the lake, with the city burning"
        width="350"
        height="155"
    >

    <h3 class="text-xl font-semibold text-white sr-only">Grand Crank Auto</h3>

    <div class="text-white">
        A 1-bit, top-down open world, crank-powered crime sandbox. Coming soon to Playdate.
    </div>

    <div>
        <a href="https://trailheadlabs.co/grand-crank-auto" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-black bg-[#ffc500] border border-transparent rounded-md shadow-sm hover:bg-[#ffd23f] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-black focus:ring-[#ffc500]">
            <svg class="w-3 h-3" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true">
                <path d="M2 1v12l11-6z" />
            </svg>
            Watch the trailer
        </a>
    </div>

</div>
<!-- __ENDCOMPONENT__ callouts.grand-crank-auto-banner -->
