<?php
// File: menu.php
// Halaman untuk menampilkan menu Angkringan Kito

require_once 'config.php';
require_once 'produk.php';

// Ambil semua produk
$produk_list = get_all_produk();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Angkringan Kito</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .menu-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .menu-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .menu-content {
            padding: 1.5rem;
        }
        
        .menu-kategori {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }
        
        .menu-nama {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin: 0.5rem 0;
        }
        
        .menu-deskripsi {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        
        .menu-harga {
            font-size: 1.3rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .menu-stok {
            font-size: 0.85rem;
            color: #666;
        }
        
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-tersedia {
            background: #d4edda;
            color: #155724;
        }
        
        .status-habis {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🍜 Angkringan Kito</h1>
        <p>Menu Spesial Kami</p>
    </div>
    
    <div class="container">
        <div class="menu-grid">
            <?php if (!empty($produk_list)): ?>
                <?php foreach ($produk_list as $produk): ?>
                    <div class="menu-card">
                        <div class="menu-image">
                            <?php if (!empty($produk['gambar'])): ?>
                                <img src="<?= $produk['gambar'] ?>" alt="<?= $produk['nama_produk'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                🍽️
                            <?php endif; ?>
                        </div>
                        
                        <div class="menu-content">
                            <span class="menu-kategori"><?= $produk['nama_kategori'] ?></span>
                            <h3 class="menu-nama"><?= $produk['nama_produk'] ?></h3>
                            <p class="menu-deskripsi"><?= $produk['deskripsi'] ?></p>
                            
                            <div class="menu-footer">
                                <div>
                                    <div class="menu-harga"><?= format_rupiah($produk['harga']) ?></div>
                                    <div class="menu-stok">Stok: <?= $produk['stok'] ?></div>
                                </div>
                                <span class="status-badge status-<?= $produk['status'] ?>">
                                    <?= ucfirst($produk['status']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada menu tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>