<x-layouts.public title="Rebirth - Ultima Online Free Server">
    {{-- Hero --}}
    <section class="flex flex-col items-center gap-4 px-4 py-12 text-center sm:py-16">
        <div class="w-full overflow-hidden" style="max-width: 700px; height: 350px;">
            <img src="{{ asset('images/rebirthimage.png') }}" alt="Ultima Online Rebirth"
                 style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
        </div>

        <p class="max-w-2xl text-lg text-zinc-300 sm:text-xl">
            A new era of Ultima Online awaits. Join our free server and experience the classic adventure reborn.
        </p>
    </section>

    {{-- Features Section --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <h2 class="mb-12 text-center font-cinzel text-3xl font-bold text-zinc-100 sm:text-4xl">
            Why Choose Rebirth?
        </h2>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
            {{-- Feature 1 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Classic Experience</h3>
                <p class="text-zinc-400">Relive the golden age of Ultima Online with authentic gameplay, classic mechanics, and the world you remember.</p>
            </div>

            {{-- Feature 2 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Active Community</h3>
                <p class="text-zinc-400">Join a thriving community of players. Team up for dungeons, trade at the bank, or engage in PvP battles.</p>
            </div>

            {{-- Feature 3 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Free to Play</h3>
                <p class="text-zinc-400">Completely free to play. Optional donations earn you Sovereigns for in-game rewards to enhance your adventure.</p>
            </div>

            {{-- Feature 4 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Felucca Rules</h3>
                <p class="text-zinc-400">Full PvP everywhere — like Siege Perilous but with insurance. Raid any boss, spawn, or monster. Be ready to fight or be fought.</p>
            </div>

            {{-- Feature 5 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Active Development</h3>
                <p class="text-zinc-400">Bugs fixed daily and new features added daily. The team is always working to improve your experience.</p>
            </div>

            {{-- Feature 6 --}}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8 transition hover:border-amber-600/50">
                <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/10">
                    <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                </div>
                <h3 class="mb-2 font-cinzel text-xl font-bold text-zinc-100">Custom UO Store</h3>
                <p class="text-zinc-400">Exclusive custom items in the in-game store, refreshed monthly. Donate and your Sovereigns are delivered automatically.</p>
            </div>
        </div>
    </section>

    {{-- How to Connect Section --}}
    <section class="border-t border-zinc-800/50 bg-zinc-900/30">
        <div class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="mb-4 font-cinzel text-3xl font-bold text-zinc-100 sm:text-4xl">
                    How to Connect
                </h2>
                <p class="mb-10 text-lg text-zinc-400">
                    Get into Britannia in minutes.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                {{-- Easy Install --}}
                <div class="rounded-xl border border-amber-800/50 bg-amber-900/10 p-8">
                    <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-amber-600/20">
                        <svg class="size-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                    </div>
                    <h3 class="mb-3 font-cinzel text-xl font-bold text-zinc-100">Easy Install (Recommended)</h3>
                    <ol class="space-y-3 text-zinc-300">
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-amber-600 text-xs font-bold text-white">1</span>
                            <span>Click the <a href="https://github.com/Mid-Tech-Consulting/rebirthuo/releases/download/v1.0.0/RebirthInstaller.zip" download class="font-bold text-amber-500 underline decoration-amber-500/40 underline-offset-2 transition hover:text-amber-400">Download</a> button to grab the installer.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-amber-600 text-xs font-bold text-white">2</span>
                            <span>Unzip <code class="rounded bg-zinc-800 px-1.5 py-0.5 text-xs text-amber-400">RebirthInstaller.zip</code>.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-amber-600 text-xs font-bold text-white">3</span>
                            <span>Run the installer — Rebirth will be in <code class="rounded bg-zinc-800 px-1.5 py-0.5 text-xs text-amber-400">C:\rebirthshard</code> in minutes, bundled with the <strong class="text-amber-500">Orion</strong> client.</span>
                        </li>
                    </ol>
                    <p class="mt-4 text-xs text-zinc-500">
                        That's why the download is 1.7 GB — the full Orion client is included so you don't have to hunt for one.
                    </p>
                </div>

                {{-- Manual Install --}}
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8">
                    <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-zinc-800">
                        <svg class="size-6 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 13.5V3.75m0 9.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 3.75V16.5m12-3V3.75m0 9.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 3.75V16.5m-6-9V3.75m0 3.75a1.5 1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 9.75V10.5"/>
                        </svg>
                    </div>
                    <h3 class="mb-3 font-cinzel text-xl font-bold text-zinc-100">Manual Configuration</h3>
                    <p class="mb-4 text-zinc-300">
                        Already have an existing UO client? Point it at our server:
                    </p>
                    <div class="mb-4 rounded-lg border border-zinc-700 bg-zinc-950 p-4">
                        <p class="mb-1 text-xs text-zinc-500">Server Address</p>
                        <code class="block whitespace-nowrap font-mono text-sm text-amber-400">login.rebirthuo.com,2593</code>
                    </div>
                    <p class="text-sm text-zinc-500">
                        Configure your launcher or client login to use this address. No installer needed.
                    </p>
                </div>

                {{-- Play in Browser --}}
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-8">
                    <div class="mb-4 flex size-12 items-center justify-center rounded-lg bg-zinc-800">
                        <svg class="size-6 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.949 8.949 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9c-2.5-2.5-3.5-5.5-3.5-9s1-6.5 3.5-9Z"/>
                        </svg>
                    </div>
                    <h3 class="mb-3 font-cinzel text-xl font-bold text-zinc-100">Play in Browser</h3>
                    <p class="mb-4 text-zinc-300">
                        No download at all — launch the <strong class="text-amber-500">ClassicUO</strong> web client right in your browser and connect to Rebirth.
                    </p>
                    <a href="https://play.classicuo.org/" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-500">
                        Launch Web Client
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Donation Info Section --}}
    <section class="border-t border-zinc-800/50 bg-zinc-900/30">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="mb-4 font-cinzel text-3xl font-bold text-zinc-100 sm:text-4xl">
                    Support the Server
                </h2>
                <p class="mb-8 text-lg text-zinc-400">
                    Help keep Rebirth running. Every $1 donated earns you <span class="font-semibold text-amber-500">100 Sovereigns</span> to spend on in-game rewards.
                </p>
                <a href="{{ route('donate') }}"
                   class="inline-block rounded-lg bg-amber-600 px-8 py-3 text-lg font-semibold text-white shadow-lg shadow-amber-600/25 transition hover:bg-amber-500"
                   wire:navigate>
                    Donate Now
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
