<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Card;
use App\Models\GameGuide;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    
public function run(): void
    {
        User::updateOrCreate(
        ['email' => 'admin@voyagers.com'],
        [
            'name' => 'Kapten Admin',
            'password' => Hash::make('voyagers123'),
        ]
    );
        // 1. Seed 4 Kategori Kartu
        $action = Category::create([
            'name' => 'Action Card',
            'description' => 'Memberikan pemain kemampuan untuk melakukan serangan maupun pertahanan yang dapat memengaruhi jalannya permainan. Setiap kartu hanya dapat digunakan satu kali.'
        ]);

        $special = Category::create([
            'name' => 'Special Card',
            'description' => 'Memberikan efek khusus yang dapat membantu pemain selama permainan atau memengaruhi perolehan skor akhir.'
        ]);

        $artefact = Category::create([
            'name' => 'Artefact Card',
            'description' => 'Merepresentasikan lima benda pusaka yang menjadi bagian dari petualangan VOYAGERS. Setiap Artefak memiliki nilai sebesar 5 poin dalam penghitungan skor akhir.'
        ]);

        $mission = Category::create([
            'name' => 'Mission Card',
            'description' => 'Berisi tantangan yang harus diselesaikan pemain dalam batas waktu tertentu untuk memperoleh hadiah berupa Koin atau Artefak.'
        ]);

        $battle = Category::create([
            'name' => 'Battle Card',
            'description' => 'Berisi kartu yang digunakan dalam pertarungan antar pemain.'
        ]);

        

        // 2. Seed Contoh Kartu Awal (sesuai format target_name Unity)
        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action1',
            'name' => 'Barter Harta',
            'effect' => 'Pilih satu pemain untuk melakukan pertukaran satu kartu denganmu.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action2',
            'name' => 'Jegal Jangkar',
            'effect' => 'Pilih satu pemain untuk melewatkan satu giliran berikutnya.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action3',
            'name' => 'Palka Terkunci',
            'effect' => 'Jika kalah dalam pertarungan, lindungi seluruh koin dan kartu yang dimiliki agar tidak dapat diambil oleh pemenang. ',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action4',
            'name' => 'Ubah Haluan',
            'effect' => 'Pilih satu pemain, lalu pindahkan pion kapalnya ke lokasi lain di papan permainan.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action5',
            'name' => 'Upeti Terkaya',
            'effect' => 'Ambil 3 koin dari pemain dengan koin terbanyak.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action6',
            'name' => 'Ranjau Laut',
            'effect' => 'Kurangi hasil lemparan Battle Dice lawan sebanyak 2 angka. Jika lawan mendapatkan hasil Bomb, ia harus melempar ulang dadu.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action7',
            'name' => 'Bajak Bekal',
            'effect' => 'Pilih satu pemain, lalu ambil satu kartu secara acak dari koleksinya.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action8',
            'name' => 'Lambung Baja',
            'effect' => 'Gunakan kartu ini untuk membatalkan seluruh efek serangan yang ditujukan kepadamu ',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action9',
            'name' => 'Pelayaran Mulus',
            'effect' => 'Misi terselesaikan tanpa syarat tambahan.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action10',
            'name' => 'Cermin Samudra',
            'effect' => 'Pantulkan balik serangan lawan.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action11',
            'name' => 'Sandera Pajak',
            'effect' => 'Pilih satu pemain lain selain penyerang untuk menerima penalti yang seharusnya ditujukan kepadamu.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $action->id,
            'target_name' => 'Action12',
            'name' => 'Bebas Bea',
            'effect' => 'Gunakan kartu ini untuk membebaskan dirimu dari pembayaran pajak ketika berhenti di Payment Point.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $artefact->id,
            'target_name' => 'Artefact1',
            'name' => 'Arca Semar',
            'effect' => 'Semar merupakan jelmaan Dewa Ismaya sekaligus pemimpin kelompok punakawan yang berperan sebagai pengasuh dan penasihat bijak para ksatria—sebagai kebijaksanaan & pamong Nusantara.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $artefact->id,
            'target_name' => 'Artefact2',
            'name' => 'Arca Semar',
            'effect' => 'Dwarapala adalah patung atau arca penjaga pintu atau gerbang dalam ajaran Hindu Buddha.
                        Digambarkan berwajah garang, mata melotot, dan memegang gada—sebagai simbol untuk menolak niat jahat.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $artefact->id,
            'target_name' => 'Artefact3',
            'name' => 'Arca Prajnaparamita',
            'effect' => 'Dewi Prajnaparamita merupakan pusaka utama kerajaan maritim—dipercaya sebagai simbolisme kebijaksanaan sempurna, bodhisattva-devi (dewi kebijaksanaan) dalam aliran Buddha Mahayana.',
            'point_or_coin' => 5,
        ]);


        Card::create([
            'category_id' => $artefact->id,
            'target_name' => 'Artefact4',
            'name' => 'Wayang Bima',
            'effect' => 'Bima adalah tokoh Pandawa kedua dalam epos Mahabharata—simbolisme kejujuran, kekuatan fisik, keteguhan hati, serta kesetaraan dengan Gada Rujakpala sebagai senjata utamanya.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $artefact->id,
            'target_name' => 'Artefact5',
            'name' => 'Wayang Gunungan',
            'effect' => 'Wayang Gunungan (atau kayon) adalah tokoh wayang berbentuk segitiga atau meruncing ke atas—simbolisme alam semesta beserta isinya. Asal-usul bentuknya terinspirasi dari gunung dan pohon kehidupan (kalpataru).',
            'point_or_coin' => 5,
        ]);


        Card::create([
            'category_id' => $special->id,
            'target_name' => 'Special1',
            'name' => 'Pusaka Terpendam',
            'effect' => 'Dapatkan tambahan 3 poin pada penghitungan skor akhir permainan. ',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $special->id,
            'target_name' => 'Special2',
            'name' => 'Peti Terkutuk',
            'effect' => 'Kurangi 2 poin dari total skor akhirmu.',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $special->id,
            'target_name' => 'Special3',
            'name' => 'Serbuan Berlipat',
            'effect' => 'Gandakan hasil lemparan Battle Dice milikmu. ',
            'point_or_coin' => 0,
        ]);

        Card::create([
            'category_id' => $special->id,
            'target_name' => 'Special4',
            'name' => 'Keberuntungan Kapten',
            'effect' => 'Setiap kali pemilik kartu memenangkan Battle, ia mendapatkan tambahan 2 koin dari bank.',
            'point_or_coin' => 0,
        ]);


        Card::create([
            'category_id' => $special->id,
            'target_name' => 'Special5',
            'name' => 'Tilik Takdir',
            'effect' => 'Lihat dua kartu teratas dek kart Misi. Setelah itu, kembalikan kedua kartu ke dek sesuai urutan yang kamu tentukan.',
            'point_or_coin' => 4,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission1',
            'name' => 'Kemenangan Sejati',
            'effect' => 'Pilih salah satu pemain, lalu menangkan pertarungan melawannya. ',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission2',
            'name' => 'Temukan Jalan Pulang',
            'effect' => 'Berhenti tepat di Start Point.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission3',
            'name' => 'Lemparan Sempurna',
            'effect' => 'Lempar dadu dan dapatkan angka 6.',
            'point_or_coin' => 2,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission4',
            'name' => 'Singgah di Nusa Loka',
            'effect' => 'Berhenti tepat di checkpoint Nusa Loka.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission5',
            'name' => 'Siaga Penuh',
            'effect' => 'Bertahanlah selama 1 putaran penuh dengan tetap memiliki minimal 1 kartu Action dan 1 kartu Special di tangan hingga kembali ke tempat kartu ini diambil.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission6',
            'name' => 'Arungi Seisi Laut',
            'effect' => 'Selesaikan 1 putaran penuh, tanpa bertarung sekalipun sampai kembali ke tempat kartu ini diambil.',
            'point_or_coin' => 5,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission7',
            'name' => 'Menebak Takdir',
            'effect' => 'Tebak hasil lemparan dadu (ganjil atau genap) sebelum dadu dilempar.',
            'point_or_coin' => 2,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission8',
            'name' => 'Pusaka Ganda',
            'effect' => 'Miliki minimal 2 kartu Special di tangan.',
            'point_or_coin' => 4,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission9',
            'name' => 'Strategi Jitu',
            'effect' => 'Berhasil menggunakan 2 kartu Action.',
            'point_or_coin' => 2,
        ]);

        Card::create([
            'category_id' => $mission->id,
            'target_name' => 'Mission10',
            'name' => 'Perburuan Harta',
            'effect' => 'Berhasil mengambil atau memiliki kartu Special.',
            'point_or_coin' => 3,
        ]);

        // 3. Seed Sinopsis & Game Guide
        GameGuide::insert([
            [
                'section' => 'Sinopsis',
                'title' => 'Legenda Penguasa Lautan',
                'content' => "Di balik luasnya lautan, tersembunyi pulau-pulau misterius yang menyimpan lima artefak legendaris. Para kapten berlayar dengan koin dan strategi untuk menjelajah, bertarung, dan memburu artefak.\nKonon ketika kelima artefak ditemukan, kapten dengan poin tertinggi dinobatkan sebagai Penguasa Lautan.\nPemenangnya bukanlah yang paling cepat sampai garis finish, melainkan kapten yang mengumpulkan harta dan semua artefak terbanyak di akhir permainan.",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'Setup',
                'title' => 'Persiapan Awal Permainan',
                'content' => "Setiap pemain memilih pion kapal, memperoleh 5 koin dan 3 kartu Action secara acak. Lima token harta karun ditempatkan sebelum permainan.",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'Movement',
                'title' => 'Aturan Pergerakan Pion',
                'content' => "- Pemain memulai giliran dengan melempar satu dadu pergerakan.\n- Angka yang muncul pada dadu menentukan jumlah langkah yang harus ditempuh oleh pion kapal.\n- Pemain wajib menggerakkan pion sesuai jumlah angka yang diperoleh dan tidak dapat memilih untuk tetap berada di posisi sebelumnya.\n- Permainan berlangsung secara bergiliran searah jarum jam.\n- Pemain yang melewati titik Start tidak mendapatkan bonus atau koin tambahan.\n- Efek checkpoint hanya berlaku apabila pemain berhenti tepat pada posisi checkpoint.\n- Jika pemain berhenti tepat pada checkpoint, efek checkpoint harus diselesaikan sebelum gilirannya berakhir.",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'Checkpoints',
                'title' => 'Jenis-Jenis Checkpoint & Garis Start',
                'content' => "A. Payment Checkpoint: Wajib membayar koin sesuai angka di papan (jika kurang, bayar semua sisa koin) lalu mundur ke checkpoint terakhir tanpa memicu efeknya lagi.\nB. Parchment Checkpoint: Ambil 1 kartu Misi acak. Jika selesai, klaim hadiah lalu buang kartunya.\nC. Treasure Checkpoint: Ambil token Harta Karun di papan dan tarik 1 kartu Special secara acak.\nD. Start Line: Berhenti di Garis Start tidak memicu Battle. Melewati Garis Start mendapat +1 koin dari bank.",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'Scoring',
                'title' => 'Rumus Skor & Penentuan Penguasa Lautan',
                'content' => "Total Poin = Sisa Koin + (Jumlah Artefak × 5) + Poin Tambahan − Poin Pengurangan.\nPemain dengan total poin tertinggi dinobatkan sebagai Penguasa Lautan. Jika skor tertinggi seri, dilakukan Battle satu lawan satu searah jarum jam hingga tersisa satu pemenang.",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'Battle',
                'title' => 'Mekanisme Battle dan Perebutan Hadiah',
                'content' => "Battle merupakan mekanisme pertarungan antar pemain untuk menentukan pemenang dan memperebutkan hadiah.

                Kondisi Terjadinya Battle

                Battle terjadi apabila seorang pemain berhenti tepat pada posisi yang sedang ditempati pemain lain. Pemain yang hanya melewati posisi tersebut tidak perlu melakukan Battle.

                Pemain yang lebih dahulu menempati posisi tersebut menjadi juara bertahan, sedangkan pemain yang baru datang menjadi penantang. Jika terdapat beberapa pemain pada posisi yang sama, penantang hanya perlu melawan juara bertahan. Pemenang Battle selanjutnya menjadi juara bertahan di posisi tersebut.

                Mekanisme Battle

                Battle dilakukan menggunakan dadu digital melalui fitur Augmented Reality (AR) dengan ketentuan berikut:
                1. Penantang melempar dadu Battle terlebih dahulu.
                2. Jika penantang mendapatkan simbol Bom, penantang langsung memenangkan Battle tanpa perlu melakukan lemparan dari juara bertahan.
                3. Jika penantang mendapatkan angka biasa (1–5), juara bertahan harus melempar dadu Battle.
                4. Jika juara bertahan mendapatkan simbol Bom, juara bertahan langsung memenangkan Battle.
                5. Jika kedua pemain mendapatkan angka yang sama, kedua pemain harus mengulang lemparan hingga diperoleh pemenang.

                Hadiah Battle

                Pemenang Battle berhak memilih salah satu dari dua hadiah berikut:

                1. Mengambil Koin
                Pemenang dapat mengambil maksimal tiga koin dari pemain yang kalah. Jika jumlah koin pemain yang kalah kurang dari tiga, pemenang hanya dapat mengambil koin yang tersedia.

                2. Mengambil Kartu
                Pemenang dapat mengambil satu kartu dari koleksi pemain yang kalah. Pemenang boleh memilih jenis kartu yang ingin diambil, yaitu Action, Special, atau Artefak, tetapi tidak diperbolehkan melihat isi kartu sebelum mengambilnya.

                Kartu yang diperoleh melalui Battle langsung menjadi milik pemenang dan dapat digunakan sesuai ketentuan masing-masing kartu. Kartu Action dan Special dapat langsung digunakan pada giliran yang sama apabila persyaratan penggunaannya terpenuhi. Sementara itu, Artefak yang diperoleh langsung menjadi milik pemenang dan diperhitungkan dalam skor akhir.

                Perlindungan Harta

                Pemain yang kalah dapat menggunakan kartu Action Kalah dalam Pertarungan, Harta Tetap Amanuntuk melindungi seluruh koin dan kartu yang dimilikinya. Jika kartu tersebut digunakan, pemenang Battle tidak memperoleh hadiah apa pun.",
                'created_at' => now(),
                'updated_at' => now(),

            ],
            [

                'section' => 'Cards',
                'title' => 'Jenis dan Fungsi Kartu',
                'content' => "Mission Cards (Kartu Misi)

                Kartu Misi berisi tantangan yang harus diselesaikan pemain dalam batas waktu tertentu untuk memperoleh hadiah berupa Koin atau Artefak.

                Action Cards (Kartu Aksi)

                Kartu Aksi memberikan pemain kemampuan untuk melakukan serangan maupun pertahanan yang dapat memengaruhi jalannya permainan. Setiap kartu hanya dapat digunakan satu kali.

                Special Cards (Kartu Spesial)

                Kartu Spesial memberikan efek khusus yang dapat membantu pemain selama permainan atau memengaruhi perolehan skor akhir.

                Artefact Cards (Kartu Artefak)

                Kartu Artefak merepresentasikan lima benda pusaka yang menjadi bagian dari petualangan VOYAGERS. Setiap Artefak memiliki nilai sebesar 5 poin dalam penghitungan skor akhir.",
                'created_at' => now(),
                'updated_at' => now(),

            ],
        ]);
    }
}