import os

base_dir = "C:/xampp/htdocs/G2025/resources/views/public"
pages = {
    "beranda.blade.php": "Beranda",
    "mahasiswa.blade.php": "Mahasiswa",
    "organisasi.blade.php": "Organisasi",
    "jadwal.blade.php": "Jadwal",
    "tugas.blade.php": "Tugas",
    "pengumuman.blade.php": "Pengumuman",
    "galeri.blade.php": "Galeri"
}

for filename, title in pages.items():
    filepath = os.path.join(base_dir, filename)
    if os.path.exists(filepath):
        with open(filepath, 'r') as f:
            content = f.read()
        content = content.replace('<x-public-layout>', f'<x-public-layout title="{title}">')
        with open(filepath, 'w') as f:
            f.write(content)
        print(f"Updated {filename}")
