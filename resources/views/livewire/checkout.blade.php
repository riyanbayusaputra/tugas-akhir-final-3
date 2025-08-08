<div class="max-w-[480px] mx-auto bg-white min-h-screen relative shadow-lg">
  <!-- Header -->
  <div class="sticky top-0 bg-white z-50 border-b border-gray-100">
    <div class="flex items-center h-16 px-4">
      <button onclick="history.back()" class="p-2 hover:bg-gray-50 rounded-full">
        <i class="bi bi-arrow-left text-xl"></i>
      </button>
      <h1 class="ml-2 text-lg font-medium">Checkout</h1>
    </div>
  </div>

  <!-- Main Content -->
  <div class="p-4 space-y-8 pb-32">
    <!-- Section 1: Order Summary -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-cart-check text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Ringkasan Pesanan</h2>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4">
        <div class="space-y-4">
          @foreach($carts as $cart)
            <div class="flex gap-3">
              <img src="{{$cart->product->first_image_url ?? asset('image/no-pictures.png')}}" 
                   alt="{{$cart->product->name}}" 
                   class="w-20 h-20 object-cover rounded-lg">
              <div class="flex-1">
                <h3 class="text-sm font-medium line-clamp-2">{{$cart->product->name}}</h3>
                <div class="text-sm text-gray-500 mt-1">{{$cart->quantity}} x Rp {{number_format($cart->product->price)}}</div>
                <div class="text-primary font-medium">Rp {{number_format($cart->product->price * $cart->quantity)}}</div>
              </div>
            </div>
          @endforeach
          <div class="border-t pt-3 space-y-2">
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Subtotal:</span>
              <span class="font-medium" id="subtotal-amount">Rp {{number_format($subtotal)}}</span>
            </div>
            <div class="flex justify-between text-sm" id="shipping-cost-display" style="display: {{$shippingCost > 0 ? 'flex' : 'none'}};">
              <span class="text-gray-600">Ongkos Kirim:</span>
              <span class="font-medium text-green-600" id="shipping-amount">Rp {{number_format($shippingCost)}}</span>
            </div>
            <div class="flex justify-between text-sm" id="shipping-loading" style="display: none;">
              <span class="text-gray-600">Ongkos Kirim:</span>
              <span class="text-gray-500">
                <i class="bi bi-hourglass-split animate-spin mr-1"></i>Menghitung...
              </span>
            </div>
            <div class="flex justify-between text-base font-semibold border-t pt-2">
              <span>Total:</span>
              <span class="text-primary" id="total-amount">Rp {{number_format($total)}}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Section 2: Recipient Information -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-person text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Data Penerima</h2>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4 space-y-4">
        <div>
          <label class="text-sm text-gray-600 mb-1.5 block">
            Nama Lengkap <span class="text-red-500">*</span>
          </label>
          <input type="text" 
                 wire:model.live="shippingData.recipient_name"
                 class="w-full px-4 py-2 rounded-lg border @error('shippingData.recipient_name') border-red-500 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror"
                 placeholder="Masukkan nama lengkap penerima"
                 required>
          @error('shippingData.recipient_name')
            <span class="text-red-500 text-xs mt-1 block">{{$message}}</span>
          @enderror
        </div>
        <div>
          <label class="text-sm text-gray-600 mb-1.5 block">
            Nomor Telepon <span class="text-red-500">*</span>
          </label>
          <input wire:model.live="shippingData.phone"   
                 type="tel" 
                 class="w-full px-4 py-2 rounded-lg border @error('shippingData.phone') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror"
                 placeholder="Contoh: 08123456789"
                 required>
          @error('shippingData.phone')
            <span class="text-red-500 text-xs mt-1 block">{{$message}}</span>
          @enderror
        </div>
      </div>
    </div>

    <!-- Section 3: Location Selection -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-geo-alt text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Pilih Lokasi</h2>
      </div>
      <div class="mb-2 px-2 py-2 bg-blue-50 border-l-4 border-blue-400 text-blue-800 rounded text-sm">
        <i class="bi bi-info-circle mr-1"></i>
        Pilih wilayah untuk menampilkan peta, kemudian tentukan lokasi dengan pin untuk menghitung ongkos kirim.
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4 space-y-4">
        <div>
          <label for="provinsi" class="block text-sm text-gray-600 mb-1.5">
            Provinsi <span class="text-red-500">*</span>
          </label>
          <select id="provinsi" wire:model.live="selected_provinsi"
                  class="w-full px-4 py-2 rounded-lg border @error('selected_provinsi') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror bg-white"
                  required>
            <option value="">Pilih Provinsi</option>
            @foreach($availableProvinsis as $id => $name)
              <option value="{{ $id }}">{{ $name }}</option>
            @endforeach
          </select>
          @error('selected_provinsi')
            <span class="text-red-500 text-sm mt-1 block">
              <i class="bi bi-exclamation-circle mr-1"></i>{{ $message }}
            </span>
          @enderror
        </div>
        <div>
          <label for="kabupaten" class="block text-sm text-gray-600 mb-1.5">
            Kabupaten/Kota <span class="text-red-500">*</span>
          </label>
          <select id="kabupaten" wire:model.live="selected_kabupaten"
                  class="w-full px-4 py-2 rounded-lg border @error('selected_kabupaten') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror bg-white"
                  {{ empty($availableKabupatens) ? 'disabled' : '' }}
                  required>
            <option value="">{{ empty($availableKabupatens) ? 'Pilih provinsi terlebih dahulu' : 'Pilih Kabupaten/Kota' }}</option>
            @foreach($availableKabupatens as $id => $name)
              <option value="{{ $id }}">{{ $name }}</option>
            @endforeach
          </select>
          @error('selected_kabupaten')
            <span class="text-red-500 text-sm mt-1 block">
              <i class="bi bi-exclamation-circle mr-1"></i>{{ $message }}
            </span>
          @enderror
        </div>
        @if(!empty($availableKecamatans))
          <div>
            <label for="kecamatan" class="block text-sm text-gray-600 mb-1.5">
              Kecamatan <span class="text-red-500">*</span>
            </label>
            <select id="kecamatan" wire:model.live="selected_kecamatan"
                    class="w-full px-4 py-2 rounded-lg border @error('selected_kecamatan') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror bg-white"
                    required>
              <option value="">Pilih Kecamatan</option>
              @foreach($availableKecamatans as $id => $name)
                <option value="{{ $id }}">{{ $name }}</option>
              @endforeach
            </select>
            @error('selected_kecamatan')
              <span class="text-red-500 text-sm mt-1 block">
                <i class="bi bi-exclamation-circle mr-1"></i>{{ $message }}
              </span>
            @enderror
          </div>
        @elseif(!empty($selected_kabupaten))
          <div>
            <label class="block text-sm text-gray-600 mb-1.5">
              Kecamatan <span class="text-red-500">*</span>
            </label>
            <div class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 flex items-center">
              <i class="bi bi-hourglass-split animate-spin mr-2"></i>
              Memuat data kecamatan...
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Section 4: Map Picker -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-map text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Pilih Lokasi pada Peta</h2>
      </div>
      @if(!empty($selected_provinsi) && !empty($selected_kabupaten) && !empty($selected_kecamatan))
        <div class="bg-white rounded-xl border border-gray-100 p-4">
          <div class="mb-3 p-3 bg-orange-50 border border-orange-200 rounded-lg">
            <div class="text-sm text-orange-700 font-medium">
              <i class="bi bi-pin-map mr-1"></i>Tentukan Lokasi Pengiriman
            </div>
            <div class="text-xs text-orange-600 mt-1">
              Klik atau drag pin pada peta untuk menentukan lokasi pengiriman yang tepat. Ongkos kirim akan dihitung berdasarkan jarak dari toko.
            </div>
          </div>
          <div class="mb-3 flex gap-2">
            <button onclick="getCurrentLocation()" class="px-3 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 flex items-center gap-1">
              <i class="bi bi-geo-alt-fill"></i>
              Gunakan Lokasi Saya
            </button>
            <button onclick="refreshMap()" class="px-3 py-2 bg-gray-500 text-white text-sm rounded-lg hover:bg-gray-600 flex items-center gap-1">
              <i class="bi bi-arrow-clockwise"></i>
              Refresh Peta
            </button>
          </div>
          <div class="relative">
            <div id="map" style="height: 300px;" class="rounded-lg"></div>
          </div>
          <div id="location-info-container" style="display: none;">
            <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
              <div class="text-sm text-green-700 font-medium mb-1">
                <i class="bi bi-check-circle mr-1"></i>Lokasi Terpilih:
              </div>
              <div class="text-sm text-green-600" id="coordinates-display">
                <i class="bi bi-pin-map mr-1"></i>Koordinat: -
              </div>
              <div class="text-sm text-green-600 mt-1" id="address-display">
                <i class="bi bi-house mr-1"></i>Alamat: -
              </div>
              <div class="text-sm text-green-600 mt-1" id="distance-display">
                <i class="bi bi-ruler mr-1"></i>Jarak: - km
              </div>
              <div class="text-sm text-green-600 mt-1" id="shipping-display">
                <i class="bi bi-truck mr-1"></i>Ongkos Kirim: Rp -
              </div>
            </div>
          </div>
        </div>
      @else
        <div class="bg-white rounded-xl border border-gray-100 p-4">
          <div class="text-center py-8 text-gray-500">
            <i class="bi bi-map text-4xl mb-3"></i>
            <div class="text-lg font-medium mb-2">Peta Lokasi Pengiriman</div>
            <div class="text-sm">Pilih provinsi, kabupaten, dan kecamatan terlebih dahulu</div>
          </div>
        </div>
      @endif
    </div>

    <!-- Section 5: Shipping Address -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-house text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Detail Alamat</h2>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4">
        <div>
          <label class="text-sm text-gray-600 mb-1.5 block">
            Detail Alamat <span class="text-red-500">*</span>
          </label>
          <textarea wire:model.live="shippingData.shipping_address"
                    class="w-full px-4 py-2 rounded-lg border @error('shippingData.shipping_address') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror"
                    rows="3"
                    placeholder="Nama jalan, nomor rumah (patokan), RT/RW, Desa/Kelurahan"
                    required></textarea>
          @error('shippingData.shipping_address')
            <span class="text-red-500 text-xs mt-1 block">{{$message}}</span>
          @enderror
        </div>
      </div>
    </div>

    <!-- Section 6: Additional Notes -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-pencil text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Catatan Tambahan</h2>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4">
        <textarea wire:model.live="shippingData.noted"
                  class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary"
                  rows="2"
                  placeholder="Catatan untuk kurir (opsional)"></textarea>
      </div>
    </div>

    <!-- Section 7: Event Schedule -->
    <div>
      <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-clock text-lg text-primary"></i>
        <h2 class="text-lg font-medium">Tanggal Acara</h2>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4 space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-sm text-gray-600 mb-1.5 block">
              Tanggal <span class="text-red-500">*</span>
            </label>
            <input type="date" wire:model.live="shippingData.delivery_date"
                 class="w-full border @error('shippingData.delivery_date') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror rounded-lg px-3 py-2 text-sm focus:outline-none"
                 required />
          </div>
          <div>
            <label class="text-sm text-gray-600 mb-1.5 block">
              Waktu <span class="text-red-500">*</span>
            </label>
            <input type="time" wire:model.live="shippingData.delivery_time"
                   class="w-full border @error('shippingData.delivery_time') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror rounded-lg px-3 py-2 text-sm focus:outline-none"
                   required />
          </div>
        </div>
        <div>
          <div class="flex items-center">
            <input wire:model.live="isCustomCatering" type="checkbox" id="customCatering" 
                   class="mr-2 h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" />
            <label for="customCatering" class="font-medium">Custom Pesanan</label>
          </div>
        </div>
        @if ($isCustomCatering)
          <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
            <label for="menu_description" class="text-sm text-gray-600 mb-1.5 block">
              Deskripsikan menu yang anda inginkan <span class="text-red-500">*</span>
            </label>
            <textarea id="menu_description" wire:model.live="customCatering.menu_description"
                      class="w-full px-4 py-2 rounded-lg border @error('customCatering.menu_description') border-red-300 focus:ring-red-500 focus:border-red-500 @else focus:ring-2 focus:ring-primary focus:border-primary @enderror"
                      rows="3"
                      placeholder="Jelaskan menu custom yang Anda inginkan secara detail..."
                      required></textarea>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Simple Bottom Button -->
   <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] bg-white border-t border-gray-100 p-4 z-50">
    <div class="flex justify-between items-start mb-4">
      <div>
        <p class="text-sm text-gray-600">Total Pembayaran:</p>
        <p class="text-lg font-semibold text-primary">Rp {{number_format($total)}}</p>
        <!-- UPDATED: Hanya tampilkan info ongkir jika semua lokasi sudah dipilih dan ongkir > 0 -->
        @if(!empty($selected_provinsi) && !empty($selected_kabupaten) && !empty($selected_kecamatan) && $shippingCost > 0)
          <p class="text-xs text-gray-500">Termasuk ongkir: Rp {{number_format($shippingCost)}}</p>
        @endif
      </div>
      <div class="text-right">
        <p class="text-xs text-gray-500">{{count($carts)}} Menu</p>
      </div>
    </div>

    <!-- Validation Summary -->
    @if ($errors->any())
      <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg">
        <div class="text-sm text-red-700">
          <i class="bi bi-exclamation-triangle mr-1"></i>
          Mohon lengkapi semua field yang wajib diisi (bertanda *)
        </div>
      </div>
    @endif

    <button wire:click="createOrder" 
            class="w-full h-12 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors flex items-center justify-center gap-2"
            wire:target="createOrder"
            wire:loading.attr="disabled">
      <span wire:loading.remove wire:target="createOrder">
        <i class="bi bi-bag-check"></i>
        Buat Pesanan
      </span>
      <span wire:loading wire:target="createOrder">
        <i class="bi bi-hourglass-split animate-spin"></i>
        Memproses...
      </span>
    </button>
  </div>
</div>


<script>
    // Global variables untuk data lokasi yang persistent
    window.locationData = {
        latitude: null,
        longitude: null,
        address: null,
        distance: null,
        shipping_cost: null,
        subtotal: 0
    };

    let map;
    let marker;
    let storeMarker;
    let isMapInitialized = false;
    
     const defaultLat = -6.8693;
    const defaultLon = 109.1402;
    
   const storeLocation = {
    lat: -6.8686,      // Koordinat Tegal yang benar (dari -6.8693)
    lng: 109.1129,     // Koordinat Tegal yang benar (dari 110.370529)
    name: "Bintang Rasa Catering Tegal"
};

    // Initialize subtotal from DOM
    function initializeSubtotal() {
        try {
            const subtotalElement = document.getElementById('subtotal-amount');
            if (subtotalElement) {
                const subtotalText = subtotalElement.textContent || 'Rp 0';
                const subtotal = parseInt(subtotalText.replace(/[^\d]/g, '')) || 0;
                window.locationData.subtotal = subtotal;
                console.log('Subtotal initialized:', subtotal);
            }
        } catch (error) {
            console.error('Error initializing subtotal:', error);
        }
    }

    // PERBAIKAN: Calculate distance PERSIS SAMA dengan PHP
    function calculateDistance(lat1, lon1, lat2, lon2) {
        // Konversi derajat ke radian
        const lat1Rad = lat1 * Math.PI / 180;
        const lon1Rad = lon1 * Math.PI / 180;
        const lat2Rad = lat2 * Math.PI / 180;
        const lon2Rad = lon2 * Math.PI / 180;

        // Haversine formula
        const dlat = lat2Rad - lat1Rad;
        const dlon = lon2Rad - lon1Rad;

        const a = Math.sin(dlat/2) * Math.sin(dlat/2) + 
                  Math.cos(lat1Rad) * Math.cos(lat2Rad) * 
                  Math.sin(dlon/2) * Math.sin(dlon/2);
                  
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        
        const earthRadius = 6371; // Earth radius in kilometers
        const distance = earthRadius * c;
        
        // Tambahkan faktor koreksi SAMA dengan PHP (30% lebih jauh)
        const adjustedDistance = distance * 1.3;
        
        console.log('Distance calculation details:', {
            straightLine: distance,
            adjusted: adjustedDistance,
            coordinates: { lat1, lon1, lat2, lon2 }
        });
        
        return adjustedDistance;
    }

    // PERBAIKAN: Calculate shipping cost SAMA PERSIS dengan PHP
    function calculateShippingCostByDistance(distance, subtotal) {
        const config = {
            rate_per_km: 2000,           // Rp 2.000 per km - SAMA dengan PHP
            minimum_cost: 5000,          // Ongkir minimal Rp 5.000 - SAMA dengan PHP
            free_shipping_threshold: 1000000  // Free shipping untuk belanja di atas Rp 1.000.000 - SAMA dengan PHP
        };
        
        // Cek free shipping
        if (subtotal >= config.free_shipping_threshold) {
            console.log('Free shipping applied', { subtotal, threshold: config.free_shipping_threshold });
            return 0;
        }
        
        // PENTING: Gunakan Math.ceil() SAMA dengan PHP ceil()
        const calculatedCost = Math.ceil(distance) * config.rate_per_km;
        const finalCost = Math.max(calculatedCost, config.minimum_cost);
        
        console.log('Shipping cost calculation:', {
            distance: distance,
            distance_ceil: Math.ceil(distance),
            rate_per_km: config.rate_per_km,
            calculated_cost: calculatedCost,
            minimum_cost: config.minimum_cost,
            final_cost: finalCost,
            subtotal: subtotal
        });
        
        return finalCost;
    }

    // Update all UI elements with current location data
    function updateLocationDisplay() {
        const data = window.locationData;
        
        // Update coordinates display
        const coordinatesEl = document.getElementById('coordinates-display');
        if (coordinatesEl && data.latitude && data.longitude) {
            coordinatesEl.innerHTML = `<i class="bi bi-pin-map mr-1"></i>Koordinat: ${data.latitude.toFixed(6)}, ${data.longitude.toFixed(6)}`;
        }
        
        // Update address display
        const addressEl = document.getElementById('address-display');
        if (addressEl) {
            addressEl.innerHTML = `<i class="bi bi-house mr-1"></i>Alamat: ${data.address || 'Alamat tidak diketahui'}`;
        }
        
        // Update distance display
        const distanceEl = document.getElementById('distance-display');
        if (distanceEl && data.distance) {
            distanceEl.innerHTML = `<i class="bi bi-ruler mr-1"></i>Jarak: ${data.distance.toFixed(1)} km`;
        }
        
        // Update shipping cost display
        const shippingEl = document.getElementById('shipping-display');
        if (shippingEl && data.shipping_cost !== null) {
            const isFree = data.shipping_cost === 0 && data.distance > 0;
            const shippingText = isFree ? 'GRATIS' : `Rp ${data.shipping_cost.toLocaleString('id-ID')}`;
            shippingEl.innerHTML = `<i class="bi bi-truck mr-1"></i>Ongkos Kirim: ${shippingText}`;
        }
        
        // Show location info container
        const containerEl = document.getElementById('location-info-container');
        if (containerEl && data.latitude && data.longitude) {
            containerEl.style.display = 'block';
        }
        
        // Update pricing section
        updatePricingDisplay();
    }

    // Update pricing display in order summary
    function updatePricingDisplay() {
        const data = window.locationData;
        
        // Show/hide shipping cost
        const loadingEl = document.getElementById('shipping-loading');
        const displayEl = document.getElementById('shipping-cost-display');
        
        if (data.shipping_cost !== null) {
            if (loadingEl) loadingEl.style.display = 'none';
            
            if (data.shipping_cost > 0) {
                if (displayEl) displayEl.style.display = 'flex';
                
                // Update shipping amount
                const shippingAmountEl = document.getElementById('shipping-amount');
                if (shippingAmountEl) {
                    shippingAmountEl.textContent = 'Rp ' + data.shipping_cost.toLocaleString('id-ID');
                }
            } else {
                // Free shipping case
                if (displayEl) {
                    displayEl.style.display = 'flex';
                    const shippingAmountEl = document.getElementById('shipping-amount');
                    if (shippingAmountEl) {
                        shippingAmountEl.textContent = 'GRATIS';
                        shippingAmountEl.className = 'font-medium text-green-600';
                    }
                }
            }
            
            // Update total
            const total = data.subtotal + data.shipping_cost;
            const totalAmountEl = document.getElementById('total-amount');
            const finalTotalEl = document.getElementById('final-total');
            
            if (totalAmountEl) {
                totalAmountEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
            if (finalTotalEl) {
                finalTotalEl.textContent = 'Total: Rp ' + total.toLocaleString('id-ID');
            }
        } else {
            if (loadingEl) loadingEl.style.display = 'none';
            if (displayEl) displayEl.style.display = 'none';
            
            // Show only subtotal
            const totalAmountEl = document.getElementById('total-amount');
            const finalTotalEl = document.getElementById('final-total');
            
            if (totalAmountEl) {
                totalAmountEl.textContent = 'Rp ' + data.subtotal.toLocaleString('id-ID');
            }
            if (finalTotalEl) {
                finalTotalEl.textContent = 'Total: Rp ' + data.subtotal.toLocaleString('id-ID');
            }
        }
    }

    // Show loading state
    function showLoadingState() {
        const loadingEl = document.getElementById('shipping-loading');
        const displayEl = document.getElementById('shipping-cost-display');
        if (loadingEl) loadingEl.style.display = 'flex';
        if (displayEl) displayEl.style.display = 'none';
    }

    // Save location data and dispatch to Livewire
    function saveLocationData(lat, lng, address, distance, shippingCost) {
        window.locationData.latitude = lat;
        window.locationData.longitude = lng;
        window.locationData.address = address;
        window.locationData.distance = distance;
        window.locationData.shipping_cost = shippingCost;
        
        // Update all displays
        updateLocationDisplay();
        
        // PERBAIKAN: Send ke Livewire dengan 5 parameter
        dispatchToLivewire(lat, lng, address, distance, shippingCost);
        
        console.log('Location data saved:', window.locationData);
    }

    // PERBAIKAN: Dispatch data to Livewire dengan parameter lengkap
    function dispatchToLivewire(lat, lng, address, distance, shippingCost) {
        console.log('Dispatching to Livewire:', { lat, lng, address, distance, shippingCost });
        
        try {
            // Method 1: Direct call dengan 5 parameter sesuai PHP method
            const component = Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'));
            if (component) {
                component.call('updateCoordinates', lat, lng, address, distance, shippingCost);
                console.log('✅ Livewire direct call successful');
                return;
            }
        } catch (error) {
            console.log('❌ Livewire direct call failed:', error);
        }

        try {
            // Method 2: Using Livewire.dispatch (for v3)
            if (window.Livewire && window.Livewire.dispatch) {
                window.Livewire.dispatch('coordinates-updated', {
                    latitude: lat,
                    longitude: lng,
                    address: address,
                    distance: distance,
                    shipping_cost: shippingCost
                });
                console.log('✅ Livewire dispatch successful');
                return;
            }
        } catch (error) {
            console.log('❌ Livewire dispatch failed:', error);
        }

        try {
            // Method 3: Browser event fallback
            const event = new CustomEvent('coordinates-updated', {
                detail: {
                    latitude: lat,
                    longitude: lng,
                    address: address,
                    distance: distance,
                    shipping_cost: shippingCost
                }
            });
            window.dispatchEvent(event);
            console.log('✅ Browser event dispatched');
        } catch (error) {
            console.log('❌ Browser event failed:', error);
        }
    }

    // Initialize map
    function initMap() {
        const mapElement = document.getElementById('map');
        if (!mapElement || mapElement.offsetParent === null) {
            console.log('Map element not ready');
            return;
        }
        
        if (isMapInitialized && map) {
            map.invalidateSize();
            return;
        }

        try {
            // Initialize map
            map = L.map('map', {
                center: [defaultLat, defaultLon],
                zoom: 13,
                zoomControl: true
            });

            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 18
            }).addTo(map);
            
            // Store marker
            storeMarker = L.marker([storeLocation.lat, storeLocation.lng], {
                icon: L.divIcon({
                    html: '<div style="background: #dc2626; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                    iconSize: [26, 26],
                    iconAnchor: [13, 13],
                    className: 'custom-store-icon'
                }),
                title: 'Lokasi Toko'
            }).addTo(map);
            
            storeMarker.bindPopup(`
                <div class="text-sm text-center font-medium">
                    <div class="text-red-600 mb-1">🏪 ${storeLocation.name}</div>
                    <div class="text-gray-600 text-xs">Lokasi Toko/Dapur</div>
                </div>
            `);
            
            // Delivery marker
            marker = L.marker([defaultLat, defaultLon], { 
                draggable: true,
                icon: L.divIcon({
                    html: '<div style="background: #2563eb; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3); cursor: move;"></div>',
                    iconSize: [26, 26],
                    iconAnchor: [13, 13],
                    className: 'custom-delivery-icon'
                }),
                title: 'Drag untuk memindahkan lokasi pengiriman'
            }).addTo(map);
            
            marker.bindPopup(`
                <div class="text-sm text-center">
                    <div class="font-medium text-blue-600 mb-1">📍 Lokasi Pengiriman</div>
                    <div class="text-xs text-gray-600">
                        Drag marker ini atau klik di peta<br>
                        untuk menentukan lokasi pengiriman
                    </div>
                </div>
            `).openPopup();

            // Map event listeners
            map.on('click', function(e) {
                updateMarkerPosition(e.latlng.lat, e.latlng.lng);
            });
            
            // Marker drag events
            marker.on('dragstart', function() {
                marker.closePopup();
                showLoadingState();
            });
            
            marker.on('dragend', function(e) {
                const position = e.target.getLatLng();
                updateMarkerPosition(position.lat, position.lng);
            });
            
            isMapInitialized = true;
            console.log('Map initialized successfully');
            
            // Force map size calculation
            setTimeout(() => {
                if (map) {
                    map.invalidateSize();
                    restoreLocationFromData();
                }
            }, 100);
            
        } catch (error) {
            console.error('Error initializing map:', error);
        }
    }

    // Restore location from saved data
    function restoreLocationFromData() {
        const data = window.locationData;
        if (data.latitude && data.longitude && marker && map) {
            marker.setLatLng([data.latitude, data.longitude]);
            map.setView([data.latitude, data.longitude], 15);
            
            const isFree = data.shipping_cost === 0 && data.distance > 0;
            const shippingText = isFree ? 'GRATIS' : `Rp ${data.shipping_cost.toLocaleString('id-ID')}`;
            
            marker.setPopupContent(`
                <div class="text-sm">
                    <div class="font-medium text-green-600 mb-1">✅ Lokasi Tersimpan</div>
                    <div class="text-xs mb-2 text-gray-700">${data.address || 'Alamat tidak diketahui'}</div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-600">Jarak: ${data.distance ? data.distance.toFixed(1) : '0'} km</span>
                        <span class="text-green-600 font-medium">${shippingText}</span>
                    </div>
                </div>
            `).openPopup();
            
            updateLocationDisplay();
        }
    }

    // PERBAIKAN: Update marker position dengan koordinat toko yang benar
    function updateMarkerPosition(lat, lng) {
        if (!marker) return;
        
        marker.setLatLng([lat, lng]);
        showLoadingState();
        
        marker.setPopupContent(`
            <div class="text-sm text-center">
                <div class="animate-pulse text-blue-600">⏳ Menghitung...</div>
                <div class="text-xs text-gray-600">
                    Mendapatkan alamat dan<br>
                    menghitung ongkos kirim...
                </div>
            </div>
        `).openPopup();
        
        // PERBAIKAN: Pastikan koordinat toko sesuai dengan PHP
        const storeLat = storeLocation.lat;   // -6.8693
        const storeLng = storeLocation.lng;   // 110.370529 - HARUS SAMA dengan PHP
        
        // Calculate distance dan shipping cost
        const distance = calculateDistance(storeLat, storeLng, lat, lng);
        const shippingCost = calculateShippingCostByDistance(distance, window.locationData.subtotal);
        
        console.log('Calculation results:', {
            storeCoordsUsed: { lat: storeLat, lng: storeLng },
            userCoords: { lat, lng },
            distance: distance,
            subtotal: window.locationData.subtotal,
            shippingCost: shippingCost
        });
        
        // Get address from coordinates with timeout
        const timeoutPromise = new Promise((_, reject) => 
            setTimeout(() => reject(new Error('Timeout')), 8000)
        );
        
        const fetchPromise = fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=id`, {
            headers: {
                'User-Agent': 'DeliveryApp/1.0'
            }
        }).then(response => response.json());
        
        Promise.race([fetchPromise, timeoutPromise])
            .then(data => {
                const address = data.display_name || 'Alamat tidak diketahui';
                
                const isFree = shippingCost === 0;
                const shippingText = isFree ? 'GRATIS' : `Rp ${shippingCost.toLocaleString('id-ID')}`;
                const shippingColor = isFree ? 'text-green-600' : 'text-blue-600';
                
                marker.setPopupContent(`
                    <div class="text-sm">
                        <div class="font-medium text-green-600 mb-1">✅ Lokasi Pengiriman</div>
                        <div class="text-xs mb-2 text-gray-700">${address}</div>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-600">Jarak: ${distance.toFixed(1)} km</span>
                            <span class="font-medium ${shippingColor}">${shippingText}</span>
                        </div>
                    </div>
                `).openPopup();
                
                // Save location data
                saveLocationData(lat, lng, address, distance, shippingCost);
            })
            .catch(error => {
                console.log('Address fetch failed:', error);
                const fallbackAddress = 'Koordinat: ' + lat.toFixed(6) + ', ' + lng.toFixed(6);
                
                const isFree = shippingCost === 0;
                const shippingText = isFree ? 'GRATIS' : `Rp ${shippingCost.toLocaleString('id-ID')}`;
                const shippingColor = isFree ? 'text-green-600' : 'text-blue-600';
                
                marker.setPopupContent(`
                    <div class="text-sm">
                        <div class="font-medium text-green-600 mb-1">✅ Lokasi Pengiriman</div>
                        <div class="text-xs mb-2 text-gray-700">${fallbackAddress}</div>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-600">Jarak: ${distance.toFixed(1)} km</span>
                            <span class="font-medium ${shippingColor}">${shippingText}</span>
                        </div>
                    </div>
                `).openPopup();
                
                // Save location data even if address fetch fails
                saveLocationData(lat, lng, fallbackAddress, distance, shippingCost);
            });
    }

    // Get current location using GPS
    function getCurrentLocation() {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung geolocation.');
            return;
        }
        
        showLoadingState();
        
        if (marker) {
            marker.setPopupContent(`
                <div class="text-sm text-center">
                    <div class="animate-pulse text-blue-600">🌍 Mencari lokasi...</div>
                    <div class="text-xs text-gray-600">Menggunakan GPS...</div>
                </div>
            `).openPopup();
        }
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                if (map && marker) {
                    map.setView([lat, lng], 16);
                    updateMarkerPosition(lat, lng);
                }
            }, 
            function(error) {
                let errorMsg = 'Tidak dapat mengakses lokasi Anda. Silakan pilih lokasi secara manual pada peta.';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg = 'Akses lokasi ditolak. Aktifkan GPS dan izinkan akses lokasi.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg = 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMsg = 'Timeout mendapatkan lokasi.';
                        break;
                }
                alert(errorMsg);
                
                if (marker) {
                    marker.setPopupContent(`
                        <div class="text-sm text-center">
                            <div class="font-medium text-amber-600 mb-1">📍 Pilih Lokasi Manual</div>
                            <div class="text-xs text-gray-600">
                                Drag marker ini atau klik di peta<br>
                                untuk menentukan lokasi
                            </div>
                        </div>
                    `).openPopup();
                }
                
                const loadingEl = document.getElementById('shipping-loading');
                if (loadingEl) loadingEl.style.display = 'none';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
    }

    // Refresh map
    function refreshMap() {
        if (map) {
            map.invalidateSize();
            setTimeout(() => {
                map.setView([defaultLat, defaultLon], 13);
                if (marker) {
                    marker.setLatLng([defaultLat, defaultLon]);
                    marker.setPopupContent(`
                        <div class="text-sm text-center">
                            <div class="font-medium text-blue-600 mb-1">📍 Lokasi Pengiriman</div>
                            <div class="text-xs text-gray-600">
                                Drag marker ini atau klik di peta<br>
                                untuk menentukan lokasi pengiriman
                            </div>
                        </div>
                    `).openPopup();
                }
                
                // Reset location data but preserve subtotal
                const currentSubtotal = window.locationData.subtotal;
                window.locationData = {
                    latitude: null,
                    longitude: null,
                    address: null,
                    distance: null,
                    shipping_cost: null,
                    subtotal: currentSubtotal
                };
                
                // Hide location info and reset pricing
                const containerEl = document.getElementById('location-info-container');
                if (containerEl) containerEl.style.display = 'none';
                
                updatePricingDisplay();
            }, 100);
        } else {
            initMap();
        }
    }

    // Event listeners for Livewire
    document.addEventListener('livewire:initialized', function () {
        console.log('✅ Livewire initialized');
        initializeSubtotal();
        
        setTimeout(() => {
            const mapElement = document.getElementById('map');
            if (mapElement && mapElement.offsetParent !== null) {
                initMap();
            }
        }, 500);
    });

    // Fallback for older Livewire versions
    document.addEventListener('livewire:load', function () {
        console.log('✅ Livewire v2 loaded');
        initializeSubtotal();
        
        setTimeout(() => {
            const mapElement = document.getElementById('map');
            if (mapElement && mapElement.offsetParent !== null) {
                initMap();
            }
        }, 500);
    });

    // DOM ready fallback
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ DOM Content Loaded');
        initializeSubtotal();
        
        setTimeout(() => {
            const mapElement = document.getElementById('map');
            if (mapElement && mapElement.offsetParent !== null) {
                initMap();
            }
        }, 1000);
    });

    // Mutation observer untuk detect visibility changes
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList' || mutation.type === 'attributes') {
                    const mapElement = document.getElementById('map');
                    if (mapElement && mapElement.offsetParent !== null && !isMapInitialized) {
                        setTimeout(() => initMap(), 500);
                    }
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'class']
        });
    }

    // Global debugging functions
    window.debugLocation = function() {
        console.log('🔍 Location data:', window.locationData);
        console.log('🔍 Map initialized:', isMapInitialized);
        console.log('🔍 Map object:', map);
        console.log('🔍 Marker object:', marker);
        console.log('🔍 Store coordinates:', storeLocation);
    };

    window.forceInitMap = function() {
        isMapInitialized = false;
        initMap();
    };
</script>