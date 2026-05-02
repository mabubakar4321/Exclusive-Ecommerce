{{-- Site footer --}}
<footer class="bg-black text-white">
    <div class="max-w-[1200px] mx-auto px-4 pt-12 sm:pt-16 lg:pt-20 pb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 sm:gap-12 pb-10 sm:pb-14">

            {{-- Exclusive / subscribe --}}
            <div>
                <h3 class="text-2xl font-bold mb-5 tracking-tight">Exclusive</h3>
                <p class="text-lg font-medium mb-3">Subscribe</p>
                <p class="text-sm text-white/70 mb-4">Get 10% off your first order.</p>
                <form action="#" method="POST" class="relative border border-white/40 rounded-md hover:border-white transition mb-7">
                    @if(function_exists('csrf_field')) @csrf @endif
                    <input type="email" name="email" placeholder="Enter your email"
                           class="w-full bg-transparent text-white placeholder:text-white/50 px-4 py-3 pr-12 text-sm focus:outline-none">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-md flex items-center justify-center hover:bg-white/10 transition" aria-label="Subscribe">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z"/>
                        </svg>
                    </button>
                </form>

                {{-- Socials --}}
                <p class="text-xs uppercase tracking-[0.18em] text-white/50 mb-3">Follow Us</p>
                <div class="flex items-center gap-3">
                    <a href="#" aria-label="Facebook"  class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center hover:bg-exclusive-red hover:border-exclusive-red transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.6l.4-4H14V6.3c0-.9.2-1.3 1.1-1.3H18V0h-3.8C10.6 0 9 1.7 9 4.9V8Z"/></svg></a>
                    <a href="#" aria-label="Twitter"   class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center hover:bg-exclusive-red hover:border-exclusive-red transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 5.9c-.8.3-1.6.6-2.5.7.9-.5 1.6-1.4 1.9-2.4-.8.5-1.7.8-2.7 1-.8-.8-2-1.3-3.2-1.3-2.7 0-4.7 2.5-4.1 5.1-3.4-.2-6.5-1.8-8.5-4.3-1.1 1.9-.6 4.3 1.3 5.5-.7 0-1.3-.2-1.9-.5 0 2 1.4 3.8 3.3 4.2-.6.2-1.3.2-1.9.1.6 1.7 2.1 2.9 3.9 2.9-1.7 1.4-3.9 2-6.1 1.7 1.8 1.2 4 1.9 6.3 1.9 7.6 0 11.8-6.4 11.6-12.1.8-.6 1.5-1.3 2-2.2Z"/></svg></a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center hover:bg-exclusive-red hover:border-exclusive-red transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
                    <a href="#" aria-label="LinkedIn"  class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center hover:bg-exclusive-red hover:border-exclusive-red transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v16H4V4Zm2-1a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm4 5h4v2.2c.6-1.1 2-2.4 4.3-2.4 4.6 0 5.4 3 5.4 6.9V20h-4v-7.3c0-1.8-.4-3-2-3-2 0-2.4 1.5-2.4 3V20h-4V8Z"/></svg></a>
                </div>
            </div>

            {{-- Support --}}
            <div>
                <h3 class="text-lg font-semibold mb-5">Support</h3>
                <ul class="space-y-4 text-sm text-white/80">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 text-exclusive-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.6"/></svg>
                        <span class="leading-6">Office #25, Gulberg III,<br>Lahore, Pakistan.</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-exclusive-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
                        <a href="mailto:support@exclusive.pk" class="link-hover">support@exclusive.pk</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-exclusive-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.7.6 2.5a2 2 0 0 1-.5 2.1L7.9 9.6a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.8.3 1.6.5 2.5.6a2 2 0 0 1 1.7 2Z"/></svg>
                        <a href="tel:+92-300-1234567" class="link-hover">+92 300 1234567</a>
                    </li>
                </ul>
            </div>

            {{-- Account --}}
            <div>
                <h3 class="text-lg font-semibold mb-5">Account</h3>
                <ul class="space-y-3 text-sm text-white/80">
                    <li><a href="{{ route('account.dashboard') }}"  class="link-hover">My Account</a></li>
                    <li><a href="{{ route('login') }}"    class="link-hover">Login / Register</a></li>
                    <li><a href="{{ route('cart') }}"     class="link-hover">Cart</a></li>
                    <li><a href="{{ route('wishlist') }}" class="link-hover">Wishlist</a></li>
                    <li><a href="{{ route('shop') }}"     class="link-hover">Shop</a></li>
                </ul>
            </div>

            {{-- Quick Link --}}
            <div>
                <h3 class="text-lg font-semibold mb-5">Quick Link</h3>
                <ul class="space-y-3 text-sm text-white/80">
                    <li><a href="#"                      class="link-hover">Privacy Policy</a></li>
                    <li><a href="#"                      class="link-hover">Terms Of Use</a></li>
                    <li><a href="#"                      class="link-hover">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="link-hover">Contact</a></li>
                    <li><a href="{{ route('about') }}"   class="link-hover">About Us</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/15 pt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-white/50 text-sm">
                &copy; {{ date('Y') }} Exclusive. All rights reserved.
            </p>
            <p class="text-white/40 text-xs">
                Crafted with care in Pakistan.
            </p>
        </div>
    </div>
</footer>
