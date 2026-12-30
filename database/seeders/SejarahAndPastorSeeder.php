<?php

namespace Database\Seeders;

use App\Models\Pastor;
use App\Models\PastorPelayanan;
use App\Models\SejarahParoki;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SejarahAndPastorSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $sejarahs = [
            [
                'tahun' => '9 Agustus 1932',
                'judul_peristiwa' => 'Hari Jadi Paroki Wonosobo',
                'deskripsi' => 'Rm. Dr. C. Damman, MSC tiba di Wonosobo; tanggal ini ditetapkan sebagai hari jadi Paroki Santo Paulus Wonosobo.',
                'urutan' => 1,
            ],
            [
                'tahun' => '9 Desember 1934',
                'judul_peristiwa' => 'Pemberkatan Gedung Gereja Baru',
                'deskripsi' => 'Gedung gereja baru diberkati oleh Mgr. Visser, MSC.',
                'urutan' => 2,
            ],
            [
                'tahun' => '1937',
                'judul_peristiwa' => 'Karya Suster Darah Mulia di Banjarnegara',
                'deskripsi' => 'Para Suster Darah Mulia menetap di Banjarnegara (utara makam pahlawan) dan mulai berkarya pada sekolah di sebelah utara gereja sekarang.',
                'urutan' => 3,
            ],
            [
                'tahun' => '7 Februari 1939',
                'judul_peristiwa' => 'Pemberkatan Lembaga Anak Tunarungu (Suster PMY)',
                'deskripsi' => 'Cita-cita Mgr. Visser, MSC terwujud melalui pemberkatan Lembaga Anak Tuna Rungu di bawah asuhan para Suster PMY.',
                'urutan' => 4,
            ],
            [
                'tahun' => '8 April 1940',
                'judul_peristiwa' => 'Rm. Dr. C. Damman, MSC Pindah Tugas ke Banjarnegara',
                'deskripsi' => 'Rm. Dr. C. Damman, MSC diutus menjadi pastor pertama di Banjarnegara dengan tugas khusus tetap mendampingi pendidikan agama anak tunarungu di Wonosobo.',
                'urutan' => 5,
            ],
            [
                'tahun' => '1942',
                'judul_peristiwa' => 'Masa Interniran Pendudukan Jepang',
                'deskripsi' => 'Seluruh pastor, bruder, dan suster berkebangsaan Belanda diinternir oleh Jepang, menyisakan satu pastor pribumi di Keuskupan Purwokerto, yakni Rm. Th. Padmowidjojo, MSC.',
                'urutan' => 6,
            ],
            [
                'tahun' => '1945',
                'judul_peristiwa' => 'Rm. Th. Padmowidjojo, MSC Menetap di Wonosobo',
                'deskripsi' => 'Rm. Th. Padmowidjojo, MSC mulai menetap dan melayani secara tetap di Wonosobo.',
                'urutan' => 7,
            ],
            [
                'tahun' => '22 Desember 1948',
                'judul_peristiwa' => 'Pengeboman Gereja & Pembumihangusan SR Pius',
                'deskripsi' => 'Gedung gereja dibom Belanda seusai misa pagi hingga sakristi dan pastoran rusak berat; gedung SR Pius dibumihanguskan tentara Indonesia agar tidak diduduki Belanda.',
                'urutan' => 8,
            ],
            [
                'tahun' => '8 Desember 1955',
                'judul_peristiwa' => 'Pendirian SLB/B Don Bosco',
                'deskripsi' => 'Bruder-bruder Caritas (FC) mendirikan karya pendidikan bagi anak tunarungu putra yang kemudian dikenal sebagai SLB/B Don Bosco.',
                'urutan' => 9,
            ],
            [
                'tahun' => '1980 – 1984',
                'judul_peristiwa' => 'Pembangunan Gereja "Joglo Pangrawit Ceblokan"',
                'deskripsi' => 'Pembangunan gedung gereja berarsitektur Jawa Joglo Pangrawit Ceblokan yang memaknai gereja sebagai Garbha Griha (rahim kehidupan) dan inkulturasi budaya Mataraman.',
                'urutan' => 10,
            ],
            [
                'tahun' => '2003',
                'judul_peristiwa' => 'Renovasi Pastoran & Aula Pertemuan',
                'deskripsi' => 'Gedung pastoran di belakang gereja direnovasi menjadi dua lantai: lantai bawah difungsikan sebagai aula pertemuan dan lantai dua sebagai pastoran.',
                'urutan' => 11,
            ],
        ];

        $pastors = [
            ['nama_lengkap' => 'Rm. Dr. C. Damman, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1940, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. J. Burger, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. B. Kockelkoren, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. A. Belderok, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. H. Mannesse, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. A. Grootveld, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. W. Switzar, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. W. Zeegers, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Th. Padmowidjojo, MSC', 'tahun_mulai' => 1945, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. P. Van Bilsen, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. H. Obbens, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Th. Tangelder, MSC', 'tahun_mulai' => 1953, 'tahun_selesai' => 1976, 'keterangan' => 'Periode pelayanan: 1953 – 1957 dan 1961 – 1976.'],
            ['nama_lengkap' => 'Rm. Putu Hardjono, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. J. v.d. Pas, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. M. Pasquarelli, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. A. Wahyabawana, Pr', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. H. Westerkamp, MSC', 'tahun_mulai' => 1932, 'tahun_selesai' => 1969, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. P. Rozemeijer, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1991, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Reksowardojo, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1990, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. T. Wigyosoemarto, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1990, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. W. Kintrup, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1990, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Al. Sukirdi, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 2006, 'keterangan' => 'Periode pelayanan: 1969 – 1990 dan 2004 – 2006.'],
            ['nama_lengkap' => 'Rm. Ign. Hadisiswaya, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 2001, 'keterangan' => 'Periode pelayanan: 1969 – 1990 dan 1999 – 2001.'],
            ['nama_lengkap' => 'Rm. Rb. Siswowiyana, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1999, 'keterangan' => 'Periode pelayanan: 1969 – 1990 dan 1996 – 1999.'],
            ['nama_lengkap' => 'Rm. St. Sumpono, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1990, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Y. Sumarsono, MSC', 'tahun_mulai' => 1969, 'tahun_selesai' => 1990, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. A. Ardiatmono, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Untung, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Sujono, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Paul Hendro, Pr', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Widi Hargono, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Suparmanto, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Siswanto, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Lasono W., MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Soekmana, MSC', 'tahun_mulai' => 1990, 'tahun_selesai' => 2007, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. St. Sumpana, MSC', 'tahun_mulai' => 2008, 'tahun_selesai' => 2009, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. M. Yatno Yuwono, MSC', 'tahun_mulai' => 2009, 'tahun_selesai' => 2013, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Petrus Wastono, MSC', 'tahun_mulai' => 2011, 'tahun_selesai' => 2012, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Phillipus Seno Dewantoro, MSC', 'tahun_mulai' => 2012, 'tahun_selesai' => 2016, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Thomas A. Wibowo, MSC', 'tahun_mulai' => 2013, 'tahun_selesai' => 2015, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Yosef Doni Srisadono, MSC', 'tahun_mulai' => 2014, 'tahun_selesai' => 2022, 'keterangan' => 'Periode pelayanan: 2014 – 2017 dan 2018 – 2022.'],
            ['nama_lengkap' => 'Rm. Aloysius Endro Wignyoseputra, MSC', 'tahun_mulai' => 2016, 'tahun_selesai' => 2018, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Theodorus Yuliono Prasetyo Adi, MSC', 'tahun_mulai' => 2017, 'tahun_selesai' => 2022, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Yohanes Wahyu Hersanto, MSC', 'tahun_mulai' => 2018, 'tahun_selesai' => 2020, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Christian Florentinus Luly, MSC', 'tahun_mulai' => 2020, 'tahun_selesai' => 2022, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Paulus Praptanda, MSC', 'tahun_mulai' => 2022, 'tahun_selesai' => 2023, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Matius Widyolestari, MSC', 'tahun_mulai' => 2022, 'tahun_selesai' => null, 'keterangan' => null],
            ['nama_lengkap' => 'Rm. Paulus Edi Nugroho, MSC', 'tahun_mulai' => 2023, 'tahun_selesai' => null, 'keterangan' => null],
        ];

        DB::transaction(function () use ($sejarahs, $pastors, $now) {
            SejarahParoki::query()->delete();
            PastorPelayanan::query()->delete();
            Pastor::query()->delete();

            SejarahParoki::insert(array_map(fn (array $item) => [
                'tahun' => $item['tahun'],
                'judul_peristiwa' => $item['judul_peristiwa'],
                'deskripsi' => $item['deskripsi'],
                'foto' => null,
                'urutan' => $item['urutan'],
                'created_at' => $now,
                'updated_at' => $now,
            ], $sejarahs));

            $pastorRows = [];
            foreach ($pastors as $idx => $item) {
                $pastorRows[] = [
                    'nama_lengkap' => $item['nama_lengkap'],
                    'gelar_sebutan' => 'Romo',
                    'tahbisan_date' => null,
                    'tahun_mulai' => $item['tahun_mulai'],
                    'tahun_selesai' => $item['tahun_selesai'],
                    'foto' => null,
                    'keterangan' => $item['keterangan'],
                    'urutan' => $idx + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            Pastor::insert($pastorRows);
        });
    }
}
