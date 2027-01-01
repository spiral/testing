# Changelog

## [4.0.0](https://github.com/spiral/testing/compare/3.1.1...4.0.0) (2027-01-01)


### ⚠ BREAKING CHANGES

* **TestCase:** take a Spiral Scope in runScoped()
* always boot the app before the test
* bring up the app under test from Testo interceptors
* build TestCase on Testo instead of PHPUnit

### Features

* always boot the app before the test ([5e2d2e4](https://github.com/spiral/testing/commit/5e2d2e4125c7fe181840bab5cf337c9720553586))
* bring up the app under test from Testo interceptors ([cdee97a](https://github.com/spiral/testing/commit/cdee97a4bc998025777b067943686ec214ef960a))
* build TestCase on Testo instead of PHPUnit ([8140714](https://github.com/spiral/testing/commit/814071406f0202d769bf1c26ce05487df153959f))
* declare boot callbacks with #[BeforeBooting] and #[BeforeInit] ([ccaf5ce](https://github.com/spiral/testing/commit/ccaf5ce7d01dbf29851301c72ebd3bc0a49bc591))
* keep the shared test state in the Testo container ([3dd187d](https://github.com/spiral/testing/commit/3dd187d9aaf803806c386021cd6aa2ee3449c06c))
* ship the spiral-testing agent skill ([49a2528](https://github.com/spiral/testing/commit/49a252852381d7ee103e8812637b49cb01da87ee))
* **TestCase:** take a Spiral Scope in runScoped() ([6ca425f](https://github.com/spiral/testing/commit/6ca425f8c6fe030d384d45fbd0f4c8e7cb9db854))


### Bug Fixes

* a test passes when the application fails to boot ([#130](https://github.com/spiral/testing/issues/130)) ([56ee092](https://github.com/spiral/testing/commit/56ee0922f85f50c0ba553929d67764fce38aab82))
* **config:** replace the whole config in updateConfig() for a name without a path ([#134](https://github.com/spiral/testing/issues/134)) ([97e3c3f](https://github.com/spiral/testing/commit/97e3c3fac5421f29c8c132fe18a8cd83edcbe1f4)), closes [#133](https://github.com/spiral/testing/issues/133)
* console assertions ignore the verbosity level and fail with a non-buffered output ([#121](https://github.com/spiral/testing/issues/121)) ([92fa2be](https://github.com/spiral/testing/commit/92fa2be6f5b6b4c040a1e4359f71a1dc4ad5e148)), closes [#126](https://github.com/spiral/testing/issues/126)
* **core:** build the container and environment assertion messages for any value ([#136](https://github.com/spiral/testing/issues/136)) ([3401bb0](https://github.com/spiral/testing/commit/3401bb0e4ec92c8c4de43f5835d63d298b277f6f)), closes [#135](https://github.com/spiral/testing/issues/135)
* **events:** cast the callback result to bool in dispatched() ([fa4117b](https://github.com/spiral/testing/commit/fa4117bba1cbc201fb2bd9bc6bd7ee24aff8a4fe))
* **events:** return the event from FakeEventDispatcher::dispatch() ([#129](https://github.com/spiral/testing/issues/129)) ([a25ed0b](https://github.com/spiral/testing/commit/a25ed0b4b23abc7eddce36f956930f65cbb97011)), closes [#128](https://github.com/spiral/testing/issues/128)
* **FakeQueue:** describe pushed jobs by their real shape and return them as a list ([28801f1](https://github.com/spiral/testing/commit/28801f1cc81dbf720e7dfeaf6ee91842dde0f31f))
* **http:** match the image extension case-insensitively in createImage() ([#140](https://github.com/spiral/testing/issues/140)) ([e6d47b5](https://github.com/spiral/testing/commit/e6d47b594f068e6ff447118c532526a25849eded)), closes [#139](https://github.com/spiral/testing/issues/139)
* **http:** write the merged query into the request URI ([#142](https://github.com/spiral/testing/issues/142)) ([239ae1e](https://github.com/spiral/testing/commit/239ae1e342c2566fad2ad3f37aeef92bd544073f)), closes [#141](https://github.com/spiral/testing/issues/141)
* **queue:** fall back to the default connection only for a null name ([#132](https://github.com/spiral/testing/issues/132)) ([2928e79](https://github.com/spiral/testing/commit/2928e79967825d5199b08fe46046241323d4d9cd)), closes [#131](https://github.com/spiral/testing/issues/131)
* resolve the errors Psalm 7.39 reports ([28801f1](https://github.com/spiral/testing/commit/28801f1cc81dbf720e7dfeaf6ee91842dde0f31f))
* return filtered messages and events as lists ([c0a516e](https://github.com/spiral/testing/commit/c0a516e689ef8752c58ba07d364d4ebc37bc9780))
* **session:** keep the session ID given to FakeSession ([#127](https://github.com/spiral/testing/issues/127)) ([c7dbd5f](https://github.com/spiral/testing/commit/c7dbd5f05e3ef72eb20eddafeea01e4865abffaa)), closes [#112](https://github.com/spiral/testing/issues/112)
* **session:** remove the value in FakeSessionSection::delete() ([#122](https://github.com/spiral/testing/issues/122)) ([145ea3a](https://github.com/spiral/testing/commit/145ea3aff171a6293047ef3650e93be6ac19a612)), closes [#111](https://github.com/spiral/testing/issues/111)
* **TestCase:** honor the scope name in runScoped() ([9a4e843](https://github.com/spiral/testing/commit/9a4e84303944036ff409a6bad066b3867276d316))
* **TestResponse:** compare an expected header value of '' or '0' ([#119](https://github.com/spiral/testing/issues/119)) ([040301b](https://github.com/spiral/testing/commit/040301bd29a452581d746031d81dad8e52448e90)), closes [#109](https://github.com/spiral/testing/issues/109)
* **TestResponse:** parse Set-Cookie headers without attributes ([#118](https://github.com/spiral/testing/issues/118)) ([acf93e5](https://github.com/spiral/testing/commit/acf93e5b6333899ff6244d61740cc6757bdedf49)), closes [#108](https://github.com/spiral/testing/issues/108)
* **TestResponse:** read the whole body in assertNoContent() ([#116](https://github.com/spiral/testing/issues/116)) ([abc6b2c](https://github.com/spiral/testing/commit/abc6b2ca279363bed40c8831fe3e43548a71b217)), closes [#107](https://github.com/spiral/testing/issues/107)
* treat '0' as a given path and expected filename ([#138](https://github.com/spiral/testing/issues/138)) ([dc66865](https://github.com/spiral/testing/commit/dc66865575ecdd17abf8e500ef970015869ee9e8)), closes [#137](https://github.com/spiral/testing/issues/137)


### Documentation

* add the README header, badges and the Agent skills section ([#125](https://github.com/spiral/testing/issues/125)) ([c3eb130](https://github.com/spiral/testing/commit/c3eb13070c9db691d53a2bf14e482700aee5723b))
* describe running the TestCase on Testo ([34bdfaa](https://github.com/spiral/testing/commit/34bdfaa87a44edbab0fb235c06ac19c0b9ac89c8))
* describe the test attributes and the interceptor stages ([a944526](https://github.com/spiral/testing/commit/a94452621cea6a47ad77de8871bd20894d9872d8))
* explain what fakeStorage and withLocale need from custom bindings ([056dc9d](https://github.com/spiral/testing/commit/056dc9d72d7a462b07bf1d1af89eec0b4f17af9e))
* state what fakeStorage and withLocale need from the bound service ([a771330](https://github.com/spiral/testing/commit/a771330a3ab5534f84fbc39b43844a802793ebef))


### Code Refactoring

* bump Psalm to 7.60 and fix its new issues ([#150](https://github.com/spiral/testing/issues/150)) ([3d964d3](https://github.com/spiral/testing/commit/3d964d3f419037353e8e6b9808ca6829d1d6ffef))
* **events:** type the dispatched events with a template ([fa4117b](https://github.com/spiral/testing/commit/fa4117bba1cbc201fb2bd9bc6bd7ee24aff8a4fe))
* fix Psalm issues in code and drop the baseline ([#120](https://github.com/spiral/testing/issues/120)) ([9fd41a8](https://github.com/spiral/testing/commit/9fd41a8e95517d17ad03b92d7ddbf94eca11a9dd))

## [3.1.1](https://github.com/spiral/testing/compare/3.1.0...3.1.1) (2026-09-21)


### Bug Fixes

* **FakeSession:** read the default section under the name it is handed ([d612138](https://github.com/spiral/testing/commit/d612138d37502f3b022cd36566871d64ac1fa6b0))
* handle the failure values psalm reports across the fakes ([d612138](https://github.com/spiral/testing/commit/d612138d37502f3b022cd36566871d64ac1fa6b0))
* **TestCase:** publish the app before it boots ([#92](https://github.com/spiral/testing/issues/92)) ([6855ca6](https://github.com/spiral/testing/commit/6855ca6bf48a75a58fc19dc39a51feef00086c38))
