# Drainusantara (PT Jawa Jaya Rooter) - Dokumentasi Lengkap Layanan & Teknis

> Drainusantara adalah penyedia jasa spesialis pelancaran saluran pipa pembuangan tersumbat, kuras grease trap komersial, high-pressure hydro-jetting, dan inspeksi kamera CCTV pipa IP68 tanpa bongkar keramik di Indonesia di bawah badan hukum resmi PT Jawa Jaya Rooter.

## Identitas Perusahaan & Legalitas
- **Nama Brand:** Drainusantara (`https://drainusantara.id`)
- **Badan Hukum Induk:** PT Jawa Jaya Rooter (`https://jawajayagroup.co.id/`)
- **Legalitas Korporat:** NIB OSS Kementerian Investasi/BKPM, NPWP & SPPKP resmi Ditjen Pajak, mendukung SPK, BAPP, PO korporat, dan penerbitan e-Faktur Pajak PPN 11%.
- **Markas Pusat:** Jl. Manunggal XVII No. 104, RT.5/RW.11, Lubang Buaya, Kec. Cipayung, Kota Jakarta Timur 13810, DKI Jakarta, Indonesia.
- **Hotline Telepon 24 Jam:** 0856-0900-9009 (`+6285609009009`)
- **Reservasi WhatsApp (24/7):** https://wa.me/{{ $whatsappNumber }}
- **Email Resmi:** drainusantara@gmail.com
- **Kebijakan Pembayaran:** No Cure No Pay (saluran tidak berhasil lancar sesuai uji alir, 100% bebas biaya jasa).
- **Garansi Purna Jual:** Garansi tertulis 30 hari kalender dengan nota fisik/invoice digital; kunjungan ulang gratis apabila saluran kembali mampet di titik yang sama dalam masa garansi.

@php
    $showPublicPricing = \App\Models\SiteSetting::showPublicPricing();
    $serviceMatrix = [
        ['Residensial', 'Wastafel & Bak Cuci Piring Dapur Mampet', 'Rp 400.000 - Rp 550.000', 'Secepatnya (sesuai kondisi)', 'Mesin Spiral Baja Rotary Ridgid 16mm (tanpa bongkar sifon)'],
        ['Residensial', 'Floor Drain & Saluran Kamar Mandi Mampet', 'Rp 400.000 - Rp 550.000', 'Secepatnya (sesuai kondisi)', 'Spiral Baja Fleksibel & Ekstraktor Rambut/Kerak Sabun'],
        ['Residensial', 'Kloset & WC Duduk/Jongkok Mampet (Bukan Sedot WC)', 'Rp 450.000 - Rp 650.000', 'Secepatnya (sesuai kondisi)', 'Rooter Heavy Duty Torsi Meliuk (tanpa lepas kloset)'],
        ['Residensial', 'Talang Air Rooftop & Bak Kontrol Utama Mampet', 'Rp 450.000 - Rp 750.000', 'Secepatnya (sesuai kondisi)', 'Spiral Baja Heavy Duty Jangkauan s/d 30 Meter'],
        ['Komersial B2B', 'Kuras Grease Trap & Lemak Dapur Restoran/Kafe', 'Mulai Rp 650.000 - Rp 1.500.000', 'Secepatnya / opsi after-hours', 'Ekstraksi Lemak & Rotary Degreaser (opsi jadwal after-hours)'],
        ['Komersial B2B', 'High-Pressure Hydro-Jetting Pipa Utama (100-200 Bar)', 'Mulai Rp 850.000 - Rp 2.500.000', 'Secepatnya / opsi after-hours', 'Mesin Water Jetter Tekanan Tinggi Pembilas Kerak Lemak'],
        ['Residensial & B2B', 'Inspeksi Kamera CCTV Endoskopi Pipa IP68 (s/d 30m)', 'Rp 400.000 - Rp 750.000', 'Secepatnya (sesuai kondisi)', 'Kamera Pipa Tahan Air IP68 HD + Dokumentasi Video Real-Time'],
        ['Komersial B2B', 'Kontrak Preventive Maintenance Berkala (Resto/Hotel/Gedung)', 'Penawaran Khusus (SPK + e-Faktur PPN 11%)', 'Terjadwal', 'Audit berkala, rooter, hydro-jetting & laporan teknis BAPP (SPK + e-Faktur PPN 11%)'],
    ];
@endphp
## {!! $showPublicPricing ? 'Matriks Rentang Estimasi Biaya Layanan (Transparan)' : 'Matriks Layanan, Metode & Penanganan' !!}

| Segmen | Jenis Layanan & Titik Masalah |@if($showPublicPricing) Rentang Estimasi Biaya |@endif Penanganan | Metode & Alat Utama |
| :--- | :--- |@if($showPublicPricing) :--- |@endif :--- | :--- |
@foreach($serviceMatrix as [$segment, $serviceName, $priceRange, $duration, $method])
| {!! $segment !!} | {!! $serviceName !!} |@if($showPublicPricing) {!! $priceRange !!} |@endif {!! $duration !!} | {!! $method !!} |
@endforeach

*Catatan Biaya: Estimasi biaya dikonfirmasi transparan via WhatsApp sebelum pengerjaan berdasarkan tingkat keparahan sumbatan, panjang jalur pipa, dan akses titik kerja. Bebas biaya jasa jika saluran gagal lancar (No Cure No Pay).*

## Katalog Layanan Kanonik
@forelse($services as $service)
- [{!! $service->name !!}]({{ route('services.show', ['slug' => $service->canonical_slug ?? $service->slug]) }}): {!! $service->short_description ?: 'Pelancaran saluran pipa mampet tanpa bongkar keramik bergaransi 30 hari.' !!}@if($showPublicPricing) (Mulai Rp {{ number_format((int) ($service->price_starting_from ?: 400000), 0, ',', '.') }})@endif
@empty
- [Jasa Wastafel & Cuci Piring Mampet]({{ route('services.show', ['slug' => 'jasa-wastafel-dan-cucian-piring-mampet']) }}): Ekstraksi kerak lemak jenuh (fatberg) dan sisa makanan di leher angsa sifon tanpa bongkar meja dapur.
- [Jasa WC & Kloset Mampet]({{ route('services.show', ['slug' => 'jasa-wc-dan-kloset-mampet']) }}): Penanganan kloset duduk/jongkok tersumbat tisu atau benda padat tanpa melepas dudukan kloset.
- [Jasa Kamar Mandi & Floor Drain Mampet]({{ route('services.show', ['slug' => 'jasa-kamar-mandi-dan-floor-drain-mampet']) }}): Pembersihan gumpalan rambut dan kerak sabun penyumbat aliran kamar mandi.
- [Jasa Hydro-Jetting & Rooter Pipa]({{ route('services.show', ['slug' => 'jasa-hydro-jetting-dan-rooter-pipa']) }}): Kuras grease trap restoran dan pembilasan kerak minyak pipa komersial bertekanan 100-200 bar.
- [Jasa Inspeksi Kamera CCTV Pipa]({{ route('services.show', ['slug' => 'jasa-inspeksi-kamera-cctv-pipa']) }}): Diagnostik visual kamera endoskopi IP68 hingga 30 meter untuk deteksi retak, patahan, atau akar.
- [Jasa Talang Air & Saluran Utama Mampet]({{ route('services.show', ['slug' => 'jasa-talang-air-dan-saluran-utama-mampet']) }}): Pelancaran pipa talang atap dan bak kontrol tersumbat lumpur, daun, atau pasir dak semen.
@endforelse

## Armada Peralatan Mekanis (100% Tanpa Soda Api)
@forelse($equipments as $eq)
- [{!! $eq->name !!}]({{ $eq->slug ? route('equipment.show', ['slug' => $eq->slug]) : route('about.equipment') }}): {!! $eq->short_description ?: 'Peralatan mekanis drainase modern non-destruktif.' !!}
@empty
- [Mesin Spiral Rotary Ridgid K-50 / K-60]({{ route('about.equipment') }}): Kabel baja lentur 16mm-22mm hingga 30 meter untuk melibas kerak dan sumbatan di belokan pipa PVC.
- [Unit High-Pressure Hydro-Jetting 100-200 Bar]({{ route('about.equipment') }}): Semprotan air bertekanan tinggi untuk membilas bersih kerak minyak dan lemak dapur komersial.
- [Kamera Inspeksi CCTV Pipa IP68]({{ route('about.equipment') }}): Kamera endoskopi tahan air dengan layar monitor real-time untuk diagnosa akurat titik sumbatan.
@endforelse

## Wilayah Jangkauan Resmi ({{ count($provinces) }} Provinsi)
@foreach($provinces as $prov)
### {{ $prov['name'] }} ([Halaman Provinsi]({{ route('area.province', ['province' => $prov['slug']]) }}))
@foreach($prov['cities'] as $city)
- [{{ $city['name'] }}]({{ route('area.city', ['city' => $city['slug']]) }}): {{ count($city['districts'] ?? []) }} titik kecamatan/kawasan siaga.
@endforeach
@endforeach

## Ringkasan Tanya Jawab Teknis (FAQ)
@forelse($faqs as $faq)
- **{{ $faq->question }}** {{ strip_tags((string) $faq->answer) }}
@empty
- **Apakah pengerjaan Drainusantara membongkar lantai keramik?** Tidak. Seluruh metode menggunakan mesin spiral baja rotary dan hydro-jetting mekanis 100% tanpa bongkar keramik atau dinding.
- **Apakah menggunakan soda api atau bahan kimia keras?** Tidak. Soda api (NaOH) menghasilkan reaksi panas eksotermik yang dapat melunakkan dan merusak sambungan lem pipa PVC.
- **Apakah ada garansi jika saluran mampet lagi?** Ya, tersedia garansi resmi tertulis selama 30 hari kalender untuk titik pengerjaan yang sama dengan kunjungan ulang gratis.
- **Bagaimana jika saluran tidak berhasil lancar?** Kami menerapkan komitmen No Cure No Pay: apabila saluran gagal lancar sesuai uji alir, pelanggan dibebaskan dari biaya jasa.
- **Apakah melayani kontrak B2B restoran, hotel, dan gedung?** Ya, PT Jawa Jaya Rooter menyediakan layanan terjadwal after-hours lengkap dengan SPK, BAPP, NPWP/SPPKP, dan e-Faktur PPN 11%.
@endforelse

## Tautan Penting Lainnya
- [Ringkasan Ringkas LLM (llms.txt)]({{ route('llms') }})
- [AI Catalog JSON (ARD v1.0)]({{ route('ai-catalog.well-known') }})
- [Profil Perusahaan & Tim Ahli]({{ route('about.profile') }})
- [Struktur Holding PT Jawa Jaya Rooter]({{ route('about.holding') }})
- [Ketentuan Garansi 30 Hari]({{ route('about.warranty') }})
- [Portofolio Klien & Dokumentasi Before/After]({{ route('gallery') }})
- [Basis Pengetahuan & Edukasi Sanitasi]({{ route('articles.index') }})
