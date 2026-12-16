# DoggoManager – Web und mobile App

`frontend/` enthält das Vue-Frontend mit JavaScript, Vuetify und Vite. Der Web-Build landet in `dist/`. Capacitor übernimmt diesen Build in die nativen Projekte `android/` und `ios/`. Laravel läuft weiterhin separat im Projektstamm, greift auf PostgreSQL zu und stellt dieselbe REST-API für Browser und App bereit.

## Einrichtung und Start

Im Projektstamm mit Node.js ab 24.12 und npm beginnen. Der erste Installationsschritt stellt unter anderem Sass für die vorhandenen Vue-Komponenten bereit. In Windows PowerShell funktionieren `npm.cmd` und `npx.cmd` auch bei gesperrten PowerShell-Skripten.

```sh
npm ci
cd frontend
npm ci
npm run dev
```

Der Browser nutzt standardmäßig die bisherige API `http://doggo/api`. Wenn du Laravel stattdessen im Projektstamm mit `php artisan serve --no-interaction` startest, kannst du `VITE_API_BASE_URL=http://127.0.0.1:8000/api` in `frontend/.env.local` setzen. Starte Vite nach einer Änderung der Datei neu.

## API auf Mobilgeräten

Kopiere `.env.mobile.example` nach `.env.mobile.local` und trage in `VITE_API_BASE_URL` die vom Emulator oder Handy erreichbare HTTPS-Adresse deiner bestehenden Laravel-API inklusive `/api` ein. Vite liest die Datei beim mobilen Build. Die Adresse landet im App-Paket.

Die App verwendet weiterhin `GET /api/dogs`, `POST /api/dogs` und `GET /api/feed`. Falls die API bisher nur über den lokalen HTTP-Namen `doggo` erreichbar ist, benötigt die vorhandene Webserver- oder Proxy-Konfiguration eine erreichbare HTTPS-Adresse mit einem Zertifikat, dem das Gerät vertraut. Die geprüfte lokale Laravel-Konfiguration erlaubte CORS für beide Capacitor-Ursprünge. Falls die Zielumgebung CORS einschränkt, müssen `https://localhost` für Android und `capacitor://localhost` für iOS sowie der `POST`-Preflight mit `Content-Type: application/json` für `api/*` erlaubt sein.

## Build und Test im Browser

```sh
npm run build
npm run preview
```

Öffne in der Vorschau `/`, `/doggos` und `/feedingplan`. Prüfe außerdem die Navigation und lade die Routen direkt neu. Wenn du das Frontend produktiv als eigene Website bereitstellst, muss ihr Webserver für Vue-Routen die `index.html` ausliefern.

## Android

Du brauchst Android Studio ab 2026.1.4 und Android SDK 37. Nutze das in Android Studio enthaltene JDK. Wenn eine ältere Java- oder SDK-Version in deiner Shell hinterlegt ist, setze `JAVA_HOME` auf das aktuelle Studio-JDK und `ANDROID_HOME` auf den installierten SDK-Pfad, oder baue direkt über Android Studio. [Capacitor-Umgebung einrichten](https://capacitorjs.com/docs/getting-started/environment-setup)

Für die geprüfte Windows-Installation mit zwei Android-Studio-Versionen funktionieren diese Einstellungen in der aktuellen PowerShell-Sitzung.

```powershell
$env:JAVA_HOME = 'C:\Program Files\Android\Android Studio1\jbr'
$env:CAPACITOR_ANDROID_STUDIO_PATH = 'C:\Program Files\Android\Android Studio1\bin\studio64.exe'
$env:ANDROID_HOME = Join-Path $env:LOCALAPPDATA 'Android\Sdk'
$env:ANDROID_SDK_ROOT = $env:ANDROID_HOME
```

Im Ordner `frontend/` ausführen und in Android Studio einen Emulator oder ein Testgerät auswählen. Starte die App über **Run**.

```sh
npm run build:mobile
npx cap sync android
npx cap open android
```

Für einen Debug-Build und die nativen Standardtests unter Windows im Ordner `frontend/` ausführen. Die APK liegt anschließend unter `android/app/build/outputs/apk/debug/app-debug.apk`.

```powershell
cd android
.\gradlew.bat assembleDebug testDebugUnitTest
```

## iOS

Auf einem Mac mit Xcode ab 27.0 und den Xcode Command Line Tools die npm-Abhängigkeiten wie oben installieren. Danach im Ordner `frontend/` ausführen. Das Projekt verwendet Swift Package Manager. Führe die App anschließend in einem iOS-Simulator aus. Für ein physisches Gerät wird ein Signing-Team in Xcode gebraucht. [Capacitor für iOS](https://capacitorjs.com/docs/ios)

```sh
npm run build:mobile
npx cap sync ios
npx cap open ios
```

Wiederhole nach Frontend-Änderungen den mobilen Build und den Sync für die Zielplattform. Prüfe auf beiden Plattformen, ob **Dogs** und **Feeding Plan** laden. Teste **New Dog** gegen eine vorhandene Testumgebung, da der Vorgang Daten speichert. Die vorhandenen Laravel-Tests setzen die konfigurierte PostgreSQL-Testdatenbank voraus und lassen sich im Projektstamm mit `php artisan test --compact --no-interaction` ausführen.

## Änderungen und Prüfergebnisse

- Capacitor Core, CLI und beide Plattformpakete sind auf Version 9.2.0 abgestimmt. Beide nativen Projekte nutzen die vorhandene App-ID `com.danny.doggomanager` und beziehen ihren Inhalt aus `dist/`.
- Die API-Basisadresse ist über Vite konfigurierbar. Der Browser behält seine bestehenden Pfade. In der nativen App laufen dieselben Routen über URL-Fragmente, sodass ein Routenwechsel innerhalb des gebündelten WebView-Entrypoints bleibt.
- Web- und Mobile-Build einschließlich TypeScript-Prüfung liefen erfolgreich durch. Der Mobile-Build lief auch nach einer frischen Installation mit `npm ci` im Projektstamm und in `frontend/`. Die Web-Vorschau lieferte für `/`, `/doggos` und `/feedingplan` die Vue-Startdatei aus. Chrome renderte beide Ansichten.
- Beide lesenden API-Endpunkte antworteten lokal über HTTP mit Status 200. Der CORS-Preflight für `POST /api/dogs` lieferte für beide nativen Ursprünge Status 204.
- Android-Sync, der Debug-Build und der native Android-Standardtest waren erfolgreich. Im Android-Emulator startete die APK in der Hundeansicht und wechselte über die vorhandene Navigation zum Fütterungsplan.
- Der lokale HTTPS-Endpunkt `doggo` verwendet ein selbstsigniertes Zertifikat. Eine vom Mobilgerät erreichbare API-Adresse mit einem für die App vertrauenswürdigen Zertifikat ist noch einzutragen. Der Datenzugriff vom Gerät aus ist damit noch offen.
- Das iOS-Projekt wurde erzeugt und die gebündelten Webdateien wurden hineinkopiert. Unter Windows scheiterte der Swift-Package-Symlink beim Sync. Der vollständige iOS-Sync und der Build sind auf dem Mac zu prüfen.

## Recommended IDE Setup

[VS Code](https://code.visualstudio.com/) + [Vue (Official)](https://marketplace.visualstudio.com/items?itemName=Vue.volar) (and disable Vetur).

## Recommended Browser Setup

- Chromium-based browsers (Chrome, Edge, Brave, etc.):
  - [Vue.js devtools](https://chromewebstore.google.com/detail/vuejs-devtools/nhdogjmejiglipccpnnnanhbledajbpd)
  - [Turn on Custom Object Formatter in Chrome DevTools](http://bit.ly/object-formatters)
- Firefox:
  - [Vue.js devtools](https://addons.mozilla.org/en-US/firefox/addon/vue-js-devtools/)
  - [Turn on Custom Object Formatter in Firefox DevTools](https://fxdx.dev/firefox-devtools-custom-object-formatters/)

## Customize configuration

See [Vite Configuration Reference](https://vite.dev/config/).

### Lint with [ESLint](https://eslint.org/)

```sh
npm run lint
```
