<?php
/** Pencarian global CMS — lintas modul (paket, jadwal, artikel, galeri, FAQ, testimoni, hotel, maskapai, fasilitas, inquiry) */
require_once dirname(__DIR__) . '/app/bootstrap.php';
requireLogin();

$activeMenu = '';
$metaTitle = 'Pencarian — CMS ' . APP_NAME;

$q = trim((string) ($_GET['q'] ?? ''));
if (mb_strlen($q) > 100) {
    $q = mb_substr($q, 0, 100);
}

/* Sumber pencarian: model, kolom yang dicari, kolom judul/sub, dan tautan edit. */
$sumber = [
    ['modul' => 'Paket Umroh',         'icon' => 'inventory_2',    'model' => 'paket',     'link' => 'admin/paket/edit.php',     'judul' => 'nama',              'sub' => 'slug',              'fields' => ['nama', 'slug']],
    ['modul' => 'Jadwal Keberangkatan','icon' => 'flight_takeoff', 'model' => 'jadwal',    'link' => 'admin/jadwal/edit.php',    'judul' => 'nama_paket',        'sub' => 'tanggal_berangkat', 'fields' => ['nama_paket', 'tanggal_berangkat', 'status']],
    ['modul' => 'Artikel & Jurnal',    'icon' => 'edit_note',      'model' => 'artikel',   'link' => 'admin/artikel/edit.php',   'judul' => 'judul',             'sub' => 'slug',              'fields' => ['judul', 'slug']],
    ['modul' => 'Galeri Dokumentasi',  'icon' => 'photo_library',  'model' => 'galeri',    'link' => 'admin/galeri/edit.php',    'judul' => 'judul',             'sub' => 'kategori',          'fields' => ['judul', 'kategori']],
    ['modul' => 'Pertanyaan Umum',     'icon' => 'quiz',           'model' => 'faq',       'link' => 'admin/faq/edit.php',       'judul' => 'pertanyaan',        'sub' => 'jawaban',           'fields' => ['pertanyaan', 'jawaban']],
    ['modul' => 'Testimoni',           'icon' => 'rate_review',    'model' => 'testimoni', 'link' => 'admin/testimoni/edit.php', 'judul' => 'nama',              'sub' => 'asal_kota',         'fields' => ['nama', 'asal_kota', 'teks']],
    ['modul' => 'Hotel & Akomodasi',   'icon' => 'hotel',          'model' => 'hotel',     'link' => 'admin/hotel/edit.php',     'judul' => 'nama',              'sub' => 'kota',              'fields' => ['nama', 'kota', 'kelas']],
    ['modul' => 'Maskapai',            'icon' => 'flight',         'model' => 'maskapai',  'link' => 'admin/maskapai/edit.php',  'judul' => 'nama',              'sub' => '',                  'fields' => ['nama']],
    ['modul' => 'Fasilitas',           'icon' => 'checklist',      'model' => 'fasilitas', 'link' => 'admin/fasilitas/edit.php', 'judul' => 'nama',              'sub' => 'deskripsi',         'fields' => ['nama', 'deskripsi']],
    ['modul' => 'Inquiry & Konsultasi','icon' => 'support_agent',  'model' => 'inquiry',   'link' => 'admin/inquiry/detail.php', 'judul' => 'nama',              'sub' => 'kontak',            'fields' => ['nama', 'kontak', 'email', 'pesan', 'nama_paket']],
];

$groups = [];
$total = 0;
if ($q !== '') {
    foreach ($sumber as $s) {
        $rows = model($s['model'])->getAll();
        $hits = [];
        foreach ($rows as $r) {
            foreach ($s['fields'] as $f) {
                if (isset($r[$f]) && mb_stripos((string) $r[$f], $q) !== false) {
                    $hits[] = $r;
                    break;
                }
            }
        }
        if ($hits) {
            $s['rows'] = $hits;
            $groups[] = $s;
            $total += count($hits);
        }
    }
}

require ADMIN_PATH . '/partials/head.php';
require ADMIN_PATH . '/partials/sidebar.php';
?>
<div class="flex flex-col w-full">
  <div class="flex flex-col gap-5 pt-4">
    <!-- Breadcrumb & Judul -->
    <div class="flex flex-col gap-1">
      <div class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
        <span>CMS Operasional</span>
        <span class="text-outline text-xs">/</span>
        <span class="text-on-surface font-semibold">Pencarian</span>
      </div>
      <h1 class="font-headline-lg text-headline-lg text-primary">Pencarian Global</h1>
    </div>

    <!-- Form pencarian -->
    <form class="w-full flex flex-wrap items-center gap-3" method="get" action="<?= url('admin/cari.php') ?>">
      <div class="flex-1 min-w-64 flex items-center gap-2 bg-surface-container-lowest rounded px-3 py-2 shadow-sm">
        <span class="material-symbols-outlined text-outline text-[20px]">search</span>
        <input class="w-full bg-transparent border-0 outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none"
               type="text" name="q" value="<?= e($q) ?>" maxlength="100" autofocus placeholder="Cari paket, jadwal, artikel, galeri, FAQ, testimoni, hotel, maskapai, fasilitas, inquiry..."/>
      </div>
      <button class="shrink-0 bg-primary text-on-primary rounded px-4 py-2 font-label-md text-label-md hover:bg-primary/90 transition-colors cursor-pointer" type="submit">Cari</button>
      <?php if ($q !== ''): ?>
      <a class="shrink-0 font-label-md text-label-md text-outline hover:text-error transition-colors" href="<?= url('admin/cari.php') ?>">Reset</a>
      <?php endif; ?>
    </form>

    <?php if ($q === ''): ?>
    <p class="font-body-sm text-body-sm text-on-surface-variant">Masukkan kata kunci untuk mencari di seluruh data CMS: paket, jadwal keberangkatan, artikel, galeri, FAQ, testimoni, hotel, maskapai, fasilitas, dan inquiry.</p>
    <?php elseif (!$groups): ?>
    <div class="bg-surface-container-lowest rounded shadow-sm p-6 text-center text-on-surface-variant font-body-sm text-body-sm">
      Tidak ada hasil untuk &ldquo;<span class="font-semibold text-on-surface"><?= e($q) ?></span>&rdquo;.
    </div>
    <?php else: ?>
    <p class="font-body-sm text-body-sm text-on-surface-variant"><?= (int) $total ?> hasil untuk &ldquo;<span class="font-semibold text-on-surface"><?= e($q) ?></span>&rdquo;.</p>
    <?php foreach ($groups as $grp): ?>
    <section class="bg-surface-container-lowest rounded shadow-sm overflow-hidden">
      <header class="flex items-center gap-2 px-4 py-3 border-b border-outline-variant/50 bg-surface-container-low">
        <span class="material-symbols-outlined text-primary text-[20px]"><?= e($grp['icon']) ?></span>
        <h2 class="font-label-md text-label-md text-on-surface font-semibold"><?= e($grp['modul']) ?></h2>
        <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-primary-container text-on-primary-container font-label-sm text-label-sm"><?= count($grp['rows']) ?></span>
      </header>
      <ul class="divide-y divide-outline-variant/40">
        <?php foreach ($grp['rows'] as $row): ?>
        <li>
          <a class="flex items-center gap-3 px-4 py-3 hover:bg-surface-container-low transition-colors" href="<?= url($grp['link'] . '?id=' . (int) ($row['id'] ?? 0)) ?>">
            <div class="flex-1 min-w-0">
              <span class="block font-body-md text-body-md text-on-surface truncate"><?= e(trim((string) ($row[$grp['judul']] ?? '')) ?: '(tanpa judul)') ?></span>
              <?php $sub = trim((string) ($row[$grp['sub']] ?? '')); ?>
              <?php if ($grp['sub'] !== '' && $sub !== ''): ?>
              <span class="block font-body-sm text-body-sm text-on-surface-variant truncate"><?= e(excerpt($sub, 110)) ?></span>
              <?php endif; ?>
            </div>
            <span class="material-symbols-outlined text-outline text-[20px]">chevron_right</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<?php require ADMIN_PATH . '/partials/footer.php'; ?>
