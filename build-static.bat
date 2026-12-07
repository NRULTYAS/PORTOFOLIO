@echo off
setlocal

set "ROOT_DIR=%~dp0"
cd /d "%ROOT_DIR%" || exit /b 1

where php >nul 2>nul
if errorlevel 1 (
	echo PHP CLI tidak ditemukan pada PATH. 1>&2
	exit /b 1
)

if exist "dist" rmdir /s /q "dist"
mkdir "dist\assets\css" || exit /b 1
mkdir "dist\assets\js" || exit /b 1
mkdir "dist\assets\img" || exit /b 1

set "RENDERED_HTML=%TEMP%\ci3-static-%RANDOM%-%RANDOM%.html"
php index.php portfolio > "%RENDERED_HTML%"
if errorlevel 1 (
	del "%RENDERED_HTML%" 2>nul
	exit /b 1
)

php -r "$html=file_get_contents($argv[1]); if ($html === false || strpos($html, '<html') === false) { fwrite(STDERR, 'CodeIgniter tidak menghasilkan halaman HTML yang valid.'); exit(1); } $html=preg_replace('#https?://localhost(?::[0-9]+)?/CI3/#i', './', $html); if ($html === null || preg_match('#https?://localhost(?::[0-9]+)?/CI3/#i', $html)) { fwrite(STDERR, 'URL absolut lokal masih ditemukan pada hasil render.'); exit(1); } $key=getenv('WEB3FORMS_ACCESS_KEY'); if ($key !== false && $key !== '') { $html=str_replace('ISI_ACCESS_KEY_DI_SINI', htmlspecialchars($key, ENT_QUOTES, 'UTF-8'), $html); } if (file_put_contents($argv[2], $html) === false) { fwrite(STDERR, 'Gagal menulis dist/index.html.'); exit(1); }" "%RENDERED_HTML%" "dist\index.html"
if errorlevel 1 (
	del "%RENDERED_HTML%" 2>nul
	exit /b 1
)
del "%RENDERED_HTML%"

copy /Y "assets\css\style.css" "dist\assets\css\style.css" >nul || exit /b 1
copy /Y "assets\js\main.js" "dist\assets\js\main.js" >nul || exit /b 1
copy /Y "assets\img\Gambar*.jpg" "dist\assets\img\" >nul || exit /b 1

for %%N in (1 2 3 4) do (
	(
		echo ^<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 225" role="img" aria-label="Gambar proyek tidak tersedia"^>^<rect width="400" height="225" fill="#172E32"/^>^<text x="200" y="118" fill="#EEF5F6" font-family="sans-serif" font-size="16" text-anchor="middle"^>Gambar proyek tidak tersedia^</text^>^</svg^>
	) > "dist\assets\img\project-%%N.svg"
)

type nul > "dist\.nojekyll"
echo Static site siap di dist\
