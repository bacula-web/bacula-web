# Changelog

## [10.1.1](https://github.com/bacula-web/bacula-web/compare/v10.1.0...v10.1.1) (2026-12-25)


### 🐛 Bug Fixes

* php docker image tag to fix security issues ([#355](https://github.com/bacula-web/bacula-web/issues/355)) ([cd7d6aa](https://github.com/bacula-web/bacula-web/commit/cd7d6aabc8a2376e956cf32fd558537943a1fd4a))

## [10.1.0](https://github.com/bacula-web/bacula-web/compare/v10.0.3...v10.1.0) (2026-12-11)


### 🐛 Bug Fixes

* bump netbot/carbon ([de6d4c8](https://github.com/bacula-web/bacula-web/commit/de6d4c860eafaeee28af93cf640a8c2590d8901d))
* display names for non-backup jobs ([#344](https://github.com/bacula-web/bacula-web/issues/344)) ([b0c8c38](https://github.com/bacula-web/bacula-web/commit/b0c8c383f4ce9421bca01ed052203cd7b2b3e122))
* **docs:** typo in contributor guide ([accb439](https://github.com/bacula-web/bacula-web/commit/accb439e6224d6801b1c614ed0e7bef6b61e21b3))
* handle empty and unknown job levels ([#345](https://github.com/bacula-web/bacula-web/issues/345)) ([b480d6f](https://github.com/bacula-web/bacula-web/commit/b480d6fc9e2ceb30d4c64377b0f11afad30136f6))
* missing id to form fields ([02c489f](https://github.com/bacula-web/bacula-web/commit/02c489f71ad05bb1040b67b592cecc72f376cbd7))
* missing label for period select ([05cfb0d](https://github.com/bacula-web/bacula-web/commit/05cfb0de8117c6553a468eaecfc5b22f32c004d0))


### 🚀 Features

* link non-backup job names to job logs ([#351](https://github.com/bacula-web/bacula-web/issues/351)) ([c11ef6d](https://github.com/bacula-web/bacula-web/commit/c11ef6d83d46ad154fdd50e507772a99304d0629))

## [10.0.3](https://github.com/bacula-web/bacula-web/compare/v10.0.2...v10.0.3) (2026-11-26)


### 🐛 Bug Fixes

* amount of completed jobs in dashboard ([3e48182](https://github.com/bacula-web/bacula-web/commit/3e48182b6dfe39e9b889903996fc816097f98559))
* font weight of files statistics graph header ([d82cafd](https://github.com/bacula-web/bacula-web/commit/d82cafdfb7a14b24a90e262a92055703328e7a00))
* php docker image tag to fix security issues ([bb8a809](https://github.com/bacula-web/bacula-web/commit/bb8a80980408fe5fa0b2f4a4fb1d4a006d2b72cd))

## [10.0.2](https://github.com/bacula-web/bacula-web/compare/v10.0.1...v10.0.2) (2026-10-24)


### 🐛 Bug Fixes

* **docker:** bump PHP to 8.5.12 for PHP2Shell (CVE-2026-109618, CVE-2026-109619) ([#330](https://github.com/bacula-web/bacula-web/issues/330)) ([d3622bd](https://github.com/bacula-web/bacula-web/commit/d3622bdb208efddd9aec6dfa2a76293d9607a9d4))
* unused custom database port ([103574c](https://github.com/bacula-web/bacula-web/commit/103574c73a00e8801c1bbe4d5939c82b1537dc17)), closes [#323](https://github.com/bacula-web/bacula-web/issues/323)

## [10.0.1](https://github.com/bacula-web/bacula-web/compare/v10.0.0...v10.0.1) (2026-09-26)


### 🐛 Bug Fixes

* error rendering job log ([de1a4a0](https://github.com/bacula-web/bacula-web/commit/de1a4a08161488a15c8a26680bbb82fd61e6504f)), closes [#297](https://github.com/bacula-web/bacula-web/issues/297)

## [10.0.0](https://github.com/bacula-web/bacula-web/compare/v9.9.5...v10.0.0) (2026-06-12)


### ⚠ BREAKING CHANGES

* The minimum required PHP version is now 8.1. Users on PHP 8.0 or lower must upgrade their runtime to install this version.

### chore

* require php 8,1 as as minimum version ([fa1812e](https://github.com/bacula-web/bacula-web/commit/fa1812e67c439813fdafa8fed85a7d48fd5bc96f))

## [9.9.5](https://github.com/bacula-web/bacula-web/compare/v9.9.4...v9.9.5) (2026-03-04)


### 🐛 Bug Fixes

* php error when volume lastwritten is null ([#278](https://github.com/bacula-web/bacula-web/issues/278)) ([e127773](https://github.com/bacula-web/bacula-web/commit/e12777387593157c5687e5e9e84284c9b7a39209)), closes [#277](https://github.com/bacula-web/bacula-web/issues/277)


### 📘 Documentation

* add instructions for shared web server ([e2be119](https://github.com/bacula-web/bacula-web/commit/e2be1190735051677aa798b33dc7c2250c67cd05)), closes [#272](https://github.com/bacula-web/bacula-web/issues/272)

## [9.9.4](https://github.com/bacula-web/bacula-web/compare/v9.9.3...v9.9.4) (2026-01-30)


### 🐛 Bug Fixes

* upgrade phpunit version ([a4d9f41](https://github.com/bacula-web/bacula-web/commit/a4d9f4132356eb4fe7ea6789fbc32a175d3b763b))

## [9.9.3](https://github.com/bacula-web/bacula-web/compare/v9.9.2...v9.9.3) (2026-01-04)


### 🐛 Bug Fixes

* automatically recompile twig templates ([e135e1f](https://github.com/bacula-web/bacula-web/commit/e135e1f1ef4fd17892b02535ecdb1c163aa84115))
* client and pool filters validation in jobs report ([c4b3e4a](https://github.com/bacula-web/bacula-web/commit/c4b3e4a0ff807cd2e7f5e480822d1862a9f7d404))
* form label not associated to control ([fdce564](https://github.com/bacula-web/bacula-web/commit/fdce56419849a1f1ba0609e689a85bb892571d00))
* hide empty pools setting not used in jobs report ([c01b864](https://github.com/bacula-web/bacula-web/commit/c01b8642bf06c358a1f47d806e43134dc7181c89)), closes [#266](https://github.com/bacula-web/bacula-web/issues/266)
* job start and end time input field size ([0883709](https://github.com/bacula-web/bacula-web/commit/088370946b6c3eea823ec4e817cf62f07e2984ed))
* redundant html role attribute ([7df4a61](https://github.com/bacula-web/bacula-web/commit/7df4a61544ff6c65b02e1b29a58224c301133ada))

## [9.9.2](https://github.com/bacula-web/bacula-web/compare/v9.9.1...v9.9.2) (2025-12-11)


### 🐛 Bug Fixes

* cache compiled twig templates ([677d02c](https://github.com/bacula-web/bacula-web/commit/677d02c4f520c473d3a144527b659a7ad21eec3f))
* enddate period in job report ([58457db](https://github.com/bacula-web/bacula-web/commit/58457db9f45e8e79d6f1bd8109fcee0ad3a91256))
* new password must be different than the current one ([df5789e](https://github.com/bacula-web/bacula-web/commit/df5789e06204dddd85c1a80c2ea8b672d1eef208))


### 📘 Documentation

* fix and update web servers instructions ([fd3c407](https://github.com/bacula-web/bacula-web/commit/fd3c407a7c9b7a27666e6f736ba79575699781b4))
* update faq ([e952d85](https://github.com/bacula-web/bacula-web/commit/e952d8500348eee5771e651fb9cf8746d7a67fa5))

## [9.9.1](https://github.com/bacula-web/bacula-web/compare/v9.9.0...v9.9.1) (2025-11-24)


### 🐛 Bug Fixes

* session cookie secure attribute using http ([652b734](https://github.com/bacula-web/bacula-web/commit/652b734af889bb5f8469c27010e3611935cb193f)), closes [#256](https://github.com/bacula-web/bacula-web/issues/256)


### 📘 Documentation

* add github star history to readme ([3af8631](https://github.com/bacula-web/bacula-web/commit/3af86318d672722e2e1dec7bfbe43762f3a6cccf))
* add informations about docker image tags ([d05d98a](https://github.com/bacula-web/bacula-web/commit/d05d98a7911a15554964cebc1f3f7e2fb9b67e14))
* add instruction for sqlite catalog with docker ([77d85fe](https://github.com/bacula-web/bacula-web/commit/77d85fea06c7a72f8d476ace19d8d4ca99981359)), closes [#253](https://github.com/bacula-web/bacula-web/issues/253)
* add missing configuration instructions using docker ([7ab8ba3](https://github.com/bacula-web/bacula-web/commit/7ab8ba3e4c4740fbac53ae0b749804e97236b266)), closes [#253](https://github.com/bacula-web/bacula-web/issues/253)
* change syntax highlighting theme ([443e435](https://github.com/bacula-web/bacula-web/commit/443e4354d2e0c994431337ee6f93fc9fb831d56b))
* fix lokalise sponsor logo in readme ([aaefd4a](https://github.com/bacula-web/bacula-web/commit/aaefd4a330f045331e29a61a2b644f2a8a22c156))
* fix sidebar navigation for get help page ([05bb3f1](https://github.com/bacula-web/bacula-web/commit/05bb3f16ce9897db0031097e5d3424c4bc648468))
* fix wording and grammar in contributing.md ([da434ed](https://github.com/bacula-web/bacula-web/commit/da434ed45e115c54143bf45af067f469dec90218))
* fix wording and grammar of getting started page ([07666fb](https://github.com/bacula-web/bacula-web/commit/07666fb4738e8f2a1cdff92ee6891c80c0ab20f9))
* move website and documentation ([c97441e](https://github.com/bacula-web/bacula-web/commit/c97441e26979d1f9eef88deb251c32d79e2cf676))
* update docker instructions ([0482810](https://github.com/bacula-web/bacula-web/commit/04828100baa9e1021059848187c229dc08470cc3))
* update documentation ([05bb3f1](https://github.com/bacula-web/bacula-web/commit/05bb3f16ce9897db0031097e5d3424c4bc648468))
* update instruction for nginx web server ([1dfe98f](https://github.com/bacula-web/bacula-web/commit/1dfe98fc5391de579ba457a02d06d33423db5a3c))
* update release posts footer ([05bb3f1](https://github.com/bacula-web/bacula-web/commit/05bb3f16ce9897db0031097e5d3424c4bc648468))
* use latest release in install page ([afb3ea6](https://github.com/bacula-web/bacula-web/commit/afb3ea6f83ae5f00f7405187a5030acf692ff8d2))

## [9.9.0](https://github.com/bacula-web/bacula-web/compare/v9.8.0...v9.9.0) (2025-10-21)


### 🐛 Bug Fixes

* app name is almost not visible ([63ad78f](https://github.com/bacula-web/bacula-web/commit/63ad78f6f22d0a665dbc4153176768cdae78bf2c))
* check command return code with failed checks ([e992d50](https://github.com/bacula-web/bacula-web/commit/e992d5063a8c44ad96364b4e19613207ac14dc38))
* cookie secure flag and new session id on login ([9a69930](https://github.com/bacula-web/bacula-web/commit/9a69930265ff77682ffd76658d4be8326a1fbb74))
* **docs:** link to buymeacoffee ([cca4cb5](https://github.com/bacula-web/bacula-web/commit/cca4cb5a3dd0fcca2fa613d7cc7bc9b2ab1bc94d))
* **docs:** remove readthedocs build badge ([a5b9424](https://github.com/bacula-web/bacula-web/commit/a5b94249323d5cf63ee623d2026aa3e5191f7b28))
* exception stack trace partially hidden ([8266261](https://github.com/bacula-web/bacula-web/commit/8266261ddb1b59f0ea7bf0772c5a65bb52c22865))
* http status code on non-existant resource ([1b16c35](https://github.com/bacula-web/bacula-web/commit/1b16c35368004ba792dd1acabb10d48eff3143de)), closes [#252](https://github.com/bacula-web/bacula-web/issues/252)
* missing form validation ([89dd4cb](https://github.com/bacula-web/bacula-web/commit/89dd4cb8b5ee3c32c8f5213f762d9cc8217259fd))
* missing user-input from forms validation ([89dd4cb](https://github.com/bacula-web/bacula-web/commit/89dd4cb8b5ee3c32c8f5213f762d9cc8217259fd))
* missing validation of pool and orderby ([65df38c](https://github.com/bacula-web/bacula-web/commit/65df38c9502010b0318fd95d2c4cb236f0904650))
* misspelled periods ([28d4ae5](https://github.com/bacula-web/bacula-web/commit/28d4ae5c7821ad306defe79a8a1dba8b514bdb5b)), closes [#250](https://github.com/bacula-web/bacula-web/issues/250)
* misspelled periods in dashboard ([8e60f4e](https://github.com/bacula-web/bacula-web/commit/8e60f4ed8f06612b46f182c1574048fa8058d21b)), closes [#251](https://github.com/bacula-web/bacula-web/issues/251)
* rename speed to bit rate in job report ([65df38c](https://github.com/bacula-web/bacula-web/commit/65df38c9502010b0318fd95d2c4cb236f0904650))
* required php version ([f29aa36](https://github.com/bacula-web/bacula-web/commit/f29aa3676db72067cff1b20aa1455e296e1f0a8d))
* sts header only in https response ([e0f5ba6](https://github.com/bacula-web/bacula-web/commit/e0f5ba6c7480306f5a0bedec840f2dd013bf393e))
* uniq username ([62cfe23](https://github.com/bacula-web/bacula-web/commit/62cfe2344765f2af94afd36451a18382d5518d92))
* volumes not in changer are not listed ([65df38c](https://github.com/bacula-web/bacula-web/commit/65df38c9502010b0318fd95d2c4cb236f0904650)), closes [#249](https://github.com/bacula-web/bacula-web/issues/249)
* wrong volumes total bytes ([fecd327](https://github.com/bacula-web/bacula-web/commit/fecd3279b1b070d7c48e73901bbeb7f6226898cb)), closes [#248](https://github.com/bacula-web/bacula-web/issues/248)


### 🚀 Features

* split user profile and password reset ([5316975](https://github.com/bacula-web/bacula-web/commit/5316975914b73f1844c2cfd49b718b509c111b5e))

## [9.8.0](https://github.com/bacula-web/bacula-web/compare/v9.7.1...v9.8.0) (2025-05-10)


### 🚀 Features

* provide pre-built archive ([0d74c97](https://github.com/bacula-web/bacula-web/commit/0d74c97e3b6a1742c6942ee6dc0c683b9f56187c))
* support for php 8.4 ([09198c8](https://github.com/bacula-web/bacula-web/commit/09198c849119dade45e9a6acf8e13ac7fba6fb78))

## [9.7.1](https://github.com/bacula-web/bacula-web/compare/v9.7.0...v9.7.1) (2025-03-24)


### 🐛 Bug Fixes

* docker image build workflow for releases ([d86d1cf](https://github.com/bacula-web/bacula-web/commit/d86d1cff5a216848072471d2587367a96bddf648))
* potential sql injection in job files report ([ad5d948](https://github.com/bacula-web/bacula-web/commit/ad5d94809f17994a61496ecfec9cd3a16ac14a5f))
* volumes pagination ([33b3fae](https://github.com/bacula-web/bacula-web/commit/33b3fae182fad553c52a6deb0adf3dc7dcfe1a0c))

## [9.7.0](https://github.com/bacula-web/bacula-web/compare/v9.6.1...v9.7.0) (2024-11-25)


### 🐛 Bug Fixes

* 404 using links from jobs and pools charts ([5613ee9](https://github.com/bacula-web/bacula-web/commit/5613ee91338e8202efdc0fb7810a61473e91d465)), closes [#239](https://github.com/bacula-web/bacula-web/issues/239)
* **docs:** required password length ([3493c06](https://github.com/bacula-web/bacula-web/commit/3493c06d13e374a4551e9a030b05fad75dbecdf3))


### 🚀 Features

* **docs:** migrate documentation ([06206c1](https://github.com/bacula-web/bacula-web/commit/06206c10b9a1afbbc7cc1333e8745fd522e1c6f5))

## [9.6.1](https://github.com/bacula-web/bacula-web/compare/v9.6.0...v9.6.1) (2024-10-22)


### 🐛 Bug Fixes

* deprecation notice in volumes report ([51f9bf9](https://github.com/bacula-web/bacula-web/commit/51f9bf92e744e50db211cc06aab801f1a55976a0)), closes [#237](https://github.com/bacula-web/bacula-web/issues/237)
* **docker:** dockerfile and manual ([e110875](https://github.com/bacula-web/bacula-web/commit/e11087590aea161440c6bd7266b0609315906b12))
* strftime deprecation error ([339b455](https://github.com/bacula-web/bacula-web/commit/339b455c9aa684829c24fec9245469ed6551e013)), closes [#236](https://github.com/bacula-web/bacula-web/issues/236)


### 📘 Documentation

* fix and update translations contributor page ([0a9206d](https://github.com/bacula-web/bacula-web/commit/0a9206df8f75871624ee381636a34a72712e8fcf))
* move security page to website ([c51ef60](https://github.com/bacula-web/bacula-web/commit/c51ef60adf85ba6b02b674d539246b477020a6ec))

## [9.6.0](https://github.com/bacula-web/bacula-web/compare/v9.5.1...v9.6.0) (2024-09-29)


### 🐛 Bug Fixes

* **docs:** missing mariadb support ([#226](https://github.com/bacula-web/bacula-web/issues/226)) ([a18aac5](https://github.com/bacula-web/bacula-web/commit/a18aac5f906ca3fe8c74950c15b43e421ea407e5))
* wrong return type with sqlite catalog ([829aa7e](https://github.com/bacula-web/bacula-web/commit/829aa7e25d2b79a96f327985fc7b351ae317f9b4)), closes [#231](https://github.com/bacula-web/bacula-web/issues/231)


### 🚀 Features

* support SQLite Bacula catalog ([3a223dd](https://github.com/bacula-web/bacula-web/commit/3a223dda3d1035ee77151bc04fcfccd7c6935524)), closes [#234](https://github.com/bacula-web/bacula-web/issues/234)


### 📘 Documentation

* support for php 8.3 ([b427158](https://github.com/bacula-web/bacula-web/commit/b427158b1959e918f975c641f55561bd39f86a45))

## [9.5.1](https://github.com/bacula-web/bacula-web/compare/v9.5.0...v9.5.1) (2024-04-23)


### 🐛 Bug Fixes

* **docs:** fix and update documentation ([3244f2a](https://github.com/bacula-web/bacula-web/commit/3244f2a81dc383abad47779ead04a3c1bf123ca1))
* **docs:** fix and update faq ([356a4bc](https://github.com/bacula-web/bacula-web/commit/356a4bc144ba8a3316f0ab583a818de779de6215))
* empty volumes order by options ([28c031f](https://github.com/bacula-web/bacula-web/commit/28c031fe61c771a3febb5317b614b053085bcb9a))
* fix internal core constant ([3766ac8](https://github.com/bacula-web/bacula-web/commit/3766ac8e3f2546a3d47b111db1ffb51737a9efbc))
* jobfiles report missing jobid query parameter ([113b0a2](https://github.com/bacula-web/bacula-web/commit/113b0a28c02abd89b9e19f253c0bdc6b5d40b313))
* navbar toggler not expanding ([85d46c1](https://github.com/bacula-web/bacula-web/commit/85d46c13addb4474c7d4306dbc24e728d654f9f1))
* **security:** add click-jacking protection ([83ded20](https://github.com/bacula-web/bacula-web/commit/83ded20936dcfa724582e17557ced3e876b55ca1))
* **security:** anti-mime sniffing header ([d1d1921](https://github.com/bacula-web/bacula-web/commit/d1d1921fd34e863305b419b178b84e7dd1f1f160))
* **security:** enforce hsts ([a67df86](https://github.com/bacula-web/bacula-web/commit/a67df869e13db6a6b9d6988a504102ac1158f8a4))
* volumes not in changer not visible ([ec69df8](https://github.com/bacula-web/bacula-web/commit/ec69df850cdfca79dad48350e47c2fcce3d9c887))
* wrong form action url while in sub-folder ([a2ce826](https://github.com/bacula-web/bacula-web/commit/a2ce826cdd505921bee159435f1d3edf6671a027))

## [9.5.0](https://github.com/bacula-web/bacula-web/compare/v9.4.1...v9.5.0) (2024-03-19)


### 🐛 Bug Fixes

* add missing basepath in csrf error page ([bc500f1](https://github.com/bacula-web/bacula-web/commit/bc500f1e3c74015439ab66b55164c23e4a2c926c))
* auth setup command ([ca154d1](https://github.com/bacula-web/bacula-web/commit/ca154d12a1d1c9e02cd1a60ff9c2a6519be7214e)), closes [#214](https://github.com/bacula-web/bacula-web/issues/214)
* catalog(s) drop-down with user auth disabled ([f8a5031](https://github.com/bacula-web/bacula-web/commit/f8a50311d359b018be883ec8a96574437aa946b0)), closes [#219](https://github.com/bacula-web/bacula-web/issues/219)
* checkbox switches in settings page ([8740f5f](https://github.com/bacula-web/bacula-web/commit/8740f5f19fd508179371fbbd23aec32fa51fd853))
* **docker:** php timezone not set ([c33b29b](https://github.com/bacula-web/bacula-web/commit/c33b29bb6498bb9d0b8c364da5fbe7046b33d939)), closes [#209](https://github.com/bacula-web/bacula-web/issues/209)
* **docs:** fix(docs):  ([daf167c](https://github.com/bacula-web/bacula-web/commit/daf167c4d34b8941f4414e7f587021e545473097))
* **docs:** fix apache and nginx versions ([82312e0](https://github.com/bacula-web/bacula-web/commit/82312e087126c97e1e3e91dc191c8f258ab33230))
* **docs:** link to security in documentation ([a852836](https://github.com/bacula-web/bacula-web/commit/a852836974464827b438309d0c9cb22bcb8cd2cf))
* **docs:** link to support guideline ([5017758](https://github.com/bacula-web/bacula-web/commit/5017758f5c015a54bd8e7b91e6f4fd18b4057202))
* **docs:** missing lighttpd version ([3124d87](https://github.com/bacula-web/bacula-web/commit/3124d875e5d85058d68d99a220e5c1230bdbe0bb))
* **docs:** update faq ([bcec4bc](https://github.com/bacula-web/bacula-web/commit/bcec4bce74b7ce1a6c609ef06f19bca5405bcbbc))
* **docs:** update readme ([c258bc9](https://github.com/bacula-web/bacula-web/commit/c258bc9073ee655304f6df4138c9763eefe7538d))
* fix invalid request parameters http response status code ([70360e1](https://github.com/bacula-web/bacula-web/commit/70360e1d91c7eae30fc320d0aebb1c1c9288eb85))
* graphs link while using basepath ([be5dd0f](https://github.com/bacula-web/bacula-web/commit/be5dd0fdc9b162e2dae802686c317c3833e0dc14))
* link to test page in error page ([e93b006](https://github.com/bacula-web/bacula-web/commit/e93b006a4f65b9e5d2c3127033148d3c948388e7))
* missing base_path to resources ([#215](https://github.com/bacula-web/bacula-web/issues/215)) ([7923fb2](https://github.com/bacula-web/bacula-web/commit/7923fb234db2ebb2c57fb202264827180009f84a)), closes [#210](https://github.com/bacula-web/bacula-web/issues/210)
* missing error on missing core database ([3ebee84](https://github.com/bacula-web/bacula-web/commit/3ebee8430ee94670989e01263fc8be6cdb179ced)), closes [#213](https://github.com/bacula-web/bacula-web/issues/213)
* missing icons in login page ([20cbbe2](https://github.com/bacula-web/bacula-web/commit/20cbbe21deada71e75eccac606fadcd0d78f5341))
* missing new line in job log text ([6bddc5a](https://github.com/bacula-web/bacula-web/commit/6bddc5a8adb34d40c0a0437a6ad3cedeef8e326d))
* password constraint in password reset form ([7ecd357](https://github.com/bacula-web/bacula-web/commit/7ecd35706879ab4b01b87006962b809728adee06))
* public assets not available on error page ([52b51af](https://github.com/bacula-web/bacula-web/commit/52b51af185c2441a1e162b2c0c1e837bc71fd158)), closes [#218](https://github.com/bacula-web/bacula-web/issues/218)
* rename default locale folder ([978cce3](https://github.com/bacula-web/bacula-web/commit/978cce374f384c1adb311e03ad915e0e8def7d5b))
* **security:** single csrf token per user session ([ef2f411](https://github.com/bacula-web/bacula-web/commit/ef2f411c89f98bcc013bf5e8745f74fe8e7786f4))
* **security:** symfony twig-bridge ([bc0b10c](https://github.com/bacula-web/bacula-web/commit/bc0b10c3320a58779ae848ddb1bd229b97e55556))
* specify bootstrap version ([9083bd0](https://github.com/bacula-web/bacula-web/commit/9083bd015881827663ae50daa3965df0754fe148))
* statistics with timezone difference ([bffd655](https://github.com/bacula-web/bacula-web/commit/bffd655d7bb78b9be4a090ed686f703a91f49b7c))
* update translations ([806172e](https://github.com/bacula-web/bacula-web/commit/806172e3affc59ab9afd1e2252c3a7338d8c55ad))


### 🚀 Features

* add back button on each pages ([fb3e0ed](https://github.com/bacula-web/bacula-web/commit/fb3e0ed8cd0c7d5ab8e0958dd8a408ded0a78a74)), closes [#220](https://github.com/bacula-web/bacula-web/issues/220)
* add form validation errors to login form. ([daf167c](https://github.com/bacula-web/bacula-web/commit/daf167c4d34b8941f4414e7f587021e545473097))
* **console:** display template cache full path using bwc check command ([d2838bd](https://github.com/bacula-web/bacula-web/commit/d2838bd8669c7140caa3ca32abaa2f62b1c84a8b))
* **lang:** add english united kingdom ([f19ac17](https://github.com/bacula-web/bacula-web/commit/f19ac175272b8f7eeb5dd7fcc57782fec571d406))

## [9.4.1](https://github.com/bacula-web/bacula-web/compare/v9.4.0...v9.4.1) (2024-01-23)


### 🐛 Bug Fixes

* disable 'show volumes' if pool is empty ([e3088aa](https://github.com/bacula-web/bacula-web/commit/e3088aa71a1e641f535f533d1ec642454780071d)), closes [#208](https://github.com/bacula-web/bacula-web/issues/208)
* exceptions handling on directors report ([970f339](https://github.com/bacula-web/bacula-web/commit/970f3395bb263b554fae97f8761e46a83efd5f01))
* improve error on missing config ([803a5b7](https://github.com/bacula-web/bacula-web/commit/803a5b7066a8f2989407f68c27ef0be764ff5ac7))
* pagination with zero row ([1d06366](https://github.com/bacula-web/bacula-web/commit/1d06366e2f5d549e02b1da4e5ccccf73206dea29)), closes [#207](https://github.com/bacula-web/bacula-web/issues/207)
* translated order by direction input field ([562eeaa](https://github.com/bacula-web/bacula-web/commit/562eeaa89f620bb9873914898c5a8fcce5ceaee3))
* wrong column number ([5cbc5df](https://github.com/bacula-web/bacula-web/commit/5cbc5df43471c0e533f6c3db98acf92f70ffc6bd))

## [9.4.0](https://github.com/bacula-web/bacula-web/compare/v9.3.0...v9.4.0) (2024-01-14)


### 🐛 Bug Fixes

* bump bootstrap to latest stable ([3eafb6b](https://github.com/bacula-web/bacula-web/commit/3eafb6b7f72d56926fc009cc7aa063b823206d2f))
* **docker:** add Docker resources ([fb11ade](https://github.com/bacula-web/bacula-web/commit/fb11ade599425605affb98317a97cffc4f46d68b)), closes [#183](https://github.com/bacula-web/bacula-web/issues/183)
* missing $basePath JobController class property ([86fb67d](https://github.com/bacula-web/bacula-web/commit/86fb67db5f90e218c00847868a8329c8c00c770f))
* public assets integrity signature ([d47b0bf](https://github.com/bacula-web/bacula-web/commit/d47b0bf88f7517c92abbb930b296ad1ccab4718d))
* remove support for SQLite Bacula catalog ([17ca036](https://github.com/bacula-web/bacula-web/commit/17ca0364ef57b08b1fa847eadde571aa6f3ac5a3)), closes [#31](https://github.com/bacula-web/bacula-web/issues/31)
* typo on 404 page ([9818d99](https://github.com/bacula-web/bacula-web/commit/9818d99aae3d31d5b19037591bc7d10126e475ea))


### 🚀 Features

* add volume details ([d9b2b6b](https://github.com/bacula-web/bacula-web/commit/d9b2b6bb0d46a0114daf057af69f02f051d6dc7d))

## [9.3.0](https://github.com/bacula-web/bacula-web/compare/v9.2.1...v9.3.0) (2023-12-31)


### 🐛 Bug Fixes

* **core:** missing class use statement ([6196128](https://github.com/bacula-web/bacula-web/commit/619612812f5664ac6f4e7d162e39f632936d339e))
* display flash message on invalid backup job name ([e81b25e](https://github.com/bacula-web/bacula-web/commit/e81b25e0619d67ec368f26bd85dcb5a25180b9ed))
* **docs:** fix toc tree and navigation ([ff7a826](https://github.com/bacula-web/bacula-web/commit/ff7a8268549128340f9615ee15d3415bdd20911e))
* **docs:** improve documentation ([e3302e1](https://github.com/bacula-web/bacula-web/commit/e3302e179d23ec5cd49c7defd1909fc43291493d))
* **docs:** missing upgrade instruction ([a4219e6](https://github.com/bacula-web/bacula-web/commit/a4219e66b1fac498276200bf3c88acb1948e3b21))
* **docs:** remove link to archive installation ([a952ad2](https://github.com/bacula-web/bacula-web/commit/a952ad2870af5c0b79364188e09dbaa185f467e9))
* **docs:** selinux command typo ([cf3f411](https://github.com/bacula-web/bacula-web/commit/cf3f41183886fae2b05eaf35ea87fbec0e96650d))
* **docs:** wrong link to bug tracker ([4dd4a2c](https://github.com/bacula-web/bacula-web/commit/4dd4a2cd52d2d1780ea6fc2db1afdfef79b40e5f))
* fix/improve html table ([3b064b9](https://github.com/bacula-web/bacula-web/commit/3b064b9e698dc1b83c4aa3fbdbe30d42b91e5323))
* fix/improve html table ([9d1c4f7](https://github.com/bacula-web/bacula-web/commit/9d1c4f7e8f46ca906747570d31f0c98e776390fd))
* flash message width ([ade60be](https://github.com/bacula-web/bacula-web/commit/ade60be624359015b807169807030f1cdb35fb62))
* hardcoded title html tag ([34066e4](https://github.com/bacula-web/bacula-web/commit/34066e4c4b3972c62c1c71fa84e537fb50ef0582)), closes [#200](https://github.com/bacula-web/bacula-web/issues/200)
* job files report error using Bacula &gt;= 11.0.0 ([4f2bedd](https://github.com/bacula-web/bacula-web/commit/4f2beddcf1efe0356181fe91ed419bdaa7b6706a)), closes [#202](https://github.com/bacula-web/bacula-web/issues/202)
* missing logo on error page ([f242c95](https://github.com/bacula-web/bacula-web/commit/f242c9508c5f794cd6298c0fd0a4fb2c1a0bb40b))
* username sanitized twice in UserAuth::authUser() ([61c8330](https://github.com/bacula-web/bacula-web/commit/61c8330101a510a74a5efc6301bde4d59aaf2eb5))
* validate jobid in job log report ([f9e797e](https://github.com/bacula-web/bacula-web/commit/f9e797e28b106ef69dc478432505db306bd40f7c))


### 🚀 Features

* **security:** enforce csrf protection ([41cdcb6](https://github.com/bacula-web/bacula-web/commit/41cdcb668de5bef92463419b864643afecb6bbd7))


### 📘 Documentation

* update screenshots ([2c5d4b9](https://github.com/bacula-web/bacula-web/commit/2c5d4b96ebe188274333cc0be0ca857cef9c95c1))

## [9.2.1](https://github.com/bacula-web/bacula-web/compare/v9.2.0...v9.2.1) (2023-12-06)


### 🐛 Bug Fixes

* missing symfony/console dependency ([de02e8f](https://github.com/bacula-web/bacula-web/commit/de02e8f0074d5794e8a154e6ee8370e1ffdbb4be)), closes [#197](https://github.com/bacula-web/bacula-web/issues/197)

## [9.2.0](https://github.com/bacula-web/bacula-web/compare/v9.1.0...v9.2.0) (2023-12-05)


### 🐛 Bug Fixes

* missing confirmation on user password reset ([6e4669f](https://github.com/bacula-web/bacula-web/commit/6e4669f2136fc45681b2f9d784ce6abcc4bf240b)), closes [#194](https://github.com/bacula-web/bacula-web/issues/194)
* new user password confirmation ([722d9c6](https://github.com/bacula-web/bacula-web/commit/722d9c6b99b5859280a565a29951e67bdacbacf2)), closes [#195](https://github.com/bacula-web/bacula-web/issues/195)
* test page link in Readme ([bf6316f](https://github.com/bacula-web/bacula-web/commit/bf6316f49d51c9f8ff6b7a6b61764072451047cb))


### 🚀 Features

* total bytes and files on client report ([ede2106](https://github.com/bacula-web/bacula-web/commit/ede2106c3cc9a1efafd5b484450b59501f5ab0ed)), closes [#24](https://github.com/bacula-web/bacula-web/issues/24)
* use symfony console ([91d561c](https://github.com/bacula-web/bacula-web/commit/91d561c7513cd57355c847bc77ee384eaec6001a)), closes [#192](https://github.com/bacula-web/bacula-web/issues/192)


### 📘 Documentation

* minor update/fix to documentation ([0f1e59c](https://github.com/bacula-web/bacula-web/commit/0f1e59ca8edfe70cf316d4501e5a8004840eaaf6))

## [9.1.0](https://github.com/bacula-web/bacula-web/compare/v9.0.1...v9.1.0) (2023-11-26)


### 🐛 Bug Fixes

* [#173](https://github.com/bacula-web/bacula-web/issues/173) ([b7d8020](https://github.com/bacula-web/bacula-web/commit/b7d802042793c3d8be58624350438d52303a1064))
* [#179](https://github.com/bacula-web/bacula-web/issues/179) ([8821678](https://github.com/bacula-web/bacula-web/commit/8821678d796c07066a3581559611062a8775d672))
* [#185](https://github.com/bacula-web/bacula-web/issues/185), [#188](https://github.com/bacula-web/bacula-web/issues/188) ([07f505d](https://github.com/bacula-web/bacula-web/commit/07f505da153481c04343de14fae164a125783b5e))
* [#186](https://github.com/bacula-web/bacula-web/issues/186) ([c4efa7c](https://github.com/bacula-web/bacula-web/commit/c4efa7c69c727be9b39b890f196c60ec89242ad8))
* [#189](https://github.com/bacula-web/bacula-web/issues/189) ([85c6c8b](https://github.com/bacula-web/bacula-web/commit/85c6c8ba353f8fa271ab7d4d7bbfa294a817354e))
* [#190](https://github.com/bacula-web/bacula-web/issues/190) ([da1da01](https://github.com/bacula-web/bacula-web/commit/da1da015785f65062a97ca7af751f2ab7d3d5ff1))
* legend overlapping pie chart ([b7d8020](https://github.com/bacula-web/bacula-web/commit/b7d802042793c3d8be58624350438d52303a1064)), closes [#173](https://github.com/bacula-web/bacula-web/issues/173)
* PHP error if datetime_format_short is missing ([07f505d](https://github.com/bacula-web/bacula-web/commit/07f505da153481c04343de14fae164a125783b5e))
* PHP error in settings page ([c4efa7c](https://github.com/bacula-web/bacula-web/commit/c4efa7c69c727be9b39b890f196c60ec89242ad8)), closes [#186](https://github.com/bacula-web/bacula-web/issues/186)
* setupauth password length different from login ([da1da01](https://github.com/bacula-web/bacula-web/commit/da1da015785f65062a97ca7af751f2ab7d3d5ff1)), closes [#190](https://github.com/bacula-web/bacula-web/issues/190)


### 🚀 Features

* add support for subpath ([8821678](https://github.com/bacula-web/bacula-web/commit/8821678d796c07066a3581559611062a8775d672)), closes [#179](https://github.com/bacula-web/bacula-web/issues/179)


### 📘 Documentation

* Update contributor guide ([85c6c8b](https://github.com/bacula-web/bacula-web/commit/85c6c8ba353f8fa271ab7d4d7bbfa294a817354e)), closes [#189](https://github.com/bacula-web/bacula-web/issues/189)

## [9.0.1](https://github.com/bacula-web/bacula-web/compare/v9.0.0...v9.0.1) (2023-10-29)


### 🐛 Bug Fixes

* user controller has static username (fixes [#181](https://github.com/bacula-web/bacula-web/issues/181)) ([#182](https://github.com/bacula-web/bacula-web/issues/182)) ([e32f635](https://github.com/bacula-web/bacula-web/commit/e32f6353b080ddfc0b64291ddd1cc22b26be9d41))

## [9.0.0](https://github.com/bacula-web/bacula-web/compare/v8.9.0...v9.0.0) (2023-10-10)


### ⚠ BREAKING CHANGES

* replace Smarty by Twig template engine
* Use Slim PHP framework for PSR-15 and routing.
* minimal required PHP version is 8.0.

### chore

* remove support for PHP 7.4 ([888e900](https://github.com/bacula-web/bacula-web/commit/888e900391dd95c7af45c080355327abafa15065)), closes [#152](https://github.com/bacula-web/bacula-web/issues/152)


### 🐛 Bug Fixes

* [#152](https://github.com/bacula-web/bacula-web/issues/152) ([888e900](https://github.com/bacula-web/bacula-web/commit/888e900391dd95c7af45c080355327abafa15065))
* [#169](https://github.com/bacula-web/bacula-web/issues/169) ([c3959b7](https://github.com/bacula-web/bacula-web/commit/c3959b7db3a47640529cfea4194c0a966bccb4c4))
* [#175](https://github.com/bacula-web/bacula-web/issues/175) ([b1f33c9](https://github.com/bacula-web/bacula-web/commit/b1f33c97f9a3385e1234dfb173a259d564960091))
* [#59](https://github.com/bacula-web/bacula-web/issues/59) ([a006ea5](https://github.com/bacula-web/bacula-web/commit/a006ea5f740e4b9be5ae9d44a101b3146692f0cb))
* **doc:** add missing rtd theme package ([0cdb59a](https://github.com/bacula-web/bacula-web/commit/0cdb59a8be7d4df1df5b28fe9885904009663617))
* ensure provided username is alphanumeric only ([26ca1c2](https://github.com/bacula-web/bacula-web/commit/26ca1c27f8aa83fb3801973090766f0de045cc30))
* fix catalog_id query parameter ([4ae8f64](https://github.com/bacula-web/bacula-web/commit/4ae8f64fc880b393e8891f8715693489d4394412))
* fix error when volume lastwritten is null ([b1f33c9](https://github.com/bacula-web/bacula-web/commit/b1f33c97f9a3385e1234dfb173a259d564960091)), closes [#175](https://github.com/bacula-web/bacula-web/issues/175)
* fix flash message upon login ([493b530](https://github.com/bacula-web/bacula-web/commit/493b530bbbe8473cb82f777e05eb0a50ba259465))
* fix Valitron error message upon login ([c3959b7](https://github.com/bacula-web/bacula-web/commit/c3959b7db3a47640529cfea4194c0a966bccb4c4)), closes [#169](https://github.com/bacula-web/bacula-web/issues/169)


### 🚀 Features

* replace Smarty by Twig template engine ([b117503](https://github.com/bacula-web/bacula-web/commit/b1175035370095087bd0a5a0d8b65b50caebdf8d))
* upgrade Bootstrap to latest stable version ([a006ea5](https://github.com/bacula-web/bacula-web/commit/a006ea5f740e4b9be5ae9d44a101b3146692f0cb)), closes [#59](https://github.com/bacula-web/bacula-web/issues/59)
* use Slim PHP framework ([16e1769](https://github.com/bacula-web/bacula-web/commit/16e1769a392f760e8dd9f896d3d6fd45748020a2))

## [8.9.0](https://github.com/bacula-web/bacula-web/compare/v8.8.0...v8.9.0) (2023-04-12)


### 🚀 Features

* display more informations for volumes ([5e69814](https://github.com/bacula-web/bacula-web/commit/5e69814bfa1c91501d7fa15e78e17376da085323)), closes [#32](https://github.com/bacula-web/bacula-web/issues/32)


### 📘 Documentation

* fix copyright year ([34ff29b](https://github.com/bacula-web/bacula-web/commit/34ff29b106eb7ff28fe2260c957bfc63aa5a459d))
* simplify and fix Readme ([2695d20](https://github.com/bacula-web/bacula-web/commit/2695d20783fe202577a03b01e5f73a2829a8b157))


### 🐛 Bug Fixes

* [#161](https://github.com/bacula-web/bacula-web/issues/161) ([c8c51df](https://github.com/bacula-web/bacula-web/commit/c8c51df9e03c35ae937adf8add3bfcdf852c87f7))
* [#162](https://github.com/bacula-web/bacula-web/issues/162) ([39322e0](https://github.com/bacula-web/bacula-web/commit/39322e029182e932dfa70c3e470100dd8c50f127))
* [#167](https://github.com/bacula-web/bacula-web/issues/167) ([9042fcd](https://github.com/bacula-web/bacula-web/commit/9042fcd347545fcdc2d8c7b4379ad5c4765c79fb))
* [#168](https://github.com/bacula-web/bacula-web/issues/168) ([f862469](https://github.com/bacula-web/bacula-web/commit/f86246951b47d28c6d54fbdbd933aa9e623ed496))
* [#32](https://github.com/bacula-web/bacula-web/issues/32) ([5e69814](https://github.com/bacula-web/bacula-web/commit/5e69814bfa1c91501d7fa15e78e17376da085323))
* **ci:** configure Travis-CI ([c60ffc2](https://github.com/bacula-web/bacula-web/commit/c60ffc2ea392b7bdabf2f39d05c2aba21ea3a6c2))
* **ci:** conventional commits check workflow ([61ec6ac](https://github.com/bacula-web/bacula-web/commit/61ec6acf566eef3f9aa523ec7a9aaf42642c766b))
* **ci:** fix missing changelog path ([2942aaf](https://github.com/bacula-web/bacula-web/commit/2942aafbb66df6c6a2fcdb2ed6083b8571361b30))
* columns like bytes or files are not right justified ([39322e0](https://github.com/bacula-web/bacula-web/commit/39322e029182e932dfa70c3e470100dd8c50f127)), closes [#162](https://github.com/bacula-web/bacula-web/issues/162)
* empty error when user database is missing ([f862469](https://github.com/bacula-web/bacula-web/commit/f86246951b47d28c6d54fbdbd933aa9e623ed496)), closes [#168](https://github.com/bacula-web/bacula-web/issues/168)
* error while using start and end time with other filter options ([9042fcd](https://github.com/bacula-web/bacula-web/commit/9042fcd347545fcdc2d8c7b4379ad5c4765c79fb)), closes [#167](https://github.com/bacula-web/bacula-web/issues/167)
* **security:** Smarty security vulnerability ([e8e026e](https://github.com/bacula-web/bacula-web/commit/e8e026e81689a161e115b6961eecb46b18bd6ed4))
* wrong thousand separator ([c8c51df](https://github.com/bacula-web/bacula-web/commit/c8c51df9e03c35ae937adf8add3bfcdf852c87f7)), closes [#161](https://github.com/bacula-web/bacula-web/issues/161)

## [8.8.0](https://github.com/bacula-web/bacula-web/compare/v8.7.0...v8.8.0) (2023-03-07)

### Documentation

* Fix typo in test setup ([b74d8a5](https://github.com/bacula-web/bacula-web/commit/b74d8a54566ea2ee4372be089f0c2243253487a2))
* Fix typos in release notes ([1beac28](https://github.com/bacula-web/bacula-web/commit/1beac28d318f145d84bba4c985aa484595c2d498))

### 🚀 Features

* **ui:** display real time of expire volume ([76ef009](https://github.com/bacula-web/bacula-web/commit/76ef00944df4752a8c34c75b2bbc22d37a8c10ac)), closes [#16](https://github.com/bacula-web/bacula-web/issues/16)

### 🐛 Bug Fixes

* [#156](https://github.com/bacula-web/bacula-web/issues/156) ([567855a](https://github.com/bacula-web/bacula-web/commit/567855a35ecccad820ddcaa02e22b574f0eb9c45))
* [#16](https://github.com/bacula-web/bacula-web/issues/16) ([76ef009](https://github.com/bacula-web/bacula-web/commit/76ef00944df4752a8c34c75b2bbc22d37a8c10ac))
* **ci:** add missing bug fix ([4cddce5](https://github.com/bacula-web/bacula-web/commit/4cddce50480dd394a140967cc05bf9ec851aa070))
* **ci:** ignore release please config in Composer archive ([6c27f6e](https://github.com/bacula-web/bacula-web/commit/6c27f6e88a23262e86ebd426c2dd31660d440af6))
* **ci:** remove command ([d64afe6](https://github.com/bacula-web/bacula-web/commit/d64afe6b3de162491d9f6366cbfaf19ce2b031ba))
* fix catalog drop-down visible to anyone ([567855a](https://github.com/bacula-web/bacula-web/commit/567855a35ecccad820ddcaa02e22b574f0eb9c45)), closes [#156](https://github.com/bacula-web/bacula-web/issues/156)

### chore

* release 8.8.0 ([a8ff561](https://github.com/bacula-web/bacula-web/commit/a8ff5619fde028c48eb445dce780ffed8c373b0e))

## Bacula-Web 8.7.0 (February 26th 2023)

### Changelog

- Core
  - Using vlucas/valitron for user input validation 
  - Bumped FontAwesome to version 6.2.0 (#141)
  - PHP versions 
    - 7.4 is now the minimal supported versions, older versions are not supported anymore (#143)
    - extended support for PHP 8.1 (#147) 
  - Separated some templates into application/views/templates/partials folder (#144)
  - Removed Composer lock file from git repository
    To avoid any potential issues for users using different version of PHP, composer.lock has been removed from the Git repo
  - Fixed how MVC is implemented by using psr-15 http-handler (#145)
  - Added router and user authentication middlewares
    Using single pass psr-15 middleware for application routing and user authentication
  - Disabling user authentication does not display a blank page anymore (#140)
  - Improved how exceptions and errors are handled (#145)
  - PHP errors and exception handler and renderer has been refactored (#148)
  - Instantiate Session instance from the Core Controller (#149)
  - Disabling users authentication does not create a fatalog error nor blank page anymore (#135)

- Dashboard
  - Breadcrumb navigation is now hidden on home page (Dashboard)

- Jobs report
  - Fixed error with elapsed time when a job haven't been started yet if a job
	is in pending status, elapsed time column will display 'n/a'

- Docker image
  - Provided Docker image on Docker Hub (#153)

- Documentation
  - Update documentation about deprecated version and general security information (#142)
  - Updated / fixed documentation
  - The [FAQ](https://docs.bacula-web.org/03_get-help/faq.html) has been fixed / updated

- Security
  - Added security policy and documented know security vulnerabilities (#135 and #140)

### Fixed

- #135 [bug] - Fatal error when disabling user authentication
- #140 [bug] - Upgrade 8.5.5 to 8.6.3 failed. Blank pages
- #141 [core] - Bump FontAwesome to version 6.2.0
- #142 [doc] - Add security policy & information
- #143 [core] - Remove support of PHP versions prior to 7.4
- #144 [core] - Split some templates into partials
- #145 [bug] - Implement MVC and improve error handling
- #147 [core] - Add support for PHP 8.1
- #148 [core] - Refactor PHP errors and exceptions handler and renderer
- #149 [core] - Instantiate Session instance from the Core Controller
- #154 [bug] - Fatal error while not using default language

### New feature(s)

- #34 [core] - Volumes detail page
- #62 [docker] - Could someone create docker-compose file for easy deployment this app?
- #153 [docker] - Provide Docker image

Thanks to @sruckh, @skidoo23 and all community users for their feedback, tests, help and bug reports

## Bacula-Web 8.6.3 (November 15th 2022)

### Changelog

- General
  - Fixed Composer dependency problem with smarty/smarty (see #131)
    Big thanks to @lrosenman for his bug report and contribution
  - Bumped smarty/smarty to version 4.2.1
  - Improved support for PHP >= 8.0
  - Fixed PSR12 code style warnings
  - Improved testing and code coverage (see #133)
  - The error page was too verbose, even while not in debug mode (see #134)

- Test page
  - Test page was not checking correctly the permissions on the protected assets folder (see #136)

- Console
  - The console check command now displays current PHP version (see #137)

- Documentation
  - Documentation has been fixed/updated (see #138)
  - Added instructions for Lighttpd web server (see #129)
    Big thanks to @sruckh for his bug report and contribution

### Fixed bug(s)

- #129 [doc] - Add instructions for Lighttpd web server
- #131 [bug] - smarty/smarty is not resolvable using PHP >= 8.0
- #133 [core] - Improve testing and code coverage
- #134 [bug] - Error page should not be too verbose if debug mode is disabled
- #136 [bug] - Protected assets folder permissions not checked properly on test page
- #138 [doc] - Documentation needs to be updated

### New feature(s)

- #137 - The console check command should display current PHP version

## Bacula-Web 8.6.2 (October 24th 2022)

### Changelog

- General
  - Fixed a regression introduced in v8.6.1
    Using Bacula-Web console to setup authentication was throwing an error
    Big thanks to @IdahoPL for reporting the issue

### Fixed bug(s)

- #127 [bug] - Failed to start the session because headers have already been sent
- #128 [bug] - Database class constructor tight coupled from Session

### New feature(s)

- none

## Bacula-Web 8.6.1 (October 19th 2022)

### Changelog

- General
  - User will stay on current page when switching to another catalog (see #22)
  - Fixed Bacula catalog selector
    Using several Bacula catalog, the catalog selector was broken for some pages (see #120)
  - Web browser will not ask a form submission while moving back from Job logs report page (see #30)
  - Fixed how pagination count rows per page (see #123)
  - Bump Composer dependencies to latest version
  - Fixed pagination next button (see #125)
  - Link to official documentation is now available from top navigation bar

- Jobs report
  - Fixed pagination not using applied filters and options (see #122)
  - Job endtime filter is now working as expected
  - Ordering options are kept while using pagination (see #122)
  - You can reach Job files report from Jobs report page from now (see #126)

- Job logs report
  - More job information are now displayed (see #124)

- Pools report
  - Fixed the Volumes button which now list volumes in the right pool (see #121)

- Volumes report
  - Fixed pagination not using applied filters and options (see #122)

- Settings
  - Removed extra flash message which appear when a user is created

### Fixed bug(s)

- #22 [bug] - Stay on current page when switching to another catalog
- #30 [bug] - Make it possible to go back from jobs details to (filtered) job overview
- #120 [bug] - Bacula catalog selector not working
- #121 [bug] - Listing volumes for specific pool does not work
- #122 [bug] - Page filters and options are lost using pagination
- #123 [bug] - Incorrect displayed rows per pagination page
- #125 [bubfix] - Next button in pagination should display next pagination page

### New feature(s)

- #124 - Display more job information on Job logs report
- #126 - Show files of backup jobs in Jobs report page

## Bacula-Web 8.6.0 (October 6th 2022)

### Changelog

- General
  - **Breaking change**: Implemented front controller
    Bacula-Web web app is now served from the public sub-folder, please
    check the web server config documentation (see #114)
  - Replaced CHttpRequest class by Symfony framework Request class
  - Use combined operators in CUtil class (see #91)
  - Refactored PDO related PHP classes (see #100)
  - Updated composer.json by adding ext-pdo dependency (see #113)
  - Updated allowed plugin in composer.json (see #103)
  - Use PHP namespaces (see #118)
  - Fixed dozens of code smell warnings
  - Refactored good amount of the code
  - Moved flash message below header for better visibility
  - Improve handling of non-existant page requests
  - Fixed PHP notice after login (see #117)

- Test page
  - Fixed wrong link to test page on error page

- Translations
    - Updated translations with one more language (romanian) (see #92) 

- Security
  - Bump smarty/smarty from 3.1.45 to 3.1.47 (see #116)
  - Improved session management (see #68)
  - Improved how user input are sanitized (see #86)

- Documentation
  - Fixed link to contributors on README
  - Updated list of components with license
  - Updated Apache and Nginx server configuration according to new public root folder (see #114)

### Fixed bug(s)

- #68 [security] - Improve session managemen
- #86 [security] - Sanitize user input
- #91 [enhancement] - Use combined operators (thanks to @elfring)
- #92 [translation] - Update translations
- #100 [enhancement] - Refactor PHP PDO database related classes
- #103 [enhancement] - Improve support Composer version 2.2.1 or later
- #113 [bug] - Add missing ext-pdo to composer.json
- #114 [security] - Implement front controller
- #116 [security] - Bump smarty/smarty from 3.1.45 to 3.1.47
- #117 [bug] - PHP notice about undefined catalog_id
- #118 [enhancement] - Use PHP namespaces

### New feature(s)

- none

## Bacula-Web 8.5.5 (June 4th 2022)

### Changelog

- General
	- Fix security issue with smarty/smarty (see #111)

### Fixed bug(s)

- #111 [security] - Upgrade smarty/smarty to 3.1.45

### New feature(s)

- none

## Bacula-Web 8.5.4 (May 21st 2022)

### Changelog

- General
  - Removed DataTables from everywhere (see #107)

- Backup job report
  - Fixed a bug while displaying compression ratio for canceled jobs (see #105)

- Client report
  - Fixed SQL query error using custom datetime format in Client report page (see #106)

### Fixed bug(s)

- #105 [bug] - Division by zero with canceled jobs inBackup Job report
- #106 [bug] - SQL query error using custom datetime format in Client report page
- #107 [improvement] - Remove datatables dependency and related code
- #108 [bug] - Broken job status link in last period job status

### New feature(s)

- none

## Bacula-Web 8.5.3 (March 9th 2022)

### Changelog

- General
  - GPL license notice has been updated in all files
  - Minor code refactoring and code smell improvments
  - Fixed type and requirements in composer.json

- Jobs report
  - Fixed bug while using several filter in jobs report page (see #99)

- Volumes report
  - Fixed bug while using several filter in volume report page (see #101)

- Security
  - Smarty template engine has been updated to version 3.1.43 (see #104)

- Documentation
  - Fixed composer install command by adding --no-dev and removing --prefer-dist (by default)

### Fixed bug(s)

- #99 [bug] - Database error while using filters in Jobs report
- #101 [bug] - Query error while filtering volumes
- #104 [security] - Upgrade Smarty to version 3.1.43

### New feature(s)

- none

## Bacula-Web 8.5.2 (December 15th 2021)

### Changelog

- General
    - Fixed SQL Error using PHP 8.0 and latest version of MariaDB (see #97 and #98)
    - Updated Composer dependencies to latest version

### Fixed bug(s)

- #97 [bug] - SQL Error HY093 on first page load (thanks to @dandrzejewski)
- #98 [bug] - CModel::run_query() does not reset PHP PDO bind parameters

### New Feature(s)

- none

## Bacula-Web 8.5.1 (December 6th 2021)

### Changelog

- General
	- Fixed / Improved PostgreSQL Bacula catalog support (see #93, #94 and #95)

- Jobs report
	- Fixed regression using PostgreSQL bacula catalog (see #93)
	  Thanks to @lrosenman for the bug report
	- Improved PostgreSQL Bacula catalog support

- Client report
	- Fixed / Improved PostgreSQL Bacula catalog support (see #95)

- Backup job report
	- Fixed / Improved PostgreSQL Bacula catalog support (#94)
	- Completed backup jobs list are now displayed within the selected period (#96)
	  Previous versions were only displaying the last completed job for a specific client

- Documentation
	- Update Client report page screenshot

- Security
	- Enforced use of PHP PDO bind parameters for user input

### Fixed bug(s)

- #93 [bug] - Bad sql query on Jobs report page using version 8.5.0
- #94 [bug] - BackupJob report error using PostgreSQL catalog
- #95 [bug] - Bad SQL query on Clients report page using PostgreSQL
- #96 [bug] - Backup jobs are not displayed for the selected period

### New feature(s)

- none

## Bacula-Web 8.5.0 (December 4th 2021)

### Changelog

- General
  	- Updated README.md with more information, screenshots, etc.
  	- Fixed Composer dependencies (see #80)
  	- Fixed bwc error message while using unknow sub-command (see #81)
	- Fixed links in error page (see #89)
	- Pagination on Volumes and Jobs report pages are now performed on server side (see #66)
	  Thanks to @ibowen for the bug report
	- Improved Error page design

- Job files report
  	- Fixed regression browsing backup job files with older Bacula catalog (see #83)

- Documentation
  	- Added instructions about PHP session path on server running with SELinux enforced (see #63)
  	- Fixed ReadTheDocs builds (see #78)
	- Updated Apache and Nginx configuration
	- Fixed a dead link to the old bug tracker (see #88)

- Development
  	- Upgraded smarty/smarty to version 3.1.40 (see #75)

- Security
  	- Improved how user input from Login form are sanitized (see #77)
	- PHP >= 7.3 is the minimal supported version (see #79)
	  For more informations, see [Supported PHP version](https://www.php.net/supported-versions.php) on https://php.net
	- Prevent directory listing (see #85)

### Fixed bug(s)

- #63 [documentation] - Update SELinux related's documentation
- #60 [bug] - On paginations of job and volume views
- #66 [bug] - Fix volumes and jobs pagination
- #75 [enhancement] - Upgrade Smarty to latest release
- #77 [security] - Improve user input sanitisation in login form
- #78 [documentation] - Fix documentation builds
- #79 [security] - Deprecate PHP versions prior to 7.3
- #80 [bug] - Update Composer dependencies
- #81 [bug] - Wrong command file name in bwc
- #82 [bug] - PHP Notice about undefined index graph_jobs
- #83 [bug] - Broken job files pagination using older Bacula catalog
- #84 [bug] - PHP notices in Settings page 
- #85 [security] - Prevent directory listing
- #87 [documentation] - Update Apache and Nginx documentation
- #88 [documentation] - Fix link to bug tracker
- #89 [bug] - Fix links in error page

### New feature(s)

- none

## Bacula-Web 8.4.4 (October 10th 2021)

### Changelog

- Job files report
   - Job files report now works using latest Bacula version (<= 11.0.x)
   - Pagination while browsing backup job file(s= have been fixed

- Development
   - Several fixes and refactoring

### Fixed bug(s)

- #71 [bug] - Fix bacula 11.0 database schema compatibility
- #73 [bug] - Fix pagination in JobFiles report
- #74 [bug] - Deprecated error while using several Bacula catalog

### New feature(s)

- none

## Bacula-Web 8.4.3 (October 3rd 2021)

**Important note**

There's a known regression with JobFile and BackupJob reports page for users using Bacula >= 11.0.0 and a bug is already open (see #71 ). 
I'v already started to work on fixes, which should be available in a next release.

Thanks to @tolland for submitting the bug report.

### Changelog

- Documentation
	- Add "support the project" section to README.md
	- Update documentation about non-default language configuration
	- Remove old Mantis bug tracker from contribution guide
	- Several updates and fixes

- Miscelanous
	- General code refactoring and improvments
	- Make PHP code PSR-2 compliant

- Development
	- Add friendsofphp/php-cs-fixer to Composer require-dev
	- Update Composer dependencies

### Fixed bug(s)

- #64 [documentation] - Update documentation related to translations
- #65 [documentation] - Update contribution guide
- #69 [improvement] - Make code PSR-2 compliant

### New feature(s)

- none

## Bacula-Web 8.4.2 (July 11th 2021)

### Changelog

- General
	- Upgrade Composer dependencies

- Documentation
	- Fix copyright
	- Minor fixes
	- Add notice about latest Composer version

- Miscelanous
	- Fix homepage in composer.json to use https
	- Fix several PHP notices
	- General code improvements
	- Upgrade jquery to version 3.5.1
	- Upgrade datatables/datatables to version 1.10.21
	- Upgrade smarty-gettext/smarty-gettext to version 1.6.2
	- phpmd/phpmd to version 2.10.1
	- squizlabs/php_codesniffer to version 3.6.

### Security
	- Upgrade Smarty to version v3.1.39 to fix CVE-2021-26119 and CVE-2021-26120 (see #58)

### Fixed bug(s)

- #58 [security] - Upgrade Smarty to latest stable version

### New feature(s)

- none

## Bacula-Web 8.4.1 (October 24th 2020)

### Changelog

- Job file report
	- Fix files count (#55)
	- Search form looks for path or filename matches

- Translations
	- Update translations (#56)

### Fixed bug(s)

- #55 [bug] - Job files search returns SQL syntax error
- #56 [translation] - Update translations

### New feature(s)

- none

## Bacula-Web Release 8.4.0 (June 1st 2020)

### Changelog

- Jobs report
	- Fix start time and end time for waiting and running jobs (#46)

- Job files report
	- Add file/folder search form (#54)
	  You can now filter job file/folder list using search field

- Documentation
	- Fix broken download link in Readme.md (#49)
	- Update ownership and permissions chapter (#52)
	- Update supported PHP version (up to 7.3) (#47)
	- Update documentation for Linux Mint (#48)

### Fixed bug(s)

- #46 [bug] - Wrong start time and end time for waiting and running jobs
- #47 [bug] - PHP 7.2 support
- #48 [doc] - PHP SQLite support not found on Linux Mint
- #49 [doc] - Broken dowload link in Readme.md 
- #52 [doc] - Update documentation related to ownership and permissions

### New feature(s)

- #44 [feature] - List of files too short, not configurable
- #54 [feature] - Add search form in Job files report

## Bacula-Web 8.3.3 (December 1st 2019)

### Changelog

- General
	- Bacula-Web tar.gz and SHA sums are now hosted by GitHub
	  Please read latest documentation (http://docs.bacula-web.org)

- Documentation
	- Fix installation from archive (thanks to @Gabrielsc)
	- Add Contributing page (CONTRIBUTING.md) 
	- Minor fixes and improvements 

- Development
	- Improve code in DateTimeUtil::Get_Elapsed_Time() (thanks to @bulanh)
	- Usual PHP code improvements and fixes

### Fixed bug(s)

- #37 [bug] Fix installation from archive in documentation
- #42 [bug] Invalid date format inside DateTimeUtil::Get_Elapsed_Time

### New feature(s)

- none

## Bacula-Web 8.3.2 (August 15th 2019)

### Changelog

- General
	- Fixed bwc (console) usage command
	- Fixed displayed version in console

- General settings
	- Fixed missing debug mode value in general settings

- Jobs report
	- Fixed Bootlint warning about temlplate html code
	- Fixed division by zero while not using compression

- Job files report
	- Fixed postgreSQL support

- Documentation
	- Fixed bug tracker information (using Github issues now)
	- Minor fixes

### Fixed bug(s)

- #36 [bug] Division by zero in Jobs report
- #39 [bug] Error with postgreSQL using JobFiles report page
- #40 [bug] Missing debug mode value in general settings
- #41 [bug] Wrong version displayed in console

### New feature(s)

- none

## Bacula-Web 8.3.1 (April 22nd 2019)

### Changelog

- General
	- Fixed PHP warning on user signout (#0296)

- Dashboard
	- Added tooltip info on some widgets

- Jobs report
	- Fix error on some restore jobs level (#0297)

- Backup job report
	- Now display job status in last backup jobs list (#0299)

- Security
	- Fixed XSS security issue in Bootstrap (#0298)

### Fixed bug(s)

- 0000296 [bug-php] NOTICE type error after user sign out
- 0000297 [bug-php] Errors on restore jobs level in jobs report page
- 0000298 [security-issue] Upgrade Bootstrap to version 3.4.1

### New feature(s)

- 0000299 [feature] Display job status in last backup job (Backup job report)

## Bacula-Web 8.3.0 (March 16th 2019)

### Changelog

- Dashboard
	- Biggest backup job widget is fixed (#0262)
	- Clicking on pie charts now leads to the related reports page (#0255)

- Backup job report
	- You can now list folders and files from a backup job (#0289)

- Job report
	- Fixed PHP warning (division by zero) with canceled jobs (#0290)

- Translations
	- Fixed language translations (#0291)

- Documentation
	- Installation page index has bee reviewed and shows now the whole table
	of content
	- Updated documentation for Fedora (#0293) 
	- Small fixes and improvements

- Development
	- Usual PHP code improvements and fixes

### Fixed bug(s)

- 0000262 [bug-php] Biggest jobs size is total job size
- 0000290 [bug-php] Division by zero with backup job compression
- 0000291 [bug] Language translations doesn't work anymore
- 0000293 [documentation] Update documentation for Fedora

### New feature(s)

- 0000255 [feature] Dashboard: Clicking on numbers and graphs should display report
- 0000289 [feature] Implement file listing within a job

## Bacula-Web 8.2.1 (Jan 28th 2019)

### Changelog

- General
	- Fixed missing bootstrap-validator package using Composer (#0288)
	- Fixed issue with missing formatting information while using Bacula-Web in
	a different language (#0286)
	
- User settings
	- Fixed missing email address in user settings (#0287)

- Documentation

- Development
	- Minor PHP code improvements and fixes

- Fixed bug(s)

- 0000286 [bug-php] Handle missing localized numeric and monetary formatting information
- 0000287 [bug-php] Email address not displayed in user settings page
- 0000288 [packaging] Fix missing bootstrap-validator using Composer

## Bacula-Web 8.2.0 (January 6th 2019)

## Changelog

- General
	- Updated .htaccess adding Options +FollowSymLinks
	- Debug mode is now available (see #0271)
	- Error message arise if user auth backend is not ready and user
	authentication is enabled (see #0274) 

- Security
	- Smarty 3.x security issue - CVE-2018-13982 (see #0276)
	Bacula-Web is not impacted by this security issue
	- User authentication can now be disabled (see #0239)

- Documentation
	- Fixed instructions to download tar.gz archive
	- Documentation have been impproved with a good amount of fixes and
	improvements
	- Updated Composer manual installation (redirect to Composer.org web site)
	- Upgrade paragraph has been fixed (see #0275)
	- Add missing package installation for RHEL/Centos 6 users (see #0283)

- Development
	- Upgraded symfony/process to version 3.4.19
	- Upgraded Smarty and Smarty-Gettext components
	- Huge amount of PHP code improvements and fixes

### Fixed bug(s)

- 0000254 [bug-php] Warnings with PHP 7.0.27
- 0000273 [documentation] Instructions to download archive not accurate
- 0000274 [bug-design] Warn users if authentication back-end db does not exist
- 0000275 [documentation] Fix incomplete documentation for upgrade
- 0000276 [security-issue] Smarty - Fix CVE-2018-13982
- 0000282 [documentation] Update outdated Composer installation
- 0000283 [documentation] Update PHP package instructions for RHEL/Centos 6 users

### New feature(s)

- 0000239 [feature] Disable user authentication
- 0000271 [feature] Add debug mode on application level

## Bacula-Web 8.1.0 (November 7 2018)

### Changelog

- General
	- Jobs overview, volumes and pools report pages can now be paginated
	- the config option <jobs_per_page> is not used anymore, it will not be
	visible anymore in General settings page
	- Link to GitHub project added to header menu
	- New tool bwc (Bacula-Web console). User authentication back-end is now setup by the user after installation
	  More details here http://docs.bacula-web.org/en/latest/02_install/finalize.html#install-finalize
	- For people using Apache web server, mod_rewrite is part of requirement
	- Jobs, Pools and Volumes report pages are now paginated
	- Pie charts now does not display value with decimal

- Jobs report page
	- Jobs with duration > 1 day now display correct duration
	- Disabled link to backup job report if job type is not backup
	- Add missing status (Verify found differences) for Verify jobs

- Test page
	- Remove useless test for pear-db

- Volumes report
	- Add missing status icon for "Used" and "Purged" volumes
	- New: Filter volumes which are in the changer (library)
	- New: Filter volumes by pool

- Settings
	- Fixed "General" and "Users" tabs

- Documentation
	- Add missing permissions steps in "Install from archive" chapter
	- General improvements and content update
	- Update final step (use of Bacula-Web console)
	- Fixed/updated instruction for permissions in <Install from archive>
	chapter

- Development
	- Add datatables/datables Composer requirement
	- Update JQuery from version 3.2.1 to 3.3.1
	- Update moment/moment from version 2.20.1 to 2.22.2
	- Update symfony/process from version 3.4.4 to 3.4.12
	- General code improvements

### Fixed bugs

- 0000220 [bug-php] Pie charts values should not use decimal
- 0000251 [bug-php] Job duration > 1 day looking weird
- 0000252 [documentation] Missing permissions steps in Install from archive chapter
- 0000264 [bug-php] Only see volume status icon when status is append
- 0000268 [bug] Problem using job name link if not backup job
- 0000269 [bug-php] Status icon not displayed for verify jobs
- 0000270 [bug-html] Tabs doesn't work in Settings page

### New feature(s)

- 0000141 [feature] Pagination in report pages
- 0000244 [feature] Filter volumes in changer
- 0000263 [feature] Filter volumes by pool on Volumes report

This release fixes 7 bugs and add 3 new features

## Bacula-Web 8.0.1 (June 22nd 2018)

### Changelog

- Documentation
	- Fix issue with ReadTheDocs theme conflict

Fixed bugs

- 0000248 [documentation] Documentation issue

## Bacula-Web 8.0.0 (June 1st 2018)

### Changelog

- General
	- Breacrumbs navigation has been fixed
	- Application error/exception look and feel have been improved
	- PHP Posix support is now required
- Development
	- Large amount of code improvement and cleanup
- Documentation
	- Add user settings and general settings in features
	- Documentation got cleaned up, restructured and updated

### Fixed bugs

- 0000234 [bug-php] Directors report page problem if a Bacula catalog is unreachable
- 0000241 [bug-php] Breadcrumbs navigation is broken 

### Improvement(s)

- 0000161 [enhancement] Improve application errors/warnings exception message
- 0000222 [enhancement] Improve exception handling

## Bacula-Web 8.0.0-rc3 (March 17 2018)

### Changelog

- User and general settings
	- Configuration settings are now visible in General settings

- Documentation
	- Composer installation have been fixed and updated
	- Nginx web server setup have been added

- Development
	- Code cleanup and few improvements

### Fixed bugs

- 0000242 [bug] Wrong link to test page in Exception page

### Documentation

- 0000217 [documentation] Update documentation with Nginx and Apache server configuration
- 0000238 [documentation] Unable to install Bacula-Web using Composer
- 0000240 [documentation] Unable to install via Composer

## Bacula-Web 8.0.0-rc2 (March 2nd 2018)

### Changelog

- General
	- Users authentication feature added

- Test page
	- Check if application/assets/protected is writable

- User and general settings
	- Users can reset their password
	- Possibility to add more users from general settings page

- Security
	- Fixed many SQL injection and XSS vulnerabilities (see fixed bugs)

- Development
	- Large amount of code improvement and cleanup
	- Upgrade moment/moment to version 2.19.2
	- Add Bootstrap validator to Composer's requirements

### Fixed bug(s)

- 0000211 [security-issue] SQL Injection in jobs.php
- 0000226 [bug] Clicking job name in jobs.php gives http error 500
- 0000227 [bug-php] Deprecated split() function with PHP-7.0 in BWeb class
- 0000230 [bug-php] Exception message Language translation problem
- 0000231 [bug-php] Volume slot number should be set to n/a if not in changer
- 0000232 [bug-php] Error while ordering volumes
- 0000233 [bug] Wrong empty volume's date
- 0000236 [security-issue] - XSS vulnerabilities in jobs page

### New feature(s)

- 0000092 [feature] Implement user authentication

### Translations

none

### Documentation

	- Bacula-Web can be installed using the archive, or via Composer
	- Documentation got cleaned up, restructured and updated

## Bacula-Web 8.0.0-rc1 (October 19th 2017)

### Changelog

- General
	- PHPLot has been replaced by nvd3
	- Use Composer for libs dependencies and installation (Bacula-Web is
	available on packagist.org
- Directors report
	- New directors report page display high level statistics of all
	configured Bacula directors
- Console
	- New console PHP script allow you to create Apache/nGinx basic
	authentication (more features will come)
- Dashboard
	- Last period jobs, stored bytes and stored files on take backup jobs
	- Jobs completed with errors are now displayed in last period job status
	widget
	- Backup job and client report are now available from top drop-down menu
	- New Clients jobs total widget display statistics for backup and restore
	jobs
	- New Weekly jobs statistics widget display stored bytes and files of each
	day of the week
- Jobs report
	- Filter jobs by type
	- Reset filter and options using the <Reset to defautl> button
- Pools and volumes report
	- Split into two specific reports page (pool and volumes)
- Volumes
	- Display an icon for each volumes which vary depending volume status
	- You can sort volumes by name, id, jobs and bytes from now
- Backup job report
	- Display only backup jobs (was showing restore or other jobs before)
	- You can now choose between 1 week, 2 weeks and 1 month for period
- Client report
	- You can now choose between 1 week, 2 weeks and 1 month for period
	- Fixed client details for MS Windows file daemons
- Documentation
	- Documentation got cleaned up, restructured and updated
- Development
	- Remove static php class with PDO
	- Large amount of code improvements and cleanup
	- Use Composer autoloader
	- Improve application exception handling
	- Add CodeClimate for CI
	- DateTimePicker updated to version 4.17.47
	- Bootstrap updated to version 3.3.7
	- FontAwesome updated to version 4.7.0
	- Smarty-Gettext updated to version 1.2.0

### Fixed bug(s)

- 0000177 [bug-html] graphing overlap on index.php
- 0000196 [bug] after install bacula web , the test page is OK but the index page returns errors
- 0000206 [bug-php] Expired and period fields do not use custom date format
- 0000212 [bug-php] Backup job report page should only display backup jobs
- 0000214 [bug-php] Last used volumes widget in Dashboard display unused volumes
- 0000224 [bug-php] PHP notice in client report for Windows clients

### New feature(s)

- 0000002 [feature] Use icon for volume status
- 0000005 [feature] Volumes sort order
- 0000088 [feature] View with Multiple Catalog
- 0000129 [feature] Allow disabling some types of backup jobs
- 0000155 [feature] Display Completed jobs with errors in Dashboard
- 0000173 [feature] Choose different period for Backup job report
- 0000181 [feature] Filter jobs by Type on Job Reports page
- 0000197 [feature] Add Client and Week size
- 0000199 [feature] Include a Kind of JobTotals
- 0000210 [feature] Add a "reset to default" option in Jobs report page

### Translations

- New Catalan, Belorusian and Polish languages
- All languages have been updated from Transifex

### Documentation

- 0000198 [documentation] Pb with symlink in .tgz ??
- 0000208 [documentation] Error assinging owner to config.php

## Bacula-Web 7.4.0 (May 7th 2017)

### Changelog

- General: Minimum PHP version is now 5.6, the test page have been updated accordingly
- Jobs report: Include more Levels InitCatalog=V, Catalog=C, VolumeToCatalog=O, DiskToCatalog=d and Data=A (wanderleihuttel)
- Jobs report: Align job name on the left (wanderleihuttel)
- Jobs report: Add Job scheduled time (sgargel)
- Backup job report: Fix "Backup job name" to "Job name" as there's not only backup jobs in Bacula

### Fixed bugs

- 0000203 [bug-php] Ubuntu PHP version string problem

### New features

- 0000176 [feature] Custom date time format in config.php
- 0000186 [feature] Add column "InChanger" in Volumes/Pool
- 0000204 [enhancement] Provide SHA checksum for Bacula-Web compressed archive
- 0000205 [feature] Filtering by pool on jobs report page

### Translations

none

## Bacula-Web 7.3.0 (December 4th 2016)

Changelog

- General: Improve responsive design for all pages (thanks to feldsam)
- Pool and volumes: Add accordion for each pool
- Pool and volumes: Used and Full volume status shows expiration date (thanks to wanderleihuttel)

### Fixed bugs

none

### Translations

- Added Russian translation (thanks to sayanvd) 
- Added Chinese translation (thanks to cxl nh)
- Added Norvegian translation (thanks to Georg Herland)
- Updated Spanish translation (thanks to Robert López)

## Bacula-Web 7.2.0 (June 28th 2016)

### Changelog

- General: The catalog dropdown is now displayed even if you have only one catalog defined 
	   I tought it would be much better to always see on which bacula instance your are monitoring
- General: Dashboard link have been removed from reports dropdown menu in header
- General: Bootstrap upgraded to version 3.3.6
- General: Bacula-Web will not die even if there's no data to display in graphs (see Mantis #00180 below)
- Dashboard: Improved dashboard layout by moving catalog statistics on top of the page
- Test page: As of now, you should run at least PHP version 5.4 to have Bacula-Web running smoothly 

### Fixed bugs

- 0000180 [bug-php] DrawGraph No data array error in http logs
- 0000187 [bug-php] Total of bytes per pool problem in Pool and volumes report
- 0000190 [bug-php] Some backup jobs in Jobs report page shows a duration of 0 second

### New features

- 0000142 [feature] Filter Job Report by Backup Level
- 0000192 [feature] Add filter by Start/End Time in Jobs report
 
### Translations

- As of Bacula-Web 7.1.1, all language translations are hosted on Tranifex.com)
  If you want to help translating in your language, please follow Bacula-Web documentation

## Bacula-Web 7.1.0 (April 4th 2016)

### Changelog

- Dashboard: Fixed problem with jobs running since more than 24 hours
- Pools and volumes: 
  - Total of bytes used now displayed for each pool
  - Display slot number of volumes (if using a library)
- General: 
  - PHP 5.6 and higher version compatibility improvements
  - Many code fixes and improvements
- Pools and volumes report: Volumes table now display slot number
- Jobs report: you can filter jobs with status "Terminated with errors"
- Translation: Portuguese brazilian have been updated and added Japanese

### Fixed bugs

- 0000170 [bug] Warning: Division by zero in jobs.php
- 0000171 [bug] Running and Waiting jobs older than 24 hours are not visible in Dashboard
- 0000172 [bug-php] Sometimes we see negative 0.00 compression value in job view
- 0000174 [bug-php] PHP issues with non-static methods call
- 0000185 [bug-php] Wrong backup job speed in Backup Job report

### New features

- 0000157 [feature] Add missing job status filter (Terminated with errors) in Jobs report page
- 0000159 [feature] Volume report slot in tape robot
- 0000175 [feature] Display total of Bytes for each Pool

### Translations

- Added Japanese translation (thanks to Ken Sawada)
- 0000169 [translation] Updated Portugues Brazilian translation (thanks to Brivaldo Junior)

## Bacula-Web 7.0.3 (March 26th 2015)

### Changelog

- General: Fixed several security issues and bugs in the code
- General: Upgraded Twitter Bootstrap framework from 3.3.1 to version 3.3.4

### Fixed bugs

- 0000162 [bug] Client jobs filter does not work in Jobs report page
- 0000163 [bug-php] Dashboard: Selected period in period selector do not reflect user's choice
- 0000165 [bug] Problem with the catalog selector
- 0000166 [bug] joblogs.php is showing wrong jobid
- 0000167 [bug] Problem enabling Smarty template cache
- 0000168 [bug-php] Division by zero warning in Jobs report page (bacula-dev)

### New features

none

### Translations

none

## Bacula-Web 7.0.2 (January 22nd 2015)

### Changelog

- General: Catalog selector now display current catalog label
- General: Web UI look and feel improvements
- General: Improved PHP code security and best practices compliance (PSR2)
- General: Improve support of PHP version 5.5 (see #000147)
- General: Pie graphs without data will display a message like "There's no data to display" (see #000137)
- General: With version 7.0.1, graphs appear randomly. This has been fixed by delaying graphs display (thanks to cpasqualini)
- General: Breadcrumb navigation bar design has been improved
- Jobs report: Jobs icon are now colourized depending on the job status
- Translations: Update messages.po file for all languages
- Requirements: Minimal supported PHP version have been raised to >= 5.3

### Fixed bugs

- 0000100 [bug-pgsql] Wrong SQL to make 'Pools and volumes status' graph
- 0000137 [bug-php] Pie graph empty if there's no value
- 0000140 [bug-php] Fix and improve breadcrumb navigation
- 0000145 [bug/design] Catalog selector should display current catalog name
- 0000146 [bug] Graphs sometimes disappear on Firefox 33.0
- 0000147 [bug-php] Improve support for PHP version >= 5.5
- 0000150 [bug-php] Improve check of $_GET value for joblogs.php
- 0000151 [bug-php] Period string not translated in Dashboard
- 0000153 [bug-php] Missing file include in client report page
- 0000154 [bug-php] Potential bug in constant definition (global.inc.php)
- 0000156 [bug-php] Icon not visible for completed jobs with errors in Jobs report page
- 0000158 [bug-php] Catalog id stored in user session should not take precedence over default catalog
- 0000160 [bug-html] Graphs loaded randomly (issue 146 not yet fixed)

### New features

none

### Translations

- Updated French translations

## Bacula-Web 7.0.1 (November 23rd 2014)

### Changelog

- General: Upgrade Twitter Bootstrap from version 3.2.0 to 3.3.1
- General: Fix html code issue in some templates using Bootlint (https://github.com/twbs/bootlint)

### Fixed bugs

- 0000143 [documentation] bacula-web 7.0.0 and the latest version of wget
- 0000144 [bug-php] Backup job report - php errors in logs
- 0000146 [bug] Graphs sometimes disappear on Firefox 33.0

### New features

none

## Bacula-Web 7.0.0 (November 19th 2014)

### Changelog

- General: Several code improvements
- General: Web UI have been reworked using Twitter Bootstrap, JQuery and FontAwesome
- Jobs report: Fix link problem with jobs name containing space(s)
- Updated Smarty to version 2.6.28
- Updated PHPLot from version 5.8.0 to 6.1.0

### Fixed bugs

- 0000083 [bug] Bacula-web dashboard queries to *sql does not take into account timezone differences
- 0000138 [bug-php] Display job compression rate only for Backup jobs
- 0000132 [translation] Update pt_BR translation (thanks to Brivaldo Junior)
- 0000133 [bug-php] Division by zero after update to 6.0.1
- 0000091 [design] Visibility long volume-names
- 0000077 [design] "Pools and volumes status" pie and legend overlap with long names

### New features

- 0000135 [feature] Add Stored Files graph in Dashboard
- 0000134 [feature] Add compression rate into Jobs report page

## Bacula-Web 6.0.1 (July 29th 2014)

### Changelog

- Updated copyright header in all PHP scripts

### Fixed bugs / New features

- 0000130 [bug-php] Y axis title is missing on some bar graphs
- 0000113 [bug-php] Bar plot graphs display data based on 1GB only
- 0000121 [feature] Job log not using <br> for EOL
- 0000123 [bug-html] Job summary shows as single line in joblogs.php
- 0000126 [bug-php] Wrong value for Total files and Total bytes in Dashboard
- 0000127 [security-issue] XSS and SQL injection security issue
- 0000116 [bug-php] division by zero after update to 6.0.0
- 0000111 [bug-php] Problem with Jobs Report page and PHP prior 5.2 - Call to undefined function date_parse()
- 0000120 [feature] Display Jobs speed and compression in Backup Job report page
- 0000108 [bug-mysql] Error with catalog size with MySQL 5.5.32 (Ubuntu0.12.04.1) 
- 0000114 [feature] Order jobs by date in Jobs report pag
- 0000115 [design] Add a "reset" in Jobs report option box 

## Bacula-Web 6.0.0 (November 11th 2013)

### Changelog

- General php code improvements
- Renamed docs folder to DOCS - General CSS code cleanup and improvements
- Fixed smarty-gettext version (using latest version, even if it's outdated)
- Job logs report: Added message "No log(s) for this job" in Job logs report page when logs are missing
- General: New Navigation "Back" link on top of each page (except Dashboard)
- Dashboard: Fixed label position for Pie chart in CGraph->Render() function
- General: Fixed problem for users having an javascript disabled (or noscript
- Dashboard: Implemented period selection in dashboard (last day, last week, last month, since beginning of time)

### Fixed bugs

- 0000069 [security-issue] Prevent to browse some directories
- 0000076 [design] Add noscript submit button where ever it does not exist (example provided)
- 0000089 [bug-mysql] Bypass database size information in Dashboard for MySQL version 4.x.x
- 0000098 [bug] gitignore included in tarball
- 0000099 [bug] Default graph colors hides legends
- 0000101 [bug-pgsql] Wrong SQL to make 'Last used volumes graph'
- 0000102 [bug-pgsql] error on get information from remote postgresql server 

### New features

- 0000043 [feature] Job Status Report for a specific client 
- 0000052 [feature] Database connection through unix socket
- 0000067 [feature] Dashboard date range selector
- 0000073 [feature] Widget "Last 24 hours status" should be switchable to LAST_WEEK and LAST_MONTH
- 0000106 [feature] Default jobs number settings in configuration
- 0000107 [feature] Jobs average speed in Jobs and backup job report

## Bacula-Web 5.2.13-1 (April 21st 2013)

### Changelog

- Dashboard: Fixed bug with MySQL database size sql query

### Fixed bugs

- 0000097 [bug] Trouble when doing a fresh install
- 0000096 [bug-mysql] SQLSTATE[22003]: Numeric value out of range: 1690 BIGINT UNSIGNED value is out of range
- 0000095 [bug-mysql] Obtaining db size fails for large catalogs databases

## Bacula-Web 5.2.13 (April 1st 2013)

### Changelog

- General: code cleanup and improvement
- General: improved header look and feel (cleaned up html and css)
- General: ability to use home icon in the header to show the dashboard
- General: improved exception handling by showing exception trace
- General: implemented PHP class autload
- General: browser title display the current page name from now
- Test page: added php timezone check
- Pools and volumes report page: fixed html code for empty pools
- Test page: fixed a bug with database connection status (was showing wrong connection status)
- Jobs report page: moved display options box on the right

### Fixed bugs

- 0000086 [bug] Wrong waiting jobs count in Dashboard widgets
- 0000075 [bug-pgsql] Special Character in db_name results in "database does not exist"
- 0000087 [bug-mysql] Issue accessing dashboard page with MySQL 5.0.32-7
- 0000093 [bug-mysql] Database error
- 0000090 [bug-html] Remove the top white bar on the main page
- 0000079 [bug] Slow graphs generation

## Bacula-Web 5.2.12 (January 24th 2013)

### Changelog

- Some internal php code cleanup
- Cleaned up CSS code for header
- Dashboard: Fixed items order for Pools and volumes status widget
- Job report page: Display "No job(s) to display" when there's no jobs result instead of an empty table
- Job logs page: Fixed bug with "odd and even" row in job logs table
- General: Header look and feel improvements
- General: Updated bug tracker url in header

### Fixed bugs

- 0000066 [bug-pgsql] new bacula-web install reports SQL error
- 0000068 [bug-pgsql] pgsql bug with Pools graph in dashboard 
- 0000085 [bug-pgsql] pgsql bug with Pools and volumes widget when more than 9 Pools
- 0000082 [bug-php] Wrong Clients information in Catalog statistics widget
- 0000081 [bug-php] Wrong FileSets information in Catalog statistics widget
- 0000078 [bug-php] Last 24 hour summary is reporting the runnign jobs incorrectly
- 0000080 [bug] Wrong jobs count value in last used volumes widget (Dashboard)

### Translations

- 0000084 [translation] Dutch translation updated

## Bacula-Web 5.2.11 (December 15th 2012)

### Changelog

- improved look and feel in general
- improved look and feel of grids in all pages
- code improvements with PHP PDO classes and starting kind of MVC
- code improvements for graph rendering php class
- updated application exception messages 
- cleaned up and splitted CSS code
- Dashboard: fixed legend items order for Pools and volumes status widget
- Pools and volumes report: highlighted volume name column in Pools and volumes report page
- Jobs report: fixed bug with SQLite for waiting jobs elapsed time
- Jobs report: improved and cleaned up design
- Dashboard: added last 24 hours running jobs information
- Dashboard: merged Transfered bytes and Transferted files into the same cell
- enhanced look and feel of the header
- upgraded Smarty template engine to version 2.6.27
- Dashboard: added volumes total used disk space
- Dashboard: merged pools and volumes cells
- Pools and volumes report page: empty Pools would not be displayed if the option $hide_empty_pools in the config file is set to true
- Jobs report: now you can sort job list by different criteria (JobId, Pool name, Job name, Job bytes and Job files) in Jobs report page
- Jobs report: displayed jobs / total jobs has been fixed
- Dashboard: total of defined jobs and filesets are now displayed in a widget 
- Dashboard: total of volumes is now displayed in a Dashboard widget 
- Jobs report: from now, a "No job(s) to display" message is displayed if there's no job result

### Fixed bugs

- 0000047 [bug-php] index.php is blank
- 0000050 [bug-php] Unable to access to the interface "Blank page"
- 0000068 [bug-pgsql] pgsql bug with Pools graph in dashboard
- 0000066 [bug-pgsql] ]new bacula-web install reports SQL error
- 0000071 [design] Missleading colors in dashboard
- 0000063 [bug-sqlite] Jobs list - Elapsed time incorrect for running jobs

### New features

- 0000044 [feature] Job status report - Sort job list by different column
- 0000039 [feature] multiple catalogs: shows all pools from all catalogs
- 0000003 [feature] Display total for stored volumes

## Bacula-Web 5.2.10 (August 9th 2012)

- upgraded Smarty gettext plugin to version 0.9.1
- many CSS code improvements
- SQLite database support improvements
- fixed database size with SQLite in dashboard
- added SQLite PDO support in test page
- test page display template cache full path
- files structure have been improved and cleaned up
- many internal code improvements
- fixed bugy CSS with Internet Explorer
- improved design of dashboard
- in job reports page, restore jobs were displaying empty value for pool, replaced now by N/A
- upgraded PHPLot to version 5.8.0
- portuguese brazil translation have been added (Thanks to Brivaldo Junior)
- new option in configuration file [show_inactive_clients]
- numbers are now formated regarding choosen language in the configuration
- documentation have been moved into /docs folder

### Fixed bugs / New features

- 0000045 [feature] Backup job - ability to see logs
- 0000057 [bug-html] Bacula-web does not display a version string in the web interface
- 0000042 [feature] Dashboard can not show all graph legends
- 0000062 [bug-php] SQLite connection issue - invalid data source name
- 0000061 [bug-html] Design issue with Internet explorer 8
- 0000055 [translation] Upgraded pt_BR translation
- 0000038 [feature] With multiple catalogs every client is shown in Reports drop down
- 0000033 [bug] Client report stops at RestoreJob
- 0000059 [bug-html] Large numbers showing apostrophes instead of commas for thousands separator
- 0000058 [bug-html] client-report.php is reporting deprecated notice errors about split()

## Bacula-Web 5.2.6 (March 30th 2012)

### Changelog

- Updated french translation (thanks to Guillaume Delacour)
- Fixed client sort order in Client report form (dashboard)
- Updated links in header to point to the new website (About and Bugs)
- Fixed charset (utf8) in template header
- Added PHP session support check in test page
- Fixed client architecture field in Client report page
- Improved exceptions and error handling
- Fixed bug with last used volume in dashboard (not used volumes not displayed)
- PHP code improvement

### Fixed bugs / New features

- 0000049 [bug] Port setting for database not picked up
- 0000048 [translation] Updated French translation

## Bacula-Web 5.2.2 (December 11th 2011)

### Changelog

- New layout for dashboard
- Updated last day status with canceled jobs (dashboard)
- Pool column in last used volumes widget
- Improved database support (fixed bugs and better exception handling)
- Updated translations for all languages
- Exception handling when config file contain bad parameters or missing database connection
- Database and application exception handling
- Upgraded PHPLot to latest version (version 5.5.0)

### Fixed bugs / New features

- 0000036 [bug] No localisation (bacula-dev) - resolved.
- 0000010 [bug] Improve postgreSQL (bacula-dev) - resolved.

## Bacula-Web 5.1.0 (July 25th 2010)

### Changelog

- Improved dashboard statistics
- Improved database support
- Multi-catalog support enhancements
- Support for PHP version 4 removed
- Cleaned up HTML and CSS code (more W3C compliant)
- New elements checked in test page such as PHP version, template cache folder permissions, PHP PDO support, etc.
- New Client backup report page
- New Pools and volumes page
- Fixed security issue reported by Leonardo Rota Botelho

### Fixed bugs / New features

- 0000023 [design] Problem with graph in the General report with more than 12 Backup jobs (bacula-dev) - resolved
- 0000034 [bug-php] Useless PEAR:DB include in global.inc.php file (bacula-dev) - resolved
- 0000030 [bug-html] Error.gif instead of Images (bacula-dev) - resolved
- 0000029 [bug-pgsql] Unable to get volume number from catalog (bacula-dev) - resolved
- 0000031 [bug-php] Big Red X in right side when Full mode is enabled (bacula-dev) - resolved
- 0000004 [bug] Make w3c standard html code (bacula-dev) - resolved
- 0000027 [bug-php] PHP Errors (bacula-dev) - resolved
- 0000026 [bug-pgsql] PostgreSQL error (bacula-dev) - resolved
- 0000025 [bug] Images not appearing correctly in latest version (bacula-dev) - resolved
- 0000024 [design] Improve design of Bacula-Web when there's a lot of volumes (bacula-dev) - resolved
- 0000019 [bug] Unreadable dates in graph (bacula-dev) - resolved
- 0000012 [bug] Wrong spelling in popup (bacula-dev) - resolved
- 0000011 [bug] Wrong size of database with postgreSQL (bacula-dev) - resolved
- 0000006 [feature] Scale Down bytes backed up to Kbytes, Mbytes or Gbytes (bacula-dev) - resolved
- 0000022 [bug-php] List of jobs are no more display as expected (bacula-dev) - resolved
- 0000007 [feature] Use JPgraph instead of phplot (bacula-dev) - closed

## Bacula-Web 5.0.3 (November 2nd 2010)

### Changelog

- Changed content of README file
- Added new email address in CONTACT file
- Removed TODO file
- Removed changeLog file
- Moved images folder into style directory
- Removed var_dump used for debug from report.php
- Removed fsize_format tag from report.tpl
- Improved volumes list
- Changed css classes for header and boxes
- Removed fzise_format and new function in classes.inc
- New function ByteToSize() in classe Bweb classe
- Adapted path for Smarty lib in paths.php
- Upgraded Smarty to latest version (Smarty 2.6.26)
- Fixed html and css issue in report page - Fixed in report.tpl and report_select.tpl
- Fixed html issue in index.tpl - Replaced all & by &amp; in phplot graph
- Improved css code in volumes.tpl
- Improved html code in volumes.tpl
- Fixed Smarty typo in volumes.tpl
- Fixed Overlib bug in index.tpl
- Fixed typo in graph in classes.inc
- Improved design and fixed html/css issue
- Changed header.tpl design and links
- Changed CSS file declaration in full_popup.tpl
- Fixed typo in Javascript declaration
- Improved test page
- Fixed all php short tag
- Fixed some html and css issue
- Changed header.tpl content
- Changed css file location in report.tpl
- Changed css file location in style/default.css
- Removed title variable from config file
- New style folder
- Ignore Smarty cache files

### Fixed bugs / New features

- none

## Bacula-Web 1.3 (January 26th 2006)

### Changelog

- 0000019,0000021 Fixed psql querys.
- Fixed XTicks (Graphs).

### Fixed bugs / New features

- (0000019,0000021) Fixed psql querys.

## Bacula-Web 1.2 (October 6th 2005)

### Changelog

- Human readable Y-axis of graphs
- Updated French translation
- Initial support for PostgreSQL (thanks to Dan Langille)
- Upgrade Phplot to 5.0rc2 version.
- Added templates_c to cvs repository.
- Added German translation
- Fix mysql database size (reported by Roland Arendes)
- Added JobID column in report template. (thanks to Stephan Ebeit)
- Upgraded Smarty to 2.6.10 version.
- Added multicatalog support

### Fixed bugs / New features

- none

## Bacula-Web 1.1 (October 25th 2004)

### Changelog

- Add array_fill function (as Mikael suggested)
- Fix url encode of links. (reported by Phil Stracchino)
- Upgraded Smarty to 2.6.6 version.
- Add French translation

### Fixed bugs / New features

- none

## Bacula-Web 1.0 (August 4th 2004)

### Changelog

- Add Italian translation
- Change some colors of graphs. More clear now (I hope).

### Fixed bugs / New features

- (0000012) Fix, don't load config in report.php
- (0000015) Fix, error date in When expire? field.

## Bacula-Web 1.0 Beta2 (June 14th 2004)

### Changelog

- none

### Fixed bugs / New features

- (0000009) Fix incorrect date of â€œselect report.
- (0000010) Fix incorrect symbolic link (Add paths.php).
- (0000008) Fix elapsed time of execution of jobs more than 24h in Lite mode.

## Bacula-Web 1.0 (June 11th 2004)

### Changelog

- Check connection error (reported by Thomas Contamine)
- Register_globals on/off compatible (reported by Thomas Contamine)
- Fix bug in graph type=69. The data now is correct
- Fix config system
- Very internal fixes
- Unordered List ItemAdd at last report

### Fixed bugs / New features

- none
