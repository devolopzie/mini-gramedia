<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageBook;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = BookCategory::pluck('id', 'name');
        $packages = SubscriptionPackage::pluck('id', 'name');

        $coverDir = public_path('covers');
        if (!File::exists($coverDir)) {
            File::makeDirectory($coverDir, 0755, true);
        }

        $books = [
            [
                'title'        => 'Laskar Pelangi',
                'writer'       => 'Andrea Hirata',
                'publisher'    => 'Bentang Pustaka',
                'language'     => 'Indonesia',
                'price'        => 89000,
                'release_date' => '2005-09-01',
                'page_of_book' => 529,
                'category'     => 'Fiksi & Novel',
                'packages'     => ['FICTION', 'PREMIUM'],
                'accent'       => ['#f97316', '#ea580c'],
                'description'  => '<p>Kisah inspiratif sepuluh anak Belitung dari keluarga sederhana yang berjuang menuntut ilmu di SD Muhammadiyah dengan semangat dan persahabatan yang luar biasa.</p>',
            ],
            [
                'title'        => 'Bumi Manusia',
                'writer'       => 'Pramoedya Ananta Toer',
                'publisher'    => 'Lentera Dipantara',
                'language'     => 'Indonesia',
                'price'        => 95000,
                'release_date' => '1980-08-25',
                'page_of_book' => 535,
                'category'     => 'Fiksi & Novel',
                'packages'     => ['FICTION', 'PREMIUM'],
                'accent'       => ['#b45309', '#78350f'],
                'description'  => '<p>Novel sejarah klasik yang mengisahkan perjalanan Minke, seorang pribumi terpelajar di era kolonial Hindia Belanda yang memperjuangkan martabat dan keadilan.</p>',
            ],
            [
                'title'        => 'Atomic Habits',
                'writer'       => 'James Clear',
                'publisher'    => 'Gramedia Pustaka Utama',
                'language'     => 'Indonesia',
                'price'        => 108000,
                'release_date' => '2019-09-16',
                'page_of_book' => 352,
                'category'     => 'Pengembangan Diri',
                'packages'     => ['NON-FICTION', 'PREMIUM'],
                'accent'       => ['#0f766e', '#115e59'],
                'description'  => '<p>Panduan praktis membangun kebiasaan baik dan menghentikan kebiasaan buruk melalui perubahan kecil sebesar 1% setiap hari yang menghasilkan dampak luar biasa.</p>',
            ],
            [
                'title'        => 'Filosofi Teras',
                'writer'       => 'Henry Manampiring',
                'publisher'    => 'Penerbit Buku Kompas',
                'language'     => 'Indonesia',
                'price'        => 98000,
                'release_date' => '2018-11-26',
                'page_of_book' => 346,
                'category'     => 'Pengembangan Diri',
                'packages'     => ['NON-FICTION', 'PREMIUM'],
                'accent'       => ['#eab308', '#a16207'],
                'description'  => '<p>Pengantar filsafat Stoisisme kuno yang dikemas relevan dan ringan untuk membantu generasi modern mengatasi kecemasan, overthinking, dan emosi negatif.</p>',
            ],
            [
                'title'        => 'The Psychology of Money',
                'writer'       => 'Morgan Housel',
                'publisher'    => 'Baca',
                'language'     => 'Indonesia',
                'price'        => 85000,
                'release_date' => '2021-12-01',
                'page_of_book' => 268,
                'category'     => 'Bisnis & Keuangan',
                'packages'     => ['NON-FICTION', 'PREMIUM'],
                'accent'       => ['#15803d', '#166534'],
                'description'  => '<p>19 cerita pendek yang mengeksplorasi cara manusia berpikir tentang uang, kekayaan, keserakahan, dan kebahagiaan dalam pengambilan keputusan finansial.</p>',
            ],
            [
                'title'        => 'Dasar Literasi Keuangan Pemula',
                'writer'       => 'Raka Pratama',
                'publisher'    => 'Elex Media Komputindo',
                'language'     => 'Indonesia',
                'price'        => 0,
                'release_date' => '2024-03-10',
                'page_of_book' => 180,
                'category'     => 'Bisnis & Keuangan',
                'packages'     => ['NON-FICTION', 'PREMIUM'],
                'accent'       => ['#059669', '#047857'],
                'description'  => '<p>E-book gratis untuk pelajar dan pekerja muda yang ingin memahami pengelolaan anggaran bulanan, dana darurat, dan dasar investasi dengan aman.</p>',
            ],
            [
                'title'        => 'Clean Code: Seni Menulis Kode Rapi',
                'writer'       => 'Robert C. Martin',
                'publisher'    => 'Informatika Press',
                'language'     => 'Indonesia',
                'price'        => 145000,
                'release_date' => '2022-05-15',
                'page_of_book' => 464,
                'category'     => 'Teknologi & Pemrograman',
                'packages'     => ['TECH & SCIENCE', 'PREMIUM'],
                'accent'       => ['#2563eb', '#1d4ed8'],
                'description'  => '<p>Referensi wajib bagi software engineer untuk menulis kode yang mudah dibaca, terstruktur, mudah diuji, dan tahan lama dalam proyek skala kecil maupun besar.</p>',
            ],
            [
                'title'        => 'Panduan Praktis Laravel Modern',
                'writer'       => 'Dimas Saputra',
                'publisher'    => 'Komunitas Web ID',
                'language'     => 'Indonesia',
                'price'        => 0,
                'release_date' => '2025-01-20',
                'page_of_book' => 240,
                'category'     => 'Teknologi & Pemrograman',
                'packages'     => ['TECH & SCIENCE', 'PREMIUM'],
                'accent'       => ['#dc2626', '#991b1b'],
                'description'  => '<p>Panduan gratis membangun aplikasi web full-stack menggunakan Laravel modern, mulai dari routing, Eloquent ORM, autentikasi, hingga integrasi payment gateway.</p>',
            ],
            [
                'title'        => 'Sapiens: Riwayat Singkat Umat Manusia',
                'writer'       => 'Yuval Noah Harari',
                'publisher'    => 'Kepustakaan Populer Gramedia',
                'language'     => 'Indonesia',
                'price'        => 125000,
                'release_date' => '2017-09-12',
                'page_of_book' => 525,
                'category'     => 'Sejarah & Biografi',
                'packages'     => ['NON-FICTION', 'PREMIUM'],
                'accent'       => ['#7c3aed', '#5b21b6'],
                'description'  => '<p>Menelusuri perjalanan Homo sapiens dari zaman batu hingga era modern melalui Revolusi Kognitif, Revolusi Pertanian, dan Revolusi Ilmiah.</p>',
            ],
            [
                'title'        => 'Pengantar Astronomi & Kosmos',
                'writer'       => 'Nadia Kusuma',
                'publisher'    => 'Pustaka Sains Nusantara',
                'language'     => 'Indonesia',
                'price'        => 0,
                'release_date' => '2024-08-17',
                'page_of_book' => 210,
                'category'     => 'Sains & Pengetahuan',
                'packages'     => ['TECH & SCIENCE', 'PREMIUM'],
                'accent'       => ['#0284c7', '#0f172a'],
                'description'  => '<p>Buku pengantar gratis yang mengajak pembaca mengenal tata surya, galaksi, lubang hitam, dan fenomena langit malam dengan bahasa yang mudah dipahami.</p>',
            ],
        ];

        foreach ($books as $data) {
            $categoryId = $categories[$data['category']] ?? BookCategory::firstOrCreate(['name' => $data['category']])->id;
            $slug = Str::slug($data['title']);
            $coverRelativePath = "covers/{$slug}.svg";
            $coverFullPath = public_path($coverRelativePath);

            if (!File::exists($coverFullPath)) {
                $svg = $this->generateCoverSvg(
                    $data['title'],
                    $data['writer'],
                    $data['category'],
                    $data['accent'][0],
                    $data['accent'][1]
                );
                File::put($coverFullPath, $svg);
            }

            $book = Book::updateOrCreate(
                ['title' => $data['title']],
                [
                    'cover'            => $coverRelativePath,
                    'price'            => $data['price'],
                    'description'      => $data['description'],
                    'language'         => $data['language'],
                    'publisher'        => $data['publisher'],
                    'writer'           => $data['writer'],
                    'release_date'     => $data['release_date'],
                    'page_of_book'     => $data['page_of_book'],
                    'book_category_id' => $categoryId,
                ]
            );

            foreach ($data['packages'] as $packageName) {
                $packageId = $packages[$packageName] ?? null;
                if ($packageId) {
                    SubscriptionPackageBook::firstOrCreate([
                        'book_id'                 => $book->id,
                        'subscription_package_id' => $packageId,
                    ]);
                }
            }
        }
    }

    private function generateCoverSvg(
        string $title,
        string $writer,
        string $category,
        string $colorStart,
        string $colorEnd
    ): string {
        $safeCategory = htmlspecialchars(strtoupper($category), ENT_XML1, 'UTF-8');
        $safeWriter = htmlspecialchars($writer, ENT_XML1, 'UTF-8');

        $words = explode(' ', $title);
        $lines = [];
        $current = '';
        foreach ($words as $word) {
            if (strlen($current . ' ' . $word) <= 18) {
                $current = trim($current . ' ' . $word);
            } else {
                if ($current !== '') {
                    $lines[] = $current;
                }
                $current = $word;
            }
        }
        if ($current !== '') {
            $lines[] = $current;
        }
        $lines = array_slice($lines, 0, 4);

        $titleSvg = '';
        $y = 175;
        foreach ($lines as $line) {
            $safeLine = htmlspecialchars($line, ENT_XML1, 'UTF-8');
            $titleSvg .= "<text x=\"36\" y=\"{$y}\" fill=\"#ffffff\" font-family=\"Segoe UI, Arial, sans-serif\" font-size=\"28\" font-weight=\"700\">{$safeLine}</text>\n";
            $y += 38;
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="540" viewBox="0 0 400 540">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$colorStart}" />
      <stop offset="100%" stop-color="{$colorEnd}" />
    </linearGradient>
  </defs>
  <rect width="400" height="540" rx="16" fill="url(#bg)" />
  <circle cx="350" cy="70" r="110" fill="rgba(255,255,255,0.08)" />
  <circle cx="40" cy="480" r="130" fill="rgba(255,255,255,0.06)" />
  <rect x="36" y="42" width="328" height="32" rx="16" fill="rgba(255,255,255,0.18)" />
  <text x="52" y="63" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="600" letter-spacing="1">{$safeCategory}</text>
  {$titleSvg}
  <line x1="36" y1="430" x2="364" y2="430" stroke="rgba(255,255,255,0.28)" stroke-width="1.5" />
  <text x="36" y="468" fill="rgba(255,255,255,0.92)" font-family="Segoe UI, Arial, sans-serif" font-size="18" font-weight="500">{$safeWriter}</text>
  <text x="36" y="500" fill="rgba(255,255,255,0.65)" font-family="Segoe UI, Arial, sans-serif" font-size="12" letter-spacing="1.5">MINI GRAMEDIA E-BOOK</text>
</svg>
SVG;
    }
}
