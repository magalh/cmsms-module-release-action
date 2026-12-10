# CMS Made Simple module release action

Use this workflow in a module repository. Push a version tag such as v1.2.3 on a commit reachable from main. The module must declare the matching version and supply README.md or help.html. The action attaches XML, ZIP and TAR.GZ packages to the tag release.

```yaml
name: Release CMSMS module

on:
  push:
    tags:
      - 'v*'

permissions:
  contents: write

concurrency:
  group: release-${{ github.ref }}
  cancel-in-progress: false

jobs:
  release:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout (full history, for the main-branch check)
        uses: actions/checkout@v7
        with:
          fetch-depth: 0
          submodules: recursive

      - uses: magalh/cmsms-module-release-action@v1
```
