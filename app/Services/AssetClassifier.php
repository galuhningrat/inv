<?php

namespace App\Services;

use App\Models\AssetType;

class AssetClassifier
{
    private const CODE_TO_TYPE = [
        // ═══ SPB / KOM — Komputer & Periferal ═══
        'DESKTOP' => 'KOM',
        'LAPTOP' => 'KOM',
        'PC-RAKITAN' => 'KOM',
        'PC-RAKI' => 'KOM',
        'DESKBOOK' => 'KOM',
        'MONITOR' => 'KOM',
        'KEYBOARD' => 'KOM',
        'MOUSE' => 'KOM',
        'MOUSEPAD' => 'KOM',
        'HEADPHONE' => 'KOM',
        'HEADSET' => 'KOM',
        'PRINTER' => 'KOM',
        'HUB-USB' => 'KOM',
        'PORT-USB' => 'KOM',
        'WEBCAM' => 'KOM',
        'KVM' => 'KOM',
        'USB-TYPE' => 'KOM',
        'USB-3.0' => 'KOM',
        'KABEL-VGA' => 'KOM',
        'KABEL-HDMI' => 'KOM',
        'KABEL-DP' => 'KOM',
        'KABEL-USB' => 'KOM',
        'KABEL-POWE' => 'KOM',
        'KABEL-MICR' => 'KOM',
        'MINI-DP' => 'KOM',
        'ADAPTOR' => 'KOM',
        'CONVERTER' => 'KOM',
        'CABLEUSB' => 'KOM',
        'KONEKTOR-V' => 'KOM',
        'COOLING-FA' => 'KOM',
        'PSU-' => 'KOM',
        'POWER-SUPP' => 'KOM',
        'VENTİON' => 'KOM',
        'EYD-HD-WEB' => 'KOM',
        'KABEL-FL' => 'KOM',

        // ═══ SPB / JAR — Jaringan ═══
        'ROUTERBOAR' => 'JAR',
        'ROUTER' => 'JAR',
        'SWITCH-MAN' => 'JAR',
        'SWITCH-HUB' => 'JAR',
        'SWITCH-' => 'JAR',
        'SWITCH' => 'JAR',
        'KABEL-LAN' => 'JAR',
        'KABEL-PREC' => 'JAR',
        'KABEL-FO' => 'JAR',
        'FIBER' => 'JAR',
        'FTTH' => 'JAR',
        'NETLINK' => 'JAR',
        'HTB-GS' => 'JAR',
        'HTB-G' => 'JAR',
        'CRIMPING' => 'JAR',
        'SPLICER' => 'JAR',
        'OTDR' => 'JAR',
        'RJ45' => 'JAR',
        'RJ46' => 'JAR',
        'CONNECTOR' => 'JAR',
        'CABLE-TEST' => 'JAR',
        'CABLE-TIS' => 'JAR',
        'FAST-KONEK' => 'JAR',
        'JOINWIT' => 'JAR',
        'ACCESS-POINT' => 'JAR',
        'HAP-LITE' => 'JAR',
        'RB750' => 'JAR',
        'RB260' => 'JAR',
        'RG-' => 'JAR',
        '4-CORE-FIB' => 'JAR',
        'TP-LINK-LI' => 'JAR',

        // ═══ EQU / ELK — Elektronik Umum ═══
        'PROYEKTOR' => 'ELK',
        'WALL-FAN' => 'ELK',
        'PANASONIC-' => 'ELK',
        'KIPAS' => 'ELK',
        'AC' => 'ELK',
        'JAM-DINDIN' => 'ELK',
        'VACUUM-CLE' => 'ELK',

        // ═══ FUR — Furniture ═══
        'MEJA-' => 'FUR',
        'MEJA' => 'FUR',
        'KURSI' => 'FUR',
        'LEMARI' => 'FUR',
        'RAK-' => 'FUR',
        'RAK' => 'FUR',
        'SOFA' => 'FUR',
        'PAPAN' => 'FUR',
        'WHITEBOARD' => 'FUR',
        'KARPET' => 'FUR',
        'MADING' => 'FUR',
        'STANDING' => 'FUR',
        'SELLERY' => 'FUR',
        'LIBRARY' => 'FUR',

        // ═══ EQU / APK — Alat & Perkakas ═══
        'OBENG' => 'APK',
        'TOOLBOX' => 'APK',
        'TOOL' => 'APK',
        'TRIPOD' => 'APK',
        'IFIXIT' => 'APK',
        'MOBO' => 'APK',
        'MOTHERBOAR' => 'APK',
        'MOTHERBO' => 'APK',
        'PROCESSOR' => 'APK',
        'VGA-/-' => 'APK',
        'RAM-' => 'APK',
        'MEMORI-RAM' => 'APK',
        'TERMINAL-C' => 'APK',
        'PSU-POWER' => 'APK',
        'DINAMO-DO' => 'APK',
        'CABLE-TIES' => 'APK',

        // ═══ KSC — Komponen & Suku Cadang (Kode 'KSC') ═══
        'SENSOR' => 'KSC',
        'MODULE' => 'KSC',
        'MODUL-' => 'KSC',
        'MODUL' => 'KSC',
        'RESISTOR' => 'KSC',
        'KAPASITOR' => 'KSC',
        'LED-' => 'KSC',
        'LED-MV' => 'KSC',
        'IC-' => 'KSC',
        'ARDUINO' => 'KSC',
        'ESP32' => 'KSC',
        'ESP8266' => 'KSC',
        'NODE-MCU' => 'KSC',
        'BREADBOARD' => 'KSC',
        'BATERAI' => 'KSC',
        'BATU-BATER' => 'KSC',
        'BATTERY' => 'KSC',
        'THERMISTOR' => 'KSC',
        'POTENSIO' => 'KSC',
        'SERVO' => 'KSC',
        'RELAY' => 'KSC',
        'PUSH-BUTTO' => 'KSC',
        'PUSHBUTTON' => 'KSC',
        'BUZZER' => 'KSC',
        'TINY-RTC' => 'KSC',
        'TILT-SWITC' => 'KSC',
        'HALL-SENSO' => 'KSC',
        'MICROPHONE' => 'KSC',
        'SEVEN-SEGM' => 'KSC',
        'OLED' => 'KSC',
        'LCD-' => 'KSC',
        'TACTILE-SW' => 'KSC',
        'LASER-TRAN' => 'KSC',
        'PHOTO-INTE' => 'KSC',
        'PIN-HEADER' => 'KSC',
        'PASTA-PROC' => 'KSC',
        'KABEL-JUMP' => 'KSC',
        'ROTARY-ENC' => 'KSC',
        'MPU6050' => 'KSC',
        'RFID-MFRC' => 'KSC',
        'DHT' => 'KSC',
        'WATER-LEVE' => 'KSC',
        'TACTILE' => 'KSC',
        'CONTAINER-' => 'KSC',
        'ACTIVE-BUZ' => 'KSC',
        'DUAL-MOTO' => 'KSC',
        'MICRO-SER' => 'KSC',
        'KY-040' => 'KSC',
        'FLAME-SEN' => 'KSC',
        'RAINDROPS' => 'KSC',
        'MODULE-SE' => 'KSC',
        'STEP-DOWN' => 'KSC',
        'INFRARED' => 'KSC',
        'DRIVER-MOT' => 'KSC',
        '433MHZ' => 'KSC',
        'ADAFRUIT' => 'KSC',
        '240X320' => 'KSC',
        'TIP122' => 'KSC',
        '74HC595' => 'KSC',
        'MM74C922' => 'KSC',
        'UNIPOLAR-S' => 'KSC',
        '2-X-5V-DC' => 'KSC',
        'L8871' => 'KSC',
        'NEMA17' => 'KSC',
        'PIR' => 'KSC',
        'JOYSTIK' => 'KSC',
        'MOTOR-STEP' => 'KSC',
        'FRAME-ULTR' => 'KSC',
        'RFID-SET' => 'KSC',
        'WEMOS-D1-M' => 'KSC',
        'ETHERNET-S' => 'KSC',
        'SOIL-MOIST' => 'KSC',
        'SAKLAR' => 'KSC',
        'GSM-GPRS-G' => 'KSC',
        'GY-NEO6MV2' => 'KSC',
        'KONEKTOR-J' => 'KSC',
        'OBSTACLE-A' => 'KSC',
        'IC-L7805CV' => 'KSC',
        'IC-74HC595' => 'KSC',
        'TRI-M' => 'ATK',

        // ═══ SPB / LAB ═══
        'TRAINER-IO' => 'LAB',
        'TRAINER' => 'LAB',

        // ═══ SPB / KPB ═══
        'BUKU-TI' => 'KPB',
        'AL-QUR' => 'KPB',
        'MUSHAF' => 'KPB',
    ];

    private const BRAND_TO_TYPE = [
        'dell' => 'KOM',
        'lenovo' => 'KOM',
        'thinkpad' => 'KOM',
        'thinkbook' => 'KOM',
        'ideapad' => 'KOM',
        'asus' => 'KOM',
        'acer' => 'KOM',
        'apple' => 'KOM',
        'logitech' => 'KOM',
        'cisco' => 'JAR',
        'mikrotik' => 'JAR',
        'tp-link' => 'JAR',
        'tplink' => 'JAR',
        'ruijie' => 'JAR',
        'reyee' => 'JAR',
        'netlink' => 'JAR',
        'fastfiber' => 'JAR',
        'vascolink' => 'JAR',
        'belden' => 'JAR',
        'joinwit' => 'JAR',
        'jw3302' => 'JAR',
        'trendnet' => 'JAR',
        'ht-315' => 'JAR',
        'schneider' => 'JAR',
        'cavanni' => 'JAR',
        'epson' => 'ELK',
        'panasonic' => 'ELK',
        'sekai' => 'ELK',
        'ikea' => 'FUR',
        'alba' => 'FUR',
        'raaco' => 'FUR',
        'joyko' => 'ATK',
        'bantex' => 'ATK',
        'faster' => 'ATK',
        'kenmaster' => 'APK',
        'ifixit' => 'APK',
        'xinrui' => 'APK',
        'gigabyte' => 'APK',
        'galax' => 'APK',
        'x-star' => 'APK',
        'kingston' => 'KSC',
        'sky hynix' => 'KSC',
    ];

    private const NAME_TO_TYPE = [
        // KOM
        'monitor' => 'KOM',
        'laptop' => 'KOM',
        'desktop' => 'KOM',
        'keyboard' => 'KOM',
        'mouse' => 'KOM',
        'printer' => 'KOM',
        'headphone' => 'KOM',
        'headset' => 'KOM',
        'webcam' => 'KOM',
        'hub usb' => 'KOM',
        'kvm switch' => 'KOM',
        'pc rakitan' => 'KOM',
        'kabel vga' => 'KOM',
        'kabel hdmi' => 'KOM',
        'kabel dp' => 'KOM',
        'kabel usb' => 'KOM',
        'kabel power' => 'KOM',
        'kabel micro' => 'KOM',
        'mini dp' => 'KOM',
        'usb type' => 'KOM',
        'port usb' => 'KOM',
        'displayport' => 'KOM',
        'adapter vga' => 'KOM',
        'adaptor dvi' => 'KOM',
        'adaptor displayport' => 'KOM',
        'adaptor power supply' => 'KOM',
        'converter hdmi' => 'KOM',
        'converter vga' => 'KOM',
        'power supply' => 'KOM',
        'cooling fan' => 'KOM',
        'fan dc' => 'KOM',
        'mousepad' => 'KOM',
        'deskbook' => 'KOM',
        'mini hdmi' => 'KOM',
        'flexible lcd' => 'KOM',
        'cable usb' => 'KOM',
        'konektor vention' => 'KOM',

        // JAR
        'router' => 'JAR',
        'switch' => 'JAR',
        'access point' => 'JAR',
        'modem' => 'JAR',
        'media converter' => 'JAR',
        'fiber optic' => 'JAR',
        'fiber' => 'JAR',
        'ftth' => 'JAR',
        'patch cord' => 'JAR',
        'drop wire' => 'JAR',
        'drop cable' => 'JAR',
        'precon' => 'JAR',
        'kabel lan' => 'JAR',
        'crimping' => 'JAR',
        'splicer' => 'JAR',
        'otdr' => 'JAR',
        'rj45' => 'JAR',
        'netlink' => 'JAR',
        'kabel fo' => 'JAR',
        'htb-gs' => 'JAR',
        'konektor sc' => 'JAR',
        'fast konek' => 'JAR',
        'fast connector' => 'JAR',
        'rosette' => 'JAR',
        'connector' => 'JAR',
        'cable tester' => 'JAR',
        'cable tis' => 'JAR',

        // ELK
        'proyektor' => 'ELK',
        'projector' => 'ELK',
        'kipas' => 'ELK',
        'wall fan' => 'ELK',
        'jam dinding' => 'ELK',
        'ac' => 'ELK',
        'vacuum cleaner' => 'ELK',

        // FUR
        'meja' => 'FUR',
        'kursi' => 'FUR',
        'lemari' => 'FUR',
        'rak ' => 'FUR',
        'rak buku' => 'FUR',
        'sofa' => 'FUR',
        'papan tulis' => 'FUR',
        'whiteboard' => 'FUR',
        'karpet' => 'FUR',
        'mading' => 'FUR',
        'sellery rak' => 'FUR',
        'bookshelf' => 'FUR',
        'standing' => 'FUR',

        // ATK
        'pulpen' => 'ATK',
        'pensil' => 'ATK',
        'spidol' => 'ATK',
        'stapler' => 'ATK',
        'kertas' => 'ATK',
        'map ' => 'ATK',
        'gunting' => 'ATK',
        'lem ' => 'ATK',
        'tip-x' => 'ATK',
        'lakban' => 'ATK',
        'tri m' => 'ATK',

        // APK
        'obeng' => 'APK',
        'toolkit' => 'APK',
        'toolbox' => 'APK',
        'tripod' => 'APK',
        'mobo' => 'APK',
        'motherboard' => 'APK',
        'processor' => 'APK',
        'psu ' => 'APK',
        'vga ' => 'APK',
        'ram ' => 'APK',
        'terminal colokan' => 'APK',
        'dinamo' => 'APK',

        // KSC
        'sensor' => 'KSC',
        'module' => 'KSC',
        'modul ' => 'KSC',
        'resistor' => 'KSC',
        'kapasitor' => 'KSC',
        'arduino' => 'KSC',
        'esp32' => 'KSC',
        'esp8266' => 'KSC',
        'node mcu' => 'KSC',
        'breadboard' => 'KSC',
        'baterai' => 'KSC',
        'battery' => 'KSC',
        'thermistor' => 'KSC',
        'potensio' => 'KSC',
        'servo' => 'KSC',
        'relay' => 'KSC',
        'push button' => 'KSC',
        'pushbutton' => 'KSC',
        'buzzer' => 'KSC',
        'buzzer active' => 'KSC',
        'seven segmen' => 'KSC',
        'lcd ' => 'KSC',
        'oled' => 'KSC',
        'led ' => 'KSC',
        'kabel jumper' => 'KSC',
        'pin header' => 'KSC',
        'pasta processor' => 'KSC',
        'container box' => 'KSC',
        'step down' => 'KSC',
        'infrared' => 'KSC',
        'driver motor' => 'KSC',
        '433mhz' => 'KSC',
        'adafruit' => 'KSC',
        'tft' => 'KSC',
        'tip122' => 'KSC',
        'shift register' => 'KSC',
        '74hc595' => 'KSC',
        'decoder ic' => 'KSC',
        'stepper motor' => 'KSC',
        'dc motor' => 'KSC',
        'motor controller' => 'KSC',
        'nema17' => 'KSC',
        'pir' => 'KSC',
        'joystik' => 'KSC',
        'frame ultrasonik' => 'KSC',
        'rfid' => 'KSC',
        'wemos' => 'KSC',
        'ethernet shield' => 'KSC',
        'soil moisture' => 'KSC',
        'saklar' => 'KSC',
        'gsm' => 'KSC',
        'neo6mv2' => 'KSC',
        'jack' => 'KSC',
        'obstacle avoidance' => 'KSC',
        'ic ' => 'KSC',
        'tilt switch' => 'KSC',
        'tactile switch' => 'KSC',
        'photosensitive' => 'KSC',
        'hc-sr04' => 'KSC',
        'dht11' => 'KSC',
        'magnetic spring' => 'KSC',
        'rotary encoder' => 'KSC',
        'motor dc' => 'KSC',

        // LAB / KPB
        'trainer iot' => 'LAB',
        'kit praktikum' => 'LAB',
        'buku ' => 'KPB',
        'al-quran' => 'KPB',
        'mushaf' => 'KPB',
    ];

    private const EXCEL_TO_TYPE = [
        'furniture' => 'FUR',
        'komponen' => 'KSC',
        'sarana ibadah' => 'KPB',
        'equipment' => null,
    ];

    public function classify(array $row): array
    {
        $nama = strtolower(trim($row['nama'] ?? ''));
        $merk = strtolower(trim($row['merk'] ?? ''));
        $spesifikasi = strtolower(trim($row['spesifikasi'] ?? ''));
        $kategoriExcel = strtolower(trim($row['kategori_excel'] ?? ''));
        $kode = strtoupper(trim($row['kode'] ?? ''));

        $scores = [];
        $reasons = [];

        // Layer 1: Kode segment (bobot 10)
        $codeSegment = '';
        if ($kode) {
            $parts = explode('/', $kode);
            if (count($parts) >= 3) {
                $codeSegment = strtoupper(trim($parts[2]));
            }
        }
        if ($codeSegment) {
            foreach (self::CODE_TO_TYPE as $kw => $type) {
                if (str_contains($codeSegment, $kw)) {
                    $scores[$type] = ($scores[$type] ?? 0) + 10;
                    $reasons[] = "Kode '{$kw}' → {$type} (+10)";
                    break;
                }
            }
        }

        // Layer 2: Brand (bobot 8)
        if ($merk) {
            foreach (self::BRAND_TO_TYPE as $brand => $type) {
                if (str_contains($merk, $brand)) {
                    $scores[$type] = ($scores[$type] ?? 0) + 8;
                    $reasons[] = "Brand '{$brand}' → {$type} (+8)";
                    break;
                }
            }
        }

        // Layer 3: Nama keyword (bobot 5)
        $namaHits = [];
        foreach (self::NAME_TO_TYPE as $kw => $type) {
            if (str_contains($nama, $kw) && ! in_array($type, $namaHits)) {
                $scores[$type] = ($scores[$type] ?? 0) + 5;
                $namaHits[] = $type;
                $reasons[] = "Nama '{$kw}' → {$type} (+5)";
            }
        }

        // Layer 4: Spesifikasi (bobot 3)
        if ($spesifikasi) {
            $specHits = [];
            foreach (self::NAME_TO_TYPE as $kw => $type) {
                if (str_contains($spesifikasi, $kw) && ! in_array($type, $specHits)) {
                    $scores[$type] = ($scores[$type] ?? 0) + 3;
                    $specHits[] = $type;
                    $reasons[] = "Spesifikasi '{$kw}' → {$type} (+3)";
                }
            }
        }

        // Layer 5: Kategori Excel (bobot 1)
        $excelType = self::EXCEL_TO_TYPE[$kategoriExcel] ?? null;
        if ($excelType) {
            $scores[$excelType] = ($scores[$excelType] ?? 0) + 1;
            $reasons[] = "Excel '{$kategoriExcel}' → {$excelType} (+1)";
        }

        // Putuskan pemenang
        arsort($scores);
        $winner = array_key_first($scores);
        $topScore = $scores[$winner] ?? 0;

        $confidence = match (true) {
            $topScore >= 15 => 'HIGH',
            $topScore >= 6  => 'MEDIUM',
            default         => 'LOW',
        };

        if ($topScore === 0) {
            $winner = 'LAN'; // fallback
            $confidence = 'LOW';
            $reasons[] = 'Fallback: tidak ada sinyal → LAN';
        }

        // Lookup AssetType di DB
        $type = AssetType::where('code', $winner)->first();

        return [
            'type_code' => $winner,
            'type_id' => $type?->id,
            'type_label' => $type?->name ?? $winner,
            'category_code' => $type?->assetCategory?->code,
            'scores' => $scores,
            'reasons' => $reasons,
            'confidence' => $confidence,
        ];
    }

    public function detectSubcategory(string $typeCode, string $nama, string $kode, string $spesifikasi): array
    {
        $namaLower = strtolower($nama);
        $sub = [];

        switch ($typeCode) {
            case 'KOM':
                if (preg_match('/(i[3579][- ]?[0-9]{4,5}[a-z]*|ryzen [0-9] [0-9]{4}[a-z]*)/i', $spesifikasi, $m)) {
                    $sub['processor'] = $m[1];
                }
                if (preg_match('/([0-9]+ ?GB ?(?:RAM|DDR[34]))/i', $spesifikasi, $m)) {
                    $sub['ram'] = trim(str_ireplace(['RAM', 'DDR'], '', $m[1]));
                }
                if (preg_match('/(SSD|HDD)[^,\n]*/i', $spesifikasi, $m)) {
                    $sub['storage'] = trim($m[0]);
                }
                if (preg_match('/(windows [0-9]+|mac ?os|linux)/i', $spesifikasi, $m)) {
                    $sub['os'] = $m[1];
                }
                break;
            case 'JAR':
                if (preg_match('/([0-9]+)[- ]?port/i', $namaLower, $m)) {
                    $sub['jumlah_port'] = (int) $m[1];
                }
                if (preg_match('/([0-9]+ ?Mbps|[0-9]+ ?Gbps|gigabit)/i', $namaLower . ' ' . $spesifikasi, $m)) {
                    $sub['kecepatan'] = $m[1];
                }
                if (str_contains(strtolower($spesifikasi), 'poe')) {
                    $sub['dukungan_poe'] = 'Ya';
                }
                break;
            case 'FUR':
                if (str_contains($spesifikasi, 'kayu')) $sub['bahan_utama'] = 'Kayu';
                elseif (str_contains($spesifikasi, 'besi')) $sub['bahan_utama'] = 'Besi';
                elseif (str_contains($spesifikasi, 'kaca')) $sub['bahan_utama'] = 'Kaca';
                elseif (str_contains($spesifikasi, 'plastik')) $sub['bahan_utama'] = 'Plastik';
                elseif (str_contains($spesifikasi, 'mika')) $sub['bahan_utama'] = 'Mika';
                else $sub['bahan_utama'] = 'Kombinasi';
                break;
            case 'ELK':
                if (preg_match('/([0-9]+ ?watt)/i', $spesifikasi, $m)) {
                    $sub['daya_listrik'] = $m[1];
                }
                break;
        }

        return $sub;
    }
}
