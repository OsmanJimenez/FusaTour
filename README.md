# FusaTour PWA (v1 — Laravel)

> **Aplicación web progresiva (PWA) con Realidad Virtual 360° para la promoción turística y cultural de Fusagasugá, Cundinamarca.**

[![Laravel](https://img.shields.io/badge/Laravel-7-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-7.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![A-Frame](https://img.shields.io/badge/VR-A--Frame%20360%C2%B0-EF2D5E)](https://aframe.io/)
[![PWA](https://img.shields.io/badge/PWA-Offline%20Ready-5A0FC8?logo=pwa&logoColor=white)](#características-principales)
[![License: MIT](https://img.shields.io/github/license/OsmanJimenez/FusaTour.svg)](LICENSE)

> **Nota de evolución:** Este repositorio corresponde a la **versión original (v1)** desarrollada como proyecto de ingeniería con Laravel, MySQL y A-Frame. Conoce la nueva generación moderna y estática en **[FusaTour 2.0](https://github.com/OsmanJimenez/FusaTour_2.0)** ([fusatour.osmanjimenez.dev](https://fusatour.osmanjimenez.dev/)).

![FusaTour — Aplicación sobre los principales lugares turísticos de Fusagasugá](https://i.pinimg.com/564x/3b/98/d0/3b98d05374d0a56a3d50fb94a96193c6.jpg)

---

## Tabla de contenidos

- [Descripción general](#descripción-general)
- [Demos y recursos multimedia](#demos-y-recursos-multimedia)
- [Objetivos del proyecto](#objetivos-del-proyecto)
- [Características principales](#características-principales)
- [Stack tecnológico](#stack-tecnológico)
- [Instalación local](#instalación-local)
- [Documentación académica y técnica](#documentación-académica-y-técnica)
- [Estándares de calidad y pruebas](#estándares-de-calidad-y-pruebas)
- [Licencia y autor](#licencia-y-autor)

---

## Descripción general

**FusaTour** es una aplicación multiplataforma progresiva creada para difundir el patrimonio turístico, cultural y natural del municipio de Fusagasugá mediante recorridos inmersivos en **Realidad Virtual 360°**. Cuenta con un backend administrativo en **Laravel** para gestionar destinos, categorías y escenas VR, junto con un frontend liviano en **JavaScript, Materialize CSS y A-Frame**.

---

## Demos y recursos multimedia

| Recurso | Enlace |
| --- | --- |
| **Versión moderna (FusaTour 2.0)** | [fusatour.osmanjimenez.dev](https://fusatour.osmanjimenez.dev/) |
| **APK Android (v1)** | [Descargar APK](https://github.com/OsmanJimenez/FusaTour/raw/master/apk/6_Software%20_FusaTour.apk) |
| **Tráiler oficial** | [Ver en YouTube](https://www.youtube.com/watch?v=ry2wvMyzsEE) |
| **Demo del Gestor de Contenido** | [Ver en YouTube](https://www.youtube.com/watch?v=n7AUJGpg780) |

---

## Objetivos del proyecto

- **Objetivo general:** Desarrollar una aplicación móvil multiplataforma para la promoción de lugares turísticos y culturales de Fusagasugá empleando realidad virtual.
- **Objetivos específicos:**
  - Identificar los lugares turísticos según su infraestructura, tipo, ubicación y tamaño.
  - Clasificar monumentos, murales y espacios culturales según atributos patrimoniales.
  - Aplicar buenas prácticas de ingeniería y estándares de calidad de software móvil.
  - Exponer recorridos interactivos con fotografías panorámicas en 360° de los principales sitios de la ciudad.

---

## Características principales

- **Recorridos en Realidad Virtual 360°:** escenas inmersivas construidas con A-Frame y editor integrado de realidad virtual.
- **Progressive Web App (PWA):** instalable, liviana, multiplataforma, con soporte offline y apariencia nativa.
- **Escáner QR integrado:** acceso directo a fichas turísticas desde puntos físicos.
- **Accesibilidad y experiencia de usuario:** modo oscuro, ayudas de accesibilidad y bajo consumo de recursos.
- **Panel de administración (CMS):** gestión de roles y permisos (`spatie/laravel-permission`), editor enriquecido (Summernote) y analítica de visitas.

---

## Stack tecnológico

| Capa | Tecnologías |
| --- | --- |
| **Backend** | PHP 7.2+, Laravel 7, MySQL, Spatie Laravel Permission, Laravel Socialite, LaravelPWA |
| **Frontend & VR** | A-Frame, JavaScript, Vue 2, jQuery, Materialize CSS, Bootstrap 4, Summernote, SweetAlert2 |
| **Build & Assets** | Laravel Mix (Webpack), Sass, Workbox |
| **Diseño** | Adobe XD, Adobe Photoshop |

---

## Instalación local

```bash
git clone https://github.com/OsmanJimenez/FusaTour.git
cd FusaTour

# Instalar dependencias PHP y JS
composer install
npm install

# Configurar variables de entorno y clave de aplicación
cp .env.example .env
php artisan key:generate

# Ejecutar migraciones / importar base de datos desde sql/
php artisan migrate

# Compilar activos y levantar servidor local
npm run dev
php artisan serve
```

---

## Documentación académica y técnica

| Documento | Enlace |
| --- | --- |
| Informe Final | [Descargar](https://drive.google.com/file/d/1o9jKDlJadXWlfMhLvN2ri4Wkv_uh9H8z/view?usp=sharing) |
| Artículo | [Descargar](https://drive.google.com/file/d/1d3d0KBfi5Z8vEI_7C9Fd0_fpM3vGKANd/view?usp=sharing) |
| Manual Técnico | [Descargar](https://drive.google.com/file/d/1DaVVDYGZM8QDbEs5tDvcd3gbSaa48uNY/view?usp=sharing) |
| Manual de Usuario | [Descargar](https://drive.google.com/file/d/1KIhejsZu5WmXab2XcW1UHAamr_SAw0M8/view?usp=sharing) |
| Póster | [Descargar](https://drive.google.com/file/d/1PmbBKCYNIZISF3fe7K_VpX8iMTu/view?usp=sharing) |
| Aplicación ISO 25010 | [Descargar](https://drive.google.com/file/d/1w1zbC_cuzgAejnUd5HielAaf_ojVIIJh/view?usp=sharing) |
| Aplicación ISO 25040 | [Descargar](https://drive.google.com/file/d/1-kG36S1dIhJTGxcCPlmKDvqDzgXKXpHy/view?usp=sharing) |
| APK (respaldo Drive) | [Descargar](https://drive.google.com/file/d/14x8TIfcdfllrWWImyMy2TdMY2ITqLSNB/view?usp=sharing) |

---

## Estándares de calidad y pruebas

- **Estándares y principios:** ISO/IEC 25010, ISO/IEC 25040, IEEE 830, principios SOLID, heurísticas de usabilidad de Jakob Nielsen, Google Design.
- **Metodologías:** Scrum y Extreme Programming (XP).
- **Auditoría y testing:** PHPUnit, Web.dev Measure, Clusterd, DirHunt, SQLMap.

---

## Licencia y autor

Distribuido bajo licencia [MIT](LICENSE). Consulta también la [política de seguridad](SECURITY.md).

**Osman Armando Jiménez Cortés**  
Ingeniero de Sistemas y Desarrollador Full Stack  
[Portafolio](https://osmanjimenez.com/) · [GitHub](https://github.com/OsmanJimenez)
