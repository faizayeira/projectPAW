public function run(): void
{
    Category::firstOrCreate(
        ['name' => 'Croissant'],
        [
            'description' => 'pastry berlapis mentega berbentuk bulan sabit dengan tekstur luar yang renyah
            dan bagian dalam yang lembut serta berongga.',
            'is_active' => true,
        ]
    );
}