import Alpine from 'alpinejs';
import 'trix';
import 'trix/dist/trix.css';

// Unggahan berkas lewat editor dinonaktifkan; gambar sampul diunggah lewat field terpisah.
document.addEventListener('trix-file-accept', (event) => event.preventDefault());

window.Alpine = Alpine;
Alpine.start();
