@php
    $isEdit = isset($product) && $product->exists;
    $existingImages = old('existing_images', $isEdit ? ($product->images ?? []) : []);
    $tags = old('tags', $product->tags ?? []);
    $variants = old('variants', $product->variants ?? []);
    $selectedFeatured = old('featured_tags', $product->featured_tags ?? []);
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    @if($errors->any())
        <div class="bg-admin-red/10 border border-admin-red text-admin-red px-4 py-3 rounded-md text-sm">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT column --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- General --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide mb-4">General information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Product name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Product ID / Code *</label>
                        <input type="text" name="product_code" value="{{ old('product_code', $product->product_code ?? '') }}" required
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">SKU code *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $product->brand ?? '') }}"
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Category</label>
                        <select name="category_id" class="w-full border border-admin-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id ?? '') === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Status *</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['active','pending','draft','archived'] as $s)
                                @php $selected = old('status', $product->status ?? 'pending') === $s; @endphp
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="{{ $s }}" class="peer sr-only" {{ $selected ? 'checked' : '' }}>
                                    <span class="inline-flex px-4 py-2 text-sm font-medium rounded-md border border-admin-border text-admin-text-muted peer-checked:bg-admin-primary peer-checked:text-white peer-checked:border-admin-primary transition">
                                        {{ ucfirst($s) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Pricing & Inventory --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide mb-4">Pricing &amp; inventory</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Base price *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-admin-text-muted text-sm font-semibold">Rs</span>
                            <input type="number" step="0.01" min="0" name="base_price"
                                   value="{{ old('base_price', $product->base_price ?? '') }}" required
                                   class="w-full border border-admin-border rounded-md pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Cost price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-admin-text-muted text-sm font-semibold">Rs</span>
                            <input type="number" step="0.01" min="0" name="cost_price"
                                   value="{{ old('cost_price', $product->cost_price ?? '') }}"
                                   class="w-full border border-admin-border rounded-md pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Available quantity *</label>
                        <input type="number" min="0" name="available_quantity"
                               value="{{ old('available_quantity', $product->available_quantity ?? 0) }}" required
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Minimum stock alert</label>
                        <input type="number" min="0" name="min_stock_alert"
                               value="{{ old('min_stock_alert', $product->min_stock_alert ?? 0) }}"
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-admin-text-muted mb-1">Inventory location</label>
                        <input type="text" name="inventory_location" value="{{ old('inventory_location', $product->inventory_location ?? '') }}"
                               class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    </div>
                </div>
            </div>

            {{-- Variants --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide">Variants</h2>
                    <button type="button" id="addVariantBtn"
                            class="inline-flex items-center gap-1.5 bg-admin-primary/10 hover:bg-admin-primary/20 text-admin-primary text-xs font-semibold px-3 py-2 rounded-md transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        Add variant
                    </button>
                </div>

                <div id="variantsContainer" class="space-y-3">
                    {{-- populated by JS --}}
                </div>
                <p class="text-xs text-admin-text-muted mt-3">Examples: type "Color" with values "Red, Blue, Black". Type "Size" with values "S, M, L".</p>
            </div>
        </div>

        {{-- RIGHT column --}}
        <div class="space-y-6">
            {{-- Images --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide mb-4">Product images</h2>

                <label for="imagesInput" class="block border-2 border-dashed border-admin-border rounded-lg p-6 text-center cursor-pointer hover:border-admin-primary transition">
                    <svg class="w-8 h-8 mx-auto text-admin-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                    <div class="mt-2 text-sm font-semibold text-admin-text">Click to upload images</div>
                    <div class="text-xs text-admin-text-muted mt-1">PNG, JPG, WEBP up to 4MB each</div>
                    <input id="imagesInput" type="file" name="images[]" multiple accept="image/*" class="hidden">
                </label>

                {{-- Existing images preview (edit mode) --}}
                @if(!empty($existingImages))
                    <div class="mt-4">
                        <div class="text-xs font-semibold text-admin-text-muted mb-2">Current images</div>
                        <div id="existingImagesGrid" class="grid grid-cols-3 gap-2">
                            @foreach($existingImages as $imgPath)
                                <div class="relative group" data-existing="{{ $imgPath }}">
                                    <img src="{{ asset('storage/'.$imgPath) }}" class="w-full h-20 object-cover rounded-md border border-admin-border/60">
                                    <input type="hidden" name="existing_images[]" value="{{ $imgPath }}">
                                    <button type="button"
                                            class="remove-existing absolute -top-1 -right-1 bg-admin-red text-white rounded-full w-5 h-5 text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div id="newImagesGrid" class="grid grid-cols-3 gap-2 mt-4"></div>
            </div>

            {{-- Featured In --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide mb-1">Featured in</h2>
                <p class="text-xs text-admin-text-muted mb-4">Mark where this product should appear on the storefront.</p>

                <div class="space-y-2">
                    @foreach(\App\Models\Product::FEATURED_OPTIONS as $key => $label)
                        @php $checked = in_array($key, (array) $selectedFeatured, true); @endphp
                        <label class="flex items-center gap-3 px-3 py-2 border border-admin-border rounded-md cursor-pointer hover:bg-admin-bg/40 transition">
                            <input type="checkbox" name="featured_tags[]" value="{{ $key }}" {{ $checked ? 'checked' : '' }}
                                   class="w-4 h-4 accent-admin-primary">
                            <span class="text-sm font-medium text-admin-text">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Tags --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <h2 class="text-sm font-bold text-admin-text uppercase tracking-wide mb-4">Tags</h2>

                <div class="flex gap-2">
                    <input type="text" id="tagInput" placeholder="Type a tag and press Enter"
                           class="flex-1 border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                    <button type="button" id="addTagBtn" class="bg-admin-primary hover:bg-admin-primary-hover text-white text-sm font-semibold px-4 py-2 rounded-md">Add</button>
                </div>

                <div id="tagsContainer" class="flex flex-wrap gap-2 mt-3"></div>
            </div>

            {{-- Submit --}}
            <div class="bg-white rounded-xl shadow-admin-card border border-admin-border/50 p-5">
                <button type="submit" class="w-full bg-admin-primary hover:bg-admin-primary-hover text-white text-sm font-semibold py-3 rounded-md transition">
                    {{ $isEdit ? 'Update product' : 'Create product' }}
                </button>
                <a href="{{ route('admin.products') }}" class="block text-center mt-2 text-admin-text-muted text-sm hover:text-admin-text">Cancel</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
(function(){
    const initialTags     = @json($tags);
    const initialVariants = @json($variants);

    /* ------------------ TAGS ------------------ */
    const tagsContainer = document.getElementById('tagsContainer');
    const tagInput      = document.getElementById('tagInput');
    const addTagBtn     = document.getElementById('addTagBtn');

    function renderTag(value) {
        const wrap = document.createElement('span');
        wrap.className = 'inline-flex items-center gap-1.5 bg-admin-primary/10 text-admin-primary text-xs font-semibold px-3 py-1.5 rounded-full';
        wrap.innerHTML = `
            <span>${value}</span>
            <input type="hidden" name="tags[]" value="${value.replace(/"/g,'&quot;')}">
            <button type="button" class="hover:text-admin-red">&times;</button>
        `;
        wrap.querySelector('button').addEventListener('click', () => wrap.remove());
        tagsContainer.appendChild(wrap);
    }
    function addTag() {
        const v = (tagInput.value || '').trim();
        if (!v) return;
        renderTag(v);
        tagInput.value = '';
    }
    addTagBtn.addEventListener('click', addTag);
    tagInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); addTag(); }
    });
    (initialTags || []).forEach(renderTag);

    /* ------------------ VARIANTS ------------------ */
    const variantsContainer = document.getElementById('variantsContainer');
    const addVariantBtn     = document.getElementById('addVariantBtn');
    let variantIndex        = 0;

    function addVariant(preType = '', preValues = []) {
        const i = variantIndex++;
        const block = document.createElement('div');
        block.className = 'border border-admin-border rounded-lg p-4 bg-admin-bg/30';
        block.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <div class="text-xs font-bold text-admin-text">Variant #<span class="var-num">${i+1}</span></div>
                <button type="button" class="remove-variant text-admin-red text-xs font-semibold hover:underline">Remove</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Variant type</label>
                    <input type="text" name="variants[${i}][type]" value="${(preType||'').replace(/"/g,'&quot;')}" placeholder="e.g. Color, Size"
                           class="w-full border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-admin-text-muted mb-1">Values</label>
                    <div class="flex gap-2">
                        <input type="text" class="var-val-input flex-1 border border-admin-border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-primary/30" placeholder="Type a value and press Enter">
                        <button type="button" class="var-add-val bg-admin-primary/10 hover:bg-admin-primary/20 text-admin-primary text-xs font-semibold px-3 py-2 rounded-md">Add</button>
                    </div>
                    <div class="var-values flex flex-wrap gap-2 mt-2"></div>
                </div>
            </div>
        `;
        variantsContainer.appendChild(block);

        const valuesWrap  = block.querySelector('.var-values');
        const valueInput  = block.querySelector('.var-val-input');
        const addValBtn   = block.querySelector('.var-add-val');
        const removeBtn   = block.querySelector('.remove-variant');

        function renderVal(value) {
            const span = document.createElement('span');
            span.className = 'inline-flex items-center gap-1.5 bg-white border border-admin-border text-admin-text text-xs font-medium px-3 py-1.5 rounded-full';
            span.innerHTML = `
                <span>${value}</span>
                <input type="hidden" name="variants[${i}][values][]" value="${value.replace(/"/g,'&quot;')}">
                <button type="button" class="hover:text-admin-red">&times;</button>
            `;
            span.querySelector('button').addEventListener('click', () => span.remove());
            valuesWrap.appendChild(span);
        }
        function addVal() {
            const v = (valueInput.value || '').trim();
            if (!v) return;
            renderVal(v);
            valueInput.value = '';
        }
        addValBtn.addEventListener('click', addVal);
        valueInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); addVal(); }
        });
        (preValues || []).forEach(renderVal);

        removeBtn.addEventListener('click', () => {
            block.remove();
            // renumber
            [...variantsContainer.querySelectorAll('.var-num')].forEach((el, idx) => el.textContent = idx + 1);
        });
    }
    addVariantBtn.addEventListener('click', () => addVariant());

    if (Array.isArray(initialVariants) && initialVariants.length) {
        initialVariants.forEach(v => addVariant(v.type || '', v.values || []));
    }

    /* ------------------ IMAGES ------------------ */
    const imagesInput     = document.getElementById('imagesInput');
    const newImagesGrid   = document.getElementById('newImagesGrid');

    imagesInput.addEventListener('change', () => {
        newImagesGrid.innerHTML = '';
        [...imagesInput.files].forEach(file => {
            const url = URL.createObjectURL(file);
            const tile = document.createElement('div');
            tile.className = 'relative';
            tile.innerHTML = `<img src="${url}" class="w-full h-20 object-cover rounded-md border border-admin-border/60">`;
            newImagesGrid.appendChild(tile);
        });
    });

    document.querySelectorAll('.remove-existing').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('[data-existing]').remove());
    });
})();
</script>
@endpush