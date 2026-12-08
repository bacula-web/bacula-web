# Bacula-Web

[![Packagist Version](https://img.shields.io/packagist/v/bacula-web/bacula-web)](https://packagist.org/packages/bacula-web/bacula-web)
[![Packagist Downloads](https://img.shields.io/packagist/dt/bacula-web/bacula-web)](https://packagist.org/packages/bacula-web/bacula-web)
[![License](https://img.shields.io/packagist/l/bacula-web/bacula-web)](https://packagist.org/packages/bacula-web/bacula-web)
![Required PHP Version](https://img.shields.io/packagist/dependency-v/bacula-web/bacula-web/php)
[![Reliability Rating](https://sonarcloud.io/api/project_badges/measure?project=bacula-web_bacula-web&metric=reliability_rating)](https://sonarcloud.io/summary/new_code?id=bacula-web_bacula-web)
[![Bugs](https://sonarcloud.io/api/project_badges/measure?project=bacula-web_bacula-web&metric=bugs)](https://sonarcloud.io/summary/new_code?id=bacula-web_bacula-web)

![Bacula-Web dashboard](https://www.bacula-web.org/bacula-web-dashboard.png)

Bacula-Web is an open source reporting and monitoring tool for [Bacula](https://www.bacula.org).

It provides a lot of reports and informations about [Bacula](https://www.bacula.org) backup infrastructure.

All the metrics and information provided by Bacula-Web are taken from [Bacula](https://www.bacula.org) catalog database
and only require read-only access to the Bacula director catalog database.

## Main features

- Main dashboard (gives you an overall status of your backups jobs, used volumes, weekly backup statistics, etc.)
- Jobs report, Jobs logs, Pools and Volumes reports
- Several Bacula directors statistics from a single web UI
- Responsive design using [Bootstrap](https://getbootstrap.com/)
- Bacula Directors report which gives you an overview of each Bacula director(s) statistics
- Browse backup jobs files and folders
- Users authentication
- Translated in more than 15 languages with the help from community users :heart: [project on Transifex](https://explore.transifex.com/bacula-web/bacula-web/).

Please see the full [features list](https://www.bacula-web.org/docs/about/features) from the documentation. 

## Documentation

Please refer to the documentation at [https://www.bacula-web.org/docs](https://www.bacula-web.org/docs)

## Getting started

Bacula-Web can be installed using

- the pre-built archive (available in [releases](https://github.com/bacula-web/bacula-web/releases) on GitHub)
- [Docker](docker/README.md)
- [git source](https://github.com/bacula-web/bacula-web) using [Composer](https://getcomposer.org/) (require advanced skills)

Please read the [Getting started](https://www.bacula-web.org/docs/install/getting-started) page for further installation instructions.

> **Note about the pre-built archive**
>
> The pre-built archive contains pre-installed dependencies (no need to use Composer anymore) and is available since version 9.8.0

## Getting help

To report an issue or request a new feature, use [GitHub project issues](https://github.com/bacula-web/bacula-web/issues).

> Please see the [bugs and feature request guide](https://www.bacula-web.org/docs/gethelp/support) before.

For questions or feedbacks, please use [GitHub discussions](https://github.com/bacula-web/bacula-web/discussions) or 
contact me at [hello@bacula-web.org](mailto:hello@bacula-web.org).

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) and [CODE_OF_CONDUCT](CODE_OF_CONDUCT.md) for details.

### Contributors

<a href="https://github.com/bacula-web/bacula-web/graphs/contributors">
  <img src="https://contrib.rocks/image?repo=bacula-web/bacula-web" />
</a>

## License

The GPLv2. Please see [license file](LICENSE) for more information.

## Security

If you discover a security issue, see [SECURITY.md](SECURITY.md)

## Credits

- Original author: Juan Luis Francés Jimenez
- Current maintainer: [Davide Franco](https://github.com/dfranco)
  and [community contributors](https://github.com/bacula-web/bacula-web/graphs/contributors)

## Sponsors

<table>
<tr>
<td><a href="https://www.docker.com/"><img src="https://www.bacula-web.org/sponsors/docker-logo.png" alt="Docker Logo" width="140px"></a></td>
<td><a href="https://jb.gg/OpenSourceSupport"><img src="https://www.bacula-web.org/sponsors/jetbrains-logo.svg" alt="JetBrains Logo (Main) logo"></a></td>
<td><a href="https://packagecloud.io/"><img alt="Private NPM repository and Maven, RPM, DEB, PyPi and RubyGems Repository · packagecloud" src="https://www.bacula-web.org/sponsors/packagecloud-logo.png" /></a></td>
<td><a href="https://lokalise.com/"><img alt="Lokalise logo" src="https://www.bacula-web.org/sponsors/lokalise-logo.png" width="240px" /></a></td>
</tr>
</table>

## Star History

<a href="https://www.star-history.com/?type=date&legend=top-left&repos=bacula-web%2Fbacula-web">
 <picture>
   <source media="(prefers-color-scheme: dark)" srcset="https://api.star-history.com/chart?repos=bacula-web/bacula-web&type=date&theme=dark&legend=top-left" />
   <source media="(prefers-color-scheme: light)" srcset="https://api.star-history.com/chart?repos=bacula-web/bacula-web&type=date&legend=top-left" />
   <img alt="Star History Chart" src="https://api.star-history.com/chart?repos=bacula-web/bacula-web&type=date&legend=top-left" />
 </picture>
</a>

## Support the project

Bacula-Web is an open source project and will always be free of charge.

It is maintained in my spare time, with the great help from the community users.

If you enjoy using Bacula-Web and would like to support the project efforts, please consider making a small donation using one of the two options listed below.

- [My account on BuyMeACoffee](https://buymeacoffee.com/dfranco)
- [Support me on GitHub sponsor](https://github.com/sponsors/dfranco)

Thanks for using and supporting the Bacula-Web project :heart:
