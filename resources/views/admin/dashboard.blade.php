<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3" x-data="{ 
            open: false, 
            activeTabLabel: 'Stok Inventori',
            setTab(tab, label) {
                this.activeTabLabel = label;
                this.open = false;
                window.location.hash = tab;
                window.dispatchEvent(new CustomEvent('change-tab', { detail: tab }));
            }
        }" @change-tab.window="
            if ($event.detail === 'inventory') activeTabLabel = 'Stok Inventori';
            if ($event.detail === 'cashiers') activeTabLabel = 'Kelola Kasir';
            if ($event.detail === 'categories') activeTabLabel = 'Kelola Kategori';
            if ($event.detail === 'wholesale') activeTabLabel = 'Nota Partai';
            if ($event.detail === 'receivables') activeTabLabel = 'Kelola Piutang';
            if ($event.detail === 'settings') activeTabLabel = 'Pengaturan Shop';
        ">
            <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight hidden sm:block">
                {{ __('Manajemen:') }}
            </h2>
            
            <div class="relative">
                <button @click="open = !open" 
                        type="button"
                        class="flex items-center gap-2 px-4 py-2 bg-emerald-50 dark:bg-dp-800 text-emerald-800 dark:text-purple-100 rounded-xl text-sm font-extrabold border border-emerald-100 dark:border-dp-700 shadow-sm transition duration-150 hover:bg-emerald-100/50 dark:hover:bg-dp-700">
                    <span x-text="activeTabLabel">Stok Inventori</span>
                    <svg class="h-4 w-4 text-emerald-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute left-0 mt-2 w-48 bg-white dark:bg-dp-800 border border-slate-200 dark:border-dp-700 rounded-xl shadow-lg z-50 p-1 flex flex-col gap-0.5"
                     style="display: none;">
                    
                    <button type="button" @click="setTab('inventory', 'Stok Inventori')" 
                            class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-slate-50 dark:hover:bg-dp-700 text-slate-700 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Stok Inventori</span>
                    </button>
                    <button type="button" @click="setTab('cashiers', 'Kelola Kasir')" 
                            class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-slate-50 dark:hover:bg-dp-700 text-slate-700 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Kelola Kasir</span>
                    </button>
                    <button type="button" @click="setTab('categories', 'Kelola Kategori')" 
                            class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-slate-50 dark:hover:bg-dp-700 text-slate-700 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Kelola Kategori</span>
                    </button>
                    <button type="button" @click="setTab('wholesale', 'Nota Partai')" 
                            class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-slate-50 dark:hover:bg-dp-700 text-slate-700 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Nota Partai</span>
                    </button>
                    <button type="button" @click="setTab('settings', 'Pengaturan Shop')" 
                            class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-slate-50 dark:hover:bg-dp-700 text-slate-700 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Pengaturan Shop</span>
                    </button>
                    <hr class="border-slate-100 dark:border-dp-700 my-0.5">
                    <a href="{{ route('admin.orders.index') }}"
                       class="w-full text-left px-3 py-2 text-xs font-bold rounded-lg transition duration-150 hover:bg-emerald-50 dark:hover:bg-dp-700 text-emerald-700 dark:text-emerald-400 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Pesanan Online</span>
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- ============================================================
         ADMIN DASHBOARD - DARK MODE STYLE OVERRIDES
         Higher specificity using html.dark to override Tailwind
         ============================================================ --}}
    <style>
        /* ── CARDS & PANELS ── */
        html.dark .admin-card,
        html.dark .bg-white {
            background-color: #1a1240 !important;
        }

        /* ── TABLE CONTAINER ── */
        html.dark .admin-table-wrap {
            background-color: #1a1240;
            border-color: rgba(42,29,99,0.5);
        }

        /* ── TABLE HEADER ROW ── */
        html.dark thead tr,
        html.dark .admin-thead {
            background-color: #140e34 !important;
        }
        html.dark thead th {
            color: #c4b5fd !important;
            border-color: rgba(42,29,99,0.4) !important;
        }

        /* ── TABLE BODY ── */
        html.dark tbody tr {
            background-color: #1a1240 !important;
            border-color: rgba(42,29,99,0.3) !important;
            color: #ddd6fe !important;
        }
        html.dark tbody tr:hover {
            background-color: rgba(42,29,99,0.35) !important;
        }
        html.dark tbody td {
            color: #ddd6fe !important;
            border-color: rgba(42,29,99,0.25) !important;
        }

        /* ── ALL TEXT COLORS ── */
        html.dark .text-slate-800 { color: #ede9fe !important; }
        html.dark .text-slate-700 { color: #ddd6fe !important; }
        html.dark .text-slate-600 { color: #c4b5fd !important; }
        html.dark .text-slate-500 { color: #a78bfa !important; }
        html.dark .text-slate-400 { color: #8b5cf6 !important; }

        /* ── SLATE BACKGROUNDS ── */
        html.dark .bg-slate-50 { background-color: rgba(42,29,99,0.3) !important; }
        html.dark .bg-slate-100 { background-color: rgba(42,29,99,0.35) !important; }
        html.dark .bg-slate-200 { background-color: rgba(42,29,99,0.5) !important; }

        /* ── BORDERS ── */
        html.dark .border-slate-100 { border-color: rgba(42,29,99,0.4) !important; }
        html.dark .border-slate-200 { border-color: rgba(42,29,99,0.5) !important; }
        html.dark .divide-slate-100 > * + * { border-color: rgba(42,29,99,0.3) !important; }

        /* ── FORM INPUTS ── */
        html.dark input[type="text"],
        html.dark input[type="number"],
        html.dark input[type="email"],
        html.dark input[type="password"],
        html.dark input[type="file"],
        html.dark select,
        html.dark textarea {
            background-color: #140e34 !important;
            border-color: rgba(109,40,217,0.4) !important;
            color: #ede9fe !important;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #7c3aed !important;
            opacity: 0.7;
        }
        html.dark input:focus,
        html.dark select:focus,
        html.dark textarea:focus {
            border-color: #7c3aed !important;
            box-shadow: 0 0 0 3px rgba(124,58,237,0.25) !important;
            outline: none !important;
        }

        /* ── CANCEL / SECONDARY BUTTONS ── */
        html.dark .btn-cancel,
        html.dark button.bg-slate-100,
        html.dark button.bg-slate-200 {
            background-color: rgba(42,29,99,0.4) !important;
            color: #c4b5fd !important;
        }
        html.dark button.bg-slate-100:hover {
            background-color: rgba(67,46,145,0.55) !important;
        }

        /* ── CATEGORY FILTER CHIP BUTTONS ── */
        html.dark .cat-btn-inactive {
            background-color: rgba(42,29,99,0.3) !important;
            color: #c4b5fd !important;
            border-color: rgba(42,29,99,0.4) !important;
        }
        html.dark .cat-btn-inactive:hover {
            background-color: rgba(67,46,145,0.5) !important;
            color: #ede9fe !important;
        }

        /* ── MODALS ── */
        html.dark .modal-card {
            background-color: #1e1545 !important;
            border-color: rgba(42,29,99,0.6) !important;
            box-shadow: 0 25px 60px rgba(0,0,0,0.7), 0 0 0 1px rgba(109,40,217,0.2) !important;
        }

        /* ── EMERALD TEXT (keep readable in dark) ── */
        html.dark .text-emerald-700 { color: #34d399 !important; }
        html.dark .text-emerald-800 { color: #6ee7b7 !important; }
        html.dark .text-emerald-600 { color: #34d399 !important; }
        html.dark .bg-emerald-50 { background-color: rgba(6,46,30,0.45) !important; }

        /* ── ROSE/DANGER ── */
        html.dark .bg-rose-50 { background-color: rgba(76,5,25,0.5) !important; }

        /* ── WHOLESALE ITEMS ROW ── */
        html.dark .wholesale-row {
            background-color: rgba(20,14,52,0.7) !important;
            border-color: rgba(42,29,99,0.35) !important;
        }
        html.dark .wholesale-row:hover {
            background-color: rgba(42,29,99,0.4) !important;
        }

        /* ── SKU MONO TEXT ── */
        html.dark .font-mono { color: #a78bfa !important; }

        /* ── PAGINATION ROW ── */
        html.dark .pagination-wrap {
            background-color: #1a1240 !important;
            border-color: rgba(42,29,99,0.4) !important;
        }
        html.dark .page-btn {
            background-color: rgba(42,29,99,0.35) !important;
            color: #c4b5fd !important;
        }
        html.dark .page-btn:hover {
            background-color: rgba(67,46,145,0.5) !important;
            color: #ede9fe !important;
        }

        /* ── HOVER SUGGESTIONS ── */
        html.dark .suggestion-wrap {
            background-color: #1e1545 !important;
            border-color: rgba(42,29,99,0.7) !important;
        }
        html.dark .suggestion-item:hover {
            background-color: rgba(42,29,99,0.5) !important;
            color: #a7f3d0 !important;
        }

        /* ── PRICE TIER SECTION ── */
        html.dark .price-tier-row {
            background-color: #140e34 !important;
            border-color: rgba(42,29,99,0.4) !important;
        }
        html.dark .price-tier-header {
            background-color: rgba(20,14,52,0.7) !important;
            border-color: rgba(42,29,99,0.4) !important;
        }
    </style>

    {{-- JSON Data Islands --}}
    <script type="application/json" id="products-data">@json($products)</script>
    <script type="application/json" id="cashiers-data">@json($cashiers)</script>
    <script type="application/json" id="categories-data">@json($categories)</script>


    <!-- Alpine.js Admin State -->
    <script>
        function adminDashboardState() {
            return {
        activeTab: new URLSearchParams(window.location.search).get('tab') || 'inventory',
        showProductModal: false,
        showDiagnoseModal: false,
        showCashierModal: false,
        isEditingCashier: false,
        editingCashierId: null,
        showCategoryModal: false,
        isEditing: false,
        isEditingCategory: false,
        search: '',
        activeCategory: 'Semua',
        currentPage: 1,
        itemsPerPage: 10,
        
        // Products list (fed dynamically from JSON Island)
        products: JSON.parse(document.getElementById('products-data').textContent),

        // Cashiers list (fed dynamically from JSON Island)
        cashiers: JSON.parse(document.getElementById('cashiers-data').textContent),

        // Categories list (fed dynamically from JSON Island)
        categories: JSON.parse(document.getElementById('categories-data').textContent),

        // Product Form State
        statusFilter: 'all', // 'all' | 'active' | 'inactive' | 'draft'
        newProduct: { id: null, sku: '', name: '', category: 'Premium', cost_price: '', selling_price: '', reseller_price: '', price_unit: 'pcs', stock: '', weight_grams: 500, price_tiers: [], is_bundle: false, bundle_items: [], is_active: true, is_point_eligible: true, is_draft: false },
        hasPriceTiers: false,
        costPriceMode: 'pct',   // 'pct' = persentase dari harga jual, 'manual' = isi sendiri
        costPricePct: 50,       // default 50% dari harga jual

        // Draft Product & WhatsApp Owner Report State
        ownerWhatsapp: @js($settings['owner_whatsapp'] ?? ''),
        savingOwnerWa: false,
        showDraftWaModal: false,
        selectedDraftIds: [],
        quickPriceModal: {
            show: false,
            product: null,
            selling_price: '',
            reseller_price: '',
            activate: true,
            activate_shop: false,
            submitting: false,
        },

        // Share WA Produk Baru + Harga Modal State
        shareWaModal: {
            show: false,
            audience: 'customer', // 'customer' | 'formal_store' | 'internal'
            period: '7d',         // '7d' | '30d' | 'all'
            search: '',
            selectedIds: [],
            includeReseller: false,
            includeShopLink: true,
            customText: '',
            shopName: @js($settings['shop_name'] ?? 'Pusat Kurma Cianjur'),
            shopUrl: @js(url('/shop')),
        },
        
        // Wholesale Form State
        wholesaleCustomersList: @js($wholesaleCustomers ?? []),
        customerSuggestionsOpen: false,
        wholesalePriceMemories: {},
        wholesalePriceMemoryCache: {},
        isSubmittingWholesale: false,
        wholesaleForm: {
            customer_name: '',
            customer_phone: '',
            transaction_date: '',
            payment_method: 'Tunai',
            discount: '',
            shipping_cost: '',
            paymentReceived: '',
            skip_stock_deduction: false,
            items: [
                { name: '', qty: 1, price_unit: 'pcs', selling_price: '', cost_price: '', price_source: '', showSuggestions: false, activeSuggestionIndex: -1 }
            ]
        },

        // Edit Wholesale Modal State
        showEditWholesaleModal: false,
        editWholesaleForm: {
            id: null,
            transaction_code: '',
            transaction_date: '',
            customer_name: '',
            customer_phone: '',
            payment_method: 'Tunai',
            original_payment_method: 'Tunai',
            discount: '',
            shipping_cost: '',
            paymentReceived: '',
            skip_stock_deduction: false,
            items: [],
            loading: false,
            saving: false
        },

        // Cashier Form State
        newCashier: { name: '', email: '', password: '', branch: 'Pusat Cianjur' },

        // Category Form State
        newCategory: { id: null, name: '' },

        // Receivables / Piutang State
        receivables: [],
        receivablesSubTab: 'active', // 'active' | 'history' | 'logs'
        receivablesHistory: [],
        receivablesLogs: [],
        receivablesHistorySearch: '',
        selectedCustomer: null,
        selectedHistoryTrx: null,
        showInstallmentModal: false,
        installmentForm: { mode: 'single', customer_name: '', transaction_id: null, transaction_code: '', amount: '', payment_method: 'Tunai', note: '', max_amount: 0, submitting: false },
        showManualReceivableModal: false,
        manualReceivableForm: { customer_name: '', customer_phone: '', description: '', amount: '', down_payment: '', transaction_date: '', submitting: false },

        // Camera integration state
        showCamera: false,
        cameraStream: null,
        capturedPhotoFile: null,
        capturedPhotoPreview: '',

        init() {
            // Restore active tab from URL hash on page load
            const validTabs = ['inventory', 'cashiers', 'categories', 'wholesale', 'receivables', 'settings'];
            const hash = window.location.hash.replace('#', '');
            if (validTabs.includes(hash)) {
                this.activeTab = hash;
                // Also update the header label
                const labelMap = { 
                    inventory: 'Stok Inventori', 
                    cashiers: 'Kelola Kasir', 
                    categories: 'Kelola Kategori', 
                    wholesale: 'Nota Partai', 
                    receivables: 'Kelola Piutang',
                    settings: 'Pengaturan Shop' 
                };
                window.dispatchEvent(new CustomEvent('change-tab', { detail: hash }));
            }

            if (this.categories.length > 0) {
                this.newProduct.category = this.categories[0].name;
            }
            this.$watch('search', value => {
                this.currentPage = 1;
            });
            this.$watch('activeCategory', value => {
                this.currentPage = 1;
            });
            this.$watch('activeTab', value => {
                if (value === 'receivables') {
                    this.fetchReceivables();
                    this.fetchReceivablesHistory();
                }
            });
            if (this.activeTab === 'receivables') {
                this.fetchReceivables();
                this.fetchReceivablesHistory();
            }
            // Keep hash in sync when tab changes via event
            window.addEventListener('change-tab', (e) => {
                this.activeTab = e.detail;
                window.location.hash = e.detail;
                if (e.detail === 'receivables') {
                    this.fetchReceivables();
                    this.fetchReceivablesHistory();
                }
            });
        },

        fetchReceivables() {
            fetch('/admin/receivables')
                .then(res => res.json())
                .then(data => {
                    this.receivables = Array.isArray(data) ? data : [];
                    // If we have a selected customer, refresh their data too
                    if (this.selectedCustomer) {
                        const refreshed = this.receivables.find(c => c.customer_name.toLowerCase() === this.selectedCustomer.customer_name.toLowerCase());
                        this.selectedCustomer = refreshed || null;
                    }
                })
                .catch(err => {
                    this.showToast('Gagal memuat data piutang!', 'error');
                });
        },

        fetchReceivablesHistory() {
            fetch('/admin/receivables/history')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.receivablesHistory = data.history || [];
                        this.receivablesLogs = data.logs || [];
                    }
                })
                .catch(err => {
                    console.error('Gagal memuat riwayat piutang:', err);
                });
        },

        get filteredReceivablesHistory() {
            if (!this.receivablesHistorySearch) {
                return this.receivablesHistory;
            }
            const q = this.receivablesHistorySearch.toLowerCase().trim();
            return this.receivablesHistory.filter(t => 
                (t.customer_name && t.customer_name.toLowerCase().includes(q)) ||
                (t.transaction_code && t.transaction_code.toLowerCase().includes(q)) ||
                (t.customer_phone && t.customer_phone.includes(q))
            );
        },

        get filteredReceivablesLogs() {
            if (!this.receivablesHistorySearch) {
                return this.receivablesLogs;
            }
            const q = this.receivablesHistorySearch.toLowerCase().trim();
            return this.receivablesLogs.filter(l => 
                (l.customer_name && l.customer_name.toLowerCase().includes(q)) ||
                (l.transaction_code && l.transaction_code.toLowerCase().includes(q)) ||
                (l.payment_method && l.payment_method.toLowerCase().includes(q)) ||
                (l.note && l.note.toLowerCase().includes(q))
            );
        },

        get totalReceivablesOutstanding() {
            return (this.receivables || []).reduce((sum, c) => sum + (Number(c.total_outstanding) || 0), 0);
        },
        get totalReceivablesPaid() {
            return (this.receivables || []).reduce((sum, c) => sum + (Number(c.total_paid) || 0), 0);
        },
        get totalReceivablesOriginal() {
            return (this.receivables || []).reduce((sum, c) => sum + (Number(c.total_original) || 0), 0);
        },

        openInstallmentModal(trx) {
            this.installmentForm = {
                mode: 'single',
                customer_name: this.selectedCustomer ? this.selectedCustomer.customer_name : '',
                transaction_id: trx.id,
                transaction_code: trx.transaction_code,
                amount: '',
                payment_method: 'Tunai',
                note: '',
                max_amount: trx.outstanding_amount,
                submitting: false
            };
            this.showInstallmentModal = true;
        },

        openAccumulativeInstallmentModal(customer) {
            if (!customer || !customer.total_outstanding || customer.total_outstanding <= 0) return;
            this.installmentForm = {
                mode: 'accumulative',
                customer_name: customer.customer_name,
                transaction_id: null,
                transaction_code: 'Akumulatif (' + (customer.transactions ? customer.transactions.length : 0) + ' Nota)',
                amount: '',
                payment_method: 'Tunai',
                note: '',
                max_amount: customer.total_outstanding,
                submitting: false
            };
            this.showInstallmentModal = true;
        },

        submitInstallment() {
            if (this.installmentForm.submitting) return;
            const amount = parseInt(this.installmentForm.amount);
            if (!amount || amount <= 0) {
                this.showToast('Nominal pembayaran cicilan harus valid!', 'warning');
                return;
            }
            if (amount > this.installmentForm.max_amount) {
                this.showToast('Jumlah pembayaran melebihi sisa tagihan!', 'warning');
                return;
            }

            this.installmentForm.submitting = true;
            const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
            const isAccumulative = this.installmentForm.mode === 'accumulative';
            const url = isAccumulative
                ? '{{ route("admin.receivables.pay-accumulative") }}'
                : `/admin/transactions/${this.installmentForm.transaction_id}/installments`;
            const payload = isAccumulative
                ? {
                    customer_name: this.installmentForm.customer_name,
                    amount: amount,
                    payment_method: this.installmentForm.payment_method,
                    note: this.installmentForm.note
                }
                : {
                    amount: amount,
                    payment_method: this.installmentForm.payment_method,
                    note: this.installmentForm.note
                };

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(async res => {
                let data = {};
                try {
                    data = await res.json();
                } catch (e) {
                    data = { success: false, message: 'Respon server tidak valid (' + res.status + ')' };
                }
                if (!res.ok) throw data;
                return data;
            })
            .then(data => {
                this.installmentForm.submitting = false;
                if (data.success) {
                    this.showToast(data.message, 'success');
                    this.showInstallmentModal = false;
                    this.fetchReceivables();
                    this.fetchReceivablesHistory();

                    // Sinkronisasi status Nota Partai langsung tanpa perlu refresh manual
                    const trxId = data.transaction_id || this.installmentForm.transaction_id;
                    if (trxId && (data.is_paid || this.installmentForm.amount >= this.installmentForm.max_amount)) {
                        const statusEl = document.getElementById('wholesale-status-' + trxId);
                        if (statusEl) {
                            statusEl.innerHTML = '<span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Lunas</span>';
                        }
                        const btnEl = document.getElementById('wholesale-action-btn-' + trxId);
                        if (btnEl) {
                            btnEl.innerHTML = '';
                        }
                    }
                }
            })
            .catch(err => {
                this.installmentForm.submitting = false;
                this.showToast(err.message || 'Gagal menyimpan cicilan!', 'error');
            });
        },

        openManualReceivableModal() {
            const today = new Date().toISOString().split('T')[0];
            this.manualReceivableForm = {
                customer_name: this.selectedCustomer ? this.selectedCustomer.customer_name : '',
                customer_phone: this.selectedCustomer ? (this.selectedCustomer.customer_phone || '') : '',
                description: '',
                amount: '',
                down_payment: '',
                transaction_date: today,
                submitting: false
            };
            this.showManualReceivableModal = true;
        },

        submitManualReceivable() {
            if (this.manualReceivableForm.submitting) return;
            if (!this.manualReceivableForm.customer_name.trim()) {
                this.showToast('Nama pelanggan wajib diisi!', 'warning');
                return;
            }
            if (!this.manualReceivableForm.description.trim()) {
                this.showToast('Keterangan / rincian barang piutang wajib diisi!', 'warning');
                return;
            }
            const amount = parseInt(this.manualReceivableForm.amount);
            if (!amount || amount <= 0) {
                this.showToast('Nominal piutang harus lebih dari 0!', 'warning');
                return;
            }
            const dp = parseInt(this.manualReceivableForm.down_payment) || 0;
            if (dp > amount) {
                this.showToast('Uang muka / DP tidak boleh melebihi total tagihan!', 'warning');
                return;
            }

            this.manualReceivableForm.submitting = true;
            const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

            fetch('/admin/receivables/manual', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_name: this.manualReceivableForm.customer_name.trim(),
                    customer_phone: this.manualReceivableForm.customer_phone ? this.manualReceivableForm.customer_phone.trim() : null,
                    description: this.manualReceivableForm.description.trim(),
                    amount: amount,
                    down_payment: dp,
                    transaction_date: this.manualReceivableForm.transaction_date
                })
            })
            .then(async res => {
                let data = {};
                try {
                    data = await res.json();
                } catch (e) {
                    data = { success: false, message: 'Respon server tidak valid (' + res.status + ')' };
                }
                if (!res.ok) throw data;
                return data;
            })
            .then(data => {
                this.manualReceivableForm.submitting = false;
                if (data.success) {
                    this.showToast(data.message, 'success');
                    this.showManualReceivableModal = false;
                    this.fetchReceivables();
                    this.fetchReceivablesHistory();
                } else {
                    this.showToast(data.message || 'Gagal mencatat piutang', 'error');
                }
            })
            .catch(err => {
                this.manualReceivableForm.submitting = false;
                this.showToast(err.message || 'Terjadi kesalahan sistem saat mencatat piutang', 'error');
            });
        },

        formatRupiah(num) {
            return 'Rp ' + Math.round(num).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
        },

        formatStock(stock, unit) {
            if (unit === 'gram' && stock >= 1000) {
                return (stock / 1000).toFixed(2).replace(/\.?0+$/, '') + ' kg';
            }
            return stock + ' ' + unit;
        },

        levenshteinDistance(s1, s2) {
            const len1 = s1.length;
            const len2 = s2.length;
            const matrix = [];
            
            for (let i = 0; i <= len1; i++) {
                matrix[i] = [i];
            }
            for (let j = 0; j <= len2; j++) {
                matrix[0][j] = j;
            }
            
            for (let i = 1; i <= len1; i++) {
                for (let j = 1; j <= len2; j++) {
                    const cost = s1[i - 1] === s2[j - 1] ? 0 : 1;
                    matrix[i][j] = Math.min(
                        matrix[i - 1][j] + 1,      // Deletion
                        matrix[i][j - 1] + 1,      // Insertion
                        matrix[i - 1][j - 1] + cost // Substitution
                    );
                }
            }
            
            return matrix[len1][len2];
        },

        fuzzyMatch(text, query) {
            if (!query) return true;
            if (!text) return false;
            text = text.toLowerCase().trim();
            query = query.toLowerCase().trim();
            
            if (text.includes(query)) return true;
            
            const queryWords = query.split(/\s+/);
            const textWords = text.split(/\s+/);
            
            return queryWords.every(qWord => {
                if (!qWord) return true;
                if (text.includes(qWord)) return true;
                
                return textWords.some(tWord => {
                    const distance = this.levenshteinDistance(qWord, tWord);
                    let threshold = 1;
                    if (qWord.length > 4) {
                        threshold = 2;
                    }
                    return distance <= threshold;
                });
            });
        },

        calculateSearchScore(product, rawQuery) {
            if (!rawQuery) return 1;
            const q = rawQuery.toLowerCase().trim();
            if (!q) return 1;

            const name = (product.name || '').toLowerCase().trim();
            const sku = (product.sku || '').toLowerCase().trim();

            // 1. Exact match (Prioritas Mutlak #1)
            if (name === q) return 100000;
            if (sku === q) return 95000;

            // 2. Starts with query (Prefix match)
            if (name.startsWith(q)) {
                return 80000 - (name.length - q.length) * 10;
            }
            if (sku.startsWith(q)) {
                return 75000 - (sku.length - q.length) * 10;
            }

            // 3. Full query substring contains
            const nameSubIndex = name.indexOf(q);
            if (nameSubIndex !== -1) {
                // Word boundary bonus (e.g. "kurma ajwa" contains "ajwa" at a word boundary)
                const isWordBoundary = nameSubIndex === 0 || name[nameSubIndex - 1] === ' ';
                const boundaryBonus = isWordBoundary ? 20000 : 0;
                return 50000 + boundaryBonus - (nameSubIndex * 150) - (name.length - q.length) * 5;
            }

            if (sku.indexOf(q) !== -1) {
                return 40000 - (sku.indexOf(q) * 50);
            }

            // 4. Multi-word or Fuzzy Word Matching
            const qWords = q.split(/\s+/).filter(Boolean);
            if (qWords.length === 0) return 0;

            const nameWords = name.split(/\s+/).filter(Boolean);
            const skuWords = sku.split(/\s+/).filter(Boolean);

            let totalWordScore = 0;
            let matchedWordsCount = 0;
            const usedNameWordIndices = new Set();
            const usedSkuWordIndices = new Set();

            for (let qi = 0; qi < qWords.length; qi++) {
                const qWord = qWords[qi];
                let bestScore = 0;
                let bestType = null;
                let bestIdx = -1;

                // Cek ke setiap kata di nama produk yang BELUM dipasangkan
                for (let i = 0; i < nameWords.length; i++) {
                    if (usedNameWordIndices.has(i)) continue;
                    const tWord = nameWords[i];

                    // Exact word match
                    if (tWord === qWord) {
                        const score = 10000 - (i * 100);
                        if (score > bestScore) {
                            bestScore = score;
                            bestType = 'name';
                            bestIdx = i;
                        }
                        continue;
                    }

                    // Word starts with query word
                    if (tWord.startsWith(qWord)) {
                        const score = 7000 - (tWord.length - qWord.length) * 30 - (i * 100);
                        if (score > bestScore) {
                            bestScore = score;
                            bestType = 'name';
                            bestIdx = i;
                        }
                        continue;
                    }

                    // Query word starts with target word (if query word is longer)
                    if (qWord.startsWith(tWord) && tWord.length >= 3) {
                        const score = 5000 - (qWord.length - tWord.length) * 40 - (i * 100);
                        if (score > bestScore) {
                            bestScore = score;
                            bestType = 'name';
                            bestIdx = i;
                        }
                        continue;
                    }

                    // Substring in word
                    if (tWord.includes(qWord)) {
                        const score = 4000 - (tWord.length - qWord.length) * 20 - (i * 100);
                        if (score > bestScore) {
                            bestScore = score;
                            bestType = 'name';
                            bestIdx = i;
                        }
                        continue;
                    }

                    // Typo tolerance (Levenshtein distance)
                    const maxAllowedTypo = qWord.length <= 4 ? 1 : 2;
                    if (Math.abs(tWord.length - qWord.length) <= maxAllowedTypo) {
                        const dist = this.levenshteinDistance(qWord, tWord);
                        if (dist <= maxAllowedTypo) {
                            const similarity = 1 - (dist / Math.max(qWord.length, tWord.length));
                            const score = Math.round(3000 * similarity) - (dist * 600) - (i * 100);
                            if (score > bestScore) {
                                bestScore = score;
                                bestType = 'name';
                                bestIdx = i;
                            }
                        }
                    }
                }

                // Jika belum cocok di nama, cek ke SKU
                if (bestScore === 0) {
                    for (let j = 0; j < skuWords.length; j++) {
                        if (usedSkuWordIndices.has(j)) continue;
                        const sWord = skuWords[j];
                        if (sWord === qWord || sWord.startsWith(qWord) || sWord.includes(qWord)) {
                            const score = 2500;
                            if (score > bestScore) {
                                bestScore = score;
                                bestType = 'sku';
                                bestIdx = j;
                            }
                        }
                    }
                }

                if (bestScore > 0) {
                    matchedWordsCount++;
                    totalWordScore += bestScore;
                    if (bestType === 'name') usedNameWordIndices.add(bestIdx);
                    if (bestType === 'sku') usedSkuWordIndices.add(bestIdx);
                }
            }

            // Seluruh kata dalam query wajib cocok (1-to-1)
            if (matchedWordsCount === qWords.length) {
                let orderBonus = 0;
                let lastIdx = -1;
                let inOrder = true;
                for (const qWord of qWords) {
                    const idx = name.indexOf(qWord);
                    if (idx !== -1) {
                        if (idx < lastIdx) {
                            inOrder = false;
                            break;
                        }
                        lastIdx = idx;
                    }
                }
                if (inOrder && lastIdx !== -1) {
                    orderBonus = 4000;
                }

                const lengthPenalty = Math.min(1000, name.length * 5);
                return Math.max(1, 10000 + totalWordScore + orderBonus - lengthPenalty);
            }

            return 0; // Tidak cocok
        },

        get filteredProducts() {
            const currentActive = String(this.activeCategory || 'Semua').trim().toLowerCase();
            const trimmedSearch = (this.search || '').trim();

            // 1. Filter kategori dan status aktif terlebih dahulu
            const baseFiltered = this.products.filter(p => {
                const productCat = p.category ? String(p.category).trim().toLowerCase() : '';
                const matchesCategory = currentActive === 'semua' || productCat === currentActive;
                if (!matchesCategory) return false;

                const isAct = p.is_active !== undefined ? Boolean(p.is_active) : true;
                if (this.statusFilter === 'active' && !isAct) return false;
                if (this.statusFilter === 'inactive' && isAct) return false;
                if (this.statusFilter === 'draft' && !this.isDraftProduct(p)) return false;

                return true;
            });

            // 2. Jika tidak ada teks pencarian, kembalikan daftar berurutan normal
            if (!trimmedSearch) {
                return baseFiltered;
            }

            // 3. Hitung skor relevansi & kemiripan pencarian
            const scoredList = [];
            for (let i = 0; i < baseFiltered.length; i++) {
                const p = baseFiltered[i];
                const score = this.calculateSearchScore(p, trimmedSearch);
                if (score > 0) {
                    scoredList.push({ product: p, score: score, origIndex: i });
                }
            }

            // 4. Urutkan berdasarkan skor relevansi tertinggi (paling mirip di urutan teratas)
            scoredList.sort((a, b) => {
                if (b.score !== a.score) {
                    return b.score - a.score;
                }
                return a.origIndex - b.origIndex;
            });

            return scoredList.map(item => item.product);
        },

        get totalPages() {
            return Math.ceil(this.filteredProducts.length / this.itemsPerPage);
        },

        get paginatedProducts() {
            const total = this.totalPages;
            if (this.currentPage > total && total > 0) {
                this.currentPage = total;
            }
            const start = (this.currentPage - 1) * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            return this.filteredProducts.slice(start, end);
        },

        get anomalyProducts() {
            return this.products.filter(p => {
                const cost = parseFloat(p.cost_price) || 0;
                const sell = parseFloat(p.selling_price) || 0;
                return cost > 0 && sell > 0 && sell < cost;
            });
        },

        isDraftProduct(p) {
            if (!p) return false;
            const sell = parseFloat(p.selling_price) || 0;
            const isAct = p.is_active !== undefined ? Boolean(p.is_active) : true;
            return sell <= 0 && !isAct;
        },

        get draftProducts() {
            return this.products.filter(p => this.isDraftProduct(p));
        },

        get selectedDraftProducts() {
            return this.draftProducts.filter(p => this.selectedDraftIds.includes(p.id));
        },

        isProductRecent(p, days) {
            if (!p || !p.created_at) return false;
            const created = new Date(p.created_at).getTime();
            if (isNaN(created)) return false;
            return (Date.now() - created) <= (days * 86400 * 1000);
        },

        get recentNewProducts() {
            return this.products
                .filter(p => (parseFloat(p.selling_price) || 0) > 0 && (p.is_active !== undefined ? Boolean(p.is_active) : true) && this.isProductRecent(p, 7))
                .sort((a, b) => (b.id || 0) - (a.id || 0));
        },

        get shareWaCandidateProducts() {
            const q = (this.shareWaModal.search || '').trim().toLowerCase();
            return this.products
                .filter(p => {
                    if ((parseFloat(p.selling_price) || 0) <= 0) return false;
                    if (p.is_active !== undefined && !Boolean(p.is_active)) return false;
                    if (this.shareWaModal.period === '7d' && !this.isProductRecent(p, 7)) return false;
                    if (this.shareWaModal.period === '30d' && !this.isProductRecent(p, 30)) return false;
                    if (q) {
                        const matchName = (p.name || '').toLowerCase().includes(q);
                        const matchSku = (p.sku || '').toLowerCase().includes(q);
                        const matchCat = (p.category || '').toLowerCase().includes(q);
                        if (!matchName && !matchSku && !matchCat) return false;
                    }
                    return true;
                })
                .sort((a, b) => (b.id || 0) - (a.id || 0));
        },

        get selectedShareProducts() {
            const idSet = new Set(this.shareWaModal.selectedIds);
            return this.products
                .filter(p => idSet.has(p.id) && (parseFloat(p.selling_price) || 0) > 0)
                .sort((a, b) => (b.id || 0) - (a.id || 0));
        },

        openShareWaModal(singleProduct = null) {
            this.shareWaModal.search = '';
            if (singleProduct && singleProduct.id) {
                this.shareWaModal.period = 'all';
                this.shareWaModal.selectedIds = [singleProduct.id];
            } else {
                const recent7 = this.recentNewProducts;
                if (recent7.length > 0) {
                    this.shareWaModal.period = '7d';
                    this.shareWaModal.selectedIds = recent7.slice(0, 20).map(p => p.id);
                } else {
                    const recent30 = this.products
                        .filter(p => (parseFloat(p.selling_price) || 0) > 0 && (p.is_active !== undefined ? Boolean(p.is_active) : true) && this.isProductRecent(p, 30))
                        .sort((a, b) => (b.id || 0) - (a.id || 0));
                    if (recent30.length > 0) {
                        this.shareWaModal.period = '30d';
                        this.shareWaModal.selectedIds = recent30.slice(0, 20).map(p => p.id);
                    } else {
                        this.shareWaModal.period = 'all';
                        this.shareWaModal.selectedIds = this.products
                            .filter(p => (parseFloat(p.selling_price) || 0) > 0 && (p.is_active !== undefined ? Boolean(p.is_active) : true))
                            .sort((a, b) => (b.id || 0) - (a.id || 0))
                            .slice(0, 10)
                            .map(p => p.id);
                    }
                }
            }
            this.rebuildShareWaText();
            this.shareWaModal.show = true;
        },

        toggleShareProduct(id) {
            if (this.shareWaModal.selectedIds.includes(id)) {
                this.shareWaModal.selectedIds = this.shareWaModal.selectedIds.filter(i => i !== id);
            } else {
                this.shareWaModal.selectedIds = [...this.shareWaModal.selectedIds, id];
            }
            this.rebuildShareWaText();
        },

        toggleSelectAllShare(selectAll) {
            if (selectAll) {
                const visibleIds = this.shareWaCandidateProducts.map(p => p.id);
                this.shareWaModal.selectedIds = Array.from(new Set([...this.shareWaModal.selectedIds, ...visibleIds]));
            } else {
                this.shareWaModal.selectedIds = [];
            }
            this.rebuildShareWaText();
        },

        formatSharePriceLabel(p) {
            const unit = String(p.price_unit || 'pcs').toLowerCase();
            const sell = parseInt(p.selling_price, 10) || 0;
            if (unit === 'gram') {
                let p500 = sell * 500;
                let p1000 = sell * 1000;
                if (Array.isArray(p.price_tiers)) {
                    for (const t of p.price_tiers) {
                        const min = parseFloat(t.min_qty) || 0;
                        const max = t.max_qty !== '' && t.max_qty !== null && t.max_qty !== undefined ? parseFloat(t.max_qty) : Infinity;
                        if (500 >= min && 500 <= max) p500 = (parseInt(t.price, 10) || sell) * 500;
                        if (1000 >= min && 1000 <= max) p1000 = (parseInt(t.price, 10) || sell) * 1000;
                    }
                }
                return `${this.formatRupiah(p500)} / 500g (${this.formatRupiah(p1000)} / kg)`;
            }
            return `${this.formatRupiah(sell)} / ${unit}`;
        },

        rebuildShareWaText() {
            const list = this.selectedShareProducts;
            if (list.length === 0) {
                this.shareWaModal.customText = 'Pilih minimal 1 produk untuk membuat pesan WhatsApp.';
                return;
            }

            const shopName = (this.shareWaModal.shopName || 'Pusat Kurma Cianjur').toUpperCase();
            const shopTitle = this.shareWaModal.shopName || 'Pusat Kurma Cianjur';
            const todayStr = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            const lines = [];

            if (this.shareWaModal.audience === 'formal_store') {
                lines.push('*PEMBERITAHUAN RESMI — PRODUK BARU & KETETAPAN HARGA*');
                lines.push(`*${shopName}*`);
                lines.push(`Tanggal: ${todayStr}`);
                lines.push('');
                lines.push('Yth. Seluruh Tim & Kasir Cabang,');
                lines.push('Dengan ini kami sampaikan daftar produk baru yang telah resmi terdaftar pada sistem POS beserta ketetapan harga jualnya:');
                lines.push('');
                list.forEach((p, idx) => {
                    lines.push(`${idx + 1}. *${p.name}*`);
                    lines.push(`   • SKU: ${p.sku || '-'}`);
                    lines.push(`   • Kategori: ${p.category || '-'}`);
                    lines.push(`   • Harga Jual: *${this.formatSharePriceLabel(p)}*`);
                    if (this.shareWaModal.includeReseller && p.reseller_price && parseInt(p.reseller_price, 10) > 0) {
                        const rUnit = String(p.price_unit || 'pcs').toLowerCase();
                        const rText = rUnit === 'gram'
                            ? `${this.formatRupiah(parseInt(p.reseller_price, 10) * 500)} / 500g`
                            : `${this.formatRupiah(p.reseller_price)} / ${rUnit}`;
                        lines.push(`   • Harga Reseller: ${rText}`);
                    }
                    lines.push(`   • Stok Tersedia: ${this.formatStock(p.stock || 0, p.price_unit || 'pcs')}`);
                });
                lines.push('');
                lines.push('Mohon agar seluruh kasir dan staf toko menjadikan daftar harga di atas sebagai acuan transaksi. Apabila terdapat kendala stok atau perbedaan data, harap segera berkoordinasi dengan Admin.');
                lines.push('');
                lines.push('Demikian pemberitahuan ini disampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.');
                lines.push('');
                lines.push('Hormat kami,');
                lines.push(`*Manajemen ${shopTitle}*`);
            } else if (this.shareWaModal.audience === 'internal') {
                lines.push(`*INFO PRODUK BARU & HARGA — ${shopName}*`);
                lines.push('Update daftar produk baru & harga aktif di Kasir:');
                lines.push('');
                list.forEach((p, idx) => {
                    lines.push(`${idx + 1}. *${p.name}* (${p.sku || '-'})`);
                    lines.push(`   • Kategori: ${p.category || '-'}`);
                    lines.push(`   • Harga Jual: *${this.formatSharePriceLabel(p)}*`);
                    if (this.shareWaModal.includeReseller && p.reseller_price && parseInt(p.reseller_price, 10) > 0) {
                        const rUnit = String(p.price_unit || 'pcs').toLowerCase();
                        const rText = rUnit === 'gram'
                            ? `${this.formatRupiah(parseInt(p.reseller_price, 10) * 500)} / 500g`
                            : `${this.formatRupiah(p.reseller_price)} / ${rUnit}`;
                        lines.push(`   • Harga Reseller: ${rText}`);
                    }
                    lines.push(`   • Stok: ${this.formatStock(p.stock || 0, p.price_unit || 'pcs')}`);
                });
                lines.push('');
                lines.push('Mohon dicatat & siap ditawarkan ke pelanggan ya tim 🙏');
            } else {
                lines.push(`Assalamu'alaikum Kak 😊`);
                lines.push(`*READY PRODUK BARU DI ${shopName}* ✨`);
                lines.push('');
                list.forEach((p, idx) => {
                    lines.push(`${idx + 1}. *${p.name}*`);
                    lines.push(`   Harga: *${this.formatSharePriceLabel(p)}*`);
                    if (this.shareWaModal.includeReseller && p.reseller_price && parseInt(p.reseller_price, 10) > 0) {
                        const rUnit = String(p.price_unit || 'pcs').toLowerCase();
                        const rText = rUnit === 'gram'
                            ? `${this.formatRupiah(parseInt(p.reseller_price, 10) * 500)} / 500g`
                            : `${this.formatRupiah(p.reseller_price)} / ${rUnit}`;
                        lines.push(`   Khusus Reseller: ${rText}`);
                    }
                });
                lines.push('');
                lines.push('Stok ready & fresh! Minat langsung balas chat ini ya Kak 🙏');
                if (this.shareWaModal.includeShopLink && this.shareWaModal.shopUrl) {
                    lines.push(`Lihat katalog lengkap: ${this.shareWaModal.shopUrl}`);
                }
            }

            this.shareWaModal.customText = lines.join('\n');
        },

        async copyShareWaText() {
            if (this.selectedShareProducts.length === 0) {
                this.showToast('Pilih minimal 1 produk terlebih dahulu.', 'warning');
                return;
            }
            try {
                await navigator.clipboard.writeText(this.shareWaModal.customText);
                this.showToast('Teks Share WA produk baru berhasil disalin!', 'success');
            } catch (e) {
                this.showToast('Gagal menyalin otomatis. Silakan salin manual dari kotak teks.', 'warning');
            }
        },

        getShareWaUrl() {
            return 'https://wa.me/?text=' + encodeURIComponent(this.shareWaModal.customText || '');
        },

        roundSuggestedPrice(amount) {
            const num = Number(amount) || 0;
            if (num <= 0) return 0;
            return num >= 1000 ? Math.ceil(num / 500) * 500 : Math.ceil(num);
        },

        openDraftWaModal(singleProduct = null) {
            if (singleProduct && singleProduct.id) {
                this.selectedDraftIds = [singleProduct.id];
            } else {
                this.selectedDraftIds = this.draftProducts.map(p => p.id);
            }
            this.showDraftWaModal = true;
        },

        toggleSelectAllDrafts(selectAll) {
            this.selectedDraftIds = selectAll ? this.draftProducts.map(p => p.id) : [];
        },

        toggleDraftSelection(id) {
            if (this.selectedDraftIds.includes(id)) {
                this.selectedDraftIds = this.selectedDraftIds.filter(item => item !== id);
            } else {
                this.selectedDraftIds = [...this.selectedDraftIds, id];
            }
        },

        buildOwnerWaMessage(list) {
            const items = Array.isArray(list) ? list : [];
            if (items.length === 0) {
                return 'Belum ada produk Draft yang dipilih.';
            }
            const lines = [
                '*LAPORAN PRODUK BARU (DRAFT — MENUNGGU HARGA JUAL)*',
                'Halo Owner, berikut daftar produk baru yang sudah tercatat modalnya & mohon penetapan harga jualnya:',
                ''
            ];
            items.forEach((p, idx) => {
                const cost = parseFloat(p.cost_price) || 0;
                const unit = p.price_unit || 'pcs';
                const sugg25 = this.roundSuggestedPrice(cost * 1.25);
                const sugg30 = this.roundSuggestedPrice(cost * 1.30);

                lines.push(`${idx + 1}. *${p.name}*`);
                lines.push(`   • SKU: ${p.sku || '-'}`);
                lines.push(`   • Kategori: ${p.category || '-'}`);
                lines.push(`   • Harga Modal (HPP): ${this.formatRupiah(cost)} / ${unit}`);
                lines.push(`   • Stok Saat Ini: ${this.formatStock(p.stock || 0, unit)}`);
                if (cost > 0) {
                    lines.push(`   • Saran Harga (+25%): ${this.formatRupiah(sugg25)} | (+30%): ${this.formatRupiah(sugg30)}`);
                }
                lines.push('');
            });
            lines.push('Mohon balas dengan harga jual masing-masing produk agar segera kami aktifkan ke Kasir & Katalog. Terima kasih!');
            return lines.join('\n');
        },

        getOwnerWaUrl(list) {
            const msg = this.buildOwnerWaMessage(list);
            let phone = String(this.ownerWhatsapp || '').replace(/\D+/g, '');
            if (phone.startsWith('0')) {
                phone = '62' + phone.slice(1);
            }
            const encoded = encodeURIComponent(msg);
            return phone ? `https://wa.me/${phone}?text=${encoded}` : `https://wa.me/?text=${encoded}`;
        },

        async copyDraftWaMessage() {
            const text = this.buildOwnerWaMessage(this.selectedDraftProducts);
            try {
                await navigator.clipboard.writeText(text);
                this.showToast('Teks laporan WA berhasil disalin!', 'success');
            } catch (e) {
                this.showToast('Gagal menyalin otomatis. Silakan salin manual dari kotak pratinjau.', 'warning');
            }
        },

        async saveOwnerWhatsapp() {
            this.savingOwnerWa = true;
            try {
                const res = await fetch('{{ route("admin.products.owner-whatsapp") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ owner_whatsapp: this.ownerWhatsapp })
                });
                const data = await res.json();
                if (data.success) {
                    this.ownerWhatsapp = data.owner_whatsapp || '';
                    this.showToast(data.message, 'success');
                } else {
                    this.showToast(data.message || 'Gagal menyimpan nomor WA Owner', 'error');
                }
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan saat menyimpan nomor WA Owner', 'error');
            } finally {
                this.savingOwnerWa = false;
            }
        },

        openQuickPriceModal(product) {
            if (!product) return;
            this.quickPriceModal = {
                show: true,
                product: product,
                selling_price: (parseFloat(product.selling_price) || 0) > 0 ? product.selling_price : '',
                reseller_price: product.reseller_price ?? '',
                activate: true,
                activate_shop: false,
                submitting: false,
            };
        },

        applyQuickPriceMargin(pct) {
            const cost = parseFloat(this.quickPriceModal.product?.cost_price) || 0;
            if (cost <= 0) return;
            this.quickPriceModal.selling_price = this.roundSuggestedPrice(cost * (1 + pct / 100));
        },

        async submitQuickPrice() {
            const p = this.quickPriceModal.product;
            if (!p || this.quickPriceModal.submitting) return;
            const sell = parseInt(this.quickPriceModal.selling_price, 10) || 0;
            const cost = parseInt(p.cost_price, 10) || 0;
            if (sell <= 0) {
                this.showToast('Harga jual wajib diisi lebih dari Rp 0!', 'warning');
                return;
            }
            if (sell < cost) {
                this.showToast('Harga jual (' + this.formatRupiah(sell) + ') tidak boleh lebih rendah dari modal (' + this.formatRupiah(cost) + ')!', 'error');
                return;
            }

            this.quickPriceModal.submitting = true;
            try {
                const res = await fetch(`/admin/products/${p.id}/quick-set-price`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        selling_price: sell,
                        reseller_price: this.quickPriceModal.reseller_price !== '' ? parseInt(this.quickPriceModal.reseller_price, 10) : null,
                        activate: Boolean(this.quickPriceModal.activate),
                        activate_shop: Boolean(this.quickPriceModal.activate && this.quickPriceModal.activate_shop),
                    })
                });
                const data = await res.json();
                if (res.ok && data.success && data.product) {
                    const idx = this.products.findIndex(item => item.id === p.id);
                    if (idx !== -1) {
                        this.products[idx] = data.product;
                    }
                    this.selectedDraftIds = this.selectedDraftIds.filter(id => id !== p.id);
                    this.quickPriceModal.show = false;
                    this.showToast(data.message, 'success');
                } else {
                    this.showToast(data.message || 'Gagal menetapkan harga jual', 'error');
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan jaringan', 'error');
            } finally {
                this.quickPriceModal.submitting = false;
            }
        },

        async toggleProductActive(product) {
            try {
                const res = await fetch(`/admin/products/${product.id}/toggle-active`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await res.json();
                if (data.success) {
                    product.is_active = data.is_active;
                    this.showToast(data.message, 'success');
                } else {
                    this.showToast(data.message || 'Gagal mengubah status produk', data.is_draft ? 'warning' : 'error');
                    if (data.is_draft) {
                        this.openQuickPriceModal(product);
                    }
                }
            } catch (err) {
                console.error(err);
                this.showToast('Terjadi kesalahan jaringan', 'error');
            }
        },

        // Toast Helper
        showToast(message, type = 'success') {
            if (window.showToast) {
                window.showToast(message, type);
            } else {
                alert(message);
            }
        },

        // Confirmation Modal State
        confirmModal: {
            show: false,
            title: '',
            message: '',
            onConfirm: null,
            confirmText: 'Ya, Lanjutkan',
            type: 'warning' // 'danger' for delete, 'warning' for save
        },

        showConfirm(title, message, callback, type = 'warning', confirmText = 'Ya, Lanjutkan') {
            this.confirmModal = {
                show: true,
                title: title,
                message: message,
                onConfirm: callback,
                confirmText: confirmText,
                type: type
            };
        },

        executeConfirm() {
            if (this.confirmModal.onConfirm) {
                this.confirmModal.onConfirm();
            }
            this.confirmModal.show = false;
        },

        editProduct(product) {
            this.isEditing = true;
            const isDraft = this.isDraftProduct(product);
            this.newProduct = {
                id: product.id,
                sku: product.sku,
                name: product.name,
                category: product.category,
                cost_price: product.cost_price,
                selling_price: product.selling_price,
                reseller_price: product.reseller_price ?? '',
                price_unit: product.price_unit,
                stock: product.stock,
                weight_grams: product.weight_grams || 500,
                price_tiers: product.price_tiers ? JSON.parse(JSON.stringify(product.price_tiers)) : [],
                is_bundle: product.is_bundle || false,
                is_active: product.is_active !== undefined ? Boolean(product.is_active) : true,
                is_point_eligible: product.is_point_eligible !== undefined ? Boolean(product.is_point_eligible) : true,
                is_draft: isDraft,
                bundle_items: product.bundle_items ? JSON.parse(JSON.stringify(product.bundle_items)).map(item => {
                    const matchedProd = this.products.find(p => p.id === item.product_id);
                    return {
                        product_id: item.product_id,
                        name: matchedProd ? matchedProd.name : '',
                        quantity: item.quantity,
                        showSuggestions: false
                    };
                }) : []
            };
            this.hasPriceTiers = this.newProduct.price_tiers.length > 0;
            // When editing, pre-detect mode: check if cost_price is a round % of selling_price
            if (!isDraft && product.selling_price > 0) {
                const pct = Math.round((product.cost_price / product.selling_price) * 100);
                if (pct > 0 && pct <= 99) {
                    this.costPriceMode = 'pct';
                    this.costPricePct  = pct;
                } else {
                    this.costPriceMode = 'manual';
                }
            } else {
                this.costPriceMode = 'manual';
            }
            this.showProductModal = true;
        },

        dataURItoBlob(dataURI) {
            try {
                const byteString = atob(dataURI.split(',')[1]);
                const mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
                const ab = new ArrayBuffer(byteString.length);
                const ia = new Uint8Array(ab);
                for (let i = 0; i < byteString.length; i++) {
                    ia[i] = byteString.charCodeAt(i);
                }
                return new Blob([ab], {type: mimeString});
            } catch (e) {
                console.error('dataURItoBlob failed:', e);
                return null;
            }
        },

        startCamera() {
            this.capturedPhotoFile = null;
            this.capturedPhotoPreview = '';
            
            navigator.mediaDevices.getUserMedia({ 
                video: { 
                    facingMode: 'environment',
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                } 
            })
            .then(stream => {
                this.cameraStream = stream;
                this.showCamera = true;
                this.$nextTick(() => {
                    const video = document.getElementById('camera_feed');
                    if (video) {
                        video.srcObject = stream;
                    }
                });
            })
            .catch(err => {
                console.error('Error camera:', err);
                this.showToast('Gagal mengakses kamera! Pastikan izin kamera sudah diberikan.', 'error');
            });
        },

        stopCamera() {
            if (this.cameraStream) {
                this.cameraStream.getTracks().forEach(track => track.stop());
                this.cameraStream = null;
            }
            this.showCamera = false;
            const video = document.getElementById('camera_feed');
            if (video) {
                video.srcObject = null;
            }
        },

        capturePhoto() {
            const video = document.getElementById('camera_feed');
            if (!video) return;

            const canvas = document.createElement('canvas');
            const videoWidth = video.videoWidth || 640;
            const videoHeight = video.videoHeight || 480;
            
            const maxDimension = 800;
            let targetWidth = videoWidth;
            let targetHeight = videoHeight;
            if (videoWidth > maxDimension || videoHeight > maxDimension) {
                if (videoWidth > videoHeight) {
                    targetWidth = maxDimension;
                    targetHeight = Math.round((videoHeight / videoWidth) * maxDimension);
                } else {
                    targetHeight = maxDimension;
                    targetWidth = Math.round((videoWidth / videoHeight) * maxDimension);
                }
            }

            canvas.width = targetWidth;
            canvas.height = targetHeight;
            const ctx = canvas.getContext('2d');
            
            ctx.drawImage(video, 0, 0, targetWidth, targetHeight);
            
            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            this.capturedPhotoPreview = dataUrl;
            
            const blob = this.dataURItoBlob(dataUrl);
            if (blob) {
                this.capturedPhotoFile = blob;
                console.log('Photo converted synchronously to Blob, size:', blob.size, 'bytes');
            } else {
                console.warn('Synchronous blob decoding failed, falling back to toBlob');
                canvas.toBlob(b => {
                    if (b) {
                        this.capturedPhotoFile = b;
                    }
                }, 'image/jpeg', 0.85);
            }

            this.stopCamera();
            this.showToast('Foto berhasil diambil!', 'success');
        },

        resetProductForm(keepOpen = false) {
            this.stopCamera();
            this.capturedPhotoFile = null;
            this.capturedPhotoPreview = '';
            
            const defaultCategory = this.categories.length > 0 ? this.categories[0].name : '';
            this.newProduct = { id: null, sku: '', name: '', category: defaultCategory, cost_price: '', selling_price: '', reseller_price: '', price_unit: 'pcs', stock: '', weight_grams: 500, price_tiers: [], is_bundle: false, bundle_items: [], is_active: true, is_point_eligible: true, is_draft: false };
            this.hasPriceTiers = false;
            this.costPriceMode = 'pct';
            this.costPricePct  = 50;
            this.isEditing = false;
            if (!keepOpen) {
                this.showProductModal = false;
            }
            const fileInput = document.getElementById('product_image');
            if (fileInput) fileInput.value = '';
        },

        addPriceTier() {
            this.newProduct.price_tiers.push({ min_qty: '', max_qty: '', price: '' });
        },

        removePriceTier(idx) {
            this.newProduct.price_tiers.splice(idx, 1);
        },

        addBundleItem() {
            if (!this.newProduct.bundle_items) {
                this.newProduct.bundle_items = [];
            }
            this.newProduct.bundle_items.push({ product_id: '', name: '', quantity: 1, showSuggestions: false });
        },

        removeBundleItem(idx) {
            this.newProduct.bundle_items.splice(idx, 1);
        },

        getBundleSuggestions(query) {
            const currentProductId = this.newProduct.id;
            let list = this.products.filter(p => !p.is_bundle && p.id !== currentProductId);
            
            if (!query || query.trim().length === 0) {
                return list.slice(0, 5);
            }
            
            const q = query.toLowerCase().trim();
            return list.filter(p => 
                (p.name && p.name.toLowerCase().includes(q)) || 
                (p.sku && p.sku.toLowerCase().includes(q))
            ).slice(0, 5);
        },

        selectBundleProduct(idx, product) {
            const item = this.newProduct.bundle_items[idx];
            if (item) {
                item.product_id = product.id;
                item.name = product.name;
                item.showSuggestions = false;
            }
        },

        calculateBundleCostPrice() {
            if (!this.newProduct.bundle_items) return 0;
            return this.newProduct.bundle_items.reduce((sum, item) => {
                const prod = this.products.find(p => p.id == item.product_id);
                const cost = prod ? (parseFloat(prod.cost_price) || 0) : 0;
                const qty = parseFloat(item.quantity) || 0;
                return sum + (cost * qty);
            }, 0);
        },

        // Computed effective cost_price (used before submit)
        get effectiveCostPrice() {
            if (this.costPriceMode === 'pct') {
                const sell = parseFloat(this.newProduct.selling_price) || 0;
                return Math.round(sell * (parseFloat(this.costPricePct) || 0) / 100);
            }
            return parseFloat(this.newProduct.cost_price) || 0;
        },

        compressImageJS(file, maxWidth = 800, quality = 0.75) {
            return new Promise((resolve) => {
                if (!file.type.startsWith('image/')) {
                    resolve(file);
                    return;
                }
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = (event) => {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        let width = img.width;
                        let height = img.height;
                        if (width > maxWidth || height > maxWidth) {
                            if (width > height) {
                                height = Math.round((height / width) * maxWidth);
                                width = maxWidth;
                            } else {
                                width = Math.round((width / height) * maxWidth);
                                height = maxWidth;
                            }
                        }
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);
                        canvas.toBlob((blob) => {
                            if (blob) {
                                const originalName = file.name || 'image.jpg';
                                const dotIndex = originalName.lastIndexOf('.');
                                const baseName = dotIndex !== -1 ? originalName.slice(0, dotIndex) : originalName;
                                const newFile = new File([blob], baseName + '.jpg', { type: 'image/jpeg' });
                                resolve(newFile);
                            } else {
                                resolve(file);
                            }
                        }, 'image/jpeg', quality);
                    };
                    img.onerror = () => resolve(file);
                };
                reader.onerror = () => resolve(file);
            });
        },

        async saveProduct() {
            const isDraft = Boolean(this.newProduct.is_draft);
            if (isDraft) {
                this.costPriceMode = 'manual';
                this.newProduct.selling_price = 0;
                this.newProduct.is_active = false;
            } else if (this.costPriceMode === 'pct') {
                // Sync cost_price from mode before validation
                this.newProduct.cost_price = this.effectiveCostPrice;
            }

            const missingSell = !isDraft && (this.newProduct.selling_price === '' || this.newProduct.selling_price === null);
            if (!this.newProduct.name || this.newProduct.cost_price === '' || missingSell || (this.newProduct.stock === '' && !this.newProduct.is_bundle)) {
                this.showToast('Silakan lengkapi semua kolom wajib!', 'warning');
                return;
            }
            if (this.newProduct.is_bundle && (!this.newProduct.bundle_items || this.newProduct.bundle_items.length === 0)) {
                this.showToast('Silakan tambahkan minimal satu produk komponen untuk bundling!', 'warning');
                return;
            }

            // Validasi: Harga jual tidak boleh lebih rendah dari harga modal (kecuali mode Draft)
            const sellPrice = isDraft ? 0 : (parseFloat(this.newProduct.selling_price) || 0);
            const costPrice = parseFloat(this.newProduct.cost_price) || 0;
            if (!isDraft && sellPrice < costPrice) {
                this.showToast('Harga jual (Rp ' + this.formatNumberOnly(sellPrice) + ') tidak boleh lebih rendah dari harga modal (Rp ' + this.formatNumberOnly(costPrice) + ')! Periksa kembali input Anda.', 'error');
                return;
            }

            this.showConfirm(
                isDraft
                    ? (this.isEditing ? 'Simpan Perubahan sebagai Draft?' : 'Simpan Produk Baru sebagai Draft?')
                    : (this.isEditing ? 'Simpan Perubahan Produk?' : 'Tambah Produk Baru?'),
                isDraft
                    ? 'Produk akan disimpan tanpa harga jual (nonaktif di Kasir & /shop) dan siap dikirim laporan modal ke WA Owner.'
                    : (this.isEditing ? 'Apakah Anda yakin ingin menyimpan perubahan pada produk ini?' : 'Apakah Anda yakin ingin menambahkan produk baru ini?'),
                async () => {
                    this.showToast('Mengompresi & mengunggah gambar...', 'info');
                    const formData = new FormData();
                    formData.append('sku', this.newProduct.sku || '');
                    formData.append('name', this.newProduct.name);
                    formData.append('category', this.newProduct.category);
                    formData.append('cost_price', this.newProduct.cost_price);
                    formData.append('selling_price', isDraft ? '0' : this.newProduct.selling_price);
                    formData.append('reseller_price', this.newProduct.reseller_price !== null && this.newProduct.reseller_price !== '' ? this.newProduct.reseller_price : '');
                    formData.append('price_unit', this.newProduct.price_unit);
                    formData.append('stock', this.newProduct.is_bundle ? '0' : this.newProduct.stock);
                    const activeTiers = this.hasPriceTiers ? this.newProduct.price_tiers : [];
                    formData.append('price_tiers', JSON.stringify(activeTiers));
                    formData.append('weight_grams', this.newProduct.weight_grams || 500);
                    formData.append('is_bundle', this.newProduct.is_bundle ? '1' : '0');
                    formData.append('is_active', isDraft ? '0' : (this.newProduct.is_active ? '1' : '0'));
                    formData.append('is_draft', isDraft ? '1' : '0');
                    formData.append('is_point_eligible', this.newProduct.is_point_eligible ? '1' : '0');
                    formData.append('bundle_items', JSON.stringify(this.newProduct.is_bundle ? this.newProduct.bundle_items : []));

                    let rawFile = null;
                    if (this.capturedPhotoFile) {
                        rawFile = this.capturedPhotoFile;
                    } else {
                        const fileInput = document.getElementById('product_image');
                        if (fileInput && fileInput.files[0]) {
                            rawFile = fileInput.files[0];
                        }
                    }

                    if (rawFile) {
                        try {
                            const compressed = await this.compressImageJS(rawFile);
                            formData.append('image', compressed, compressed.name || 'photo.jpg');
                        } catch (e) {
                            console.error('JS Compression failed:', e);
                            formData.append('image', rawFile);
                        }
                    }

                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    const url = this.isEditing ? `/admin/products/${this.newProduct.id}` : '/admin/products';

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (this.isEditing) {
                                const idx = this.products.findIndex(p => p.id === this.newProduct.id);
                                if (idx !== -1) {
                                    this.products[idx] = data.product;
                                }
                                this.resetProductForm(false);
                            } else {
                                this.products.push(data.product);
                                this.resetProductForm(true); // Keep modal open for faster entry of next products
                            }
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal menyimpan produk. Pastikan SKU unik, harga/stok numerik, dan format gambar valid.', 'error');
                    });
                },
                'warning',
                'Ya, Simpan'
            );
        },

        deleteProduct(id) {
            this.showConfirm(
                'Hapus Produk?',
                'Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

                    fetch(`/admin/products/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.products = this.products.filter(p => p.id !== id);
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal menghapus produk.', 'error');
                    });
                },
                'danger',
                'Ya, Hapus'
            );
        },

        addCashier() {
            if (!this.newCashier.name || !this.newCashier.email || !this.newCashier.password || !this.newCashier.branch) {
                this.showToast('Silakan lengkapi semua kolom!', 'warning');
                return;
            }

            this.showConfirm(
                'Daftarkan Kasir Baru?',
                'Apakah Anda yakin ingin mendaftarkan akun kasir baru ini?',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

                    fetch('/admin/cashiers', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.newCashier)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.cashiers.push(data.cashier);
                            this.newCashier = { name: '', email: '', password: '', branch: 'Pusat Cianjur' };
                            this.showCashierModal = false;
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal mendaftarkan kasir. Pastikan email belum terdaftar.', 'error');
                    });
                },
                'warning',
                'Ya, Daftarkan'
            );
        },

        editCashier(c) {
            this.isEditingCashier = true;
            this.editingCashierId = c.id;
            this.newCashier = { name: c.name, email: c.email, password: '', branch: c.branch };
            this.showCashierModal = true;
        },

        updateCashier() {
            if (!this.newCashier.name || !this.newCashier.email || !this.newCashier.branch) {
                this.showToast('Nama, email, dan cabang wajib diisi!', 'warning');
                return;
            }

            this.showConfirm(
                'Simpan Perubahan Kasir?',
                'Apakah Anda yakin ingin memperbarui data akun kasir ini?',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

                    fetch(`/admin/cashiers/${this.editingCashierId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.newCashier)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const index = this.cashiers.findIndex(c => c.id === this.editingCashierId);
                            if (index !== -1) {
                                const lastActive = this.cashiers[index].lastActive;
                                this.cashiers[index] = data.cashier;
                                this.cashiers[index].lastActive = lastActive;
                            }
                            this.newCashier = { name: '', email: '', password: '', branch: 'Pusat Cianjur' };
                            this.showCashierModal = false;
                            this.isEditingCashier = false;
                            this.editingCashierId = null;
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal memperbarui kasir.', 'error');
                    });
                },
                'warning',
                'Ya, Simpan'
            );
        },

        deleteCashier(id) {
            this.showConfirm(
                'Hapus Akun Kasir?',
                'Apakah Anda yakin ingin menghapus akun kasir ini? Kasir tidak akan dapat masuk ke sistem lagi.',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

                    fetch(`/admin/cashiers/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.cashiers = this.cashiers.filter(c => c.id !== id);
                            this.showToast(data.message, 'success');
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast('Gagal menghapus akun kasir.', 'error');
                    });
                },
                'danger',
                'Ya, Hapus'
            );
        },

        impersonateUser(id, name) {
            this.showConfirm(
                'Masuk Sebagai ' + name + '?',
                'Apakah Anda yakin ingin masuk ke akun kasir ' + name + '? Anda akan diarahkan ke dashboard kasir.',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/impersonate/${id}`;
                    
                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = csrfToken;
                    
                    form.appendChild(tokenInput);
                    document.body.appendChild(form);
                    form.submit();
                },
                'warning',
                'Ya, Masuk'
            );
        },

        editCategory(category) {
            this.isEditingCategory = true;
            this.newCategory = {
                id: category.id,
                name: category.name
            };
            this.showCategoryModal = true;
        },

        resetCategoryForm() {
            this.newCategory = { id: null, name: '' };
            this.isEditingCategory = false;
            this.showCategoryModal = false;
        },

        saveCategory() {
            if (!this.newCategory.name.trim()) {
                this.showToast('Silakan masukkan nama kategori!', 'warning');
                return;
            }

            this.showConfirm(
                this.isEditingCategory ? 'Simpan Perubahan Kategori?' : 'Tambah Kategori Baru?',
                this.isEditingCategory ? 'Apakah Anda yakin ingin menyimpan perubahan pada kategori ini?' : 'Apakah Anda yakin ingin menambahkan kategori baru ini?',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    const url = this.isEditingCategory ? `/admin/categories/${this.newCategory.id}` : '/admin/categories';
                    const method = this.isEditingCategory ? 'PUT' : 'POST';

                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ name: this.newCategory.name })
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (this.isEditingCategory) {
                                const idx = this.categories.findIndex(c => c.id === this.newCategory.id);
                                if (idx !== -1) {
                                    // Update products list locally to match renamed category
                                    const oldName = this.categories[idx].name;
                                    this.products.forEach(p => {
                                        if (p.category === oldName) p.category = data.category.name;
                                    });

                                    this.categories[idx] = data.category;
                                }
                            } else {
                                this.categories.push(data.category);
                            }
                            this.resetCategoryForm();
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal menyimpan kategori. Pastikan nama kategori unik.', 'error');
                    });
                },
                'warning',
                'Ya, Simpan'
            );
        },

        deleteCategory(id) {
            const category = this.categories.find(c => c.id === id);
            if (!category) return;

            this.showConfirm(
                'Hapus Kategori?',
                'Apakah Anda yakin ingin menghapus kategori \'' + category.name + '\'? Tindakan ini tidak dapat dibatalkan.',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');

                    fetch(`/admin/categories/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.categories = this.categories.filter(c => c.id !== id);
                            this.showToast(data.message, 'success');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal menghapus kategori.', 'error');
                    });
                },
                'danger',
                'Ya, Hapus'
            );
        },

        get filteredWholesaleCustomers() {
            if (!this.wholesaleForm.customer_name || !this.wholesaleForm.customer_name.trim()) {
                return this.wholesaleCustomersList.slice(0, 10);
            }
            const q = this.wholesaleForm.customer_name.toLowerCase().trim();
            return this.wholesaleCustomersList.filter(c => 
                (c.name && c.name.toLowerCase().includes(q)) || 
                (c.phone && c.phone.includes(q))
            ).slice(0, 10);
        },

        get activeCustomerDebt() {
            if (!this.wholesaleForm.customer_name || !this.wholesaleForm.customer_name.trim()) return null;
            const q = this.wholesaleForm.customer_name.toLowerCase().trim();
            return this.wholesaleCustomersList.find(c => c.name.toLowerCase().trim() === q) || null;
        },

        selectWholesaleCustomer(customer) {
            this.wholesaleForm.customer_name = customer.name;
            if (customer.phone) {
                this.wholesaleForm.customer_phone = customer.phone;
            }
            this.customerSuggestionsOpen = false;
            this.loadWholesaleCustomerMemory(customer.name);
        },

        async loadWholesaleCustomerMemory(customerName) {
            const key = (customerName || '').trim().toLowerCase();
            if (!key) {
                this.wholesalePriceMemories = {};
                this.applyMemoryToExistingWholesaleItems();
                return;
            }

            if (this.wholesalePriceMemoryCache[key]) {
                this.wholesalePriceMemories = this.wholesalePriceMemoryCache[key];
                this.applyMemoryToExistingWholesaleItems();
                return;
            }

            try {
                const res = await fetch(`{{ route('admin.wholesale.price-memory') }}?customer_name=${encodeURIComponent(customerName.trim())}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.success) {
                    const mems = data.memories || {};
                    this.wholesalePriceMemoryCache[key] = mems;
                    if ((this.wholesaleForm.customer_name || '').trim().toLowerCase() === key) {
                        this.wholesalePriceMemories = mems;
                        this.applyMemoryToExistingWholesaleItems();
                    }
                }
            } catch (e) {
                console.error('Gagal memuat memori harga wholesale:', e);
            }
        },

        resolveWholesaleItemPrice(productName, targetUnit, fallbackMasterPrice) {
            const prodKey = (productName || '').trim().toLowerCase();
            const mem = prodKey ? this.wholesalePriceMemories[prodKey] : null;
            if (mem && parseFloat(mem.last_selling_price) > 0) {
                let price = parseFloat(mem.last_selling_price);
                const memUnit = (mem.price_unit || '').trim().toLowerCase();
                const tgtUnit = (targetUnit || '').trim().toLowerCase();

                if (memUnit === 'kg' && ['gram', 'gr', 'g'].includes(tgtUnit)) {
                    price = Math.round(price / 1000);
                } else if (['gram', 'gr', 'g'].includes(memUnit) && tgtUnit === 'kg') {
                    price = Math.round(price * 1000);
                }

                return { price: price, source: 'customer_memory' };
            }

            return { price: fallbackMasterPrice, source: 'master' };
        },

        applyMemoryToExistingWholesaleItems() {
            this.wholesaleForm.items.forEach((item) => {
                if (!item.name || !item.name.trim() || item.price_source === 'manual') return;
                const prod = (this.products || []).find(p => (p.name || '').trim().toLowerCase() === item.name.trim().toLowerCase());
                let masterFallback = parseFloat(item.selling_price) || 0;
                if (prod) {
                    const baseU = (prod.price_unit || '').toLowerCase();
                    const curU  = (item.price_unit || '').toLowerCase();
                    if (baseU === 'gram' && curU === 'kg') {
                        masterFallback = Math.round((parseFloat(prod.selling_price) || 0) * 1000);
                    } else if (baseU === 'kg' && ['gram', 'gr', 'g'].includes(curU)) {
                        masterFallback = Math.round((parseFloat(prod.selling_price) || 0) / 1000);
                    } else {
                        masterFallback = parseFloat(prod.selling_price) || 0;
                    }
                }
                const resolved = this.resolveWholesaleItemPrice(item.name, item.price_unit, masterFallback);
                item.selling_price = resolved.price;
                item.price_source  = resolved.source;
            });
        },

        shareWholesaleToWa() {
            if (!this.wholesaleForm.customer_name.trim()) {
                this.showToast('Nama pelanggan wajib diisi untuk share WA!', 'warning');
                return;
            }
            
            const today = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            let msg = `*NOTA PENJUALAN PARTAI - PUSAT KURMA*\n`;
            msg += `--------------------------------------\n`;
            msg += `*Pelanggan:* ${this.wholesaleForm.customer_name}\n`;
            msg += `*Tanggal:* ${today}\n`;
            msg += `*Status Bayar:* ${this.wholesaleForm.payment_method.toUpperCase()}\n`;
            msg += `--------------------------------------\n\n`;
            
            msg += `*RINCIAN BARANG:*\n`;
            let subtotal = 0;
            this.wholesaleForm.items.forEach((item, idx) => {
                if (!item.name) return;
                let displayQty = parseFloat(item.qty) || 0;
                let displayUnit = item.price_unit || 'pcs';
                let displayPrice = parseFloat(item.selling_price) || 0;

                if (displayUnit.toLowerCase() === 'gram') {
                    displayQty = parseFloat((displayQty / 1000).toFixed(3));
                    displayUnit = 'kg';
                    displayPrice = Math.round(displayPrice * 1000);
                }

                const itemSub = Math.round((parseFloat(item.selling_price) || 0) * (parseFloat(item.qty) || 0));
                subtotal += itemSub;
                msg += `${idx + 1}. *${item.name}* : ${displayQty} ${displayUnit} x ${this.formatRupiah(displayPrice)} = ${this.formatRupiah(itemSub)}\n`;
            });
            msg += `--------------------------------------\n`;
            msg += `*Subtotal:* ${this.formatRupiah(subtotal)}\n`;
            
            const disc = parseFloat(this.wholesaleForm.discount) || 0;
            if (disc > 0) {
                msg += `*Diskon:* -${this.formatRupiah(disc)}\n`;
            }
            
            const ship = parseFloat(this.wholesaleForm.shipping_cost) || 0;
            if (ship > 0) {
                msg += `*Ongkir:* ${this.formatRupiah(ship)}\n`;
            }
            
            const grand = Math.max(0, subtotal - disc + ship);
            msg += `*TOTAL TAGIHAN:* *${this.formatRupiah(grand)}*\n`;
            
            const pay = parseFloat(this.wholesaleForm.paymentReceived) || 0;
            if (pay > 0) {
                msg += `*DP / Uang Diterima:* ${this.formatRupiah(pay)}\n`;
                const rem = Math.max(0, grand - pay);
                if (rem > 0) {
                    msg += `*Sisa Tagihan:* *${this.formatRupiah(rem)}*\n`;
                }
            }
            
            msg += `\n*Pembayaran dapat ditransfer ke rekening resmi kami:*\n`;
            msg += `- Bank Mandiri: 182-000-888-9990 a/n Pusat Kurma Indonesia\n`;
            msg += `- Bank BCA: 379-000-777-1110 a/n Rizky Wijaya\n\n`;
            msg += `_Terima kasih atas orderan partai Anda!_`;
            
            let phone = this.wholesaleForm.customer_phone ? this.wholesaleForm.customer_phone.replace(/[^0-9]/g, '') : '';
            let url = '';
            if (phone) {
                if (phone.startsWith('0')) {
                    phone = '62' + phone.slice(1);
                }
                url = `https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(msg)}`;
            } else {
                url = `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`;
            }
            window.open(url, '_blank');
        },

        addWholesaleItem() {
            this.wholesaleForm.items.push({
                product_id: null,
                name: '',
                qty: 1,
                price_unit: 'pcs',
                selling_price: '',
                cost_price: '',
                price_source: '',
                showSuggestions: false,
                activeSuggestionIndex: -1
            });
            this.$nextTick(() => {
                const inputs = document.querySelectorAll('.product-search-input');
                if (inputs.length > 0) {
                    inputs[inputs.length - 1].focus();
                }
            });
        },

        removeWholesaleItem(idx) {
            this.wholesaleForm.items.splice(idx, 1);
            if (this.wholesaleForm.items.length === 0) {
                this.addWholesaleItem();
            }
        },

        getWholesaleSuggestions(query) {
            if (!query || query.trim().length < 2) return [];
            const q = query.toLowerCase().trim();
            return this.products.filter(p => 
                !this.isDraftProduct(p) && (
                    (p.name && p.name.toLowerCase().includes(q)) || 
                    (p.sku && p.sku.toLowerCase().includes(q))
                )
            ).sort((a, b) => {
                const aName = (a.name || '').toLowerCase();
                const bName = (b.name || '').toLowerCase();
                const aExact = aName === q;
                const bExact = bName === q;
                if (aExact !== bExact) return bExact ? 1 : -1;

                const aStart = aName.startsWith(q);
                const bStart = bName.startsWith(q);
                if (aStart !== bStart) return bStart ? 1 : -1;

                return aName.length - bName.length;
            }).slice(0, 8);
        },

        selectWholesaleProduct(idx, product) {
            const item = this.wholesaleForm.items[idx];
            if (item) {
                item.product_id = product.id;
                item.name = product.name;
                item.base_unit = product.price_unit || 'pcs';
                
                // Jika satuan dasar adalah gram, defaultkan ke kg untuk transaksi partai
                let masterSellingPrice = 0;
                if ((product.price_unit || '').toLowerCase() === 'gram') {
                    item.price_unit = 'kg';
                    masterSellingPrice = Math.round((parseFloat(product.selling_price) || 0) * 1000);
                    item.cost_price = product.cost_price ? Math.round(parseFloat(product.cost_price) * 1000) : '';
                } else {
                    item.price_unit = product.price_unit || 'pcs';
                    masterSellingPrice = product.selling_price;
                    item.cost_price = product.cost_price;
                }

                // Prioritas 1: Memori harga jual terakhir pelanggan ini; Prioritas 2: Harga jual master produk
                const resolved = this.resolveWholesaleItemPrice(product.name, item.price_unit, masterSellingPrice);
                item.selling_price = resolved.price;
                item.price_source  = resolved.source;
                
                item.showSuggestions = false;
                item.activeSuggestionIndex = -1;
            }
        },

        toggleWholesaleItemUnit(idx) {
            const item = this.wholesaleForm.items[idx];
            if (!item) return;
            const currentUnit = (item.price_unit || '').toLowerCase();
            if (currentUnit === 'kg') {
                item.price_unit = 'gram';
                if (item.selling_price) item.selling_price = Math.round(parseFloat(item.selling_price) / 1000);
                if (item.cost_price) item.cost_price = Math.round(parseFloat(item.cost_price) / 1000);
                if (item.qty) item.qty = Math.round(parseFloat(item.qty) * 1000);
            } else if (currentUnit === 'gram') {
                item.price_unit = 'kg';
                if (item.selling_price) item.selling_price = Math.round(parseFloat(item.selling_price) * 1000);
                if (item.cost_price) item.cost_price = Math.round(parseFloat(item.cost_price) * 1000);
                if (item.qty) item.qty = parseFloat((parseFloat(item.qty) / 1000).toFixed(3));
            }
        },

        navigateSuggestions(idx, dir) {
            const item = this.wholesaleForm.items[idx];
            const suggestions = this.getWholesaleSuggestions(item.name);
            if (suggestions.length === 0) return;
            
            if (item.activeSuggestionIndex === undefined || item.activeSuggestionIndex === null) {
                item.activeSuggestionIndex = -1;
            }
            
            let newIdx = item.activeSuggestionIndex + dir;
            if (newIdx < 0) newIdx = suggestions.length - 1;
            if (newIdx >= suggestions.length) newIdx = 0;
            
            item.activeSuggestionIndex = newIdx;
        },

        selectActiveSuggestion(idx) {
            const item = this.wholesaleForm.items[idx];
            const suggestions = this.getWholesaleSuggestions(item.name);
            
            if (item.activeSuggestionIndex !== undefined && item.activeSuggestionIndex >= 0 && item.activeSuggestionIndex < suggestions.length) {
                this.selectWholesaleProduct(idx, suggestions[item.activeSuggestionIndex]);
            } else if (suggestions.length > 0) {
                this.selectWholesaleProduct(idx, suggestions[0]);
            }
            item.activeSuggestionIndex = -1;
        },

        calculateWholesaleSubtotal() {
            return this.wholesaleForm.items.reduce((sum, item) => {
                const qty = parseFloat(item.qty) || 0;
                const price = parseFloat(item.selling_price) || 0;
                return sum + (qty * price);
            }, 0);
        },

        calculateWholesaleGrandTotal() {
            const subtotal = this.calculateWholesaleSubtotal();
            const discount = parseFloat(this.wholesaleForm.discount) || 0;
            const shipping = parseFloat(this.wholesaleForm.shipping_cost) || 0;
            return Math.max(0, subtotal - discount + shipping);
        },

        calculateWholesaleRemaining() {
            const grandTotal = this.calculateWholesaleGrandTotal();
            const received = parseFloat(this.wholesaleForm.paymentReceived) || 0;
            return grandTotal - received;
        },

        saveWholesale() {
            if (!this.wholesaleForm.customer_name.trim()) {
                this.showToast('Nama pelanggan wajib diisi!', 'warning');
                return;
            }
            if (this.wholesaleForm.items.length === 0 || !this.wholesaleForm.items[0].name.trim()) {
                this.showToast('Minimal harus ada 1 barang dengan nama yang terisi!', 'warning');
                return;
            }

            if (this.isSubmittingWholesale) {
                this.showToast('Nota partai sedang disimpan, mohon tunggu...', 'warning');
                return;
            }

            this.showConfirm(
                'Simpan & Cetak Nota?',
                'Apakah Anda yakin ingin menyimpan transaksi partai ini dan mencetak nota?',
                () => {
                    if (this.isSubmittingWholesale) return;
                    this.isSubmittingWholesale = true;
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    
                    const itemsData = this.wholesaleForm.items
                        .filter(item => item.name.trim() !== '')
                        .map(item => ({
                            product_id: item.product_id || null,
                            name: item.name,
                            qty: parseFloat(item.qty) || 1,
                            price_unit: item.price_unit,
                            selling_price: parseInt(item.selling_price) || 0,
                            cost_price: item.cost_price !== '' ? parseInt(item.cost_price) : 0
                        }));

                    const payload = {
                        customer_name: this.wholesaleForm.customer_name,
                        customer_phone: this.wholesaleForm.customer_phone,
                        transaction_date: this.wholesaleForm.transaction_date,
                        payment_method: this.wholesaleForm.payment_method,
                        discount: parseInt(this.wholesaleForm.discount) || 0,
                        shipping_cost: parseInt(this.wholesaleForm.shipping_cost) || 0,
                        payment_received: parseInt(this.wholesaleForm.paymentReceived) || 0,
                        skip_stock_deduction: !!this.wholesaleForm.skip_stock_deduction,
                        items: itemsData
                    };

                    fetch('/admin/wholesale-transactions', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(async response => {
                        let data = {};
                        try {
                            data = await response.json();
                        } catch (e) {
                            data = { success: false, message: 'Respon server tidak valid (' + response.status + ')' };
                        }
                        if (!response.ok) {
                            throw data;
                        }
                        return data;
                    })
                    .then(data => {
                        this.isSubmittingWholesale = false;
                        if (data.success) {
                            this.showToast(data.message, 'success');
                            const savedCustKey = (this.wholesaleForm.customer_name || '').trim().toLowerCase();
                            if (savedCustKey && this.wholesalePriceMemoryCache[savedCustKey]) {
                                delete this.wholesalePriceMemoryCache[savedCustKey];
                            }
                            this.wholesalePriceMemories = {};
                            
                            // Reset form
                            this.wholesaleForm = {
                                customer_name: '',
                                customer_phone: '',
                                transaction_date: '',
                                payment_method: 'Tunai',
                                discount: '',
                                shipping_cost: '',
                                paymentReceived: '',
                                skip_stock_deduction: false,
                                items: [
                                    { name: '', qty: 1, price_unit: 'pcs', selling_price: '', cost_price: '', price_source: '', showSuggestions: false, activeSuggestionIndex: -1 }
                                ]
                            };

                            const printUrl = `/admin/wholesale-transactions/${data.transaction.id}/print`;
                            window.open(printUrl, '_blank');
                        } else {
                            this.showToast(data.message || 'Gagal menyimpan transaksi partai.', 'error');
                        }
                    })
                    .catch(err => {
                        this.isSubmittingWholesale = false;
                        console.error(err);
                        let errMsg = err.message || 'Gagal menyimpan transaksi partai.';
                        if (err.errors && typeof err.errors === 'object') {
                            const vals = Object.values(err.errors).flat();
                            if (vals.length > 0) errMsg = vals[0];
                        }
                        this.showToast(errMsg, 'error');
                    });
                },
                'warning',
                'Ya, Simpan'
            );
        },

        markWholesalePaid(trxId) {
            this.showConfirm(
                'Tandai Lunas?',
                'Apakah Anda yakin ingin menandai transaksi partai ini sebagai LUNAS?',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    fetch(`/admin/transactions/${trxId}/mark-as-paid`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal memperbarui status pembayaran.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.showToast(data.message, 'success');
                            const statusEl = document.getElementById('wholesale-status-' + trxId);
                            if (statusEl) {
                                statusEl.innerHTML = '<span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Lunas</span>';
                            }
                            const btnEl = document.getElementById('wholesale-action-btn-' + trxId);
                            if (btnEl) {
                                btnEl.innerHTML = '';
                            }
                            if (typeof this.fetchReceivables === 'function') {
                                this.fetchReceivables();
                            }
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal memperbarui status pembayaran.', 'error');
                    });
                },
                'warning',
                'Ya, Lunas'
            );
        },

        deleteWholesaleTransaction(trxId) {
            this.showConfirm(
                'Hapus Transaksi Partai?',
                'Apakah Anda yakin ingin menghapus transaksi partai ini secara permanen? Stok produk akan otomatis dikembalikan ke inventori.',
                () => {
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    fetch(`/admin/transactions/${trxId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal menghapus transaksi.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.showToast(data.message, 'success');
                            setTimeout(() => location.reload(), 1000);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Gagal menghapus transaksi.', 'error');
                    });
                },
                'danger',
                'Ya, Hapus & Kembalikan Stok'
            );
        },

        openEditWholesaleModal(trxId) {
            this.editWholesaleForm.id = trxId;
            this.editWholesaleForm.loading = true;
            this.showEditWholesaleModal = true;

            fetch(`/admin/wholesale-transactions/${trxId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const trx = data.transaction;
                        this.editWholesaleForm.transaction_code = trx.transaction_code;
                        this.editWholesaleForm.transaction_date = trx.transaction_date || '';
                        this.editWholesaleForm.customer_name = trx.customer_name;
                        this.editWholesaleForm.customer_phone = trx.customer_phone || '';
                        this.editWholesaleForm.payment_method = trx.payment_method || 'Tunai';
                        this.editWholesaleForm.original_payment_method = trx.payment_method || 'Tunai';
                        this.editWholesaleForm.discount = trx.discount || '';
                        this.editWholesaleForm.shipping_cost = trx.shipping_cost || '';
                        this.editWholesaleForm.paymentReceived = (trx.payment_method === 'Piutang / Tempo') ? (data.dp_amount || 0) : 0;
                        this.editWholesaleForm.skip_stock_deduction = !!trx.skip_stock_deduction;
                        this.editWholesaleForm.items = data.items.map(item => ({
                            product_id: item.product_id || null,
                            original_product_id: item.product_id || null,
                            original_name: item.name,
                            current_product_name: item.current_product_name || null,
                            cost_source: item.cost_source || '',
                            name: item.name,
                            qty: item.qty,
                            price_unit: item.price_unit,
                            base_unit: item.base_unit || item.price_unit,
                            selling_price: item.selling_price,
                            cost_price: item.cost_price || '',
                            showSuggestions: false,
                            activeSuggestionIndex: -1
                        }));
                        if (this.editWholesaleForm.items.length === 0) {
                            this.addEditWholesaleItem();
                        }
                    } else {
                        this.showToast(data.message || 'Gagal memuat detail nota.', 'error');
                        this.showEditWholesaleModal = false;
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Gagal menghubungi server.', 'error');
                    this.showEditWholesaleModal = false;
                })
                .finally(() => {
                    this.editWholesaleForm.loading = false;
                });
        },

        addEditWholesaleItem() {
            this.editWholesaleForm.items.push({
                product_id: null,
                original_product_id: null,
                original_name: '',
                current_product_name: null,
                cost_source: '',
                name: '',
                qty: 1,
                price_unit: 'pcs',
                base_unit: 'pcs',
                selling_price: '',
                cost_price: '',
                showSuggestions: false,
                activeSuggestionIndex: -1
            });
        },

        removeEditWholesaleItem(idx) {
            this.editWholesaleForm.items.splice(idx, 1);
            if (this.editWholesaleForm.items.length === 0) {
                this.addEditWholesaleItem();
            }
        },

        selectEditWholesaleProduct(idx, product) {
            const item = this.editWholesaleForm.items[idx];
            if (item) {
                item.product_id = product.id;
                item.current_product_name = product.name;
                item.cost_source = 'master';
                item.name = product.name;
                item.base_unit = product.price_unit || 'pcs';

                if ((product.price_unit || '').toLowerCase() === 'gram') {
                    item.price_unit = 'kg';
                    item.selling_price = Math.round((parseFloat(product.selling_price) || 0) * 1000);
                    item.cost_price = product.cost_price ? Math.round(parseFloat(product.cost_price) * 1000) : '';
                } else {
                    item.price_unit = product.price_unit || 'pcs';
                    item.selling_price = product.selling_price;
                    item.cost_price = product.cost_price;
                }

                item.showSuggestions = false;
                item.activeSuggestionIndex = -1;
            }
        },

        toggleEditWholesaleItemUnit(idx) {
            const item = this.editWholesaleForm.items[idx];
            if (!item) return;
            const currentUnit = (item.price_unit || '').toLowerCase();
            if (currentUnit === 'kg') {
                item.price_unit = 'gram';
                if (item.selling_price) item.selling_price = Math.round(parseFloat(item.selling_price) / 1000);
                if (item.cost_price) item.cost_price = Math.round(parseFloat(item.cost_price) / 1000);
                if (item.qty) item.qty = Math.round(parseFloat(item.qty) * 1000);
            } else if (currentUnit === 'gram') {
                item.price_unit = 'kg';
                if (item.selling_price) item.selling_price = Math.round(parseFloat(item.selling_price) * 1000);
                if (item.cost_price) item.cost_price = Math.round(parseFloat(item.cost_price) * 1000);
                if (item.qty) item.qty = parseFloat((parseFloat(item.qty) / 1000).toFixed(3));
            }
        },

        calculateEditWholesaleSubtotal() {
            return this.editWholesaleForm.items.reduce((sum, item) => {
                const qty = parseFloat(item.qty) || 0;
                const price = parseFloat(item.selling_price) || 0;
                return sum + (qty * price);
            }, 0);
        },

        calculateEditWholesaleGrandTotal() {
            const subtotal = this.calculateEditWholesaleSubtotal();
            const discount = parseFloat(this.editWholesaleForm.discount) || 0;
            const shipping = parseFloat(this.editWholesaleForm.shipping_cost) || 0;
            return Math.max(0, subtotal - discount + shipping);
        },

        calculateEditWholesaleCost() {
            return (this.editWholesaleForm.items || []).reduce((sum, item) => {
                const qty = parseFloat(item.qty) || 0;
                const cost = parseFloat(item.cost_price) || 0;
                return sum + Math.round(qty * cost);
            }, 0);
        },

        calculateEditWholesaleProfit() {
            const revenue = this.calculateEditWholesaleGrandTotal();
            const cost = this.calculateEditWholesaleCost();
            return revenue - cost;
        },

        submitUpdateWholesale() {
            if (!this.editWholesaleForm.customer_name.trim()) {
                this.showToast('Nama pelanggan wajib diisi!', 'warning');
                return;
            }
            const validItems = this.editWholesaleForm.items.filter(i => i.name && i.name.trim() !== '');
            if (validItems.length === 0) {
                this.showToast('Minimal harus ada 1 barang terisi!', 'warning');
                return;
            }

            this.showConfirm(
                'Perbarui Nota Partai?',
                'Apakah Anda yakin ingin menyimpan perubahan nota partai ini? Stok dan nominal tagihan akan disinkronkan otomatis.',
                () => {
                    this.editWholesaleForm.saving = true;
                    const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                    const payload = {
                        customer_name: this.editWholesaleForm.customer_name,
                        customer_phone: this.editWholesaleForm.customer_phone,
                        transaction_date: this.editWholesaleForm.transaction_date,
                        payment_method: this.editWholesaleForm.payment_method,
                        discount: parseInt(this.editWholesaleForm.discount) || 0,
                        shipping_cost: parseInt(this.editWholesaleForm.shipping_cost) || 0,
                        payment_received: this.editWholesaleForm.payment_method === 'Piutang / Tempo'
                            ? (parseInt(this.editWholesaleForm.paymentReceived) || 0)
                            : this.calculateEditWholesaleGrandTotal(),
                        skip_stock_deduction: !!this.editWholesaleForm.skip_stock_deduction,
                        items: validItems.map(item => ({
                            product_id: item.product_id || null,
                            name: item.name,
                            qty: parseFloat(item.qty) || 1,
                            price_unit: item.price_unit,
                            selling_price: parseInt(item.selling_price) || 0,
                            cost_price: item.cost_price !== '' ? parseInt(item.cost_price) : 0
                        }))
                    };

                    fetch(`/admin/wholesale-transactions/${this.editWholesaleForm.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.showToast(data.message, 'success');
                            this.showEditWholesaleModal = false;
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            this.showToast(data.message || 'Gagal memperbarui nota.', 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast(err.message || 'Terjadi kesalahan sistem.', 'error');
                    })
                    .finally(() => {
                        this.editWholesaleForm.saving = false;
                    });
                },
                'warning',
                'Ya, Simpan Perubahan'
            );
        }
            };
        }
    </script>
    <div x-data="adminDashboardState()" class="max-w-full overflow-hidden">

        <div class="w-full min-w-0">
            <!-- 1. INVENTORY TAB CONTENT -->
            <div x-show="activeTab === 'inventory'" class="flex flex-col gap-6">
            
            <!-- Tab Controls -->
            <div class="flex justify-between items-center w-full">
                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 w-full sm:w-auto">
                    <!-- Tambah Produk (Full width on mobile, rightmost on desktop) -->
                    <button type="button"
                            @click="resetProductForm(); showProductModal = true"
                            class="col-span-2 sm:col-span-1 order-1 sm:order-3 px-4 sm:px-5 py-2.5 sm:py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-xs sm:text-sm transition duration-150 flex items-center justify-center gap-2 shadow-md shadow-emerald-700/10 active:scale-95 text-center">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Tambah Produk</span>
                    </button>

                    <!-- Diagnosa Harga (Left 50% on mobile) -->
                    <button type="button"
                            @click="showDiagnoseModal = true"
                            :class="anomalyProducts.length > 0 ? 'bg-rose-50 border-2 border-rose-400 text-rose-700 hover:bg-rose-100 shadow-rose-600/10' : 'bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100'"
                            class="col-span-1 order-2 sm:order-1 px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl font-bold text-xs sm:text-sm transition duration-150 flex items-center justify-center gap-1.5 sm:gap-2 shadow-sm active:scale-95 text-center">
                        <svg class="h-4 w-4 shrink-0" :class="anomalyProducts.length > 0 ? 'text-rose-600' : 'text-slate-500'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Diagnosa Harga</span>
                        <template x-if="anomalyProducts.length > 0">
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black bg-rose-600 text-white shrink-0" x-text="anomalyProducts.length"></span>
                        </template>
                    </button>

                    <!-- Share WA Produk Baru -->
                    <button type="button"
                            @click="openShareWaModal()"
                            class="col-span-2 sm:col-span-1 order-2 sm:order-2 px-3 sm:px-4 py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs sm:text-sm transition duration-150 flex items-center justify-center gap-1.5 sm:gap-2 shadow-md shadow-emerald-600/20 active:scale-95 text-center">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Share WA Produk Baru</span>
                        <template x-if="recentNewProducts.length > 0">
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black bg-white/25 text-white shrink-0" x-text="recentNewProducts.length"></span>
                        </template>
                    </button>

                    <!-- Upload Foto AI (Right 50% on mobile) -->
                    <a href="{{ route('admin.products.fast-upload') }}"
                       class="col-span-1 order-3 sm:order-2 px-3 sm:px-5 py-2.5 sm:py-3 bg-violet-600 hover:bg-violet-700 text-white rounded-xl font-bold text-xs sm:text-sm transition duration-150 flex items-center justify-center gap-1.5 sm:gap-2 shadow-md shadow-violet-600/20 active:scale-95 text-center">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                        <span>Upload Foto AI</span>
                    </a>
                </div>
            </div>

            <!-- Alert Banner jika ada anomali harga jual < modal -->
            <template x-if="anomalyProducts.length > 0">
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm animate-fadeIn">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-black text-lg shrink-0">
                            <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-rose-900 text-sm">
                                Peringatan Diagnosa: Terdeteksi <span class="underline" x-text="anomalyProducts.length + ' Produk'"></span> dengan Harga Jual di Bawah Harga Modal!
                            </h4>
                            <p class="text-xs text-rose-700">Ada produk yang berpotensi salah ketik harga modal (modal lebih tinggi dari harga jual). Segera periksa dan perbaiki.</p>
                        </div>
                    </div>
                    <button type="button" @click="showDiagnoseModal = true" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-xl shadow-md transition whitespace-nowrap active:scale-95">
                        Lihat & Perbaiki Sekarang
                    </button>
                </div>
            </template>

            <!-- Alert Banner jika ada produk Draft (menunggu harga jual) -->
            <template x-if="draftProducts.length > 0">
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm animate-fadeIn">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-black text-lg shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-amber-900 text-sm">
                                Antrean Draft: <span class="underline" x-text="draftProducts.length + ' Produk'"></span> Belum Memiliki Harga Jual
                            </h4>
                            <p class="text-xs text-amber-800">Produk ini otomatis disembunyikan dari Kasir &amp; /shop. Kirim laporan harga modal ke WA Owner untuk minta harga jual, lalu aktifkan dalam 1 klik.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button"
                                @click="openDraftWaModal()"
                                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-md transition whitespace-nowrap active:scale-95 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Kirim Laporan WA ke Owner</span>
                        </button>
                        <button type="button"
                                @click="statusFilter = 'draft'; currentPage = 1"
                                class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs rounded-xl shadow-sm transition whitespace-nowrap active:scale-95">
                            Lihat Daftar Draft
                        </button>
                    </div>
                </div>
            </template>

            <!-- Category and Search Panel -->
            <div class="admin-card bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row gap-4 justify-between items-center">
                <!-- Category Selectors -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 w-full md:w-auto">
                    <template x-for="cat in ['Semua', ...categories.map(c => c.name)]">
                        <button type="button" 
                                @click="activeCategory = cat"
                                :class="activeCategory === cat ? 'bg-emerald-700 text-white shadow-md shadow-emerald-700/10' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="px-4 py-2 text-xs font-bold rounded-xl transition duration-150 whitespace-nowrap"
                                x-text="cat">
                        </button>
                    </template>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                    <!-- Status Filter Pills -->
                    <div class="flex items-center bg-slate-100/80 p-1 rounded-xl gap-1 text-xs font-bold w-full sm:w-auto justify-center overflow-x-auto">
                        <button type="button" @click="statusFilter = 'all'; currentPage = 1" :class="statusFilter === 'all' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition duration-150 whitespace-nowrap">Semua</button>
                        <button type="button" @click="statusFilter = 'active'; currentPage = 1" :class="statusFilter === 'active' ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition duration-150 whitespace-nowrap">Aktif</button>
                        <button type="button" @click="statusFilter = 'inactive'; currentPage = 1" :class="statusFilter === 'inactive' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1.5 rounded-lg transition duration-150 whitespace-nowrap">Nonaktif</button>
                        <button type="button" @click="statusFilter = 'draft'; currentPage = 1" :class="statusFilter === 'draft' ? 'bg-amber-600 text-white shadow-sm' : 'text-amber-700 hover:text-amber-800'" class="px-3 py-1.5 rounded-lg transition duration-150 whitespace-nowrap flex items-center gap-1">
                            <span>Draft</span>
                            <template x-if="draftProducts.length > 0">
                                <span :class="statusFilter === 'draft' ? 'bg-white/25 text-white' : 'bg-amber-200 text-amber-900'" class="px-1.5 py-0.5 rounded-full text-[10px] font-black leading-none" x-text="draftProducts.length"></span>
                            </template>
                        </button>
                    </div>

                    <!-- Search box -->
                    <div class="relative w-full sm:w-64">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" 
                            x-model="search"
                            placeholder="Cari kurma atau SKU..." 
                            class="w-full pl-9 pr-4 py-2 text-sm border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 shadow-inner">
                    </div>
                </div>
            </div>

            <!-- Responsive Table (Scrolls horizontally or turns into beautiful cards on Mobile) -->
            <div class="admin-card admin-table-wrap bg-white rounded-3xl border border-slate-100 shadow-md overflow-hidden">
                <div class="overflow-x-auto w-full max-w-full">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                            <tr>
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">SKU</th>
                                <th class="px-6 py-4">Nama Produk</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4 text-right">Harga Modal</th>
                                <th class="px-6 py-4 text-right">Harga Jual</th>
                                <th class="px-6 py-4 text-right">Stok</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                            <template x-for="p in paginatedProducts" :key="p.id">
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-6 py-4">
                                        <template x-if="p.image_path">
                                            <img :src="'/storage/' + p.image_path" class="w-10 h-10 object-cover rounded-xl border border-slate-100 shadow-sm" alt="Foto">
                                        </template>
                                        <template x-if="!p.image_path">
                                            <div class="w-10 h-10 bg-emerald-800 text-white font-bold flex items-center justify-center rounded-xl text-xs uppercase" x-text="(p.name || '').split(' ').slice(0, 2).map(w => w[0]).join('')"></div>
                                        </template>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs font-mono" x-text="p.sku"></td>
                                     <td class="px-6 py-4 text-slate-800">
                                         <div class="flex items-center gap-2">
                                             <span x-text="p.name"></span>
                                             <template x-if="p.is_bundle">
                                                 <span class="text-[9px] bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 font-extrabold uppercase px-1.5 py-0.5 rounded border border-purple-200 dark:border-purple-800">Paket</span>
                                             </template>
                                         </div>
                                     </td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-purple-50 text-purple-700 border-purple-100': p.category === 'Premium',
                                            'bg-blue-50 text-blue-700 border-blue-100': p.category === 'Basah',
                                            'bg-amber-50 text-amber-700 border-amber-100': p.category === 'Kering',
                                            'bg-emerald-50 text-emerald-700 border-emerald-100': p.category !== 'Premium' && p.category !== 'Basah' && p.category !== 'Kering'
                                        }" class="text-[10px] font-bold tracking-wide uppercase px-2 py-0.5 rounded border" x-text="p.category"></span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-slate-500" x-text="formatRupiah(p.cost_price)"></td>
                                    <td class="px-6 py-4 text-right">
                                        <template x-if="isDraftProduct(p)">
                                            <button type="button"
                                                    @click="openQuickPriceModal(p)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-extrabold transition"
                                                    title="Klik untuk isi harga jual &amp; aktifkan">
                                                <span>Menunggu Harga</span>
                                            </button>
                                        </template>
                                        <template x-if="!isDraftProduct(p)">
                                            <span class="text-emerald-700" x-text="formatRupiah(p.selling_price) + ' / ' + p.price_unit"></span>
                                        </template>
                                    </td>
                                    <td class="px-6 py-4 text-right" x-text="formatStock(p.stock, p.price_unit)"></td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex flex-col gap-1.5 items-center justify-center">
                                            <!-- Draft Status Badge (opens Quick Set Price) -->
                                            <template x-if="isDraftProduct(p)">
                                                <button type="button"
                                                        @click="openQuickPriceModal(p)"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-extrabold rounded-full border bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100 transition duration-150 shadow-sm cursor-pointer"
                                                        title="Produk Draft belum punya harga jual. Klik untuk isi harga jual &amp; aktifkan.">
                                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                    <span>Draft</span>
                                                </button>
                                            </template>
                                            <!-- Main Product Active Toggle Button -->
                                            <template x-if="!isDraftProduct(p)">
                                                <button type="button" 
                                                        @click="toggleProductActive(p)"
                                                        :class="(p.is_active !== undefined ? p.is_active : true) ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100'"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-extrabold rounded-full border transition duration-150 shadow-sm cursor-pointer"
                                                        :title="(p.is_active !== undefined ? p.is_active : true) ? 'Klik untuk menonaktifkan produk' : 'Klik untuk mengaktifkan produk'">
                                                    <span class="w-2 h-2 rounded-full" :class="(p.is_active !== undefined ? p.is_active : true) ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
                                                    <span x-text="(p.is_active !== undefined ? p.is_active : true) ? 'Aktif' : 'Nonaktif'"></span>
                                                </button>
                                            </template>

                                            <div class="flex items-center gap-1">
                                                <template x-if="p.stock <= 10">
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-[9px] font-extrabold uppercase rounded bg-rose-50 text-rose-700 border border-rose-100">
                                                        Stok Menipis
                                                    </span>
                                                </template>

                                                <!-- Shop Active Status Badge -->
                                                <template x-if="p.is_active_in_shop">
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-[9px] font-bold rounded bg-sky-50 text-sky-700 border border-sky-100">
                                                        Shop Aktif
                                                    </span>
                                                </template>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center flex items-center justify-center gap-1">
                                        <template x-if="isDraftProduct(p)">
                                            <button type="button"
                                                    @click="openDraftWaModal(p)"
                                                    title="Kirim Laporan Harga Modal ke WA Owner"
                                                    class="p-2 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition duration-150">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template x-if="isDraftProduct(p)">
                                            <button type="button"
                                                    @click="openQuickPriceModal(p)"
                                                    title="Isi Harga Jual &amp; Aktifkan Cepat"
                                                    class="p-2 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-xl transition duration-150">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>
                                        </template>
                                        <template x-if="!isDraftProduct(p) && (parseFloat(p.selling_price) || 0) > 0">
                                            <button type="button"
                                                    @click="openShareWaModal(p)"
                                                    title="Share WA Produk &amp; Harga"
                                                    class="p-2 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition duration-150">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z" />
                                                </svg>
                                            </button>
                                        </template>
                                        <a :href="'{{ route('owner.product-logs') }}?product_id=' + p.id"
                                           title="Lihat Riwayat Perubahan Nama &amp; Harga Produk"
                                           class="p-2 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-xl transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </a>
                                        <button type="button" 
                                                @click="editProduct(p)"
                                                class="p-2 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="deleteProduct(p.id)"
                                                class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Controls -->
                <div class="pagination-wrap bg-white px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs sm:text-sm font-semibold text-slate-500">
                        Menampilkan <span class="text-slate-800 font-bold" x-text="filteredProducts.length > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0"></span> 
                        sampai <span class="text-slate-800 font-bold" x-text="Math.min(currentPage * itemsPerPage, filteredProducts.length)"></span> 
                        dari <span class="text-slate-800 font-bold" x-text="filteredProducts.length"></span> produk
                    </div>
                    
                    <div class="flex items-center gap-1.5" x-show="totalPages > 1">
                        <!-- Prev Button -->
                        <button type="button" 
                                @click="if (currentPage > 1) currentPage--" 
                                :disabled="currentPage === 1"
                                :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 hover:text-emerald-700'"
                                class="page-btn p-2 text-slate-500 bg-slate-50 rounded-xl transition duration-150 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Page Numbers -->
                        <template x-for="page in totalPages" :key="page">
                            <button type="button" 
                                    @click="currentPage = page"
                                    :class="currentPage === page ? 'bg-emerald-700 text-white shadow-md shadow-emerald-700/10 font-bold' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 hover:text-emerald-700'"
                                    class="w-9 h-9 text-xs sm:text-sm rounded-xl transition duration-150 flex items-center justify-center"
                                    x-text="page">
                            </button>
                        </template>

                        <!-- Next Button -->
                        <button type="button" 
                                @click="if (currentPage < totalPages) currentPage++" 
                                :disabled="currentPage === totalPages"
                                :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 hover:text-emerald-700'"
                                class="p-2 text-slate-500 bg-slate-50 rounded-xl transition duration-150 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. CASHIERS TAB CONTENT -->
        <div x-show="activeTab === 'cashiers'" class="flex flex-col gap-6">
            
            <!-- Tab Controls -->
            <div class="flex justify-between items-center gap-4">
                <!-- <div>
                    <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-lg leading-tight">Daftar Akun Kasir Toko</h3>
                    <p class="text-sm text-slate-400 dark:text-purple-400 font-medium mt-1">Kelola kredensial akun kasir yang bertugas melayani transaksi</p>
                </div> -->
                <button type="button" 
                        @click="isEditingCashier = false; newCashier = { name: '', email: '', password: '', branch: 'Pusat Cianjur' }; showCashierModal = true"
                        class="px-5 py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm transition duration-150 flex items-center gap-2 shadow-md shadow-emerald-700/10 whitespace-nowrap">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                    Daftarkan Kasir
                </button>
            </div>

            <!-- Responsive Table (Cashiers) -->
            <div class="admin-card admin-table-wrap bg-white rounded-3xl border border-slate-100 shadow-md overflow-hidden">
                <div class="overflow-x-auto w-full max-w-full">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                            <tr>
                                <th class="px-6 py-4">Nama Lengkap</th>
                                <th class="px-6 py-4">Alamat Email</th>
                                <th class="px-6 py-4">Cabang</th>
                                <th class="px-6 py-4 text-center">Status Aktivitas</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                            <template x-for="c in cashiers" :key="c.id">
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-6 py-4 text-slate-800" x-text="c.name"></td>
                                    <td class="px-6 py-4 text-slate-500 text-xs" x-text="c.email"></td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase border bg-slate-50 text-slate-600 border-slate-200" x-text="c.branch"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span :class="c.lastActive === 'Aktif Sekarang' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-slate-50 text-slate-500 border-slate-100'"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-extrabold uppercase rounded border"
                                              x-text="c.lastActive">
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" 
                                                    @click="impersonateUser(c.id, c.name)"
                                                    class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 rounded-xl text-xs font-bold transition duration-150 flex items-center gap-1.5 active:scale-95 shadow-sm"
                                                    title="Masuk sebagai kasir ini">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                                </svg>
                                                <span>Masuk</span>
                                            </button>
                                            <button type="button" 
                                                    @click="editCashier(c)"
                                                    class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-slate-50 rounded-xl transition duration-150"
                                                    title="Edit Kasir">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.83 21.75a.75.75 0 0 1-.364.212l-3.5 1a.75.75 0 0 1-.914-.915l1-3.5a.75.75 0 0 1 .212-.364L16.863 4.487Zm0 0L19.5 7.125" />
                                                </svg>
                                            </button>
                                            <button type="button" 
                                                    @click="deleteCashier(c.id)"
                                                    class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition duration-150"
                                                    title="Hapus Kasir">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 3. CATEGORIES TAB CONTENT -->
        <div x-show="activeTab === 'categories'" class="flex flex-col gap-6">
            
            <!-- Tab Controls -->
            <div class="flex justify-between items-center gap-4">
                <!-- <div>
                    <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-lg leading-tight">Daftar Kategori Produk</h3>
                    <p class="text-sm text-slate-400 dark:text-purple-400 font-medium mt-1">Kelola kategori produk kurma dan lihat jumlah produk terkait</p>
                </div> -->
                <button type="button" 
                        @click="resetCategoryForm(); showCategoryModal = true"
                        class="px-5 py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm transition duration-150 flex items-center gap-2 shadow-md shadow-emerald-700/10 whitespace-nowrap">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Kategori
                </button>
            </div>

            <!-- Responsive Table (Categories) -->
            <div class="admin-card admin-table-wrap bg-white rounded-3xl border border-slate-100 shadow-md overflow-hidden">
                <div class="overflow-x-auto w-full max-w-full">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                            <tr>
                                <th class="px-6 py-4">Nama Kategori</th>
                                <th class="px-6 py-4 text-center">Jumlah Produk Terkait</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                            <template x-for="cat in categories" :key="cat.id">
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-6 py-4 text-slate-800" x-text="cat.name"></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase border bg-slate-50 text-slate-600 border-slate-200" x-text="cat.products_count + ' produk'"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center flex items-center justify-center gap-1">
                                        <button type="button" 
                                                @click="editCategory(cat)"
                                                class="p-2 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                @click="deleteCategory(cat.id)"
                                                class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 4. WHOLESALE ORDER TAB CONTENT -->
        <div x-show="activeTab === 'wholesale'" class="flex flex-col gap-6" style="display: none;">
            <!-- Tab Controls -->
            <div class="flex justify-between items-center gap-4">
                <!-- <div>
                    <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-lg leading-tight">Pembuatan Nota Penjualan Partai (Grosir)</h3>
                    <p class="text-sm text-slate-400 dark:text-purple-400 font-medium mt-1">Buat nota dengan penentuan produk, kuantitas, harga jual, dan modal secara manual/kustom</p>
                </div> -->
            </div>

            <!-- Wholesale Form Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- LEFT PANEL: Customer Info & Items List (8 cols) -->
                <div class="lg:col-span-8 flex flex-col gap-6">
                    
                    <!-- Customer Information Card -->
                    <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                        <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Informasi Penerima / Pelanggan</span>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                            <!-- Nama Pelanggan with Live Autocomplete -->
                            <div class="relative" @click.away="customerSuggestionsOpen = false">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Pelanggan (Wajib)</label>
                                    <span class="text-[10px] text-slate-400 font-semibold" x-text="wholesaleCustomersList.length + ' Pelanggan Terdaftar'"></span>
                                </div>
                                <div class="relative">
                                    <input type="text" 
                                           x-model="wholesaleForm.customer_name" 
                                           @focus="customerSuggestionsOpen = true"
                                           @input="customerSuggestionsOpen = true"
                                           @change="loadWholesaleCustomerMemory(wholesaleForm.customer_name)"
                                           @blur="setTimeout(() => loadWholesaleCustomerMemory(wholesaleForm.customer_name), 150)"
                                           placeholder="Ketik nama toko / pelanggan..." 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4 pr-9">
                                    <div class="absolute right-3 top-3 text-slate-400 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Customer Autocomplete Dropdown -->
                                <div x-show="customerSuggestionsOpen && filteredWholesaleCustomers.length > 0"
                                     x-cloak
                                     style="position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 9999; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 16px; box-shadow: 0 15px 25px -5px rgba(0, 0, 0, 0.15);"
                                     class="overflow-hidden">
                                    <div class="p-2 border-b border-slate-100 bg-slate-50 text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">
                                        Pilih Pelanggan Tersimpan
                                    </div>
                                    <div class="max-h-52 overflow-y-auto divide-y divide-slate-100">
                                        <template x-for="c in filteredWholesaleCustomers" :key="c.name">
                                            <div @click="selectWholesaleCustomer(c)" 
                                                 class="p-2.5 hover:bg-emerald-50 transition cursor-pointer flex items-center justify-between gap-3 group">
                                                <div>
                                                    <span class="font-extrabold text-xs text-slate-800 group-hover:text-emerald-900 block" x-text="c.name"></span>
                                                    <span class="text-[10px] text-slate-400" x-text="c.phone ? 'WA: ' + c.phone : 'Tanpa No. WA'"></span>
                                                </div>
                                                <div class="text-right">
                                                    <template x-if="c.outstanding_debt > 0">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 block whitespace-nowrap"
                                                              x-text="'Utang: ' + formatRupiah(c.outstanding_debt)"></span>
                                                    </template>
                                                    <template x-if="c.outstanding_debt <= 0">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 block whitespace-nowrap">
                                                            Lunas
                                                        </span>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Nomor WhatsApp -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor WhatsApp Pelanggan (Opsional)</label>
                                <input type="text" 
                                       x-model="wholesaleForm.customer_phone" 
                                       placeholder="Contoh: 081234567890" 
                                       class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                            </div>

                            <!-- Tanggal & Waktu Nota (Opsional) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal & Waktu Nota (Opsional)</label>
                                <input type="datetime-local" 
                                       x-model="wholesaleForm.transaction_date" 
                                       class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2 px-3 bg-white">
                                <span class="text-[10px] text-slate-400 mt-1 block">Kosongkan jika waktu saat ini.</span>
                            </div>

                            <!-- BANNER SISA HUTANG BERJALAN PELANGGAN TERPILIH -->
                            <template x-if="activeCustomerDebt && activeCustomerDebt.outstanding_debt > 0">
                                <div class="col-span-full p-3.5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-800 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-extrabold text-slate-800" x-text="activeCustomerDebt.name"></span>
                                            <span class="text-slate-600"> memiliki sisa utang piutang berjalan sebesar:</span>
                                            <strong class="text-rose-600 font-black text-sm ml-1" x-text="formatRupiah(activeCustomerDebt.outstanding_debt)"></strong>
                                            <span class="text-slate-500 font-semibold text-[11px] block sm:inline sm:ml-1" x-text="'(' + activeCustomerDebt.unpaid_count + ' nota tempo aktif)'"></span>
                                        </div>
                                    </div>
                                    <a :href="'{{ route('admin.purchases.index', ['tab' => 'receivables']) }}'" 
                                       target="_blank"
                                       class="shrink-0 px-3 py-1.5 bg-white hover:bg-amber-100 text-amber-900 font-extrabold text-xs rounded-xl border border-amber-300 shadow-sm transition flex items-center gap-1 self-start sm:self-auto">
                                        <span>Cek di Kelola Piutang</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </template>
                            
                            <!-- JIKA PELANGGAN SUDAH TERDAFTAR DAN TIDAK MEMILIKI UTANG -->
                            <template x-if="activeCustomerDebt && activeCustomerDebt.outstanding_debt <= 0">
                                <div class="col-span-full p-2.5 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 flex items-center gap-2 text-xs text-emerald-800">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Pelanggan terdaftar: <strong><span x-text="activeCustomerDebt.name"></span></strong> (Tidak ada tunggakan utang / Lunas).</span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Items Table Card -->
                    <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Rincian Barang Belanjaan</span>
                            <button type="button" 
                                    @click="addWholesaleItem()" 
                                    class="px-3.5 py-2 text-xs font-bold bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl transition duration-150 flex items-center gap-1.5 shadow-sm shadow-emerald-700/10">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Baris Baru
                            </button>
                        </div>

                        <!-- Desktop/Mobile Layout Styles Override -->
                        <style>
                            .wholesale-desktop-header {
                                display: none;
                            }
                            .wholesale-mobile-label {
                                display: block;
                            }
                            @media (min-width: 768px) {
                                .wholesale-desktop-header {
                                    display: grid !important;
                                    grid-template-columns: 35px minmax(120px, 1fr) 70px 115px 115px 45px !important;
                                    gap: 12px !important;
                                    padding: 8px 16px !important;
                                    border-bottom: 1px solid #e2e8f0 !important;
                                    font-size: 10px !important;
                                    font-weight: 800 !important;
                                    color: #94a3b8 !important;
                                    text-transform: uppercase !important;
                                    letter-spacing: 0.05em !important;
                                    margin-bottom: 8px !important;
                                }
                                .wholesale-mobile-label {
                                    display: none !important;
                                }
                                .wholesale-item-row {
                                    display: grid !important;
                                    grid-template-columns: 35px minmax(120px, 1fr) 110px 125px 115px 40px !important;
                                    align-items: center !important;
                                    gap: 12px !important;
                                    padding-top: 8px !important;
                                    padding-bottom: 8px !important;
                                    padding-left: 16px !important;
                                    padding-right: 16px !important;
                                }
                                .wholesale-col-no { grid-column: auto !important; order: 1 !important; text-align: center; padding-bottom: 0 !important; }
                                .wholesale-col-name { grid-column: auto !important; order: 2 !important; min-width: 0 !important; width: 100% !important; }
                                .wholesale-col-qty { grid-column: auto !important; order: 3 !important; min-width: 0 !important; width: 100% !important; }
                                .wholesale-col-sell { grid-column: auto !important; order: 4 !important; min-width: 0 !important; width: 100% !important; }
                                .wholesale-col-cost { grid-column: auto !important; order: 5 !important; min-width: 0 !important; width: 100% !important; }
                                .wholesale-col-del { grid-column: auto !important; order: 6 !important; text-align: center; padding-bottom: 0 !important; }
                            }
                        </style>

                        <!-- Desktop Header (visible only on md and above) -->
                        <div class="wholesale-desktop-header">
                            <div class="wholesale-col-no">No</div>
                            <div class="wholesale-col-name">Nama Produk / Custom Nama</div>
                            <div class="wholesale-col-qty" style="text-align: center;">Qty / Satuan</div>
                            <div class="wholesale-col-sell" style="text-align: right;">Harga Jual (Rp)</div>
                            <div class="wholesale-col-cost" style="text-align: right;">Harga Modal (Rp)</div>
                            <div class="wholesale-col-del">Aksi</div>
                        </div>

                        <!-- Dynamic Items List -->
                        <div class="flex flex-col gap-3">
                            <template x-for="(item, idx) in wholesaleForm.items" :key="idx">
                                <div class="wholesale-item-row grid grid-cols-12 gap-3 items-end p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50 hover:bg-slate-50 hover:border-slate-200 transition duration-150">
                                    
                                    <!-- No -->
                                    <div class="wholesale-col-no col-span-1 order-1 text-center font-bold text-slate-400 text-xs pb-3.5" x-text="idx + 1"></div>
                                    
                                    <!-- Nama Produk (Autocomplete & Custom input) -->
                                    <div class="wholesale-col-name col-span-9 order-2 relative flex flex-col gap-1">
                                        <label class="wholesale-mobile-label text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Produk / Custom Nama</label>
                                        <input type="text" 
                                               x-model="item.name" 
                                               @input="item.showSuggestions = true; item.activeSuggestionIndex = -1"
                                               @focus="item.showSuggestions = true"
                                               @keydown.arrow-down.prevent="navigateSuggestions(idx, 1)"
                                               @keydown.arrow-up.prevent="navigateSuggestions(idx, -1)"
                                               @keydown.enter.prevent="selectActiveSuggestion(idx)"
                                               placeholder="Ketik nama produk..." 
                                               class="product-search-input w-full border-slate-200 rounded-lg text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500">
                                        
                                        <!-- Suggestions Dropdown -->
                                        <div x-show="item.showSuggestions && getWholesaleSuggestions(item.name).length > 0" 
                                             @click.away="item.showSuggestions = false"
                                             class="absolute z-20 top-full left-0 right-0 bg-white border border-slate-200 shadow-xl rounded-xl mt-1 overflow-hidden max-h-48 overflow-y-auto">
                                            <template x-for="p in getWholesaleSuggestions(item.name)" :key="p.id">
                                                <button type="button" 
                                                        @click="selectWholesaleProduct(idx, p)"
                                                        :class="item.activeSuggestionIndex === getWholesaleSuggestions(item.name).indexOf(p) ? 'bg-emerald-100 text-emerald-800' : 'hover:bg-emerald-50 text-slate-700'"
                                                        class="w-full text-left px-4 py-2.5 text-xs hover:text-emerald-800 border-b border-slate-100 font-bold transition flex justify-between items-center">
                                                    <span x-text="p.name"></span>
                                                    <span class="text-[10px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded font-black uppercase" x-text="'Stok: ' + formatStock(p.stock, p.price_unit)"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Action Hapus (Delete Button) -->
                                    <div class="wholesale-col-del col-span-2 order-3 flex justify-center pb-3">
                                        <button type="button" 
                                                @click="removeWholesaleItem(idx)" 
                                                class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Qty & Satuan -->
                                    <div class="wholesale-col-qty col-span-4 order-4 flex flex-col gap-1">
                                        <label class="wholesale-mobile-label text-[10px] font-bold text-slate-400 uppercase tracking-wider">Qty & Satuan</label>
                                        <div class="relative flex items-stretch">
                                            <input type="number" 
                                                   step="any"
                                                   x-model="item.qty" 
                                                   placeholder="1" 
                                                   class="w-full border-slate-200 rounded-l-lg text-xs font-bold py-2 px-2 text-center focus:border-emerald-500 focus:ring-emerald-500">
                                            <button type="button" 
                                                    @click="toggleWholesaleItemUnit(idx)"
                                                    :title="['gram','kg'].includes((item.price_unit||'').toLowerCase()) ? 'Klik untuk ubah kg ⇄ gram' : 'Satuan'"
                                                    :class="['gram','kg'].includes((item.price_unit||'').toLowerCase()) ? 'bg-emerald-50 border-emerald-300 text-emerald-800 hover:bg-emerald-100 cursor-pointer' : 'bg-slate-100 border-slate-200 text-slate-600 cursor-default'"
                                                    class="border border-l-0 rounded-r-lg px-2 text-[10px] font-black uppercase flex items-center justify-center transition select-none flex-shrink-0 min-w-[36px]">
                                                <span x-text="item.price_unit || 'pcs'"></span>
                                                <template x-if="['gram','kg'].includes((item.price_unit||'').toLowerCase())">
                                                    <svg class="w-2.5 h-2.5 ml-0.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                                    </svg>
                                                </template>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Harga Jual Satuan -->
                                    <div class="wholesale-col-sell col-span-4 order-5 flex flex-col gap-1">
                                        <label class="wholesale-mobile-label text-[10px] font-bold text-slate-400 uppercase tracking-wider" x-text="'Harga Jual / ' + (item.price_unit || 'satuan')">Harga Jual (Rp)</label>
                                        <div class="relative flex items-center">
                                            <input type="number" 
                                                   x-model="item.selling_price" 
                                                   @input="item.price_source = 'manual'"
                                                   placeholder="Harga jual..." 
                                                   class="w-full border-slate-200 rounded-lg text-xs font-bold py-2 px-2.5 focus:border-emerald-500 focus:ring-emerald-500 text-right pr-8">
                                            <span class="absolute right-2 text-[9px] font-black text-slate-400 uppercase pointer-events-none" x-text="'/' + (item.price_unit || 'pcs')"></span>
                                        </div>
                                        <template x-if="item.price_source === 'customer_memory'">
                                            <span class="text-[9px] font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-md px-1.5 py-0.5 truncate"
                                                  :title="'Harga terakhir ' + wholesaleForm.customer_name"
                                                  x-text="'Harga terakhir ' + wholesaleForm.customer_name"></span>
                                        </template>
                                        <template x-if="item.price_source === 'master'">
                                            <span class="text-[9px] font-bold text-slate-500 bg-slate-100 border border-slate-200 rounded-md px-1.5 py-0.5 truncate">
                                                Harga master produk
                                            </span>
                                        </template>
                                        <template x-if="item.price_source === 'manual'">
                                            <span class="text-[9px] font-bold text-amber-700 bg-amber-50 border border-amber-200 rounded-md px-1.5 py-0.5 truncate">
                                                Harga disesuaikan manual
                                            </span>
                                        </template>
                                    </div>

                                    <!-- Harga Modal Satuan (Untuk Profit) -->
                                    <div class="wholesale-col-cost col-span-4 order-6 flex flex-col gap-1">
                                        <label class="wholesale-mobile-label text-[10px] font-bold text-slate-400 uppercase tracking-wider" x-text="'Harga Modal / ' + (item.price_unit || 'satuan')">Harga Modal (Rp)</label>
                                        <div class="relative flex items-center">
                                            <input type="number" 
                                                   x-model="item.cost_price" 
                                                   @keydown.tab="if (idx === wholesaleForm.items.length - 1) { $event.preventDefault(); addWholesaleItem(); }"
                                                   placeholder="Modal..." 
                                                   class="w-full border-slate-200 rounded-lg text-xs font-bold py-2 px-2.5 focus:border-emerald-500 focus:ring-emerald-500 text-right pr-8">
                                            <span class="absolute right-2 text-[9px] font-black text-slate-400 uppercase pointer-events-none" x-text="'/' + (item.price_unit || 'pcs')"></span>
                                        </div>
                                    </div>

                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- RIGHT PANEL: Calculations & Payment Summary (4 cols) -->
                <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-100 shadow-lg flex flex-col gap-5 sticky top-6">
                    <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Ringkasan Pembayaran & Aksi</span>
                    
                    <div class="flex flex-col gap-3.5 text-sm font-semibold text-slate-600">
                        <!-- Subtotal -->
                        <div class="flex justify-between items-center">
                            <span>Subtotal Barang</span>
                            <span class="text-slate-800 font-extrabold" x-text="formatRupiah(calculateWholesaleSubtotal())"></span>
                        </div>

                        <!-- Diskon manual -->
                        <div class="flex flex-col gap-1 bg-rose-50/40 border border-rose-100/50 p-3 rounded-xl mt-1">
                            <span class="text-xs font-bold text-rose-700 uppercase">Potongan Diskon (Rp)</span>
                            <input type="number" 
                                   x-model="wholesaleForm.discount" 
                                   placeholder="Nominal diskon..." 
                                   class="w-full text-right py-1.5 px-3 border-slate-200 rounded-lg text-xs font-extrabold text-slate-800 focus:border-rose-500 focus:ring-rose-500 shadow-inner">
                        </div>

                        <!-- Ongkir manual -->
                        <div class="flex flex-col gap-1 bg-slate-50 border border-slate-200/60 p-3 rounded-xl">
                            <span class="text-xs font-bold text-slate-600 uppercase">Biaya Kirim / Ongkir (Rp)</span>
                            <input type="number" 
                                   x-model="wholesaleForm.shipping_cost" 
                                   placeholder="Biaya kirim..." 
                                   class="w-full text-right py-1.5 px-3 border-slate-200 rounded-lg text-xs font-extrabold text-slate-800 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner">
                        </div>

                        <!-- Metode Bayar -->
                        <div class="flex flex-col gap-1 mt-1">
                            <span class="text-xs font-bold text-slate-500 uppercase">Metode Pembayaran</span>
                            <select x-model="wholesaleForm.payment_method" class="w-full border-slate-200 rounded-xl text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3 shadow-inner bg-slate-50 text-slate-700">
                                <option value="Tunai">Uang Tunai (Cash)</option>
                                <option value="Transfer Bank">Transfer Rekening Bank</option>
                                <option value="Piutang / Tempo">Piutang / Tempo</option>
                            </select>
                        </div>

                        <!-- Opsi Tanpa Potong Stok (Barang Sudah Didata Sebelumnya) -->
                        <div class="p-3.5 rounded-2xl border transition-all duration-200"
                             :class="wholesaleForm.skip_stock_deduction ? 'bg-amber-500/10 border-amber-500/40 shadow-sm' : 'bg-slate-50/80 border-slate-200/80'">
                            <label class="flex items-start gap-3 cursor-pointer select-none">
                                <input type="checkbox" 
                                       x-model="wholesaleForm.skip_stock_deduction" 
                                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500 cursor-pointer">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black" :class="wholesaleForm.skip_stock_deduction ? 'text-amber-800 dark:text-amber-300' : 'text-slate-700'">
                                        Barang sudah didata / keluar sebelumnya
                                    </span>
                                    <span class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                        Centang jika fisik barang sudah dihitung atau dikeluarkan sebelumnya. Sistem <strong>tidak akan mengurangi stok inventori lagi</strong> dan mengabaikan batas stok.
                                    </span>
                                </div>
                            </label>
                            <template x-if="wholesaleForm.skip_stock_deduction">
                                <div class="mt-2.5 text-[10px] font-bold text-amber-800 bg-amber-100/80 border border-amber-300/80 px-2.5 py-1.5 rounded-xl flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Mode Tanpa Potong Stok: Stok aman dari dobel potongan, nota piutang tetap resmi!</span>
                                </div>
                            </template>
                        </div>

                        <!-- Grand Total -->
                        <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-extrabold items-center">
                            <span class="text-slate-800">Total Akhir Nota</span>
                            <span class="text-emerald-700 text-lg" x-text="formatRupiah(calculateWholesaleGrandTotal())"></span>
                        </div>

                        <!-- Uang Diterima / DP -->
                        <div class="flex flex-col gap-1 bg-teal-50/40 border border-teal-100/50 p-3 rounded-xl mt-1">
                            <span class="text-xs font-bold text-teal-700 uppercase">Uang Diterima / DP (Rp)</span>
                            <input type="number" 
                                   x-model="wholesaleForm.paymentReceived" 
                                   placeholder="Nominal uang diterima..." 
                                   class="w-full text-right py-1.5 px-3 border-slate-200 rounded-lg text-xs font-extrabold text-slate-800 focus:border-teal-500 focus:ring-teal-500 shadow-inner">
                        </div>

                        <!-- Sisa Tagihan / Kembalian -->
                        <div class="flex justify-between items-center border-t border-dashed border-slate-100 pt-3">
                            <span x-text="calculateWholesaleRemaining() >= 0 ? 'Sisa Tagihan' : 'Kembalian'"></span>
                            <span :class="calculateWholesaleRemaining() >= 0 ? 'text-rose-600 font-extrabold' : 'text-emerald-700 font-extrabold'" 
                                  x-text="formatRupiah(Math.abs(calculateWholesaleRemaining()))"></span>
                        </div>

                        <!-- Akumulasi Piutang Simulation Box -->
                        <template x-if="wholesaleForm.payment_method === 'Piutang / Tempo' && activeCustomerDebt && activeCustomerDebt.outstanding_debt > 0">
                            <div class="mt-2 p-3 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-xs flex flex-col gap-1.5 animate-fadeIn">
                                <div class="flex items-center gap-1.5 font-bold text-amber-800 dark:text-amber-300">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <span>Akumulasi Piutang Berjalan:</span>
                                </div>
                                <div class="flex justify-between items-center text-slate-500 mt-0.5">
                                    <span>Utang Sebelumnya:</span>
                                    <span class="font-bold text-slate-700" x-text="formatRupiah(activeCustomerDebt.outstanding_debt)"></span>
                                </div>
                                <div class="flex justify-between items-center text-slate-500">
                                    <span>Sisa Tagihan Nota Ini:</span>
                                    <span class="font-bold text-slate-700" x-text="formatRupiah(Math.max(0, calculateWholesaleRemaining()))"></span>
                                </div>
                                <div class="flex justify-between items-center border-t border-amber-500/20 pt-1.5 font-black text-rose-700">
                                    <span>Total Akumulasi Utang:</span>
                                    <span class="text-sm font-black" x-text="formatRupiah(activeCustomerDebt.outstanding_debt + Math.max(0, calculateWholesaleRemaining()))"></span>
                                </div>
                            </div>
                        </template>

                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-2.5 pt-2 border-t border-slate-100">
                        <!-- Share WA -->
                        <button type="button" 
                                @click="shareWholesaleToWa()"
                                class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-2xl font-bold text-xs tracking-wide uppercase transition duration-150 flex items-center justify-center gap-1.5 shadow-md shadow-teal-600/10">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.488 1.449 5.412 1.451 5.928 0 10.751-4.82 10.754-10.748.002-2.873-1.116-5.573-3.149-7.608C17.628 4.214 14.93 3.093 12.005 3.093c-5.93 0-10.756 4.821-10.76 10.75-.001 1.993.52 3.94 1.508 5.662l-.99 3.61 3.733-.979zm11.238-7.73c-.302-.151-1.787-.881-2.056-.979-.269-.099-.465-.148-.659.15-.195.299-.754.979-.924 1.178-.17.199-.341.224-.643.075-.3-.15-1.268-.467-2.417-1.492-.893-.797-1.496-1.783-1.672-2.083-.176-.3-.019-.461.13-.61.135-.133.302-.35.453-.524.151-.174.2-.299.3-.498.101-.2.05-.375-.025-.524-.075-.15-.659-1.587-.902-2.172-.237-.57-.497-.493-.659-.501-.17-.008-.365-.01-.56-.01-.196 0-.517.073-.787.37-.27.299-1.031 1.008-1.031 2.459 0 1.452 1.054 2.853 1.202 3.053.148.2 2.074 3.167 5.024 4.444.702.304 1.25.485 1.678.621.705.224 1.347.193 1.854.117.565-.084 1.787-.73 2.039-1.436.252-.706.252-1.312.176-1.436-.076-.124-.271-.199-.573-.35z"/>
                            </svg>
                            Bagikan Tagihan WA
                        </button>

                        <!-- Simpan & Cetak -->
                        <button type="button" 
                                @click="saveWholesale()"
                                :disabled="isSubmittingWholesale"
                                :class="isSubmittingWholesale ? 'opacity-60 cursor-not-allowed' : 'hover:bg-emerald-800 active:scale-98'"
                                class="w-full py-3.5 bg-emerald-700 text-white rounded-2xl font-extrabold text-xs tracking-wide uppercase transition duration-150 flex items-center justify-center gap-1.5 shadow-md shadow-emerald-700/10">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15M9 12l3 3m0 0l3-3m-3 3V2.25" />
                            </svg>
                            <span x-text="isSubmittingWholesale ? 'Menyimpan Nota...' : 'Simpan & Cetak Nota'">Simpan & Cetak Nota</span>
                        </button>
                    </div>

                </div>

            </div>

            <!-- 2. HISTORY PANEL: Recent Wholesale Transactions -->
            @php
                $activeWholesaleRows = collect($wholesaleTransactions ?? [])->filter(fn ($t) => ($t->payment_status ?? '') !== 'cancelled');
                $recentWsOmset = (int) $activeWholesaleRows->sum('total_price');
                $recentWsCost = (int) $activeWholesaleRows->sum('total_cost');
                $recentWsProfit = $recentWsOmset - $recentWsCost;
                $recentWsMargin = $recentWsOmset > 0 ? round(($recentWsProfit / $recentWsOmset) * 100, 1) : 0;
            @endphp
            <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4 mt-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block">Riwayat Pembuatan Nota Partai Terakhir</span>
                        @if($activeWholesaleRows->count() > 0)
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] font-bold text-slate-500 mt-1">
                                <span>Omset: <strong class="text-slate-800">Rp {{ number_format($recentWsOmset, 0, ',', '.') }}</strong></span>
                                <span>Modal: <strong class="text-slate-700">Rp {{ number_format($recentWsCost, 0, ',', '.') }}</strong></span>
                                <span>Total Laba: <strong class="{{ $recentWsProfit >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">Rp {{ number_format($recentWsProfit, 0, ',', '.') }} ({{ $recentWsMargin }}%)</strong></span>
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('admin.transactions.index', ['transaction_type' => 'wholesale', 'filter_type' => 'bulanan']) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-extrabold transition whitespace-nowrap">
                        <span>Lihat Semua Nota Wholesale &rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto w-full max-w-full">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                            <tr>
                                <th class="px-5 py-4">Tanggal & Waktu</th>
                                <th class="px-5 py-4">Kode Nota</th>
                                <th class="px-5 py-4">Pelanggan</th>
                                <th class="px-5 py-4">Ringkasan Item</th>
                                <th class="px-5 py-4 text-right">Total Nota</th>
                                <th class="px-5 py-4 text-right">Modal (HPP)</th>
                                <th class="px-5 py-4 text-right">Keuntungan</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                            @forelse($wholesaleTransactions ?? [] as $wTrx)
                                @php
                                    $wIsCancelled = ($wTrx->payment_status ?? '') === 'cancelled';
                                    $wTotal = (int) ($wTrx->total_price ?? 0);
                                    $wCost = (int) ($wTrx->total_cost ?? 0);
                                    $wProfit = $wTotal - $wCost;
                                    $wMargin = $wTotal > 0 ? round(($wProfit / $wTotal) * 100, 1) : 0;
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-5 py-4 text-slate-500 text-xs whitespace-nowrap">
                                        {{ $wTrx->created_at->translatedFormat('d M Y - H:i') }}
                                    </td>
                                    <td class="px-5 py-4 text-emerald-700 font-mono text-xs">
                                        {{ $wTrx->transaction_code }}
                                    </td>
                                    <td class="px-5 py-4 text-xs">
                                        <div class="text-slate-800 font-bold">{{ $wTrx->customer_name }}</div>
                                        @if($wTrx->customer_phone)
                                            <div class="text-slate-400 text-[10px]">WA: {{ $wTrx->customer_phone }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-slate-700 text-xs">
                                        <div class="flex flex-wrap gap-1 max-w-[280px]">
                                            @foreach(explode(', ', $wTrx->items_summary) as $itemStr)
                                                @if(trim($itemStr))
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-50/60 text-emerald-800 border border-emerald-100/50">
                                                        {{ trim($itemStr) }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right text-slate-800 font-extrabold whitespace-nowrap">
                                        Rp {{ number_format($wTotal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-right text-slate-500 font-bold text-xs whitespace-nowrap">
                                        @if($wIsCancelled)
                                            <span class="text-slate-400">-</span>
                                        @else
                                            Rp {{ number_format($wCost, 0, ',', '.') }}
                                            @if($wCost === 0 && $wTotal > 0)
                                                <div class="text-[9px] text-amber-600 font-bold">Modal belum diisi</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        @if($wIsCancelled)
                                            <span class="text-xs text-slate-400">-</span>
                                        @else
                                            <div class="font-extrabold {{ $wProfit >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                                {{ $wProfit < 0 ? '-' : '' }}Rp {{ number_format(abs($wProfit), 0, ',', '.') }}
                                            </div>
                                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-extrabold {{ $wProfit < 0 ? 'bg-rose-50 text-rose-700' : ($wMargin >= 15 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') }}">
                                                Margin {{ $wMargin }}%
                                            </span>
                                        @endif
                                    </td>
                                    <td id="wholesale-status-{{ $wTrx->id }}" class="px-5 py-4 text-center whitespace-nowrap">
                                        @if(($wTrx->payment_status ?? '') === 'cancelled')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700 border border-slate-300">Dibatalkan</span>
                                        @elseif($wTrx->is_paid)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Lunas</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 border border-rose-200">Tempo</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <!-- Edit Nota Partai -->
                                            <button type="button"
                                                    @click="openEditWholesaleModal({{ $wTrx->id }})"
                                                    class="p-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 transition duration-150 text-xs text-center inline-flex items-center justify-center"
                                                    title="Edit Nota Partai">
                                                <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <!-- Print Screen -->
                                            <a href="{{ route('admin.wholesale-transactions.print', $wTrx) }}" 
                                               target="_blank"
                                               class="p-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 transition duration-150 text-xs text-center inline-flex items-center justify-center"
                                               title="Cetak Nota (A4)" style="text-decoration: none;">
                                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            </a>
                                            <!-- Download PDF -->
                                            <a href="{{ route('admin.wholesale-transactions.print', [$wTrx, 'format' => 'pdf']) }}" 
                                               target="_blank"
                                               class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-100 transition duration-150 text-xs text-center inline-flex items-center justify-center"
                                               title="Unduh PDF" style="text-decoration: none;">
                                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </a>
                                            <!-- Delete Transaction -->
                                            <button type="button"
                                                    @click="deleteWholesaleTransaction({{ $wTrx->id }})"
                                                    class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-100 transition duration-150 text-xs text-center inline-flex items-center justify-center"
                                                    title="Hapus Transaksi (Kembalikan Stok)">
                                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                            <!-- Quick Mark As Paid -->
                                            <span id="wholesale-action-btn-{{ $wTrx->id }}">
                                                @if(!$wTrx->is_paid && ($wTrx->payment_status ?? '') !== 'cancelled')
                                                    <button type="button"
                                                            @click="markWholesalePaid({{ $wTrx->id }})"
                                                            class="px-2.5 py-1.5 text-[10px] font-bold bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg transition duration-150 shadow-sm"
                                                            title="Tandai Lunas">
                                                        Tandai Lunas
                                                    </button>
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-12 text-center text-slate-400 font-semibold">
                                        Belum ada riwayat pembuatan nota partai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- 4.5 RECEIVABLES (KELOLA PIUTANG) TAB CONTENT -->
        <div x-show="activeTab === 'receivables'" class="flex flex-col gap-6" style="display: none;">
            <style>
                .receivables-flex-container {
                    display: flex;
                    flex-direction: column;
                    gap: 24px;
                    width: 100%;
                }
                .receivables-left-panel {
                    width: 100%;
                    transition: all 0.3s ease;
                }
                .receivables-right-panel {
                    width: 100%;
                    transition: all 0.3s ease;
                }
                @media (min-width: 1024px) {
                    .receivables-flex-container {
                        flex-direction: row;
                        align-items: start;
                    }
                    .receivables-left-panel.split-view {
                        width: 40% !important;
                    }
                    .receivables-left-panel.full-view {
                        width: 100% !important;
                    }
                    .receivables-right-panel {
                        width: 60% !important;
                    }
                }
            </style>

            <!-- Sub-tab Navigation for Kelola Piutang -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="inline-flex p-1.5 bg-slate-100 rounded-2xl border border-slate-200/80 text-xs font-bold gap-1 overflow-x-auto">
                    <button type="button" 
                            @click="receivablesSubTab = 'active'"
                            :class="receivablesSubTab === 'active' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap">
                        <span>Piutang Aktif</span>
                        <template x-if="receivables.length > 0">
                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-rose-100 text-rose-700 font-extrabold" x-text="receivables.length"></span>
                        </template>
                    </button>
                    <button type="button" 
                            @click="receivablesSubTab = 'history'; fetchReceivablesHistory()"
                            :class="receivablesSubTab === 'history' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap">
                        <span>Riwayat Piutang Lunas</span>
                        <template x-if="receivablesHistory.length > 0">
                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-800 font-extrabold" x-text="receivablesHistory.length"></span>
                        </template>
                    </button>
                    <button type="button" 
                            @click="receivablesSubTab = 'logs'; fetchReceivablesHistory()"
                            :class="receivablesSubTab === 'logs' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap">
                        <span>Log Pembayaran Masuk</span>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Search bar for History / Logs -->
                    <div x-show="receivablesSubTab !== 'active'" class="w-full sm:w-64">
                        <input type="text"
                               x-model="receivablesHistorySearch"
                               placeholder="Cari pelanggan / invoice..."
                               class="w-full border-slate-200 rounded-xl text-xs font-semibold focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3 shadow-inner bg-white">
                    </div>

                    <!-- Tombol Catat Piutang Manual -->
                    <button type="button" 
                            @click="openManualReceivableModal()"
                            class="px-4 py-2 bg-gradient-to-r from-emerald-700 to-teal-700 hover:from-emerald-800 hover:to-teal-800 text-white rounded-2xl font-extrabold text-xs tracking-wide transition duration-150 flex items-center gap-2 shadow-md shadow-emerald-700/10 active:scale-95 shrink-0 whitespace-nowrap">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>+ Catat Piutang Manual</span>
                    </button>
                </div>
            </div>

            <!-- 3 STATS CARDS: REKAP KELOLA PIUTANG -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-rose-600 to-rose-800 p-4 rounded-2xl text-white shadow-md flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-rose-100">Sisa Piutang Berjalan (Belum Cair)</p>
                        <h4 class="text-xl font-black mt-0.5" x-text="formatRupiah(totalReceivablesOutstanding)"></h4>
                        <p class="text-[10px] text-rose-200 mt-0.5" x-text="receivables.length + ' Pelanggan Tempo Aktif'"></p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 p-4 rounded-2xl text-white shadow-md flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">Total Pembayaran Masuk (DP & Cicilan)</p>
                        <h4 class="text-xl font-black mt-0.5" x-text="formatRupiah(totalReceivablesPaid)"></h4>
                        <p class="text-[10px] text-emerald-200 mt-0.5">Sudah terealisasi ke kas</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-slate-700 to-slate-900 p-4 rounded-2xl text-white shadow-md flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-300">Total Faktur Tagihan Tempo</p>
                        <h4 class="text-xl font-black mt-0.5" x-text="formatRupiah(totalReceivablesOriginal)"></h4>
                        <p class="text-[10px] text-slate-300 mt-0.5">Nilai kotor transaksi tempo</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- SUB-TAB 1: PIUTANG AKTIF -->
            <div x-show="receivablesSubTab === 'active'" class="receivables-flex-container">
                
                <!-- LEFT PANEL: Customer List -->
                <div :class="selectedCustomer ? 'receivables-left-panel split-view' : 'receivables-left-panel full-view'" class="flex flex-col gap-6 shrink-0">
                    <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Daftar Rekap Piutang Pelanggan</span>
                        </div>
                        
                        <div class="overflow-x-auto w-full">
                            <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                                <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                                    <tr>
                                        <th class="px-4 py-3">Pelanggan</th>
                                        <th class="px-4 py-3 text-right">Total Piutang</th>
                                        <th class="px-4 py-3 text-right">Sudah Dibayar</th>
                                        <th class="px-4 py-3 text-right text-rose-600">Sisa Utang</th>
                                        <th class="px-4 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                                    <template x-for="c in receivables" :key="c.customer_name">
                                        <tr :class="selectedCustomer && selectedCustomer.customer_name === c.customer_name ? 'bg-slate-50' : ''" class="hover:bg-slate-50/50 transition duration-150">
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <div class="font-extrabold text-slate-800" x-text="c.customer_name"></div>
                                                <div class="text-[10px] text-slate-400" x-text="c.customer_phone || '-'"></div>
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap" x-text="formatRupiah(c.total_original)"></td>
                                            <td class="px-4 py-3.5 text-right text-emerald-600 whitespace-nowrap" x-text="formatRupiah(c.total_paid)"></td>
                                            <td class="px-4 py-3.5 text-right text-rose-600 font-extrabold whitespace-nowrap" x-text="formatRupiah(c.total_outstanding)"></td>
                                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                                <button type="button" 
                                                        @click="selectedCustomer = c"
                                                        class="px-3 py-1.5 text-xs font-bold bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg transition duration-150 border border-slate-200">
                                                    Detail
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="receivables.length === 0">
                                        <tr>
                                            <td colspan="5" class="px-4 py-12 text-center text-slate-400 font-semibold">
                                                <div class="flex flex-col items-center justify-center gap-2">
                                                    <span class="font-bold text-slate-700 text-sm">Tidak ada piutang aktif saat ini. Semua tagihan telah lunas.</span>
                                                    <button type="button" 
                                                            @click="receivablesSubTab = 'history'; fetchReceivablesHistory()"
                                                            class="mt-2 px-3.5 py-1.5 text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl border border-emerald-200 transition">
                                                        Lihat Riwayat Piutang Lunas &rarr;
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- RIGHT PANEL: Customer Debt Invoices & Installment Logs -->
                <div x-show="selectedCustomer" class="receivables-right-panel flex flex-col gap-6 shrink-0" style="display: none;">
                    <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <div>
                                <span class="text-xs font-black text-slate-400 uppercase tracking-wider block">Pelanggan Terpilih</span>
                                <h3 class="text-base font-extrabold text-slate-800" x-text="selectedCustomer ? selectedCustomer.customer_name : ''"></h3>
                            </div>
                            <button type="button" 
                                    @click="selectedCustomer = null"
                                    class="px-3 py-1.5 text-xs font-bold bg-slate-50 hover:bg-slate-100 text-slate-500 rounded-xl border border-slate-200 transition duration-150">
                                Tutup Detail
                            </button>
                        </div>

                        <!-- Customer Summary Stats -->
                        <div class="flex flex-row gap-3 bg-slate-50/50 p-4 rounded-2xl border border-slate-100 justify-between">
                            <div style="flex: 1;">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block tracking-wide">Total Pembelian</span>
                                <span class="text-sm font-extrabold text-slate-800" x-text="selectedCustomer ? formatRupiah(selectedCustomer.total_original) : ''"></span>
                            </div>
                            <div style="flex: 1; border-left: 1px solid #e2e8f0; padding-left: 12px;">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block tracking-wide">Sudah Dicicil</span>
                                <span class="text-sm font-extrabold text-emerald-600" x-text="selectedCustomer ? formatRupiah(selectedCustomer.total_paid) : ''"></span>
                            </div>
                            <div style="flex: 1; border-left: 1px solid #e2e8f0; padding-left: 12px;">
                                <span class="text-[10px] font-bold text-slate-400 uppercase block tracking-wide text-rose-600">Sisa Piutang</span>
                                <span class="text-sm font-black text-rose-600" x-text="selectedCustomer ? formatRupiah(selectedCustomer.total_outstanding) : ''"></span>
                            </div>
                        </div>

                        <!-- Bayar Cicilan Akumulatif (Total Hutang Pelanggan) -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-emerald-50/70 border border-emerald-200/80 p-3.5 rounded-2xl">
                            <div class="text-xs text-emerald-900">
                                <strong class="block font-extrabold">Bayar Cicilan ke Total Hutang (Akumulatif)</strong>
                                <span class="text-[11px] text-emerald-700">Nominal otomatis memotong nota tertua terlebih dahulu.</span>
                            </div>
                            <button type="button"
                                    @click="openAccumulativeInstallmentModal(selectedCustomer)"
                                    class="px-4 py-2.5 text-xs font-extrabold bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl transition shadow-md shadow-emerald-700/15 shrink-0 whitespace-nowrap">
                                Bayar Akumulatif
                            </button>
                        </div>

                        <!-- Outstanding Invoices List -->
                        <div class="flex flex-col gap-4 mt-2">
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wider block">Daftar Invoice Belum Lunas</span>
                            
                            <template x-for="t in (selectedCustomer ? selectedCustomer.transactions : [])" :key="t.id">
                                <div class="bg-slate-50/30 border border-slate-100 hover:border-slate-200 p-5 rounded-2xl flex flex-col gap-4 transition">
                                    <!-- Invoice Main Info -->
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="text-xs font-black text-emerald-800" x-text="t.transaction_code"></span>
                                            <span class="text-[10px] text-slate-400 block" x-text="t.date"></span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs text-slate-400 block">Sisa Tagihan</span>
                                            <span class="text-sm font-extrabold text-rose-600" x-text="formatRupiah(t.outstanding_amount)"></span>
                                        </div>
                                    </div>

                                    <!-- Price summary -->
                                    <div class="flex justify-between text-xs text-slate-600 border-t border-slate-100 pt-3">
                                        <span>Total Belanja: <strong class="text-slate-800" x-text="formatRupiah(t.total_price)"></strong></span>
                                        <span>Telah Dibayar: <strong class="text-emerald-700" x-text="formatRupiah(t.paid_amount)"></strong></span>
                                    </div>

                                    <!-- Installment Logs for this Invoice -->
                                    <div class="bg-white p-4 rounded-xl border border-slate-100/80 flex flex-col gap-2">
                                        <span class="text-[10px] font-bold text-slate-400 tracking-wide block">Log Pembayaran Cicilan</span>
                                        
                                        <div class="flex flex-col gap-1.5 max-h-36 overflow-y-auto pr-1">
                                            <template x-for="inst in t.installments" :key="inst.id">
                                                <div class="flex justify-between items-center text-xs border-b border-slate-50 pb-1.5 last:border-0 last:pb-0">
                                                    <div>
                                                        <span class="font-extrabold text-slate-800" x-text="formatRupiah(inst.amount)"></span>
                                                        <span class="text-[9px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded font-bold" x-text="inst.payment_method"></span>
                                                        <span class="text-[10px] text-slate-400 block" x-text="inst.note || '-'"></span>
                                                    </div>
                                                    <span class="text-[10px] text-slate-400 font-bold" x-text="inst.date"></span>
                                                </div>
                                            </template>
                                            <template x-if="t.installments.length === 0">
                                                <span class="text-xs text-slate-400 italic">Belum ada cicilan yang masuk.</span>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex gap-2 justify-end pt-2 border-t border-slate-100">
                                        <!-- Open Installment Payment Modal -->
                                        <button type="button"
                                                @click="openInstallmentModal(t)"
                                                class="px-4 py-2 text-xs font-extrabold bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl transition shadow-md shadow-emerald-700/10">
                                            Bayar Cicilan
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SUB-TAB 2: RIWAYAT PIUTANG LUNAS -->
            <div x-show="receivablesSubTab === 'history'" class="flex flex-col gap-6" style="display: none;">
                <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Riwayat Nota Piutang Yang Telah Lunas</span>
                            <p class="text-[11px] text-slate-400 font-medium">Daftar transaksi nota partai tempo yang telah selesai dibayar dan dilunasi</p>
                        </div>
                        <button type="button" 
                                @click="fetchReceivablesHistory()" 
                                class="self-start sm:self-auto px-3 py-1.5 text-xs font-bold bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Segarkan</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                            <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                                <tr>
                                    <th class="px-4 py-3">Tanggal Nota</th>
                                    <th class="px-4 py-3">Kode Nota</th>
                                    <th class="px-4 py-3">Pelanggan</th>
                                    <th class="px-4 py-3">Ringkasan Produk</th>
                                    <th class="px-4 py-3 text-right">Total Belanja</th>
                                    <th class="px-4 py-3 text-right text-emerald-600">Total Terbayar</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                                <template x-for="t in filteredReceivablesHistory" :key="t.id">
                                    <tr class="hover:bg-slate-50/50 transition duration-150">
                                        <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                            <div class="font-bold text-slate-700" x-text="t.date"></div>
                                            <div class="text-[10px] text-slate-400" x-text="'Lunas: ' + (t.last_payment_date || '-')"></div>
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-xs font-mono font-bold text-emerald-800" x-text="t.transaction_code"></td>
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <div class="font-extrabold text-slate-800" x-text="t.customer_name"></div>
                                            <div class="text-[10px] text-slate-400" x-text="t.customer_phone ? 'WA: ' + t.customer_phone : '-'"></div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-slate-600 max-w-[260px]">
                                            <div class="flex flex-wrap gap-1">
                                                <template x-for="(item, idx) in (t.parsed_items || [])" :key="idx">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-50 text-slate-700 border border-slate-200/80">
                                                        <span class="font-extrabold text-slate-800" x-text="item.name"></span>
                                                        <span class="text-emerald-700 font-extrabold ml-1" x-text="'(' + item.display_qty + ')'"></span>
                                                    </span>
                                                </template>
                                                <template x-if="!t.parsed_items || t.parsed_items.length === 0">
                                                    <span class="truncate block text-slate-600" :title="t.items_summary" x-text="t.items_summary || '-'"></span>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap font-bold text-slate-700" x-text="formatRupiah(t.total_price)"></td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap font-extrabold text-emerald-600" x-text="formatRupiah(t.total_paid)"></td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Lunas</span>
                                            <div class="text-[9px] text-slate-400 mt-0.5" x-text="t.installments_count ? t.installments_count + 'x Cicilan' : 'Langsung'"></div>
                                        </td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button" 
                                                        @click="selectedHistoryTrx = t"
                                                        class="px-2.5 py-1.5 text-xs font-bold bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg transition duration-150 border border-slate-200"
                                                        title="Detail Cicilan">
                                                    Detail
                                                </button>
                                                <a :href="'/admin/wholesale-transactions/' + t.id + '/print'" 
                                                   target="_blank"
                                                   class="p-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 transition text-xs inline-flex items-center justify-center"
                                                   title="Cetak Nota">
                                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                </a>
                                                <a :href="'/admin/wholesale-transactions/' + t.id + '/print?format=pdf'" 
                                                   target="_blank"
                                                   class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-100 transition text-xs inline-flex items-center justify-center"
                                                   title="Unduh PDF">
                                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="filteredReceivablesHistory.length === 0">
                                    <tr>
                                        <td colspan="8" class="px-4 py-12 text-center text-slate-400 font-semibold">
                                            Belum ada riwayat piutang yang selesai dilunasi.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SUB-TAB 3: LOG PEMBAYARAN CICILAN MASUK -->
            <div x-show="receivablesSubTab === 'logs'" class="flex flex-col gap-6" style="display: none;">
                <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Log Riwayat Pembayaran Cicilan Masuk</span>
                            <p class="text-[11px] text-slate-400 font-medium">Semua transaksi pembayaran cicilan piutang yang telah diterima dan tercatat di sistem</p>
                        </div>
                        <button type="button" 
                                @click="fetchReceivablesHistory()" 
                                class="self-start sm:self-auto px-3 py-1.5 text-xs font-bold bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Segarkan</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
                            <thead class="bg-slate-50 font-bold text-slate-500 uppercase tracking-wider text-xs">
                                <tr>
                                    <th class="px-4 py-3">Waktu Bayar</th>
                                    <th class="px-4 py-3">Invoice Nota</th>
                                    <th class="px-4 py-3">Pelanggan</th>
                                    <th class="px-4 py-3 text-right">Nominal Masuk</th>
                                    <th class="px-4 py-3 text-center">Metode</th>
                                    <th class="px-4 py-3">Keterangan / Catatan</th>
                                    <th class="px-4 py-3 text-center">Status Nota</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-semibold text-slate-800">
                                <template x-for="l in filteredReceivablesLogs" :key="l.id">
                                    <tr class="hover:bg-slate-50/50 transition duration-150">
                                        <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-500 font-semibold" x-text="l.date"></td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-xs font-mono font-bold text-emerald-800" x-text="l.transaction_code"></td>
                                        <td class="px-4 py-3.5 whitespace-nowrap font-extrabold text-slate-800 text-xs" x-text="l.customer_name"></td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap font-extrabold text-emerald-600 text-xs" x-text="formatRupiah(l.amount)"></td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold" 
                                                  :class="l.payment_method === 'Tunai' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-100 text-blue-800 border border-blue-200'"
                                                  x-text="l.payment_method">
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-slate-600" x-text="l.note || '-'"></td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <template x-if="l.is_settled">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">Lunas</span>
                                            </template>
                                            <template x-if="!l.is_settled">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 border border-rose-200">Tempo</span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="filteredReceivablesLogs.length === 0">
                                    <tr>
                                        <td colspan="7" class="px-4 py-12 text-center text-slate-400 font-semibold">
                                            Belum ada log pembayaran cicilan tercatat.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- DETAIL RIWAYAT PIUTANG MODAL -->
            <div x-show="selectedHistoryTrx" 
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm"
                 style="display: none;">
                <div class="modal-card bg-white p-6 rounded-3xl border border-slate-100 shadow-2xl w-full max-w-lg max-h-screen overflow-y-auto"
                     @click.away="selectedHistoryTrx = null">
                    
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
                        <div>
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wider block">Rincian Pelunasan Piutang</span>
                            <h3 class="text-base font-extrabold text-slate-800" x-text="selectedHistoryTrx ? selectedHistoryTrx.transaction_code : ''"></h3>
                        </div>
                        <button type="button" @click="selectedHistoryTrx = null" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <template x-if="selectedHistoryTrx">
                        <div class="flex flex-col gap-4">
                            <!-- Info Pelanggan & Nilai -->
                            <div class="bg-slate-50/60 p-4 rounded-2xl border border-slate-100 flex flex-col gap-2 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Pelanggan:</span>
                                    <strong class="text-slate-800" x-text="selectedHistoryTrx.customer_name"></strong>
                                </div>
                                <div class="flex justify-between" x-show="selectedHistoryTrx.customer_phone">
                                    <span class="text-slate-500">No. WhatsApp:</span>
                                    <span class="text-slate-700 font-semibold" x-text="selectedHistoryTrx.customer_phone"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Tanggal Transaksi:</span>
                                    <span class="text-slate-700 font-semibold" x-text="selectedHistoryTrx.date"></span>
                                </div>
                                <div class="flex justify-between border-t border-slate-100/80 pt-2 font-bold">
                                    <span class="text-slate-500">Total Nilai Tagihan:</span>
                                    <span class="text-emerald-700 font-extrabold" x-text="formatRupiah(selectedHistoryTrx.total_price)"></span>
                                </div>
                                <div class="flex justify-between font-bold">
                                    <span class="text-slate-500">Status Pembayaran:</span>
                                    <span class="text-emerald-600 font-extrabold">LUNAS (100%)</span>
                                </div>
                            </div>

                            <!-- Ringkasan Produk Terstruktur -->
                            <div class="flex flex-col gap-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] font-bold text-slate-400 tracking-wide block uppercase">Barang / Produk Dibeli</span>
                                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100" 
                                          x-text="(selectedHistoryTrx.parsed_items ? selectedHistoryTrx.parsed_items.length : 0) + ' Macam Produk'"></span>
                                </div>
                                
                                <div class="border border-slate-200/80 rounded-2xl overflow-hidden bg-white shadow-sm">
                                    <table class="min-w-full text-xs divide-y divide-slate-100">
                                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                                            <tr>
                                                <th class="px-3.5 py-2.5 text-left">Nama Produk</th>
                                                <th class="px-3 py-2.5 text-center">Jumlah</th>
                                                <th class="px-3 py-2.5 text-right">Harga Satuan</th>
                                                <th class="px-3.5 py-2.5 text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                            <template x-for="(item, idx) in (selectedHistoryTrx.parsed_items || [])" :key="idx">
                                                <tr class="hover:bg-slate-50/70 transition">
                                                    <td class="px-3.5 py-2.5">
                                                        <span class="font-extrabold text-slate-800 block text-xs" x-text="item.name"></span>
                                                    </td>
                                                    <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                                        <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-800 font-bold text-[11px] border border-emerald-100/70" x-text="item.display_qty"></span>
                                                    </td>
                                                    <td class="px-3 py-2.5 text-right whitespace-nowrap text-slate-500 font-semibold text-xs" x-text="item.unit_price > 0 ? formatRupiah(item.unit_price) : '-'"></td>
                                                    <td class="px-3.5 py-2.5 text-right whitespace-nowrap font-extrabold text-emerald-700 text-xs" x-text="item.total_price > 0 ? formatRupiah(item.total_price) : '-'"></td>
                                                </tr>
                                            </template>
                                            <template x-if="!selectedHistoryTrx.parsed_items || selectedHistoryTrx.parsed_items.length === 0">
                                                <tr>
                                                    <td colspan="4" class="px-3.5 py-3 text-slate-500 italic" x-text="selectedHistoryTrx.items_summary || '-'"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Log Pembayaran Cicilan -->
                            <div class="flex flex-col gap-2">
                                <span class="text-[10px] font-bold text-slate-400 tracking-wide block uppercase">Riwayat Pembayaran & Cicilan:</span>
                                <div class="flex flex-col gap-2 max-h-48 overflow-y-auto pr-1">
                                    <template x-for="(inst, idx) in selectedHistoryTrx.installments" :key="inst.id">
                                        <div class="p-3 rounded-xl border border-slate-100 bg-emerald-50/20 flex justify-between items-center text-xs">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-extrabold text-slate-800" x-text="formatRupiah(inst.amount)"></span>
                                                    <span class="text-[9px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded font-bold" x-text="inst.payment_method"></span>
                                                </div>
                                                <span class="text-[10px] text-slate-400 block mt-0.5" x-text="inst.note || 'Pembayaran cicilan'"></span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 font-bold whitespace-nowrap" x-text="inst.date"></span>
                                        </div>
                                    </template>
                                    <template x-if="!selectedHistoryTrx.installments || selectedHistoryTrx.installments.length === 0">
                                        <span class="text-xs text-slate-400 italic">Pelunasan langsung saat pembuatan nota.</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div class="flex gap-2 justify-end pt-3 border-t border-slate-100">
                                <button type="button" 
                                        @click="selectedHistoryTrx = null"
                                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold text-xs transition">
                                    Tutup
                                </button>
                                <a :href="'/admin/wholesale-transactions/' + selectedHistoryTrx.id + '/print'" 
                                   target="_blank"
                                   class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-extrabold text-xs transition flex items-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    <span>Cetak Nota</span>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- INSTALLMENT MODAL DIALOG -->
        <div x-show="showInstallmentModal" 
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div class="modal-card bg-white p-6 rounded-3xl border border-slate-100 shadow-2xl w-full max-w-md max-h-screen overflow-y-auto"
                 @click.away="showInstallmentModal = false">
                
                <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-base font-extrabold text-slate-800">Catat Cicilan Pembayaran</h3>
                    <button type="button" @click="showInstallmentModal = false" class="text-slate-400 hover:text-slate-600 font-bold p-1 rounded-lg">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="flex flex-col gap-4">
                    <!-- Invoice Details -->
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100 flex flex-col gap-1 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500" x-text="installmentForm.mode === 'accumulative' ? 'Pelanggan:' : 'Invoice:'"></span>
                            <strong class="text-emerald-800" x-text="installmentForm.mode === 'accumulative' ? (installmentForm.customer_name + ' · ' + installmentForm.transaction_code) : installmentForm.transaction_code"></strong>
                        </div>
                        <div class="flex justify-between border-t border-slate-100/80 pt-1.5 mt-1.5 font-bold">
                            <span class="text-slate-500" x-text="installmentForm.mode === 'accumulative' ? 'Total Sisa Hutang:' : 'Maksimal Sisa Tagihan:'"></span>
                            <span class="text-rose-600 font-extrabold" x-text="formatRupiah(installmentForm.max_amount)"></span>
                        </div>
                        <div x-show="installmentForm.mode === 'accumulative'" class="text-[11px] text-emerald-700 font-semibold pt-1">
                            Pembayaran otomatis memotong nota tertua terlebih dahulu hingga lunas.
                        </div>
                    </div>

                    <!-- Amount Input -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nominal Pembayaran (Rp)</label>
                        <input type="number" 
                               x-model="installmentForm.amount" 
                               placeholder="Masukkan nominal bayar..." 
                               class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4 text-right">
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Metode Pembayaran</label>
                        <select x-model="installmentForm.payment_method" class="w-full border-slate-200 rounded-xl text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3 shadow-inner bg-slate-50 text-slate-700">
                            <option value="Tunai">Uang Tunai (Cash)</option>
                            <option value="Transfer Bank">Transfer Rekening Bank</option>
                        </select>
                    </div>

                    <!-- Note -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Catatan / Keterangan</label>
                        <input type="text" 
                               x-model="installmentForm.note" 
                               placeholder="Contoh: Pembayaran cicilan ke-2" 
                               class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                    </div>

                    <!-- Action buttons -->
                    <div class="flex gap-3 justify-end pt-3 border-t border-slate-100">
                        <button type="button" 
                                @click="showInstallmentModal = false"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold text-xs tracking-wide uppercase transition duration-150">
                            Batal
                        </button>
                        <button type="button" 
                                @click="submitInstallment()"
                                :disabled="installmentForm.submitting"
                                :class="installmentForm.submitting ? 'opacity-60 cursor-not-allowed' : 'hover:bg-emerald-800'"
                                class="px-5 py-2.5 bg-emerald-700 text-white rounded-2xl font-extrabold text-xs tracking-wide uppercase transition duration-150 shadow-md shadow-emerald-700/10">
                            <span x-text="installmentForm.submitting ? 'Menyimpan...' : 'Simpan Pembayaran'">Simpan Pembayaran</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL CATAT PIUTANG MANUAL (BARANG SUDAH DIDATA / SALDO AWAL TANPA POTONG STOK) -->
        <div x-show="showManualReceivableModal" 
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
             style="display: none;">
            <div class="modal-card bg-white p-6 rounded-3xl border border-slate-100 shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
                 @click.away="showManualReceivableModal = false">
                
                <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Catat Piutang Manual</h3>
                        <p class="text-xs text-slate-400 font-medium">Input piutang/tempo untuk barang yang sudah dikeluarkan/didata sebelumnya</p>
                    </div>
                    <button type="button" @click="showManualReceivableModal = false" class="text-slate-400 hover:text-slate-600 font-bold p-1 rounded-lg">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200/80 mb-4 flex items-start gap-2.5 text-xs text-amber-800">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span><strong>Tanpa Potong Stok:</strong> Fitur ini mencatat tagihan piutang resmi ke sistem. Stok inventori barang <strong>tidak akan dipotong lagi</strong> (mencegah stok minus/dobel pengurangan).</span>
                </div>

                <form @submit.prevent="submitManualReceivable()" class="flex flex-col gap-4">
                    <!-- Nama Pelanggan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Nama Pelanggan / Toko <span class="text-rose-500">*</span></label>
                        <input type="text" 
                               x-model="manualReceivableForm.customer_name" 
                               placeholder="Contoh: Haji Umar / Toko Berkah" 
                               required
                               class="w-full border-slate-200 rounded-xl font-bold text-sm py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner">
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Nomor WhatsApp (Opsional)</label>
                        <input type="text" 
                               x-model="manualReceivableForm.customer_phone" 
                               placeholder="Contoh: 081234567890" 
                               class="w-full border-slate-200 rounded-xl font-semibold text-sm py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner">
                    </div>

                    <!-- Rincian / Keterangan Barang -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Keterangan / Rincian Barang <span class="text-rose-500">*</span></label>
                        <textarea x-model="manualReceivableForm.description" 
                                  placeholder="Contoh: Pengambilan Kurma Sukari 10 Dus tempo minggu lalu..." 
                                  rows="2"
                                  required
                                  class="w-full border-slate-200 rounded-xl font-semibold text-sm py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Total Nilai Piutang -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Total Tagihan (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" 
                                   x-model="manualReceivableForm.amount" 
                                   placeholder="Contoh: 1500000" 
                                   required
                                   class="w-full border-slate-200 rounded-xl font-black text-sm py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner text-rose-600">
                        </div>

                        <!-- Uang Muka / DP Awal -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Uang Muka / DP (Rp)</label>
                            <input type="number" 
                                   x-model="manualReceivableForm.down_payment" 
                                   placeholder="0 jika belum bayar" 
                                   class="w-full border-slate-200 rounded-xl font-black text-sm py-2 px-3 focus:border-teal-500 focus:ring-teal-500 shadow-inner text-teal-700">
                        </div>
                    </div>

                    <!-- Tanggal Transaksi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Tanggal Transaksi</label>
                        <input type="date" 
                               x-model="manualReceivableForm.transaction_date" 
                               class="w-full border-slate-200 rounded-xl font-semibold text-sm py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-inner">
                    </div>

                    <!-- Ringkasan Sisa Piutang -->
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100 flex justify-between items-center text-xs">
                        <span class="font-bold text-slate-500">Sisa Tagihan Piutang:</span>
                        <span class="font-black text-sm text-rose-600" 
                              x-text="formatRupiah(Math.max(0, (parseInt(manualReceivableForm.amount) || 0) - (parseInt(manualReceivableForm.down_payment) || 0)))"></span>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-2 border-t border-slate-100">
                        <button type="button" 
                                @click="showManualReceivableModal = false"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold text-xs tracking-wide uppercase transition duration-150">
                            Batal
                        </button>
                        <button type="submit" 
                                :disabled="manualReceivableForm.submitting"
                                class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white rounded-2xl font-extrabold text-xs tracking-wide uppercase transition duration-150 shadow-md shadow-emerald-700/10 flex items-center gap-1.5">
                            <span x-show="!manualReceivableForm.submitting">Simpan Piutang</span>
                            <span x-show="manualReceivableForm.submitting">Menyimpan...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- 5. SHOP SETTINGS TAB CONTENT -->
        <div x-show="activeTab === 'settings'" class="flex flex-col gap-6" style="display: none;">
            
            <!-- Sync Banner dari API Profile Web -->
            <div class="bg-gradient-to-r from-emerald-800 to-teal-900 p-6 rounded-3xl text-white shadow-lg flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-white">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-base tracking-tight text-white">Sinkronkan Profil Toko dari Web API</h4>
                        <p class="text-xs text-emerald-100/90 mt-0.5">Ambil & perbarui otomatis Nama Toko, Logo, Alamat, WA, Jam Operasional, & Medsos dari <span class="font-mono text-amber-200">pusatkurmacianjur.my.id/api/profile</span></p>
                    </div>
                </div>
                <form action="{{ route('admin.settings.sync_profile') }}" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin memperbarui data profil toko dari API web profil?')" class="px-5 py-2.5 bg-amber-400 hover:bg-amber-300 text-emerald-950 font-black rounded-xl text-xs uppercase tracking-wider transition-all duration-200 shadow-md flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4 text-emerald-950" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Sync Data Profil</span>
                    </button>
                </form>
            </div>

            <!-- Akses Cepat Banner Promo & Kupon Shop -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('admin.banners.index') }}" class="bg-white dark:bg-dp-900 border border-slate-200 dark:border-dp-700 hover:border-emerald-400 rounded-2xl p-4 shadow-sm flex items-center justify-between gap-4 transition-all group">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-800 dark:text-slate-100 group-hover:text-emerald-700 transition-colors">Kelola Banner Promo Shop</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Unggah poster Canva atau buat banner editorial kampanye di bagian atas katalog.</p>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 text-xs font-bold shrink-0">Buka</span>
                </a>
                <a href="{{ route('admin.promos.index') }}" class="bg-white dark:bg-dp-900 border border-slate-200 dark:border-dp-700 hover:border-amber-400 rounded-2xl p-4 shadow-sm flex items-center justify-between gap-4 transition-all group">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-800 dark:text-slate-100 group-hover:text-amber-700 transition-colors">Kelola Promo &amp; Kupon</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Atur diskon produk, Buy 2 Get 1, dan kupon yang otomatis tampil di jalur Promo Hari Ini.</p>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-lg bg-amber-50 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 text-xs font-bold shrink-0">Buka</span>
                </a>
            </div>
            @php
                $shopPreviewInit = [
                    'name' => $settings['shop_name'] ?? 'Pusat Kurma',
                    'tagline' => $settings['shop_tagline'] ?? 'Cianjur Premium Dates',
                    'whatsapp' => $settings['shop_whatsapp'] ?? '6281234567890',
                    'heroBadge' => $settings['shop_hero_badge'] ?? '',
                    'heroTitle' => $settings['shop_hero_title'] ?? 'Katalog Digital Pusat Kurma Cianjur',
                    'heroDesc' => $settings['shop_hero_desc'] ?? 'Cek pilihan kurma premium, oleh-oleh haji, dan status ketersediaan dari cabang Cianjur Kota Muka dan Ciranjang.',
                    'description' => $settings['shop_description'] ?? 'Distributor kurma premium terpercaya sejak 2010.',
                    'address' => $settings['shop_address'] ?? 'Cianjur, Jawa Barat',
                    'phone' => $settings['shop_phone'] ?? '+62 812-3456-7890',
                    'hours' => $settings['shop_operational_hours'] ?? 'Senin–Sabtu: 08.00–17.00',
                    'copyright' => $settings['shop_copyright'] ?? 'Pusat Kurma. Semua hak dilindungi.',
                    'maintenanceNotice' => $settings['shop_maintenance_notice'] ?? 'Kami sedang melakukan pemeliharaan sistem & pembaruan stok berkala. Untuk pemesanan produk dan informasi kurma, silakan hubungi layanan WhatsApp kami.',
                ];
            @endphp
            <form action="{{ route('admin.settings.update') }}"
                  method="POST"
                  class="w-full flex flex-col gap-6"
                  x-data="{
                      shopEnabled: {{ ($settings['shop_enabled'] ?? '1') !== '0' ? 'true' : 'false' }},
                      previewMode: 'desktop',
                      preview: {{ json_encode($shopPreviewInit) }},
                      sanitizedHeroTitle() {
                          const raw = this.preview.heroTitle || 'Katalog Digital Pusat Kurma Cianjur';
                          return raw.replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '').replace(/\son\w+\s*=/gi, ' data-removed=');
                      }
                  }">
                @csrf

                <!-- SAKLAR STATUS TOKO ONLINE (SHOP PUBLIK) -->
                <div x-data="{
                        isToggling: false,
                        async toggleShop() {
                            if (this.isToggling) return;
                            this.isToggling = true;
                            try {
                                const res = await fetch('{{ route('admin.settings.toggle_shop') }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                });
                                const data = await res.json();
                                if (data.success) {
                                    this.shopEnabled = data.shop_enabled;
                                    if (window.showToast) {
                                        window.showToast(data.message, data.shop_enabled ? 'success' : 'warning');
                                    } else {
                                        alert(data.message);
                                    }
                                }
                            } catch (err) {
                                alert('Gagal memperbarui status: ' + err.message);
                            } finally {
                                this.isToggling = false;
                            }
                        }
                    }"
                    class="p-6 rounded-3xl border transition-all duration-300 shadow-md"
                    :class="shopEnabled 
                        ? 'bg-gradient-to-br from-emerald-50 via-white to-teal-50/50 border-emerald-200 dark:bg-dp-800 dark:border-emerald-800/40' 
                        : 'bg-gradient-to-br from-rose-50 via-white to-amber-50/50 border-rose-200 dark:bg-dp-800 dark:border-rose-900/40'">

                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-colors duration-300"
                                 :class="shopEnabled ? 'bg-emerald-600 text-white shadow-emerald-500/20 shadow-lg' : 'bg-rose-600 text-white shadow-rose-500/20 shadow-lg'">
                                <template x-if="shopEnabled">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </template>
                                <template x-if="!shopEnabled">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                    </svg>
                                </template>
                            </div>
                            <div>
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-lg tracking-tight">Status Toko Online (Shop Publik)</h3>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider transition-colors duration-300"
                                          :class="shopEnabled 
                                              ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40' 
                                              : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-900/40'">
                                        <span class="w-2 h-2 rounded-full" :class="shopEnabled ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
                                        <span x-text="shopEnabled ? 'TOKO BUKA (ONLINE)' : 'DITUTUP SEMENTARA'"></span>
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-2xl leading-relaxed">
                                    <span x-show="shopEnabled">
                                        Website publik <strong class="text-emerald-700 dark:text-emerald-400">/shop</strong> sedang <strong>AKTIF</strong> dan dapat diakses pelanggan untuk melihat katalog dan checkout belanja.
                                    </span>
                                    <span x-show="!shopEnabled">
                                        Website publik <strong class="text-rose-700 dark:text-rose-400">/shop</strong> sedang <strong>DITUTUP SEMENTARA</strong> (mode pemeliharaan). Pengunjung dialihkan ke halaman maintenance & kontak WA. <strong>Menghemat 100% CPU/RAM hosting dari bot & mencegah error 500/502/503.</strong> Transaksi POS Kasir tetap normal.
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Saklar Switch Button -->
                        <div class="flex items-center gap-3 self-end md:self-center shrink-0">
                            <span class="text-xs font-bold text-slate-600 dark:text-slate-300 hidden sm:inline" x-text="shopEnabled ? 'Toko Buka' : 'Tutup Sementara'"></span>
                            <button type="button" 
                                    @click="toggleShop()"
                                    :disabled="isToggling"
                                    :class="shopEnabled ? 'bg-emerald-600' : 'bg-slate-300 dark:bg-slate-700'"
                                    class="relative inline-flex h-8 w-14 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:opacity-50"
                                    role="switch" 
                                    :aria-checked="shopEnabled">
                                <span class="sr-only">Toggle Status Shop</span>
                                <span :class="shopEnabled ? 'translate-x-6' : 'translate-x-0'"
                                      class="pointer-events-none inline-block h-7 w-7 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out flex items-center justify-center">
                                    <template x-if="isToggling">
                                        <svg class="animate-spin h-3.5 w-3.5 text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <template x-if="!isToggling && shopEnabled">
                                        <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <template x-if="!isToggling && !shopEnabled">
                                        <svg class="h-3.5 w-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </template>
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Hidden input to guarantee form submission sync -->
                    <input type="hidden" name="settings[shop_enabled]" :value="shopEnabled ? '1' : '0'">

                    <!-- Sub-section: Pesan Pemeliharaan saat Toko Ditutup -->
                    <div class="mt-4 pt-4 border-t border-slate-200/60 dark:border-dp-700/60" x-show="!shopEnabled" x-transition>
                        <div class="flex flex-col gap-2">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                Pesan Halaman Pemeliharaan (Maintenance Notice)
                            </label>
                            <textarea name="settings[shop_maintenance_notice]" 
                                      rows="2" 
                                      x-model="preview.maintenanceNotice"
                                      placeholder="Masukkan pesan yang akan dibaca pengunjung saat toko ditutup sementara..."
                                      class="w-full border-slate-200 dark:border-dp-700 rounded-xl focus:border-rose-500 focus:ring-rose-500 font-semibold shadow-inner text-xs py-2 px-3 text-slate-700 dark:text-purple-100 bg-white dark:bg-dp-900">{{ $settings['shop_maintenance_notice'] ?? 'Kami sedang melakukan pemeliharaan sistem & pembaruan stok berkala. Untuk pemesanan produk dan informasi kurma, silakan hubungi layanan WhatsApp kami.' }}</textarea>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 flex-wrap gap-2">
                                <span>Pesan ini akan tampil di halaman depan ketika toko online dinonaktifkan.</span>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('shop.index') }}?preview=1" target="_blank" class="text-emerald-600 dark:text-emerald-400 hover:underline font-bold flex items-center gap-1">
                                        <span>Pratinjau Toko (Mode Admin)</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    <!-- LEFT COLUMN: Configurations Form (8 cols) -->
                    <div class="lg:col-span-8 flex flex-col gap-6">
                        
                        <!-- Header Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Pengaturan Header / Navigasi</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Toko (Header)</label>
                                    <input type="text" 
                                           name="settings[shop_name]" 
                                           x-model="preview.name"
                                           value="{{ $settings['shop_name'] ?? '' }}" 
                                           placeholder="Contoh: Pusat Kurma" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tagline Toko</label>
                                    <input type="text" 
                                           name="settings[shop_tagline]" 
                                           x-model="preview.tagline"
                                           value="{{ $settings['shop_tagline'] ?? '' }}" 
                                           placeholder="Contoh: Cianjur - Premium Dates" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor WhatsApp Link (Format: 628xxx)</label>
                                    <input type="text" 
                                           name="settings[shop_whatsapp]" 
                                           x-model="preview.whatsapp"
                                           value="{{ $settings['shop_whatsapp'] ?? '' }}" 
                                           placeholder="Contoh: 6281234567890 (Tanpa tanda + atau spasi)" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                    <span class="text-xs text-slate-400 font-medium mt-1 block">Digunakan untuk link tombol chat WhatsApp di header dan footer.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Pengaturan Hero Section (Halaman Depan)</span>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Badge Hero (Teks Kecil di Atas)</label>
                                    <input type="text" 
                                           name="settings[shop_hero_badge]" 
                                           x-model="preview.heroBadge"
                                           value="{{ $settings['shop_hero_badge'] ?? '' }}" 
                                           placeholder="Contoh: Kurma Premium Berkualitas Tinggi" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Judul Hero (Mendukung tag HTML seperti &lt;span class="highlight"&gt;)</label>
                                    <input type="text" 
                                           name="settings[shop_hero_title]" 
                                           x-model="preview.heroTitle"
                                           value="{{ $settings['shop_hero_title'] ?? '' }}" 
                                           placeholder="Contoh: Temukan <span class='highlight'>Kurma Terbaik</span>" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Deskripsi Hero</label>
                                    <textarea name="settings[shop_hero_desc]" 
                                              rows="3" 
                                              x-model="preview.heroDesc"
                                              placeholder="Masukkan teks paragraf deskripsi di bawah judul..." 
                                              class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">{{ $settings['shop_hero_desc'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Trust Strip & Quick Use-Cases Config Card -->
                        @php
                            $defaultTrustItems = [
                                ['title' => 'Kurma Segar & Asli', 'desc' => 'Kualitas terjaga dengan penyimpanan dingin.'],
                                ['title' => 'Harga Ecer & Grosir', 'desc' => 'Tersedia porsi 250g hingga harga dus/partai.'],
                                ['title' => '2 Cabang Cianjur', 'desc' => 'Bisa ambil di Kota Muka atau Ciranjang.'],
                                ['title' => 'Konfirmasi Cepat WA', 'desc' => 'Admin bantu cek stok & ongkir termurah.'],
                            ];
                            $savedTrustItems = json_decode($settings['shop_trust_items'] ?? '[]', true);
                            $trustItems = is_array($savedTrustItems) && count($savedTrustItems) === 4 ? $savedTrustItems : $defaultTrustItems;

                            $defaultUseCases = [
                                ['label' => 'Kurma Sukari Favorit', 'query' => 'sukari'],
                                ['label' => 'Kurma Ajwa Sunnah', 'query' => 'ajwa'],
                                ['label' => 'Madu & Herbal', 'query' => 'madu'],
                            ];
                            $savedUseCases = json_decode($settings['shop_quick_usecases'] ?? '[]', true);
                            $useCases = is_array($savedUseCases) && count($savedUseCases) === 3 ? $savedUseCases : $defaultUseCases;
                        @endphp
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-5">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Keunggulan Toko &amp; Pintasan Cepat (/shop)</span>

                            <div class="space-y-3">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="settings[shop_show_trust_strip]" value="1"
                                           {{ ($settings['shop_show_trust_strip'] ?? '1') !== '0' ? 'checked' : '' }}
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    <span class="text-xs font-bold text-slate-700">Tampilkan 4 Kartu Keunggulan di bawah Hero</span>
                                </label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($trustItems as $idx => $tItem)
                                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2">
                                            <input type="text"
                                                   name="settings[shop_trust_items][{{ $idx }}][title]"
                                                   value="{{ $tItem['title'] ?? '' }}"
                                                   placeholder="Judul kartu {{ $idx + 1 }}"
                                                   class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3">
                                            <input type="text"
                                                   name="settings[shop_trust_items][{{ $idx }}][desc]"
                                                   value="{{ $tItem['desc'] ?? '' }}"
                                                   placeholder="Deskripsi singkat"
                                                   class="w-full border-slate-200 rounded-xl text-xs py-2 px-3">
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="space-y-3 pt-3 border-t border-slate-100">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="settings[shop_show_quick_usecases]" value="1"
                                           {{ ($settings['shop_show_quick_usecases'] ?? '1') !== '0' ? 'checked' : '' }}
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    <span class="text-xs font-bold text-slate-700">Tampilkan Tombol Pintasan Pencarian Cepat</span>
                                </label>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    @foreach($useCases as $idx => $uc)
                                        <div class="p-3 rounded-2xl bg-amber-50/50 border border-amber-200/60 space-y-2">
                                            <input type="text"
                                                   name="settings[shop_quick_usecases][{{ $idx }}][label]"
                                                   value="{{ $uc['label'] ?? '' }}"
                                                   placeholder="Label tombol {{ $idx + 1 }}"
                                                   class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3">
                                            <input type="text"
                                                   name="settings[shop_quick_usecases][{{ $idx }}][query]"
                                                   value="{{ $uc['query'] ?? '' }}"
                                                   placeholder="Kata kunci cari (misal: sukari)"
                                                   class="w-full border-slate-200 rounded-xl text-xs py-2 px-3">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Produk Unggulan Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4"
                             x-data="{ searchQuery: '' }">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Produk Unggulan (Featured Products)</span>
                            <div class="flex flex-col gap-3">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pilih produk yang ingin ditampilkan di bagian produk unggulan:</label>
                                
                                <!-- Search Input + Bulk Check -->
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" 
                                               x-model="searchQuery" 
                                               placeholder="Cari nama produk atau SKU..." 
                                               class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 text-xs font-semibold shadow-inner">
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button"
                                                @click="$refs.featuredList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = true)"
                                                class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Centang Semua
                                        </button>
                                        <button type="button"
                                                @click="$refs.featuredList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false)"
                                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Uncentang Semua
                                        </button>
                                    </div>
                                </div>

                                @php
                                    $featuredIds = json_decode($settings['featured_product_ids'] ?? '[]', true) ?: [];
                                @endphp
                                <input type="hidden" name="settings[featured_product_ids]" value="[]">
                                <div x-ref="featuredList" class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-2 border border-slate-100 rounded-xl bg-slate-50">
                                    @foreach($products as $prod)
                                        <label class="flex items-center gap-2 p-2 hover:bg-white rounded-lg cursor-pointer transition"
                                               x-show="searchQuery === '' || 
                                                       '{{ strtolower(addslashes($prod->name)) }}'.includes(searchQuery.toLowerCase()) || 
                                                       '{{ strtolower(addslashes($prod->sku ?? '')) }}'.includes(searchQuery.toLowerCase())"
                                               style="display: flex;">
                                            <input type="checkbox" 
                                                   name="settings[featured_product_ids][]" 
                                                   value="{{ $prod->id }}"
                                                   {{ in_array($prod->id, $featuredIds) ? 'checked' : '' }}
                                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-semibold text-slate-700 leading-tight">{{ $prod->name }}</span>
                                                <span class="text-[10px] text-slate-400 font-mono">SKU: {{ $prod->sku }} — Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <span class="text-xs text-slate-400 font-medium block">Produk yang dicentang akan muncul di bagian khusus produk unggulan pada halaman utama shop.</span>
                            </div>
                        </div>

                        <!-- Produk Gratis Ongkir Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4"
                             x-data="{ searchFreeShippingQuery: '' }">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Produk Bebas Ongkir (Free Shipping Products)</span>
                            <div class="flex flex-col gap-3">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pilih produk yang mendapatkan fasilitas bebas ongkos kirim:</label>
                                
                                <!-- Search Input + Bulk Check -->
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" 
                                               x-model="searchFreeShippingQuery" 
                                               placeholder="Cari nama produk atau SKU..." 
                                               class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 text-xs font-semibold shadow-inner">
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button"
                                                @click="$refs.freeShippingList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = true)"
                                                class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Centang Semua
                                        </button>
                                        <button type="button"
                                                @click="$refs.freeShippingList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false)"
                                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Uncentang Semua
                                        </button>
                                    </div>
                                </div>

                                @php
                                    $freeShippingIds = json_decode($settings['free_shipping_product_ids'] ?? '[]', true) ?: [];
                                @endphp
                                <input type="hidden" name="settings[free_shipping_product_ids]" value="[]">
                                <div x-ref="freeShippingList" class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-2 border border-slate-100 rounded-xl bg-slate-50">
                                    @foreach($products as $prod)
                                        <label class="flex items-center gap-2 p-2 hover:bg-white rounded-lg cursor-pointer transition"
                                               x-show="searchFreeShippingQuery === '' || 
                                                       '{{ strtolower(addslashes($prod->name)) }}'.includes(searchFreeShippingQuery.toLowerCase()) || 
                                                       '{{ strtolower(addslashes($prod->sku ?? '')) }}'.includes(searchFreeShippingQuery.toLowerCase())"
                                               style="display: flex;">
                                            <input type="checkbox" 
                                                   name="settings[free_shipping_product_ids][]" 
                                                   value="{{ $prod->id }}"
                                                   {{ in_array($prod->id, $freeShippingIds) ? 'checked' : '' }}
                                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-semibold text-slate-700 leading-tight">{{ $prod->name }}</span>
                                                <span class="text-[10px] text-slate-400 font-mono">SKU: {{ $prod->sku }} — Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <span class="text-xs text-slate-400 font-medium block">Produk yang dicentang akan ditandai dengan badge "Gratis Ongkir" dan dibebaskan dari ongkos kirim saat checkout.</span>
                            </div>
                        </div>

                        <!-- Visibilitas Produk Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4"
                             x-data="{ searchVisibilityQuery: '' }">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Visibilitas Produk di Online Shop</span>
                            <div class="flex flex-col gap-3">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pilih produk yang ingin ditampilkan dan dapat dipesan di online shop:</label>
                                
                                <!-- Search Input + Bulk Check -->
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" 
                                               x-model="searchVisibilityQuery" 
                                               placeholder="Cari nama produk atau SKU..." 
                                               class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 text-xs font-semibold shadow-inner">
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button"
                                                @click="$refs.visibilityList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = true)"
                                                class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Centang Semua
                                        </button>
                                        <button type="button"
                                                @click="$refs.visibilityList.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false)"
                                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 text-[11px] font-bold transition whitespace-nowrap">
                                            Uncentang Semua
                                        </button>
                                    </div>
                                </div>

                                <input type="hidden" name="settings[active_product_ids_submitted]" value="1">
                                <div x-ref="visibilityList" class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-2 border border-slate-100 rounded-xl bg-slate-50">
                                    @foreach($products as $prod)
                                        <label class="flex items-center gap-2 p-2 hover:bg-white rounded-lg cursor-pointer transition"
                                               x-show="searchVisibilityQuery === '' || 
                                                       '{{ strtolower(addslashes($prod->name)) }}'.includes(searchVisibilityQuery.toLowerCase()) || 
                                                       '{{ strtolower(addslashes($prod->sku ?? '')) }}'.includes(searchVisibilityQuery.toLowerCase())"
                                               style="display: flex;">
                                            <input type="checkbox" 
                                                   name="settings[active_product_ids][]" 
                                                   value="{{ $prod->id }}"
                                                   {{ $prod->is_active_in_shop ? 'checked' : '' }}
                                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-semibold text-slate-700 leading-tight">{{ $prod->name }}</span>
                                                <span class="text-[10px] text-slate-400 font-mono">SKU: {{ $prod->sku }} — Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <span class="text-xs text-slate-400 font-medium block">Produk yang dicentang akan muncul dan dapat dipesan di toko online. Produk yang tidak dicentang akan disembunyikan.</span>
                            </div>
                        </div>

                        <!-- Footer Config Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Pengaturan Footer & Kontak</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Deskripsi Toko (Footer)</label>
                                    <textarea name="settings[shop_description]" 
                                              rows="3" 
                                              x-model="preview.description"
                                              placeholder="Masukkan deskripsi singkat tentang toko..." 
                                              class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">{{ $settings['shop_description'] ?? '' }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alamat Lengkap Toko</label>
                                    <textarea name="settings[shop_address]" 
                                              rows="2" 
                                              x-model="preview.address"
                                              placeholder="Masukkan alamat toko..." 
                                              class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">{{ $settings['shop_address'] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Telepon Tampilan (Teks)</label>
                                    <input type="text" 
                                           name="settings[shop_phone]" 
                                           x-model="preview.phone"
                                           value="{{ $settings['shop_phone'] ?? '' }}" 
                                           placeholder="Contoh: +62 812-3456-7890" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Jam Operasional</label>
                                    <input type="text" 
                                           name="settings[shop_operational_hours]" 
                                           x-model="preview.hours"
                                           value="{{ $settings['shop_operational_hours'] ?? '' }}" 
                                           placeholder="Contoh: Senin–Sabtu: 08.00–17.00" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Teks Hak Cipta (Copyright)</label>
                                    <input type="text" 
                                           name="settings[shop_copyright]" 
                                           x-model="preview.copyright"
                                           value="{{ $settings['shop_copyright'] ?? '' }}" 
                                           placeholder="Contoh: Pusat Kurma Cianjur. Semua hak dilindungi." 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: Live Preview, Social Media & Save Button (4 cols) -->
                    <div class="lg:col-span-4 flex flex-col gap-6 lg:sticky lg:top-6">

                        <!-- Live Preview Card -->
                        <div class="admin-card bg-white p-5 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Pratinjau Langsung</span>
                                </div>
                                <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                                    <button type="button"
                                            @click="previewMode = 'desktop'"
                                            :class="previewMode === 'desktop' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500'"
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                                        Desktop
                                    </button>
                                    <button type="button"
                                            @click="previewMode = 'mobile'"
                                            :class="previewMode === 'mobile' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500'"
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                                        Mobile
                                    </button>
                                </div>
                            </div>

                            <!-- Preview Frame -->
                            <div class="rounded-2xl border border-slate-200 bg-[#fdfaf5] overflow-hidden shadow-inner transition-all duration-200"
                                 :class="previewMode === 'mobile' ? 'max-w-[300px] mx-auto w-full ring-4 ring-slate-800/10' : 'w-full'">

                                <!-- Mini Navbar -->
                                <div class="bg-white/95 border-b border-emerald-900/10 px-3 py-2 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="w-6 h-6 rounded-lg bg-emerald-700 text-white flex items-center justify-center text-[10px] shrink-0">
                                            <i class="fa-solid fa-seedling"></i>
                                        </div>
                                        <div class="min-w-0 leading-tight">
                                            <div class="text-[11px] font-bold text-emerald-950 truncate" x-text="preview.name || 'Pusat Kurma'"></div>
                                            <div class="text-[8px] text-amber-600 font-medium truncate" x-text="preview.tagline || 'Cianjur Premium Dates'"></div>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold shrink-0">
                                        WA
                                    </span>
                                </div>

                                <!-- Shop Aktif Preview -->
                                <template x-if="shopEnabled">
                                    <div>
                                        <!-- Mini Hero -->
                                        <div class="bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#065f46] px-3.5 py-4 text-white border-b-2 border-amber-500/50">
                                            <template x-if="(preview.heroBadge || '').trim() !== ''">
                                                <div class="inline-block px-2 py-0.5 rounded-full bg-amber-400/20 border border-amber-400/40 text-amber-300 text-[8px] font-bold mb-1.5"
                                                     x-text="preview.heroBadge"></div>
                                            </template>
                                            <div class="text-sm font-bold leading-snug mb-1 [&_.highlight]:text-amber-300"
                                                 x-html="sanitizedHeroTitle()"></div>
                                            <p class="text-[10px] text-white/80 leading-relaxed line-clamp-3 mb-2.5"
                                               x-text="preview.heroDesc || 'Cek pilihan kurma premium dan status ketersediaan stok.'"></p>
                                            <div class="bg-white rounded-lg px-2.5 py-1.5 text-[9px] text-slate-400 flex items-center justify-between">
                                                <span>Cari kurma sukari, ajwa...</span>
                                                <span class="text-emerald-800 font-bold">Cari</span>
                                            </div>
                                        </div>

                                        <!-- Mini Product Cards -->
                                        <div class="p-3 grid grid-cols-2 gap-2">
                                            <div class="bg-white rounded-xl border border-slate-200 p-2">
                                                <div class="h-10 rounded-lg bg-emerald-50 mb-1.5 flex items-center justify-center text-emerald-700/40 text-xs">Kurma</div>
                                                <div class="text-[9px] font-bold text-slate-800 truncate">Kurma Sukari</div>
                                                <div class="text-[9px] font-extrabold text-emerald-800">Rp 45.000</div>
                                            </div>
                                            <div class="bg-white rounded-xl border border-slate-200 p-2">
                                                <div class="h-10 rounded-lg bg-amber-50 mb-1.5 flex items-center justify-center text-amber-700/40 text-xs">Kurma</div>
                                                <div class="text-[9px] font-bold text-slate-800 truncate">Kurma Ajwa</div>
                                                <div class="text-[9px] font-extrabold text-emerald-800">Rp 95.000</div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <!-- Maintenance Preview -->
                                <template x-if="!shopEnabled">
                                    <div class="p-4 text-center bg-rose-50/70">
                                        <div class="inline-block px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[9px] font-bold mb-1.5">Mode Pemeliharaan</div>
                                        <div class="text-xs font-bold text-slate-800 mb-1">Toko Tutup Sementara</div>
                                        <p class="text-[10px] text-slate-600 leading-relaxed mb-2.5" x-text="preview.maintenanceNotice"></p>
                                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold">Hubungi WhatsApp</span>
                                    </div>
                                </template>

                                <!-- Mini Footer -->
                                <div class="bg-[#022c22] text-white/80 px-3.5 py-3 text-[9px] space-y-1">
                                    <div class="font-bold text-white" x-text="preview.name || 'Pusat Kurma'"></div>
                                    <div class="text-white/60 line-clamp-2" x-text="preview.description"></div>
                                    <div class="text-white/70 pt-1 border-t border-white/10">
                                        <div class="truncate" x-text="preview.address"></div>
                                        <div x-text="(preview.phone || '') + ' · ' + (preview.hours || '')"></div>
                                    </div>
                                    <div class="text-[8px] text-white/40 pt-1" x-text="'© {{ date('Y') }} ' + (preview.copyright || 'Pusat Kurma.')"></div>
                                </div>
                            </div>

                            <a href="{{ route('shop.index') }}?preview=1" target="_blank"
                               class="w-full py-2 px-3 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                <span>Buka Halaman Asli (/shop?preview=1)</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                        
                        <!-- Social Media Links Card -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Media Sosial (Tautan)</span>
                            <div class="flex flex-col gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tautan Instagram</label>
                                    <input type="text" 
                                           name="settings[shop_social_instagram]" 
                                           value="{{ $settings['shop_social_instagram'] ?? '' }}" 
                                           placeholder="Contoh: https://instagram.com/username" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tautan Facebook</label>
                                    <input type="text" 
                                           name="settings[shop_social_facebook]" 
                                           value="{{ $settings['shop_social_facebook'] ?? '' }}" 
                                           placeholder="Contoh: https://facebook.com/username" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tautan TikTok</label>
                                    <input type="text" 
                                           name="settings[shop_social_tiktok]" 
                                           value="{{ $settings['shop_social_tiktok'] ?? '' }}" 
                                           placeholder="Contoh: https://tiktok.com/@username" 
                                           class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 font-semibold shadow-inner text-sm py-2.5 px-4">
                                </div>
                            </div>
                        </div>

                        <!-- Action Panel -->
                        <div class="admin-card bg-white p-6 rounded-3xl border border-slate-100 shadow-md flex flex-col gap-4">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block border-b border-slate-100 pb-2">Aksi Pengaturan</span>
                            <p class="text-xs text-slate-400 font-medium">Pastikan semua data yang Anda masukkan sudah benar sebelum disimpan. Perubahan akan langsung berdampak pada halaman depan toko (shop).</p>
                            <button type="submit" 
                                    class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-2xl font-extrabold text-xs tracking-wide uppercase transition duration-150 flex items-center justify-center gap-1.5 shadow-md shadow-emerald-700/10 active:scale-98">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>

                </div>
            </form>
        </div>
    </div>

        <!-- CATEGORY MODAL FORM -->
        <div x-show="showCategoryModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
             style="display: none;">
            
            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-sm border border-slate-100 shadow-2xl flex flex-col gap-4" @click.away="resetCategoryForm()">
                <h3 class="font-extrabold text-slate-800 text-lg" x-text="isEditingCategory ? 'Edit Kategori' : 'Tambah Kategori Baru'"></h3>
                <div class="flex flex-col gap-3 text-sm font-semibold text-slate-700">
                    <div>
                        <label class="block mb-1">Nama Kategori</label>
                        <input type="text" x-model="newCategory.name" placeholder="Contoh: Madu & Herbal" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-2">
                    <button type="button" @click="resetCategoryForm()" class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold">Batal</button>
                    <button type="button" @click="saveCategory()" class="py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold">Simpan</button>
                </div>
            </div>
        </div>

        <!-- PRODUCT MODAL FORM -->
        <div x-show="showProductModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
             style="display: none;">
            
            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-md border border-slate-100 shadow-2xl flex flex-col gap-4 max-h-[90vh] overflow-y-auto" @click.away="if (!confirmModal.show) resetProductForm()">
                <h3 class="font-extrabold text-slate-800 text-lg" x-text="isEditing ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                <div class="flex flex-col gap-3 text-sm font-semibold text-slate-700">
                    <div>
                        <label class="block mb-1">SKU Produk <span class="text-xs text-slate-400 font-normal">(Opsional - Otomatis dibuat jika kosong)</span></label>
                        <input type="text" x-model="newProduct.sku" placeholder="Contoh: PK-AJW-005 (Kosongkan untuk otomatis)" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block mb-1">Nama Produk</label>
                        <input type="text" x-model="newProduct.name" placeholder="Contoh: Kurma Ajwa Madinah" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1">Kategori</label>
                            <select x-model="newProduct.category" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.name" x-text="cat.name" :selected="newProduct.category === cat.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1">Satuan Harga</label>
                            <select x-model="newProduct.price_unit" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="gram">Per Gram</option>
                                <option value="pcs">Per Pcs</option>
                                <option value="kg">Per Kg</option>
                                <option value="pack">Per Pack</option>
                                <option value="dus">Per Dus</option>
                            </select>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block">Berat Produk (gram) <span class="text-xs text-slate-400 font-normal">— ongkir</span></label>
                                <span class="text-[11px] text-emerald-700 font-extrabold" x-show="newProduct.weight_grams >= 1000" x-text="'= ' + (newProduct.weight_grams / 1000).toFixed(2) + ' kg'"></span>
                            </div>
                            <input type="number" x-model="newProduct.weight_grams" min="1" placeholder="Contoh: 500"
                                   class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                            <div class="flex gap-1 mt-1.5 text-[10px] font-bold">
                                <button type="button" @click="newProduct.weight_grams = 250" class="px-1.5 py-0.5 rounded bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-800 border border-slate-200">250g (¼kg)</button>
                                <button type="button" @click="newProduct.weight_grams = 500" class="px-1.5 py-0.5 rounded bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-800 border border-slate-200">500g (½kg)</button>
                                <button type="button" @click="newProduct.weight_grams = 1000" class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">1.000g (1kg)</button>
                                <button type="button" @click="newProduct.weight_grams = 5000" class="px-1.5 py-0.5 rounded bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-800 border border-slate-200">5kg (Dus)</button>
                            </div>
                        </div>
                    </div>
                    {{-- Opsi Mode Draft: Harga Jual Menyusul --}}
                    <label class="flex items-start gap-2.5 p-3.5 rounded-2xl bg-amber-50 border border-amber-200 cursor-pointer select-none">
                        <input type="checkbox"
                               x-model="newProduct.is_draft"
                               @change="if(newProduct.is_draft){ costPriceMode = 'manual'; newProduct.selling_price = 0; newProduct.is_active = false; } else { if((parseFloat(newProduct.selling_price) || 0) <= 0) newProduct.selling_price = ''; newProduct.is_active = true; }"
                               class="mt-0.5 rounded border-amber-400 text-amber-600 focus:ring-amber-500 h-4 w-4 cursor-pointer">
                        <div>
                            <span class="block text-xs font-extrabold text-amber-900">Harga jual menyusul (Simpan sebagai Draft)</span>
                            <span class="block text-[11px] text-amber-800 mt-0.5">Isi kategori, harga modal, &amp; stok dulu. Produk otomatis nonaktif (aman dari Kasir &amp; /shop) dan siap dikirim laporan modal ke WA Owner.</span>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1">
                                Harga Jual Retail (Rp)
                                <span x-show="newProduct.is_draft" class="text-[11px] font-extrabold text-amber-600">(Draft — menyusul)</span>
                            </label>
                            <input type="number" x-model="newProduct.selling_price"
                                   :disabled="newProduct.is_draft"
                                   :placeholder="newProduct.is_draft ? 'Menyusul (Draft)' : 'Contoh: 150000'"
                                   :class="newProduct.is_draft ? 'bg-amber-50/70 text-amber-700 border-amber-200 cursor-not-allowed' : 'border-slate-200'"
                                   class="w-full rounded-xl focus:border-emerald-500 focus:ring-emerald-500"
                                   @input="if(costPriceMode==='pct') { /* reactive via effectiveCostPrice */ }">
                        </div>
                        <div>
                            <label class="block mb-1">Harga Khusus Reseller (Rp) <span class="text-[11px] font-normal text-slate-400">— opsional</span></label>
                            <input type="number" x-model="newProduct.reseller_price" min="0" placeholder="Kosongkan jika sama"
                                   class="w-full border-slate-200 rounded-xl focus:border-amber-500 focus:ring-amber-500">
                        </div>
                    </div>
                    {{-- Harga Modal: mode toggle --}}
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <label class="font-semibold text-slate-700">Harga Modal (Rp)</label>
                            {{-- Toggle mode --}}
                            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                                <button type="button"
                                        :disabled="newProduct.is_draft"
                                        @click="if(!newProduct.is_draft) costPriceMode = 'pct'"
                                        :class="costPriceMode === 'pct' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-400 hover:text-slate-600'"
                                        class="px-3 py-1 rounded-lg text-xs font-bold transition-all duration-150 disabled:opacity-40 disabled:cursor-not-allowed">
                                    % Persen
                                </button>
                                <button type="button"
                                        @click="costPriceMode = 'manual'"
                                        :class="costPriceMode === 'manual' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-400 hover:text-slate-600'"
                                        class="px-3 py-1 rounded-lg text-xs font-bold transition-all duration-150">
                                    Manual
                                </button>
                            </div>
                        </div>

                        {{-- Mode: Persentase --}}
                        <div x-show="costPriceMode === 'pct'" class="flex flex-col gap-2">
                            <div class="flex items-center gap-3">
                                <input type="range" min="1" max="99" step="1"
                                       x-model="costPricePct"
                                       class="flex-1 h-2 accent-emerald-500 cursor-pointer">
                                <div class="flex items-center gap-1">
                                    <input type="number" min="1" max="99" step="1"
                                           x-model="costPricePct"
                                           class="w-16 text-center text-sm font-bold border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-2">
                                    <span class="text-sm font-bold text-slate-500">%</span>
                                </div>
                            </div>
                            <div class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-2.5 flex items-center justify-between">
                                <span class="text-xs font-semibold text-emerald-700">
                                    Harga modal =
                                    <span x-text="costPricePct"></span>% dari harga jual
                                </span>
                                <span class="text-sm font-extrabold text-emerald-700"
                                      x-text="'Rp ' + effectiveCostPrice.toLocaleString('id-ID')">
                                </span>
                            </div>
                            <p class="text-[10px] text-slate-400 font-semibold -mt-1">Harga jual belum diisi? Isi harga jual dulu agar kalkulasi akurat.</p>
                        </div>

                        {{-- Mode: Manual --}}
                        <div x-show="costPriceMode === 'manual'" class="flex flex-col gap-2">
                            <div class="flex gap-2">
                                <input type="number" x-model="newProduct.cost_price"
                                       placeholder="Masukkan harga modal..."
                                       class="flex-1 border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                                <template x-if="newProduct.is_bundle">
                                    <button type="button" 
                                            @click="newProduct.cost_price = calculateBundleCostPrice()"
                                            class="px-3 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-bold rounded-xl border border-purple-200 transition duration-150 shrink-0">
                                        Gunakan Estimasi
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Warning Alert jika harga modal > harga jual -->
                        <template x-if="parseFloat(newProduct.selling_price) > 0 && parseFloat(effectiveCostPrice) > parseFloat(newProduct.selling_price)">
                            <div class="p-3 bg-rose-50 border border-rose-300 rounded-xl text-xs flex items-start gap-2 text-rose-800 animate-fadeIn mt-1">
                                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <strong class="font-bold block">Peringatan: Harga Jual di Bawah Modal!</strong>
                                    Harga jual (<span class="font-extrabold" x-text="formatRupiah(newProduct.selling_price)"></span>) lebih rendah dari modal (<span class="font-extrabold" x-text="formatRupiah(effectiveCostPrice)"></span>). Potensi rugi <span class="font-black text-rose-700" x-text="formatRupiah(parseFloat(effectiveCostPrice) - parseFloat(newProduct.selling_price))"></span> per satuan. Pastikan tidak ada kelebihan angka 0 atau salah satuan.
                                </div>
                            </div>
                        </template>

                        {{-- Hint Bundling --}}
                        <div x-show="newProduct.is_bundle" class="bg-purple-50 border border-purple-100 rounded-xl px-4 py-2.5 flex flex-col gap-1 text-xs text-purple-700 mt-1">
                            <div class="flex justify-between font-bold">
                                <span>Estimasi Modal Komponen:</span>
                                <span class="font-extrabold" x-text="formatRupiah(calculateBundleCostPrice())"></span>
                            </div>
                            <span class="text-[10px] text-purple-500 font-medium">Isi "0" atau kosongkan Harga Modal di atas agar sistem otomatis menggunakan estimasi modal komponen secara dinamis (real-time). Isi nominal tertentu hanya jika ada biaya tambahan (misal: kotak kemasan).</span>
                        </div>
                    </div>

                    {{-- Opsi Eligibilitas Poin Loyalty Member Retail --}}
                    <div class="flex items-center gap-2 mt-1 bg-emerald-50/50 p-3.5 rounded-2xl border border-emerald-200/70 select-none">
                        <input type="checkbox" id="is_point_eligible" x-model="newProduct.is_point_eligible" class="rounded border-emerald-300 text-emerald-700 focus:ring-emerald-500 h-4 w-4 cursor-pointer">
                        <label for="is_point_eligible" class="text-xs font-bold text-slate-700 cursor-pointer">Produk Ini Berhak Mendapat Poin Loyalty (Matikan untuk Item Promo / Margin Tipis)</label>
                    </div>

                    {{-- Opsi Harga Grosir / Bertingkat --}}
                    <div class="flex items-center gap-2 mt-1 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/60 select-none">
                        <input type="checkbox" id="has_price_tiers" x-model="hasPriceTiers" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-500 h-4 w-4 cursor-pointer">
                        <label for="has_price_tiers" class="text-xs font-bold text-slate-700 cursor-pointer">Aktifkan Harga Grosir / Bertingkat</label>
                    </div>

                    {{-- Form Skema Harga Grosir --}}
                    <div x-show="hasPriceTiers" class="flex flex-col gap-3 p-4 bg-emerald-50/30 rounded-2xl border border-emerald-100/50 mt-1" style="display: none;">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider">Skema Harga Grosir</span>
                            <button type="button" @click="addPriceTier()" class="px-3 py-1.5 text-[11px] font-bold bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl transition duration-150 flex items-center gap-1 shadow-sm shadow-emerald-700/10">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Rentang
                            </button>
                        </div>

                        <!-- Empty State -->
                        <template x-if="newProduct.price_tiers.length === 0">
                            <p class="text-[11px] text-slate-400 font-semibold italic text-center py-2">Belum ada skema harga. Silakan klik "Tambah Rentang".</p>
                        </template>

                        <!-- Tiers List -->
                        <div class="flex flex-col gap-2">
                            <template x-for="(tier, index) in newProduct.price_tiers" :key="index">
                                <div class="grid grid-cols-12 gap-2 items-center bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                                    <!-- Min Qty -->
                                    <div class="col-span-4 flex flex-col gap-0.5">
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Min Qty</span>
                                        <input type="number" step="any" x-model="tier.min_qty" placeholder="0" class="w-full text-xs font-bold border-slate-200 rounded-lg p-1.5 focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>
                                    <!-- Max Qty -->
                                    <div class="col-span-4 flex flex-col gap-0.5">
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Max Qty (∞ jika kosong)</span>
                                        <input type="number" step="any" x-model="tier.max_qty" placeholder="Kosongkan" class="w-full text-xs font-bold border-slate-200 rounded-lg p-1.5 focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>
                                    <!-- Price -->
                                    <div class="col-span-3 flex flex-col gap-0.5">
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Harga Satuan (Rp)</span>
                                        <input type="number" x-model="tier.price" placeholder="Harga" class="w-full text-xs font-bold border-slate-200 rounded-lg p-1.5 focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>
                                    <!-- Action -->
                                    <div class="col-span-1 flex items-center justify-center pt-3.5">
                                        <button type="button" @click="removePriceTier(index)" class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-1.5 rounded-lg transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    {{-- Switch Status Produk (Aktif / Nonaktif) --}}
                    <div class="flex items-center justify-between bg-slate-50 p-3.5 rounded-2xl border border-slate-200/60 select-none">
                        <div>
                            <span class="text-xs font-bold text-slate-800">Status Produk</span>
                            <p class="text-[11px] text-slate-500" x-show="!newProduct.is_draft">Produk aktif akan tampil di Kasir dan Toko Online</p>
                            <p class="text-[11px] text-amber-700 font-semibold" x-show="newProduct.is_draft">Otomatis Nonaktif (Draft) sampai harga jual ditetapkan</p>
                        </div>
                        <label class="relative inline-flex items-center" :class="newProduct.is_draft ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'">
                            <input type="checkbox" id="is_active_toggle" x-model="newProduct.is_active" :disabled="newProduct.is_draft" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ml-2.5 text-xs font-black" :class="newProduct.is_draft ? 'text-amber-600' : (newProduct.is_active ? 'text-emerald-700' : 'text-rose-600')" x-text="newProduct.is_draft ? 'Draft' : (newProduct.is_active ? 'Aktif' : 'Nonaktif')"></span>
                        </label>
                    </div>

                    {{-- Checkbox Bundling --}}
                    <div class="flex items-center gap-2 mt-1 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/60 select-none">
                        <input type="checkbox" id="is_bundle" x-model="newProduct.is_bundle" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-500 h-4 w-4 cursor-pointer">
                        <label for="is_bundle" class="text-xs font-bold text-slate-700 cursor-pointer">Produk Bundling / Paket</label>
                    </div>



                    {{-- Repeater Komponen Bundling --}}
                    <div x-show="newProduct.is_bundle" class="flex flex-col gap-3 p-4 bg-purple-50/30 rounded-2xl border border-purple-100/50 mt-1" style="display: none;">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-black text-purple-800 uppercase tracking-wider">Komponen Bundling</span>
                            <button type="button" @click="addBundleItem()" class="px-3 py-1.5 text-[11px] font-bold bg-purple-700 hover:bg-purple-800 text-white rounded-xl transition duration-150 flex items-center gap-1 shadow-sm shadow-purple-700/10">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Komponen
                            </button>
                        </div>

                        <!-- Empty State -->
                        <template x-if="!newProduct.bundle_items || newProduct.bundle_items.length === 0">
                            <p class="text-[11px] text-slate-400 font-semibold italic text-center py-2">Belum ada komponen. Klik "Tambah Komponen".</p>
                        </template>

                        <!-- Components List -->
                        <div class="flex flex-col gap-2">
                            <template x-for="(item, index) in newProduct.bundle_items" :key="index">
                                <div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-slate-100 shadow-sm relative w-full">
                                    <!-- Product selection (with autocomplete) -->
                                    <div class="flex-1 min-w-0 flex flex-col gap-0.5 relative">
                                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Produk Komponen</span>
                                        <input type="text" 
                                               x-model="item.name" 
                                               @input="item.showSuggestions = true"
                                               @focus="item.showSuggestions = true"
                                               placeholder="Ketik/Cari produk..."
                                               class="w-full text-xs font-bold border-slate-200 rounded-lg p-1.5 focus:border-purple-500 focus:ring-purple-500">
                                        
                                        <!-- Suggestions Dropdown -->
                                        <div x-show="item.showSuggestions" 
                                             @click.away="item.showSuggestions = false"
                                             class="absolute z-30 top-full left-0 right-0 bg-white border border-slate-200 shadow-xl rounded-xl mt-1 overflow-hidden max-h-48 overflow-y-auto">
                                            <template x-for="p in getBundleSuggestions(item.name)" :key="p.id">
                                                <button type="button" 
                                                        @click="selectBundleProduct(index, p)"
                                                        class="w-full text-left px-4 py-2 text-xs hover:bg-purple-50 text-slate-700 hover:text-purple-800 border-b border-slate-100 font-bold transition flex justify-between items-center">
                                                    <span x-text="p.name"></span>
                                                    <span class="text-[9px] bg-slate-100 text-slate-600 px-1 py-0.5 rounded font-black" x-text="formatStock(p.stock, p.price_unit)"></span>
                                                </button>
                                            </template>
                                            <template x-if="getBundleSuggestions(item.name).length === 0">
                                                <div class="px-4 py-2 text-xs text-slate-400 italic">Produk tidak ditemukan</div>
                                            </template>
                                        </div>
                                    </div>
                                    <!-- Quantity -->
                                    <div class="w-24 flex flex-col gap-0.5">
                                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Qty</span>
                                        <input type="number" step="any" x-model="item.quantity" min="0.01" class="w-full text-xs font-bold border-slate-200 rounded-lg p-1.5 focus:border-purple-500 focus:ring-purple-500">
                                    </div>
                                    <!-- Delete button -->
                                    <div class="flex-shrink-0 pt-3.5">
                                        <button type="button" @click="removeBundleItem(index)" class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-1.5 rounded-lg transition duration-150">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Stock Input --}}
                    <div x-show="!newProduct.is_bundle">
                        <label class="block mb-1" x-text="'Stok Saat Ini (' + newProduct.price_unit + ')'"></label>
                        <input type="number" step="any" x-model="newProduct.stock" placeholder="Stok..." class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div x-show="newProduct.is_bundle" class="bg-purple-50 border border-purple-100 rounded-xl px-4 py-2.5 flex items-center justify-between text-xs font-semibold text-purple-700">
                        <span>Stok dihitung otomatis berdasarkan stok terkecil komponen.</span>
                    </div>
                    <div>
                        <label class="block mb-1">Foto Produk</label>
                        <input type="file" id="product_image" accept="image/*" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl p-1.5 focus:border-emerald-500 focus:ring-emerald-500">
                        <p class="text-[10px] text-slate-400 font-semibold mt-1">Bebas ukuran file. Foto akan otomatis dikompres oleh sistem agar ringan.</p>
                    </div>

                    <!-- Kamera Langsung -->
                    <div class="mt-2 bg-slate-50 border border-slate-200/60 rounded-2xl p-4 flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-600">Ambil Foto Langsung</span>
                            <button type="button" 
                                    x-on:click="if(showCamera) { stopCamera(); } else { startCamera(); }"
                                    :class="showCamera ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                                    class="px-3 py-1.5 text-xs font-bold rounded-xl border transition flex items-center gap-1.5 shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                                </svg>
                                <span x-text="showCamera ? 'Matikan Kamera' : 'Buka Kamera'"></span>
                            </button>
                        </div>

                        <!-- Live Camera Viewport -->
                        <div x-show="showCamera" class="relative rounded-xl overflow-hidden bg-slate-900 border border-slate-800 shadow-inner flex flex-col items-center justify-center aspect-video">
                            <video id="camera_feed" autoplay playsinline class="w-full h-full object-cover"></video>
                            
                            <!-- Shutter Overlay -->
                            <button type="button" 
                                    x-on:click="capturePhoto()" 
                                    class="absolute bottom-4 left-1/2 -translate-x-1/2 h-14 w-14 rounded-full bg-white border-4 border-slate-300 hover:border-emerald-500 shadow-lg active:scale-95 transition flex items-center justify-center group">
                                <span class="h-8 w-8 rounded-full bg-rose-600 group-hover:bg-emerald-600 transition duration-150"></span>
                            </button>
                        </div>

                        <!-- Captured Preview Section -->
                        <div x-show="capturedPhotoPreview" class="relative rounded-xl overflow-hidden border border-slate-200/80 shadow-sm bg-white p-2">
                            <img :src="capturedPhotoPreview" class="w-full rounded-lg max-h-48 object-cover" alt="Preview Foto Kamera">
                            
                            <!-- Delete Preview Button -->
                            <button type="button" 
                                    x-on:click="capturedPhotoFile = null; capturedPhotoPreview = '';" 
                                    class="absolute top-4 right-4 bg-rose-600 hover:bg-rose-700 text-white rounded-full p-2.5 shadow-md active:scale-90 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-2">
                    <button type="button" @click="resetProductForm()" class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold">Batal</button>
                    <button type="button" @click="saveProduct()" class="py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold">Simpan</button>
                </div>
            </div>
        </div>

        <!-- MODAL DIAGNOSA ANOMALI HARGA PRODUK -->
        <div x-show="showDiagnoseModal" 
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;">
            
            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-2xl border border-slate-100 shadow-2xl flex flex-col gap-4 max-h-[90vh] overflow-y-auto" @click.away="showDiagnoseModal = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-base">Diagnosa Anomali Harga Produk</h3>
                            <p class="text-xs text-slate-500">Mendeteksi produk yang harga jualnya di bawah harga modal (potensi salah input angka modal).</p>
                        </div>
                    </div>
                    <button type="button" @click="showDiagnoseModal = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Status jika tidak ada anomali -->
                <template x-if="anomalyProducts.length === 0">
                    <div class="p-8 text-center flex flex-col items-center gap-3">
                        <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-black">
                            ✓
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-base">Katalog Produk Sehat & Normal</h4>
                        <p class="text-xs text-slate-500 max-w-sm">Tidak ditemukan produk dengan harga jual di bawah harga modal. Seluruh margin laba produk aman.</p>
                        <button type="button" @click="showDiagnoseModal = false" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition mt-2">
                            Tutup
                        </button>
                    </div>
                </template>

                <!-- List Produk Anomali -->
                <template x-if="anomalyProducts.length > 0">
                    <div class="flex flex-col gap-3">
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span>Ditemukan <strong x-text="anomalyProducts.length"></strong> produk bermasalah. Klik tombol <strong>Perbaiki</strong> untuk mengubah nominal modal atau harga jual yang tepat.</span>
                        </div>

                        <div class="flex flex-col gap-2.5 divide-y divide-slate-100">
                            <template x-for="p in anomalyProducts" :key="p.id">
                                <div class="pt-2.5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-rose-50/40 border border-slate-100 transition">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-black text-slate-800" x-text="p.name"></span>
                                            <span class="text-[10px] px-2 py-0.5 rounded font-black bg-slate-200 text-slate-600 uppercase" x-text="p.sku"></span>
                                            <span class="text-[10px] px-2 py-0.5 rounded font-black bg-rose-100 text-rose-700 uppercase" x-text="'Satuan: ' + p.price_unit"></span>
                                        </div>
                                        <div class="flex items-center gap-4 text-xs mt-0.5">
                                            <span class="text-slate-500">Harga Modal: <strong class="text-rose-700 font-black" x-text="formatRupiah(p.cost_price)"></strong></span>
                                            <span class="text-slate-500">Harga Jual: <strong class="text-emerald-700 font-black" x-text="formatRupiah(p.selling_price)"></strong></span>
                                            <span class="text-rose-600 font-bold">Rugi: <strong x-text="'-' + formatRupiah(parseFloat(p.cost_price) - parseFloat(p.selling_price))"></strong></span>
                                        </div>
                                    </div>
                                    <button type="button" 
                                            @click="editProduct(p); showDiagnoseModal = false;" 
                                            class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs rounded-xl shadow-md transition whitespace-nowrap active:scale-95 flex items-center gap-1.5 shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Perbaiki</span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- CASHIER MODAL FORM -->
        <div x-show="showCashierModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
             style="display: none;">
            
            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-md border border-slate-100 shadow-2xl flex flex-col gap-4" @click.away="showCashierModal = false">
                <h3 class="font-extrabold text-slate-800 text-lg" x-text="isEditingCashier ? 'Edit Akun Kasir' : 'Daftarkan Akun Kasir Baru'"></h3>
                <div class="flex flex-col gap-3 text-sm font-semibold text-slate-700">
                    <div>
                        <label class="block mb-1">Nama Lengkap</label>
                        <input type="text" x-model="newCashier.name" placeholder="Nama lengkap kasir..." class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block mb-1">Alamat Email</label>
                        <input type="email" x-model="newCashier.email" placeholder="Email untuk masuk sistem..." class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block mb-1">Kata Sandi (Password)</label>
                        <input type="password" x-model="newCashier.password" :placeholder="isEditingCashier ? 'Kosongkan jika tidak ingin mengubah password...' : 'Kata sandi minimal 8 karakter...'" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block mb-1">Penugasan Cabang</label>
                        <select x-model="newCashier.branch" class="w-full border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach(\App\Models\User::getBranchEnumValues() as $enumValue)
                                <option value="{{ $enumValue }}">{{ $enumValue }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-2">
                    <button type="button" @click="showCashierModal = false" class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold">Batal</button>
                    <button type="button" @click="isEditingCashier ? updateCashier() : addCashier()" class="py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold">Simpan</button>
                </div>
            </div>
        </div>

        <!-- EDIT WHOLESALE TRANSACTION MODAL -->
        <div x-show="showEditWholesaleModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-2 sm:p-4 bg-slate-900/70 backdrop-blur-sm"
             style="display: none;"
             @keydown.escape.window="if (!editWholesaleForm.saving) showEditWholesaleModal = false">
            
            <div class="modal-card bg-white rounded-3xl border border-slate-100 shadow-2xl w-full max-w-5xl flex flex-col overflow-hidden my-auto"
                 style="max-height: 90vh; height: auto;"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="shrink-0 flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50"
                     style="flex-shrink: 0;">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-xl bg-amber-50 text-amber-700 border border-amber-200">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800">Edit Nota Partai</h3>
                            <p class="text-xs text-slate-400 font-mono" x-text="'#' + editWholesaleForm.transaction_code"></p>
                        </div>
                    </div>
                    <button type="button" 
                            @click="showEditWholesaleModal = false" 
                            :disabled="editWholesaleForm.saving"
                            class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body with Scroll -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 flex flex-col gap-5"
                     style="overflow-y: auto; flex: 1 1 auto; min-height: 0;">
                    
                    <!-- Loading state -->
                    <template x-if="editWholesaleForm.loading">
                        <div class="py-16 flex flex-col items-center justify-center gap-3 text-slate-400">
                            <svg class="animate-spin h-8 w-8 text-emerald-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-xs font-bold">Memuat rincian nota partai...</span>
                        </div>
                    </template>

                    <!-- Form Content -->
                    <template x-if="!editWholesaleForm.loading">
                        <div class="flex flex-col gap-5">
                            
                            <!-- Customer & Payment Metadata Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal & Waktu Nota *</label>
                                    <input type="datetime-local" 
                                           x-model="editWholesaleForm.transaction_date" 
                                           class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Pelanggan *</label>
                                    <input type="text" 
                                           x-model="editWholesaleForm.customer_name" 
                                           placeholder="Nama pembeli / toko..." 
                                           class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">No. WhatsApp / HP</label>
                                    <input type="text" 
                                           x-model="editWholesaleForm.customer_phone" 
                                           placeholder="08xxxxxxxxxx" 
                                           class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Metode Pembayaran</label>
                                    <select x-model="editWholesaleForm.payment_method" 
                                            @change="if(editWholesaleForm.payment_method === 'Piutang / Tempo' && editWholesaleForm.original_payment_method !== 'Piutang / Tempo') { editWholesaleForm.paymentReceived = 0; }"
                                            class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                        <option value="Tunai">Tunai / Cash (Lunas)</option>
                                        <option value="Transfer Bank BCA">Transfer BCA (Lunas)</option>
                                        <option value="Transfer Bank Mandiri">Transfer Mandiri (Lunas)</option>
                                        <option value="Piutang / Tempo">Piutang / Tempo (Belum Lunas)</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2 lg:col-span-4 pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer select-none">
                                        <input type="checkbox" 
                                               x-model="editWholesaleForm.skip_stock_deduction" 
                                               class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                                        <span class="text-xs font-bold text-slate-600">Catat Tanpa Potong Stok (Barang sudah dikeluarkan / didata terpisah)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Items Section -->
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-slate-700 uppercase tracking-wider">Rincian Barang</span>
                                    <button type="button" 
                                            @click="addEditWholesaleItem()" 
                                            class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        Tambah Baris Barang
                                    </button>
                                </div>

                                <!-- Desktop Table Header -->
                                <div class="hidden sm:grid gap-2 px-3 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider"
                                     style="grid-template-columns: 28px minmax(200px, 1fr) 105px 135px 120px 36px;">
                                    <div class="text-center">No</div>
                                    <div>Nama Produk / Custom Nama</div>
                                    <div class="text-center">Qty & Satuan</div>
                                    <div class="text-right">Harga Jual (Rp)</div>
                                    <div class="text-right">Modal (Rp)</div>
                                    <div class="text-center">Aksi</div>
                                </div>

                                <!-- Dynamic Items List -->
                                <div class="flex flex-col gap-2">
                                    <template x-for="(item, idx) in editWholesaleForm.items" :key="idx">
                                        <div class="flex flex-col sm:grid gap-2 items-center p-3 rounded-2xl bg-slate-50/80 border border-slate-100 hover:bg-slate-50 hover:border-slate-200 transition"
                                             style="grid-template-columns: 28px minmax(200px, 1fr) 105px 135px 120px 36px;">
                                            
                                            <!-- No -->
                                            <div class="text-center font-bold text-slate-400 text-xs hidden sm:block" x-text="idx + 1"></div>

                                            <!-- Nama Produk (Lebar maksimal / auto-stretch) -->
                                            <div class="w-full relative">
                                                <input type="text" 
                                                       x-model="item.name" 
                                                       @input="item.showSuggestions = true; item.activeSuggestionIndex = -1; if (item.name !== item.original_name) { item.product_id = null; item.current_product_name = null; } else { item.product_id = item.original_product_id; }"
                                                       @focus="item.showSuggestions = true"
                                                       placeholder="Ketik nama produk..." 
                                                       class="w-full border-slate-200 rounded-lg text-xs font-bold py-2 px-3 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm">
                                                <template x-if="item.current_product_name && item.current_product_name !== item.name">
                                                    <div class="mt-1 text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200 rounded px-1.5 py-0.5 truncate"
                                                         :title="'Nama di Master saat ini: ' + item.current_product_name"
                                                         x-text="'Ganti nama → Master: ' + item.current_product_name"></div>
                                                </template>
                                                
                                                <!-- Dropdown suggestions (Lebar & Tidak Kepotong) -->
                                                <div x-show="item.showSuggestions && getWholesaleSuggestions(item.name).length > 0" 
                                                     @click.away="item.showSuggestions = false"
                                                     class="absolute z-50 top-full left-0 bg-white border border-slate-200 shadow-2xl rounded-xl mt-1 overflow-hidden max-h-52 overflow-y-auto w-full min-w-[340px]">
                                                    <template x-for="p in getWholesaleSuggestions(item.name)" :key="p.id">
                                                        <button type="button" 
                                                                @click="selectEditWholesaleProduct(idx, p)"
                                                                class="w-full text-left px-3.5 py-2.5 text-xs hover:bg-emerald-50 text-slate-700 font-bold transition flex justify-between items-center border-b border-slate-50">
                                                            <span x-text="p.name" class="font-extrabold text-slate-800"></span>
                                                            <span class="text-[9px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded font-black uppercase shrink-0 ml-2" x-text="'Stok: ' + formatStock(p.stock, p.price_unit)"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>

                                            <!-- Qty & Unit Toggle -->
                                            <div class="w-full">
                                                <div class="relative flex items-stretch">
                                                    <input type="number" 
                                                           step="any" 
                                                           x-model="item.qty" 
                                                           placeholder="1" 
                                                           class="w-full border-slate-200 rounded-l-lg text-xs font-bold py-2 px-2 text-center focus:border-emerald-500 focus:ring-emerald-500">
                                                    <button type="button" 
                                                            @click="toggleEditWholesaleItemUnit(idx)"
                                                            :title="['gram','kg'].includes((item.price_unit||'').toLowerCase()) ? 'Klik untuk ubah kg ⇄ gram' : 'Satuan'"
                                                            :class="['gram','kg'].includes((item.price_unit||'').toLowerCase()) ? 'bg-emerald-50 border-emerald-300 text-emerald-800 hover:bg-emerald-100 cursor-pointer' : 'bg-slate-100 border-slate-200 text-slate-600 cursor-default'"
                                                            class="border border-l-0 rounded-r-lg px-2 text-[10px] font-black uppercase flex items-center justify-center min-w-[36px] select-none">
                                                        <span x-text="item.price_unit || 'pcs'"></span>
                                                        <template x-if="['gram','kg'].includes((item.price_unit||'').toLowerCase())">
                                                            <svg class="w-2.5 h-2.5 ml-0.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                                        </template>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Harga Jual -->
                                            <div class="w-full relative flex items-center">
                                                <input type="number" 
                                                       x-model="item.selling_price" 
                                                       placeholder="Harga..." 
                                                       class="w-full border-slate-200 rounded-lg text-xs font-bold py-2 px-2.5 focus:border-emerald-500 focus:ring-emerald-500 text-right pr-12">
                                                <span class="absolute right-2 text-[9px] font-black text-slate-400 uppercase pointer-events-none" x-text="'/' + (item.price_unit || 'pcs')"></span>
                                            </div>

                                            <!-- Harga Modal -->
                                            <div class="w-full flex flex-col gap-0.5">
                                                <div class="w-full relative flex items-center">
                                                    <input type="number" 
                                                           x-model="item.cost_price" 
                                                           placeholder="Modal..." 
                                                           :class="parseFloat(item.cost_price || 0) > parseFloat(item.selling_price || 0) && parseFloat(item.selling_price || 0) > 0 ? 'border-rose-400 bg-rose-50 text-rose-700' : 'border-slate-200'"
                                                           class="w-full rounded-lg text-xs font-bold py-2 px-2.5 focus:border-emerald-500 focus:ring-emerald-500 text-right pr-12">
                                                    <span class="absolute right-2 text-[9px] font-black text-slate-400 uppercase pointer-events-none" x-text="'/' + (item.price_unit || 'pcs')"></span>
                                                </div>
                                                <template x-if="parseFloat(item.cost_price || 0) > parseFloat(item.selling_price || 0) && parseFloat(item.selling_price || 0) > 0">
                                                    <span class="text-[9px] font-extrabold text-rose-600 text-right">Modal &gt; Harga Jual!</span>
                                                </template>
                                                <template x-if="item.cost_source === 'snapshot'">
                                                    <span class="text-[9px] font-bold text-emerald-700 text-right">Modal tgl transaksi</span>
                                                </template>
                                                <template x-if="item.cost_source === 'historical_purchase' || item.cost_source === 'historical_repack' || item.cost_source === 'trx_total_cost'">
                                                    <span class="text-[9px] font-bold text-sky-700 text-right">Modal historis tgl nota</span>
                                                </template>
                                            </div>

                                            <!-- Delete Row Button -->
                                            <div class="w-full sm:w-auto flex justify-center">
                                                <button type="button" 
                                                        @click="removeEditWholesaleItem(idx)" 
                                                        class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition"
                                                        title="Hapus baris">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Calculations & Summary -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100/70 text-xs font-bold">
                                <div>
                                    <span class="text-slate-500 block mb-1">Potongan Diskon (Rp)</span>
                                    <input type="number" 
                                           x-model="editWholesaleForm.discount" 
                                           placeholder="0" 
                                           class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 text-right focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                </div>
                                <div>
                                    <span class="text-slate-500 block mb-1">Biaya Kirim / Ongkir (Rp)</span>
                                    <input type="number" 
                                           x-model="editWholesaleForm.shipping_cost" 
                                           placeholder="0" 
                                           class="w-full border-slate-200 rounded-xl text-xs font-bold py-2 px-3 text-right focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                                </div>
                                <div class="flex flex-col justify-end text-right">
                                    <span class="text-slate-500 text-[11px]">Total Tagihan Akhir:</span>
                                    <span class="text-emerald-800 text-lg font-black" x-text="formatRupiah(calculateEditWholesaleGrandTotal())"></span>
                                </div>
                            </div>

                            <!-- Opsi Pembayaran Piutang / Tempo -->
                            <template x-if="editWholesaleForm.payment_method === 'Piutang / Tempo'">
                                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-300/80 flex flex-col gap-3 animate-fadeIn">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            <span class="text-xs font-black text-amber-900 uppercase tracking-wider">Status Pembayaran: Piutang / Tempo (Belum Lunas)</span>
                                        </div>
                                        <span class="text-[10px] font-black text-amber-800 bg-amber-200/80 border border-amber-300 px-2 py-0.5 rounded-lg uppercase">Tempo</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                                        <div>
                                            <label class="block text-[10px] font-bold text-amber-900 uppercase tracking-wider mb-1">Uang Muka / DP Diterima (Rp)</label>
                                            <input type="number" 
                                                   x-model="editWholesaleForm.paymentReceived" 
                                                   placeholder="0 jika belum ada pembayaran DP..." 
                                                   class="w-full text-right py-2 px-3 border-amber-300 rounded-xl text-xs font-black text-slate-800 focus:border-amber-500 focus:ring-amber-500 bg-white shadow-inner">
                                            <span class="text-[10px] text-slate-500 mt-1 block">Ketik 0 jika tempo penuh (tanpa DP), atau isi nominal DP yang telah dibayar.</span>
                                        </div>
                                        <div class="flex flex-col justify-center bg-white/90 p-3 rounded-xl border border-amber-200 text-right">
                                            <span class="text-[10px] font-bold text-slate-500 uppercase">Sisa Piutang / Tagihan Tempo:</span>
                                            <span class="text-base font-black text-rose-600 font-mono mt-0.5" 
                                                  x-text="formatRupiah(Math.max(0, calculateEditWholesaleGrandTotal() - (parseInt(editWholesaleForm.paymentReceived) || 0)))"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </template>
                </div>

                <!-- Modal Footer (Fixed at Bottom) -->
                <div class="shrink-0 flex items-center justify-between gap-3 px-6 py-3.5 border-t border-slate-100 bg-slate-50/90"
                     style="flex-shrink: 0;">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="text-xs">
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Total Nota:</span>
                            <span class="text-slate-800 font-extrabold text-sm sm:text-base font-mono" x-text="formatRupiah(calculateEditWholesaleGrandTotal())"></span>
                        </div>
                        <div class="text-xs border-l border-slate-200 pl-3">
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Modal (HPP):</span>
                            <span class="text-slate-600 font-bold text-xs sm:text-sm font-mono" x-text="formatRupiah(calculateEditWholesaleCost())"></span>
                        </div>
                        <div class="text-xs border-l border-slate-200 pl-3">
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Est. Keuntungan:</span>
                            <span class="font-extrabold text-sm sm:text-base font-mono"
                                  :class="calculateEditWholesaleProfit() >= 0 ? 'text-emerald-700' : 'text-rose-600'"
                                  x-text="formatRupiah(calculateEditWholesaleProfit()) + ' (' + (calculateEditWholesaleGrandTotal() > 0 ? ((calculateEditWholesaleProfit() / calculateEditWholesaleGrandTotal()) * 100).toFixed(1) : '0') + '%)'"></span>
                        </div>
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-200/80 px-2.5 py-0.5 rounded-full hidden sm:inline-block" 
                              x-text="(editWholesaleForm.items ? editWholesaleForm.items.length : 0) + ' baris barang'"></span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <button type="button" 
                                @click="showEditWholesaleModal = false" 
                                :disabled="editWholesaleForm.saving"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold text-xs tracking-wide uppercase transition">
                            Batal
                        </button>
                        <button type="button" 
                                @click="submitUpdateWholesale()" 
                                :disabled="editWholesaleForm.saving || editWholesaleForm.loading"
                                class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-extrabold text-xs tracking-wide uppercase transition shadow-md shadow-emerald-700/20 flex items-center gap-2 disabled:opacity-50">
                            <template x-if="editWholesaleForm.saving">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span>Simpan Perubahan Nota</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL SHARE WA PRODUK BARU + HARGA -->
        <div x-show="shareWaModal.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             style="display: none;"
             @keydown.escape.window="shareWaModal.show = false">

            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-2xl border border-slate-100 shadow-2xl flex flex-col gap-4 max-h-[92vh] overflow-y-auto" @click.away="shareWaModal.show = false">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-base">Share WA Produk Baru &amp; Harganya</h3>
                            <p class="text-xs text-slate-500">Pilih produk baru lalu bagikan daftar harga rapi ke WhatsApp customer, reseller, atau grup kasir.</p>
                        </div>
                    </div>
                    <button type="button" @click="shareWaModal.show = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Pilihan Mode & Periode -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 bg-slate-50 p-3 rounded-2xl border border-slate-200/70">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button"
                                @click="shareWaModal.audience = 'customer'; rebuildShareWaText()"
                                :class="shareWaModal.audience === 'customer' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition">
                            Broadcast Customer
                        </button>
                        <button type="button"
                                @click="shareWaModal.audience = 'formal_store'; rebuildShareWaText()"
                                :class="shareWaModal.audience === 'formal_store' ? 'bg-amber-700 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition">
                            Formal Grup Toko
                        </button>
                        <button type="button"
                                @click="shareWaModal.audience = 'internal'; rebuildShareWaText()"
                                :class="shareWaModal.audience === 'internal' ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition">
                            Ringkas Kasir
                        </button>
                    </div>
                    <div class="flex items-center gap-1 text-[11px] font-bold">
                        <button type="button" @click="shareWaModal.period = '7d'" :class="shareWaModal.period === '7d' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-white text-slate-600 border-slate-200'" class="px-2.5 py-1 rounded-lg border transition">Baru 7 Hari</button>
                        <button type="button" @click="shareWaModal.period = '30d'" :class="shareWaModal.period === '30d' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-white text-slate-600 border-slate-200'" class="px-2.5 py-1 rounded-lg border transition">30 Hari</button>
                        <button type="button" @click="shareWaModal.period = 'all'" :class="shareWaModal.period === 'all' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-white text-slate-600 border-slate-200'" class="px-2.5 py-1 rounded-lg border transition">Semua Aktif</button>
                    </div>
                </div>

                <!-- Opsi Tambahan & Search -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-700">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" x-model="shareWaModal.includeReseller" @change="rebuildShareWaText()" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4">
                            <span>Sertakan Harga Reseller</span>
                        </label>
                        <label x-show="shareWaModal.audience === 'customer'" class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" x-model="shareWaModal.includeShopLink" @change="rebuildShareWaText()" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4">
                            <span>Sertakan Link Katalog /shop</span>
                        </label>
                    </div>
                    <input type="text"
                           x-model="shareWaModal.search"
                           placeholder="Cari produk..."
                           class="w-full sm:w-52 text-xs font-semibold border-slate-200 rounded-xl py-1.5 px-3 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <!-- Checklist Produk -->
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-700">
                            Pilih Produk (<span x-text="selectedShareProducts.length"></span> dipilih · <span x-text="shareWaCandidateProducts.length"></span> tampil)
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="toggleSelectAllShare(true)" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-[11px] font-extrabold transition">Centang Semua</button>
                            <button type="button" @click="toggleSelectAllShare(false)" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 rounded-lg text-[11px] font-extrabold transition">Uncentang Semua</button>
                        </div>
                    </div>

                    <div class="max-h-44 overflow-y-auto border border-slate-200 rounded-2xl divide-y divide-slate-100">
                        <template x-if="shareWaCandidateProducts.length === 0">
                            <div class="p-5 text-center text-xs text-slate-400 font-semibold">
                                Tidak ada produk aktif pada filter ini. Coba klik "30 Hari" atau "Semua Aktif".
                            </div>
                        </template>
                        <template x-for="p in shareWaCandidateProducts" :key="p.id">
                            <label class="flex items-center justify-between gap-3 p-2.5 hover:bg-emerald-50/50 cursor-pointer transition">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox"
                                           :checked="shareWaModal.selectedIds.includes(p.id)"
                                           @change="toggleShareProduct(p.id)"
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4 shrink-0 cursor-pointer">
                                    <div class="min-w-0">
                                        <div class="text-xs font-extrabold text-slate-800 truncate" x-text="p.name"></div>
                                        <div class="text-[10px] text-slate-500" x-text="(p.category || '-') + ' · Stok: ' + formatStock(p.stock || 0, p.price_unit || 'pcs')"></div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 text-xs font-black text-emerald-700" x-text="formatSharePriceLabel(p)"></div>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- Pratinjau Pesan WA (Bisa Diedit) -->
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-700">Pratinjau Pesan WhatsApp (bisa diedit langsung)</span>
                        <button type="button" @click="rebuildShareWaText()" class="text-[11px] font-bold text-emerald-700 hover:underline">Reset Format</button>
                    </div>
                    <textarea x-model="shareWaModal.customText"
                              rows="8"
                              class="w-full text-xs border-slate-200 rounded-2xl p-3 bg-emerald-50/40 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500 leading-relaxed font-sans"></textarea>
                </div>

                <!-- Footer -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="shareWaModal.show = false" class="w-full sm:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Tutup
                    </button>
                    <button type="button"
                            @click="copyShareWaText()"
                            :disabled="selectedShareProducts.length === 0"
                            class="w-full sm:w-auto px-4 py-2.5 bg-emerald-50 hover:bg-emerald-100 disabled:opacity-40 text-emerald-800 border border-emerald-200 font-extrabold text-xs rounded-xl transition">
                        Salin Teks
                    </button>
                    <a :href="selectedShareProducts.length > 0 ? getShareWaUrl() : '#'"
                       :target="selectedShareProducts.length > 0 ? '_blank' : '_self'"
                       rel="noopener noreferrer"
                       @click="if(selectedShareProducts.length === 0){ $event.preventDefault(); showToast('Pilih minimal 1 produk terlebih dahulu!', 'warning'); }"
                       :class="selectedShareProducts.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-600/20' : 'bg-slate-300 cursor-not-allowed'"
                       class="w-full sm:w-auto px-5 py-2.5 text-white font-extrabold text-xs rounded-xl transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Buka &amp; Share ke WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- MODAL KIRIM LAPORAN PRODUK DRAFT KE WA OWNER -->
        <div x-show="showDraftWaModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             style="display: none;"
             @keydown.escape.window="showDraftWaModal = false">

            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-2xl border border-slate-100 shadow-2xl flex flex-col gap-4 max-h-[90vh] overflow-y-auto" @click.away="showDraftWaModal = false">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-base">Kirim Laporan Draft ke WA Owner</h3>
                            <p class="text-xs text-slate-500">Kirim daftar harga modal produk baru ke Owner agar segera diberi harga jual.</p>
                        </div>
                    </div>
                    <button type="button" @click="showDraftWaModal = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Nomor WA Owner -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5 flex flex-col gap-2">
                    <label class="text-xs font-extrabold text-slate-700">Nomor WhatsApp Owner Tujuan</label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text"
                               x-model="ownerWhatsapp"
                               placeholder="Contoh: 081234567890 (kosongkan untuk pilih kontak manual di WA)"
                               class="flex-1 text-xs font-bold border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500">
                        <button type="button"
                                @click="saveOwnerWhatsapp()"
                                :disabled="savingOwnerWa"
                                class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white font-extrabold text-xs rounded-xl transition whitespace-nowrap">
                            <span x-text="savingOwnerWa ? 'Menyimpan...' : 'Simpan Nomor'"></span>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-500">Tersimpan permanen di sistem. Jika dikosongkan, tombol WhatsApp akan membuka pilihan kontak/grup secara manual.</p>
                </div>

                <!-- Checklist Produk Draft -->
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-slate-700">
                            Pilih Produk Draft (<span x-text="selectedDraftProducts.length"></span> / <span x-text="draftProducts.length"></span> dipilih)
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    @click="toggleSelectAllDrafts(true)"
                                    class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-[11px] font-extrabold transition">
                                Centang Semua
                            </button>
                            <button type="button"
                                    @click="toggleSelectAllDrafts(false)"
                                    class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 rounded-lg text-[11px] font-extrabold transition">
                                Uncentang Semua
                            </button>
                        </div>
                    </div>

                    <div class="max-h-48 overflow-y-auto border border-slate-200 rounded-2xl divide-y divide-slate-100">
                        <template x-if="draftProducts.length === 0">
                            <div class="p-6 text-center text-xs text-slate-400 font-semibold">
                                Tidak ada produk berstatus Draft saat ini.
                            </div>
                        </template>
                        <template x-for="p in draftProducts" :key="p.id">
                            <label class="flex items-center justify-between gap-3 p-3 hover:bg-amber-50/50 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <input type="checkbox"
                                           :checked="selectedDraftIds.includes(p.id)"
                                           @change="toggleDraftSelection(p.id)"
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4 cursor-pointer shrink-0">
                                    <div class="min-w-0">
                                        <div class="text-xs font-extrabold text-slate-800 truncate" x-text="p.name"></div>
                                        <div class="flex flex-wrap items-center gap-1.5 text-[10px] text-slate-500 mt-0.5">
                                            <span class="font-mono font-bold text-slate-600" x-text="p.sku || '-'"></span>
                                            <span>•</span>
                                            <span x-text="p.category || '-'"></span>
                                            <span>•</span>
                                            <span x-text="'Stok: ' + formatStock(p.stock || 0, p.price_unit || 'pcs')"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-[10px] text-slate-400 font-bold">Harga Modal</div>
                                    <div class="text-xs font-black text-amber-700" x-text="formatRupiah(p.cost_price) + ' / ' + (p.price_unit || 'pcs')"></div>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- Pratinjau Pesan WA -->
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-700">Pratinjau Pesan WhatsApp</span>
                        <button type="button"
                                @click="copyDraftWaMessage()"
                                :disabled="selectedDraftProducts.length === 0"
                                class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 disabled:opacity-40 text-slate-700 rounded-lg text-[11px] font-bold transition">
                            Salin Teks
                        </button>
                    </div>
                    <pre class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-[11px] text-slate-700 whitespace-pre-wrap font-sans max-h-48 overflow-y-auto leading-relaxed" x-text="buildOwnerWaMessage(selectedDraftProducts)"></pre>
                </div>

                <!-- Footer -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button"
                            @click="showDraftWaModal = false"
                            class="w-full sm:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        Tutup
                    </button>
                    <a :href="selectedDraftProducts.length > 0 ? getOwnerWaUrl(selectedDraftProducts) : '#'"
                       :target="selectedDraftProducts.length > 0 ? '_blank' : '_self'"
                       rel="noopener noreferrer"
                       @click="if(selectedDraftProducts.length === 0){ $event.preventDefault(); showToast('Pilih minimal 1 produk Draft terlebih dahulu!', 'warning'); }"
                       :class="selectedDraftProducts.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-600/20' : 'bg-slate-300 cursor-not-allowed'"
                       class="w-full sm:w-auto px-5 py-2.5 text-white font-extrabold text-xs rounded-xl transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Buka &amp; Kirim via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- MODAL SET HARGA JUAL & AKTIFKAN CEPAT (UNTUK PRODUK DRAFT) -->
        <div x-show="quickPriceModal.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             style="display: none;"
             @keydown.escape.window="quickPriceModal.show = false">

            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-md border border-slate-100 shadow-2xl flex flex-col gap-4 max-h-[90vh] overflow-y-auto" @click.away="quickPriceModal.show = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-amber-600">Penetapan Harga Jual Draft</span>
                        <h3 class="font-extrabold text-slate-800 text-base mt-0.5" x-text="quickPriceModal.product ? quickPriceModal.product.name : ''"></h3>
                    </div>
                    <button type="button" @click="quickPriceModal.show = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <template x-if="quickPriceModal.product">
                    <div class="flex flex-col gap-4">
                        <!-- Info Modal & Stok -->
                        <div class="grid grid-cols-3 gap-2 p-3 rounded-2xl bg-amber-50/70 border border-amber-200 text-center">
                            <div>
                                <span class="block text-[10px] font-bold text-amber-700 uppercase">Modal (HPP)</span>
                                <span class="block text-xs font-black text-amber-900 mt-0.5" x-text="formatRupiah(quickPriceModal.product.cost_price)"></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-amber-700 uppercase">Kategori</span>
                                <span class="block text-xs font-extrabold text-slate-800 mt-0.5 truncate" x-text="quickPriceModal.product.category || '-'"></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-amber-700 uppercase">Stok</span>
                                <span class="block text-xs font-extrabold text-slate-800 mt-0.5" x-text="formatStock(quickPriceModal.product.stock || 0, quickPriceModal.product.price_unit || 'pcs')"></span>
                            </div>
                        </div>

                        <!-- Input Harga Jual + Rekomendasi Margin -->
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-extrabold text-slate-700">
                                Harga Jual Retail (Rp / <span x-text="quickPriceModal.product.price_unit || 'pcs'"></span>) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number"
                                   min="1"
                                   x-model="quickPriceModal.selling_price"
                                   placeholder="Masukkan harga jual dari Owner..."
                                   class="w-full text-sm font-black border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">

                            <!-- Quick Margin Chips -->
                            <template x-if="(parseFloat(quickPriceModal.product.cost_price) || 0) > 0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] font-bold text-slate-400">Hitung cepat:</span>
                                    <button type="button" @click="applyQuickPriceMargin(20)" class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition">+20%</button>
                                    <button type="button" @click="applyQuickPriceMargin(25)" class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition">+25%</button>
                                    <button type="button" @click="applyQuickPriceMargin(30)" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-extrabold border border-emerald-200 transition">+30%</button>
                                    <button type="button" @click="applyQuickPriceMargin(40)" class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition">+40%</button>
                                </div>
                            </template>

                            <!-- Live Profit & Margin Preview -->
                            <template x-if="(parseFloat(quickPriceModal.selling_price) || 0) > 0">
                                <div :class="(parseFloat(quickPriceModal.selling_price) || 0) < (parseFloat(quickPriceModal.product.cost_price) || 0) ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
                                     class="p-3 rounded-xl border text-xs flex items-center justify-between">
                                    <span class="font-bold">Estimasi Laba / Satuan:</span>
                                    <span class="font-black" x-text="(() => {
                                        const sell = parseFloat(quickPriceModal.selling_price) || 0;
                                        const cost = parseFloat(quickPriceModal.product.cost_price) || 0;
                                        const profit = sell - cost;
                                        const margin = sell > 0 ? ((profit / sell) * 100).toFixed(1) : 0;
                                        return formatRupiah(profit) + ' (' + margin + '%)';
                                    })()"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Harga Reseller (Opsional) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Harga Khusus Reseller (Rp) <span class="font-normal text-slate-400">— opsional</span></label>
                            <input type="number"
                                   min="0"
                                   x-model="quickPriceModal.reseller_price"
                                   placeholder="Kosongkan jika sama"
                                   class="w-full text-xs font-bold border-slate-200 rounded-xl focus:border-amber-500 focus:ring-amber-500 py-2 px-3">
                        </div>

                        <!-- Opsi Aktivasi -->
                        <div class="flex flex-col gap-2 bg-slate-50 border border-slate-200/70 rounded-2xl p-3.5">
                            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" x-model="quickPriceModal.activate" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4 cursor-pointer">
                                <span class="text-xs font-bold text-slate-800">Langsung aktifkan ke Kasir (POS)</span>
                            </label>
                            <label class="flex items-center gap-2.5 select-none" :class="quickPriceModal.activate ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed'">
                                <input type="checkbox" x-model="quickPriceModal.activate_shop" :disabled="!quickPriceModal.activate" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500 h-4 w-4">
                                <span class="text-xs font-semibold text-slate-700">Tampilkan juga di Katalog Online (/shop)</span>
                            </label>
                        </div>

                        <!-- Actions -->
                        <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-slate-100">
                            <button type="button"
                                    @click="quickPriceModal.show = false"
                                    class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                                Batal
                            </button>
                            <button type="button"
                                    @click="submitQuickPrice()"
                                    :disabled="quickPriceModal.submitting"
                                    class="py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white font-extrabold text-xs rounded-xl shadow-md shadow-emerald-700/20 transition">
                                <span x-text="quickPriceModal.submitting ? 'Menyimpan...' : (quickPriceModal.activate ? 'Simpan & Aktifkan' : 'Simpan Harga')"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- CUSTOM CONFIRMATION MODAL -->
        <div x-show="confirmModal.show" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
             style="display: none;"
             @keydown.escape.window="confirmModal.show = false">
            
            <div class="modal-card bg-white rounded-3xl p-6 w-full max-w-sm border border-slate-100 shadow-2xl flex flex-col items-center gap-5 text-center" @click.stop @click.away="confirmModal.show = false">
                <!-- Icon depending on type -->
                <template x-if="confirmModal.type === 'danger'">
                    <div class="w-14 h-14 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center">
                        <svg class="h-7 w-7 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                </template>
                <template x-if="confirmModal.type === 'warning'">
                    <div class="w-14 h-14 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center">
                        <svg class="h-7 w-7 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                </template>
                <template x-if="confirmModal.type === 'success'">
                    <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center">
                        <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </template>

                <div>
                    <h3 class="font-extrabold text-slate-800 text-lg" x-text="confirmModal.title"></h3>
                    <p class="text-sm text-slate-400 font-medium mt-1" x-text="confirmModal.message"></p>
                </div>

                <div class="grid grid-cols-2 gap-3 w-full">
                    <button type="button" @click="confirmModal.show = false" class="py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold transition duration-150">Batal</button>
                    <button type="button" @click="executeConfirm()" 
                            :class="{
                                'bg-rose-600 hover:bg-rose-700 shadow-rose-600/10 text-white': confirmModal.type === 'danger',
                                'bg-amber-500 hover:bg-amber-600 shadow-amber-500/10 text-white': confirmModal.type === 'warning',
                                'bg-emerald-700 hover:bg-emerald-800 shadow-emerald-700/10 text-white': confirmModal.type === 'success'
                            }"
                            class="py-3 rounded-2xl font-bold shadow-md transition duration-150" x-text="confirmModal.confirmText"></button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
