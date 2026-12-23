# XOOPS 2.8.0 Alpha 3 Developer Preview

XOOPS 2.8.0 Alpha 3 with 37 languages and sample modules, ready to install and explore.

**This is a test release. Do not use it on a live site.** For live sites, use [XOOPS 2.7.5](https://github.com/XOOPS/xoops/releases/tag/v2.7.5).

## What is inside

| Part | Version | What it shows |
|---|---|---|
| XOOPS core | 2.8.0 Alpha 3 | The unchanged files of the [official release](https://github.com/XOOPS/xoops/releases/tag/v2.8.0-alpha3) |
| Languages | 37, plus English | Core, installer and upgrade wizard, from [XoopsLanguages](https://github.com/XoopsLanguages) |
| PTT News | 1.4.1 | Articles translated into many languages, with sample articles |
| Umami Food Magazine | 1.0.0 | A food magazine with recipes and articles in English and Spanish, with its own theme |
| Publisher | 2.0.1 | The article module of XOOPS |
| DebugBar | 1.4.5 | A look behind the scenes for developers |

The languages: Arabic, Bosnian, Brazilian Portuguese, Bulgarian, Catalan, Chinese (simplified and traditional), Croatian, Czech, Danish, Dutch, Finnish, French, Galician, German, Greek, Gujarati, Hebrew, Hungarian, Italian, Japanese, Korean, Malay, Norwegian, Persian, Polish, Portuguese, Romanian, Russian, Slovenian, Spanish, Swedish, Thai, Turkish, Ukrainian, Urdu and Vietnamese.

PTT News is translated into all of them. Umami, Publisher and DebugBar show English texts where they have no translation.

## Requirements

- PHP 8.4 or higher
- MySQL or MariaDB, with an empty database

## Install

1. Copy the content of `htdocs` to the folder of your test site.
2. Open the site in your browser. The installer starts; choose your language on its first page.
3. On the modules page, select PTT News, Umami and the other modules you want to try.
4. Delete the `install` folder when you are done.

The [Install & Upgrade Guide](https://xoops.gitbook.io/xoops-install-upgrade/) describes every step.

## Try it

**Languages.** Open **System → Languages**, enable the languages you want and choose the default. Visitors switch the language with the Language block.

**PTT News.** The sample articles are loaded when you install the module. Open PTT News and switch the language.

**Umami.** Open **Umami → Site setup** in the administration area. It imports the recipes and articles, turns on the Umami theme for its pages and can make Umami the home page of the site.

## Good to know

- **Updating a language.** The languages in this pack were copied, not installed through **System → Languages**. If an update from there is refused, delete the language on that page first and install it again.
- **Templates.** XOOPS 2.8 uses Smarty 5. Older modules and themes that use removed Smarty features need an update.
- **Modules.** PTT News and Umami are demonstrations of what modules can do in XOOPS 2.8.

## Tell us what you find

- Core and installer: [XOOPS/xoops](https://github.com/XOOPS/xoops/issues)
- Translations: [XoopsLanguages](https://github.com/XoopsLanguages)
- Security problems: please use the [private report form](https://github.com/XOOPS/xoops/security/advisories/new)

## License

XOOPS and the modules are released under the GNU GPL, version 2 or later. See [LICENSE](LICENSE).

The pictures of the Umami demonstration have their own license, CC BY-SA 4.0. The photographers are named in `htdocs/modules/umami/assets/images/content/LICENSE.txt`.
