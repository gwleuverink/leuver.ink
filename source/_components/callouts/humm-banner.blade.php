<!-- __COMPONENT__ callouts.humm-banner -->

<div
    x-transition
    x-data="{ shown: false }"
    x-intersect.once="shown = true"
    :class="shown ? 'opacity-100' : 'opacity-0'"
    role="banner"
    {{ $attributes->class('
        transition-opacity duration-200 ease-in delay-100
        flex flex-col sm:flex-row p-6 my-10 space-x-6 select-none rounded-2xl bg-gradient-to-b from-[#1d1745] to-[#0b0918]
    ') }}
>

    <div class="flex justify-center flex-shrink-0 mb-6 sm:mb-0">
        <img class="h-28 rounded-[22%] ring-1 ring-white/10 drop-shadow-xl" src="/assets/images/humm-logo.png" alt="Humm logo">
    </div>

    <div>
        <h3 class="text-xl font-semibold text-white">Humm</h3>

        <div class="text-white">
            A soundscape mixed fresh every session, layered over binaural programs built on brainwave research. One dial for meditation, focus, sleep, wake and dream.
        </div>

        {{--
            Store badges as hummtuned.app draws them, with its
            cream and muted colours written out as hex values.
            The website link wears the same shell to match.
        --}}
        <div class="flex flex-wrap items-stretch gap-3 mt-4">
            <a href="https://apps.apple.com/app/humm-binaural-soundscapes/id6792765834" target="_blank" class="inline-flex items-center gap-2.5 rounded-xl border border-white/[0.12] bg-white/[0.03] px-4 py-2.5 transition hover:border-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b7cf0]">
                <svg viewBox="0 0 384 512" class="w-6 h-6 fill-[#efe7d8]/90" aria-hidden="true"><path d="M318.7 268c-.3-37 16.4-65 50.1-85-18.8-27-47.2-42-84.7-45-35.5-3-74 21-88 21-14.7 0-49-20-76-20-56 1-115 44-115 132 0 26 5 53 15 81 13 37 60 128 109 126 25-1 43-18 76-18 32 0 48 18 76 18 49-1 92-83 105-120-67-32-63-93-63-96zM255 90c25-30 22-58 21-68-21 1-46 14-60 30-16 18-25 40-23 65 23 2 44-10 62-27z"/></svg>
                <span class="leading-tight text-left">
                    <span class="block text-[10px] uppercase tracking-wide text-[#8b84b0]">Download on the</span>
                    <span class="block text-sm font-semibold text-[#efe7d8]">App Store</span>
                </span>
            </a>

            <a href="https://play.google.com/store/apps/details?id=co.trailheadlabs.humm" target="_blank" class="inline-flex items-center gap-2.5 rounded-xl border border-white/[0.12] bg-white/[0.03] px-4 py-2.5 transition hover:border-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b7cf0]">
                <svg viewBox="0 0 512 512" class="w-6 h-6" aria-hidden="true"><path fill="#00d2ff" d="M48 59v394c0 8 4 14 10 17l229-214L58 42c-6 3-10 9-10 17z"/><path fill="#00e676" d="M58 42l229 214 63-59L86 28c-11-6-22-2-28 14z"/><path fill="#ffea00" d="M350 197l71 39c17 10 17 33 0 43l-71 39-66-80z"/><path fill="#ff3d00" d="M58 470l229-214 63 59L86 484c-11 6-22 2-28-14z"/></svg>
                <span class="leading-tight text-left">
                    <span class="block text-[10px] uppercase tracking-wide text-[#8b84b0]">Get it on</span>
                    <span class="block text-sm font-semibold text-[#efe7d8]">Google Play</span>
                </span>
            </a>

            <a href="https://hummtuned.app" target="_blank" class="inline-flex items-center rounded-xl border border-white/[0.12] bg-white/[0.03] px-4 py-2.5 text-sm font-semibold text-[#efe7d8] transition hover:border-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b7cf0]">
                Website
            </a>
        </div>
    </div>
</div>
<!-- __ENDCOMPONENT__ callouts.humm-banner -->
