@component('mail::message')
# Hai, {{ $registration->name ?? 'Sahabat Palembang Good Guide' }} 👋

Terima kasih sudah melakukan pendaftaran di **Palembang Good Guide**!
Berikut detail pesanan kamu 👇

---

### 🧾 Detail Pemesanan

| **Keterangan** | **Detail** |
|:---------------|:-----------|
| Nomor Order | {{ $registration->order_number }} |
| Nama Pemesan | {{ $registration->name }} |
| Program Wisata | {{ $registration->schedule->program->name ?? '-' }} |
| Tanggal | {{ \Carbon\Carbon::parse($registration->schedule->date)->translatedFormat('d F Y') }} |
| Waktu | {{ \Carbon\Carbon::parse($registration->schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($registration->schedule->end_time)->format('H:i') }} WIB |
| Status | {{ ucfirst($registration->status) }} |

---

@if(!empty($registration->phone))
> 💬 Kamu juga bisa menghubungi admin lewat WhatsApp di nomor **{{ $registration->phone }}** jika butuh bantuan.
@endif

@component('mail::button', ['url' => url('/')])
🌐 Kunjungi Palembang Good Guide
@endcomponent

---

### 💡 Tentang Kami
**Palembang Good Guide** adalah platform yang membantu wisatawan menjelajahi keindahan Palembang dengan pengalaman lokal terbaik.
Terima kasih telah menjadi bagian dari perjalanan ini 💚

Salam hangat,
**Tim Palembang Good Guide**

@slot('subcopy')
Jika kamu tidak merasa melakukan pendaftaran ini, abaikan saja email ini.
@endslot
@endcomponent
