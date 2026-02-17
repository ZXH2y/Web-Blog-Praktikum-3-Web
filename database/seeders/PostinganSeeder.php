<?php

namespace Database\Seeders;

use App\Models\Postingan;
use Illuminate\Database\Seeder;

class PostinganSeeder extends Seeder
{
    public function run(): void
    {
        $postinganData = [
            [
                'user_id' => 1,
                'judul' => 'Menjaga Hutan Tropis Indonesia untuk Generasi Mendatang',
                'isi' => 'Hutan tropis Indonesia merupakan salah satu paru-paru dunia yang paling penting. Dengan luas mencapai jutaan hektare, hutan ini menjadi rumah bagi ribuan spesies flora dan fauna endemik. Namun, deforestasi yang terus meningkat mengancam keberlangsungan ekosistem ini. Kita perlu mengambil langkah nyata untuk melindungi warisan alam yang tak ternilai ini. Program reboisasi dan edukasi masyarakat menjadi kunci utama dalam upaya pelestarian hutan tropis kita.',
            ],
            [
                'user_id' => 2,
                'judul' => 'Dampak Perubahan Iklim terhadap Ekosistem Laut',
                'isi' => 'Perubahan iklim telah memberikan dampak signifikan terhadap ekosistem laut di seluruh dunia. Kenaikan suhu air laut menyebabkan pemutihan terumbu karang secara masif, mengancam habitat ribuan spesies laut. Di Indonesia, sebagai negara kepulauan terbesar, dampak ini sangat terasa. Para peneliti dan aktivis lingkungan terus berupaya menemukan solusi untuk mengurangi dampak perubahan iklim terhadap lautan kita. Setiap individu dapat berkontribusi dengan mengurangi jejak karbon dalam kehidupan sehari-hari.',
            ],
            [
                'user_id' => 3,
                'judul' => 'Energi Terbarukan: Harapan Baru untuk Bumi',
                'isi' => 'Peralihan dari energi fosil ke energi terbarukan menjadi langkah krusial dalam memerangi krisis iklim global. Indonesia memiliki potensi besar dalam pengembangan energi surya, angin, dan geotermal. Dengan investasi yang tepat dan kebijakan yang mendukung, negara kita bisa menjadi pemimpin dalam revolusi energi hijau di Asia Tenggara. Beberapa daerah sudah mulai mengadopsi panel surya dan turbin angin sebagai sumber listrik alternatif yang ramah lingkungan.',
            ],
            [
                'user_id' => 4,
                'judul' => 'Mengurangi Sampah Plastik: Langkah Kecil Dampak Besar',
                'isi' => 'Indonesia menempati peringkat kedua sebagai penghasil sampah plastik terbanyak di dunia. Setiap tahun, jutaan ton plastik berakhir di lautan, membahayakan kehidupan laut dan pada akhirnya kesehatan manusia. Gerakan zero waste mulai mendapat perhatian di berbagai kota besar. Mulai dari membawa tas belanja sendiri, menggunakan botol minum reusable, hingga mendukung produk dengan kemasan ramah lingkungan. Setiap langkah kecil yang kita ambil memiliki dampak besar bagi kelestarian lingkungan.',
            ],
            [
                'user_id' => 1,
                'judul' => 'Mangrove: Benteng Alami Pesisir Indonesia',
                'isi' => 'Ekosistem mangrove memainkan peran vital dalam melindungi garis pantai Indonesia dari abrasi dan tsunami. Selain itu, hutan mangrove juga berfungsi sebagai penyerap karbon yang efektif dan habitat penting bagi berbagai spesies. Program penanaman mangrove di berbagai wilayah pesisir Indonesia menunjukkan hasil yang menggembirakan. Masyarakat lokal mulai menyadari pentingnya menjaga kelestarian mangrove demi keberlangsungan hidup mereka dan generasi mendatang.',
            ],
            [
                'user_id' => 2,
                'judul' => 'Urban Farming: Pertanian di Tengah Kota',
                'isi' => 'Konsep urban farming atau pertanian perkotaan semakin populer di Indonesia. Dengan lahan yang terbatas, masyarakat kota mulai kreatif memanfaatkan atap rumah, balkon, dan lahan kosong untuk bercocok tanam. Selain menghasilkan bahan pangan segar, urban farming juga membantu mengurangi emisi karbon dari transportasi makanan. Banyak komunitas di Jakarta, Bandung, dan Surabaya yang aktif mengembangkan program ini sebagai solusi ketahanan pangan di perkotaan.',
            ],
            [
                'user_id' => 3,
                'judul' => 'Pelestarian Orangutan Kalimantan yang Terancam Punah',
                'isi' => 'Orangutan Kalimantan menghadapi ancaman serius akibat kerusakan habitat mereka. Konversi hutan menjadi perkebunan kelapa sawit telah mengurangi ruang hidup primata langka ini secara drastis. Berbagai organisasi konservasi bekerja keras untuk menyelamatkan dan merehabilitasi orangutan yang terdampak. Program adopsi orangutan dan ekowisata menjadi cara efektif untuk meningkatkan kesadaran masyarakat tentang pentingnya melindungi spesies ini dari kepunahan.',
            ],
            [
                'user_id' => 4,
                'judul' => 'Air Bersih: Hak Dasar yang Mulai Langka',
                'isi' => 'Krisis air bersih menjadi masalah serius di berbagai wilayah Indonesia. Pencemaran sungai, eksploitasi air tanah berlebihan, dan perubahan iklim turut memperparah kondisi ini. Di beberapa daerah, masyarakat harus berjalan berkilo-meter untuk mendapatkan air bersih. Program konservasi daerah aliran sungai dan pengelolaan air yang bijaksana menjadi sangat penting. Teknologi filtrasi sederhana dan penampungan air hujan bisa menjadi solusi di tingkat komunitas.',
            ],
            [
                'user_id' => 1,
                'judul' => 'Ekowisata: Menikmati Alam Sambil Melestarikan',
                'isi' => 'Ekowisata menawarkan cara unik untuk menikmati keindahan alam Indonesia sambil berkontribusi pada pelestariannya. Dari Raja Ampat hingga Taman Nasional Komodo, wisata berbasis ekologi memberikan manfaat ekonomi langsung kepada masyarakat lokal. Konsep ini mendorong pelestarian alam karena masyarakat menyadari bahwa alam yang terjaga akan terus memberikan penghasilan. Wisatawan juga semakin sadar untuk memilih destinasi yang menerapkan prinsip keberlanjutan.',
            ],
            [
                'user_id' => 2,
                'judul' => 'Daur Ulang Kreatif: Mengubah Sampah Menjadi Berkah',
                'isi' => 'Gerakan daur ulang kreatif semakin berkembang di Indonesia. Banyak komunitas dan pengusaha muda yang berhasil mengubah sampah menjadi produk bernilai ekonomi tinggi. Dari tas yang dibuat dari bungkus kopi, furnitur dari palet bekas, hingga aksesori dari limbah plastik laut. Selain mengurangi volume sampah di TPA, inisiatif ini juga menciptakan lapangan kerja baru. Ekonomi sirkular bukan hanya konsep, tetapi sudah menjadi kenyataan yang memberikan dampak positif bagi lingkungan dan masyarakat.',
            ],
        ];

        foreach ($postinganData as $index => $data) {
            Postingan::create(array_merge($data, [
                'created_at' => now()->subDays(10 - $index),
                'updated_at' => now()->subDays(10 - $index),
            ]));
        }
    }
}
