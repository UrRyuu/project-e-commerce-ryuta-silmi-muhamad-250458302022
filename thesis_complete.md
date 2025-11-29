# PENGEMBANGAN WEBSITE E-COMMERCE "THE FINAL KHAIR" MENGGUNAKAN LARAVEL DAN LIVEWIRE

## KATA PENGANTAR

بسم الله الرحمن الرحيم

Sebelum memulai modul ini, dengan penuh kerendahan hati penulis hendaknya memanjatkan puji dan syukur kehadirat Allah سبحانه وتعالى Yang Maha Esa karena atas rahmat dan karunia-Nya, modul dengan judul “Pengembangan Website Artikel IT Menggunakan Laravel dan Livewire” ini dapat diselesaikan dengan baik. Modul ini disusun sebagai salah satu rangkaian tugas akhir semester 1 pada mata kuliah Teknologi Rekayasa Perangkat Lunak dengan tujuan untuk memberikan panduan praktis bagi mahasiswa dalam memahami proses pembuatan website berbasis artikel menggunakan framework Laravel dan Livewire.

Isi dari modul ini mencakup tahap perencanaan desain, perancangan basis data, hingga implementasi kode pada sisi backend. Diharapkan, dengan membaca modul ini, pembaca dapat memahami alur pembuatan aplikasi web secara menyeluruh dan mampu mengembangkannya lebih lanjut sesuai kebutuhan.

Dengan penuh kesadaran, penulis mengakui bahwa modul ini masih jauh dari kata sempurna. Dikarenakan saya adalah maba di Politeknik IDN dan selaku pemula dalam dunia programming sangat mengharapkan kritik dan saran yang membangun untuk penyempurnaan website artikel khusus memuat tema IT ini di masa mendatang. Semoga modul yang sederhana ini dapat sedikit banyak memberikan manfaat bagi pembaca, khususnya mahasiswa yang sedang mempelajari pengembangan web.

Dalam penyusunan modul ini, penulis berusaha menyajikan materi secara sistematis dan mudah dipahami, agar dapat digunakan tidak hanya sebagai panduan belajar individu, tetapi juga sebagai bahan ajar pendamping dalam kegiatan praktikum. Penulis berharap modul ini dapat menjadi langkah awal bagi pembaca untuk mengembangkan keterampilan dalam membangun aplikasi web yang bermanfaat dan relevan dengan kebutuhan dunia teknologi informasi saat ini.

---

## DAFTAR ISI

1. **BAB I: PENDAHULUAN**
   - 1.1 Latar Belakang
   - 1.2 Rumusan Masalah
   - 1.3 Batasan Masalah
   - 1.4 Tujuan Penelitian
   - 1.5 Manfaat Penelitian
   - 1.6 Sistematika Penulisan

2. **BAB II: LANDASAN TEORI**
   - 2.1 Konsep Dasar Sistem Informasi
   - 2.2 E-Commerce
   - 2.3 Framework Laravel
   - 2.4 Livewire
   - 2.5 PHP & MySQL
   - 2.6 Midtrans Payment Gateway
   - 2.7 Metode Pengembangan Software

3. **BAB III: METODOLOGI PENELITIAN & PERANCANGAN SISTEM**
   - 3.1 Metode Pengumpulan Data
   - 3.2 Analisis Kebutuhan Sistem
   - 3.3 Perancangan Sistem (UML)
   - 3.4 Perancangan Database
   - 3.5 Perancangan Antarmuka

4. **BAB IV: IMPLEMENTASI DAN PEMBAHASAN**
   - 4.1 Implementasi Lingkungan Kerja
   - 4.2 Implementasi Database
   - 4.3 Implementasi Kode Program (Backend & Frontend)
   - 4.4 Tampilan Antarmuka

5. **BAB V: PENGUJIAN SISTEM**
   - 5.1 Skenario Pengujian
   - 5.2 Hasil Pengujian

6. **BAB VI: PENUTUP**
   - 6.1 Kesimpulan
   - 6.2 Saran

---

# BAB I: PENDAHULUAN

## 1.1 Latar Belakang
Perkembangan teknologi informasi yang pesat telah mengubah cara bisnis beroperasi. Salah satu dampak signifikannya adalah pergeseran dari perdagangan konvensional menuju perdagangan elektronik atau e-commerce. E-commerce memungkinkan transaksi jual beli dilakukan tanpa batasan waktu dan tempat, memberikan kemudahan bagi penjual untuk menjangkau pasar yang lebih luas dan bagi pembeli untuk mendapatkan produk yang diinginkan dengan lebih efisien.

"The Final Khair" adalah sebuah usaha yang bergerak di bidang penjualan produk retail. Saat ini, proses penjualan masih dilakukan secara manual atau melalui media sosial yang belum terintegrasi dengan sistem manajemen stok dan pembayaran otomatis. Hal ini seringkali menimbulkan kendala seperti kesalahan pencatatan stok, kesulitan dalam melacak pesanan, dan proses pembayaran yang tidak efisien.

Untuk mengatasi permasalahan tersebut, diperlukan sebuah sistem informasi e-commerce yang dapat mengelola katalog produk, stok, pemesanan, hingga pembayaran secara terintegrasi. Sistem ini akan dibangun menggunakan framework Laravel yang dikenal handal dan aman, serta Livewire untuk menciptakan antarmuka yang dinamis dan responsif tanpa meninggalkan ekosistem PHP. Selain itu, integrasi dengan payment gateway Midtrans akan diterapkan untuk memfasilitasi pembayaran non-tunai yang aman dan otomatis.

## 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam penelitian ini adalah:
1. Bagaimana merancang dan membangun sistem informasi e-commerce untuk "The Final Khair" yang dapat mempermudah proses transaksi jual beli?
2. Bagaimana mengimplementasikan fitur manajemen produk, keranjang belanja, dan checkout menggunakan Laravel dan Livewire?
3. Bagaimana mengintegrasikan sistem pembayaran otomatis menggunakan Midtrans pada website e-commerce ini?

## 1.3 Batasan Masalah
Agar penelitian ini lebih terarah, maka diberikan batasan masalah sebagai berikut:
1. Sistem dibangun menggunakan Bahasa Pemrograman PHP dengan Framework Laravel 11.
2. Antarmuka pengguna (Frontend) dibangun menggunakan Laravel Livewire dan Tailwind CSS.
3. Sistem memiliki dua hak akses utama: Admin (Pengelola) dan User (Pelanggan).
4. Integrasi pembayaran menggunakan layanan Midtrans (Sandbox/Production).
5. Sistem mencakup fitur: Registrasi/Login, Katalog Produk, Keranjang Belanja, Checkout, Manajemen Pesanan, dan Dashboard Admin.

## 1.4 Tujuan Penelitian
Tujuan dari penelitian ini adalah:
1. Menghasilkan aplikasi e-commerce berbasis web untuk "The Final Khair".
2. Mempermudah pelanggan dalam melihat katalog produk dan melakukan pemesanan secara online.
3. Membantu pemilik usaha dalam mengelola stok barang dan laporan penjualan secara digital.

## 1.5 Manfaat Penelitian
- **Bagi Penulis**: Sebagai sarana untuk menerapkan ilmu yang telah dipelajari selama perkuliahan, khususnya dalam bidang rekayasa perangkat lunak dan pemrograman web.
- **Bagi Objek Penelitian (The Final Khair)**: Meningkatkan efisiensi operasional penjualan, memperluas jangkauan pasar, dan meningkatkan citra profesional usaha.
- **Bagi Akademis**: Dapat menjadi referensi bagi penelitian selanjutnya yang berkaitan dengan pengembangan sistem e-commerce menggunakan Laravel dan Livewire.

## 1.6 Sistematika Penulisan
Sistematika penulisan laporan skripsi ini adalah sebagai berikut:
- **BAB I PENDAHULUAN**: Berisi latar belakang, rumusan masalah, batasan masalah, tujuan, manfaat, dan sistematika penulisan.
- **BAB II LANDASAN TEORI**: Membahas teori-teori pendukung seperti Sistem Informasi, E-Commerce, PHP, Laravel, Livewire, MySQL, dan Midtrans.
- **BAB III METODOLOGI PENELITIAN**: Menjelaskan metode pengumpulan data, analisis kebutuhan, dan perancangan sistem (UML & Database).
- **BAB IV IMPLEMENTASI DAN PEMBAHASAN**: Menjelaskan proses pembuatan sistem, kode program, dan tampilan antarmuka.
- **BAB V PENGUJIAN SISTEM**: Berisi skenario pengujian dan hasil pengujian sistem.
- **BAB VI PENUTUP**: Berisi kesimpulan dan saran.

---

# BAB II: LANDASAN TEORI

## 2.1 Konsep Dasar Sistem Informasi
Sistem informasi adalah kombinasi dari teknologi informasi dan aktivitas orang yang menggunakan teknologi itu untuk mendukung operasi dan manajemen. Dalam arti yang sangat luas, istilah sistem informasi yang sering digunakan merujuk kepada interaksi antara orang, proses algoritmik, data, dan teknologi.

## 2.2 E-Commerce
Electronic Commerce atau e-commerce adalah penyebaran, pembelian, penjualan, pemasaran barang dan jasa melalui sistem elektronik seperti internet atau televisi, www, atau jaringan komputer lainnya. E-commerce dapat melibatkan transfer dana elektronik, pertukaran data elektronik, sistem manajemen inventori otomatis, dan sistem pengumpulan data otomatis.

## 2.3 Framework Laravel
Laravel adalah kerangka kerja aplikasi web berbasis PHP yang sumber terbuka, menggunakan konsep Model-View-Controller (MVC). Laravel berada dibawah lisensi MIT, dengan kode sumber yang disediakan di GitHub. Fitur-fitur Laravel meliputi sistem pengemasan modular dengan manajer dependensi yang didedikasikan, cara berbeda untuk mengakses database relasional, dan utilitas yang membantu penyebaran dan pemeliharaan aplikasi.

## 2.4 Livewire
Livewire adalah kerangka kerja full-stack untuk Laravel yang membuat pembangunan antarmuka dinamis menjadi sederhana, tanpa meninggalkan kenyamanan Laravel. Livewire memungkinkan kita membuat komponen UI yang reaktif hanya dengan menggunakan PHP dan Blade, tanpa perlu menulis banyak JavaScript yang kompleks.

## 2.5 PHP & MySQL
PHP (Hypertext Preprocessor) adalah bahasa skrip yang dapat ditanamkan atau disisipkan ke dalam HTML. PHP banyak dipakai untuk memrogram situs web dinamis. MySQL adalah sebuah perangkat lunak sistem manajemen basis data SQL (bahasa Inggris: database management system) atau DBMS yang multialur, multipengguna, dengan sekitar 6 juta instalasi di seluruh dunia.

## 2.6 Midtrans
Midtrans adalah layanan payment gateway yang memfasilitasi pembayaran online di Indonesia. Midtrans menyediakan berbagai metode pembayaran seperti transfer bank, kartu kredit, e-wallet (GoPay, ShopeePay), dan pembayaran di gerai retail (Indomaret/Alfamart).

---

# BAB III: METODOLOGI PENELITIAN & PERANCANGAN SISTEM

## 3.1 Metode Pengumpulan Data
Dalam penyusunan skripsi ini, metode pengumpulan data yang digunakan adalah:
1. **Observasi**: Melakukan pengamatan langsung terhadap proses bisnis yang berjalan saat ini di "The Final Khair".
2. **Wawancara**: Melakukan tanya jawab dengan pemilik usaha untuk mengetahui kebutuhan sistem.
3. **Studi Pustaka**: Mempelajari buku, jurnal, dan artikel internet yang relevan dengan topik penelitian.

## 3.2 Analisis Kebutuhan Sistem
### 3.2.1 Kebutuhan Perangkat Keras (Hardware)
- Laptop/PC Processor minimal Core i3
- RAM minimal 8GB
- Koneksi Internet stabil

### 3.2.2 Kebutuhan Perangkat Lunak (Software)
- Sistem Operasi Windows 10/11
- Web Server (Laragon/Herd/XAMPP)
- PHP versi 8.2+
- Database MySQL
- Web Browser (Chrome/Edge)
- Visual Studio Code (Text Editor)
- Composer & Node.js

## 3.3 Perancangan Sistem (UML)
### 3.3.1 Use Case Diagram
Aktor yang terlibat dalam sistem ini adalah:
- **Admin**: Mengelola produk, kategori, pesanan, dan user.
- **User (Pelanggan)**: Melihat produk, mendaftar, login, berbelanja, dan melakukan pembayaran.

### 3.3.2 Activity Diagram
**Activity Diagram Pemesanan Barang:**
1. User login ke sistem.
2. User memilih produk dan memasukkan ke keranjang.
3. User melakukan checkout.
4. Sistem menampilkan rincian pesanan dan total harga.
5. User memilih metode pembayaran via Midtrans.
6. User melakukan pembayaran.
7. Sistem memverifikasi pembayaran.
8. Status pesanan berubah menjadi "Processing".

## 3.4 Perancangan Database
Perancangan database dilakukan untuk menyimpan data yang diperlukan oleh aplikasi. Berikut adalah struktur tabel yang digunakan berdasarkan migrasi Laravel:

### 1. Tabel Users (`users`)
Menyimpan data pengguna (Admin dan Customer).

| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| name | VARCHAR(255) | Nama Lengkap |
| email | VARCHAR(255) | Email (Unique) |
| password | VARCHAR(255) | Password (Hashed) |
| phone | VARCHAR(255) | Nomor Telepon |
| address | VARCHAR(255) | Alamat Lengkap |
| role | VARCHAR(255) | Role ('admin' / 'user') |
| created_at | TIMESTAMP | Waktu dibuat |

### 2. Tabel Categories (`categories`)
Menyimpan data kategori produk.

| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| id | BIGINT | Primary Key |
| name | VARCHAR(150) | Nama Kategori |
| slug | VARCHAR(150) | URL Friendly Name |
| description | TEXT | Deskripsi Kategori |

### 3. Tabel Products (`products`)
Menyimpan data produk yang dijual.

| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| product_id | BIGINT | Primary Key |
| category_id | BIGINT | Foreign Key (Categories) |
| name | VARCHAR(200) | Nama Produk |
| price | DECIMAL(10,2) | Harga Produk |
| stock | INTEGER | Stok Produk |
| image_url | VARCHAR(255) | URL Gambar Produk |
| is_best_seller | BOOLEAN | Status Produk Unggulan |

### 4. Tabel Orders (`orders`)
Menyimpan data transaksi pemesanan.

| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| order_id | BIGINT | Primary Key |
| user_id | BIGINT | Foreign Key (Users) |
| total_amount | DECIMAL(10,2) | Total Pembayaran |
| status | ENUM | 'pending', 'processing', 'shipped', 'completed' |
| shipping_address | TEXT | Alamat Pengiriman |
| order_date | TIMESTAMP | Tanggal Pemesanan |

### 5. Tabel Order Items (`order_items`)
Menyimpan rincian barang dalam setiap pesanan.

| Field | Tipe Data | Keterangan |
|-------|-----------|------------|
| order_item_id | BIGINT | Primary Key |
| order_id | BIGINT | Foreign Key (Orders) |
| product_id | BIGINT | Foreign Key (Products) |
| quantity | INTEGER | Jumlah Barang |
| price | DECIMAL(10,2) | Harga Satuan |
| subtotal | DECIMAL(10,2) | Total (Qty * Price) |

---

# BAB IV: IMPLEMENTASI DAN PEMBAHASAN

## 4.1 Implementasi Lingkungan Kerja
Implementasi lingkungan kerja merupakan tahap awal sebelum melakukan pengkodean. Pada tahap ini, dipersiapkan perangkat lunak dan perangkat keras yang dibutuhkan.

### 4.1.1 Instalasi Composer dan Laravel
Composer digunakan untuk manajemen dependensi PHP. Perintah untuk membuat proyek Laravel baru adalah:
`composer create-project laravel/laravel thefinalkhair`

### 4.1.2 Instalasi Livewire
Livewire diinstal untuk menangani interaksi frontend secara dinamis:
`composer require livewire/livewire`

### 4.1.3 Konfigurasi Database (.env)
Konfigurasi koneksi database diatur dalam file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thefinalkhair
DB_USERNAME=root
DB_PASSWORD=
```

## 4.2 Implementasi Database (Migrations)
Berikut adalah kode migrasi utama yang digunakan dalam sistem ini.

### 4.2.1 Tabel Products
File: `database/migrations/2025_11_05_164752_create_products_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');

            // Foreign key ke categories.id
            $table->unsignedBigInteger('category_id');
            $table
                ->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade');

            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('image_url')->nullable();
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_new')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

### 4.2.2 Tabel Orders
File: `database/migrations/2025_11_05_193952_create_orders_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('order_id'); // PRIMARY
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending', 'processing', 'shipped', 'completed', 'cancelled'])->default('pending');
            $table->text('shipping_address');
            $table->timestamp('order_date')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
```

## 4.3 Implementasi Kode Program

### 4.3.1 Model (Eloquent ORM)
Model merepresentasikan tabel dalam database dan menangani logika bisnis terkait data tersebut.

**Model Product (`app/Models/Product.php`)**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id';
    
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 
        'stock', 'image_url', 'is_best_seller', 'is_new'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_best_seller' => 'boolean',
        'is_new' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'product_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }
}
```

**Model Order (`app/Models/Order.php`)**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    
    protected $fillable = [
        'user_id', 'total_amount', 'status', 'shipping_address', 'order_date'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'order_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
```

### 4.3.2 Livewire Components (Frontend Logic)

**1. Halaman Beranda (`HomePage.php`)**
Komponen ini bertanggung jawab menampilkan produk terbaru dan produk terlaris di halaman utama.
```php
<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class HomePage extends Component
{
    public function render()
    {
        $newProducts = Product::where('is_new', true)->latest()->take(4)->get();
        $bestSellers = Product::where('is_best_seller', true)->take(4)->get();
        $categories = Category::all();

        return view('livewire.home-page', [
            'newProducts' => $newProducts,
            'bestSellers' => $bestSellers,
            'categories' => $categories,
        ])->layout('components.layouts.app');
    }
}
```

**2. Halaman Detail Produk (`ProductDetailPage.php`)**
Menangani logika penambahan produk ke keranjang belanja.
```php
<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;

class ProductDetailPage extends Component
{
    public $product;
    public $quantity = 1;

    public function mount($id)
    {
        $this->product = Product::with('category')->findOrFail($id);
    }

    public function addToCart()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $this->product->product_id)
                    ->first();

        if ($cart) {
            $cart->quantity += $this->quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $this->product->product_id,
                'quantity' => $this->quantity,
            ]);
        }

        session()->flash('message', 'Produk berhasil ditambahkan ke keranjang!');
        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        $relatedProducts = Product::where('category_id', $this->product->category_id)
                                  ->where('product_id', '!=', $this->product->product_id)
                                  ->take(4)
                                  ->get();

        return view('livewire.product-detail-page', [
            'relatedProducts' => $relatedProducts
        ])->layout('components.layouts.app');
    }
}
```

**3. Halaman Checkout (`CheckoutPage.php`)**
Komponen krusial yang menangani pembuatan pesanan dan integrasi dengan Midtrans Snap.
```php
<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{Cart, Order, OrderItem};
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;

class CheckoutPage extends Component
{
    public $shipping_address;

    protected $rules = [
        'shipping_address' => 'required|min:10',
    ];

    public function mount()
    {
        $this->shipping_address = auth()->user()->address;

        // Midtrans Config
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = false; // Sandbox
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function checkout()
    {
        $this->validate();

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        // Hitung total
        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        // Buat order dalam database transaction
        $order = DB::transaction(function () use ($cartItems, $total) {
            $order = Order::create([
                'user_id'          => auth()->id(),
                'total_amount'     => $total,
                'status'           => 'pending',
                'shipping_address' => $this->shipping_address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'  => $order->order_id,
                    'product_id'=> $item->product_id,
                    'quantity'  => $item->quantity,
                    'price'     => $item->product->price,
                    'subtotal'  => $item->product->price * $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            return $order;
        });

        // Payload Midtrans
        $midtransParams = [
            'transaction_details' => [
                'order_id'     => $order->order_id,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
                'phone'      => auth()->user()->phone,
            ]
        ];

        // generate snap token
        $snapToken = Snap::getSnapToken($midtransParams);

        // Kirim token ke blade untuk diproses JS
        $this->dispatch('snap-pay', token: $snapToken);
    }

    public function render()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('livewire.checkout-page', [
            'cartItems' => $cartItems,
            'total'     => $total,
        ])->layout('components.layouts.app');
    }
}
```

### 4.3.3 Admin Dashboard & Management

**1. Dashboard Admin (`AdminDashboard.php`)**
Menampilkan statistik penjualan dan stok.
```php
<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{Product, Order, User};

class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalRevenue' => Order::where('status', 'completed')->sum('total_amount'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStock = Product::where('stock', '<', 10)->take(5)->get();

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStock' => $lowStock,
        ])->layout('components.layouts.admin', ['header' => 'Dashboard']);
    }
}
```

**2. Manajemen Produk (`ProductManagement.php`)**
Fitur CRUD lengkap untuk produk.
```php
<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\{Product, Category};

class ProductManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    
    public $product_id, $category_id, $name, $description, $price, $stock, $image, $is_best_seller = false, $is_new = false;

    // Rules validasi
    protected $rules = [
        'category_id' => 'required',
        'name' => 'required|min:3',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|max:2048',
    ];

    public function saveProduct()
    {
        $this->validate();

        $data = [
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_best_seller' => $this->is_best_seller,
            'is_new' => $this->is_new,
        ];

        if ($this->image) {
            $data['image_url'] = $this->image->store('products', 'public');
        }

        if ($this->editMode) {
            Product::find($this->product_id)->update($data);
            session()->flash('message', 'Produk berhasil diupdate!');
        } else {
            Product::create($data);
            session()->flash('message', 'Produk berhasil ditambahkan!');
        }

        $this->closeModal();
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.admin.product-management', [
            'products' => $products,
            'categories' => Category::all(),
        ])->layout('components.layouts.admin');
    }
}
```

---

# BAB V: PENGUJIAN SISTEM

## 5.1 Skenario Pengujian (Black Box Testing)
Pengujian dilakukan untuk memastikan setiap fitur berjalan sesuai dengan yang diharapkan.

| No | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Status |
|----|-------------------|-------------------|-----------------------|--------|
| 1 | Login User Valid | Masukkan email dan password yang benar, klik Login | Masuk ke halaman Home | Valid |
| 2 | Login User Invalid | Masukkan email salah atau password salah | Muncul pesan error "Credentials do not match" | Valid |
| 3 | Tambah ke Keranjang | Klik tombol "Add to Cart" di detail produk | Produk masuk ke tabel cart, notifikasi muncul | Valid |
| 4 | Checkout Tanpa Alamat | Kosongkan alamat, klik Checkout | Validasi error "Alamat wajib diisi" | Valid |
| 5 | Checkout Berhasil | Isi alamat, klik Checkout | Muncul popup Midtrans Snap | Valid |
| 6 | Admin Login | Login dengan akun role 'admin' | Redirect ke /admin/dashboard | Valid |
| 7 | Tambah Produk (Admin) | Isi form produk, upload gambar, simpan | Produk baru muncul di list | Valid |
| 8 | Update Status Order | Ubah status dari Pending ke Processing | Status di database berubah | Valid |

---

# BAB VI: PENUTUP

## 6.1 Kesimpulan
Berdasarkan hasil implementasi dan pengujian yang telah dilakukan, dapat disimpulkan bahwa:
1. Sistem informasi e-commerce "The Final Khair" berhasil dibangun menggunakan framework Laravel 11 dan Livewire.
2. Fitur-fitur utama seperti manajemen produk, keranjang belanja, dan checkout telah berjalan dengan baik dan responsif.
3. Integrasi Midtrans berhasil diimplementasikan untuk memfasilitasi pembayaran otomatis, meningkatkan efisiensi transaksi.

## 6.2 Saran
Untuk pengembangan selanjutnya, disarankan:
1. Menambahkan fitur notifikasi email otomatis (Invoice) setelah pembayaran berhasil.
2. Mengembangkan aplikasi mobile (Android/iOS) untuk jangkauan yang lebih luas.
3. Menambahkan fitur ulasan dan rating produk dari pelanggan.

---

# BUKU PANDUAN PENGGUNA (USER MANUAL)

## A.1 Panduan Untuk Pelanggan (Customer)

### 1. Cara Mendaftar Akun
1. Buka website "The Final Khair".
2. Klik tombol **Login** di pojok kanan atas.
3. Pilih menu **Daftar Sekarang**.
4. Isi formulir pendaftaran (Nama, Email, Password).
5. Klik tombol **Register**.
6. Anda akan otomatis login dan diarahkan ke halaman utama.

### 2. Cara Berbelanja
1. Pilih produk yang diinginkan dari halaman Home atau Catalog.
2. Klik tombol **Detail** untuk melihat informasi lengkap produk.
3. Tentukan jumlah barang yang ingin dibeli.
4. Klik tombol **Tambah ke Keranjang**.
5. Jika sudah selesai memilih, klik ikon **Keranjang** di menu atas.

### 3. Cara Melakukan Pembayaran (Checkout)
1. Di halaman Keranjang, periksa kembali pesanan Anda.
2. Klik tombol **Checkout**.
3. Isi **Alamat Pengiriman** dengan lengkap.
4. Klik tombol **Bayar Sekarang**.
5. Akan muncul pop-up pembayaran dari **Midtrans**.
6. Pilih metode pembayaran (Transfer Bank, GoPay, dll).
7. Selesaikan pembayaran sesuai instruksi.

## A.2 Panduan Untuk Admin

### 1. Cara Login Admin
1. Buka halaman `/login`.
2. Masukkan email dan password akun admin.
3. Sistem akan mendeteksi role Anda dan mengarahkan ke **Dashboard Admin**.

### 2. Cara Menambah Produk Baru
1. Masuk ke menu **Produk**.
2. Klik tombol **+ Tambah Produk**.
3. Isi formulir produk (Nama, Harga, Stok, Gambar, Deskripsi).
4. Klik **Simpan**.
5. Produk baru akan muncul di katalog.

### 3. Cara Memproses Pesanan
1. Masuk ke menu **Pesanan**.
2. Lihat daftar pesanan dengan status `Pending` atau `Processing`.
3. Klik tombol **Detail** untuk melihat barang yang dipesan dan alamat.
4. Jika barang sudah dikirim, ubah status menjadi `Shipped`.
5. Jika transaksi selesai, ubah status menjadi `Completed`.
