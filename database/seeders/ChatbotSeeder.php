<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chatbot;

class ChatbotSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ===================== TENTANG SALUT =====================
            [
                'keyword' => 'salut',
                'jawaban' => "SALUT (Sistem Admisi dan Layanan Universitas Terbuka) adalah pusat layanan resmi UT yang membantu mahasiswa dalam proses pendaftaran, pengisian KRS, konsultasi akademik, layanan administrasi, dan pendampingan belajar. SALUT Karawang hadir untuk memberikan pelayanan lebih dekat dan ramah kepada masyarakat Karawang dan sekitarnya."
            ],
            [
                'keyword' => 'tentang salut',
                'jawaban' => "SALUT Karawang merupakan bagian dari Universitas Terbuka yang berfungsi sebagai pusat layanan mahasiswa. Di sini kamu bisa mendaftar kuliah, konsultasi, ambil bahan ajar, dan dapat bimbingan belajar langsung."
            ],

            // ===================== JURUSAN =====================
            [
                'keyword' => 'jurusan',
                'jawaban' => '
            Universitas Terbuka (UT) memiliki empat fakultas utama yang bisa kamu pilih melalui SALUT Karawang:<br><br>

            🎓 <b>Fakultas Sains dan Teknologi (FST)</b><br>
            - Matematika (S1)<br>
            - Sistem Informasi (S1)<br>
            - Statistika (S1)<br>
            - Agribisnis (S1)<br>
            - Biologi (S1)<br>
            - Ilmu dan Teknologi Pangan (S1)<br>
            - Perencanaan Wilayah dan Kota (S1)<br>
            - Sains Data (S1)<br><br>

            🏛️ <b>Fakultas Hukum, Ilmu Sosial & Ilmu Politik (FHISIP)</b><br>
            - Perpajakan (D3)<br>
            - Kearsipan (D4)<br>
            - Ilmu Administrasi Negara (S1)<br>
            - Ilmu Administrasi Bisnis (S1)<br>
            - Ilmu Pemerintahan (S1)<br>
            - Ilmu Komunikasi (S1)<br>
            - Ilmu Perpustakaan (S1)<br>
            - Sosiologi (S1)<br>
            - Bahasa dan Sastra Inggris (S1)<br>
            - Ilmu Hukum (S1)<br><br>

            💼 <b>Fakultas Ekonomi dan Bisnis (FEB)</b><br>
            - Ekonomi Pembangunan (S1)<br>
            - Ekonomi Syariah (S1)<br>
            - Manajemen (S1)<br>
            - Akuntansi (S1)<br>
            - Akuntansi Keuangan Publik (S1)<br>
            - Pariwisata (S1)<br><br>

            👩‍🏫 <b>Fakultas Keguruan dan Ilmu Pendidikan (FKIP)</b><br>
            - Pendidikan Bahasa dan Sastra Indonesia (S1)<br>
            - Pendidikan Bahasa Inggris (S1)<br>
            - Pendidikan Matematika (S1)<br>
            - Pendidikan Biologi (S1)<br>
            - Pendidikan Fisika (S1)<br>
            - Pendidikan Kimia (S1)<br>
            - Pendidikan Pancasila & Kewarganegaraan (S1)<br>
            - Pendidikan Ekonomi (S1)<br>
            - Teknologi Pendidikan (S1)<br>
            - PGSD (In-service & Pre-service)<br>
            - PAUD (In-service & Pre-service)<br>
            - Pendidikan Agama Islam (S1)<br><br>

            Cek halaman fakultas di SALUT Karawang untuk detail tiap program.
            '
            ],


           // ===================== BIAYA =====================
            [
                'keyword' => 'biaya',
                'jawaban' => "
                <section>
                    <h2>🎓 SIPAS Semi (Khusus PGSD)</h2>
                    <p>SIPAS Semi adalah sistem paket semester dengan sebagian tutorial tatap muka (TTM) dan sebagian belajar mandiri. Program ini khusus bagi mahasiswa <b>PGSD</b> (Pendidikan Guru Sekolah Dasar).</p>
                    <ul>
                        <li><b>PGSD In-Service:</b> Rp 1.700.000 / semester</li>
                        <li><b>PGSD Pre-Service:</b> Rp 2.000.000 / semester</li>
                    </ul>
                </section>

                <section>
                    <h2>💻 SIPAS Non TTM</h2>
                    <p>Sistem Paket Semester tanpa tatap muka, seluruh kegiatan pembelajaran dilakukan secara daring melalui Tutorial Online (TUTON).</p>
                    <p><b>Program Studi</b></p>
                    <ul>
                        <li>Diploma <b>Rp 1.115.000/Semester</b></li>
                        <li>Perencanaan Wilayah dan Kota <b>Rp 1.750.000/Semester</b></li>
                        <li>Sistem Informasi <b>Rp 1.800.000/Semester</b></li>
                        <li>Pariwisata <b>Rp 1.900.000/Semester</b></li>
                        <li>Pendidikan Agama Islam <b>Rp 1.500.000/Semester</b></li>
                        <li>Sains Data <b>Rp 1.900.000/Semester</b></li>
                        <li>Perpajakan <b>Rp 1.800.000/Semester</b></li>
                        <li>PGSD (In Service) <b>Rp 1.600.000/Semester</b></li>
                        <li>PGSD (Pre Service) <b>Rp 1.900.000/Semester</b></li>
                        <li>PGPAUD (In Service) <b>Rp 2.000.000/Semester</b></li>
                        <li>PGPAUD (Pre Service) <b>Rp 2.400.000/Semester</b></li>
                        <li>Program Studi Lainnya <b>Rp 1.300.000/Semester</b></li>
                    </ul>
                </section>

                <section>
                    <h2>📚 Non SIPAS (Sistem Non Paket Semester)</h2>
                    <p>Mahasiswa dapat memilih mata kuliah setiap semester dengan batas 24 SKS.</p>
                    <ul>
                        <li>FEB: Rp 36.000 – Rp 80.000 / SKS</li>
                        <li>FST: Rp 36.000 – Rp 85.000 / SKS</li>
                        <li>FHISIP: Rp 36.000 – Rp 75.000 / SKS</li>
                        <li>FKIP: Rp 41.000 – Rp 70.000 / SKS</li>
                    </ul>
                </section>

                <section>
                    <h2>💡 Keterangan Tambahan</h2>
                    <ul>
                        <li><b>Biaya Admisi (Pendaftaran) Mahasiswa Baru:</b> Rp 100.000</li>
                        <li><b>Biaya Admisi (Pendaftaran) RPL (Transfer SKS):</b> Rp 400.000</li>
                        <li><b>Biaya Almamater (ALMET):</b> Rp 200.000</li>
                        <li><b>Biaya Komitmen (Pengelolaan) SALUT:</b> Rp 500.000</li>
                    </ul>
                    <p>Tim SALUT Karawang siap membantu proses pendaftaran dan informasi biaya kuliah dengan ramah dan cepat.</p>
                    <p>Untuk lebih spesifik, silahkan ketik jurusan yang anda mau!.</p>
                </section>
                "
            ],
            [
                'keyword' => 'uang kuliah',
                'jawaban' => "
                <p>Uang kuliah di Universitas Terbuka dibayarkan per semester, bukan per bulan. Besar biayanya tergantung pada program studi dan sistem paket yang diambil (SIPAS atau Non SIPAS).</p>
                <p>Pembayaran bisa dilakukan melalui berbagai metode online, termasuk bank mitra dan marketplace resmi UT.</p>
                "
            ],
            [
                'keyword' => 'pembayaran',
                'jawaban' => "
                <p>Pembayaran kuliah dapat dilakukan melalui bank mitra UT seperti <b>BNI, Mandiri, BRI,</b> dan <b>BTN</b>, serta platform digital seperti <b>Tokopedia</b> dan <b>Bukalapak</b>.</p>
                <p>Setelah pembayaran berhasil, data akan otomatis terkonfirmasi di sistem Universitas Terbuka tanpa perlu upload bukti manual.</p>
                "
            ],

            // ===================== BIAYA KULIAH SPESIFIK =====================
            [
                'keyword' => 'biaya sistem informasi',
                'jawaban' => '💻 Program Studi Sistem Informasi (S1) dikenakan biaya kuliah sebesar **Rp 1.800.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya sains data',
                'jawaban' => '📊 Program Studi Sains Data (S1) dikenakan biaya kuliah sebesar **Rp 1.900.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya pariwisata',
                'jawaban' => '🏝️ Program Studi Pariwisata (S1) dikenakan biaya kuliah sebesar **Rp 1.900.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya perencanaan wilayah dan kota',
                'jawaban' => '🏙️ Program Studi Perencanaan Wilayah dan Kota (S1) dikenakan biaya **Rp 1.750.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya pendidikan agama islam',
                'jawaban' => '🕌 Program Studi Pendidikan Agama Islam (S1) dikenakan biaya **Rp 1.500.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya perpajakan',
                'jawaban' => '💰 Program Studi Perpajakan (D3/S1) dikenakan biaya **Rp 1.800.000 per semester** (SIPAS Non TTM).'
            ],
            [
                'keyword' => 'biaya diploma',
                'jawaban' => '🎓 Program Diploma (D3/D4) dikenakan biaya **Rp 1.115.000 per semester** (SIPAS Non TTM).'
            ],

            // ===================== PGSD & PGPAUD (SIPAS SEMI / NON TTM) =====================
            [
                'keyword' => 'biaya pgsd',
                'jawaban' => '🍎 Program Studi **PGSD (Pendidikan Guru Sekolah Dasar)** memiliki dua jenis layanan: 
                <br><br>
                • PGSD In-Service: **Rp 1.700.000 per semester**  
                • PGSD Pre-Service: **Rp 2.000.000 per semester**  
                <br>
                Sistem ini termasuk **SIPAS Semi** dan **SIPAS Non TTM**, dengan kombinasi belajar mandiri dan bimbingan tatap muka terbatas.'
            ],
            [
                'keyword' => 'biaya pgpaud',
                'jawaban' => '🧸 Program Studi **PGPAUD (Pendidikan Guru Anak Usia Dini)** memiliki dua jenis layanan: 
                <br><br>
                • PGPAUD In-Service: **Rp 2.500.000 per semester**  
                • PGPAUD Pre-Service: **Rp 2.900.000 per semester**  
                <br>
                Sistem pembelajarannya menggunakan model **SIPAS Non TTM**, yaitu belajar mandiri dan tutorial daring melalui TUTON atau webinar.'
            ],


            // ===================== KATEGORI LAINNYA =====================
            [
                'keyword' => 'biaya manajemen',
                'jawaban' => '📘 Jurusan Manajemen (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya akuntansi',
                'jawaban' => '📘 Jurusan Akuntansi (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya akuntansi keuangan publik',
                'jawaban' => '📘 Jurusan Akuntansi keuangan publik (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan fisika',
                'jawaban' => '📘 Jurusan pendidikan fisika (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan matematika',
                'jawaban' => '📘 Jurusan pendidikan matematika (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan biologi',
                'jawaban' => '📘 Jurusan pendidikan biologi (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan kimia',
                'jawaban' => '📘 Jurusan pendidikan kimia (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan pancasila',
                'jawaban' => '📘 Jurusan pendidikan pancasila (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan bahasa sastra indonesia, bahasa indonesia',
                'jawaban' => '📘 Jurusan pendidikan bahasan sastra indonesia, bahasa indonesia (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya pendidikan bahasa inggris',
                'jawaban' => '📘 Jurusan pendidikan bahasa inggris (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],

            [
                'keyword' => 'biaya ekonomi pembangunan',
                'jawaban' => '📘 Jurusan Ekonomi Pembangunan (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ekonomi syariah',
                'jawaban' => '📘 Jurusan Ekonomi Syariah (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu hukum',
                'jawaban' => '⚖️ Jurusan Ilmu Hukum (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu komunikasi',
                'jawaban' => '🗣️ Jurusan Ilmu Komunikasi (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya  biologi',
                'jawaban' => '🧬 Jurusan Biologi (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya sosiologi',
                'jawaban' => '📈 Jurusan sosiologi (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu perpustakaan',
                'jawaban' => '📈 Jurusan ilmu perpustakaan (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu pemerintahan',
                'jawaban' => '⚖️ Jurusan Ilmu pemerintahan (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya teknologi pendidikan',
                'jawaban' => '🧠 Jurusan Teknologi Pendidikan (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu administrasi negara',
                'jawaban' => '📈 Jurusan ilmu administrasi negara (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya ilmu administrasi bisnis',
                'jawaban' => '📈 Jurusan ilmu administrasi bisnis (S1) termasuk kategori *Program Studi Lainnya* dengan biaya **Rp 1.300.000 per semester.**'
            ],
            [
                'keyword' => 'biaya lainnya',
                'jawaban' => '📘 Untuk program studi lainnya yang belum disebutkan, biaya kuliah di Universitas Terbuka Karawang adalah **Rp 1.300.000 per semester.**'
            ],


            // ===================== PENDAFTARAN =====================
            [
                'keyword' => 'pendaftaran',
                'jawaban' => 
                "📋 <b>Pendaftaran Mahasiswa Baru Universitas Terbuka (UT) Karawang</b><br><br>" .
                "Ada dua jalur pendaftaran kuliah di <b>Universitas Terbuka</b> melalui <b>SALUT Karawang</b>:<br><br>" .
                "1️⃣ <b>Jalur Reguler</b><br>" .
                "Untuk calon mahasiswa baru yang belum memiliki pengalaman kuliah sebelumnya.<br>" .
                "Kamu cukup datang langsung ke SALUT Karawang untuk dibantu oleh petugas dalam proses pendaftaran.<br><br>" .
                "2️⃣ <b>Jalur RPL (Rekognisi Pembelajaran Lampau)</b><br>" .
                "Untuk calon mahasiswa yang sudah memiliki pengalaman kerja, pelatihan, atau pendidikan sebelumnya yang relevan.<br>" .
                "Pendaftaran juga dilakukan di SALUT Karawang dan akan dibantu oleh petugas untuk verifikasi berkas serta proses pengajuan RPL.<br><br>" .
                "📍 Jadi, cukup datang ke <b>SALUT Karawang</b> — semua proses akan dibantu oleh tim kami 😊"
            ],

            [
                'keyword' => 'syarat pendaftaran reguler, reguler, SMA',
                'jawaban' => 
                "📎 <b>Syarat Pendaftaran Mahasiswa Baru (Jalur Reguler)</b><br><br>" .
                "Berikut berkas yang perlu kamu siapkan untuk daftar di SALUT Karawang:<br><br>" .
                "1️⃣ Fotokopi ijazah terakhir (SMA/SMK/MA atau setara)<br>" .
                "2️⃣ Fotokopi KTP dan Kartu Keluarga (KK)<br>" .
                "3️⃣ Pas foto ukuran 3x4 (berwarna, latar merah atau biru)<br>" .
                "4️⃣ Mengisi formulir pendaftaran mahasiswa baru<br>" .
                "5️⃣ Bukti pembayaran biaya pendaftaran<br><br>" .
                "💙 Proses pendaftaran akan <b>dibantu langsung oleh petugas SALUT Karawang</b>, jadi kamu <b>tidak perlu daftar mandiri</b>.<br>" .
                "Cukup datang ke kantor SALUT Karawang untuk menyerahkan berkas dan melakukan pendaftaran 📦"
            ],

            [
                'keyword' => 'syarat pendaftaran rpl',
                'jawaban' => 
                "🎓 <b>Syarat Pendaftaran Program Rekognisi Pembelajaran Lampau (RPL)</b><br><br>" .
                "Berikut dokumen yang perlu disiapkan untuk pendaftaran RPL di SALUT Karawang:<br><br>" .
                "1️⃣ Fotokopi ijazah terakhir (minimal SMA/SMK/MA atau setara)<br>" .
                "2️⃣ Fotokopi KTP dan Kartu Keluarga (KK)<br>" .
                "3️⃣ Daftar Riwayat Hidup atau CV (berisi pengalaman kerja, pelatihan, dan sertifikat jika ada)<br>" .
                "4️⃣ Bukti pengalaman kerja minimal 2 tahun yang relevan (surat keterangan kerja, slip gaji, atau dokumen pendukung lainnya)<br>" .
                "5️⃣ Portofolio atau bukti hasil karya yang sesuai dengan bidang studi yang diajukan<br>" .
                "6️⃣ Pas foto ukuran 3x4 (berwarna, latar merah atau biru)<br>" .
                "7️⃣ Bukti pembayaran biaya pendaftaran RPL<br><br>" .
                "📍 <i>Catatan:</i><br>" .
                "RPL ditujukan bagi kamu yang sudah memiliki pengalaman kerja, pelatihan, atau pembelajaran nonformal yang ingin diakui sebagai kredit akademik di Universitas Terbuka.<br><br>" .
                "💙 Pendaftaran dilakukan langsung di kantor <b>SALUT Karawang</b>, dan akan dibantu oleh petugas kami."
            ],

            // ===================== PEMBELAJARAN =====================
            [
                'keyword' => 'pembelajaran',
                'jawaban' => "
            Sistem pembelajaran di Universitas Terbuka melalui SALUT Karawang dirancang agar mahasiswa dapat belajar secara fleksibel di mana saja dan kapan saja. UT menggunakan sistem belajar jarak jauh yang terdiri dari <b>SIPAS</b> dan <b>Non-SIPAS</b>.

            📚 <b>SIPAS (Sistem Paket Semester)</b>
            <ul>
            <li><b>SIPAS Non-TTM</b>: seluruh proses belajar dilakukan mandiri menggunakan bahan ajar cetak atau digital tanpa pertemuan tatap muka.</li>
            <li><b>SIPAS Semi</b>: mahasiswa tetap belajar mandiri namun mendapat tambahan bimbingan atau tutorial tatap muka terbatas.</li>
            </ul>

            📝 <b>Non-SIPAS</b>
            <p>Pada sistem ini, mahasiswa dapat memilih sendiri mata kuliah yang ingin diambil setiap semester. Cocok bagi yang ingin menyesuaikan beban studi dengan waktu belajar masing-masing.</p>

            🎓 <b>RPL (Rekognisi Pembelajaran Lampau)</b>
            <ul>
            <li><b>Transfer SKS</b>: untuk lulusan perguruan tinggi lain yang ingin melanjutkan studi di UT.</li>
            <li><b>Perolehan SKS</b>: untuk mahasiswa yang punya pengalaman kerja relevan dengan bidang studinya.</li>
            </ul>

            💡 <b>Jenis Layanan Bantuan Belajar</b>
            <ul>
            <li><b>TTM (Tutorial Tatap Muka)</b> — bimbingan langsung bersama tutor di lokasi tertentu.</li>
            <li><b>TUTON (Tutorial Online)</b> — layanan belajar online melalui laman resmi UT.</li>
            <li><b>TMK (Tugas Mata Kuliah)</b> — latihan dan evaluasi mandiri yang menjadi bagian dari penilaian.</li>
            <li><b>TUWEB (Tutorial Webinar)</b> — pembelajaran interaktif melalui sesi webinar dengan tutor dan mahasiswa lain.</li>
            </ul>

            Mahasiswa juga dapat mengakses bahan ajar dalam bentuk <b>modul cetak</b>, <b>e-modul</b>, <b>video pembelajaran</b>, hingga <b>tutorial online</b> untuk mendukung proses belajar mandiri.
            "
            ],
            [
                'keyword' => 'sistem belajar',
                'jawaban' => "
            UT menggunakan sistem belajar jarak jauh dengan dua pilihan utama: <b>SIPAS</b> (Sistem Paket Semester) dan <b>Non-SIPAS</b>. Mahasiswa bisa belajar secara mandiri menggunakan modul digital, mengikuti tutorial online (TUTON), webinar (TUWEB), atau bimbingan langsung melalui TTM (Tutorial Tatap Muka)."
            ],
            [
                'keyword' => 'kuliah online',
                'jawaban' => "
            Mahasiswa Universitas Terbuka dapat kuliah sepenuhnya secara online melalui platform e-learning UT. Semua proses belajar, mulai dari membaca modul digital, diskusi, bimbingan, hingga ujian, dapat dilakukan secara daring tanpa harus datang ke kampus setiap hari."
            ],



            // ===================== UJIAN =====================
            [
                'keyword' => 'ujian',
                'jawaban' => "
            Universitas Terbuka (UT) melalui SALUT Karawang memiliki beberapa sistem ujian yang fleksibel dan sesuai kebutuhan mahasiswa. Berikut jenis-jenis ujian yang berlaku di UT:

            🎓 <b>Ujian Tatap Muka (UTM)</b>
            <p>UTM merupakan ujian akhir semester yang dilaksanakan langsung di lokasi yang telah ditentukan oleh Universitas Terbuka.</p>
            <ul>
            <li>Pelaksanaan di lokasi resmi sesuai wilayah registrasi mahasiswa.</li>
            <li>Format ujian bisa berupa pilihan ganda atau uraian.</li>
            <li>Mahasiswa wajib membawa KTP/KTM dan Kartu Ujian.</li>
            </ul>
            <a href='https://dashboard-jakarta.ut.ac.id/utm/' target='_blank'>📍 Cek Lokasi UTM</a>

            💻 <b>Ujian Online (UO)</b>
            <p>Ujian Online dilaksanakan secara daring namun tetap di kantor <b>SALUT Karawang</b> dengan fasilitas lengkap seperti komputer, internet stabil, dan pendampingan teknis.</p>
            <ul>
            <li>Pelaksanaan dilakukan langsung di kantor SALUT Karawang.</li>
            <li>Didampingi staf untuk proses login dan teknis ujian.</li>
            <li>Format ujian mengikuti sistem komputer UT.</li>
            <li>Mahasiswa wajib hadir tepat waktu dengan membawa identitas diri.</li>
            </ul>
            <a href='https://dashboard-jakarta.ut.ac.id/ujianOnline' target='_blank'>🕓 Lihat Jadwal UO</a>

            📄 <b>Take Home Exam (THE)</b>
            <p>THE adalah ujian di mana mahasiswa mengunduh soal, mengerjakan dari rumah, dan mengunggah hasilnya secara daring sesuai jadwal.</p>
            <ul>
            <li>Dilaksanakan secara online sesuai periode THE.</li>
            <li>Soal umumnya berupa uraian yang bisa diketik atau ditulis tangan.</li>
            <li>Mahasiswa wajib mengikuti format dan batas waktu pengumpulan.</li>
            </ul>
            <a href='https://the.ut.ac.id' target='_blank'>📘 Panduan THE (the.ut.ac.id)</a>

            🧩 <b>Tutorial dan Tugas Mata Kuliah</b>
            <p>Selain ujian akhir, penilaian juga berasal dari tutorial dan tugas mata kuliah yang dilakukan secara daring (Tuton) maupun tatap muka (TTM).</p>
            <ul>
            <li><b>Tuton</b>: tutorial online untuk memperdalam pemahaman materi.</li>
            <li><b>TTM</b>: tatap muka khusus program tertentu seperti SIPAS Semi (PGSD).</li>
            <li><b>Tugas</b>: dikumpulkan secara berkala sebagai bagian penilaian.</li>
            <li><b>TuWeb</b>: webinar sinkron dengan tutor dan mahasiswa lain.</li>
            </ul>
            <a href='https://majene.ut.ac.id/tutorialonline/' target='_blank'>🌐 Info Tutorial Online (Tuton)</a>
            "
            ],
            [
                'keyword' => 'uas',
                'jawaban' => "
            Ujian Akhir Semester (UAS) di Universitas Terbuka bisa dilakukan dalam tiga bentuk: <b>Ujian Tatap Muka (UTM)</b>, <b>Ujian Online (UO)</b>, dan <b>Take Home Exam (THE)</b>. 
            Pelaksanaannya tergantung program dan jadwal yang ditetapkan oleh UT. Mahasiswa SALUT Karawang dapat mengikuti ujian di lokasi resmi atau melalui sistem online sesuai ketentuan."
            ],
            [
                'keyword' => 'take home exam',
                'jawaban' => "
            Take Home Exam (THE) memungkinkan mahasiswa mengerjakan ujian dari rumah. Soal diunduh melalui laman resmi, dikerjakan sesuai petunjuk, lalu diunggah kembali sebelum batas waktu. Formatnya biasanya berupa uraian dan dapat diketik atau ditulis tangan. 
            Panduan lengkap tersedia di <a href='https://the.ut.ac.id' target='_blank'>the.ut.ac.id</a>."
            ],


            // ===================== BENEFIT =====================
            [
                'keyword' => 'benefit',
                'jawaban' => "Kuliah di SALUT Karawang punya banyak keunggulan:\n✅ Jadwal fleksibel, bisa sambil kerja\n✅ Biaya terjangkau\n✅ Materi lengkap dan digital\n✅ Ijazah diakui pemerintah\n✅ Banyak pilihan jurusan\n✅ Layanan mahasiswa ramah dan cepat\n✅ Ada bimbingan dari tutor lokal"
            ],
            [
                'keyword' => 'kenapa harus salut',
                'jawaban' => "Karena SALUT Karawang memberikan kemudahan akses pendidikan tinggi untuk semua kalangan. Kamu bisa kuliah sambil kerja, biaya murah, dan sistem belajar fleksibel. Kualitasnya juga diakui secara nasional!"
            ],

            // ===================== FASILITAS =====================
            [
                'keyword' => 'fasilitas',
                'jawaban' => "Fasilitas di SALUT Karawang meliputi ruang pelayanan mahasiswa, ruang bimbingan, area belajar, WiFi, komputer untuk ujian online, serta ruang konsultasi dengan tutor dan staf akademik."
            ],

            // ===================== ALAMAT & KONTAK =====================
            [
                'keyword' => 'alamat',
                'jawaban' => "Alamat SALUT Karawang berada di Ruko Broadway Block III No. 22, Jalan Galuh Mas Raya, Sukaharja, Telukjambe Timur, Kabupaten Karawang, Jawa Barat. Kamu juga bisa menghubungi kami melalui telepon di 0851-3349-9418 atau email ke salutkarawang@gmail.com."
            ],
            [
                'keyword' => 'lokasi salut',
                'jawaban' => "SALUT Karawang berlokasi di Ruko Broadway Block III No. 22, Jln. Galuh Mas Raya, Sukaharja, Telukjambe Timur, Kabupaten Karawang, Jawa Barat. Untuk informasi lebih lanjut, hubungi 0851-3349-9418 atau kirim email ke salutkarawang@gmail.com."
            ],
            [
                'keyword' => 'kontak salut',
                'jawaban' => "Kamu bisa menghubungi SALUT Karawang melalui nomor 0851-3349-9418 atau email ke salutkarawang@gmail.com. Lokasi kami ada di Ruko Broadway Block III No. 22, Jln. Galuh Mas Raya, Sukaharja, Telukjambe Timur, Kabupaten Karawang."
            ],
            
            // ===================== UCAPAN TERIMA KASIH =====================
            [
                'keyword' => 'terima kasih',
                'jawaban' => "Sama-sama! 😊 Senang bisa membantu kamu. Kalau ada pertanyaan lain seputar UT, jangan ragu untuk tanya kami lagi ya!"
            ],
            [
                'keyword' => 'makasih',
                'jawaban' => "Sama-sama! 🤗 Semoga informasi dari SALUT Karawang bermanfaat. Mari menjadi bagian dari SALUT Karawang🤗🌟"
            ],
            [
                'keyword' => 'thanks',
                'jawaban' => "You're welcome! 🌟 Terima kasih juga sudah menggunakan chatbot Tanya SALUT Karawang. Mari menjadi bagian dari SALUT Karawang🤗🌟"
            ],


            // ===================== LAIN-LAIN =====================
            [
                'keyword' => 'jadwal kuliah',
                'jawaban' => "Jadwal kuliah diatur per semester dan dapat dilihat di sistem akademik UT. Karena bersifat online, mahasiswa bisa mengatur waktu belajar secara mandiri."
            ],
            [
                'keyword' => 'kuliah sambil kerja',
                'jawaban' => "Tentu bisa! Sistem belajar fleksibel di SALUT Karawang memungkinkan mahasiswa tetap bekerja tanpa mengganggu proses kuliah. Semua kegiatan bisa diatur sesuai waktu luangmu."
            ],
        ];

        foreach ($data as $item) {
            Chatbot::create($item);
        }
    }
}
