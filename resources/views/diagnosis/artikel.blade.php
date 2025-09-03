@extends('layouts.app')
@section('title', 'Artikel')
@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Artikel Kesehatan Terkini</h1>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Temukan informasi kesehatan terpercaya untuk meningkatkan
                    kualitas hidup Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <!-- Article 1 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Buka Puasa"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Ini Alasan Buka Puasa Dianjurkan Tidak Langsung Makan Berat"
                            data-content="<strong>Puasa</strong><br><br>Ketika waktu berbuka puasa, masih ada yang melakukan kesalahan dalam cara mengonsumsi makanan. Langsung makan berat setelah seharian berpuasa dapat menyebabkan gangguan pencernaan. Dianjurkan untuk berbuka dengan yang manis dan ringan terlebih dahulu seperti kurma atau minuman hangat, kemudian shalat maghrib sebelum menyantap makanan berat.<br><br><strong>Tips Berbuka Sehat:</strong><br>- Mulailah dengan 3 butir kurma dan air putih<br>- Konsumsi sup hangat atau buah-buahan<br>- Beri jeda 15-20 menit sebelum makan besar<br>- Hindari makanan berlemak tinggi dan gorengan">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Nutrition</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Ini Alasan Buka Puasa Dianjurkan
                                Tidak Langsung Makan Berat</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Ketika waktu berbuka puasa, masih ada yang
                                melakukan kesalahan dalam cara...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 2 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Asam Urat"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Ini Makanan Penurun Asam Urat yang Bisa Dikonsumsi"
                            data-content="<strong>Penyakit Asam Urat</strong><br><br><strong>Makanan Sehat</strong><br><br>Ada beberapa jenis makanan yang bisa membantu mengontrol kadar asam urat dalam tubuh:<br><br><strong>Makanan yang Dianjurkan:</strong><br>- Buah ceri (anti-inflamasi alami)<br>- Sayuran hijau (kecuali bayam dan asparagus)<br>- Produk susu rendah lemak<br>- Air putih minimal 2 liter/hari<br>- Whole grains (gandum utuh)<br><br><strong>Yang Harus Dihindari:</strong><br>- Jeroan (hati, otak, ginjal)<br>- Seafood (kerang, udang, sarden)<br>- Daging merah berlebihan<br>- Alkohol dan minuman manis">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Diet</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Ini Makanan Penurun Asam Urat yang
                                Bisa Dikonsumsi</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Ada beberapa jenis makanan yang bisa membantu
                                kamu untuk mengontrol kadar...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 3 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Batuk Berdarah"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Apakah Batuk Berdarah Berbahaya? Ini Langkah Pengobatannya"
                            data-content="<strong>Batuk Darah (Hemoptisis)</strong><br><br>Pengobatan batuk berdarah bergantung pada penyebab utamanya:<br><br><strong>Penyebab Umum:</strong><br>- Infeksi saluran pernapasan (bronkitis, pneumonia)<br>- Tuberkulosis (TBC)<br>- Kanker paru-paru<br>- Bronkiektasis<br>- Emboli paru<br><br><strong>Penanganan:</strong><br>- Antibiotik untuk infeksi bakteri<br>- Terapi anti-TBC minimal 6 bulan<br>- Kemoterapi/radiasi untuk kanker<br>- Operasi jika diperlukan<br><br><strong>Peringatan:</strong> Segera ke dokter jika:<br>- Mengeluarkan darah >5 sendok makan<br>- Disertai sesak napas<br>- Demam tinggi >3 hari<br>- Berat badan turun drastis">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Emergency</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Apakah Batuk Berdarah Berbahaya?
                                Ini Langkah Pengobatannya</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Pengobatan batuk berdarah bergantung pada
                                penyebab utamanya.</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 4 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Diabetes"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Cara Mengontrol Gula Darah untuk Penderita Diabetes"
                            data-content="<strong>Diabetes Mellitus</strong><br><br><strong>Manajemen Diabetes:</strong><br><br>1. <strong>Pola Makan:</strong><br>- Batasi karbohidrat sederhana<br>- Perbanyak serat (sayur, buah rendah gula)<br>- Makan teratur 3x utama + 2x snack<br><br>2. <strong>Aktivitas Fisik:</strong><br>- Olahraga 150 menit/minggu<br>- Kombinasi aerobik & resistance training<br><br>3. <strong>Monitoring:</strong><br>- Cek gula darah rutin<br>- Pantau HbA1c setiap 3 bulan<br>- Periksa kaki setiap hari<br><br>4. <strong>Pengobatan:</strong><br>- Metformin (first line)<br>- Insulin jika diperlukan<br>- SGLT2 inhibitor untuk yang obesitas">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Chronic</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Cara Mengontrol Gula Darah untuk
                                Penderita Diabetes</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Tips mengelola diabetes tipe 2 melalui pola
                                hidup sehat dan pengobatan...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 5 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Hipertensi"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Tekanan Darah Tinggi: Gejala dan Cara Mengatasinya"
                            data-content="<strong>Hipertensi (Tekanan Darah Tinggi)</strong><br><br><strong>Klasifikasi:</strong><br>- Normal: <120/<80 mmHg<br>- Pre-hipertensi: 120-139/80-89 mmHg<br>- Stadium 1: 140-159/90-99 mmHg<br>- Stadium 2: ≥160/100 mmHg<br><br><strong>Gejala:</strong><br>- Sering tidak bergejala<br>- Sakit kepala pagi hari<br>- Mimisan<br>- Pandangan kabur<br>- Telinga berdenging<br><br><strong>Penanganan:</strong><br>1. <strong>Non-Farmakologis:</strong><br>- Diet rendah garam (<5g/hari)<br>- Olahraga teratur<br>- Turunkan berat badan jika obesitas<br>- Kelola stres<br><br>2. <strong>Obat-obatan:</strong><br>- ACE inhibitor<br>- ARB<br>- Calcium channel blocker<br>- Diuretik">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-orange-100 text-orange-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Heart</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Tekanan Darah Tinggi: Gejala dan
                                Cara Mengatasinya</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Kenali tanda-tanda hipertensi dan strategi
                                untuk mengontrol tekanan darah...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 6 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Kolesterol"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Makanan Penurun Kolesterol Jahat (LDL)"
                            data-content="<strong>Kolesterol Tinggi</strong><br><br><strong>Makanan Penurun LDL:</strong><br><br>1. <strong>Oatmeal & Gandum Utuh:</strong><br>- Mengandung beta-glucan yang mengikat kolesterol<br>- Konsumsi 70g/hari bisa turunkan LDL 5-10%<br><br>2. <strong>Ikan Berlemak:</strong><br>- Salmon, makarel, sarden<br>- Kaya omega-3 (turunkam trigliserida)<br><br>3. <strong>Kacang-kacangan:</strong><br>- Almond, walnut, kenari<br>- Mengandung sterol tumbuhan<br><br>4. <strong>Minyak Zaitun:</strong><br>- Extra virgin olive oil<br>- Tinggi asam lemak tak jenuh tunggal<br><br>5. <strong>Buah-buahan:</strong><br>- Alpukat<br>- Apel (kaya pektin)<br>- Anggur merah (resveratrol)">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-teal-100 text-teal-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Nutrition</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Makanan Penurun Kolesterol Jahat
                                (LDL)</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Pilihan makanan sehat yang dapat membantu
                                menurunkan kadar kolesterol LDL...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 7 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551601651-bc60f254d532?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Asma"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Penanganan Tepat Saat Serangan Asma"
                            data-content="<strong>Asma Bronkial</strong><br><br><strong>Penanganan Serangan Asma:</strong><br><br>1. <strong>Langkah Pertama:</strong><br>- Gunakan inhaler reliever (salbutamol)<br>- Duduk tegak, jangan berbaring<br>- Tetap tenang, tarik napas perlahan<br><br>2. <strong>Jika Tidak Membaik:</strong><br>- Ulangi inhaler setiap 15-20 menit<br>- Gunakan spacer jika tersedia<br><br>3. <strong>Darurat Medis (Segera ke UGD):</strong><br>- Bibir/kuku membiru<br>- Sulit bicara/bicara terputus-putus<br>- Lubang hidung melebar saat bernapas<br>- Tidak respon dengan inhaler<br><br><strong>Pencegahan:</strong><br>- Hindari pemicu (debu, asap, udara dingin)<br>- Gunakan controller medication rutin<br>- Vaksinasi influenza tahunan">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Respiratory</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Penanganan Tepat Saat Serangan
                                Asma</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Apa yang harus dilakukan ketika mengalami
                                serangan asma dan kapan perlu...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 8 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Maag"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Cara Mencegah Maag Kambuh"
                            data-content="<strong>Gastritis/Dispepsia</strong><br><br><strong>Pencegahan Maag Kambuh:</strong><br><br>1. <strong>Pola Makan:</strong><br>- Makan porsi kecil tapi sering (5-6x/hari)<br>- Kunyah makanan perlahan<br>- Hindari makan 2-3 jam sebelum tidur<br><br>2. <strong>Hindari Pemicu:</strong><br>- Makanan pedas/asam/berminyak<br>- Kopi, teh kental, soda<br>- Rokok dan alkohol<br>- Obat NSAID (ibuprofen, aspirin)<br><br>3. <strong>Kelola Stres:</strong><br>- Teknik relaksasi (nafas dalam, meditasi)<br>- Tidur cukup 7-8 jam/hari<br>- Olahraga teratur<br><br>4. <strong>Pengobatan:</strong><br>- Antasida untuk gejala ringan<br>- PPI (omeprazole) untuk kasus berat<br>- Antibiotik jika ada infeksi H.pylori">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Digestive</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Cara Mencegah Maag Kambuh</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Strategi efektif untuk mengatasi dan
                                mencegah kekambuhan sakit maag...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 9 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Jantung"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Gejala Awal Penyakit Jantung yang Sering Diabaikan"
                            data-content="<strong>Penyakit Jantung Koroner</strong><br><br><strong>Gejala Awal:</strong><br><br>1. <strong>Nyeri Dada (Angina):</strong><br>- Rasa tertekan/terbakar di dada<br>- Bisa menjalar ke lengan kiri, leher, rahang<br>- Biasanya muncul saat aktivitas fisik<br><br>2. <strong>Sesak Napas:</strong><br>- Sulit bernapas saat beraktivitas<br>- Bangun tidur karena sesak (PND)<br><br>3. <strong>Gejala Lain:</strong><br>- Cepat lelah tanpa sebab jelas<br>- Keringat dingin berlebihan<br>- Palpitasi (jantung berdebar-debar)<br>- Pembengkakan kaki<br><br><strong>Faktor Risiko:</strong><br>- Hipertensi<br>- Diabetes<br>- Kolesterol tinggi<br>- Merokok<br>- Obesitas<br>- Riwayat keluarga">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-rose-100 text-rose-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Cardiac</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Gejala Awal Penyakit Jantung yang
                                Sering Diabaikan</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Kenali tanda-tanda awal penyakit jantung
                                yang sering tidak disadari...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 10 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Tidur"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Cara Mengatasi Insomnia Tanpa Obat"
                            data-content="<strong>Gangguan Tidur (Insomnia)</strong><br><br><strong>Terapi Non-Farmakologis:</strong><br><br>1. <strong>Sleep Hygiene:</strong><br>- Jadwal tidur teratur<br>- Kamar gelap, sejuk, dan tenang<br>- Hindari gadget 1 jam sebelum tidur<br><br>2. <strong>Relaksasi:</strong><br>- Teknik pernapasan 4-7-8<br>- Meditasi atau doa sebelum tidur<br>- Mandi air hangat 1-2 jam sebelum tidur<br><br>3. <strong>Pola Hidup:</strong><br>- Batasi kafein setelah jam 2 siang<br>- Olahraga teratur (tidak sebelum tidur)<br>- Hindari tidur siang >30 menit<br><br>4. <strong>Terapi Kognitif:</strong><br>- Jangan berbaring di kasur jika tidak mengantuk<br>- Catat kekhawatiran di buku harian<br>- Visualisasi tempat yang menenangkan">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-violet-100 text-violet-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Sleep</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Cara Mengatasi Insomnia Tanpa
                                Obat</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Teknik alami untuk memperbaiki kualitas
                                tidur tanpa menggunakan obat-obatan...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 11 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Osteoporosis"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Makanan untuk Mencegah Osteoporosis"
                            data-content="<strong>Osteoporosis</strong><br><br><strong>Nutrisi Penting:</strong><br><br>1. <strong>Kalsium:</strong><br>- Susu & produk olahan (yogurt, keju)<br>- Sayuran hijau (brokoli, kale)<br>- Ikan dengan tulang (sarden)<br>- Kacang almond<br><br>2. <strong>Vitamin D:</strong><br>- Ikan berlemak (salmon, tuna)<br>- Kuning telur<br>- Susu fortifikasi<br>- Paparan sinar matahari pagi<br><br>3. <strong>Nutrisi Pendukung:</strong><br>- Protein (daging tanpa lemak, telur)<br>- Magnesium (pisang, alpukat)<br>- Vitamin K (bayam, brokoli)<br><br><strong>Yang Harus Dihindari:</strong><br>- Garam berlebihan<br>- Kafein berlebihan<br>- Alkohol<br>- Rokok">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-cyan-100 text-cyan-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Bone
                            Health</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Makanan untuk Mencegah
                                Osteoporosis</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Asupan nutrisi penting untuk menjaga
                                kepadatan tulang dan mencegah pengeroposan...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Article 12 -->
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
                            alt="Stres"
                            class="w-full h-full object-cover cursor-pointer article-image transition-transform duration-500 hover:scale-105"
                            data-title="Teknik Relaksasi untuk Mengurangi Stres"
                            data-content="<strong>Manajemen Stres</strong><br><br><strong>Teknik Relaksasi:</strong><br><br>1. <strong>Pernapasan Dalam:</strong><br>- Tarik napas 4 hitungan<br>- Tahan 7 hitungan<br>- Buang napas 8 hitungan<br>- Ulangi 4-5 kali<br><br>2. <strong>Meditasi:</strong><br>- Fokus pada napas<br>- Gunakan aplikasi panduan<br>- Mulai 5 menit/hari<br><br>3. <strong>Relaksasi Otot:</strong><br>- Tegangkan dan lemaskan otot bergantian<br>- Mulai dari kaki ke kepala<br><br>4. <strong>Aktivitas Lain:</strong><br>- Yoga atau tai chi<br>- Mendengarkan musik relaksasi<br>- Berjalan di alam<br><br><strong>Tips Tambahan:</strong><br>- Tidur cukup<br>- Batasi media sosial<br>- Luangkan waktu untuk hobi">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent h-20">
                        </div>
                        <span
                            class="absolute top-3 right-3 bg-pink-100 text-pink-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Mental
                            Health</span>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <div class="flex-grow">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 leading-snug">Teknik Relaksasi untuk Mengurangi
                                Stres</h2>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">Metode sederhana untuk menenangkan pikiran
                                dan mengurangi tingkat stres sehari-hari...</p>
                        </div>
                        <button
                            class="text-blue-600 hover:text-blue-800 text-sm font-semibold read-more-btn self-start flex items-center group">
                            Baca Selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div id="articleModal"
                class="fixed inset-0 bg-black/70 flex items-center justify-center p-4 z-50 hidden backdrop-blur-sm">
                <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-6">
                            <h3 id="modalTitle" class="text-3xl font-extrabold text-gray-900"></h3>
                            <button id="closeModal" class="text-gray-500 hover:text-gray-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div id="modalContent" class="prose prose-lg text-gray-700 max-w-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .prose ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-top: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .prose li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .prose strong {
            color: #1d4ed8;
            font-weight: 600;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image click handler
            document.querySelectorAll('.article-image').forEach(img => {
                img.addEventListener('click', function() {
                    const title = this.getAttribute('data-title');
                    const content = this.getAttribute('data-content');

                    document.getElementById('modalTitle').textContent = title;
                    document.getElementById('modalContent').innerHTML = content;
                    document.getElementById('articleModal').classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                });
            });

            // Read more button handler
            document.querySelectorAll('.read-more-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const img = this.closest('.bg-white').querySelector('.article-image');
                    const title = img.getAttribute('data-title');
                    const content = img.getAttribute('data-content');

                    document.getElementById('modalTitle').textContent = title;
                    document.getElementById('modalContent').innerHTML = content;
                    document.getElementById('articleModal').classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                });
            });

            // Close modal handler
            document.getElementById('closeModal').addEventListener('click', function() {
                document.getElementById('articleModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            });

            // Close when clicking outside modal
            document.getElementById('articleModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
@endsection
