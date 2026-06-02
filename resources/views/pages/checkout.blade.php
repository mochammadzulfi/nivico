@extends('layouts.app')
@section('title', 'Checkout — NIVICO')

@section('content')
<div class="mx-auto w-[min(1180px,calc(100%-32px))] py-8"
     x-data="checkout()">
    <div class="text-[13px] text-[var(--color-muted)] mb-4">Beranda / Checkout</div>

    <form action="{{ route('checkout.store') }}" method="POST" @submit="onSubmit">@csrf
        <div class="grid md:grid-cols-[1fr_360px] gap-6">
            <div class="space-y-4">
                {{-- Info pengiriman --}}
                <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 shadow-[0_14px_35px_rgba(10,30,80,.08)]">
                    <h3 class="font-black mb-4">Informasi Pengiriman</h3>
                    <div class="grid md:grid-cols-2 gap-3.5">
                        <div><label class="field-label">Nama Lengkap</label><input name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required class="field-input"></div>
                        <div><label class="field-label">No. WhatsApp</label><input name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required class="field-input" placeholder="08xxxxxxxxxx"></div>
                    </div>
                    <div class="mt-3.5"><label class="field-label">Email (opsional)</label><input name="customer_email" type="email" value="{{ old('customer_email', auth()->user()?->email) }}" class="field-input"></div>
                    <div class="mt-3.5"><label class="field-label">Alamat Lengkap</label><textarea name="shipping_address" required class="field-input h-22 py-3" style="height:88px">{{ old('shipping_address') }}</textarea></div>

                    {{-- Tujuan RajaOngkir --}}
                    <div class="mt-3.5 relative">
                        <label class="field-label">Kota / Kecamatan Tujuan</label>
                        <input type="text" x-model="destQuery" @input.debounce.400ms="searchDest" placeholder="Ketik min. 3 huruf, mis. Surabaya" class="field-input" autocomplete="off" required>
                        <div x-show="destResults.length" class="absolute z-20 left-0 right-0 bg-white border border-[var(--color-line)] rounded-lg mt-1 max-h-60 overflow-auto shadow-lg">
                            <template x-for="d in destResults" :key="d.id">
                                <div @click="selectDest(d)" class="px-3 py-2 text-xs hover:bg-[var(--color-soft)] cursor-pointer" x-text="d.label"></div>
                            </template>
                        </div>
                        <input type="hidden" name="destination_id" :value="destId">
                        <input type="hidden" name="shipping_city" :value="destCity">
                    </div>
                    <div class="grid md:grid-cols-2 gap-3.5 mt-3.5">
                        <div><label class="field-label">Provinsi</label><input name="shipping_province" x-model="destProvince" class="field-input"></div>
                        <div><label class="field-label">Kode Pos</label><input name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="field-input"></div>
                    </div>
                </div>

                {{-- Metode pengiriman --}}
                <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 shadow-[0_14px_35px_rgba(10,30,80,.08)]">
                    <h3 class="font-black mb-4">Metode Pengiriman</h3>
                    @if(!$roConfigured)
                        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-lg p-3 text-xs">RajaOngkir belum dikonfigurasi (isi RAJAONGKIR_API_KEY & RAJAONGKIR_ORIGIN_ID di .env). Ongkir sementara Rp0.</div>
                    @endif
                    <div x-show="loadingShip" class="text-xs text-[var(--color-muted)] py-2">Menghitung ongkir...</div>
                    <div x-show="!shipOptions.length && destId && !loadingShip" class="text-xs text-[var(--color-muted)] py-2">Belum ada opsi. Pilih tujuan dulu.</div>
                    <div class="space-y-2">
                        <template x-for="(o,idx) in shipOptions" :key="idx">
                            <label class="border border-[var(--color-line)] rounded-lg p-3.5 flex justify-between items-center cursor-pointer" :class="selectedShip===idx?'border-[var(--color-brand)] bg-[var(--color-soft)]':''">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="_ship" :value="idx" @change="pickShip(idx)">
                                    <span><b x-text="o.courier+' - '+o.service"></b> <span class="text-xs text-[var(--color-muted)]" x-text="'('+o.etd+' hari)'"></span></span>
                                </div>
                                <b x-text="rp(o.cost)"></b>
                            </label>
                        </template>
                    </div>
                    <input type="hidden" name="courier" :value="ship.courier">
                    <input type="hidden" name="service" :value="ship.service">
                    <input type="hidden" name="etd" :value="ship.etd">
                    <input type="hidden" name="shipping_cost" :value="ship.cost">
                </div>

                {{-- Pembayaran --}}
                <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 shadow-[0_14px_35px_rgba(10,30,80,.08)]">
                    <h3 class="font-black mb-4">Metode Pembayaran</h3>
                    <div class="border border-[var(--color-brand)] bg-[var(--color-soft)] rounded-lg p-3.5">
                        <b>Transfer Bank Manual</b>
                        <p class="text-xs text-[var(--color-muted)] mt-1">Transfer ke rekening toko sesuai nominal + kode unik, lalu upload bukti. Pesanan diproses setelah dikonfirmasi admin.</p>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <aside class="bg-white border border-[var(--color-line)] rounded-xl p-6 h-fit shadow-[0_14px_35px_rgba(10,30,80,.08)]">
                <h3 class="font-black mb-4">Ringkasan Pesanan</h3>
                @foreach($lines as $l)
                <div class="flex justify-between text-xs mb-2"><span>{{ $l['qty'] }}× {{ \Illuminate\Support\Str::limit($l['product']->name,24) }}</span><span>Rp{{ number_format($l['line_subtotal'],0,',','.') }}</span></div>
                @endforeach
                <div class="border-t border-[var(--color-line)] mt-3 pt-3 flex justify-between text-[#52627f]"><span>Subtotal</span><b>Rp{{ number_format($subtotal,0,',','.') }}</b></div>
                <div class="flex justify-between text-[#52627f] my-2"><span>Berat</span><b>{{ number_format($weight/1000,1) }} kg</b></div>
                <div class="flex justify-between text-[#52627f] my-2"><span>Ongkir</span><b x-text="rp(ship.cost)"></b></div>
                <div class="border-t border-[var(--color-line)] pt-3 flex justify-between text-lg font-black text-[#0f2352]"><span>Total</span><b x-text="rp({{ $subtotal }} + ship.cost)"></b></div>
                <button class="btn-brand w-full mt-4">Buat Pesanan</button>
                <p class="text-[11px] text-[var(--color-muted)] mt-2">Kode unik transfer ditambahkan setelah pesanan dibuat.</p>
            </aside>
        </div>
    </form>
</div>

@push('scripts')
<script>
function checkout(){
    return {
        destQuery:'', destResults:[], destId:'', destCity:'', destProvince:'',
        shipOptions:[], selectedShip:null, loadingShip:false,
        ship:{courier:'',service:'',etd:'',cost:0},
        rp(n){ return 'Rp'+Number(n||0).toLocaleString('id-ID'); },
        async searchDest(){
            if(this.destQuery.length<3){ this.destResults=[]; return; }
            try{ const {data}=await axios.get('{{ route('checkout.destination') }}',{params:{q:this.destQuery}}); this.destResults=data; }
            catch(e){ this.destResults=[]; }
        },
        async selectDest(d){
            this.destId=d.id; this.destQuery=d.label; this.destResults=[];
            const parts=d.label.split(',').map(s=>s.trim());
            this.destCity=parts.length>=2?parts[parts.length-3]||parts[0]:parts[0];
            this.destProvince=parts[parts.length-2]||'';
            await this.calcShipping();
        },
        async calcShipping(){
            if(!this.destId) return;
            this.loadingShip=true; this.shipOptions=[]; this.selectedShip=null; this.ship={courier:'',service:'',etd:'',cost:0};
            try{ const {data}=await axios.post('{{ route('checkout.shipping') }}',{destination_id:this.destId}); this.shipOptions=data.options||[]; }
            catch(e){ this.shipOptions=[]; }
            finally{ this.loadingShip=false; }
        },
        pickShip(idx){ this.selectedShip=idx; const o=this.shipOptions[idx]; this.ship={courier:o.courier,service:o.service,etd:o.etd,cost:o.cost}; },
        onSubmit(e){
            @if($roConfigured)
            if(!this.destId){ e.preventDefault(); alert('Pilih kota/kecamatan tujuan dulu.'); return; }
            if(this.selectedShip===null){ e.preventDefault(); alert('Pilih metode pengiriman dulu.'); return; }
            @endif
        }
    }
}
</script>
@endpush
@endsection
