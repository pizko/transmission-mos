# АКПП Центр — одностраничник (dark cinematic)

Локальный предпросмотр:

```bash
cd /tmp/transmission-mos
python3 -m http.server 8765 --bind 127.0.0.1
# открыть http://127.0.0.1:8765/
```

Пути относительные — совместимы с GitHub Pages `/transmission-mos/`.

## Видео hero

| Файл | Размер | Назначение |
|---|---|---|
| `assets/video/workshop-preview.mp4` | ~4.9 MB | превью 12 с для autoplay/loop |
| `assets/video/workshop.mp4` | ~17.5 MB | полная запись 47.7 с (по кнопке «Воспроизвести») |
| `assets/video/workshop-poster.jpg` | ~153 KB | кадр на ~8 с |
| `assets/video/IMG_2854.MOV` | исходник | в `.gitignore`, не в репозитории |

Исходник: 720×1280, H.264, ~47.7 с. Веб-версия: `ffmpeg -an -c:v copy -movflags +faststart`.

## Галерея: соответствие файлов и источников

| Локально | Источник |
|---|---|
| `assets/images/gallery/src-01.jpg` (+ thumb/full `g-01`) | https://avatars.mds.yandex.net/get-altay/11563767/2a0000018f4b4974420282d58ee5a212916b/XL?referer=lkb |
| `assets/images/gallery/src-02.jpg` (+ `g-02`) | https://avatars.mds.yandex.net/get-altay/11924971/2a0000018f4b4980d93a8d13da45e6dccf24/XL?referer=lkb |
| `assets/images/gallery/src-03.jpg` (+ `g-03`) | https://avatars.mds.yandex.net/get-altay/13206609/2a0000018f4b49748f9d882e99860614a137/XL?referer=lkb |
| `assets/images/gallery/src-04.jpg` (+ `g-04`) | https://avatars.mds.yandex.net/get-altay/6514890/2a0000018ac1ce412febf28e0d294f40a593/XL?referer=lkb |
| `assets/images/gallery/src-05.jpg` (+ `g-05`) | https://avatars.mds.yandex.net/get-altay/11093519/2a0000018a67a30771bbe268b43327d41512/XL?referer=lkb |
| `assets/images/gallery/src-06.jpg` (+ `g-06`) | https://avatars.mds.yandex.net/get-altay/15423471/2a000001962962883a7eb42012ae2e9901b8/XL?referer=lkb |
| `assets/images/gallery/src-07.jpg` (+ `g-07`) | https://avatars.mds.yandex.net/get-altay/18111128/2a0000019bff7a76f47a497880a7f45c87f3/XL?referer=lkb |
| `assets/images/gallery/src-08.jpg` (+ `g-08`) | https://avatars.mds.yandex.net/get-altay/10703420/2a0000018a7184bf0d90b4f88aeaca79fbbf/XL?referer=lkb |
| `assets/images/gallery/src-09.jpg` (+ `g-09`) | https://avatars.mds.yandex.net/get-altay/11371852/2a0000018cf47b620726bf19e4691f743485/XL?referer=lkb |
| `assets/images/gallery/src-10.jpg` (+ `g-10`) | https://avatars.mds.yandex.net/get-altay/10147638/2a0000018cf47b703fb16be03692d398cda3/XL?referer=lkb |
| `assets/images/gallery/src-11.jpg` (+ `g-11`) | https://avatars.mds.yandex.net/get-altay/11018317/2a0000018d4ca4bdffd6fa4d00b9eaaa097f/XL?referer=lkb |
| `assets/images/gallery/src-12.jpg` (+ `g-12`) | https://avatars.mds.yandex.net/get-altay/13234017/2a0000018eaa5c137c3718f3cc5dc05521e6/XL?referer=lkb |

Миниатюры: `assets/images/gallery/thumb/g-XX.webp|jpg`  
Полный просмотр: `assets/images/gallery/full/g-XX.webp|jpg`

## Контакты (не менять без запроса)

- Тел.: +7 (495) 128-50-55
- Email: dsg-akpp@yandex.ru
- Адрес: Москва, посёлок завода Мосрентген, Институтский проезд, 6
- Часы: ежедневно 9:00–21:00

Форма: JSON POST → `send.php` (доставка mail на проде не проверялась в локальной среде).
