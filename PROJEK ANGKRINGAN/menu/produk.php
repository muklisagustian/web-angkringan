<?php
// File: produk.php
// Fungsi-fungsi untuk mengelola produk

require_once 'config.php';

// Fungsi untuk menampilkan semua produk
function get_all_produk() {
    global $conn;
    
    $sql = "SELECT p.*, k.nama_kategori 
            FROM produk p 
            JOIN kategori k ON p.id_kategori = k.id_kategori 
            ORDER BY p.created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}

// Fungsi untuk menampilkan produk berdasarkan ID
function get_produk_by_id($id_produk) {
    global $conn;
    
    $id_produk = clean_input($id_produk);
    $sql = "SELECT p.*, k.nama_kategori 
            FROM produk p 
            JOIN kategori k ON p.id_kategori = k.id_kategori 
            WHERE p.id_produk = $id_produk";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Fungsi untuk menampilkan produk berdasarkan kategori
function get_produk_by_kategori($id_kategori) {
    global $conn;
    
    $id_kategori = clean_input($id_kategori);
    $sql = "SELECT * FROM produk WHERE id_kategori = $id_kategori AND status = 'tersedia'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}

// Fungsi untuk menambah produk baru
function tambah_produk($data) {
    global $conn;
    
    $id_kategori = clean_input($data['id_kategori']);
    $nama_produk = clean_input($data['nama_produk']);
    $deskripsi = clean_input($data['deskripsi']);
    $harga = clean_input($data['harga']);
    $stok = clean_input($data['stok']);
    $status = clean_input($data['status']);
    $gambar = isset($data['gambar']) ? clean_input($data['gambar']) : '';
    
    $sql = "INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga, gambar, stok, status) 
            VALUES ($id_kategori, '$nama_produk', '$deskripsi', $harga, '$gambar', $stok, '$status')";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    }
    return false;
}

// Fungsi untuk update produk
function update_produk($id_produk, $data) {
    global $conn;
    
    $id_produk = clean_input($id_produk);
    $id_kategori = clean_input($data['id_kategori']);
    $nama_produk = clean_input($data['nama_produk']);
    $deskripsi = clean_input($data['deskripsi']);
    $harga = clean_input($data['harga']);
    $stok = clean_input($data['stok']);
    $status = clean_input($data['status']);
    
    $sql = "UPDATE produk SET 
            id_kategori = $id_kategori,
            nama_produk = '$nama_produk',
            deskripsi = '$deskripsi',
            harga = $harga,
            stok = $stok,
            status = '$status'
            WHERE id_produk = $id_produk";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    }
    return false;
}

// Fungsi untuk hapus produk
function hapus_produk($id_produk) {
    global $conn;
    
    $id_produk = clean_input($id_produk);
    $sql = "DELETE FROM produk WHERE id_produk = $id_produk";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    }
    return false;
}

// Fungsi untuk mencari produk
function cari_produk($keyword) {
    global $conn;
    
    $keyword = clean_input($keyword);
    $sql = "SELECT p.*, k.nama_kategori 
            FROM produk p 
            JOIN kategori k ON p.id_kategori = k.id_kategori 
            WHERE p.nama_produk LIKE '%$keyword%' 
            OR p.deskripsi LIKE '%$keyword%'
            OR k.nama_kategori LIKE '%$keyword%'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}
?>