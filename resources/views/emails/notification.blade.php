@component('mail::message')
# Hai, {{ $user->name ?? 'Sahabat Palembang Good Guide' }} 👋

{{ $message }}

@if(isset($user->phone))
> 💬 Kamu juga bisa menghubungi admin lewat WhatsApp jika butuh bantuan.
@endif

@component('mail::button', ['url' => url('/')])
🌐 Kunjungi Palembang Good Guide
@endcomponent

### 💡 Tentang Kami
Palembang Good Guide adalah platform yang membantu wisatawan menjelajahi keindahan Palembang dengan pengalaman lokal terbaik.
Terima kasih telah menjadi bagian dari perjalanan ini!

Terima kasih sudah menjadi bagian dari kami 💚
Salam hangat,
**Tim Palembang Good Guide**

@slot('subcopy')
Jika kamu tidak merasa melakukan tindakan ini, abaikan saja email ini.
@endslot
@endcomponent
